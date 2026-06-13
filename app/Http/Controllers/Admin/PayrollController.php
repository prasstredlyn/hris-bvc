<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Bonus;
use App\Models\Overtime;
use App\Models\PayrollPeriod;
use App\Models\PayrollDetail;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PayslipExport;
use App\Services\NotificationService;
use App\Models\Setting;

class PayrollController extends Controller
{
    public function index()
    {
        $periods = PayrollPeriod::withCount('details')
            ->orderByDesc('start_date')
            ->paginate(10);

        return view('admin.payroll.index', compact('periods'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ]);

        $period = PayrollPeriod::create([
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'status'     => 'draft',
        ]);

        $employees = User::role('employee')->get();

        foreach ($employees as $user) {
            $attendances = Attendance::where('user_id', $user->id)
                ->whereHas('schedule', function ($q) use ($request) {
                    $q->whereBetween('date', [$request->start_date, $request->end_date]);
                })
                ->get();

            $totalWorkedMinutes = 0;
            $totalLateMinutes = 0;

            foreach ($attendances as $att) {
                if ($att->clock_in && $att->clock_out) {
                    $dateStr = $att->schedule->date->format('Y-m-d');
                    $shiftStart = Carbon::parse($dateStr . ' ' . $att->schedule->shift->start_time);
                    $shiftEnd   = Carbon::parse($dateStr . ' ' . $att->schedule->shift->end_time);

                    if ($shiftEnd->lt($shiftStart)) {
                        $shiftEnd->addDay();
                    }

                    $clockIn  = max($att->clock_in, $shiftStart);
                    $clockOut = min($att->clock_out, $shiftEnd);

                    $worked = max(0, $clockIn->diffInMinutes($clockOut));
                    $totalWorkedMinutes += $worked;
                }
                $totalLateMinutes += $att->late_minutes;
            }

            $rate = $user->latestHourlyRate()
                ->where('effective_date', '<=', $request->end_date)
                ->first();

            $hourlyRate = $rate ? $rate->hourly_rate : 0;
            $gross = ($totalWorkedMinutes / 60) * $hourlyRate;
            $deduction = ($totalLateMinutes / 60) * $hourlyRate;
            $net = $gross - $deduction;

            // Hitung lembur yang sudah disetujui
            $overtimeMinutes = Overtime::where('user_id', $user->id)
                ->where('status', 'approved')
                ->whereBetween('start_time', [$request->start_date, $request->end_date])
                ->get()
                ->sum(function ($ot) {
                    return $ot->end_time ? $ot->start_time->diffInMinutes($ot->end_time) : 0;
                });

           $overtimeRate = (float) Setting::getValue('overtime_rate', 1.0);
$overtimeAmount = ($overtimeMinutes / 60) * $hourlyRate * $overtimeRate;
            $net += $overtimeAmount;

            PayrollDetail::create([
                'user_id'              => $user->id,
                'payroll_period_id'    => $period->id,
                'total_worked_minutes' => $totalWorkedMinutes,
                'total_late_minutes'   => $totalLateMinutes,
                'hourly_rate'          => $hourlyRate,
                'gross_amount'         => $gross,
                'deduction_amount'     => $deduction,
                'bonus_amount'         => 0,
                'overtime_minutes'     => $overtimeMinutes,
                'overtime_amount'      => $overtimeAmount,
                'net_amount'           => $net,
                'status'               => 'draft',
            ]);

            NotificationService::createForUser($user, 'Slip Gaji Baru', 'Slip gaji periode ' . $period->start_date->format('d/m/Y') . ' siap.', route('employee.payroll.show', $user->id));
        }

        return redirect()->route('admin.payroll.show', $period->id)
            ->with('success', 'Slip gaji periode berhasil dibuat.');
    }

    public function show(PayrollPeriod $period)
    {
        $details = PayrollDetail::where('payroll_period_id', $period->id)
            ->with('user')
            ->orderBy('net_amount', 'desc')
            ->get();

        $paidUserIds = $details->pluck('user_id')->toArray();
        $unpaidEmployees = User::role('employee')->whereNotIn('id', $paidUserIds)->get();

        return view('admin.payroll.show', compact('period', 'details', 'unpaidEmployees'));
    }

