<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Slip Gaji {{ $employee->name }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #0f172a;
            margin: 0;
            padding: 18px 22px 40px; /* padding bawah untuk footer */
            line-height: 1.3;
            position: relative;
            min-height: 100vh;
            box-sizing: border-box;
        }

        /* ========== KOP SURAT ========== */
        .kop {
            display: flex;
            align-items: center;
            border-bottom: 3px solid #b8860b;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        .kop .logo {
            width: 52px;
            height: 52px;
            background: #0f172a;
            border: 2px solid #b8860b;
            border-radius: 6px;
            margin-right: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 800;
            color: #f59e0b;
            letter-spacing: 1px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }
        .kop .company {
            flex: 1;
        }
        .kop .company h2 {
            margin: 0;
            font-size: 18px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }
        .kop .company p {
            margin: 2px 0 0;
            font-size: 8px;
            color: #475569;
        }
        .kop .info {
            text-align: right;
            font-size: 9px;
            white-space: nowrap;
            border-left: 1px solid #cbd5e1;
            padding-left: 15px;
        }
        .kop .info .slip-title {
            font-size: 16px;
            font-weight: 900;
            color: #b8860b;
            margin-bottom: 4px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }
        .kop .info p {
            margin: 2px 0;
        }

        /* ========== IDENTITAS KARYAWAN ========== */
        .identity-grid {
            display: flex;
            flex-wrap: wrap;
            background: #f1f5f9;
            border-radius: 4px;
            padding: 8px 12px;
            margin-bottom: 10px;
            border: 1px solid #e2e8f0;
        }
        .identity-grid .item {
            flex: 1 1 22%;
            min-width: 100px;
            margin-right: 8px;
        }
        .identity-grid .item:last-child {
            margin-right: 0;
        }
        .identity-grid .label {
            font-size: 7px;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 0.3px;
            margin-bottom: 1px;
        }
        .identity-grid .value {
            font-weight: 700;
            font-size: 10px;
            color: #0f172a;
        }

        /* ========== TABEL RINGKASAN ========== */
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            border: 1px solid #cbd5e1;
        }
        .summary-table thead th {
            background: #0f172a;
            color: #fff;
            padding: 6px 8px;
            font-size: 8.5px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            text-align: left;
            border: 1px solid #0f172a;
        }
        .summary-table thead th.amount-col {
            text-align: right;
        }
        .summary-table td {
            padding: 5px 8px;
            border: 1px solid #e2e8f0;
            font-size: 9.5px;
            background: #fff;
        }
        .summary-table .desc {
            text-align: left;
        }
        .summary-table .amount {
            text-align: right;
            font-weight: 600;
        }
        .summary-table .grand-total td {
            font-weight: 800;
            font-size: 11px;
            background: #fef9e7;
            border-top: 2px solid #b8860b;
            border-bottom: 2px solid #b8860b;
            color: #0f172a;
        }

        .text-red { color: #dc2626; font-weight: 700; }
        .text-green { color: #15803d; }
        .text-blue { color: #1d4ed8; }

        /* ========== DETAIL TABLE ========== */
        .detail-title {
            font-size: 10px;
            font-weight: 700;
            margin: 12px 0 4px;
            padding-bottom: 3px;
            border-bottom: 2px solid #b8860b;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .detail-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #cbd5e1;
        }
        .detail-table thead th {
            background: #334155;
            color: #fff;
            padding: 5px 4px;
            font-size: 8px;
            text-transform: uppercase;
            border: 1px solid #334155;
        }
        .detail-table tbody td {
            padding: 4px;
            border: 1px solid #e2e8f0;
            text-align: center;
            font-size: 9px;
        }
        .detail-table tbody tr:nth-child(even) td {
            background: #f8fafc;
        }
        .detail-table tfoot td {
            font-weight: 700;
            background: #fef9e7;
            border: 1px solid #e2e8f0;
            padding: 5px 4px;
        }
        .detail-table .date-col { text-align: left; }

        .note {
            font-size: 7px;
            color: #94a3b8;
            font-style: italic;
            margin: 4px 0 2px;
        }

        /* ========== TANDA TANGAN ========== */
        .signature {
            margin-top: 28px;
            width: 100%;
        }
        .signature td {
            border: none;
            text-align: center;
            padding: 0 15px;
            font-size: 9px;
        }
        .signature .line {
            margin-top: 38px;
            border-top: 1px solid #0f172a;
            padding-top: 3px;
            font-weight: 700;
        }
        .signature .sub-text {
            font-size: 7px;
            color: #94a3b8;
            margin-top: 2px;
        }

        .closing {
            text-align: center;
            margin-top: 18px;
            font-size: 9px;
            font-style: italic;
            color: #475569;
        }

        /* ========== FOOTER ========== */
        .footer {
            position: absolute;
            bottom: 10px;
            left: 22px;
            right: 22px;
            border-top: 1px solid #cbd5e1;
            padding-top: 6px;
            text-align: center;
            font-size: 8px;
            color: #64748b;
        }
        .footer span {
            margin: 0 6px;
        }
    </style>
</head>
<body>

    <!-- KOP SURAT PROFESIONAL -->
    <div class="kop">
        <div class="logo">VF</div>
        <div class="company">
    <h2>{{ setting('company_name', 'VITA FASHION STORE') }}</h2>
    <p>{{ setting('company_address', 'Jl. Contoh Alamat No. 123, Solo, Jawa Tengah') }}</p>
    <p>Telp: {{ setting('phone', '0812-3456-7890') }} | Email: hr@vitafashion.com</p>
</div>
        <div class="info">
            <div class="slip-title">Slip Gaji</div>
            <p>Periode: {{ $period->start_date->format('d M Y') }} – {{ $period->end_date->format('d M Y') }}</p>
            <p>Tanggal Cetak: {{ now()->format('d M Y') }}</p>
        </div>
    </div>

    <!-- IDENTITAS KARYAWAN -->
    <div class="identity-grid">
        <div class="item">
            <div class="label">Nama Karyawan</div>
            <div class="value">{{ $employee->name }}</div>
        </div>
        <div class="item">
            <div class="label">Kode Karyawan</div>
            <div class="value">{{ $employee->employee_code }}</div>
        </div>
        <div class="item">
            <div class="label">Jabatan</div>
            <div class="value">{{ $employee->position ?? 'Staff' }}</div>
        </div>
        <div class="item">
            <div class="label">Tarif per Jam</div>
            <div class="value">Rp{{ number_format($detail->hourly_rate, 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- RINGKASAN GAJI -->
    <table class="summary-table">
        <thead>
            <tr>
                <th>Deskripsi</th>
                <th class="amount-col">Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="desc">Total Jam Kerja ({{ floor($detail->total_worked_minutes/60) }}j {{ $detail->total_worked_minutes%60 }}m)</td>
                <td class="amount">Rp{{ number_format($detail->gross_amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="desc">Potongan Keterlambatan ({{ $detail->total_late_minutes }} menit)</td>
                <td class="amount text-red">-Rp{{ number_format($detail->deduction_amount, 0, ',', '.') }}</td>
            </tr>
            @if($detail->overtime_amount > 0)
            <tr>
                <td class="desc">Lembur ({{ floor($detail->overtime_minutes/60) }}j {{ $detail->overtime_minutes%60 }}m)</td>
                <td class="amount text-blue">+Rp{{ number_format($detail->overtime_amount, 0, ',', '.') }}</td>
            </tr>
            @endif
            @if($detail->bonuses && $detail->bonuses->isNotEmpty())
                @foreach($detail->bonuses as $bonus)
                <tr>
                    <td class="desc">Bonus: {{ $bonus->note }}</td>
                    <td class="amount text-green">+Rp{{ number_format($bonus->amount, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            @elseif($detail->bonus_amount > 0)
                <tr>
                    <td class="desc">Bonus</td>
                    <td class="amount text-green">+Rp{{ number_format($detail->bonus_amount, 0, ',', '.') }}</td>
                </tr>
            @endif
            <tr class="grand-total">
                <td class="desc">Gaji Bersih</td>
                <td class="amount">Rp{{ number_format($detail->net_amount, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <p class="note">* Potongan dihitung dari total menit keterlambatan × (tarif per jam ÷ 60).</p>

    <!-- DETAIL KEHADIRAN -->
    <div class="detail-title">Detail Kehadiran & Keterlambatan</div>
    <table class="detail-table">
        <thead>
            <tr>
                <th class="date-col">Tanggal</th>
                <th>Shift</th>
                <th>Masuk</th>
                <th>Pulang</th>
                <th>Telat (menit)</th>
            </tr>
        </thead>
        <tbody>
            @php $totalTelat = 0; @endphp
            @foreach($attendances as $att)
                @php $totalTelat += $att->late_minutes; @endphp
                <tr>
                    <td class="date-col">{{ $att->schedule->date->format('d/m') }}</td>
                    <td>{{ $att->schedule->shift->name ?? '-' }}</td>
                    <td>{{ $att->clock_in?->format('H:i') ?? '-' }}</td>
                    <td>{{ $att->clock_out?->format('H:i') ?? '-' }}</td>
                    <td class="{{ $att->late_minutes > 0 ? 'text-red' : 'text-green' }}">
                        {{ $att->late_minutes }}
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" style="text-align:right;">Total Keterlambatan</td>
                <td class="text-red">{{ $totalTelat }} menit</td>
            </tr>
        </tfoot>
    </table>

    <!-- KALIMAT PENUTUP -->
    <div class="closing">
        "Terima kasih atas dedikasi dan kerja keras Anda. Semoga sukses selalu."
    </div>

    <!-- TANDA TANGAN -->
    <table class="signature">
        <tr>
            <td width="50%">
                <p style="margin-bottom:2px;">Diterima oleh,</p>
                <p class="line">{{ $employee->name }}</p>
                <p class="sub-text">(Tanda tangan &amp; tanggal)</p>
            </td>
            <td width="50%">
                <p style="margin-bottom:2px;">Disetujui oleh,</p>
                <p class="line">HRD / Manajer</p>
                <p class="sub-text">(Tanda tangan &amp; tanggal)</p>
            </td>
        </tr>
    </table>

    <!-- FOOTER -->
    <div class="footer">
        <span>&copy; {{ now()->year }} Vita Fashion Store. All rights reserved.</span>
        <span>|</span>
        <span>Develop by prasstredlyn</span>
        <span>|</span>
        <span>Dicetak oleh: HRD</span>
    </div>

</body>
</html>