<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\ShiftSchedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceDashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = now()->toDateString();
        $employees = User::role('employee')->orderBy('name')->get();

        // 1. Siapa yang seharusnya masuk hari ini (ada jadwal, bukan libur)
        $scheduledToday = ShiftSchedule::with('user', 'shift')
            ->where('date', $today)
            ->where('is_day_off', false)
            ->get();

        // 2. Siapa yang sudah clock in / clock out
        $attendancesToday = Attendance::with('user')
            ->whereHas('schedule', fn($q) => $q->whereDate('date', $today))
            ->get()
            ->keyBy('user_id');

        // 3. Yang belum clock in
        $notClockedIn = $scheduledToday->filter(fn($s) => !isset($attendancesToday[$s->user_id]));
        // 4. Yang belum clock out
        $notClockedOut = $scheduledToday->filter(fn($s) => isset($attendancesToday[$s->user_id]) && !$attendancesToday[$s->user_id]->clock_out);
        // 5. Yang libur hari ini
        $dayOffToday = ShiftSchedule::with('user')
            ->where('date', $today)
            ->where('is_day_off', true)
            ->get();

        // 6. Peringkat: paling sering terlambat (30 hari terakhir)
        $lateRanking = Attendance::selectRaw('user_id, SUM(late_minutes) as total_late')
            ->whereHas('schedule', fn($q) => $q->whereBetween('date', [now()->subDays(30)->toDateString(), $today]))
            ->groupBy('user_id')
            ->orderByDesc('total_late')
            ->limit(10)
            ->with('user')
            ->get();

        // 7. Peringkat: paling rajin (clock in tepat waktu / lebih awal) – 30 hari terakhir
        $earlyRanking = Attendance::selectRaw('user_id, COUNT(*) as on_time_count')
            ->where('late_minutes', 0)
            ->whereHas('schedule', fn($q) => $q->whereBetween('date', [now()->subDays(30)->toDateString(), $today]))
            ->groupBy('user_id')
            ->orderByDesc('on_time_count')
            ->limit(10)
            ->with('user')
            ->get();

        return view('admin.attendance-dashboard', compact(
            'scheduledToday',
            'attendancesToday',
            'notClockedIn',
            'notClockedOut',
            'dayOffToday',
            'lateRanking',
            'earlyRanking',
            'employees'
        ));
    }
}