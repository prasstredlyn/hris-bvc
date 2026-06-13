<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('title', 'Dashboard') | AbsensiKu</title>
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#f59e0b">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="AbsensiVFS">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #94a3b8; border-radius: 3px; }
        .sidebar-link.active { background: #1e293b; color: #f59e0b; }
        .bottom-nav-item.active { color: #f59e0b; }
    </style>
    @stack('styles')
</head>
<body class="h-full bg-slate-50">

<div class="flex h-full relative">
    {{-- Overlay mobile --}}
    <div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden lg:hidden" onclick="closeSidebar()"></div>

    {{-- Sidebar (bisa di-scroll) --}}
    <aside id="sidebar" class="fixed top-0 left-0 h-full w-64 bg-slate-900 text-white z-50 transform -translate-x-full transition-transform duration-300 overflow-y-auto lg:relative lg:translate-x-0 lg:flex lg:flex-col shadow-xl">
        <div class="p-6 border-b border-slate-700/50 flex items-center gap-3">
    @php $logo = \App\Models\Setting::getValue('logo', null); @endphp
    @if($logo)
        <img src="{{ asset('storage/'.$logo) }}" class="w-9 h-9 rounded-lg object-cover">
    @else
        <div class="w-9 h-9 bg-amber-500 rounded-lg flex items-center justify-center">
            <span class="material-icons text-slate-900 text-xl">fingerprint</span>
        </div>
    @endif
    <div>
        <h1 class="font-bold text-lg leading-tight">{{ setting('company_name', 'AbsensiKu') }}</h1>
        <p class="text-xs text-slate-400">Employee Portal</p>
    </div>
</div>
        <nav class="flex-1 p-4 space-y-0.5">
            @auth
                @php $current = request()->route()->getName(); @endphp
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition sidebar-link {{ $current == 'dashboard' ? 'active' : 'hover:bg-slate-800' }}">
                    <span class="material-icons text-xl">dashboard</span> Dashboard
                </a>

                {{-- SUPER ADMIN --}}
                @role('super-admin')
                    <p class="text-slate-500 text-[10px] font-semibold uppercase tracking-wider mt-5 mb-2 px-3">Manajemen</p>
                    <a href="{{ route('admin.schedules.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ str_starts_with($current, 'admin.schedules') ? 'active' : 'hover:bg-slate-800' }}">
                        <span class="material-icons text-xl">calendar_month</span> Jadwal
                    </a>
                    <a href="{{ route('admin.attendance.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ str_starts_with($current, 'admin.attendance') ? 'active' : 'hover:bg-slate-800' }}">
                        <span class="material-icons text-xl">groups</span> Absensi
                    </a>
                    <a href="{{ route('admin.attendance.emergency-form') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ str_starts_with($current, 'admin.attendance.emergency') ? 'active' : 'hover:bg-slate-800' }}">
    <span class="material-icons text-xl">warning</span> Absen Darurat
</a>
                    {{-- 
<a href="{{ route('admin.attendance.dashboard') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ str_starts_with($current, 'admin.attendance.dashboard') ? 'active' : 'hover:bg-slate-800' }}">
    <span class="material-icons text-xl">dashboard</span> Dashboard Absensi
</a>
--}}
                    <a href="{{ route('admin.employees.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ str_starts_with($current, 'admin.employees') ? 'active' : 'hover:bg-slate-800' }}">
                        <span class="material-icons text-xl">people</span> Karyawan
                    </a>
                    <a href="{{ route('admin.payroll.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ str_starts_with($current, 'admin.payroll') ? 'active' : 'hover:bg-slate-800' }}">
                        <span class="material-icons text-xl">payments</span> Penggajian
                    </a>
                    <a href="{{ route('admin.overtime.approvals') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ str_starts_with($current, 'admin.overtime.approvals') ? 'active' : 'hover:bg-slate-800' }}">
                        <span class="material-icons text-xl">work_history</span> Persetujuan Lembur
                    </a>
                    <a href="{{ route('admin.overtime.history') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ str_starts_with($current, 'admin.overtime.history') ? 'active' : 'hover:bg-slate-800' }}">
                        <span class="material-icons text-xl">history</span> Riwayat Lembur
                    </a>
                    <a href="{{ route('profile.edit') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('profile.edit') ? 'active' : 'hover:bg-slate-800' }}">
    <span class="material-icons text-xl">person</span> Profil
</a>
                    <a href="{{ route('admin.settings.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ str_starts_with($current, 'admin.settings') ? 'active' : 'hover:bg-slate-800' }}">
                        <span class="material-icons text-xl">settings</span> Pengaturan
                    </a>
                @endrole

                {{-- MANAJER --}}
                @role('manager')
                    <p class="text-slate-500 text-[10px] font-semibold uppercase tracking-wider mt-5 mb-2 px-3">Manajer</p>
                    <a href="{{ route('manager.team.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ str_starts_with($current, 'manager.team') ? 'active' : 'hover:bg-slate-800' }}">
                        <span class="material-icons text-xl">group</span> Tim Saya
                    </a>
                    <a href="{{ route('admin.schedules.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ str_starts_with($current, 'admin.schedules') ? 'active' : 'hover:bg-slate-800' }}">
                        <span class="material-icons text-xl">calendar_month</span> Jadwal
                    </a>
                    <a href="{{ route('admin.attendance.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ str_starts_with($current, 'admin.attendance') ? 'active' : 'hover:bg-slate-800' }}">
                        <span class="material-icons text-xl">groups</span> Absensi
                    </a>
                    <a href="{{ route('admin.payroll.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ str_starts_with($current, 'admin.payroll') ? 'active' : 'hover:bg-slate-800' }}">
                        <span class="material-icons text-xl">payments</span> Penggajian
                    </a>
                    <a href="{{ route('admin.overtime.approvals') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ str_starts_with($current, 'admin.overtime.approvals') ? 'active' : 'hover:bg-slate-800' }}">
                        <span class="material-icons text-xl">work_history</span> Persetujuan Lembur
                    </a>
                @endrole

                {{-- KARYAWAN --}}
                @role('employee')
                    <p class="text-slate-500 text-xs uppercase mt-4 mb-2 px-3">Karyawan</p>
                    <a href="{{ route('employee.attendance.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('employee.attendance.*') ? 'bg-slate-700 text-amber-400' : 'hover:bg-slate-800' }}">
                        <span class="material-icons">photo_camera</span> Absen Mandiri
                    </a>
                    <a href="{{ route('employee.schedules.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition hover:bg-slate-800">
                        <span class="material-icons">calendar_month</span> Jadwal Saya
                    </a>
                    <a href="{{ route('employee.payroll.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition hover:bg-slate-800">
                        <span class="material-icons">receipt_long</span> Slip Gaji
                    </a>
                    <a href="{{ route('employee.attendance.history') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition hover:bg-slate-800">
                        <span class="material-icons">history</span> Riwayat Absensi
                    </a>
                    <a href="{{ route('employee.overtime.history') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition hover:bg-slate-800">
                        <span class="material-icons">work_history</span> Riwayat Lembur
                    </a>
                    <a href="{{ route('profile.edit') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition hover:bg-slate-800">
                        <span class="material-icons">person</span> Profil
                    </a>
                @endrole
            @endauth
        </nav>
        <div class="p-4 border-t border-slate-700/50">
            <div class="px-4 pb-2 text-center">
                <p class="text-[10px] text-slate-500">Developed by {{ setting('developer_name', '@prasstredlyn') }}</p>
            </div>
            <div class="px-4 pb-2 text-center">
    <p class="text-[10px] text-slate-500">
        <a href="{{ route('privacy') }}" class="hover:text-slate-300">Privasi</a> |
        <a href="{{ route('terms') }}" class="hover:text-slate-300">Syarat</a> |
        <a href="{{ route('guide') }}" class="hover:text-slate-300">Panduan</a>
    </p>
</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="flex items-center gap-2 w-full px-3 py-2 text-slate-400 hover:bg-slate-800 rounded-lg transition">
                    <span class="material-icons">logout</span> Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Konten Utama --}}
    <div class="flex-1 flex flex-col overflow-hidden w-full pb-16 lg:pb-0">
        {{-- Header --}}
        <header class="bg-white shadow-sm border-b border-slate-200 px-4 sm:px-6 py-3 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <button class="lg:hidden text-slate-700 p-1 rounded" onclick="openSidebar()">
                    <span class="material-icons text-2xl">menu</span>
                </button>
                <h1 class="text-lg sm:text-xl font-semibold text-slate-800 truncate">@yield('header_title', 'Dashboard')</h1>
            </div>
            <div class="flex items-center gap-3 flex-shrink-0">
                @auth
                    <div class="hidden sm:block text-right">
                        <p class="text-sm font-medium text-slate-700">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500 capitalize">{{ auth()->user()->roles->first()->name ?? 'User' }}</p>
                    </div>
                    @if(auth()->user()->profile_photo)
    <img src="{{ asset('storage/'.auth()->user()->profile_photo) }}" class="w-8 h-8 rounded-full object-cover shadow">
