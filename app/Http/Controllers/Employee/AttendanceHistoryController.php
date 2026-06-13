<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceHistoryController extends Controller
{
    public function index(Request $request)
    {
        $attendances = Attendance::with('schedule.shift')
            ->where('user_id', auth()->id())
            ->when($request->date_from, fn($q) => $q->whereHas('schedule', fn($s) => $s->where('date', '>=', $request->date_from)))
            ->when($request->date_to, fn($q) => $q->whereHas('schedule', fn($s) => $s->where('date', '<=', $request->date_to)))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('employee.attendance.history', compact('attendances'));
    }
}