@extends('layouts.app')
@section('title', 'Slip Gaji ' . $employee->name . ' | HRIS App')
@section('header_title', 'Slip Gaji ' . $employee->name)

@section('content')
<div class="mb-3 flex justify-between items-center flex-wrap gap-2">
    <x-back-button :route="route('admin.payroll.show', $period)" />
    <div class="flex gap-2 flex-wrap">
        @if($period->status === 'draft' && auth()->user()->hasRole('super-admin'))
            <form method="POST" action="{{ route('admin.payroll.generate-single', ['period' => $period->id, 'employee' => $employee->id]) }}"
                  onsubmit="return confirm('Generate ulang slip ini? Data sebelumnya akan dihapus.')">
                @csrf
                <button class="bg-blue-500 text-white px-3 py-1.5 rounded-lg text-sm flex items-center gap-1">
                    <span class="material-icons text-sm">refresh</span> Generate Ulang
                </button>
            </form>
        @endif

        @if($detail->status === 'draft' && auth()->user()->hasRole('super-admin'))
            <form method="POST" action="{{ route('admin.payroll.approve-detail', ['period' => $period->id, 'detail' => $detail->id]) }}">
                @csrf
                <button class="bg-green-500 text-white px-3 py-1.5 rounded-lg text-sm flex items-center gap-1">
                    <span class="material-icons text-sm">check_circle</span> Setujui Slip
                </button>
            </form>
        @endif

        <a href="{{ route('admin.payroll.export-pdf', ['period' => $period->id, 'employee' => $employee->id]) }}" 
           class="bg-red-500 text-white px-3 py-1.5 rounded-lg text-sm flex items-center gap-1">
            <span class="material-icons text-sm">picture_as_pdf</span> PDF
        </a>
        <a href="{{ route('admin.payroll.export-excel', ['period' => $period->id, 'employee' => $employee->id]) }}" 
           class="bg-green-600 text-white px-3 py-1.5 rounded-lg text-sm flex items-center gap-1">
            <span class="material-icons text-sm">table_chart</span> Excel
        </a>
    </div>
</div>

<div class="mb-4">
    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $detail->status === 'final' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
        Status Slip: {{ ucfirst($detail->status) }}
    </span>
    @if($detail->status === 'final')
        <span class="text-xs text-slate-400 ml-2">(tidak dapat diubah)</span>
    @endif
</div>

