@extends('layouts.app')

@section('title', 'Edit Karyawan | HRIS App')
@section('header_title', 'Edit ' . $employee->name)

@section('content')
<div class="max-w-3xl mx-auto">
    {{-- Tombol Kembali --}}
    <a href="{{ route('admin.employees.index') }}" class="inline-flex items-center gap-1 text-slate-600 hover:text-slate-800 mb-4 text-sm">
        <span class="material-icons text-sm">arrow_back</span> Kembali
    </a>

    {{-- Card Form --}}
    <div class="bg-white rounded-2xl shadow p-4 sm:p-6">
        <form method="POST" action="{{ route('admin.employees.update', $employee) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- ========== BAGIAN 1: DATA UTAMA ========== --}}
                <div class="md:col-span-2">
                    <h3 class="font-semibold text-slate-800 mb-3 border-b pb-2">Informasi Dasar</h3>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Nama Lengkap *</label>
                    <input type="text" name="name" value="{{ old('name', $employee->name) }}" required
                           class="w-full border @error('name') border-red-300 @else border-slate-200 @enderror rounded-lg px-3 py-2.5 mt-1">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Email *</label>
                    <input type="email" name="email" value="{{ old('email', $employee->email) }}" required
                           class="w-full border @error('email') border-red-300 @else border-slate-200 @enderror rounded-lg px-3 py-2.5 mt-1">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Password <span class="text-slate-400">(kosongkan jika tidak diubah)</span></label>
                    <input type="password" name="password"
                           class="w-full border @error('password') border-red-300 @else border-slate-200 @enderror rounded-lg px-3 py-2.5 mt-1">
                    @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Kode Karyawan *</label>
                    <input type="text" name="employee_code" value="{{ old('employee_code', $employee->employee_code) }}" required
                           class="w-full border @error('employee_code') border-red-300 @else border-slate-200 @enderror rounded-lg px-3 py-2.5 mt-1">
                    @error('employee_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- ========== BAGIAN 2: PROFIL PRIBADI ========== --}}
                <div class="md:col-span-2 mt-2">
                    <h3 class="font-semibold text-slate-800 mb-3 border-b pb-2">Informasi Pribadi</h3>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">No. Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $employee->phone) }}"
                           class="w-full border @error('phone') border-red-300 @else border-slate-200 @enderror rounded-lg px-3 py-2.5 mt-1">
                    @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Tanggal Lahir</label>
                    <input type="date" name="birth_date" value="{{ old('birth_date', $employee->birth_date?->format('Y-m-d')) }}"
                           class="w-full border @error('birth_date') border-red-300 @else border-slate-200 @enderror rounded-lg px-3 py-2.5 mt-1">
                    @error('birth_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Jenis Kelamin</label>
                    <select name="gender" class="w-full border rounded-lg px-3 py-2.5 mt-1">
                        <option value="">Pilih</option>
                        <option value="L" {{ old('gender', $employee->gender) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('gender', $employee->gender) == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700">Alamat</label>
                    <textarea name="address" rows="2"
                              class="w-full border @error('address') border-red-300 @else border-slate-200 @enderror rounded-lg px-3 py-2.5 mt-1">{{ old('address', $employee->address) }}</textarea>
                    @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- ========== BAGIAN 3: PEKERJAAN ========== --}}
                <div class="md:col-span-2 mt-2">
                    <h3 class="font-semibold text-slate-800 mb-3 border-b pb-2">Informasi Pekerjaan</h3>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Tanggal Bergabung</label>
                    <input type="date" name="join_date" value="{{ old('join_date', $employee->join_date?->format('Y-m-d')) }}"
                           class="w-full border @error('join_date') border-red-300 @else border-slate-200 @enderror rounded-lg px-3 py-2.5 mt-1">
                    @error('join_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Status Kepegawaian</label>
                    <select name="employment_status" class="w-full border rounded-lg px-3 py-2.5 mt-1">
                        @foreach(['Tetap','Kontrak','Magang','Resign'] as $status)
                            <option value="{{ $status }}" {{ old('employment_status', $employee->employment_status) == $status ? 'selected' : '' }}>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Manajer</label>
                    <select name="manager_id" class="w-full border rounded-lg px-3 py-2.5 mt-1">
                        <option value="">Tanpa Manajer</option>
                        @foreach($managers as $mgr)
                            <option value="{{ $mgr->id }}" {{ old('manager_id', $employee->manager_id) == $mgr->id ? 'selected' : '' }}>{{ $mgr->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Hari Libur Mingguan</label>
                    <select name="weekly_off_day" class="w-full border rounded-lg px-3 py-2.5 mt-1">
                        <option value="">Belum diatur</option>
                        @for($i=0;$i<7;$i++)
                            <option value="{{ $i }}" {{ old('weekly_off_day', $employee->weekly_off_day) == (string)$i ? 'selected' : '' }}>
                                {{ ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'][$i] }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Posisi / Jabatan</label>
                    <select name="position" class="w-full border rounded-lg px-3 py-2.5 mt-1">
                        <option value="">Pilih Posisi</option>
                        @php
                            $positions = [
                                'Manajer', 'Supervisor', 'Kasir', 'Pramuniaga',
                                'Pramuniaga + Tim Kreatif', 'Security', 'Satpam',
                                'Gudang', 'Tim Kreatif', 'CEO IT',
                            ];
                        @endphp
                        @foreach($positions as $pos)
                            <option value="{{ $pos }}" {{ old('position', $employee->position) == $pos ? 'selected' : '' }}>{{ $pos }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- ========== BAGIAN 4: GAJI ========== --}}
                <div class="md:col-span-2 mt-2">
                    <h3 class="font-semibold text-slate-800 mb-3 border-b pb-2">Informasi Gaji</h3>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Gaji Bulanan (Rp) <span class="text-xs text-slate-400">(opsional)</span></label>
                    <input type="number" name="monthly_salary" id="monthly_salary" value="{{ old('monthly_salary', $employee->monthly_salary) }}" min="0"
                           class="w-full border @error('monthly_salary') border-red-300 @else border-slate-200 @enderror rounded-lg px-3 py-2.5 mt-1"
                           oninput="handleMonthlyInput()">
                    <p class="text-xs text-slate-400 mt-1">Tarif per jam otomatis: Rp <span id="calculated-rate">{{ $employee->monthly_salary ? number_format($employee->monthly_salary / 208) : ($rate?->hourly_rate ?? 0) }}</span>/jam</p>
                    @error('monthly_salary') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Atau Tarif Per Jam Langsung (Rp) <span class="text-xs text-slate-400">(manual)</span></label>
                    <input type="number" name="hourly_rate" id="hourly_rate" value="{{ old('hourly_rate', $rate?->hourly_rate ?? '') }}" min="0"
                           class="w-full border @error('hourly_rate') border-red-300 @else border-slate-200 @enderror rounded-lg px-3 py-2.5 mt-1"
                           oninput="handleHourlyInput()">
                    @error('hourly_rate') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Foto Profil --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700">Foto Profil <span class="text-slate-400">(biarkan kosong jika tidak diubah)</span></label>
                    <input type="file" name="profile_photo" accept="image/*"
                           class="w-full border @error('profile_photo') border-red-300 @else border-slate-200 @enderror rounded-lg px-3 py-2.5 mt-1">
                    @if($employee->profile_photo)
                        <p class="text-xs text-slate-400 mt-1">Foto saat ini: {{ $employee->profile_photo }}</p>
                    @endif
                    @error('profile_photo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="mt-8 flex justify-end gap-3">
                <a href="{{ route('admin.employees.index') }}" class="text-slate-600 hover:text-slate-800 px-4 py-2.5 text-sm">Batal</a>
                <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white px-6 py-2.5 rounded-lg text-sm font-medium">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function handleMonthlyInput() {
        const monthly = parseFloat(document.getElementById('monthly_salary').value);
        const hourlyInput = document.getElementById('hourly_rate');
        const calculated = document.getElementById('calculated-rate');
        if (monthly > 0) {
            const hourly = Math.round(monthly / 208);
            hourlyInput.value = hourly;
            hourlyInput.readOnly = true;
            calculated.textContent = new Intl.NumberFormat('id-ID').format(hourly);
        } else {
            hourlyInput.value = '';
            hourlyInput.readOnly = false;
            calculated.textContent = '0';
        }
    }
    function handleHourlyInput() {
        if (document.getElementById('hourly_rate').value) {
            document.getElementById('monthly_salary').value = '';
        }
    }
    document.addEventListener('DOMContentLoaded', () => {
        if (document.getElementById('monthly_salary').value) handleMonthlyInput();
    });
</script>
@endpush