    public function generateSingle(Request $request, PayrollPeriod $period, User $employee)
    {
        PayrollDetail::where('payroll_period_id', $period->id)
            ->where('user_id', $employee->id)
            ->delete();

        $attendances = Attendance::where('user_id', $employee->id)
            ->whereHas('schedule', fn($q) => $q->whereBetween('date', [$period->start_date, $period->end_date]))
            ->get();

        $totalWorkedMinutes = 0;
        $totalLateMinutes = 0;
        foreach ($attendances as $att) {
            if ($att->clock_in && $att->clock_out) {
                $dateStr = $att->schedule->date->format('Y-m-d');
                $shiftStart = Carbon::parse($dateStr . ' ' . $att->schedule->shift->start_time);
                $shiftEnd   = Carbon::parse($dateStr . ' ' . $att->schedule->shift->end_time);

                if ($shiftEnd->lt($shiftStart)) {
                    $shiftEnd->addDay();
                }

                $clockIn  = max($att->clock_in, $shiftStart);
                $clockOut = min($att->clock_out, $shiftEnd);

                $worked = max(0, $clockIn->diffInMinutes($clockOut));
                $totalWorkedMinutes += $worked;
            }
            $totalLateMinutes += $att->late_minutes;
        }

        $rate = $employee->latestHourlyRate()
            ->where('effective_date', '<=', $period->end_date)
            ->first();
        $hourlyRate = $rate ? $rate->hourly_rate : 0;
        $gross = ($totalWorkedMinutes / 60) * $hourlyRate;
        $deduction = ($totalLateMinutes / 60) * $hourlyRate;
        $net = $gross - $deduction;

        // Hitung lembur yang sudah disetujui
        $overtimeMinutes = Overtime::where('user_id', $employee->id)
            ->where('status', 'approved')
            ->whereBetween('start_time', [$period->start_date, $period->end_date])
            ->get()
            ->sum(function ($ot) {
                return $ot->end_time ? $ot->start_time->diffInMinutes($ot->end_time) : 0;
            });

        $overtimeRate = (float) Setting::getValue('overtime_rate', 1.0);
$overtimeAmount = ($overtimeMinutes / 60) * $hourlyRate * $overtimeRate;
        $net += $overtimeAmount;

        PayrollDetail::create([
            'user_id'              => $employee->id,
            'payroll_period_id'    => $period->id,
            'total_worked_minutes' => $totalWorkedMinutes,
            'total_late_minutes'   => $totalLateMinutes,
            'hourly_rate'          => $hourlyRate,
            'gross_amount'         => $gross,
            'deduction_amount'     => $deduction,
            'bonus_amount'         => 0,
            'overtime_minutes'     => $overtimeMinutes,
            'overtime_amount'      => $overtimeAmount,
            'net_amount'           => $net,
            'status'               => 'draft',
        ]);

        return back()->with('success', 'Slip untuk ' . $employee->name . ' berhasil digenerate ulang.');
    }

    public function approveDetail(PayrollPeriod $period, PayrollDetail $detail)
    {
        $detail->update(['status' => 'final']);
        return back()->with('success', 'Slip untuk ' . $detail->user->name . ' telah disetujui.');
    }

    public function approveAll(PayrollPeriod $period)
    {
        PayrollDetail::where('payroll_period_id', $period->id)->update(['status' => 'final']);
        $period->update(['status' => 'final']);
        return back()->with('success', 'Semua slip telah disetujui.');
    }

    public function employeeDetail(PayrollPeriod $period, User $employee)
    {
        $detail = PayrollDetail::with('bonuses')
            ->where('payroll_period_id', $period->id)
            ->where('user_id', $employee->id)
            ->with('user')
            ->firstOrFail();

        $attendances = Attendance::where('user_id', $employee->id)
            ->whereHas('schedule', function ($q) use ($period) {
                $q->whereBetween('date', [$period->start_date, $period->end_date]);
            })
            ->with('schedule.shift')
            ->get();

        return view('admin.payroll.employee-detail', compact('period', 'detail', 'attendances', 'employee'));
    }

    public function addBonus(Request $request, PayrollPeriod $period, User $employee)
    {
        $request->validate([
            'note' => 'required|string|max:100',
            'amount' => 'required|numeric|min:1',
        ]);

        $detail = PayrollDetail::where('payroll_period_id', $period->id)
                    ->where('user_id', $employee->id)
                    ->firstOrFail();

        if ($detail->status === 'final') {
            return back()->with('error', 'Slip sudah final, bonus tidak dapat ditambahkan.');
        }

        $detail->bonuses()->create([
            'note' => $request->note,
            'amount' => $request->amount,
        ]);

        $this->recalculateNet($detail);

        return back()->with('success', 'Bonus berhasil ditambahkan.');
    }

