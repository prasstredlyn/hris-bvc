@extends('layouts.app')
@section('title', 'Pengaturan | HRIS App')
@section('header_title', 'Pengaturan Aplikasi')

@section('content')
<div class="max-w-3xl mx-auto">
    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf
        <div class="space-y-6">
            {{-- ========== PENGATURAN APLIKASI ========== --}}
            <div class="bg-white rounded-2xl shadow p-6">
                <h3 class="font-semibold text-slate-800 border-b pb-2 mb-4">Pengaturan Aplikasi</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Nama Perusahaan</label>
                        <input type="text" name="company_name" value="{{ old('company_name', $settings['company_name'] ?? '') }}" required
                               class="w-full border rounded-lg px-3 py-2.5 mt-1">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Nama Aplikasi</label>
                        <input type="text" name="app_name" value="{{ old('app_name', $settings['app_name'] ?? 'AbsensiKu') }}" required
                               class="w-full border rounded-lg px-3 py-2.5 mt-1">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Developer Credit</label>
                        <input type="text" name="developer_name" value="{{ old('developer_name', $settings['developer_name'] ?? '@prasstredlyn') }}" required
                               class="w-full border rounded-lg px-3 py-2.5 mt-1">
                        <p class="text-xs text-slate-400 mt-1">Ditampilkan di sidebar & halaman login</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Alamat Perusahaan</label>
                        <textarea name="company_address" rows="2" class="w-full border rounded-lg px-3 py-2.5 mt-1">{{ old('company_address', $settings['company_address'] ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Logo Perusahaan</label>
                        @if(isset($settings['logo']))
                            <img src="{{ asset('storage/'.$settings['logo']) }}" class="h-10 mb-2 rounded">
                        @endif
                        <input type="file" name="logo" accept="image/*" class="w-full border rounded-lg px-3 py-2.5 mt-1">
                    </div>
                </div>
            </div>

            {{-- ========== PENGATURAN ABSENSI ========== --}}
            <div class="bg-white rounded-2xl shadow p-6">
                <h3 class="font-semibold text-slate-800 border-b pb-2 mb-4">Pengaturan Absensi</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Toleransi Keterlambatan (menit)</label>
                        <input type="number" name="late_tolerance" value="{{ old('late_tolerance', $settings['late_tolerance'] ?? 11) }}" required min="0" max="60"
                               class="w-full border rounded-lg px-3 py-2.5 mt-1">
                        <p class="text-xs text-slate-400 mt-1">Keterlambatan ≤ nilai ini tidak dihitung terlambat</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Radius GPS (meter)</label>
                        <input type="number" name="gps_radius" value="{{ old('gps_radius', $settings['gps_radius'] ?? 50) }}" required min="10" max="500"
                               class="w-full border rounded-lg px-3 py-2.5 mt-1">
                        <p class="text-xs text-slate-400 mt-1">Jarak maksimal dari titik pusat toko</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Latitude Pusat Toko</label>
                        <input type="text" name="center_lat" value="{{ old('center_lat', $settings['center_lat'] ?? '-7.5567') }}"
                               class="w-full border rounded-lg px-3 py-2.5 mt-1">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Longitude Pusat Toko</label>
                        <input type="text" name="center_lon" value="{{ old('center_lon', $settings['center_lon'] ?? '110.8255') }}"
                               class="w-full border rounded-lg px-3 py-2.5 mt-1">
                    </div>
                    <div class="flex items-center gap-3 md:col-span-2">
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" name="require_selfie_out" value="1" {{ ($settings['require_selfie_out'] ?? '1') == '1' ? 'checked' : '' }} class="rounded">
                            Wajib selfie saat clock out
                        </label>
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" name="require_gps" value="1" {{ ($settings['require_gps'] ?? '1') == '1' ? 'checked' : '' }} class="rounded">
                            Wajib GPS aktif
                        </label>
                    </div>
                </div>
            </div>

            {{-- ========== PENGATURAN GAJI ========== --}}
            <div class="bg-white rounded-2xl shadow p-6">
                <h3 class="font-semibold text-slate-800 border-b pb-2 mb-4">Pengaturan Gaji</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Tarif Lembur (x kali tarif normal)</label>
                        <input type="number" name="overtime_rate" value="{{ old('overtime_rate', $settings['overtime_rate'] ?? 1.0) }}" required min="1.0" max="3.0" step="0.1"
                               class="w-full border rounded-lg px-3 py-2.5 mt-1">
                        <p class="text-xs text-slate-400 mt-1">1.0 = sama dengan tarif normal, 1.5 = 1.5x lipat</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Maksimal Jam Lembur per Hari</label>
                        <input type="number" name="max_overtime_hours" value="{{ old('max_overtime_hours', $settings['max_overtime_hours'] ?? 4) }}" required min="0" max="12"
                               class="w-full border rounded-lg px-3 py-2.5 mt-1">
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white px-6 py-3 rounded-lg text-sm font-medium">
                    Simpan Semua Pengaturan
                </button>
            </div>
        </div>
    </form>
</div>
@endsection