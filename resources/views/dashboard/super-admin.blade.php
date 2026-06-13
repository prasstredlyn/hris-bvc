@extends('layouts.app')
@section('title', 'Dashboard | VITA FASHION STORE')
@section('header_title', 'Selamat Datang, ' . auth()->user()->name . ' ✨')

@section('content')
<div class="space-y-6 md:space-y-8">
    {{-- Notifikasi & Peringatan --}}
    @if(!empty($alerts) && count($alerts) > 0)
    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 flex items-start gap-3">
        <span class="material-icons text-amber-500 mt-0.5">campaign</span>
        <div>
            <p class="text-amber-800 font-semibold text-sm">Peringatan</p>
            <ul class="list-disc pl-4 text-xs text-amber-700 space-y-1 mt-1">
                @foreach($alerts as $alert)
                    <li>{{ $alert }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    {{-- Welcome Card + Jam Real-time --}}
    <div class="relative bg-gradient-to-br from-slate-900 to-slate-800 rounded-2xl shadow-2xl overflow-hidden">
        <div class="relative p-4 md:p-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div class="w-full md:w-auto">
                    <h2 class="text-xl md:text-3xl font-bold text-white">Selamat Datang, {{ auth()->user()->name }} 👋</h2>
                    <p class="text-amber-300/80 text-sm mt-1">Anda login sebagai <strong class="text-amber-400">Super Admin</strong>.</p>
                </div>
                <div class="w-full md:w-auto text-center md:text-right bg-white/10 backdrop-blur-sm px-4 py-3 rounded-2xl border border-white/20">
                    <p class="text-amber-300 text-xs uppercase tracking-wider">Waktu Real-time</p>
                    <p id="realtime-clock" class="text-2xl md:text-3xl font-mono font-bold text-white tracking-wider">{{ now()->format('H:i:s') }}</p>
                    <p class="text-slate-300 text-xs mt-1">{{ now()->translatedFormat('l, d F Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Card Statistik --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-6">
        <div class="relative bg-white rounded-2xl shadow-md p-4 md:p-5">
            <div class="flex flex-col gap-2">
                <div class="w-10 h-10 md:w-14 md:h-14 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg">
                    <span class="material-icons text-white text-xl md:text-3xl">groups</span>
                </div>
                <div>
                    <p class="text-slate-500 text-xs md:text-sm">Total Karyawan</p>
                    <p class="text-2xl md:text-4xl font-extrabold text-slate-800">{{ $totalEmployees }}</p>
                </div>
            </div>
        </div>
        <div class="relative bg-white rounded-2xl shadow-md p-4 md:p-5">
            <div class="flex flex-col gap-2">
                <div class="w-10 h-10 md:w-14 md:h-14 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-2xl flex items-center justify-center shadow-lg">
                    <span class="material-icons text-white text-xl md:text-3xl">person_check</span>
                </div>
                <div>
                    <p class="text-slate-500 text-xs md:text-sm">Hadir Hari Ini</p>
                    <p class="text-2xl md:text-4xl font-extrabold text-slate-800">{{ $todayPresent }}</p>
                </div>
            </div>
        </div>
        <div class="relative bg-white rounded-2xl shadow-md p-4 md:p-5">
            <div class="flex flex-col gap-2">
                <div class="w-10 h-10 md:w-14 md:h-14 bg-gradient-to-br from-orange-400 to-orange-600 rounded-2xl flex items-center justify-center shadow-lg">
                    <span class="material-icons text-white text-xl md:text-3xl">alarm_on</span>
                </div>
                <div>
                    <p class="text-slate-500 text-xs md:text-sm">Terlambat Hari Ini</p>
                    <p class="text-2xl md:text-4xl font-extrabold text-slate-800">{{ $todayLate }}</p>
                </div>
            </div>
        </div>
        {{-- Card Lembur Menunggu Persetujuan --}}
<div class="relative bg-white rounded-2xl shadow-md p-4 md:p-5 overflow-hidden">
    <div class="flex flex-col gap-2">
        <div class="w-10 h-10 md:w-14 md:h-14 bg-gradient-to-br from-purple-400 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg">
            <span class="material-icons text-white text-xl md:text-3xl">work</span>
        </div>
        <div>
            <p class="text-slate-500 text-xs md:text-sm font-medium">Lembur Pending</p>
            <p class="text-2xl md:text-4xl font-extrabold text-slate-800">{{ $pendingLembur }}</p>
        </div>
    </div>
    <div class="mt-2 flex items-center gap-1 text-xs text-purple-600 bg-purple-50 px-2 py-1 rounded-full w-fit">
        <span class="material-icons text-sm">pending</span>
        <span>Menunggu persetujuan</span>
    </div>
</div>
    </div>

    {{-- Ringkasan Kehadiran Hari Ini --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @php
            $shift1 = $notClockedIn->filter(fn($s) => in_array($s->shift->name, ['Reguler 1 - 8 Jam', 'Satpam Pagi - 10 Jam', 'Satpam Middle - 10 Jam']));
            $shift2 = $notClockedIn->filter(fn($s) => in_array($s->shift->name, ['Reguler 2 - 8 Jam', 'Satpam Malam - 10 Jam']));
        @endphp
        <div class="bg-white rounded-2xl shadow p-4">
            <h4 class="font-semibold text-slate-800 text-sm mb-2 flex items-center gap-2">
                <span class="material-icons text-red-500">person_off</span> Belum Clock In ({{ $notClockedIn->count() }})
            </h4>
            @if($shift1->isNotEmpty())
                <p class="text-xs font-medium text-slate-500 mb-1">☀️ Shift 1</p>
                @foreach($shift1->take(5) as $s)
                    <div class="text-xs py-1 border-b flex justify-between">
                        <span>{{ $s->user->name }}</span>
                        <span class="text-slate-400">{{ $s->shift->start_time }}</span>
                    </div>
                @endforeach
            @endif
            @if($shift2->isNotEmpty())
                <p class="text-xs font-medium text-slate-500 mb-1 mt-2">🌙 Shift 2</p>
                @foreach($shift2->take(5) as $s)
                    <div class="text-xs py-1 border-b flex justify-between">
                        <span>{{ $s->user->name }}</span>
                        <span class="text-slate-400">{{ $s->shift->start_time }}</span>
                    </div>
                @endforeach
            @endif
            @if($notClockedIn->isEmpty())
                <p class="text-xs text-slate-400">Semua sudah clock in.</p>
            @endif
        </div>

        @php
            $outShift1 = $notClockedOut->filter(fn($s) => in_array($s->shift->name, ['Reguler 1 - 8 Jam', 'Satpam Pagi - 10 Jam', 'Satpam Middle - 10 Jam']));
            $outShift2 = $notClockedOut->filter(fn($s) => in_array($s->shift->name, ['Reguler 2 - 8 Jam', 'Satpam Malam - 10 Jam']));
        @endphp
        <div class="bg-white rounded-2xl shadow p-4">
            <h4 class="font-semibold text-slate-800 text-sm mb-2 flex items-center gap-2">
                <span class="material-icons text-amber-500">logout</span> Belum Clock Out ({{ $notClockedOut->count() }})
            </h4>
            @if($outShift1->isNotEmpty())
                <p class="text-xs font-medium text-slate-500 mb-1">☀️ Shift 1</p>
                @foreach($outShift1->take(5) as $s)
                    <div class="text-xs py-1 border-b flex justify-between">
                        <span>{{ $s->user->name }}</span>
                        <span class="text-slate-400">{{ $s->shift->end_time }}</span>
                    </div>
                @endforeach
            @endif
            @if($outShift2->isNotEmpty())
                <p class="text-xs font-medium text-slate-500 mb-1 mt-2">🌙 Shift 2</p>
                @foreach($outShift2->take(5) as $s)
                    <div class="text-xs py-1 border-b flex justify-between">
                        <span>{{ $s->user->name }}</span>
                        <span class="text-slate-400">{{ $s->shift->end_time }}</span>
                    </div>
                @endforeach
            @endif
            @if($notClockedOut->isEmpty())
                <p class="text-xs text-slate-400">Semua sudah clock out.</p>
            @endif
        </div>
    </div>

    {{-- Aksi Cepat --}}
    <div>
        <div class="flex items-center gap-3 mb-3">
            <span class="material-icons text-amber-500 text-xl">bolt</span>
            <h3 class="text-lg font-bold text-slate-800">Aksi Cepat</h3>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            <a href="{{ route('admin.employees.index') }}" class="relative bg-white rounded-xl p-4 shadow-sm hover:shadow-xl transition text-center border">
                <span class="material-icons text-blue-600 text-3xl">person_add</span>
                <p class="text-xs font-semibold mt-1">Tambah Karyawan</p>
            </a>
            <a href="{{ route('admin.schedules.index') }}" class="relative bg-white rounded-xl p-4 shadow-sm hover:shadow-xl transition text-center border">
                <span class="material-icons text-emerald-600 text-3xl">calendar_month</span>
                <p class="text-xs font-semibold mt-1">Atur Jadwal</p>
            </a>
            <a href="{{ route('admin.payroll.index') }}" class="relative bg-white rounded-xl p-4 shadow-sm hover:shadow-xl transition text-center border">
                <span class="material-icons text-amber-600 text-3xl">receipt_long</span>
                <p class="text-xs font-semibold mt-1">Generate Slip</p>
            </a>
            <a href="{{ route('admin.attendance.index') }}" class="relative bg-white rounded-xl p-4 shadow-sm hover:shadow-xl transition text-center border">
                <span class="material-icons text-purple-600 text-3xl">groups</span>
                <p class="text-xs font-semibold mt-1">Pantau Absensi</p>
            </a>
        </div>
    </div>

    {{-- Feed Aktivitas + Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl shadow p-4 md:p-6">
            <h3 class="font-semibold text-slate-800 mb-3 flex items-center gap-2">
                <span class="material-icons text-amber-500">bolt</span> Aktivitas Terkini
            </h3>
            @if($recentActivities->isNotEmpty())
                <div class="space-y-3">
                    @foreach($recentActivities as $a)
                        <div class="flex gap-3 items-start">
                            <div class="w-8 h-8 bg-{{ $a->color }}-100 rounded-full flex items-center justify-center">
                                <span class="material-icons text-{{ $a->color }}-600 text-sm">{{ $a->icon }}</span>
                            </div>
                            <div>
                                <p class="text-xs text-slate-600">{{ $a->text }}</p>
                                <p class="text-xs text-slate-400">{{ $a->time }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-slate-400">Belum ada aktivitas.</p>
            @endif
        </div>

        <div class="bg-white rounded-2xl shadow p-4 md:p-6">
            <h3 class="font-semibold text-slate-800 mb-3 flex items-center gap-2">
                <span class="material-icons text-amber-500">insights</span> Statistik Bulan Ini
            </h3>
            <div class="text-center text-slate-400 py-6">
                <span class="material-icons text-4xl opacity-30">bar_chart</span>
                <p class="text-xs mt-2">Grafik kehadiran & penggajian akan muncul di sini</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function updateClock() {
        const now = new Date();
        const timeStr = now.toLocaleTimeString('id-ID', { hour12: false });
        const el = document.getElementById('realtime-clock');
        if (el) el.innerText = timeStr;
    }
    setInterval(updateClock, 1000);
</script>
@endpush
@endsection