    public function deleteBonus(PayrollPeriod $period, User $employee, Bonus $bonus)
    {
        $detail = PayrollDetail::where('payroll_period_id', $period->id)
                    ->where('user_id', $employee->id)
                    ->firstOrFail();

        if ($detail->status === 'final') {
            return back()->with('error', 'Slip sudah final, bonus tidak dapat dihapus.');
        }

        $bonus->delete();
        $this->recalculateNet($detail);

        return back()->with('success', 'Bonus dihapus.');
    }

    private function recalculateNet(PayrollDetail $detail)
    {
        $totalBonus = $detail->bonuses()->sum('amount');
        $net = $detail->gross_amount - $detail->deduction_amount + $detail->overtime_amount + $totalBonus;

        $detail->update([
            'bonus_amount' => $totalBonus,
            'net_amount' => $net,
        ]);
    }

    public function destroy(PayrollPeriod $period)
    {
        if ($period->status === 'final') {
            return back()->with('error', 'Periode yang sudah final tidak dapat dihapus.');
        }

        $period->delete();

        return redirect()->route('admin.payroll.index')
            ->with('success', 'Periode dan seluruh slip gaji di dalamnya berhasil dihapus.');
    }

    public function exportPdf(PayrollPeriod $period, User $employee)
    {
        $detail = PayrollDetail::with('period')
                    ->where('payroll_period_id', $period->id)
                    ->where('user_id', $employee->id)
                    ->firstOrFail();

        $attendances = Attendance::where('user_id', $employee->id)
            ->whereHas('schedule', fn($q) => $q->whereBetween('date', [$period->start_date, $period->end_date]))
            ->with('schedule.shift')
            ->get();

        $pdf = Pdf::loadView('admin.payroll.pdf-slip', compact('period', 'detail', 'attendances', 'employee'))
                  ->setPaper('a4', 'portrait');

        return $pdf->download('Slip-Gaji-' . str_replace(' ', '-', $employee->name) . '-' . $period->start_date->format('M-Y') . '.pdf');
    }

    public function exportExcel(PayrollPeriod $period, User $employee)
    {
        $detail = PayrollDetail::with('period')
                    ->where('payroll_period_id', $period->id)
                    ->where('user_id', $employee->id)
                    ->firstOrFail();

        $attendances = Attendance::where('user_id', $employee->id)
            ->whereHas('schedule', fn($q) => $q->whereBetween('date', [$period->start_date, $period->end_date]))
            ->with('schedule.shift')
            ->get();

        return Excel::download(new PayslipExport($detail, $attendances), 'Slip-Gaji-' . $employee->name . '.xlsx');
    }

    public function overtimeApprovals(Request $request)
    {
        $query = Overtime::with('user')
            ->where('status', 'pending')
            ->orderByDesc('start_time');

        // Jika manajer, hanya lihat lembur bawahan
        if (auth()->user()->hasRole('manager')) {
            $subordinates = User::where('manager_id', auth()->id())->pluck('id');
            $query->whereIn('user_id', $subordinates);
        }

        // Filter berdasarkan karyawan (dropdown)
        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        $overtimes = $query->paginate(20)->withQueryString();

        // Untuk dropdown filter, sesuaikan dengan role
        if (auth()->user()->hasRole('manager')) {
            $employees = User::where('manager_id', auth()->id())
                ->role('employee')
                ->orderBy('name')
                ->get();
        } else {
            $employees = User::role('employee')->orderBy('name')->get();
        }

        return view('admin.payroll.overtime-approvals', compact('overtimes', 'employees'));
    }

    public function approveOvertime(Overtime $overtime)
    {
        $overtime->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Lembur disetujui.');
    }

    public function rejectOvertime(Overtime $overtime)
    {
        $overtime->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Lembur ditolak.');
    }

    public function overtimeHistoryAll(Request $request)
    {
        $query = Overtime::with('user')
            ->orderByDesc('start_time');

        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        $overtimes = $query->paginate(20)->withQueryString();
        $employees = User::role('employee')->orderBy('name')->get();

        return view('admin.payroll.overtime-history', compact('overtimes', 'employees'));
    }


    public function exportRulesPdf()
{
    $pdf = Pdf::loadView('rules')
              ->setPaper('a4', 'portrait');
    
    return $pdf->download('Aturan-Selfie-AbsensiVFS.pdf');
}
}