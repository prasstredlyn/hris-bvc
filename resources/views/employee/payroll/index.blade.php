@extends('layouts.app')
@section('title', 'Slip Gaji Saya | HRIS App')
@section('header_title', 'Slip Gaji Saya')

@section('content')
<!-- Versi Desktop (Tabel) -->
<div class="hidden md:block bg-white rounded-xl shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                <tr>
                    <th class="text-left px-4 py-3">Periode</th>
                    <th class="text-right px-4 py-3">Jam Kerja</th>
                    <th class="text-right px-4 py-3">Terlambat</th>
                    <th class="text-right px-4 py-3">Gaji Bersih</th>
                    <th class="text-center px-4 py-3">Lihat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($details as $d)
                    <tr class="border-t hover:bg-slate-50 transition">
                        <td class="px-4 py-3">
                            @if($d->period)
                                {{ $d->period->start_date->format('d/m/Y') }} - {{ $d->period->end_date->format('d/m/Y') }}
                            @else
                                <span class="text-red-400">Periode tidak valid</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">{{ floor($d->total_worked_minutes/60) }}j {{ $d->total_worked_minutes%60 }}m</td>
                        <td class="px-4 py-3 text-right {{ $d->total_late_minutes > 0 ? 'text-red-500' : '' }}">{{ $d->total_late_minutes }} menit</td>
                        <td class="px-4 py-3 text-right font-bold">Rp{{ number_format($d->net_amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('employee.payroll.show', $d) }}" 
                               class="text-blue-600 text-xs bg-blue-50 px-3 py-2 rounded-lg inline-block hover:bg-blue-100 transition">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-8 text-slate-400">Belum ada slip gaji.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $details->links() }}</div>
</div>

<!-- Versi Mobile (Card) -->
<div class="md:hidden space-y-4">
    @forelse($details as $d)
        <div class="bg-white rounded-xl shadow p-4">
            <div class="flex justify-between items-start mb-3">
                <div>
                    @if($d->period)
                        <p class="text-sm font-semibold text-slate-800">
                            {{ $d->period->start_date->format('d/m/Y') }} - {{ $d->period->end_date->format('d/m/Y') }}
                        </p>
                    @else
                        <p class="text-sm font-semibold text-red-400">Periode tidak valid</p>
                    @endif
                </div>
                <span class="text-lg font-bold text-slate-800">Rp{{ number_format($d->net_amount, 0, ',', '.') }}</span>
            </div>
            <div class="grid grid-cols-2 gap-2 text-sm mb-3">
                <div>
                    <span class="text-slate-500">Jam Kerja:</span>
                    <span class="font-medium">{{ floor($d->total_worked_minutes/60) }}j {{ $d->total_worked_minutes%60 }}m</span>
                </div>
                <div>
                    <span class="text-slate-500">Terlambat:</span>
                    <span class="font-medium {{ $d->total_late_minutes > 0 ? 'text-red-500' : '' }}">
                        {{ $d->total_late_minutes }} menit
                    </span>
                </div>
            </div>
            <a href="{{ route('employee.payroll.show', $d) }}" 
               class="block w-full text-center bg-blue-50 text-blue-600 py-2.5 rounded-lg text-sm font-medium hover:bg-blue-100 transition">
                Lihat Detail Slip
            </a>
        </div>
    @empty
        <div class="text-center py-8 text-slate-400">Belum ada slip gaji.</div>
    @endforelse
    @if($details->hasPages())
        <div class="mt-4">{{ $details->links() }}</div>
    @endif
</div>
@endsection