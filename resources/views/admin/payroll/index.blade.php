@extends('layouts.app')
@section('title', 'Penggajian | HRIS App')
@section('header_title', 'Periode Penggajian (Admin)')

@section('content')
{{-- Form Buat Periode (hanya Super Admin) --}}
@if(auth()->user()->hasRole('super-admin'))
    <div class="mb-6 bg-white rounded-xl shadow p-6">
        <h3 class="text-lg font-semibold text-slate-800 mb-3">Buat Periode Baru</h3>
        <form method="POST" action="{{ route('admin.payroll.generate') }}" class="flex flex-wrap gap-3 items-end">
            @csrf
            <div>
                <label class="block text-xs text-slate-500 mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" required class="border border-slate-200 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Tanggal Akhir</label>
                <input type="date" name="end_date" required class="border border-slate-200 rounded-lg px-3 py-2 text-sm">
            </div>
            <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white px-5 py-2 rounded-lg text-sm flex items-center gap-1">
                <span class="material-icons text-sm">calculate</span> Generate Slip Gaji
            </button>
        </form>
    </div>
@endif

{{-- Statistik Ringkas --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow p-4 flex items-center gap-3">
        <div class="bg-blue-100 p-3 rounded-full"><span class="material-icons text-blue-600">receipt_long</span></div>
        <div>
            <p class="text-xs text-slate-500">Total Periode</p>
            <p class="text-xl font-bold text-slate-800">{{ $periods->total() }}</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow p-4 flex items-center gap-3">
        <div class="bg-green-100 p-3 rounded-full"><span class="material-icons text-green-600">check_circle</span></div>
        <div>
            <p class="text-xs text-slate-500">Periode Final</p>
            <p class="text-xl font-bold text-slate-800">{{ $periods->where('status','final')->count() }}</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow p-4 flex items-center gap-3">
        <div class="bg-yellow-100 p-3 rounded-full"><span class="material-icons text-yellow-600">edit</span></div>
        <div>
            <p class="text-xs text-slate-500">Periode Draft</p>
            <p class="text-xl font-bold text-slate-800">{{ $periods->where('status','draft')->count() }}</p>
        </div>
    </div>
</div>

{{-- Tabel Periode --}}
<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="p-4 border-b flex justify-between items-center">
        <p class="text-slate-500 text-sm">{{ $periods->total() }} periode</p>
        @if(auth()->user()->hasRole('super-admin'))
            <span class="text-xs text-slate-400">Anda dapat mengelola semua periode di bawah.</span>
        @endif
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                <tr>
                    <th class="text-left px-4 py-3">Periode</th>
                    <th class="text-center px-4 py-3">Jumlah Slip</th>
                    <th class="text-center px-4 py-3">Status</th>
                    <th class="text-center px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($periods as $period)
                <tr class="border-t hover:bg-slate-50 transition">
                    <td class="px-4 py-3 font-medium">{{ $period->start_date->format('d/m/Y') }} – {{ $period->end_date->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 text-center">{{ $period->details_count }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $period->status == 'final' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ ucfirst($period->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex justify-center gap-2 items-center">
                            <a href="{{ route('admin.payroll.show', $period) }}" class="text-blue-600 hover:text-blue-800 text-xs bg-blue-50 px-2 py-1 rounded">
                                Lihat
                            </a>
                            @if(auth()->user()->hasRole('super-admin') && $period->status === 'draft')
                                <form method="POST" action="{{ route('admin.payroll.approve-all', $period) }}" class="inline">
                                    @csrf
                                    <button type="submit" title="Finalkan semua slip" class="text-green-600 hover:text-green-800 text-xs bg-green-50 px-2 py-1 rounded flex items-center gap-1">
                                        <span class="material-icons text-sm">lock</span> Finalkan
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.payroll.destroy', $period) }}"
                                      onsubmit="return confirm('⚠️ PERINGATAN!\n\nMenghapus periode ini akan menghapus SEMUA slip gaji di dalamnya.\nData tidak bisa dikembalikan.\n\nKlik OK untuk melanjutkan.')"
                                      class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-xs bg-red-50 px-2 py-1 rounded">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-8 text-slate-400">
                        <span class="material-icons text-3xl mb-2 block">receipt_long</span>
                        Belum ada periode penggajian.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t">
        {{ $periods->links() }}
    </div>
</div>
@endsection