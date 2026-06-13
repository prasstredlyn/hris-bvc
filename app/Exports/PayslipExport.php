<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class PayslipExport implements FromArray, WithHeadings, ShouldAutoSize
{
    protected $detail;
    protected $attendances;

    public function __construct($detail, $attendances)
    {
        $this->detail = $detail;
        $this->attendances = $attendances;
    }

    public function array(): array
    {
        $detail = $this->detail;
        $period = $detail->period;

        $data = [];
        $data[] = ['SLIP GAJI', '', ''];
        $data[] = ['Nama', $detail->user->name ?? '', ''];
        $data[] = ['Kode', $detail->user->employee_code ?? '', ''];
        $data[] = ['Periode', optional($period)->start_date ? $period->start_date->format('d/m/Y') . ' - ' . $period->end_date->format('d/m/Y') : '-'];
        $data[] = ['Tarif/Jam', 'Rp ' . number_format($detail->hourly_rate, 0, ',', '.'), ''];
        $data[] = ['', '', ''];
        $data[] = ['Total Jam Kerja', floor($detail->total_worked_minutes/60) . ' jam ' . ($detail->total_worked_minutes%60) . ' menit', ''];
        $data[] = ['Gaji Kotor', 'Rp ' . number_format($detail->gross_amount, 0, ',', '.'), ''];
        $data[] = ['Potongan Keterlambatan (' . $detail->total_late_minutes . ' menit)', '-Rp ' . number_format($detail->deduction_amount, 0, ',', '.'), ''];

        // Lembur
        if ($detail->overtime_amount > 0) {
            $data[] = ['Lembur (' . floor($detail->overtime_minutes/60) . ' jam ' . ($detail->overtime_minutes%60) . ' menit)', '+Rp ' . number_format($detail->overtime_amount, 0, ',', '.'), ''];
        }

        // Bonus
        if ($detail->bonus_amount > 0) {
            $data[] = ['Bonus', '+Rp ' . number_format($detail->bonus_amount, 0, ',', '.'), ''];
        }

        $data[] = ['Gaji Bersih', 'Rp ' . number_format($detail->net_amount, 0, ',', '.'), ''];
        $data[] = ['', '', ''];
        $data[] = ['Detail Kehadiran', '', ''];
        $data[] = ['Tanggal', 'Shift', 'Masuk', 'Pulang', 'Telat (menit)'];

        $totalTelat = 0;
        foreach ($this->attendances as $att) {
            $totalTelat += $att->late_minutes;
            $data[] = [
                $att->schedule->date->format('d/m/Y'),
                $att->schedule->shift->name ?? '-',
                $att->clock_in?->format('H:i') ?? '-',
                $att->clock_out?->format('H:i') ?? '-',
                $att->late_minutes,
            ];
        }

        $data[] = ['', '', '', 'Total Keterlambatan:', $totalTelat . ' menit'];
        $data[] = ['', '', ''];
        $data[] = ['Terima kasih atas kerja keras Anda.', '', ''];
        $data[] = ['', '', ''];
        $data[] = ['Diterima oleh,', '', 'Disetujui oleh,'];
        $data[] = [$detail->user->name ?? '', '', 'HRD / Manajer'];
        $data[] = ['(Tanda tangan & tanggal)', '', '(Tanda tangan & tanggal)'];

        return $data;
    }

    public function headings(): array
    {
        return [];
    }
}