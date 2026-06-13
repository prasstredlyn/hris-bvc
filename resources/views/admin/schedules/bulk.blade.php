@extends('layouts.app')
@section('title', 'Atur Jadwal Massal | HRIS App')
@section('header_title', 'Atur Jadwal Semua Karyawan - ' . $date->translatedFormat('F Y'))

@section('content')
<div class="mb-3">
    <x-back-button :route="route('admin.schedules.index', ['month' => $date->month, 'year' => $date->year])" />
</div>

<div class="bg-white rounded-xl shadow overflow-x-auto">
    <form method="POST" action="{{ route('admin.schedules.bulkUpdate') }}">
        @csrf
        <input type="hidden" name="month" value="{{ $date->month }}">
        <input type="hidden" name="year" value="{{ $date->year }}">

        <table class="min-w-max w-full text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-3 py-2 sticky left-0 bg-slate-50 z-10">Karyawan</th>
                    @for ($d = 1; $d <= $date->daysInMonth; $d++)
                        <th class="px-1 py-2 text-center w-12 text-xs">{{ $d }}</th>
                    @endfor
                </tr>
            </thead>
            <tbody>
                @foreach ($employees as $emp)
                    <tr class="border-t">
                        <td class="px-3 py-2 sticky left-0 bg-white font-medium text-sm">{{ $emp->name }}</td>
                        @for ($d = 1; $d <= $date->daysInMonth; $d++)
                            @php
                                $currentDate = $date->copy()->day($d)->toDateString();
                                $entry = $schedules[$emp->id][$currentDate] ?? null;
                                $hasAttendance = $entry && $entry->attendance ? true : false;
                            @endphp
                            <td class="px-1 py-1 text-center {{ $hasAttendance ? 'bg-yellow-50' : '' }}">
                                @if($hasAttendance)
                                    {{-- Terkunci --}}
                                    @if($entry->is_day_off)
                                        <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 border border-red-300">
                                            L 🔒
                                        </span>
                                    @else
                                        <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 border border-blue-400">
                                            {{ $entry->shift->name ?? '?' }} 🔒
                                        </span>
                                    @endif
                                @else
                                    {{-- Bisa diubah --}}
                                    <div class="flex items-center justify-center space-x-1">
                                        <select name="schedule[{{ $emp->id }}][{{ $d }}][shift_id]" 
                                                class="text-xs border rounded w-16"
                                                {{ ($entry && $entry->is_day_off) ? 'disabled' : '' }}>
                                            <option value="">--</option>
                                            @foreach ($shifts as $shift)
                                                <option value="{{ $shift->id }}" 
                                                    {{ ($entry && $entry->shift_id == $shift->id && !$entry->is_day_off) ? 'selected' : '' }}>
                                                    {{ $shift->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <label class="flex items-center text-xs">
                                            <input type="checkbox" 
                                                   name="schedule[{{ $emp->id }}][{{ $d }}][is_off]" 
                                                   {{ ($entry && $entry->is_day_off) ? 'checked' : '' }}
                                                   onchange="let sel = this.parentElement.parentElement.querySelector('select'); sel.disabled = this.checked; if(this.checked){ sel.value = ''; }">
                                            L
                                        </label>
                                    </div>
                                @endif
                            </td>
                        @endfor
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="p-4 text-right">
            <button type="submit" class="bg-amber-500 text-white px-6 py-2 rounded-lg">
                Simpan Semua Jadwal
            </button>
        </div>
    </form>
</div>
@endsection