<div class="bg-white rounded-2xl shadow p-6 max-w-3xl mx-auto">
    <div class="border-b pb-4 mb-4 text-center">
        <h2 class="text-xl font-bold text-slate-800">SLIP GAJI KARYAWAN</h2>
        <p class="text-slate-500 text-sm mt-1">Periode: {{ $period->start_date->format('d M Y') }} - {{ $period->end_date->format('d M Y') }}</p>
    </div>

    <div class="grid grid-cols-2 gap-4 mb-6">
        <div>
            <p class="text-xs text-slate-500">Nama</p>
            <p class="font-semibold">{{ $employee->name }}</p>
        </div>
        <div>
            <p class="text-xs text-slate-500">Kode</p>
            <p class="font-semibold">{{ $employee->employee_code }}</p>
        </div>
        <div>
            <p class="text-xs text-slate-500">Tarif / Jam</p>
            <p class="font-semibold">Rp{{ number_format($detail->hourly_rate, 0, ',', '.') }}</p>
        </div>
        <div>
            <p class="text-xs text-slate-500">Total Jam Kerja</p>
            <p class="font-semibold">{{ floor($detail->total_worked_minutes/60) }} jam {{ $detail->total_worked_minutes%60 }} menit</p>
        </div>
    </div>

    <div class="bg-slate-50 rounded-xl p-4 mb-6">
        <table class="w-full text-sm">
            <tr>
                <td class="py-1 text-slate-600">Gaji Kotor</td>
                <td class="py-1 text-right font-mono">Rp{{ number_format($detail->gross_amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="py-1 text-slate-600">
                    Potongan Keterlambatan<br>
                    <span class="text-xs text-red-500">Total {{ $detail->total_late_minutes }} menit</span>
                </td>
                <td class="py-1 text-right font-mono text-red-500">-Rp{{ number_format($detail->deduction_amount, 0, ',', '.') }}</td>
            </tr>
            {{-- Lembur --}}
            <tr>
                <td class="py-1 text-slate-600">Lembur</td>
                <td class="py-1 text-right font-mono text-blue-600">+Rp{{ number_format($detail->overtime_amount ?? 0, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="py-1 text-slate-600">Bonus</td>
                <td class="py-1 text-right font-mono text-green-600">+Rp{{ number_format($detail->bonus_amount, 0, ',', '.') }}</td>
            </tr>
            <tr class="border-t font-bold text-lg">
                <td class="py-2">Gaji Bersih</td>
                <td class="py-2 text-right">Rp{{ number_format($detail->net_amount, 0, ',', '.') }}</td>
            </tr>
        </table>
        <p class="text-xs text-slate-400 mt-2">* Potongan dihitung dari total menit keterlambatan × (tarif per jam / 60). Lihat detail di bawah.</p>
    </div>

    {{-- Daftar Bonus --}}
    <h4 class="font-semibold text-slate-800 mb-2">Daftar Bonus</h4>
    <div class="overflow-x-auto mb-4">
        <table class="min-w-full text-xs border">
            <thead class="bg-slate-100">
                <tr>
                    <th class="px-2 py-1">Alasan / Keterangan</th>
                    <th class="px-2 py-1 text-right">Jumlah</th>
                    <th class="px-2 py-1 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($detail->bonuses as $bonus)
                <tr class="border-t">
                    <td class="px-2 py-1">{{ $bonus->note }}</td>
                    <td class="px-2 py-1 text-right">Rp{{ number_format($bonus->amount, 0, ',', '.') }}</td>
                    <td class="px-2 py-1 text-center">
                        @if($detail->status === 'draft' && auth()->user()->hasRole('super-admin'))
                            <form method="POST" action="{{ route('admin.payroll.delete-bonus', ['period' => $period->id, 'employee' => $employee->id, 'bonus' => $bonus->id]) }}" 
                                  onsubmit="return confirm('Hapus bonus ini?')" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 text-xs">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="3" class="text-center py-2 text-slate-400">Belum ada bonus.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($detail->status === 'draft' && auth()->user()->hasRole('super-admin'))
    <div class="bg-white rounded-xl shadow p-4 mb-4">
        <form method="POST" action="{{ route('admin.payroll.add-bonus', ['period' => $period->id, 'employee' => $employee->id]) }}">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 items-end">
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Alasan / Keterangan</label>
                    <input type="text" name="note" required placeholder="Bonus Kinerja Kasir" class="w-full border rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Jumlah (Rp)</label>
                    <input type="number" name="amount" required min="1" class="w-full border rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <button type="submit" class="w-full bg-amber-500 text-white px-4 py-2 rounded text-sm">Tambah Bonus</button>
                </div>
            </div>
        </form>
    </div>
    @endif

    <h4 class="font-semibold text-slate-800 mb-2">Detail Keterlambatan per Hari</h4>
    <div class="overflow-x-auto mb-6">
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
                @php $totalTerlambat = 0; @endphp
                @foreach($attendances as $att)
                    @php $totalTerlambat += $att->late_minutes; @endphp
                    <tr class="border-t">
                        <td class="px-2 py-1">{{ $att->schedule->date->format('d/m') }}</td>
                        <td class="px-2 py-1">{{ $att->schedule->shift->name ?? '-' }}</td>
                        <td class="px-2 py-1">{{ $att->clock_in?->format('H:i') ?? '-' }}</td>
                        <td class="px-2 py-1">{{ $att->clock_out?->format('H:i') ?? '-' }}</td>
                        <td class="px-2 py-1 text-center {{ $att->late_minutes > 0 ? 'text-red-500 font-medium' : 'text-green-500' }}">{{ $att->late_minutes }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="border-t font-semibold bg-slate-50">
                    <td colspan="4" class="px-2 py-1 text-right">Total Keterlambatan:</td>
                    <td class="px-2 py-1 text-center text-red-600">{{ $totalTerlambat }} menit</td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="border-t pt-6 text-center text-sm text-slate-500 mb-4">
        <p class="mt-2">Terima kasih atas kerja keras Anda.</p>
        <p>Semoga sukses selalu.</p>
    </div>
    <div class="flex justify-between mt-8">
        <div class="text-center">
            <p class="text-xs text-slate-400 mb-1">Diterima oleh,</p>
            <p class="font-semibold">{{ $employee->name }}</p>
            <p class="text-xs text-slate-400 mt-6">(Tanda tangan & tanggal)</p>
        </div>
        <div class="text-center">
            <p class="text-xs text-slate-400 mb-1">Disetujui oleh,</p>
            <p class="font-semibold">HRD / Manajer</p>
            <p class="text-xs text-slate-400 mt-6">(Tanda tangan & tanggal)</p>
        </div>
    </div>
</div>
@endsection