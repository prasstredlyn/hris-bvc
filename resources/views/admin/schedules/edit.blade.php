@extends('layouts.app')
@section('title', 'Edit Jadwal | HRIS App')
@section('header_title', 'Edit Jadwal - ' . $user->name . ' (' . \Carbon\Carbon::parse($date)->translatedFormat('d F Y') . ')')

@section('content')
<div class="max-w-xl mx-auto">
    <x-back-button :route="route('admin.schedules.index', ['month' => \Carbon\Carbon::parse($date)->month, 'year' => \Carbon\Carbon::parse($date)->year])" />

    {{-- Peringatan jika sudah ada absensi --}}
    @if($hasAttendance)
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg mb-4 text-sm flex items-center gap-2">
            <span class="material-icons text-yellow-600">warning</span>
            Jadwal ini sudah memiliki data absensi. Mengubahnya mungkin memengaruhi riwayat. Lanjutkan dengan hati‑hati.
        </div>
    @endif

    <div class="bg-white rounded-xl shadow p-6">
        <form method="POST" action="{{ route('admin.schedules.update', $user) }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="date" value="{{ $date }}">

            <div class="mb-4">
                <label class="block font-medium text-slate-700">Shift</label>
                <select name="shift_id" class="w-full border rounded-lg px-3 py-2 mt-1" {{ ($schedule && $schedule->is_day_off) ? 'disabled' : '' }}>
                    <option value="">-- Pilih Shift --</option>
                    @foreach($shifts as $shift)
                        <option value="{{ $shift->id }}" {{ ($schedule && $schedule->shift_id == $shift->id) ? 'selected' : '' }}>
                            {{ $shift->name }} ({{ $shift->start_time }} - {{ $shift->end_time }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="is_day_off" value="1" class="rounded" 
                           {{ ($schedule && $schedule->is_day_off) ? 'checked' : '' }}
                           onchange="document.querySelector('select[name=shift_id]').disabled = this.checked;">
                    <span class="ml-2 text-slate-700">Libur</span>
                </label>
            </div>

            <div class="flex justify-end gap-2 mt-6">
                <a href="{{ route('admin.schedules.index', ['month' => \Carbon\Carbon::parse($date)->month, 'year' => \Carbon\Carbon::parse($date)->year]) }}" 
                   class="text-slate-600 hover:text-slate-800 px-4 py-2 text-sm">Batal</a>
                <button type="submit" class="bg-amber-500 text-white px-4 py-2 rounded-lg text-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection