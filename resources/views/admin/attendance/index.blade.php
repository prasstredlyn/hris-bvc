@extends('layouts.app')
@section('title', 'Absensi | HRIS App')
@section('header_title', 'Dashboard Absensi')

@section('content')
<div class="space-y-6">
    {{-- Tombol untuk menampilkan/menyembunyikan ringkasan & peringkat --}}
    <div class="flex flex-wrap gap-2">
        <button onclick="toggleSection('ringkasan')" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-1">
            <span class="material-icons text-sm">visibility</span> Ringkasan Hari Ini
        </button>
        <button onclick="toggleSection('peringkat')" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-1">
            <span class="material-icons text-sm">leaderboard</span> Peringkat
        </button>
        <a href="{{ route('admin.attendance.export-pdf', request()->query()) }}" 
           class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-1">
            <span class="material-icons text-sm">picture_as_pdf</span> Export PDF
        </a>
        <a href="{{ route('admin.attendance.export-excel', request()->query()) }}" 
   class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-1">
    <span class="material-icons text-sm">table_chart</span> Export Excel
</a>
    </div>

    {{-- Ringkasan Hari Ini --}}
    <div id="ringkasan" class="hidden space-y-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            <div class="bg-white rounded-2xl shadow p-4 text-center">
                <p class="text-slate-500 text-xs">Seharusnya Masuk</p>
                <p class="text-2xl font-bold text-slate-800">{{ $scheduledToday->count() }}</p>
            </div>
            <div class="bg-white rounded-2xl shadow p-4 text-center">
                <p class="text-slate-500 text-xs">Sudah Clock In</p>
                <p class="text-2xl font-bold text-green-600">{{ $attendancesToday->whereNotNull('clock_in')->count() }}</p>
            </div>
            <div class="bg-white rounded-2xl shadow p-4 text-center">
                <p class="text-slate-500 text-xs">Sudah Clock Out</p>
                <p class="text-2xl font-bold text-blue-600">{{ $attendancesToday->whereNotNull('clock_out')->count() }}</p>
            </div>
            <div class="bg-white rounded-2xl shadow p-4 text-center">
                <p class="text-slate-500 text-xs">Libur Hari Ini</p>
                <p class="text-2xl font-bold text-purple-600">{{ $dayOffToday->count() }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-white rounded-2xl shadow p-4">
                <h3 class="font-semibold text-slate-800 mb-2 flex items-center gap-2 text-sm">
                    <span class="material-icons text-red-500">person_off</span> Belum Clock In ({{ $notClockedIn->count() }})
                </h3>
                @forelse($notClockedIn as $s)
                    <div class="flex justify-between items-center py-1 border-b text-xs">
                        <span>{{ $s->user->name }}</span>
                        <span class="text-slate-400">{{ $s->shift->name }} ({{ $s->shift->start_time }})</span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">Semua sudah clock in.</p>
                @endforelse
            </div>
            <div class="bg-white rounded-2xl shadow p-4">
                <h3 class="font-semibold text-slate-800 mb-2 flex items-center gap-2 text-sm">
                    <span class="material-icons text-amber-500">logout</span> Belum Clock Out ({{ $notClockedOut->count() }})
                </h3>
                @forelse($notClockedOut as $s)
                    <div class="flex justify-between items-center py-1 border-b text-xs">
                        <span>{{ $s->user->name }}</span>
                        <span class="text-slate-400">{{ $s->shift->name }} ({{ $s->shift->end_time }})</span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">Semua sudah clock out.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Peringkat --}}
    <div id="peringkat" class="hidden space-y-4">
        {{-- Filter Periode Peringkat --}}
        <div class="bg-white rounded-2xl shadow p-4">
            <form method="GET" class="flex flex-wrap gap-3 items-end">
                <input type="hidden" name="date_from" value="{{ request('date_from') }}">
                <input type="hidden" name="date_to" value="{{ request('date_to') }}">
                <input type="hidden" name="user_id" value="{{ request('user_id') }}">
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Periode Peringkat</label>
                    <select name="rank_period" class="border border-slate-200 rounded-lg px-3 py-2 text-sm" onchange="this.form.submit()">
                        <option value="7" {{ $rankPeriod == 7 ? 'selected' : '' }}>7 Hari Terakhir</option>
                        <option value="14" {{ $rankPeriod == 14 ? 'selected' : '' }}>14 Hari Terakhir</option>
                        <option value="30" {{ $rankPeriod == 30 ? 'selected' : '' }}>30 Hari Terakhir</option>
                        <option value="60" {{ $rankPeriod == 60 ? 'selected' : '' }}>60 Hari Terakhir</option>
                        <option value="90" {{ $rankPeriod == 90 ? 'selected' : '' }}>90 Hari Terakhir</option>
                    </select>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-white rounded-2xl shadow p-4">
                <h3 class="font-semibold text-slate-800 mb-2 flex items-center gap-2 text-sm">
                    <span class="material-icons text-red-500">alarm_on</span> Paling Sering Terlambat
                </h3>
                @forelse($lateRanking as $rank)
                    <div class="flex justify-between items-center py-1 border-b text-xs">
                        <span>{{ $rank->user->name }}</span>
                        <span class="font-medium text-red-600">{{ $rank->total_late }} menit</span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">Belum ada data.</p>
                @endforelse
            </div>
            <div class="bg-white rounded-2xl shadow p-4">
                <h3 class="font-semibold text-slate-800 mb-2 flex items-center gap-2 text-sm">
                    <span class="material-icons text-green-500">star</span> Paling Rajin
                </h3>
                @forelse($earlyRanking as $rank)
                    <div class="flex justify-between items-center py-1 border-b text-xs">
                        <span>{{ $rank->user->name }}</span>
                        <span class="font-medium text-green-600">{{ $rank->on_time_count }}x tepat waktu</span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">Belum ada data.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Tabel Rekap Absensi --}}
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="p-4 border-b">
            <form method="GET" class="flex flex-wrap gap-3 items-end">
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Dari Tanggal</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="border border-slate-200 rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Sampai Tanggal</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="border border-slate-200 rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Karyawan</label>
                    <select name="user_id" class="border border-slate-200 rounded-lg px-3 py-2 text-sm">
                        <option value="">Semua</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-1">
                    <span class="material-icons text-sm">filter_list</span> Filter
                </button>
                <a href="{{ route('admin.attendance.index') }}" class="text-slate-500 hover:text-slate-700 text-sm py-2">Reset</a>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                    <tr>
                        <th class="text-left px-4 py-3">Karyawan</th>
                        <th class="text-left px-4 py-3">Tanggal</th>
                        <th class="text-left px-4 py-3">Shift</th>
                        <th class="text-center px-4 py-3">Masuk</th>
                        <th class="text-center px-4 py-3">Pulang</th>
                        <th class="text-center px-4 py-3">Telat</th>
                        <th class="text-center px-4 py-3">Status</th>
                        <th class="text-center px-2 py-3">Darurat</th>
                        <th class="text-center px-4 py-3">Selfie In</th>
                        <th class="text-center px-4 py-3">Selfie Out</th>
                        <th class="text-center px-4 py-3">Lokasi Masuk</th>
                        <th class="text-center px-4 py-3">Lokasi Pulang</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($attendances as $att)
                    <tr class="border-t hover:bg-slate-50 transition">
                        <td class="px-4 py-3 font-medium">{{ $att->user->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $att->schedule->date->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">{{ $att->schedule->shift->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-center">{{ $att->clock_in?->format('H:i') ?? '-' }}</td>
                        <td class="px-4 py-3 text-center">
                            @if($att->clock_out)
                                {{ $att->clock_out->format('H:i') }}
                                @if($att->clock_out->toDateString() !== $att->schedule->date->toDateString())
                                    <br><span class="text-xs text-slate-400">({{ $att->clock_out->format('d/m') }})</span>
                                @endif
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center {{ $att->late_minutes > 0 ? 'text-red-600 font-semibold' : 'text-green-600' }}">
                            {{ $att->late_minutes }} m
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if ($att->clock_in)
                                @if($att->late_minutes > 0)
                                    <span class="bg-red-100 text-red-700 px-2 py-0.5 rounded-full text-xs font-semibold">Terlambat</span>
                                @else
                                    <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded-full text-xs font-semibold">Tepat</span>
                                @endif
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-2 py-2 text-center">
                            @if($att->is_emergency)
                                <span class="bg-red-100 text-red-700 px-2 py-0.5 rounded-full text-xs font-semibold" 
                                      title="Alasan: {{ $att->emergency_reason }} | Oleh: {{ $att->emergencyBy?->name ?? '-' }}">
                                    Darurat
                                </span>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        {{-- Selfie In --}}
                        <td class="px-4 py-3 text-center">
                            @if($att->selfie_in)
                                <a href="javascript:void(0)" 
                                   onclick="openPopup('image', '{{ url('/show-image.php?file=' . $att->selfie_in) }}')" 
                                   class="text-blue-600 hover:text-blue-800 text-xs bg-blue-50 px-2 py-1 rounded-full flex items-center gap-1">
                                    <span class="material-icons text-sm">photo</span> Lihat
                                </a>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        {{-- Selfie Out --}}
                        <td class="px-4 py-3 text-center">
                            @if($att->selfie_out)
                                <a href="javascript:void(0)" 
                                   onclick="openPopup('image', '{{ url('/show-image.php?file=' . $att->selfie_out) }}')" 
                                   class="text-blue-600 hover:text-blue-800 text-xs bg-blue-50 px-2 py-1 rounded-full flex items-center gap-1">
                                    <span class="material-icons text-sm">photo</span> Lihat
                                </a>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        {{-- Lokasi Masuk --}}
                        <td class="px-4 py-3 text-center text-xs">
                            @if($att->lat_in && $att->lon_in)
                                <a href="javascript:void(0)" 
                                   onclick="openPopup('map', 'https://maps.google.com/maps?q={{ $att->lat_in }},{{ $att->lon_in }}&z=16&output=embed')" 
                                   class="text-blue-600 hover:underline flex items-center gap-1">
                                    <span class="material-icons text-sm">location_on</span> Lihat
                                </a>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        {{-- Lokasi Pulang --}}
                        <td class="px-4 py-3 text-center text-xs">
                            @if($att->lat_out && $att->lon_out)
                                <a href="javascript:void(0)" 
                                   onclick="openPopup('map', 'https://maps.google.com/maps?q={{ $att->lat_out }},{{ $att->lon_out }}&z=16&output=embed')" 
                                   class="text-blue-600 hover:underline flex items-center gap-1">
                                    <span class="material-icons text-sm">location_on</span> Lihat
                                </a>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="12" class="text-center py-8 text-slate-400">
                            <span class="material-icons text-3xl mb-2 block">inbox</span>
                            Belum ada data absensi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t">
            {{ $attendances->links() }}
        </div>
    </div>
</div>

{{-- Modal Popup untuk selfie dan peta --}}
<div id="popupModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 hidden" onclick="if(event.target === this) closePopup()">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl mx-4 overflow-hidden">
        <div class="flex justify-between items-center p-4 border-b">
            <h3 class="font-semibold text-slate-800">Detail</h3>
            <button onclick="closePopup()" class="text-slate-500 hover:text-slate-700 text-xl leading-none">&times;</button>
        </div>
        <div id="popupContent" class="p-4" style="max-height: 70vh; overflow: auto;">
            {{-- konten diisi oleh JavaScript --}}
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleSection(id) {
        const el = document.getElementById(id);
        el.classList.toggle('hidden');
    }

    function openPopup(type, url) {
        const content = document.getElementById('popupContent');
        if (type === 'image') {
            content.innerHTML = `<img src="${url}" class="max-w-full h-auto rounded mx-auto" alt="Selfie">`;
        } else if (type === 'map') {
            content.innerHTML = `<iframe src="${url}" width="100%" height="400" style="border:0;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>`;
        }
        document.getElementById('popupModal').classList.remove('hidden');
    }

    function closePopup() {
        document.getElementById('popupModal').classList.add('hidden');
        document.getElementById('popupContent').innerHTML = '';
    }
</script>
@endpush
@endsection