@extends('layouts.app')
@section('title', 'Jadwal | HRIS App')
@section('header_title', 'Jadwal Bulanan - ' . $date->translatedFormat('F Y'))

@section('content')
<div class="flex justify-between items-center mb-4 flex-wrap gap-2">
    <div class="flex gap-2">
        <a href="?month={{ $date->copy()->subMonth()->month }}&year={{ $date->copy()->subMonth()->year }}"
           class="bg-white border px-3 py-1.5 rounded-lg text-sm hover:bg-slate-50">← Bulan Lalu</a>
        <a href="?month={{ now()->month }}&year={{ now()->year }}"
           class="bg-amber-500 text-white px-3 py-1.5 rounded-lg text-sm">Bulan Ini</a>
        <a href="?month={{ $date->copy()->addMonth()->month }}&year={{ $date->copy()->addMonth()->year }}"
           class="bg-white border px-3 py-1.5 rounded-lg text-sm hover:bg-slate-50">Bulan Depan →</a>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('admin.schedules.bulk', ['month' => $date->month, 'year' => $date->year]) }}"
           class="bg-slate-800 text-white px-4 py-1.5 rounded-lg text-sm flex items-center gap-1">
            <span class="material-icons text-sm">edit_calendar</span> Atur Massal
        </a>
        <form method="POST" action="{{ route('admin.schedules.generate') }}">
            @csrf
            <input type="hidden" name="month" value="{{ $date->month }}">
            <input type="hidden" name="year" value="{{ $date->year }}">
            <button class="bg-green-600 text-white px-4 py-1.5 rounded-lg text-sm flex items-center gap-1">
                <span class="material-icons text-sm">autorenew</span> Generate Otomatis
            </button>
        </form>
    </div>
</div>

<div class="flex gap-4 mb-3 text-xs flex-wrap">
    <span class="inline-flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-green-100 border border-green-400"></span> Shift 1</span>
    <span class="inline-flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-blue-100 border border-blue-400"></span> Shift 2</span>
    <span class="inline-flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-purple-100 border border-purple-400"></span> Satpam</span>
    <span class="inline-flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-red-100 border border-red-400"></span> Libur</span>
    <span class="inline-flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-gray-100 border border-dashed border-gray-400"></span> Belum diatur</span>
    <span class="inline-flex items-center gap-1 text-xs text-yellow-600 ml-2"><span class="material-icons text-sm">lock</span> = Sudah absen (tidak akan terhapus generate)</span>
</div>

@php
    $employees = \App\Models\User::role('employee')->orderBy('name')->get();
@endphp

@if($employees->isEmpty())
    <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg">Belum ada karyawan terdaftar.</div>
@elseif($schedules->isEmpty())
    <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg">Belum ada jadwal untuk bulan ini.</div>
@else
    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="min-w-max w-full text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-3 py-2 sticky left-0 bg-slate-50 z-10 font-semibold text-slate-600">Karyawan</th>
                    @for ($day = 1; $day <= $date->daysInMonth; $day++)
                        @php $carbonDay = $date->copy()->day($day); @endphp
                        <th class="px-2 py-2 text-center w-12 text-xs font-medium {{ $carbonDay->isWeekend() ? 'bg-slate-100 text-red-400' : 'text-slate-600' }}">
                            {{ $day }}<div class="text-[10px] font-normal {{ $carbonDay->isWeekend() ? 'text-red-300' : 'text-slate-400' }}">{{ $carbonDay->translatedFormat('D') }}</div>
                        </th>
                    @endfor
                </tr>
            </thead>
            <tbody>
                @foreach ($employees as $emp)
                    <tr class="border-t hover:bg-slate-50">
                        <td class="px-3 py-2 sticky left-0 bg-white font-medium text-sm whitespace-nowrap shadow-sm">{{ $emp->name }}</td>
                        @for ($day = 1; $day <= $date->daysInMonth; $day++)
                            @php
                                $currentDate = $date->copy()->day($day)->toDateString();
                                $key = $emp->id . '|' . $currentDate;
                                $entry = $schedules->get($key);
                                $isWeekend = $date->copy()->day($day)->isWeekend();
                                $hasAttendance = $entry && $entry->attendance;
                            @endphp
                            <td class="px-1 py-1 text-center text-xs {{ $isWeekend ? 'bg-slate-50' : '' }}">
                                @if ($entry)
                                    @if ($entry->is_day_off)
                                        <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 border border-red-300" title="Libur{{ $hasAttendance ? ' (Sudah absen)' : '' }}">
                                            L @if($hasAttendance) 🔒 @endif
                                        </span>
                                    @else
                                        @php
                                            $shift = $entry->shift;
                                            $shiftName = $shift ? $shift->name : '?';
                                            $shiftTime = $shift ? $shift->start_time . ' - ' . $shift->end_time : '';
                                            $shiftInfo = $shiftName . ($shiftTime ? ' (' . $shiftTime . ')' : '');

                                            // Warna otomatis berdasarkan nama shift
                                            $colorClass = match(true) {
                                                $shift && str_contains($shift->name, 'Satpam') => 'bg-purple-100 text-purple-800 border-purple-400',
                                                $entry->shift_id == 1 => 'bg-green-100 text-green-800 border-green-400',
                                                $entry->shift_id == 2 => 'bg-blue-100 text-blue-800 border-blue-400',
                                                default => 'bg-gray-100 text-gray-600 border-gray-300',
                                            };
                                        @endphp
                                        <a href="{{ route('admin.schedules.edit', ['user' => $emp->id, 'date' => $currentDate]) }}"
                                           class="inline-block px-2 py-0.5 rounded-full text-xs font-medium border {{ $colorClass }} hover:shadow-sm transition"
                                           title="{{ $shiftInfo }}{{ $hasAttendance ? ' (Sudah ada absensi)' : '' }}">
                                            {{ $shiftName }} @if($hasAttendance) 🔒 @endif
                                        </a>
                                    @endif
                                @else
                                    <a href="{{ route('admin.schedules.edit', ['user' => $emp->id, 'date' => $currentDate]) }}"
                                       class="inline-block px-2 py-0.5 rounded-full text-xs border border-dashed border-gray-300 text-gray-400 hover:border-gray-500 hover:text-gray-600 transition"
                                       title="Klik untuk atur jadwal">-</a>
                                @endif
                            </td>
                        @endfor
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection