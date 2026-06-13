@extends('layouts.app')
@section('title', 'Detail Karyawan | HRIS App')
@section('header_title', 'Detail Karyawan')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl shadow overflow-hidden">
    {{-- Header dengan foto dan nama --}}
    <div class="p-6 border-b flex items-center gap-4">
        @if($employee->profile_photo)
            <img src="{{ asset('storage/'.$employee->profile_photo) }}" 
                 class="w-20 h-20 rounded-full object-cover border-2 border-slate-200">
        @else
            <div class="w-20 h-20 bg-slate-200 text-slate-500 rounded-full flex items-center justify-center text-2xl font-bold">
                {{ strtoupper(substr($employee->name, 0, 2)) }}
            </div>
        @endif
        <div>
            <h2 class="text-xl font-bold">{{ $employee->name }}</h2>
            <p class="text-sm text-slate-500">{{ $employee->employee_code }}</p>
            @if($employee->position)
                <span class="bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full text-xs font-medium mt-1 inline-block">
                    {{ $employee->position }}
                </span>
            @endif
        </div>
        <div class="ml-auto">
            <a href="{{ route('admin.employees.edit', $employee) }}" 
               class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-1">
                <span class="material-icons text-sm">edit</span> Edit
            </a>
        </div>
    </div>

    {{-- Detail Informasi --}}
    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
        <div>
            <label class="text-slate-500 text-xs uppercase tracking-wide">Email</label>
            <p class="font-medium">{{ $employee->email }}</p>
        </div>
        <div>
            <label class="text-slate-500 text-xs uppercase tracking-wide">Telepon</label>
            <p class="font-medium">{{ $employee->phone ?? '-' }}</p>
        </div>
        <div class="sm:col-span-2">
            <label class="text-slate-500 text-xs uppercase tracking-wide">Alamat</label>
            <p class="font-medium">{{ $employee->address ?? '-' }}</p>
        </div>
        <div>
            <label class="text-slate-500 text-xs uppercase tracking-wide">Tanggal Lahir</label>
            <p class="font-medium">{{ $employee->birth_date ? \Carbon\Carbon::parse($employee->birth_date)->format('d M Y') : '-' }}</p>
        </div>
        <div>
            <label class="text-slate-500 text-xs uppercase tracking-wide">Jenis Kelamin</label>
            <p class="font-medium">{{ $employee->gender == 'L' ? 'Laki-laki' : ($employee->gender == 'P' ? 'Perempuan' : '-') }}</p>
        </div>
        <div>
            <label class="text-slate-500 text-xs uppercase tracking-wide">Status Kepegawaian</label>
            <p>
                @php
                    $statusColors = [
                        'Tetap' => 'green',
                        'Kontrak' => 'blue',
                        'Magang' => 'yellow',
                        'Resign' => 'red',
                    ];
                    $color = $statusColors[$employee->employment_status] ?? 'slate';
                @endphp
                <span class="bg-{{ $color }}-100 text-{{ $color }}-700 px-2 py-0.5 rounded-full text-xs font-medium">
                    {{ $employee->employment_status ?? '-' }}
                </span>
            </p>
        </div>
        <div>
            <label class="text-slate-500 text-xs uppercase tracking-wide">Tanggal Bergabung</label>
            <p class="font-medium">{{ $employee->join_date ? \Carbon\Carbon::parse($employee->join_date)->format('d M Y') : '-' }}</p>
        </div>
        <div>
            <label class="text-slate-500 text-xs uppercase tracking-wide">Hari Libur Mingguan</label>
            <p class="font-medium">
                @if(isset($employee->weekly_off_day))
                    {{ ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'][$employee->weekly_off_day] }}
                @else
                    -
                @endif
            </p>
        </div>
        <div>
            <label class="text-slate-500 text-xs uppercase tracking-wide">Manajer</label>
            <p class="font-medium">{{ $employee->manager?->name ?? '-' }}</p>
        </div>
    </div>

    {{-- Info Gaji --}}
    <div class="p-6 border-t bg-slate-50">
        <h3 class="font-semibold mb-3 text-sm text-slate-600 uppercase tracking-wider">Informasi Gaji</h3>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <label class="text-slate-500 text-xs uppercase tracking-wide">Gaji Bulanan</label>
                <p class="font-semibold text-lg">
                    {{ $employee->monthly_salary ? 'Rp '.number_format($employee->monthly_salary, 0, ',', '.') : '-' }}
                </p>
            </div>
            <div>
                <label class="text-slate-500 text-xs uppercase tracking-wide">Tarif Per Jam</label>
                <p class="font-semibold text-lg">
                    Rp {{ number_format($employee->latestHourlyRate?->hourly_rate ?? 0, 0, ',', '.') }}
                </p>
            </div>
        </div>
    </div>

    {{-- Tombol kembali --}}
    <div class="p-4 border-t">
        <a href="{{ route('admin.employees.index') }}" class="text-blue-600 hover:underline text-sm">
            ← Kembali ke daftar karyawan
        </a>
    </div>
</div>
@endsection