@extends('layouts.app')
@section('title', 'Detail Slip Gaji | HRIS App')
@section('header_title', 'Slip Gaji ' . $detail->period->start_date->format('d/m/Y') . ' - ' . $detail->period->end_date->format('d/m/Y'))

@section('content')
<div class="max-w-3xl mx-auto">
    <x-back-button :route="route('employee.payroll.index')" />
    <div class="bg-white rounded-2xl shadow p-6">
        <div class="grid grid-cols-2 gap-4 text-sm mb-6">
            <div>
                <p class="text-slate-500">Nama</p>
                <p class="font-semibold">{{ $detail->user->name }}</p>
            </div>
            <div>
                <p class="text-slate-500">Tarif/Jam</p>
                <p class="font-semibold">Rp{{ number_format($detail->hourly_rate, 0, ',', '.') }}</p>
            </div>
            <div>
                <p class="text-slate-500">Total Jam Kerja</p>
                <p class="font-semibold">{{ floor($detail->total_worked_minutes/60) }}j {{ $detail->total_worked_minutes%60 }}m</p>
            </div>
            <div>
                <p class="text-slate-500">Total Keterlambatan</p>
                <p class="font-semibold {{ $detail->total_late_minutes > 0 ? 'text-red-500' : '' }}">{{ $detail->total_late_minutes }} menit</p>
            </div>
        </div>

        <div class="bg-slate-50 rounded-xl p-4 mb-6">
            <table class="w-full text-sm">
                <tr>
                    <td class="py-1">Gaji Kotor</td>
                    <td class="py-1 text-right">Rp{{ number_format($detail->gross_amount, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="py-1 text-red-500">Potongan Keterlambatan ({{ $detail->total_late_minutes }} menit)</td>
                    <td class="py-1 text-right text-red-500">-Rp{{ number_format($detail->deduction_amount, 0, ',', '.') }}</td>
                </tr>
                {{-- Lembur --}}
                <tr>
                    <td class="py-1 text-blue-600">Lembur</td>
                    <td class="py-1 text-right text-blue-600">+Rp{{ number_format($detail->overtime_amount ?? 0, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="py-1 text-green-600">Bonus</td>
                    <td class="py-1 text-right text-green-600">+Rp{{ number_format($detail->bonus_amount, 0, ',', '.') }}</td>
                </tr>
                <tr class="border-t font-bold text-lg">
                    <td class="py-2">Gaji Bersih</td>
                    <td class="py-2 text-right">Rp{{ number_format($detail->net_amount, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>

        <h4 class="font-semibold mb-2">Detail Keterlambatan per Hari</h4>
        <table class="min-w-full text-xs border">
            <thead class="bg-slate-100">
                <tr>
                    <th class="px-2 py-1">Tanggal</th>
                    <th class="px-2 py-1">Shift</th>
                    <th class="px-2 py-1">Masuk</th>
                    <th class="px-2 py-1">Pulang</th>
                    <th class="px-2 py-1">Telat</th>
                </tr>
            </thead>
            <tbody>
                @php $totalTelat = 0; @endphp
                @foreach($attendances as $att)
                    @php $totalTelat += $att->late_minutes; @endphp
                    <tr class="border-t">
                        <td class="px-2 py-1">{{ $att->schedule->date->format('d/m') }}</td>
                        <td class="px-2 py-1">{{ $att->schedule->shift->name ?? '-' }}</td>
                        <td class="px-2 py-1">{{ $att->clock_in?->format('H:i') ?? '-' }}</td>
                        <td class="px-2 py-1">{{ $att->clock_out?->format('H:i') ?? '-' }}</td>
                        <td class="px-2 py-1 text-center {{ $att->late_minutes > 0 ? 'text-red-500 font-medium' : 'text-green-500' }}">{{ $att->late_minutes }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="border-t font-semibold bg-slate-50">
                    <td colspan="4" class="px-2 py-1 text-right">Total:</td>
                    <td class="px-2 py-1 text-center text-red-600">{{ $totalTelat }} menit</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection