<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Absensi</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 4px; text-align: center; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Rekap Absensi</h2>
    <table>
        <thead>
            <tr>
                <th>Karyawan</th>
                <th>Tanggal</th>
                <th>Shift</th>
                <th>Masuk</th>
                <th>Pulang</th>
                <th>Telat (menit)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attendances as $att)
            <tr>
                <td>{{ $att->user->name }}</td>
                <td>{{ $att->schedule->date->format('d/m/Y') }}</td>
                <td>{{ $att->schedule->shift->name ?? '-' }}</td>
                <td>{{ $att->clock_in?->format('H:i') ?? '-' }}</td>
                <td>{{ $att->clock_out?->format('H:i') ?? '-' }}</td>
                <td>{{ $att->late_minutes }}</td>
                <td>{{ $att->late_minutes > 0 ? 'Terlambat' : 'Tepat' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>