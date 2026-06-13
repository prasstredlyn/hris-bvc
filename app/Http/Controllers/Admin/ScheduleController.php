<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use App\Models\ShiftSchedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);
        $date = Carbon::createFromDate($year, $month, 1);

        // Eager load shift dan attendance untuk indikator kunci
        $schedules = ShiftSchedule::with(['shift', 'attendance'])
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get()
            ->keyBy(fn($item) => $item->user_id . '|' . $item->date->toDateString());

        return view('admin.schedules.index', compact('schedules', 'date'));
    }

    public function generate(Request $request)
{
    $month = $request->input('month', now()->month);
    $year  = $request->input('year', now()->year);
    $start = Carbon::createFromDate($year, $month, 1);
    $end   = $start->copy()->endOfMonth();

    // Hapus hanya jadwal yang BELUM memiliki absensi
    ShiftSchedule::whereBetween('date', [$start, $end])
        ->whereDoesntHave('attendance')
        ->delete();

    $employees = User::role('employee')->get();
    $shifts = Shift::all();

    // Pisahkan shift reguler (8 jam) dan satpam (10 jam)
    $regularShifts = $shifts->filter(fn($s) => !str_contains($s->name, 'Satpam'));
    $satpamShifts  = $shifts->filter(fn($s) => str_contains($s->name, 'Satpam'));

    $index = 0;
    for ($date = $start->copy(); $date <= $end; $date->addDay()) {
        // --- Shift Reguler untuk Non‑Satpam ---
        foreach ($regularShifts as $shift) {
            $assigned = false;
            $attempts = 0;
            while (!$assigned && $attempts < $employees->count()) {
                $emp = $employees[$index % $employees->count()];
                $dayOfWeek = $date->dayOfWeek;

                // Skip karyawan Satpam untuk shift reguler
                if ($emp->position === 'Satpam') {
                    $index++;
                    $attempts++;
                    continue;
                }

                if ($emp->weekly_off_day !== null && $emp->weekly_off_day == $dayOfWeek) {
                    $index++;
                    $attempts++;
                    continue;
                }

                $existing = ShiftSchedule::where('user_id', $emp->id)
                    ->where('date', $date->toDateString())
                    ->first();
                if ($existing && $existing->attendance) {
                    $index++;
                    $attempts++;
                    continue;
                }

                ShiftSchedule::updateOrCreate(
                    ['user_id' => $emp->id, 'date' => $date->toDateString()],
                    ['shift_id' => $shift->id, 'is_day_off' => false]
                );

                $index++;
                $assigned = true;
            }
        }

        // --- Shift Satpam untuk Karyawan Satpam ---
        $satpamEmployees = $employees->where('position', 'Satpam');
        $si = 0;
        foreach ($satpamShifts as $shift) {
            $assigned = false;
            $attempts = 0;
            while (!$assigned && $attempts < $satpamEmployees->count()) {
                $emp = $satpamEmployees[$si % $satpamEmployees->count()];
                $dayOfWeek = $date->dayOfWeek;

                if ($emp->weekly_off_day !== null && $emp->weekly_off_day == $dayOfWeek) {
                    $si++;
                    $attempts++;
                    continue;
                }

                $exists = ShiftSchedule::where('user_id', $emp->id)
                    ->where('date', $date->toDateString())
                    ->first();
                if ($exists && $exists->attendance) {
                    $si++;
                    $attempts++;
                    continue;
                }

                ShiftSchedule::updateOrCreate(
                    ['user_id' => $emp->id, 'date' => $date->toDateString()],
                    ['shift_id' => $shift->id, 'is_day_off' => false]
                );

                $si++;
                $assigned = true;
            }
        }
    }

    return redirect()->route('admin.schedules.index', ['month' => $month, 'year' => $year])
        ->with('success', 'Jadwal berhasil digenerate. Satpam mendapat shift khusus.');
}

    public function edit(User $user, Request $request)
    {
        $date = $request->input('date', now()->toDateString());
        $schedule = ShiftSchedule::with('attendance')
            ->where('user_id', $user->id)
            ->where('date', $date)
            ->first();
        $shifts = Shift::all();

        // Indikator apakah sudah ada absensi
        $hasAttendance = $schedule && $schedule->attendance ? true : false;

        return view('admin.schedules.edit', compact('user', 'date', 'schedule', 'shifts', 'hasAttendance'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'date' => 'required|date',
            'shift_id' => 'nullable|exists:shifts,id',
            'is_day_off' => 'sometimes|boolean',
        ]);

        $isOff = $request->boolean('is_day_off');
        $shiftId = $isOff ? null : $request->shift_id;

        // Temukan jadwal yang mungkin sudah ada
        $existing = ShiftSchedule::where('user_id', $user->id)
            ->where('date', $request->date)
            ->first();

        // Tetap simpan perubahan, karena admin mungkin perlu memperbaiki
        ShiftSchedule::updateOrCreate(
            ['user_id' => $user->id, 'date' => $request->date],
            ['shift_id' => $shiftId, 'is_day_off' => $isOff]
        );

        return redirect()->route('admin.schedules.index', [
            'month' => date('m', strtotime($request->date)),
            'year' => date('Y', strtotime($request->date))
        ])->with('success', 'Jadwal berhasil diperbarui.');
    }

   public function bulk(Request $request)
{
    $month = $request->get('month', now()->month);
    $year  = $request->get('year', now()->year);
    $date  = Carbon::createFromDate($year, $month, 1);

    $employees = User::role('employee')->orderBy('name')->get();
    $shifts = Shift::all();

    $schedules = ShiftSchedule::with('shift', 'attendance')
        ->whereMonth('date', $month)
        ->whereYear('date', $year)
        ->get()
        ->groupBy('user_id')
        ->map(function ($items) {
            return $items->keyBy(function ($item) {
                return $item->date->toDateString(); // ← kunci string
            });
        });

    return view('admin.schedules.bulk', compact('date', 'employees', 'shifts', 'schedules'));
}

    public function bulkUpdate(Request $request)
{
    $request->validate([
        'month'    => 'required|integer',
        'year'     => 'required|integer',
        'schedule' => 'required|array',
    ]);

    $month = $request->month;
    $year  = $request->year;
    $start = Carbon::createFromDate($year, $month, 1);
    $end   = $start->copy()->endOfMonth();

    $skipped = 0;

    foreach ($request->schedule as $userId => $days) {
        foreach ($days as $day => $data) {
            $date = Carbon::createFromDate($year, $month, (int)$day)->toDateString();
            if ($date < $start->toDateString() || $date > $end->toDateString()) {
                continue;
            }

            $isOff   = !empty($data['is_off']);
            $shiftId = $data['shift_id'] ?? null;

            // Jika tidak ada perubahan (select kosong & tidak centang L) → lewati
            if (!$isOff && empty($shiftId)) {
                $skipped++;
                continue;
            }

            // Cek apakah jadwal sudah memiliki absensi
            $existing = ShiftSchedule::with('attendance')
                ->where('user_id', $userId)
                ->where('date', $date)
                ->first();

            if ($existing && $existing->attendance) {
                continue; // tidak boleh diubah
            }

            if ($isOff) {
                $shiftId = null;
            }

            ShiftSchedule::updateOrCreate(
                ['user_id' => $userId, 'date' => $date],
                [
                    'shift_id'   => $shiftId,
                    'is_day_off' => $isOff,
                ]
            );
        }
    }

    $msg = 'Semua jadwal berhasil disimpan.';
    if ($skipped > 0) {
        $msg .= " {$skipped} sel tidak diubah karena tidak ada perubahan.";
    }

    return redirect()->route('admin.schedules.bulk', ['month' => $month, 'year' => $year])
        ->with('success', $msg);
}
}