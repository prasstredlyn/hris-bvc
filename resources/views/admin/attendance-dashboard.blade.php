@extends('layouts.app')
@section('title', 'Dashboard Absensi | HRIS App')
@section('header_title', 'Dashboard Absensi')

@section('content')
<div class="space-y-6">
    {{-- Ringkasan Hari Ini --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @php
            $totalScheduled = $scheduledToday->count();
            $totalClockedIn = $attendancesToday->whereNotNull('clock_in')->count();
            $totalClockedOut = $attendancesToday->whereNotNull('clock_out')->count();
            $totalDayOff = $dayOffToday->count();
        @endphp
        <div class="bg-white rounded-2xl shadow p-4 text-center">
            <p class="text-slate-500 text-xs">Seharusnya Masuk</p>
            <p class="text-3xl font-bold text-slate-800">{{ $totalScheduled }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow p-4 text-center">
            <p class="text-slate-500 text-xs">Sudah Clock In</p>
            <p class="text-3xl font-bold text-green-600">{{ $totalClockedIn }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow p-4 text-center">
            <p class="text-slate-500 text-xs">Sudah Clock Out</p>
            <p class="text-3xl font-bold text-blue-600">{{ $totalClockedOut }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow p-4 text-center">
            <p class="text-slate-500 text-xs">Libur Hari Ini</p>
            <p class="text-3xl font-bold text-purple-600">{{ $totalDayOff }}</p>
        </div>
    </div>

    {{-- Belum Clock In / Out --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl shadow p-4">
            <h3 class="font-semibold text-slate-800 mb-3 flex items-center gap-2">
                <span class="material-icons text-red-500">person_off</span> Belum Clock In ({{ $notClockedIn->count() }})
            </h3>
            @forelse($notClockedIn as $s)
                <div class="flex justify-between items-center py-1 border-b text-sm">
                    <span>{{ $s->user->name }}</span>
                    <span class="text-xs text-slate-400">{{ $s->shift->name }} ({{ $s->shift->start_time }})</span>
                </div>
            @empty
                <p class="text-xs text-slate-400">Semua sudah clock in.</p>
            @endforelse
        </div>
        <div class="bg-white rounded-2xl shadow p-4">
            <h3 class="font-semibold text-slate-800 mb-3 flex items-center gap-2">
                <span class="material-icons text-amber-500">logout</span> Belum Clock Out ({{ $notClockedOut->count() }})
            </h3>
            @forelse($notClockedOut as $s)
                <div class="flex justify-between items-center py-1 border-b text-sm">
                    <span>{{ $s->user->name }}</span>
                    <span class="text-xs text-slate-400">{{ $s->shift->name }} ({{ $s->shift->end_time }})</span>
                </div>
            @empty
                <p class="text-xs text-slate-400">Semua sudah clock out.</p>
            @endforelse
        </div>
    </div>

    {{-- Peringkat --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Paling Sering Terlambat --}}
        <div class="bg-white rounded-2xl shadow p-4">
            <h3 class="font-semibold text-slate-800 mb-3 flex items-center gap-2">
                <span class="material-icons text-red-500">alarm_on</span> Paling Sering Terlambat (30 hari)
            </h3>
            @forelse($lateRanking as $rank)
                <div class="flex justify-between items-center py-1 border-b text-sm">
                    <span>{{ $rank->user->name }}</span>
                    <span class="font-medium text-red-600">{{ $rank->total_late }} menit</span>
                </div>
            @empty
                <p class="text-xs text-slate-400">Belum ada data.</p>
            @endforelse
        </div>

        {{-- Paling Rajin --}}
        <div class="bg-white rounded-2xl shadow p-4">
            <h3 class="font-semibold text-slate-800 mb-3 flex items-center gap-2">
                <span class="material-icons text-green-500">star</span> Paling Rajin (30 hari)
            </h3>
            @forelse($earlyRanking as $rank)
                <div class="flex justify-between items-center py-1 border-b text-sm">
                    <span>{{ $rank->user->name }}</span>
                    <span class="font-medium text-green-600">{{ $rank->on_time_count }}x tepat waktu</span>
                </div>
            @empty
                <p class="text-xs text-slate-400">Belum ada data.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection