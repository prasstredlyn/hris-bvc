@extends('layouts.app')
@section('title', 'Dashboard Manajer | VITA FASHION STORE')
@section('header_title', 'Halo, ' . auth()->user()->name . '! 👋')

@section('content')
<div class="space-y-6 md:space-y-8">
    {{-- Welcome Card + Jam Real-time --}}
    <div class="relative bg-gradient-to-br from-slate-900 to-slate-800 rounded-2xl shadow-2xl overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-amber-500/10 to-transparent"></div>
        <div class="relative p-4 md:p-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div class="w-full md:w-auto">
                    <h2 class="text-xl md:text-3xl font-bold text-white">Halo, {{ auth()->user()->name }}! 👋</h2>
                    <p class="text-amber-300/80 text-sm mt-1">Anda login sebagai <strong class="text-amber-400">Manajer</strong>. Pantau tim Anda hari ini.</p>
                </div>
                <div class="w-full md:w-auto text-center md:text-right bg-white/10 backdrop-blur-sm px-4 py-3 rounded-2xl border border-white/20">
                    <p class="text-amber-300 text-xs uppercase tracking-wider">Waktu Real-time</p>
                    <p id="realtime-clock" class="text-2xl md:text-3xl font-mono font-bold text-white tracking-wider">{{ now()->format('H:i:s') }}</p>
                    <p class="text-slate-300 text-xs mt-1">{{ now()->translatedFormat('l, d F Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Statistik Tim --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-6">
        @php
            $teamIds = App\Models\User::where('manager_id', auth()->id())->pluck('id');
            $totalTeam = $teamIds->count();
            $todayPresent = App\Models\Attendance::whereHas('schedule', fn($q) => $q->whereDate('date', today()))->whereIn('user_id', $teamIds)->whereNotNull('clock_in')->count();
            $todayLate = App\Models\Attendance::whereHas('schedule', fn($q) => $q->whereDate('date', today()))->whereIn('user_id', $teamIds)->where('late_minutes', '>', 0)->count();
            $todayAbsent = $totalTeam - $todayPresent;
        @endphp

        {{-- Total Anggota Tim --}}
        <div class="relative bg-white rounded-2xl shadow-md p-4 md:p-5 overflow-hidden">
            <div class="flex flex-col gap-2">
                <div class="w-10 h-10 md:w-14 md:h-14 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg">
                    <span class="material-icons text-white text-xl md:text-3xl">groups</span>
                </div>
                <div>
                    <p class="text-slate-500 text-xs md:text-sm font-medium">Total Anggota</p>
                    <p class="text-2xl md:text-4xl font-extrabold text-slate-800">{{ $totalTeam }}</p>
                </div>
            </div>
        </div>

        {{-- Hadir Hari Ini --}}
        <div class="relative bg-white rounded-2xl shadow-md p-4 md:p-5 overflow-hidden">
            <div class="flex flex-col gap-2">
                <div class="w-10 h-10 md:w-14 md:h-14 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-2xl flex items-center justify-center shadow-lg">
                    <span class="material-icons text-white text-xl md:text-3xl">person_check</span>
                </div>
                <div>
                    <p class="text-slate-500 text-xs md:text-sm font-medium">Hadir Hari Ini</p>
                    <p class="text-2xl md:text-4xl font-extrabold text-slate-800">{{ $todayPresent }}</p>
                </div>
            </div>
        </div>

        {{-- Terlambat Hari Ini --}}
        <div class="relative bg-white rounded-2xl shadow-md p-4 md:p-5 overflow-hidden">
            <div class="flex flex-col gap-2">
                <div class="w-10 h-10 md:w-14 md:h-14 bg-gradient-to-br from-orange-400 to-orange-600 rounded-2xl flex items-center justify-center shadow-lg">
                    <span class="material-icons text-white text-xl md:text-3xl">alarm_on</span>
                </div>
                <div>
                    <p class="text-slate-500 text-xs md:text-sm font-medium">Terlambat Hari Ini</p>
                    <p class="text-2xl md:text-4xl font-extrabold text-slate-800">{{ $todayLate }}</p>
                </div>
            </div>
        </div>

        {{-- Belum Absen --}}
        <div class="relative bg-white rounded-2xl shadow-md p-4 md:p-5 overflow-hidden">
            <div class="flex flex-col gap-2">
                <div class="w-10 h-10 md:w-14 md:h-14 bg-gradient-to-br from-gray-400 to-gray-600 rounded-2xl flex items-center justify-center shadow-lg">
                    <span class="material-icons text-white text-xl md:text-3xl">person_off</span>
                </div>
                <div>
                    <p class="text-slate-500 text-xs md:text-sm font-medium">Belum Absen</p>
                    <p class="text-2xl md:text-4xl font-extrabold text-slate-800">{{ $todayAbsent }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Aksi Cepat --}}
    <div>
        <div class="flex items-center gap-3 mb-3 md:mb-4">
            <span class="material-icons text-amber-500 text-xl md:text-2xl">bolt</span>
            <h3 class="text-base md:text-lg font-bold text-slate-800">Aksi Cepat</h3>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4">
            <a href="{{ route('manager.team.index') }}" 
               class="relative bg-white rounded-xl p-4 md:p-5 shadow-sm hover:shadow-xl transition-all duration-300 text-center border border-slate-100">
                <div class="w-12 h-12 md:w-14 md:h-14 bg-indigo-100 rounded-2xl flex items-center justify-center mx-auto mb-2 md:mb-3">
                    <span class="material-icons text-indigo-600 text-2xl md:text-3xl">group</span>
                </div>
                <p class="text-slate-700 font-semibold text-xs md:text-sm">Lihat Tim</p>
            </a>

            <a href="{{ route('admin.attendance.index') }}" 
               class="relative bg-white rounded-xl p-4 md:p-5 shadow-sm hover:shadow-xl transition-all duration-300 text-center border border-slate-100">
                <div class="w-12 h-12 md:w-14 md:h-14 bg-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-2 md:mb-3">
                    <span class="material-icons text-purple-600 text-2xl md:text-3xl">groups</span>
                </div>
                <p class="text-slate-700 font-semibold text-xs md:text-sm">Absensi</p>
            </a>

            <a href="{{ route('admin.schedules.index') }}" 
               class="relative bg-white rounded-xl p-4 md:p-5 shadow-sm hover:shadow-xl transition-all duration-300 text-center border border-slate-100">
                <div class="w-12 h-12 md:w-14 md:h-14 bg-emerald-100 rounded-2xl flex items-center justify-center mx-auto mb-2 md:mb-3">
                    <span class="material-icons text-emerald-600 text-2xl md:text-3xl">calendar_month</span>
                </div>
                <p class="text-slate-700 font-semibold text-xs md:text-sm">Jadwal</p>
            </a>

            <a href="{{ route('admin.payroll.index') }}" 
               class="relative bg-white rounded-xl p-4 md:p-5 shadow-sm hover:shadow-xl transition-all duration-300 text-center border border-slate-100">
                <div class="w-12 h-12 md:w-14 md:h-14 bg-amber-100 rounded-2xl flex items-center justify-center mx-auto mb-2 md:mb-3">
                    <span class="material-icons text-amber-600 text-2xl md:text-3xl">receipt_long</span>
                </div>
                <p class="text-slate-700 font-semibold text-xs md:text-sm">Penggajian</p>
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function updateClock() {
        const now = new Date();
        const timeStr = now.toLocaleTimeString('id-ID', { hour12: false });
        const clockElem = document.getElementById('realtime-clock');
        if (clockElem) clockElem.innerText = timeStr;
    }
    setInterval(updateClock, 1000);
</script>
@endpush
@endsection