@else
    <div class="w-8 h-8 bg-amber-500 text-white rounded-full flex items-center justify-center font-bold shadow text-sm">
        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
    </div>
@endif
                @endauth
            </div>
        </header>

        {{-- Main Content --}}
        <main class="flex-1 overflow-y-auto p-4 sm:p-6 bg-slate-50">
            @include('components.flash-messages')
            @yield('content')
        </main>
    </div>
</div>

{{-- Bottom Navigation Bar (Mobile) --}}
<div class="fixed bottom-0 left-0 right-0 bg-white border-t border-slate-200 lg:hidden z-40">
    <div class="flex justify-around py-2">
        @auth
            @if(auth()->user()->hasRole('super-admin|manager'))
                <a href="{{ route('admin.attendance.index') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('admin.attendance.*') ? 'text-amber-500' : 'text-slate-500' }}">
                    <span class="material-icons text-2xl">groups</span> Absensi
                </a>
                <a href="{{ route('admin.schedules.index') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('admin.schedules.*') ? 'text-amber-500' : 'text-slate-500' }}">
                    <span class="material-icons text-2xl">calendar_month</span> Jadwal
                </a>
                <a href="{{ route('dashboard') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('dashboard') ? 'text-amber-500' : 'text-slate-500' }}">
                    <span class="material-icons text-2xl">dashboard</span> Beranda
                </a>
                <a href="{{ route('admin.payroll.index') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('admin.payroll.*') ? 'text-amber-500' : 'text-slate-500' }}">
                    <span class="material-icons text-2xl">payments</span> Gaji
                </a>
                <a href="{{ route('admin.employees.index') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('admin.employees.*') ? 'text-amber-500' : 'text-slate-500' }}">
                    <span class="material-icons text-2xl">people</span> Karyawan
                </a>
            @else
                <a href="{{ route('employee.attendance.index') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('employee.attendance.*') ? 'text-amber-500' : 'text-slate-500' }}">
                    <span class="material-icons text-2xl">photo_camera</span> Absen
                </a>
                <a href="{{ route('employee.schedules.index') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('employee.schedules.*') ? 'text-amber-500' : 'text-slate-500' }}">
                    <span class="material-icons text-2xl">calendar_month</span> Jadwal
                </a>
                <a href="{{ route('dashboard') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('dashboard') ? 'text-amber-500' : 'text-slate-500' }}">
                    <span class="material-icons text-2xl">dashboard</span> Beranda
                </a>
                <a href="{{ route('employee.payroll.index') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('employee.payroll.*') ? 'text-amber-500' : 'text-slate-500' }}">
                    <span class="material-icons text-2xl">receipt_long</span> Gaji
                </a>
                <a href="{{ route('employee.attendance.history') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('employee.attendance.history') ? 'text-amber-500' : 'text-slate-500' }}">
                    <span class="material-icons text-2xl">history</span> Riwayat
                </a>
            @endif
        @endauth
    </div>
</div>

{{-- Script --}}
<script>
    function openSidebar() {
        document.getElementById('sidebar').classList.remove('-translate-x-full');
        document.getElementById('overlay').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.add('-translate-x-full');
        document.getElementById('overlay').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }
</script>
<script>
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
      navigator.serviceWorker.register('/serviceworker.js')
        .then(reg => console.log('Service Worker registered', reg.scope))
        .catch(err => console.log('Service Worker failed', err));
    });
  }
</script>

@stack('scripts')
</body>
</html>