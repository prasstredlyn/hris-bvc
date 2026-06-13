@extends('layouts.app')
@section('title', 'Profil Saya | HRIS App')
@section('header_title', 'Profil Saya')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    {{-- Header Profil --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <div class="flex flex-col sm:flex-row items-center gap-6 mb-6">
            <div class="w-24 h-24 bg-slate-200 rounded-full overflow-hidden flex-shrink-0 border-4 border-amber-200">
                @if(auth()->user()->profile_photo)
                    <img src="{{ asset('storage/'.auth()->user()->profile_photo) }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-slate-400 text-3xl font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                @endif
            </div>
            <div>
                <h2 class="text-xl font-bold text-slate-800">{{ auth()->user()->name }}</h2>
                <p class="text-slate-500">{{ auth()->user()->position ?? 'Karyawan' }}</p>
                <p class="text-slate-400 text-sm">{{ auth()->user()->employee_code }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- ========== INFORMASI PRIBADI ========== --}}
                <div class="md:col-span-2">
                    <h3 class="font-semibold text-slate-800 mb-3 border-b pb-2">Informasi Pribadi</h3>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Nama Lengkap *</label>
                    <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required
                           class="w-full border rounded-lg px-3 py-2.5 mt-1">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Email *</label>
                    <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required
                           class="w-full border rounded-lg px-3 py-2.5 mt-1">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">No. Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}"
                           class="w-full border rounded-lg px-3 py-2.5 mt-1">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Tanggal Lahir</label>
                    <input type="date" name="birth_date" value="{{ old('birth_date', auth()->user()->birth_date?->format('Y-m-d')) }}"
                           class="w-full border rounded-lg px-3 py-2.5 mt-1">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Jenis Kelamin</label>
                    <select name="gender" class="w-full border rounded-lg px-3 py-2.5 mt-1">
                        <option value="">Pilih</option>
                        <option value="L" {{ old('gender', auth()->user()->gender) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('gender', auth()->user()->gender) == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700">Alamat</label>
                    <textarea name="address" rows="2" class="w-full border rounded-lg px-3 py-2.5 mt-1">{{ old('address', auth()->user()->address) }}</textarea>
                </div>

                {{-- ========== INFORMASI PEKERJAAN (READ-ONLY) ========== --}}
                <div class="md:col-span-2">
                    <h3 class="font-semibold text-slate-800 mb-3 border-b pb-2">Informasi Pekerjaan</h3>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Posisi / Jabatan</label>
                    <input type="text" value="{{ auth()->user()->position ?? '-' }}" readonly
                           class="w-full border rounded-lg px-3 py-2.5 mt-1 bg-slate-50 text-slate-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Atasan / Manajer</label>
                    <input type="text" value="{{ auth()->user()->manager?->name ?? '-' }}" readonly
                           class="w-full border rounded-lg px-3 py-2.5 mt-1 bg-slate-50 text-slate-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Tanggal Bergabung</label>
                    <input type="text" value="{{ auth()->user()->join_date?->format('d M Y') ?? '-' }}" readonly
                           class="w-full border rounded-lg px-3 py-2.5 mt-1 bg-slate-50 text-slate-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Status Kepegawaian</label>
                    <input type="text" value="{{ auth()->user()->employment_status ?? 'Tetap' }}" readonly
                           class="w-full border rounded-lg px-3 py-2.5 mt-1 bg-slate-50 text-slate-500">
                </div>

                {{-- ========== PENGATURAN AKUN ========== --}}
                <div class="md:col-span-2">
                    <h3 class="font-semibold text-slate-800 mb-3 border-b pb-2">Pengaturan Akun</h3>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Password Baru <span class="text-slate-400">(kosongkan jika tidak diubah)</span></label>
                    <input type="password" name="password" class="w-full border rounded-lg px-3 py-2.5 mt-1">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Foto Profil</label>
                    <input type="file" name="profile_photo" accept="image/*" class="w-full border rounded-lg px-3 py-2.5 mt-1">
                    <p class="text-xs text-slate-400 mt-1">Format JPG/PNG, maks. 2MB</p>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="bg-amber-500 text-white px-6 py-2.5 rounded-lg text-sm font-medium">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    {{-- Statistik Kehadiran Ringkas --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <h3 class="font-semibold text-slate-800 mb-3">Statistik Kehadiran Bulan Ini</h3>
        @php
            $userId = auth()->id();
            $monthStart = now()->startOfMonth()->toDateString();
            $today = now()->toDateString();
            $hadir = App\Models\Attendance::where('user_id', $userId)
                ->whereHas('schedule', fn($q) => $q->whereBetween('date', [$monthStart, $today]))
                ->count();
            $terlambat = App\Models\Attendance::where('user_id', $userId)
                ->where('late_minutes', '>', 0)
                ->whereHas('schedule', fn($q) => $q->whereBetween('date', [$monthStart, $today]))
                ->count();
            $totalJadwal = App\Models\ShiftSchedule::where('user_id', $userId)
                ->whereBetween('date', [$monthStart, $today])
                ->where('is_day_off', false)
                ->count();
            $mangkir = max(0, $totalJadwal - $hadir);
        @endphp
        <div class="grid grid-cols-3 gap-4 text-center">
            <div>
                <p class="text-green-600 text-2xl font-bold">{{ $hadir }}</p>
                <p class="text-slate-500 text-xs">Hadir</p>
            </div>
            <div>
                <p class="text-red-500 text-2xl font-bold">{{ $terlambat }}</p>
                <p class="text-slate-500 text-xs">Terlambat</p>
            </div>
            <div>
                <p class="text-orange-500 text-2xl font-bold">{{ $mangkir }}</p>
                <p class="text-slate-500 text-xs">Mangkir</p>
            </div>
        </div>
    </div>
</div>
@endsection