@extends('layouts.app')
@section('title', 'Riwayat Absensi | HRIS App')
@section('header_title', 'Riwayat Absensi Saya')

@section('content')
{{-- Form Filter --}}
<div class="bg-white rounded-xl shadow p-4 mb-6">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-3 items-end">
        <div>
            <label class="block text-xs text-slate-500 mb-1">Dari</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}"
                   class="border border-slate-200 rounded-lg px-3 py-2.5 text-sm w-full">
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Sampai</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}"
                   class="border border-slate-200 rounded-lg px-3 py-2.5 text-sm w-full">
        </div>
        <div class="flex gap-2 items-end">
            <button type="submit"
                    class="bg-slate-800 text-white px-4 py-2.5 rounded-lg text-sm flex items-center gap-1">
                <span class="material-icons text-sm">filter_list</span> Filter
            </button>
            <a href="{{ route('employee.attendance.history') }}"
               class="text-slate-500 hover:text-slate-700 text-sm py-2.5">Reset</a>
        </div>
    </form>
</div>

<!-- Versi Desktop (Tabel) -->
<div class="hidden md:block bg-white rounded-xl shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                <tr>
                    <th class="text-left px-4 py-3">Tanggal</th>
                    <th class="text-left px-4 py-3">Shift</th>
                    <th class="text-center px-4 py-3">Masuk</th>
                    <th class="text-center px-4 py-3">Pulang</th>
                    <th class="text-center px-4 py-3">Telat</th>
                    <th class="text-center px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $att)
                    <tr class="border-t hover:bg-slate-50">
                        <td class="px-4 py-3">{{ $att->schedule->date->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">{{ $att->schedule->shift->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-center">{{ $att->clock_in?->format('H:i') ?? '-' }}</td>
                        <td class="px-4 py-3 text-center">
                            @if($att->clock_out)
                                {{ $att->clock_out->format('H:i') }}
                                @if($att->clock_out->toDateString() !== $att->schedule->date->toDateString())
                                    <br><span class="text-xs text-slate-400">({{ $att->clock_out->format('d/m') }})</span>
                                @endif
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center {{ $att->late_minutes > 0 ? 'text-red-500' : 'text-green-500' }}">
                            {{ $att->late_minutes }} menit
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($att->clock_in)
                                @if($att->late_minutes > 0)
                                    <span class="bg-red-100 text-red-700 px-2 py-0.5 rounded-full text-xs font-semibold">Terlambat</span>
                                @else
                                    <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded-full text-xs font-semibold">Tepat</span>
                                @endif
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-6 text-slate-400">Belum ada data absensi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $attendances->links() }}</div>
</div>

<!-- Versi Mobile (Card) -->
<div class="md:hidden space-y-4">
    @forelse($attendances as $att)
        <div class="bg-white rounded-xl shadow p-4">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <p class="text-sm font-semibold text-slate-800">{{ $att->schedule->date->format('d/m/Y') }}</p>
                    <p class="text-xs text-slate-500">Shift: {{ $att->schedule->shift->name ?? '-' }}</p>
                </div>
                <div>
                    @if($att->clock_in)
                        @if($att->late_minutes > 0)
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs font-semibold">Terlambat</span>
                        @else
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-semibold">Tepat</span>
                        @endif
                    @else
                        <span class="text-slate-400 text-xs">Belum Absen</span>
                    @endif
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2 text-sm">
                <div>
                    <span class="text-slate-500">Masuk:</span>
                    <span class="font-medium">{{ $att->clock_in?->format('H:i') ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-slate-500">Pulang:</span>
                    <span class="font-medium">
                        @if($att->clock_out)
                            {{ $att->clock_out->format('H:i') }}
                            @if($att->clock_out->toDateString() !== $att->schedule->date->toDateString())
                                <span class="text-xs text-slate-400">({{ $att->clock_out->format('d/m') }})</span>
                            @endif
                        @else
                            -
                        @endif
                    </span>
                </div>
                <div class="col-span-2">
                    <span class="text-slate-500">Keterlambatan:</span>
                    <span class="font-medium {{ $att->late_minutes > 0 ? 'text-red-500' : 'text-green-500' }}">
                        {{ $att->late_minutes }} menit
                    </span>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-8 text-slate-400">Belum ada data absensi.</div>
    @endforelse
    @if($attendances->hasPages())
        <div class="mt-4">{{ $attendances->links() }}</div>
    @endif
</div>
@endsection