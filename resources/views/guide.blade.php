<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panduan Penggunaan | AbsensiVFS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-emerald-50 to-teal-50 min-h-screen">
    <div class="max-w-4xl mx-auto p-4 sm:p-8">
        <div class="text-center mb-10">
            <span class="material-icons text-6xl text-emerald-600 mb-4">menu_book</span>
            <h1 class="text-4xl font-extrabold text-slate-800 mb-2">Panduan Aplikasi</h1>
            <p class="text-slate-500">AbsensiVFS — VITA FASHION STORE</p>
        </div>

        <div class="space-y-6">
            @php $steps = [
                ['icon'=>'login','color'=>'blue','title'=>'1. Login','desc'=>'Buka http://absensivfs.gt.tc, masukkan email & password, centang "Ingat saya".'],
                ['icon'=>'photo_camera','color'=>'green','title'=>'2. Absen','desc'=>'Klik Absen Mandiri → Clock In/Out → izinkan kamera & lokasi → selfie → konfirmasi.'],
                ['icon'=>'calendar_month','color'=>'purple','title'=>'3. Jadwal','desc'=>'Lihat kalender bulanan dengan kode warna shift & libur.'],
                ['icon'=>'receipt_long','color'=>'amber','title'=>'4. Slip Gaji','desc'=>'Pilih periode → lihat rincian gaji kotor, potongan, lembur, bonus, dan bersih.'],
                ['icon'=>'work','color'=>'orange','title'=>'5. Lembur','desc'=>'Setelah clock out → Mulai Lembur → isi form → selfie → Clock Out Lembur → tunggu persetujuan.'],
            ]; @endphp

            @foreach($steps as $step)
            <div class="bg-white rounded-2xl shadow-lg p-6 flex gap-4 items-start hover:shadow-xl transition">
                <div class="w-14 h-14 bg-{{ $step['color'] }}-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                    <span class="material-icons text-{{ $step['color'] }}-600 text-2xl">{{ $step['icon'] }}</span>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800 text-lg">{{ $step['title'] }}</h3>
                    <p class="text-slate-600 text-sm mt-1">{{ $step['desc'] }}</p>
                </div>
            </div>
            @endforeach

            {{-- Alur Sistem --}}
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="font-bold text-slate-800 text-lg mb-3 flex items-center gap-2">
                    <span class="material-icons text-slate-500">account_tree</span> Alur Sistem
                </h3>
                <div class="flex flex-wrap justify-center gap-2 text-xs text-slate-600">
                    @foreach(['Karyawan','Clock In','Bekerja','Clock Out','(Lembur)','Admin Setujui','Generate Gaji','Slip Gaji'] as $item)
                    <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full">{{ $item }}</span>
                    @if(!$loop->last)<span class="text-slate-400">→</span>@endif
                    @endforeach
                </div>
            </div>

            {{-- FAQ --}}
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="font-bold text-slate-800 text-lg mb-3">❓ FAQ</h3>
                <div class="space-y-2 text-sm text-slate-600">
                    <p><strong>Q: Lupa clock out?</strong><br>A: Hubungi atasan untuk koreksi.</p>
                    <p><strong>Q: Jadwal kosong?</strong><br>A: Admin belum generate jadwal.</p>
                    <p><strong>Q: Slip gaji kosong?</strong><br>A: Periode penggajian belum dibuat.</p>
                </div>
            </div>
        </div>

        <div class="text-center mt-6">
            <a href="/" class="text-emerald-600 hover:underline text-sm">← Kembali ke Aplikasi</a>
        </div>
    </div>
</body>
</html>