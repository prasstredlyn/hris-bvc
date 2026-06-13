@extends('layouts.app')
@section('title', 'Dashboard | HRIS App')
@section('header_title', 'Hai, ' . auth()->user()->name . '!')

@section('content')
<div class="space-y-6">
    {{-- Jam & Sapaan --}}
    <div class="bg-white rounded-2xl shadow p-6 text-center">
        <p class="text-slate-500 text-sm">Waktu Saat Ini</p>
        <p id="realtime-clock" class="text-4xl font-bold text-slate-800 tracking-wider">{{ now()->format('H:i:s') }}</p>
        <p class="text-slate-400 text-xs mt-1">{{ now()->translatedFormat('l, d F Y') }}</p>
        @php
            $hour = (int) now()->format('H');
            if ($hour < 11) $sapaan = 'Selamat pagi';
            elseif ($hour < 15) $sapaan = 'Selamat siang';
            elseif ($hour < 19) $sapaan = 'Selamat sore';
            else $sapaan = 'Selamat malam';
        @endphp
        <p class="text-xl font-semibold text-amber-600 mt-3">{{ $sapaan }}, {{ auth()->user()->name }}! Semoga hari Anda menyenangkan.</p>
    </div>

    {{-- Grid Menu Utama --}}
    <div class="grid grid-cols-3 gap-3">
        <a href="{{ route('employee.attendance.index') }}" 
           class="bg-white rounded-2xl shadow p-4 flex flex-col items-center text-center hover:shadow-md transition">
            <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center mb-3">
                <span class="material-icons text-3xl text-green-600">photo_camera</span>
            </div>
            <p class="text-xs font-semibold text-slate-700">Absen</p>
        </a>

        <a href="{{ route('employee.schedules.index') }}" 
           class="bg-white rounded-2xl shadow p-4 flex flex-col items-center text-center hover:shadow-md transition">
            <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center mb-3">
                <span class="material-icons text-3xl text-blue-600">calendar_month</span>
            </div>
            <p class="text-xs font-semibold text-slate-700">Jadwal</p>
        </a>

        <a href="{{ route('employee.payroll.index') }}" 
           class="bg-white rounded-2xl shadow p-4 flex flex-col items-center text-center hover:shadow-md transition">
            <div class="w-14 h-14 bg-amber-100 rounded-full flex items-center justify-center mb-3">
                <span class="material-icons text-3xl text-amber-600">receipt_long</span>
            </div>
            <p class="text-xs font-semibold text-slate-700">Slip Gaji</p>
        </a>

        <a href="{{ route('employee.attendance.history') }}" 
           class="bg-white rounded-2xl shadow p-4 flex flex-col items-center text-center hover:shadow-md transition">
            <div class="w-14 h-14 bg-purple-100 rounded-full flex items-center justify-center mb-3">
                <span class="material-icons text-3xl text-purple-600">history</span>
            </div>
            <p class="text-xs font-semibold text-slate-700">Riwayat</p>
        </a>

        <a href="{{ route('employee.overtime.history') }}" 
           class="bg-white rounded-2xl shadow p-4 flex flex-col items-center text-center hover:shadow-md transition">
            <div class="w-14 h-14 bg-orange-100 rounded-full flex items-center justify-center mb-3">
                <span class="material-icons text-3xl text-orange-600">work_history</span>
            </div>
            <p class="text-xs font-semibold text-slate-700">Lembur</p>
        </a>

        <a href="{{ route('profile.edit') }}" 
           class="bg-white rounded-2xl shadow p-4 flex flex-col items-center text-center hover:shadow-md transition">
            <div class="w-14 h-14 bg-slate-100 rounded-full flex items-center justify-center mb-3">
                <span class="material-icons text-3xl text-slate-600">person</span>
            </div>
            <p class="text-xs font-semibold text-slate-700">Profil</p>
        </a>
    </div>

    {{-- Status Absensi Hari Ini --}}
    @php
        $todaySchedule = App\Models\ShiftSchedule::with('shift')
            ->where('user_id', auth()->id())
            ->whereDate('date', today())
            ->first();
        $attendance = App\Models\Attendance::where('user_id', auth()->id())
            ->whereHas('schedule', fn($q) => $q->whereDate('date', today()))
            ->first();

        // Jika tidak ada jadwal hari ini, cek apakah ada attendance yang belum clock out dari jadwal kemarin
        if (!$attendance && !$todaySchedule) {
            $attendance = App\Models\Attendance::where('user_id', auth()->id())
                ->whereNull('clock_out')
                ->whereHas('schedule', function($q) {
                    $q->whereDate('date', '<', today());
                })
                ->with('schedule.shift')
                ->first();
        }
    @endphp
    <div class="bg-white rounded-2xl shadow p-6">
        <h3 class="font-semibold text-lg mb-3">Status Absensi Hari Ini</h3>
        @if ($attendance)
            @php
                $schedule = $todaySchedule ?? $attendance->schedule;
            @endphp
            @if ($schedule && $schedule->shift)
                <p>Shift: <strong>{{ $schedule->shift->name }}</strong> ({{ $schedule->shift->start_time }} – {{ $schedule->shift->end_time }})</p>
            @endif
            @if (!$attendance->clock_out)
                <p class="text-green-600 mt-2">Anda sudah clock in pukul {{ $attendance->clock_in->format('H:i') }}. Segera clock out.</p>
            @else
                <p class="text-blue-600 mt-2">Absensi selesai. Pulang pukul {{ $attendance->clock_out->format('H:i') }}.</p>
            @endif
        @else
            @if ($todaySchedule && $todaySchedule->shift)
                <p>Shift: <strong>{{ $todaySchedule->shift->name }}</strong> ({{ $todaySchedule->shift->start_time }} – {{ $todaySchedule->shift->end_time }})</p>
                <p class="text-yellow-600 mt-2">Anda belum clock in.</p>
            @else
                <p class="text-slate-500">Tidak ada jadwal hari ini (mungkin libur).</p>
            @endif
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    function updateClock() {
        const now = new Date();
        const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        document.getElementById('realtime-clock').textContent = timeStr;
    }
    updateClock();
    setInterval(updateClock, 1000);
</script>
@endpush