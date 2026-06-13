<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Setting;
use App\Models\ShiftSchedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AttendanceExport;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        // ===== BAGIAN 1: DATA TABEL =====
        $query = Attendance::with(['user', 'schedule.shift'])
            ->when($request->date_from, fn($q) => $q->whereHas('schedule', fn($s) => $s->where('date', '>=', $request->date_from)))
            ->when($request->date_to, fn($q) => $q->whereHas('schedule', fn($s) => $s->where('date', '<=', $request->date_to)))
            ->when($request->user_id, fn($q) => $q->where('user_id', $request->user_id))
            ->orderByDesc('created_at');

        if (auth()->user()->hasRole('manager')) {
            $subordinateIds = User::where('manager_id', auth()->id())->pluck('id');
            $query->whereIn('user_id', $subordinateIds);
        }

        $attendances = $query->paginate(20)->withQueryString();
        $users = User::role('employee')->orderBy('name')->get();

        // ===== BAGIAN 2: RINGKASAN HARI INI =====
        $today = now()->toDateString();
        $scheduledToday = ShiftSchedule::with('user', 'shift')
            ->where('date', $today)
            ->where('is_day_off', false)
            ->get();

        $attendancesToday = Attendance::with('user')
            ->whereHas('schedule', fn($q) => $q->whereDate('date', $today))
            ->get()
            ->keyBy('user_id');

        $notClockedIn = $scheduledToday->filter(fn($s) => !isset($attendancesToday[$s->user_id]));
        $notClockedOut = $scheduledToday->filter(fn($s) => isset($attendancesToday[$s->user_id]) && !$attendancesToday[$s->user_id]->clock_out);
        $dayOffToday = ShiftSchedule::with('user')
            ->where('date', $today)
            ->where('is_day_off', true)
            ->get();

        // ===== BAGIAN 3: PERINGKAT =====
        $rankPeriod = $request->get('rank_period', '30'); // default 30 hari
        $rankStart = now()->subDays((int)$rankPeriod)->toDateString();
        $rankEnd = $today;

        $lateRanking = Attendance::selectRaw('user_id, SUM(late_minutes) as total_late')
            ->whereHas('schedule', fn($q) => $q->whereBetween('date', [$rankStart, $rankEnd]))
            ->groupBy('user_id')
            ->orderByDesc('total_late')
            ->limit(10)
            ->with('user')
            ->get();

        $earlyRanking = Attendance::selectRaw('user_id, COUNT(*) as on_time_count')
            ->where('late_minutes', 0)
            ->whereHas('schedule', fn($q) => $q->whereBetween('date', [$rankStart, $rankEnd]))
            ->groupBy('user_id')
            ->orderByDesc('on_time_count')
            ->limit(10)
            ->with('user')
            ->get();

        return view('admin.attendance.index', compact(
            'attendances', 'users',
            'scheduledToday', 'attendancesToday', 'notClockedIn', 'notClockedOut', 'dayOffToday',
            'lateRanking', 'earlyRanking', 'rankPeriod'
        ));
    }

    public function exportPdf(Request $request)
    {
        $query = Attendance::with(['user', 'schedule.shift'])
            ->when($request->date_from, fn($q) => $q->whereHas('schedule', fn($s) => $s->where('date', '>=', $request->date_from)))
            ->when($request->date_to, fn($q) => $q->whereHas('schedule', fn($s) => $s->where('date', '<=', $request->date_to)))
            ->when($request->user_id, fn($q) => $q->where('user_id', $request->user_id))
            ->orderByDesc('created_at');

        if (auth()->user()->hasRole('manager')) {
            $subordinateIds = User::where('manager_id', auth()->id())->pluck('id');
            $query->whereIn('user_id', $subordinateIds);
        }

        $attendances = $query->get();

        $pdf = Pdf::loadView('admin.attendance.pdf', compact('attendances'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Rekap-Absensi.pdf');
    }

    public function exportExcel(Request $request)
    {
        $query = Attendance::with(['user', 'schedule.shift'])
            ->when($request->date_from, fn($q) => $q->whereHas('schedule', fn($s) => $s->where('date', '>=', $request->date_from)))
            ->when($request->date_to, fn($q) => $q->whereHas('schedule', fn($s) => $s->where('date', '<=', $request->date_to)))
            ->when($request->user_id, fn($q) => $q->where('user_id', $request->user_id))
            ->orderByDesc('created_at');

        if (auth()->user()->hasRole('manager')) {
            $subordinateIds = User::where('manager_id', auth()->id())->pluck('id');
            $query->whereIn('user_id', $subordinateIds);
        }

        $attendances = $query->get();
        return Excel::download(new AttendanceExport($attendances), 'Rekap-Kehadiran.xlsx');
    }

    // Halaman form absen darurat
    public function emergencyForm()
    {
        $employees = User::role('employee')->orderBy('name')->get();
        return view('admin.attendance.emergency', compact('employees'));
    }

    // Simpan absen darurat
    public function emergencyStore(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'action'  => 'required|in:clock_in,clock_out',
            'reason'  => 'required|string|max:255',
            'photo'   => 'nullable|image|max:2048',
            'lat'     => 'nullable|numeric',
            'lon'     => 'nullable|numeric',
        ]);

        $user = User::find($request->user_id);
        $now = now();
        $today = $now->toDateString();
        $yesterday = $now->copy()->subDay()->toDateString();

        // Upload foto dokumentasi
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('emergency_photos', 'public');
        }

        if ($request->action === 'clock_in') {
            $schedule = ShiftSchedule::with('shift')
                ->where('user_id', $user->id)
                ->where('date', $today)
                ->where('is_day_off', false)
                ->first();

            if (!$schedule) {
                $schedule = ShiftSchedule::with('shift')
                    ->where('user_id', $user->id)
                    ->where('date', $yesterday)
                    ->where('is_day_off', false)
                    ->whereHas('shift', fn($q) => $q->where('end_time', '<', '08:00'))
                    ->first();
            }

            if (!$schedule) {
                return back()->with('error', 'Karyawan tidak memiliki jadwal saat ini.');
            }

            if (Attendance::where('user_id', $user->id)->where('shift_schedule_id', $schedule->id)->exists()) {
                return back()->with('error', 'Karyawan sudah clock in untuk jadwal ini.');
            }

            $lateTolerance = (int) Setting::getValue('late_tolerance', 11);
            $shiftStart = Carbon::parse($schedule->date->toDateString() . ' ' . $schedule->shift->start_time);
            $lateMinutes = 0;
            if ($now->gt($shiftStart)) {
                $diff = $shiftStart->diffInMinutes($now);
                if ($diff > $lateTolerance) {
                    $lateMinutes = $diff;
                }
            }

            Attendance::create([
                'user_id'          => $user->id,
                'shift_schedule_id'=> $schedule->id,
                'clock_in'         => $now,
                'lat_in'           => $request->lat ?? 0,
                'lon_in'           => $request->lon ?? 0,
                'late_minutes'     => $lateMinutes,
                'is_emergency'     => true,
                'emergency_reason' => $request->reason,
                'emergency_by'     => auth()->id(),
                'selfie_in'        => $photoPath ?? 'emergency_photos/default_in.jpg',
            ]);

            return back()->with('success', 'Clock in darurat berhasil untuk ' . $user->name);
            
        } else {
            
            // PERBAIKAN LOGIKA CLOCK OUT DARURAT
            // Cari data absensi yang "menggantung" (belum di-clock out)
            $attendance = Attendance::where('user_id', $user->id)
                ->whereNull('clock_out')
                ->where(function ($q) use ($today, $yesterday) {
                    $q->whereHas('schedule', function ($q2) use ($today) {
                        $q2->whereDate('date', $today);
                    })
                    ->orWhereHas('schedule', function ($q2) use ($yesterday) {
                        $q2->whereDate('date', $yesterday)
                           ->whereHas('shift', function ($q3) {
                               $q3->where('end_time', '<', '08:00'); // Validasi khusus shift malam
                           });
                    });
                })
                ->first();

            if (!$attendance) {
                return back()->with('error', 'Karyawan belum clock in atau sudah clock out.');
            }

            $attendance->update([
                'clock_out'        => $now,
                'lat_out'          => $request->lat ?? 0,
                'lon_out'          => $request->lon ?? 0,
                'is_emergency'     => true,
                'emergency_reason' => $request->reason,
                'emergency_by'     => auth()->id(),
                'selfie_out'       => $photoPath ?? 'emergency_photos/default_out.jpg',
            ]);

            return back()->with('success', 'Clock out darurat berhasil untuk ' . $user->name);
        }
    }
}