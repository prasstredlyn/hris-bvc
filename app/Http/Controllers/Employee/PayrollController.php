<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\PayrollDetail;

class PayrollController extends Controller
{
    public function index()
    {
        $details = PayrollDetail::where('user_id', auth()->id())
            ->where('status', 'final')  // ← hanya yang sudah final
            ->with('period')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('employee.payroll.index', compact('details'));
    }

    public function show(PayrollDetail $detail)
    {
        // Pastikan slip milik user yang login
        if ($detail->user_id !== auth()->id()) {
            abort(403);
        }

        // Cegah akses jika belum final
        if ($detail->status !== 'final') {
            return redirect()->route('employee.payroll.index')
                ->with('error', 'Slip gaji ini belum disetujui dan tidak dapat ditampilkan.');
        }

        $detail->load('period', 'user');

        $attendances = Attendance::where('user_id', auth()->id())
            ->whereHas('schedule', fn($q) => $q->whereBetween('date', [
                $detail->period->start_date,
                $detail->period->end_date
            ]))
            ->with('schedule.shift')
            ->get();

        return view('employee.payroll.show', compact('detail', 'attendances'));
    }
}