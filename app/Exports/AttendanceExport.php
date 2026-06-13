<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class AttendanceExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle
{
    protected $attendances;

    public function __construct($attendances)
    {
        $this->attendances = $attendances;
    }

    public function title(): string
    {
        return 'Rekap Kehadiran';
    }

    public function collection()
    {
        return $this->attendances;
    }

    public function headings(): array
    {
        return ['Karyawan', 'Tanggal', 'Shift', 'Masuk', 'Pulang', 'Telat (menit)', 'Status'];
    }

    public function map($attendance): array
    {
        return [
            $attendance->user->name,
            $attendance->schedule->date->format('d/m/Y'),
            $attendance->schedule->shift->name ?? '-',
            $attendance->clock_in?->format('H:i') ?? '-',
            $attendance->clock_out?->format('H:i') ?? '-',
            $attendance->late_minutes,
            $attendance->late_minutes > 0 ? 'Terlambat' : 'Tepat',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Judul di atas tabel
        $sheet->mergeCells('A1:G1');
        $sheet->setCellValue('A1', 'REKAP KEHADIRAN KARYAWAN');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Spasi kosong
        $sheet->mergeCells('A2:G2');
        $sheet->setCellValue('A2', '');

        // Headings dimulai dari baris ke-3
        $sheet->fromArray($this->headings(), null, 'A3');

        // Data dimulai dari baris ke-4
        $row = 4;
        foreach ($this->collection() as $item) {
            $sheet->fromArray($this->map($item), null, "A{$row}");
            $row++;
        }

        // Style untuk heading (baris 3)
        $headerStyle = $sheet->getStyle('A3:G3');
        $headerStyle->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFFFFF'));
        $headerStyle->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setRGB('0F172A');
        $headerStyle->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Border untuk semua sel data
        $dataRange = 'A3:G' . ($row - 1);
        $sheet->getStyle($dataRange)->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN)
            ->getColor()->setRGB('CBD5E1');

        // Alignment tengah untuk semua kolom
        $sheet->getStyle('B3:G' . ($row - 1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        return [];
    }
}