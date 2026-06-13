@extends('layouts.app')
@section('title', 'Riwayat Lembur | HRIS App')
@section('header_title', 'Riwayat Lembur Semua Karyawan')

@section('content')
<!-- Filter (selalu tampil) -->
<div class="bg-white rounded-xl shadow p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs text-slate-500 mb-1">Status</label>
            <select name="status" class="border border-slate-200 rounded-lg px-3 py-2 text-sm w-full">
                <option value="">Semua</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Karyawan</label>
            <select name="user_id" class="border border-slate-200 rounded-lg px-3 py-2 text-sm w-full">
                <option value="">Semua</option>
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}" {{ request('user_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-1">
            <span class="material-icons text-sm">filter_list</span> Filter
        </button>
        <a href="{{ route('admin.overtime.history') }}" class="text-slate-500 hover:text-slate-700 text-sm py-2">Reset</a>
    </form>
</div>

<!-- Versi Desktop (Tabel) -->
<div class="hidden md:block bg-white rounded-xl shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                <tr>
                    <th class="text-left px-4 py-3">Karyawan</th>
                    <th class="text-left px-4 py-3">Tanggal</th>
                    <th class="text-center px-4 py-3">Mulai</th>
                    <th class="text-center px-4 py-3">Selesai</th>
                    <th class="text-left px-4 py-3">Alasan</th>
                    <th class="text-left px-4 py-3">PJ</th>
                    <th class="text-center px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($overtimes as $ot)
                    <tr class="border-t hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium">{{ $ot->user->name }}</td>
                        <td class="px-4 py-3">{{ $ot->start_time->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-center">{{ $ot->start_time->format('H:i') }}</td>
                        <td class="px-4 py-3 text-center">{{ $ot->end_time?->format('H:i') ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $ot->reason }}</td>
                        <td class="px-4 py-3">{{ $ot->pic }}</td>
                        <td class="px-4 py-3 text-center">
                            @if($ot->status === 'approved')
                                <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded-full text-xs font-semibold">Disetujui</span>
                            @elseif($ot->status === 'rejected')
                                <span class="bg-red-100 text-red-700 px-2 py-0.5 rounded-full text-xs font-semibold">Ditolak</span>
                            @else
                                <span class="bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full text-xs font-semibold">Menunggu</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-8 text-slate-400">Belum ada data lembur.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $overtimes->links() }}</div>
</div>

<!-- Versi Mobile (Card) -->
<div class="md:hidden space-y-4">
    @forelse($overtimes as $ot)
        <div class="bg-white rounded-xl shadow p-4">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <p class="text-sm font-semibold text-slate-800">{{ $ot->user->name }}</p>
                    <p class="text-xs text-slate-500">{{ $ot->start_time->format('d/m/Y') }}</p>
                </div>
                <div>
                    @if($ot->status === 'approved')
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-semibold">Disetujui</span>
                    @elseif($ot->status === 'rejected')
                        <span class="bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs font-semibold">Ditolak</span>
                    @else
                        <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full text-xs font-semibold">Menunggu</span>
                    @endif
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2 text-sm mb-2">
                <div>
                    <p class="text-xs text-slate-500">Mulai</p>
                    <p class="font-medium">{{ $ot->start_time->format('H:i') }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Selesai</p>
                    <p class="font-medium">{{ $ot->end_time?->format('H:i') ?? '??:??' }}</p>
                </div>
            </div>
            <div class="space-y-1 text-sm">
                <p><span class="text-slate-500">Alasan:</span> {{ $ot->reason }}</p>
                <p><span class="text-slate-500">PJ:</span> {{ $ot->pic }}</p>
            </div>
        </div>
    @empty
        <div class="text-center py-8 text-slate-400">Belum ada data lembur.</div>
    @endforelse
    @if($overtimes->hasPages())
        <div class="mt-4">{{ $overtimes->links() }}</div>
    @endif
</div>
@endsection