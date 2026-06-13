<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\PayrollDetail;
use App\Models\ShiftSchedule;
use App\Models\User;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $manager = auth()->user();
        $subordinates = User::role('employee')
            ->where('manager_id', $manager->id)
            ->orderBy('name')
            ->get()
            ->map(function ($user) {
                $todaySchedule = ShiftSchedule::where('user_id', $user->id)
                    ->whereDate('date', today())
                    ->with('shift')
                    ->first();
                $todayAttendance = Attendance::where('user_id', $user->id)
                    ->whereHas('schedule', fn($q) => $q->whereDate('date', today()))
                    ->first();

                $user->today_schedule = $todaySchedule;
                $user->today_attendance = $todayAttendance;
                return $user;
            });

        return view('manager.team.index', compact('subordinates'));
    }

    public function show(Request $request, User $employee)
    {
        if ($employee->manager_id !== auth()->id()) {
            abort(403);
        }

        $employee->load('manager', 'latestHourlyRate');

        $query = Attendance::where('user_id', $employee->id)
            ->with('schedule.shift');

        if ($request->filled('date_from')) {
            $query->whereHas('schedule', fn($q) => $q->where('date', '>=', $request->date_from));
        }
        if ($request->filled('date_to')) {
            $query->whereHas('schedule', fn($q) => $q->where('date', '<=', $request->date_to));
        }

        $attendances = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        $lastPayroll = PayrollDetail::where('user_id', $employee->id)
            ->with('period')
            ->where('status', 'final')
            ->latest()
            ->first();

        $monthStart = now()->startOfMonth()->toDateString();
        $today = now()->toDateString();
        $monthAttendances = Attendance::where('user_id', $employee->id)
            ->whereHas('schedule', fn($q) => $q->whereBetween('date', [$monthStart, $today]))
            ->get();
        $totalHadir = $monthAttendances->whereNotNull('clock_in')->count();
$totalTerlambat = $monthAttendances->where('late_minutes', '>', 0)->count();

// Hanya hitung jadwal yang SUDAH LEWAT (kemarin dan sebelumnya)
$totalJadwalLewat = ShiftSchedule::where('user_id', $employee->id)
    ->whereDate('date', '<', today())
    ->whereBetween('date', [$monthStart, today()->subDay()->toDateString()])
    ->where('is_day_off', false)
    ->count();

// Kehadiran pada hari yang sudah lewat
$hadirLewat = Attendance::where('user_id', $employee->id)
    ->whereHas('schedule', fn($q) => $q->whereDate('date', '<', today())
        ->whereBetween('date', [$monthStart, today()->subDay()->toDateString()]))
    ->count();

$totalMangkir = max(0, $totalJadwalLewat - $hadirLewat);

        return view('manager.team.show', compact(
            'employee', 'attendances', 'lastPayroll',
            'totalHadir', 'totalTerlambat', 'totalMangkir'
        ));
    }
}