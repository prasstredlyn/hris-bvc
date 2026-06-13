<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Overtime;
use App\Models\Setting;
use App\Models\ShiftSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AttendanceController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();

        // 1. PRIORITAS UTAMA: Cari absensi yang BELUM CLOCK OUT
        // Persis seperti logika di fungsi clockOut(), kita cari yang menggantung
        $attendance = Attendance::where('user_id', $user->id)
            ->whereNull('clock_out')
            ->where(function ($q) use ($today, $yesterday) {
                // Bisa jadwal hari ini
                $q->whereHas('schedule', function ($q2) use ($today) {
                    $q2->whereDate('date', $today);
                })
                // Atau jadwal kemarin shift malam (yang jam pulangnya pagi)
                ->orWhereHas('schedule', function ($q2) use ($yesterday) {
                    $q2->whereDate('date', $yesterday)
                       ->whereHas('shift', function ($q3) {
                           $q3->where('end_time', '<', '08:00');
                       });
                });
            })
            ->first();

        // 2. SET JADWAL UNTUK DITAMPILKAN DI VIEW
        if ($attendance) {
            // Jika ADA absen yang belum clock out, PAKSA view menampilkan jadwal dari absen tersebut
            // Ini yang memungkinkan satpam bisa melihat tombol clock out untuk jadwal kemarin
            $schedule = ShiftSchedule::with('shift')->find($attendance->shift_schedule_id);
        } else {
            // Jika TIDAK ADA absen menggantung (sudah clockout semua, atau belum absen),
            // baru load jadwal normal hari ini untuk persiapan clock in
            $schedule = ShiftSchedule::with('shift')
                ->where('user_id', $user->id)
                ->where('date', $today)
                ->where('is_day_off', false)
                ->first();

            // Load juga absensi hari ini kalau-kalau dia sudah selesai shift hari ini
            $attendance = Attendance::where('user_id', $user->id)
                ->whereHas('schedule', fn($q) => $q->where('date', $today))
                ->first();
        }

        // 3. Load data Overtime aktif
        $activeOvertime = Overtime::where('user_id', $user->id)
            ->whereDate('start_time', $today)
            ->whereNull('end_time')
            ->first();

        return view('employee.attendance.index', compact('schedule', 'attendance', 'activeOvertime'));
    }

    public function clockIn(Request $request)
    {
        $request->validate([
            'lat' => 'required|numeric',
            'lon' => 'required|numeric',
            'selfie' => 'required|string',
        ]);

        // Ambil pengaturan dari database
        $requireGps = Setting::getValue('require_gps', '1') === '1';
        $gpsRadius = (int) Setting::getValue('gps_radius', 50);
        $centerLat = (float) Setting::getValue('center_lat', -7.5567);
        $centerLon = (float) Setting::getValue('center_lon', 110.8255);
        $lateTolerance = (int) Setting::getValue('late_tolerance', 11);

        // Validasi GPS jika diwajibkan
        if ($requireGps) {
            $distance = $this->calculateDistance($centerLat, $centerLon, $request->lat, $request->lon);
            if ($distance > $gpsRadius) {
                return back()->with('error', 'Anda berada di luar area yang diizinkan (jarak: ' . round($distance) . ' m).');
            }
        }

        $user = auth()->user();
        $now = now();
        $today = $now->toDateString();

        $schedule = ShiftSchedule::with('shift')
            ->where('user_id', $user->id)
            ->where('date', $today)
            ->where('is_day_off', false)
            ->whereHas('shift', function ($q) use ($now) {
                $q->whereTime('end_time', '>', $now->format('H:i:s'))
                  ->orWhereColumn('end_time', '<', 'start_time');
            })
            ->first();

        if (!$schedule) {
            $yesterday = $now->copy()->subDay()->toDateString();
            $schedule = ShiftSchedule::with('shift')
                ->where('user_id', $user->id)
                ->where('date', $yesterday)
                ->where('is_day_off', false)
                ->whereHas('shift', function ($q) use ($now) {
                    $q->where('end_time', '<', '08:00')
                      ->whereTime('end_time', '>', $now->format('H:i:s'));
                })
                ->first();
        }

        if (!$schedule) {
            return back()->with('error', 'Tidak ada jadwal saat ini.');
        }

        if (Attendance::where('user_id', $user->id)->where('shift_schedule_id', $schedule->id)->exists()) {
            return back()->with('error', 'Anda sudah clock in untuk jadwal ini.');
        }

        $image = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $request->selfie));
        $fileName = 'selfie_in/' . Str::random(40) . '.jpg';
        $storageDir = $_SERVER['DOCUMENT_ROOT'] . '/storage/selfie_in';
        if (!file_exists($storageDir)) {
            mkdir($storageDir, 0777, true);
        }
        file_put_contents($storageDir . '/' . basename($fileName), $image);

        $shiftStart = Carbon::parse($schedule->date->toDateString() . ' ' . $schedule->shift->start_time);
        $lateMinutes = 0;
        if ($now->gt($shiftStart)) {
            $diff = $shiftStart->diffInMinutes($now);
            if ($diff > $lateTolerance) {
                $lateMinutes = $diff;
            } else {
                $lateMinutes = 0;
            }
        }

        Attendance::create([
            'user_id' => $user->id,
            'shift_schedule_id' => $schedule->id,
            'clock_in' => $now,
            'selfie_in' => $fileName,
            'lat_in' => $request->lat,
            'lon_in' => $request->lon,
            'late_minutes' => $lateMinutes,
        ]);

        return back()->with('success', 'Clock in berhasil. Keterlambatan: ' . $lateMinutes . ' menit.');
    }

    public function clockOut(Request $request)
    {
        $request->validate([
            'lat' => 'required|numeric',
            'lon' => 'required|numeric',
            'selfie' => 'required|string',
        ]);

        // Ambil pengaturan GPS
        $requireGps = Setting::getValue('require_gps', '1') === '1';
        $gpsRadius = (int) Setting::getValue('gps_radius', 50);
        $centerLat = (float) Setting::getValue('center_lat', -7.5567);
        $centerLon = (float) Setting::getValue('center_lon', 110.8255);

        // Validasi GPS jika diwajibkan
        if ($requireGps) {
            $distance = $this->calculateDistance($centerLat, $centerLon, $request->lat, $request->lon);
            if ($distance > $gpsRadius) {
                return back()->with('error', 'Anda berada di luar area yang diizinkan (jarak: ' . round($distance) . ' m).');
            }
        }

        $user = auth()->user();
        $now = now();
        $today = $now->toDateString();
        $yesterday = $now->copy()->subDay()->toDateString();

        // Cari attendance yang belum clock out, dikembalikan ke logika controller lama yang stabil
        $attendance = Attendance::where('user_id', $user->id)
            ->whereNull('clock_out')
            ->where(function ($q) use ($today, $yesterday) {
                $q->whereHas('schedule', function ($q2) use ($today) {
                    $q2->whereDate('date', $today);
                })
                ->orWhereHas('schedule', function ($q2) use ($yesterday) {
                    $q2->whereDate('date', $yesterday)
                       ->whereHas('shift', function ($q3) {
                           $q3->where('end_time', '<', '08:00');
                       });
                });
            })
            ->first();

        if (!$attendance) {
            return back()->with('error', 'Belum clock in atau sudah clock out.');
        }

        // Simpan selfie clock out
        $image = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $request->selfie));
        $fileName = 'selfie_out/' . Str::random(40) . '.jpg';
        $storageDir = $_SERVER['DOCUMENT_ROOT'] . '/storage/selfie_out';
        if (!file_exists($storageDir)) {
            mkdir($storageDir, 0777, true);
        }
        file_put_contents($storageDir . '/' . basename($fileName), $image);

        // Update data clock out
        $attendance->update([
            'clock_out' => $now,
            'selfie_out' => $fileName,
            'lat_out' => $request->lat,
            'lon_out' => $request->lon,
        ]);

        return back()->with('success', 'Clock out berhasil.');
    }

    public function startOvertime(Request $request)
    {
        $request->validate([
            'attendance_id' => 'required|exists:attendances,id',
            'reason' => 'required|string|max:255',
            'pic' => 'required|string|max:100',
            'documentation' => 'nullable|image|max:2048',
            'lat' => 'required|numeric',
            'lon' => 'required|numeric',
            'selfie' => 'required|string',
        ]);

        $attendance = Attendance::findOrFail($request->attendance_id);

        if ($attendance->user_id !== auth()->id()) {
            return back()->with('error', 'Akses tidak sah.');
        }

        $existing = Overtime::where('attendance_id', $attendance->id)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();
        if ($existing) {
            return back()->with('error', 'Anda sudah memiliki lembur aktif/menunggu.');
        }

        // Cek maksimal jam lembur per hari
        $maxOvertimeHours = (int) Setting::getValue('max_overtime_hours', 4);
        $todayOvertimeMinutes = Overtime::where('user_id', auth()->id())
            ->whereDate('start_time', now()->toDateString())
            ->where('status', 'approved')
            ->sum(DB::raw('TIMESTAMPDIFF(MINUTE, start_time, IFNULL(end_time, NOW()))'));
        $todayOvertimeHours = $todayOvertimeMinutes / 60;

        if ($todayOvertimeHours >= $maxOvertimeHours) {
            return back()->with('error', 'Anda sudah mencapai batas maksimal lembur hari ini (' . $maxOvertimeHours . ' jam).');
        }

        $image = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $request->selfie));
        $selfieFileName = 'overtime_in/' . Str::random(40) . '.jpg';
        $storageDir = $_SERVER['DOCUMENT_ROOT'] . '/storage/overtime_in';
        if (!file_exists($storageDir)) {
            mkdir($storageDir, 0777, true);
        }
        file_put_contents($storageDir . '/' . basename($selfieFileName), $image);

        $documentationPath = null;
        if ($request->hasFile('documentation')) {
            $documentationPath = $request->file('documentation')->store('overtime_docs', 'public');
        }

        Overtime::create([
            'attendance_id' => $attendance->id,
            'user_id' => auth()->id(),
            'start_time' => now(),
            'reason' => $request->reason,
            'pic' => $request->pic,
            'documentation' => $documentationPath,
            'selfie_in' => 'overtime_in/' . basename($selfieFileName),
            'lat_in' => $request->lat,
            'lon_in' => $request->lon,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Lembur dimulai. Silakan clock out lembur setelah selesai.');
    }

    public function endOvertime(Overtime $overtime)
    {
        if ($overtime->user_id !== auth()->id()) {
            return back()->with('error', 'Akses tidak sah.');
        }

        if ($overtime->end_time) {
            return back()->with('error', 'Lembur sudah selesai.');
        }

        $overtime->update(['end_time' => now()]);

        return back()->with('success', 'Lembur selesai. Menunggu persetujuan.');
    }

    public function overtimeHistory()
    {
        $overtimes = Overtime::where('user_id', auth()->id())
            ->orderByDesc('start_time')
            ->paginate(10);

        return view('employee.overtime.history', compact('overtimes'));
    }

    /**
     * Hitung jarak antara dua titik koordinat (meter) menggunakan rumus Haversine
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // meter

        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lon1);
        $latTo = deg2rad($lat2);
        $lonTo = deg2rad($lon2);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos($latFrom) * cos($latTo) *
             sin($lonDelta / 2) * sin($lonDelta / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}