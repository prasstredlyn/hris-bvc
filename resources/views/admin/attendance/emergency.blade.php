@extends('layouts.app')
@section('title', 'Absen Darurat | HRIS App')
@section('header_title', 'Absen Darurat')

@section('content')
<div class="max-w-2xl mx-auto">
    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4 text-sm">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow p-6">
        <h3 class="font-semibold text-slate-800 border-b pb-2 mb-4 flex items-center gap-2">
            <span class="material-icons text-red-500">warning</span> Form Absen Darurat
        </h3>
        <p class="text-xs text-slate-500 mb-4">Gunakan form ini hanya jika karyawan mengalami kendala teknis (HP mati, aplikasi error, dll).</p>

        <form method="POST" action="{{ route('admin.attendance.emergency-store') }}" enctype="multipart/form-data">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Karyawan *</label>
                    <select name="user_id" required class="w-full border rounded-lg px-3 py-2.5 mt-1">
                        <option value="">Pilih Karyawan</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}" {{ old('user_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                        @endforeach
                    </select>
                    @error('user_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Aksi *</label>
                    <select name="action" required class="w-full border rounded-lg px-3 py-2.5 mt-1">
                        <option value="">Pilih Aksi</option>
                        <option value="clock_in" {{ old('action') == 'clock_in' ? 'selected' : '' }}>Clock In (Masuk)</option>
                        <option value="clock_out" {{ old('action') == 'clock_out' ? 'selected' : '' }}>Clock Out (Pulang)</option>
                    </select>
                    @error('action') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700">Alasan *</label>
                    <textarea name="reason" rows="2" required class="w-full border rounded-lg px-3 py-2.5 mt-1" placeholder="Contoh: HP mati, baterai habis"></textarea>
                    @error('reason') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Foto Dokumentasi (opsional)</label>
                    <input type="file" name="photo" accept="image/*" class="w-full border rounded-lg px-3 py-2.5 mt-1">
                    <p class="text-xs text-slate-400 mt-1">Upload bukti/foto dari karyawan jika ada</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Lokasi Saat Ini (opsional)</label>
                    <div class="flex gap-2 mt-1">
                        <input type="text" id="lat" name="lat" readonly class="w-full border rounded-lg px-3 py-2.5 bg-slate-50" placeholder="Latitude">
                        <input type="text" id="lon" name="lon" readonly class="w-full border rounded-lg px-3 py-2.5 bg-slate-50" placeholder="Longitude">
                        <button type="button" onclick="getLocation()" class="bg-slate-800 text-white px-3 py-2.5 rounded-lg text-sm flex items-center gap-1">
                            <span class="material-icons text-sm">location_on</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="bg-red-500 text-white px-6 py-2.5 rounded-lg text-sm font-medium">
                    Simpan Absen Darurat
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(pos => {
                document.getElementById('lat').value = pos.coords.latitude;
                document.getElementById('lon').value = pos.coords.longitude;
            }, err => {
                alert('Gagal mendapatkan lokasi: ' + err.message);
            });
        } else {
            alert('Geolocation tidak didukung browser ini.');
        }
    }
</script>
@endpush
@endsection