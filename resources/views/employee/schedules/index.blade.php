@extends('layouts.app')
@section('title', 'Jadwal Saya | HRIS App')
@section('header_title', 'Jadwal Saya - ' . $date->translatedFormat('F Y'))

@section('content')
{{-- Navigasi Bulan --}}
<div class="flex items-center justify-between mb-4">
    <div class="flex gap-2">
        <a href="?month={{ $date->copy()->subMonth()->month }}&year={{ $date->copy()->subMonth()->year }}"
           class="bg-white border px-3 py-1.5 rounded-lg text-sm hover:bg-slate-50">
            ← Bulan Lalu
        </a>
        <a href="?month={{ now()->month }}&year={{ now()->year }}"
           class="bg-amber-500 text-white px-3 py-1.5 rounded-lg text-sm">
            Bulan Ini
        </a>
        <a href="?month={{ $date->copy()->addMonth()->month }}&year={{ $date->copy()->addMonth()->year }}"
           class="bg-white border px-3 py-1.5 rounded-lg text-sm hover:bg-slate-50">
            Bulan Depan →
        </a>
    </div>
</div>

{{-- Legenda --}}
<div class="flex gap-4 mb-3 text-xs">
    <span class="inline-flex items-center gap-1">
        <span class="w-3 h-3 rounded-full bg-green-100 border border-green-400"></span> Shift 1
    </span>
    <span class="inline-flex items-center gap-1">
        <span class="w-3 h-3 rounded-full bg-blue-100 border border-blue-400"></span> Shift 2
    </span>
    <span class="inline-flex items-center gap-1">
        <span class="w-3 h-3 rounded-full bg-red-100 border border-red-400"></span> Libur
    </span>
    <span class="inline-flex items-center gap-1">
        <span class="w-3 h-3 rounded-full bg-gray-100 border border-dashed border-gray-400"></span> Belum diatur
    </span>
</div>

{{-- Kalender --}}
<div class="bg-white rounded-xl shadow overflow-x-auto">
    <table class="min-w-max w-full text-sm">
        <thead class="bg-slate-50">
            <tr>
                @php
                    $daysOfWeek = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
                @endphp
                @foreach($daysOfWeek as $index => $dayName)
                    <th class="px-2 py-2 text-center w-12 text-xs font-medium {{ $index == 0 || $index == 6 ? 'text-red-400' : 'text-slate-600' }}">
                        {{ $dayName }}
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @php
                $startDay = $date->copy()->startOfMonth()->dayOfWeek;    // 0 = Minggu
                $daysInMonth = $date->daysInMonth;
                $dayCounter = 1;
            @endphp
            <tr>
                {{-- Sel kosong sebelum tanggal 1 --}}
                @for ($i = 0; $i < $startDay; $i++)
                    <td class="px-2 py-2 border bg-slate-50"></td>
                @endfor

                {{-- Tanggal --}}
                @while ($dayCounter <= $daysInMonth)
                    @php
                        $currentDate = $date->copy()->day($dayCounter)->toDateString();
                        $entry = $schedules->get($currentDate);
                        $isWeekend = $date->copy()->day($dayCounter)->isWeekend();
                    @endphp
                    <td class="px-1 py-1 text-center border {{ $isWeekend ? 'bg-slate-50' : '' }} align-top">
                        <div class="text-xs font-medium mb-1 {{ $isWeekend ? 'text-red-400' : 'text-slate-600' }}">
                            {{ $dayCounter }}
                        </div>
                        @if ($entry)
                            @if ($entry->is_day_off)
                                <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 border border-red-300"
                                      title="Libur">
                                    L
                                </span>
                            @else
                                @php
                                    $shiftColors = [
                                        1 => 'bg-green-100 text-green-800 border-green-400',
                                        2 => 'bg-blue-100 text-blue-800 border-blue-400',
                                    ];
                                    $colorClass = $shiftColors[$entry->shift_id] ?? 'bg-gray-100 text-gray-600 border-gray-300';
                                    $shift = $entry->shift;
                                    $shiftName = $shift ? $shift->name : '?';
                                    $shiftTime = $shift ? $shift->start_time . ' - ' . $shift->end_time : '';
                                    $title = $shiftName . ($shiftTime ? ' (' . $shiftTime . ')' : '');
                                @endphp
                                <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium border {{ $colorClass }}"
                                      title="{{ $title }}">
                                    {{ $shiftName }}
                                </span>
                                @if($shiftTime)
                                    <div class="text-[10px] text-slate-400 mt-0.5">{{ $shift->start_time }}<br>{{ $shift->end_time }}</div>
                                @endif
                            @endif
                        @else
                            <span class="text-slate-300 text-xs">-</span>
                        @endif
                    </td>
                    @if (($startDay + $dayCounter) % 7 == 0)
                        </tr><tr>
                    @endif
                    @php $dayCounter++; @endphp
                @endwhile

                {{-- Sel kosong setelah tanggal terakhir --}}
                @php $remaining = (7 - (($startDay + $daysInMonth) % 7)) % 7; @endphp
                @for ($i = 0; $i < $remaining; $i++)
                    <td class="px-2 py-2 border bg-slate-50"></td>
                @endfor
            </tr>
        </tbody>
    </table>
</div>
@endsection