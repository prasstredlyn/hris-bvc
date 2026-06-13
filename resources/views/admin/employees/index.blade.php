@extends('layouts.app')
@section('title', 'Karyawan | HRIS App')
@section('header_title', 'Data Karyawan')

@section('content')
<div class="bg-white rounded-xl shadow overflow-hidden">
    {{-- Header: Pencarian & Tombol Tambah (responsif) --}}
    <div class="p-4 border-b flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <div class="text-slate-500 text-sm">
            {{ $users->total() }} karyawan
        </div>
        <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
            <form method="GET" class="flex w-full sm:w-auto">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / kode / email..." 
                    class="border border-slate-200 rounded-lg px-3 py-2.5 text-sm w-full sm:w-64">
                <button type="submit" class="ml-2 bg-slate-800 text-white px-3 py-2.5 rounded-lg text-sm flex items-center gap-1">
                    <span class="material-icons text-sm">search</span> Cari
                </button>
                @if(request('search'))
                    <a href="{{ route('admin.employees.index') }}" class="ml-2 text-slate-400 hover:text-slate-600 self-center">
                        <span class="material-icons text-sm">close</span>
                    </a>
                @endif
            </form>
            <a href="{{ route('admin.employees.create') }}" 
                class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2.5 rounded-lg text-sm flex items-center gap-1 self-start sm:self-auto">
                <span class="material-icons text-sm">person_add</span> Tambah
            </a>
        </div>
    </div>

    {{-- Versi Desktop (Tabel) --}}
    <div class="hidden md:block">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                    <tr>
                        <th class="text-center px-2 py-3">Foto</th>
                        <th class="text-left px-4 py-3">Nama</th>
                        <th class="text-left px-4 py-3 hidden md:table-cell">Kode</th>
                        <th class="text-left px-4 py-3 hidden md:table-cell">Email</th>
                        <th class="text-left px-4 py-3 hidden lg:table-cell">Manajer</th>
                        <th class="text-left px-4 py-3 hidden lg:table-cell">Posisi</th>
                        <th class="text-right px-4 py-3">Gaji/Bulan</th>
                        <th class="text-right px-4 py-3">Tarif/Jam</th>
                        <th class="text-center px-4 py-3 hidden sm:table-cell">Libur</th>
                        <th class="text-center px-4 py-3">Status</th>
                        <th class="text-center px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                    <tr class="border-t hover:bg-slate-50 transition">
                        {{-- Foto --}}
                        <td class="px-2 py-2 text-center">
                            @if($user->profile_photo)
                                <img src="{{ asset('storage/'.$user->profile_photo) }}" class="w-8 h-8 rounded-full object-cover mx-auto">
                            @else
                                <div class="w-8 h-8 bg-slate-200 text-slate-500 rounded-full flex items-center justify-center mx-auto text-xs font-bold">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-medium">{{ $user->name }}</td>
                        <td class="px-4 py-3 text-slate-500 hidden md:table-cell">{{ $user->employee_code }}</td>
                        <td class="px-4 py-3 text-slate-500 hidden md:table-cell">{{ $user->email }}</td>
                        <td class="px-4 py-3 text-slate-500 hidden lg:table-cell">{{ $user->manager?->name ?? '-' }}</td>
                        <td class="px-4 py-3 hidden lg:table-cell">
                            @if($user->position)
                                <span class="bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full text-xs font-medium">{{ $user->position }}</span>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right {{ $user->monthly_salary ? 'font-semibold' : 'text-slate-400' }}">
                            {{ $user->monthly_salary ? 'Rp '.number_format($user->monthly_salary) : '-' }}
                        </td>
                        <td class="px-4 py-3 text-right font-mono tabular-nums">Rp{{ number_format($user->latestHourlyRate?->hourly_rate ?? 0) }}</td>
                        <td class="px-4 py-3 text-center hidden sm:table-cell">
                            @if(isset($user->weekly_off_day))
                                @php $days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu']; @endphp
                                <span class="bg-slate-100 text-slate-600 px-2 py-0.5 rounded text-xs">{{ $days[$user->weekly_off_day] }}</span>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($user->employment_status === 'Tetap')
                                <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded-full text-xs">{{ $user->employment_status }}</span>
                            @elseif($user->employment_status === 'Kontrak')
                                <span class="bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full text-xs">{{ $user->employment_status }}</span>
                            @elseif($user->employment_status === 'Magang')
                                <span class="bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full text-xs">{{ $user->employment_status }}</span>
                            @elseif($user->employment_status === 'Resign')
                                <span class="bg-red-100 text-red-700 px-2 py-0.5 rounded-full text-xs">{{ $user->employment_status }}</span>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
    <div class="flex justify-center gap-1">
        <a href="{{ route('admin.employees.show', $user) }}" 
           class="text-slate-600 hover:text-slate-800 text-xs bg-slate-100 px-3 py-2 rounded-lg">
            Lihat
        </a>
        <a href="{{ route('admin.employees.edit', $user) }}" 
           class="text-blue-600 hover:text-blue-800 text-xs bg-blue-50 px-3 py-2 rounded-lg">
            Edit
        </a>
        <form method="POST" action="{{ route('admin.employees.destroy', $user) }}" 
              onsubmit="return confirm('Hapus karyawan {{ $user->name }}? Data absensi & gaji terkait akan terpengaruh.')">
            @csrf @method('DELETE')
            <button type="submit" class="text-red-600 hover:text-red-800 text-xs bg-red-50 px-3 py-2 rounded-lg">
                Hapus
            </button>
        </form>
    </div>
