@extends('layouts.app')
@section('title', 'Persetujuan Lembur | HRIS App')
@section('header_title', 'Persetujuan Lembur')

@section('content')
<!-- Filter -->
<div class="bg-white rounded-xl shadow p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div class="w-full sm:w-auto">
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
        <a href="{{ route('admin.overtime.approvals') }}" class="text-slate-500 hover:text-slate-700 text-sm py-2">Reset</a>
    </form>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="p-4 border-b">
        <p class="text-slate-500 text-sm">Lembur yang menunggu persetujuan</p>
    </div>

    <!-- Versi Desktop (Tabel) -->
    <div class="hidden md:block overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                <tr>
                    <th class="text-left px-4 py-3">Karyawan</th>
                    <th class="text-left px-4 py-3">Tanggal</th>
                    <th class="text-center px-4 py-3">Mulai</th>
                    <th class="text-center px-4 py-3">Selesai</th>
                    <th class="text-left px-4 py-3">Alasan</th>
                    <th class="text-left px-4 py-3">PJ</th>
                    <th class="text-center px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($overtimes as $overtime)
                <tr class="border-t hover:bg-slate-50">
                    <td class="px-4 py-3 font-medium">{{ $overtime->user->name }}</td>
                    <td class="px-4 py-3">{{ $overtime->start_time->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 text-center">{{ $overtime->start_time->format('H:i') }}</td>
                    <td class="px-4 py-3 text-center">{{ $overtime->end_time?->format('H:i') ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $overtime->reason }}</td>
                    <td class="px-4 py-3">{{ $overtime->pic }}</td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex justify-center gap-2">
                            <form method="POST" action="{{ route('admin.overtime.approve', $overtime) }}">
                                @csrf
                                <button class="text-xs text-green-600 bg-green-50 px-2 py-1 rounded">Setuju</button>
                            </form>
                            <form method="POST" action="{{ route('admin.overtime.reject', $overtime) }}">
                                @csrf
                                <button class="text-xs text-red-600 bg-red-50 px-2 py-1 rounded">Tolak</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-8 text-slate-400">Tidak ada lembur yang menunggu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Versi Mobile (Card) -->
    <div class="md:hidden space-y-4 p-4">
        @forelse($overtimes as $overtime)
            <div class="bg-white rounded-xl shadow p-4 border">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <p class="text-sm font-semibold text-slate-800">{{ $overtime->user->name }}</p>
                        <p class="text-xs text-slate-500">{{ $overtime->start_time->format('d/m/Y') }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2 text-sm mb-2">
                    <div>
                        <p class="text-xs text-slate-500">Mulai</p>
                        <p class="font-medium">{{ $overtime->start_time->format('H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Selesai</p>
                        <p class="font-medium">{{ $overtime->end_time?->format('H:i') ?? '??:??' }}</p>
                    </div>
                </div>
                <div class="space-y-1 text-sm mb-3">
                    <p><span class="text-slate-500">Alasan:</span> {{ $overtime->reason }}</p>
                    <p><span class="text-slate-500">PJ:</span> {{ $overtime->pic }}</p>
                </div>
                <div class="flex gap-2">
                    <form method="POST" action="{{ route('admin.overtime.approve', $overtime) }}" class="flex-1">
                        @csrf
                        <button class="w-full text-xs text-green-600 bg-green-50 px-3 py-2 rounded">✅ Setuju</button>
                    </form>
                    <form method="POST" action="{{ route('admin.overtime.reject', $overtime) }}" class="flex-1">
                        @csrf
                        <button class="w-full text-xs text-red-600 bg-red-50 px-3 py-2 rounded">❌ Tolak</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center py-8 text-slate-400">Tidak ada lembur yang menunggu.</div>
        @endforelse
    </div>
</div>
@endsection