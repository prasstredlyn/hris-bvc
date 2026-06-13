@extends('layouts.app')
@section('title', 'Tim Saya | HRIS App')
@section('header_title', 'Tim Saya')

@section('content')
<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="p-4 border-b">
        <p class="text-slate-500 text-sm">{{ $subordinates->count() }} anggota tim</p>
    </div>

    {{-- Versi Desktop (Tabel) --}}
    <div class="hidden md:block">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                    <tr>
                        <th class="text-left px-4 py-3">Nama</th>
                        <th class="text-left px-4 py-3 hidden lg:table-cell">Posisi</th>
                        <th class="text-center px-4 py-3 hidden lg:table-cell">Status</th>
                        <th class="text-center px-4 py-3">Jadwal Hari Ini</th>
                        <th class="text-center px-4 py-3">Absensi</th>
                        <th class="text-center px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subordinates as $emp)
                    <tr class="border-t hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium flex items-center gap-3">
                            @if($emp->profile_photo)
                                <img src="{{ asset('storage/'.$emp->profile_photo) }}" class="w-8 h-8 rounded-full object-cover">
                            @else
                                <div class="w-8 h-8 bg-slate-200 text-slate-500 rounded-full flex items-center justify-center text-xs font-bold">
                                    {{ strtoupper(substr($emp->name, 0, 2)) }}
                                </div>
                            @endif
                            <span>{{ $emp->name }}</span>
                        </td>
                        <td class="px-4 py-3 hidden lg:table-cell">{{ $emp->position ?? '-' }}</td>
                        <td class="px-4 py-3 text-center hidden lg:table-cell">
                            @if($emp->employment_status === 'Tetap')
                                <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded-full text-xs">{{ $emp->employment_status }}</span>
                            @elseif($emp->employment_status === 'Kontrak')
                                <span class="bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full text-xs">{{ $emp->employment_status }}</span>
                            @elseif($emp->employment_status === 'Magang')
                                <span class="bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full text-xs">{{ $emp->employment_status }}</span>
                            @elseif($emp->employment_status === 'Resign')
                                <span class="bg-red-100 text-red-700 px-2 py-0.5 rounded-full text-xs">{{ $emp->employment_status }}</span>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($emp->today_schedule)
                                @if($emp->today_schedule->is_day_off)
                                    <span class="bg-red-100 text-red-700 px-2 py-0.5 rounded-full text-xs">Libur</span>
                                @else
                                    <span class="bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full text-xs">{{ $emp->today_schedule->shift->name }}</span>
                                @endif
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($emp->today_attendance)
                                @if($emp->today_attendance->clock_out)
                                    <span class="bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full text-xs">Selesai</span>
                                @else
                                    <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded-full text-xs">Hadir</span>
                                @endif
                            @else
                                <span class="bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full text-xs">Belum</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('manager.team.show', $emp) }}" class="text-blue-500 text-xs bg-blue-50 px-3 py-2 rounded-lg">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-8 text-slate-400">
                            <span class="material-icons text-3xl mb-2 block">person_off</span>
                            Tidak ada anggota tim.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Versi Mobile (Card) --}}
    <div class="md:hidden divide-y">
        @forelse($subordinates as $emp)
            <div class="p-4 space-y-2">
                <div class="flex items-center gap-3">
                    @if($emp->profile_photo)
                        <img src="{{ asset('storage/'.$emp->profile_photo) }}" class="w-10 h-10 rounded-full object-cover">
                    @else
                        <div class="w-10 h-10 bg-slate-200 text-slate-500 rounded-full flex items-center justify-center text-xs font-bold">
                            {{ strtoupper(substr($emp->name, 0, 2)) }}
                        </div>
                    @endif
                    <div>
                        <p class="font-semibold text-sm">{{ $emp->name }}</p>
                        <p class="text-xs text-slate-500">{{ $emp->position ?? '-' }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-1 text-xs">
                    <div>
                        <span class="text-slate-500">Status:</span>
                        @if($emp->employment_status)
                            <span class="font-medium">{{ $emp->employment_status }}</span>
                        @else
                            -
                        @endif
                    </div>
                    <div>
                        <span class="text-slate-500">Jadwal:</span>
                        @if($emp->today_schedule)
                            @if($emp->today_schedule->is_day_off)
                                <span class="text-red-500">Libur</span>
                            @else
                                <span class="text-indigo-600">{{ $emp->today_schedule->shift->name }}</span>
                            @endif
                        @else
                            -
                        @endif
                    </div>
                    <div>
                        <span class="text-slate-500">Absensi:</span>
                        @if($emp->today_attendance)
                            @if($emp->today_attendance->clock_out)
                                <span class="text-blue-500">Selesai</span>
                            @else
                                <span class="text-green-500">Hadir</span>
                            @endif
                        @else
                            <span class="text-yellow-500">Belum</span>
                        @endif
                    </div>
                </div>
                <a href="{{ route('manager.team.show', $emp) }}" class="text-blue-600 text-xs bg-blue-50 px-3 py-2 rounded-lg inline-block">Lihat Detail</a>
            </div>
        @empty
            <div class="text-center py-8 text-slate-400">
                <span class="material-icons text-3xl mb-2 block">person_off</span>
                Tidak ada anggota tim.
            </div>
        @endforelse
    </div>
</div>
@endsection