<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Overtime;
use App\Models\PayrollPeriod;
use App\Models\ShiftSchedule;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->hasRole('super-admin')) {
            // Statistik dasar
            $totalEmployees = User::role('employee')->count();
            $todayPresent = Attendance::whereHas('schedule', fn($q) => $q->whereDate('date', today()))
                ->whereNotNull('clock_in')->count();
            $todayLate = Attendance::whereHas('schedule', fn($q) => $q->whereDate('date', today()))
                ->where('late_minutes', '>', 0)->count();
            $pendingPayroll = PayrollPeriod::where('status', 'draft')->count();

            // Ringkasan kehadiran hari ini
            $scheduledToday = ShiftSchedule::with('user', 'shift')
                ->where('date', today())
                ->where('is_day_off', false)
                ->get();
            $attendancesToday = Attendance::whereHas('schedule', fn($q) => $q->whereDate('date', today()))
                ->get()->keyBy('user_id');
            $notClockedIn = $scheduledToday->filter(fn($s) => !isset($attendancesToday[$s->user_id]));
            $notClockedOut = $scheduledToday->filter(fn($s) => isset($attendancesToday[$s->user_id])
                && !$attendancesToday[$s->user_id]->clock_out);

            // Notifikasi & peringatan
            $alerts = [];
            if ($notClockedIn->isNotEmpty()) {
                $alerts[] = $notClockedIn->count() . ' karyawan belum clock in hari ini.';
            }
            $pendingOvertime = Overtime::where('status', 'pending')->count();
            if ($pendingOvertime > 0) {
                $alerts[] = $pendingOvertime . ' pengajuan lembur menunggu persetujuan.';
            }
            if ($pendingPayroll > 0) {
                $alerts[] = $pendingPayroll . ' periode penggajian masih draft.';
            }

            // Feed aktivitas terkini
            $recentActivities = collect();
            $recentAttendances = Attendance::with('user')->orderByDesc('clock_in')->limit(5)
                ->get()->map(function ($att) {
                    if ($att->clock_out) {
                        return (object)[
                            'icon' => 'logout', 'color' => 'blue',
                            'text' => $att->user->name . ' clock out pukul ' . $att->clock_out->format('H:i'),
                            'time' => $att->clock_out->diffForHumans(),
                        ];
                    } elseif ($att->clock_in) {
                        return (object)[
                            'icon' => 'login', 'color' => 'green',
                            'text' => $att->user->name . ' clock in pukul ' . $att->clock_in->format('H:i'),
                            'time' => $att->clock_in->diffForHumans(),
                        ];
                    }
                    return null;
                })->filter();
            $recentActivities = $recentActivities->merge($recentAttendances);

            $recentOvertimes = Overtime::with('user')->orderByDesc('created_at')->limit(3)
                ->get()->map(function ($ot) {
                    return (object)[
                        'icon' => 'work', 'color' => 'purple',
                        'text' => $ot->user->name . ' mengajukan lembur',
                        'time' => $ot->created_at->diffForHumans(),
                    ];
                });
            $recentActivities = $recentActivities->merge($recentOvertimes)
                ->sortByDesc('time')->take(8);

            // Quick stats tambahan
            $pendingLembur = $pendingOvertime;

            return view('dashboard.super-admin', compact(
                'totalEmployees', 'todayPresent', 'todayLate', 'pendingPayroll',
                'notClockedIn', 'notClockedOut',
                'alerts', 'recentActivities',
                'pendingLembur'
            ));
        }

        if (auth()->user()->hasRole('manager')) {
            $subordinates = User::where('manager_id', auth()->id())->pluck('id');
            $todayAttendances = Attendance::whereHas('schedule', fn($q) => $q->whereDate('date', today()))
                ->whereIn('user_id', $subordinates)->count();
            return view('dashboard.manager', compact('todayAttendances'));
        }

        // employee
        $todaySchedule = ShiftSchedule::with('shift')
            ->where('user_id', auth()->id())
            ->whereDate('date', today())
            ->first();
        $attendance = Attendance::where('user_id', auth()->id())
            ->whereHas('schedule', fn($q) => $q->whereDate('date', today()))
            ->first();
        return view('dashboard.employee', compact('todaySchedule', 'attendance'));
    }
}