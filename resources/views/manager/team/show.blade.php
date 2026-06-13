@extends('layouts.app')
@section('title', 'Detail ' . $employee->name . ' | HRIS App')
@section('header_title', 'Detail Anggota Tim')

@section('content')
<div class="max-w-4xl mx-auto">
    <x-back-button :route="route('manager.team.index')" />

    {{-- Profil Singkat --}}
    <div class="bg-white rounded-2xl shadow p-6 mb-6">
        <div class="flex flex-col sm:flex-row items-center gap-6 mb-6">
            <div class="w-24 h-24 bg-slate-200 rounded-full overflow-hidden flex-shrink-0 border-4 border-amber-200">
                @if($employee->profile_photo)
                    <img src="{{ asset('storage/'.$employee->profile_photo) }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-slate-400 text-3xl font-bold">
                        {{ strtoupper(substr($employee->name, 0, 2)) }}
                    </div>
                @endif
            </div>
            <div>
                <h2 class="text-xl font-bold text-slate-800">{{ $employee->name }}</h2>
                <p class="text-slate-500">{{ $employee->position ?? 'Karyawan' }}</p>
                <p class="text-slate-400 text-sm">{{ $employee->employee_code }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="font-semibold text-slate-800 mb-3 border-b pb-2">Informasi Pribadi</h3>
                <div class="space-y-2 text-sm">
                    <div><span class="text-slate-500">Email:</span> <span class="font-medium">{{ $employee->email }}</span></div>
                    <div><span class="text-slate-500">Telepon:</span> <span class="font-medium">{{ $employee->phone ?? '-' }}</span></div>
                    <div><span class="text-slate-500">Tanggal Lahir:</span> <span class="font-medium">{{ $employee->birth_date?->format('d M Y') ?? '-' }}</span></div>
                    <div><span class="text-slate-500">Jenis Kelamin:</span> <span class="font-medium">{{ $employee->gender == 'L' ? 'Laki-laki' : ($employee->gender == 'P' ? 'Perempuan' : '-') }}</span></div>
                    <div><span class="text-slate-500">Alamat:</span> <span class="font-medium">{{ $employee->address ?? '-' }}</span></div>
                </div>
            </div>
            <div>
                <h3 class="font-semibold text-slate-800 mb-3 border-b pb-2">Informasi Pekerjaan</h3>
                <div class="space-y-2 text-sm">
                    <div><span class="text-slate-500">Atasan:</span> <span class="font-medium">{{ $employee->manager?->name ?? '-' }}</span></div>
                    <div><span class="text-slate-500">Tanggal Bergabung:</span> <span class="font-medium">{{ $employee->join_date?->format('d M Y') ?? '-' }}</span></div>
                    <div><span class="text-slate-500">Status:</span> <span class="font-medium">{{ $employee->employment_status ?? 'Tetap' }}</span></div>
                    <div><span class="text-slate-500">Tarif/Jam:</span> <span class="font-medium">Rp{{ number_format($employee->latestHourlyRate?->hourly_rate ?? 0) }}</span></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Ringkasan Bulan Ini --}}
    <div class="bg-white rounded-2xl shadow p-6 mb-6">
        <h3 class="font-semibold text-slate-800 mb-3">Ringkasan Bulan Ini</h3>
        <div class="grid grid-cols-3 gap-4 text-center">
            <div>
                <p class="text-green-600 text-2xl font-bold">{{ $totalHadir }}</p>
                <p class="text-slate-500 text-xs">Hadir</p>
            </div>
            <div>
                <p class="text-red-500 text-2xl font-bold">{{ $totalTerlambat }}</p>
                <p class="text-slate-500 text-xs">Terlambat</p>
            </div>
            <div>
                <p class="text-orange-500 text-2xl font-bold">{{ $totalMangkir }}</p>
                <p class="text-slate-500 text-xs">Mangkir</p>
            </div>
        </div>
    </div>

    {{-- Riwayat Absensi --}}
    <div class="bg-white rounded-2xl shadow p-6 mb-6">
        <h3 class="font-semibold text-slate-800 mb-3">Riwayat Absensi</h3>

        <form method="GET" class="flex flex-wrap gap-3 items-end mb-4">
            <div>
                <label class="block text-xs text-slate-500 mb-1">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="border border-slate-200 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Sampai Tanggal</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="border border-slate-200 rounded-lg px-3 py-2 text-sm">
            </div>
            <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-1">
                <span class="material-icons text-sm">filter_list</span> Filter
            </button>
            <a href="{{ route('manager.team.show', $employee) }}" class="text-slate-500 hover:text-slate-700 text-sm py-2">Reset</a>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full text-xs border">
                <thead class="bg-slate-100">
                    <tr>
                        <th class="px-2 py-1">Tanggal</th>
                        <th class="px-2 py-1">Shift</th>
                        <th class="px-2 py-1">Masuk</th>
                        <th class="px-2 py-1">Pulang</th>
                        <th class="px-2 py-1">Telat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $att)
                    <tr class="border-t">
                        <td class="px-2 py-1 text-center">{{ $att->schedule->date->format('d/m') }}</td>
                        <td class="px-2 py-1 text-center">{{ $att->schedule->shift->name ?? '-' }}</td>
                        <td class="px-2 py-1 text-center">{{ $att->clock_in?->format('H:i') ?? '-' }}</td>
                        <td class="px-2 py-1 text-center">{{ $att->clock_out?->format('H:i') ?? '-' }}</td>
                        <td class="px-2 py-1 text-center {{ $att->late_minutes > 0 ? 'text-red-500' : '' }}">{{ $att->late_minutes }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4 text-slate-400">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $attendances->links() }}
        </div>
    </div>

    {{-- Slip Gaji Terakhir --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <h3 class="font-semibold text-slate-800 mb-3">Slip Gaji Terakhir</h3>
        @if($lastPayroll)
            <div class="bg-slate-50 rounded-xl p-4 text-sm">
                <p>Periode: {{ $lastPayroll->period->start_date->format('d/m/Y') }} - {{ $lastPayroll->period->end_date->format('d/m/Y') }}</p>
                <p>Gaji Kotor: Rp{{ number_format($lastPayroll->gross_amount) }}</p>
                <p>Potongan: -Rp{{ number_format($lastPayroll->deduction_amount) }}</p>
                <p>Lembur: +Rp{{ number_format($lastPayroll->overtime_amount) }}</p>
                <p>Bonus: +Rp{{ number_format($lastPayroll->bonus_amount) }}</p>
                <p class="font-bold">Gaji Bersih: Rp{{ number_format($lastPayroll->net_amount) }}</p>
                <a href="{{ route('admin.payroll.employee-detail', ['period' => $lastPayroll->payroll_period_id, 'employee' => $employee->id]) }}" class="text-blue-500 text-xs mt-2 inline-block">Lihat detail slip</a>
            </div>
        @else
            <p class="text-slate-400 text-sm">Belum ada slip gaji final.</p>
        @endif
    </div>
</div>
@endsection