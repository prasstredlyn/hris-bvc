@extends('layouts.app')
@section('title', 'Slip Gaji | HRIS App')
@section('header_title', 'Slip Gaji ' . $period->start_date->format('d/m/Y') . ' – ' . $period->end_date->format('d/m/Y'))

@section('content')
<div class="mb-3 flex items-center justify-between">
    <x-back-button :route="route('admin.payroll.index')" />
    @if($period->status === 'draft' && auth()->user()->hasRole('super-admin'))
        <form method="POST" action="{{ route('admin.payroll.finalize', $period) }}" onsubmit="return confirm('Kunci periode ini? Setelah final, slip tidak bisa diubah.')">
            @csrf
            <button class="bg-red-500 text-white px-4 py-1.5 rounded-lg text-sm flex items-center gap-1">
                <span class="material-icons text-sm">lock</span> Finalkan Semua
            </button>
        </form>
    @endif
</div>

<div class="mb-4 flex items-center gap-2 text-sm">
    <span>Status:</span>
    <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $period->status === 'final' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
        {{ ucfirst($period->status) }}
    </span>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="p-4 border-b flex justify-between items-center">
        <p class="text-sm text-slate-500">{{ $details->count() }} slip gaji</p>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                <tr>
                    <th class="text-left px-4 py-3">Karyawan</th>
                    <th class="text-center px-4 py-3">Jam Kerja</th>
                    <th class="text-center px-4 py-3">Terlambat</th>
                    <th class="text-right px-4 py-3">Tarif/Jam</th>
                    <th class="text-right px-4 py-3">Gaji Kotor</th>
                    <th class="text-right px-4 py-3">Potongan</th>
                    <th class="text-right px-4 py-3">Bonus</th>
                    <th class="text-right px-4 py-3 font-semibold">Gaji Bersih</th>
                    <th class="text-center px-4 py-3">Status</th>
                    <th class="text-center px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($details as $d)
                <tr class="border-t hover:bg-slate-50 transition">
                    <td class="px-4 py-3 font-medium">
                        <a href="{{ route('admin.payroll.employee-detail', ['period' => $period->id, 'employee' => $d->user_id]) }}" class="text-blue-600 hover:underline">
                            {{ $d->user->name }}
                        </a>
                    </td>
                    <td class="px-4 py-3 text-center">{{ floor($d->total_worked_minutes / 60) }}j {{ $d->total_worked_minutes % 60 }}m</td>
                    <td class="px-4 py-3 text-center {{ $d->total_late_minutes > 0 ? 'text-red-600' : 'text-green-600' }}">{{ $d->total_late_minutes }} menit</td>
                    <td class="px-4 py-3 text-right font-mono">Rp{{ number_format($d->hourly_rate, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right">Rp{{ number_format($d->gross_amount, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right text-red-500">-Rp{{ number_format($d->deduction_amount, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right text-green-600">+Rp{{ number_format($d->bonus_amount, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right font-bold">Rp{{ number_format($d->net_amount, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-center">
                        @if($d->status === 'draft')
                            <span class="bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full text-xs">Draft</span>
                        @else
                            <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded-full text-xs">Final</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex justify-center gap-1">
                            @if(auth()->user()->hasRole('super-admin') && $period->status === 'draft')
                                {{-- Generate Ulang --}}
                                <form method="POST" action="{{ route('admin.payroll.generate-single', ['period' => $period->id, 'employee' => $d->user_id]) }}" class="inline" onsubmit="return confirm('Generate ulang slip ini? Data sebelumnya akan dihapus.')">
                                    @csrf
                                    <button class="text-xs text-blue-500 hover:underline">Generate Ulang</button>
                                </form>
                                {{-- Approve Satu --}}
                                @if($d->status === 'draft')
                                    <form method="POST" action="{{ route('admin.payroll.approve-detail', ['period' => $period->id, 'detail' => $d->id]) }}" class="inline">
                                        @csrf
                                        <button class="text-xs text-green-500 hover:underline">Approve</button>
                                    </form>
                                @endif
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="10" class="text-center py-8 text-slate-400">Belum ada slip gaji.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Daftar karyawan tanpa slip gaji --}}
    @if($unpaidEmployees->isNotEmpty())
        <div class="border-t p-4">
            <h4 class="font-medium text-slate-700 mb-2 text-sm">Karyawan yang belum memiliki slip gaji di periode ini:</h4>
            <ul class="list-disc list-inside text-sm text-slate-500">
                @foreach($unpaidEmployees as $ue)
                    <li>{{ $ue->name }} ({{ $ue->employee_code }})</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
@endsection