</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center py-8 text-slate-400">
                            <span class="material-icons text-3xl mb-2 block">person_off</span>
                            Belum ada data karyawan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Versi Mobile (Card) --}}
    <div class="md:hidden divide-y">
        @forelse ($users as $user)
            <div class="p-4 space-y-2">
                <div class="flex items-start gap-3">
                    {{-- Foto Mobile --}}
                    @if($user->profile_photo)
                        <img src="{{ asset('storage/'.$user->profile_photo) }}" class="w-10 h-10 rounded-full object-cover flex-shrink-0">
                    @else
                        <div class="w-10 h-10 bg-slate-200 text-slate-500 rounded-full flex items-center justify-center flex-shrink-0 text-xs font-bold">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                    @endif
                    <div class="flex-1">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-semibold text-sm">{{ $user->name }}</p>
                                <p class="text-xs text-slate-500">{{ $user->employee_code }}</p>
                            </div>
                            @if($user->position)
                                <span class="bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full text-xs font-medium">{{ $user->position }}</span>
                            @endif
                        </div>
                        <div class="grid grid-cols-2 gap-1 text-xs mt-2">
                            <div><span class="text-slate-500">Email:</span> {{ $user->email }}</div>
                            <div><span class="text-slate-500">Manajer:</span> {{ $user->manager?->name ?? '-' }}</div>
                            <div>
                                <span class="text-slate-500">Gaji/Bln:</span>
                                {{ $user->monthly_salary ? 'Rp'.number_format($user->monthly_salary) : '-' }}
                            </div>
                            <div>
                                <span class="text-slate-500">Tarif/Jam:</span>
                                Rp{{ number_format($user->latestHourlyRate?->hourly_rate ?? 0) }}
                            </div>
                            <div>
                                <span class="text-slate-500">Libur:</span>
                                @if(isset($user->weekly_off_day))
                                    {{ ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'][$user->weekly_off_day] }}
                                @else
                                    -
                                @endif
                            </div>
                            <div>
                                <span class="text-slate-500">Status:</span>
                                @if($user->employment_status === 'Tetap')
                                    <span class="text-green-600 font-medium">{{ $user->employment_status }}</span>
                                @elseif($user->employment_status === 'Kontrak')
                                    <span class="text-blue-600 font-medium">{{ $user->employment_status }}</span>
                                @elseif($user->employment_status === 'Magang')
                                    <span class="text-yellow-600 font-medium">{{ $user->employment_status }}</span>
                                @elseif($user->employment_status === 'Resign')
                                    <span class="text-red-600 font-medium">{{ $user->employment_status }}</span>
                                @else
                                    -
                                @endif
                            </div>
                        </div>
                        <div class="flex gap-1 pt-2">
    <a href="{{ route('admin.employees.show', $user) }}" 
       class="text-slate-600 text-xs bg-slate-100 px-3 py-2 rounded-lg inline-block">Lihat</a>
    <a href="{{ route('admin.employees.edit', $user) }}" 
       class="text-blue-600 text-xs bg-blue-50 px-3 py-2 rounded-lg inline-block">Edit</a>
    <form method="POST" action="{{ route('admin.employees.destroy', $user) }}" 
          onsubmit="return confirm('Hapus karyawan {{ $user->name }}?')">
        @csrf @method('DELETE')
        <button type="submit" class="text-red-600 text-xs bg-red-50 px-3 py-2 rounded-lg">Hapus</button>
    </form>
</div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-8 text-slate-400">
                <span class="material-icons text-3xl mb-2 block">person_off</span>
                Belum ada data karyawan.
            </div>
        @endforelse
    </div>

    <div class="p-4 border-t">
        {{ $users->links() }}
    </div>
</div>
@endsection