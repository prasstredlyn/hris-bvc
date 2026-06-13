<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\ShiftSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
{
    $month = $request->get('month', now()->month);
    $year = $request->get('year', now()->year);
    $date = Carbon::createFromDate($year, $month, 1);

    // Ambil jadwal karyawan login untuk bulan ini
    $schedules = ShiftSchedule::with('shift')
        ->where('user_id', auth()->id())
        ->whereMonth('date', $month)
        ->whereYear('date', $year)
        ->get()
        ->keyBy(fn($item) => $item->date->toDateString()); // ⬅️ kunci string 'Y-m-d'

    return view('employee.schedules.index', compact('date', 'schedules'));
}
}