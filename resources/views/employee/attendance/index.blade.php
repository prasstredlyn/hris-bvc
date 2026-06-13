@extends('layouts.app')
@section('title', 'Absen Mandiri | HRIS App')
@section('header_title', 'Absen Mandiri – ' . now()->translatedFormat('l, d F Y'))

@section('content')
<div class="max-w-xl mx-auto px-2 sm:px-0">
    {{-- Jam Real-time & Status --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6 mb-6">
        {{-- Jam Digital --}}
        <div class="text-center mb-6">
            <p class="text-slate-500 text-sm">Waktu Saat Ini</p>
            <p id="realtime-clock" class="text-3xl sm:text-4xl font-bold text-slate-800 tracking-wider">
                {{ now()->format('H:i:s') }}
            </p>
            <p class="text-slate-400 text-xs mt-1">{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>

        @if ($schedule && $schedule->shift)
            {{-- Info Shift --}}
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-5 bg-slate-50 rounded-xl p-3 gap-2">
                <div class="flex items-center gap-2">
                    <span class="material-icons text-indigo-500">schedule</span>
                    <div>
                        <p class="text-xs text-slate-500">Shift Anda</p>
                        <p class="font-semibold text-slate-800 text-sm sm:text-base">
                            {{ $schedule->shift->name }} ({{ $schedule->shift->start_time }} – {{ $schedule->shift->end_time }})
                        </p>
                    </div>
                </div>
                <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-xs font-semibold self-start sm:self-auto">
                    {{ $schedule->shift->start_time }}–{{ $schedule->shift->end_time }}
                </span>
            </div>

            {{-- Status Absensi --}}
            @php
                $shiftStart = \Carbon\Carbon::parse($schedule->shift->start_time);
                $shiftEnd   = \Carbon\Carbon::parse($schedule->shift->end_time);
                $now        = now();
                $isLate     = $attendance && $attendance->clock_in && $attendance->clock_in->gt($shiftStart);
            @endphp

            @if (!$attendance || !$attendance->clock_in)
                <div class="border-t pt-5">
                    <div class="flex items-start gap-3 mb-4">
                        <span class="material-icons text-amber-500 mt-0.5">info</span>
                        <p class="text-slate-500 text-sm">
                            Anda belum melakukan clock in. Silakan clock in sesuai shift Anda.
                        </p>
                    </div>
                    @if($now->gt($shiftStart))
                        <p class="text-red-500 text-xs flex items-center gap-1 mb-3">
                            <span class="material-icons text-sm">warning</span>
                            Anda sudah melewati jam masuk!
                        </p>
                    @endif
                    <button id="clock-in-btn"
                        class="w-full bg-gradient-to-r from-emerald-500 to-green-600 text-white font-bold py-3.5 rounded-xl hover:shadow-lg hover:shadow-green-200 transition flex items-center justify-center gap-2">
                        <span class="material-icons">login</span> Clock In (Masuk)
                    </button>
                </div>
            @elseif ($attendance->clock_in && !$attendance->clock_out)
                <div class="border-t pt-5 space-y-3">
                    <div class="bg-green-50 border border-green-200 rounded-xl p-4 flex items-start gap-3">
                        <span class="material-icons text-green-600 mt-0.5">check_circle</span>
                        <div>
                            <p class="text-green-800 font-medium">Anda sudah clock in</p>
                            <p class="text-green-700 text-sm">
                                Pukul <strong>{{ $attendance->clock_in->format('H:i') }}</strong>
                            </p>
                            @if($attendance->late_minutes > 0)
                                <p class="text-red-600 text-sm mt-1 flex items-center gap-1">
                                    <span class="material-icons text-sm">warning</span>
                                    Terlambat: {{ $attendance->late_minutes }} menit
                                </p>
                            @else
                                <p class="text-green-600 text-sm mt-1">Tepat waktu!</p>
                            @endif
                        </div>
                    </div>
                    <button id="clock-out-btn"
                        class="w-full bg-gradient-to-r from-amber-400 to-orange-500 text-white font-bold py-3.5 rounded-xl hover:shadow-lg hover:shadow-orange-200 transition flex items-center justify-center gap-2">
                        <span class="material-icons">logout</span> Clock Out (Pulang)
                    </button>
                </div>
            @elseif ($attendance->clock_out)
                <div class="border-t pt-5">
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 flex items-start gap-3">
                        <span class="material-icons text-blue-600 mt-0.5">verified</span>
                        <div>
                            <p class="text-blue-800 font-medium">Absensi selesai</p>
                            <p class="text-blue-700 text-sm">
                                Pulang pukul <strong>{{ $attendance->clock_out->format('H:i') }}</strong>
                            </p>
                            @if($attendance->late_minutes > 0)
                                <p class="text-red-500 text-sm mt-1">
                                    Keterlambatan: {{ $attendance->late_minutes }} menit
                                </p>
                            @endif
                        </div>
                    </div>

                    {{-- Tombol Mulai Lembur --}}
                    @if(!$activeOvertime)
                        <button id="overtime-btn"
                            class="mt-4 w-full bg-purple-500 text-white font-bold py-3.5 rounded-xl hover:shadow-lg hover:shadow-purple-200 transition flex items-center justify-center gap-2">
                            <span class="material-icons">work</span> Mulai Lembur
                        </button>
                    @endif

                    {{-- Lembur Aktif --}}
                    @if($activeOvertime)
                        <div class="mt-4 p-4 bg-purple-50 border border-purple-200 rounded-xl">
                            <div class="flex items-start gap-3">
                                <span class="material-icons text-purple-600 mt-0.5">work</span>
                                <div>
                                    <p class="text-purple-800 font-medium">Anda sedang lembur</p>
                                    <p class="text-purple-700 text-sm">Mulai: {{ $activeOvertime->start_time->format('H:i') }}</p>
                                    <form method="POST" action="{{ route('employee.overtime.end', $activeOvertime) }}" class="mt-2">
                                        @csrf
                                        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm">
                                            Clock Out Lembur
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        @else
            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5 text-center">
                <span class="material-icons text-5xl text-yellow-500 mb-2">event_busy</span>
                <p class="text-yellow-800 font-semibold">Tidak ada jadwal hari ini</p>
                <p class="text-yellow-600 text-sm mt-1">Mungkin Anda libur atau belum dijadwalkan.</p>
            </div>
        @endif
    </div>

    {{-- Footer Info --}}
    <div class="text-center text-xs text-slate-400 mb-4">
        Lokasi & foto selfie direkam otomatis saat clock in/out.
    </div>
</div>

{{-- Modal Kamera --}}
<div id="camera-modal" class="fixed inset-0 bg-black/70 flex items-center justify-center z-50 hidden backdrop-blur-sm p-4">
    <div class="bg-white p-4 sm:p-6 rounded-3xl w-[90vw] max-w-sm shadow-2xl">
        <h4 class="font-bold text-lg mb-3 flex items-center gap-2">
            <span class="material-icons text-amber-500">photo_camera</span> Ambil Selfie
        </h4>
        <video id="video" width="100%" height="240" autoplay playsinline class="rounded-xl border-2 border-slate-200 bg-black"></video>
        <canvas id="canvas" class="hidden"></canvas>
        <div class="flex justify-between mt-4 gap-2">
            <button id="capture-btn" class="flex-1 bg-emerald-500 text-white px-4 py-2.5 rounded-xl flex items-center justify-center gap-1 text-sm">
                <span class="material-icons text-sm">camera</span> Ambil
            </button>
            <button onclick="closeCamera()" class="flex-1 bg-slate-200 px-4 py-2.5 rounded-xl flex items-center justify-center gap-1 text-sm">
                <span class="material-icons text-sm">close</span> Batal
            </button>
        </div>
        <p id="location-status" class="text-sm mt-3 text-slate-500 flex items-center gap-1">
            <span class="material-icons text-sm">location_on</span> Mendapatkan lokasi...
        </p>
        <form id="attendance-form" method="POST" class="hidden mt-3">
            @csrf
            <input type="hidden" name="selfie" id="selfie-data">
            <input type="hidden" name="lat" id="lat-data">
            <input type="hidden" name="lon" id="lon-data">
            <button type="submit" class="w-full bg-blue-600 text-white py-2.5 rounded-xl font-semibold flex items-center justify-center gap-1">
                <span class="material-icons">check_circle</span> Konfirmasi
            </button>
        </form>
    </div>
</div>

{{-- Modal Konfirmasi Lembur --}}
<div id="overtime-confirm-modal" class="fixed inset-0 bg-black/70 flex items-center justify-center z-50 hidden backdrop-blur-sm p-4">
    <div class="bg-white p-4 sm:p-6 rounded-3xl w-[90vw] max-w-sm shadow-2xl">
        <h4 class="font-bold text-lg mb-3">Konfirmasi Lembur</h4>
        <p class="text-slate-500 text-sm mb-4">Anda yakin akan memulai lembur sekarang?</p>
        <div class="flex gap-2">
            <button onclick="showOvertimeForm()" class="flex-1 bg-purple-500 text-white px-4 py-2.5 rounded-xl font-semibold text-sm">Ya, Saya Yakin</button>
            <button onclick="closeOvertimeConfirm()" class="flex-1 bg-slate-200 px-4 py-2.5 rounded-xl text-sm">Batal</button>
        </div>
    </div>
</div>

{{-- Modal Form Lembur (dengan selfie) --}}
<div id="overtime-form-modal" class="fixed inset-0 bg-black/70 flex items-center justify-center z-50 hidden backdrop-blur-sm p-4">
    <div class="bg-white p-4 sm:p-6 rounded-3xl w-[90vw] max-w-sm shadow-2xl">
        <h4 class="font-bold text-lg mb-3">Form Lembur</h4>
        <form id="overtime-form" method="POST" action="{{ route('employee.overtime.start') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="attendance_id" value="{{ $attendance->id ?? '' }}">
            <input type="hidden" name="lat" id="ot-lat-data">
            <input type="hidden" name="lon" id="ot-lon-data">
            <input type="hidden" name="selfie" id="ot-selfie-data">
            <div class="mb-3">
                <label class="block text-xs text-slate-500 mb-1">Alasan Lembur *</label>
                <textarea name="reason" rows="2" required class="w-full border rounded px-3 py-2 text-sm"></textarea>
            </div>
            <div class="mb-3">
                <label class="block text-xs text-slate-500 mb-1">Penanggung Jawab *</label>
                <input type="text" name="pic" required placeholder="Nama atasan" class="w-full border rounded px-3 py-2 text-sm">
            </div>
            <div class="mb-3">
                <label class="block text-xs text-slate-500 mb-1">Dokumentasi (opsional)</label>
                <input type="file" name="documentation" accept="image/*" class="w-full border rounded px-3 py-2 text-sm">
            </div>
            <div class="mb-3">
                <label class="block text-xs text-slate-500 mb-1">Selfie Saat Mulai Lembur *</label>
                <button type="button" onclick="openOvertimeCamera()" class="w-full bg-slate-800 text-white px-4 py-2.5 rounded-xl flex items-center justify-center gap-1 text-sm">
                    <span class="material-icons text-sm">photo_camera</span> Ambil Selfie
                </button>
                <img id="ot-selfie-preview" src="" class="mt-2 rounded-lg hidden max-h-32">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-purple-500 text-white px-4 py-2.5 rounded-xl font-semibold text-sm">Mulai Lembur</button>
                <button type="button" onclick="closeOvertimeForm()" class="flex-1 bg-slate-200 px-4 py-2.5 rounded-xl text-sm">Batal</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Kamera untuk Lembur --}}
<div id="overtime-camera-modal" class="fixed inset-0 bg-black/70 flex items-center justify-center z-50 hidden backdrop-blur-sm p-4">
    <div class="bg-white p-4 sm:p-6 rounded-3xl w-[90vw] max-w-sm shadow-2xl">
        <h4 class="font-bold text-lg mb-3 flex items-center gap-2">
            <span class="material-icons text-amber-500">photo_camera</span> Selfie Lembur
        </h4>
        <video id="ot-video" width="100%" height="240" autoplay playsinline class="rounded-xl border-2 border-slate-200 bg-black"></video>
        <canvas id="ot-canvas" class="hidden"></canvas>
        <div class="flex justify-between mt-4 gap-2">
            <button id="ot-capture-btn" class="flex-1 bg-emerald-500 text-white px-4 py-2.5 rounded-xl flex items-center justify-center gap-1 text-sm">
                <span class="material-icons text-sm">camera</span> Ambil
            </button>
            <button onclick="closeOvertimeCamera()" class="flex-1 bg-slate-200 px-4 py-2.5 rounded-xl flex items-center justify-center gap-1 text-sm">
                <span class="material-icons text-sm">close</span> Batal
            </button>
        </div>
        <p id="ot-location-status" class="text-sm mt-3 text-slate-500 flex items-center gap-1">
            <span class="material-icons text-sm">location_on</span> Mendapatkan lokasi...
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Jam real-time
    function updateClock() {
        const now = new Date();
        const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        document.getElementById('realtime-clock').textContent = timeStr;
    }
    updateClock();
    setInterval(updateClock, 1000);

    // Kamera
    let stream = null;
    const clockInBtn = document.getElementById('clock-in-btn');
    const clockOutBtn = document.getElementById('clock-out-btn');

    if (clockInBtn) clockInBtn.addEventListener('click', () => openCamera('{{ route("employee.attendance.clock-in") }}'));
    if (clockOutBtn) clockOutBtn.addEventListener('click', () => openCamera('{{ route("employee.attendance.clock-out") }}'));

    function openCamera(url) {
        document.getElementById('attendance-form').action = url;
        document.getElementById('camera-modal').classList.remove('hidden');
        document.getElementById('attendance-form').classList.add('hidden');
        document.getElementById('location-status').innerHTML = '<span class="material-icons text-sm">location_on</span> Mendapatkan lokasi...';
        startCamera();
    }

    async function startCamera() {
        try {
            stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
            document.getElementById('video').srcObject = stream;
        } catch (err) {
            alert('Gagal mengakses kamera: ' + err.message);
            closeCamera();
        }
    }

    function closeCamera() {
        if (stream) {
            stream.getTracks().forEach(track => track.stop());
            stream = null;
        }
        document.getElementById('camera-modal').classList.add('hidden');
        document.getElementById('attendance-form').classList.add('hidden');
    }

    document.getElementById('capture-btn').addEventListener('click', () => {
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        canvas.width = video.videoWidth || 320;
        canvas.height = video.videoHeight || 240;
        canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
        document.getElementById('selfie-data').value = canvas.toDataURL('image/jpeg');

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                pos => {
                    document.getElementById('lat-data').value = pos.coords.latitude;
                    document.getElementById('lon-data').value = pos.coords.longitude;
                    document.getElementById('location-status').innerHTML = '<span class="material-icons text-sm text-green-500">check_circle</span> Lokasi didapatkan ✓';
                    document.getElementById('attendance-form').classList.remove('hidden');
                },
                err => {
                    alert('Gagal mendapatkan lokasi: ' + err.message);
                    document.getElementById('attendance-form').classList.remove('hidden');
                }
            );
        } else {
            alert('Geolocation tidak didukung');
            document.getElementById('attendance-form').classList.remove('hidden');
        }
    });

    // Overtime
    const overtimeBtn = document.getElementById('overtime-btn');
    if (overtimeBtn) {
        overtimeBtn.addEventListener('click', () => {
            document.getElementById('overtime-confirm-modal').classList.remove('hidden');
        });
    }

    function showOvertimeForm() {
        document.getElementById('overtime-confirm-modal').classList.add('hidden');
        document.getElementById('overtime-form-modal').classList.remove('hidden');
    }

    function closeOvertimeConfirm() {
        document.getElementById('overtime-confirm-modal').classList.add('hidden');
    }

    function closeOvertimeForm() {
        document.getElementById('overtime-form-modal').classList.add('hidden');
    }

    // Kamera untuk lembur
    let otStream = null;
    function openOvertimeCamera() {
        document.getElementById('overtime-camera-modal').classList.remove('hidden');
        startOvertimeCamera();
    }

    async function startOvertimeCamera() {
        try {
            otStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
            document.getElementById('ot-video').srcObject = otStream;
        } catch (err) {
            alert('Gagal mengakses kamera: ' + err.message);
            closeOvertimeCamera();
        }
    }

    function closeOvertimeCamera() {
        if (otStream) {
            otStream.getTracks().forEach(track => track.stop());
            otStream = null;
        }
        document.getElementById('overtime-camera-modal').classList.add('hidden');
    }

    document.getElementById('ot-capture-btn').addEventListener('click', () => {
        const video = document.getElementById('ot-video');
        const canvas = document.getElementById('ot-canvas');
        canvas.width = video.videoWidth || 320;
        canvas.height = video.videoHeight || 240;
        canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
        document.getElementById('ot-selfie-data').value = canvas.toDataURL('image/jpeg');
        document.getElementById('ot-selfie-preview').src = canvas.toDataURL('image/jpeg');
        document.getElementById('ot-selfie-preview').classList.remove('hidden');

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                pos => {
                    document.getElementById('ot-lat-data').value = pos.coords.latitude;
                    document.getElementById('ot-lon-data').value = pos.coords.longitude;
                    document.getElementById('ot-location-status').innerHTML = '<span class="material-icons text-sm text-green-500">check_circle</span> Lokasi didapatkan ✓';
                },
                err => {
                    alert('Gagal mendapatkan lokasi: ' + err.message);
                }
            );
        }
        closeOvertimeCamera();
    });
</script>
@endpush