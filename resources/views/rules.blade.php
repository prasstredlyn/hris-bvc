<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aturan Absensi Selfie & Tata Tertib | AbsensiVFS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body class="bg-slate-50 p-4 sm:p-6 max-w-5xl mx-auto text-slate-700 leading-relaxed">

    <div class="text-center mb-10">
        <span class="material-icons text-6xl text-amber-600">gavel</span>
        <h1 class="text-3xl font-extrabold text-slate-800 mt-2">PERATURAN RESMI ABSENSI SELFIE & TATA TERTIB</h1>
        <p class="text-slate-500">VITA FASHION STORE — Aplikasi AbsensiVFS</p>
        <div class="mt-4">
            <a href="{{ route('rules.pdf') }}" 
               class="inline-flex items-center gap-2 bg-red-500 text-white px-6 py-3 rounded-xl font-semibold hover:bg-red-600 transition">
                <span class="material-icons">picture_as_pdf</span>
                Unduh PDF
            </a>
        </div>
    </div>

    <!-- A. TUJUAN -->
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
        <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2 mb-3">
            <span class="material-icons text-blue-600">track_changes</span> A. TUJUAN
        </h2>
        <ol class="list-decimal pl-6 space-y-1 text-sm">
            <li>Menjamin keakuratan data kehadiran dan mencegah kecurangan.</li>
            <li>Menjaga profesionalisme dan kedisiplinan karyawan.</li>
            <li>Memastikan perhitungan gaji berjalan adil berdasarkan data absensi yang valid.</li>
        </ol>
    </div>

    <!-- B. KETENTUAN SELFIE -->
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
        <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2 mb-3">
            <span class="material-icons text-rose-600">photo_camera</span> B. KETENTUAN PENGAMBILAN SELFIE
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div class="border-2 border-green-300 rounded-xl p-4 bg-green-50">
                <p class="font-bold text-green-800 mb-2 flex items-center gap-1"><span class="material-icons">check_circle</span> Selfie BENAR</p>
                <img src="{{ asset('images/show-image.jpeg') }}" alt="Selfie Benar" class="rounded-lg w-full">
                <ul class="text-xs text-green-700 mt-2 list-disc pl-4">
                    <li>Wajah full face, frontal</li>
                    <li>Background logo VITA (clock in)</li>
                    <li>Pencahayaan cukup</li>
                    <li>Di dalam toko (clock out)</li>
                </ul>
            </div>
            <div class="border-2 border-red-300 rounded-xl p-4 bg-red-50">
                <p class="font-bold text-red-800 mb-2 flex items-center gap-1"><span class="material-icons">cancel</span> Selfie SALAH</p>
                <img src="https://via.placeholder.com/300x200/EF4444/FFFFFF?text=Selfie+Salah" alt="Contoh Selfie Salah" class="rounded-lg w-full">
                <ul class="text-xs text-red-700 mt-2 list-disc pl-4">
                    <li>Wajah terpotong / pakai masker</li>
                    <li>Background bukan area toko</li>
                    <li>Gelap / blur</li>
                    <li>Foto screenshot / foto HP lain</li>
                </ul>
            </div>
        </div>

        <ol class="list-decimal pl-6 space-y-2 text-sm">
            <li><strong>Wajah Harus Terlihat Jelas & Full Face</strong><br>Selfie harus menampilkan seluruh wajah secara frontal (dahi hingga dagu). Dilarang menggunakan masker, kacamata hitam, topi, atau atribut lain yang menutupi wajah.</li>
            <li><strong>Pencahayaan & Kualitas Gambar</strong><br>Pastikan pencahayaan cukup agar wajah terlihat jelas (tidak gelap, tidak silau). Gambar tidak boleh blur, pecah, atau berpiksel rendah.</li>
            <li><strong>Latar Belakang (Background) Wajib</strong>
                <ul class="list-disc pl-5 mt-1">
                    <li><strong>Clock In (Semua Karyawan):</strong> Area kasir dengan Logo VITA FASHION STORE terlihat jelas.</li>
                    <li><strong>Clock Out (Reguler & Satpam Pagi/Middle):</strong> Di dalam area toko.</li>
                    <li><strong>Clock Out Satpam Malam (18:00–04:00):</strong> Teras depan toko dengan background Rolling Door tertutup.</li>
                    <li><strong>Lembur:</strong> Sesuai lokasi kerja saat lembur.</li>
                </ul>
            </li>
            <li><strong>Larangan Keras</strong>
                <ul class="list-disc pl-5 mt-1">
                    <li>🚫 Dilarang menggunakan foto tangkapan layar, foto HP lain, atau foto editan.</li>
                    <li>🚫 Dilarang titip absen.</li>
                    <li>🚫 Dilarang menggunakan foto yang sama berulang kali.</li>
                    <li>🚫 Dilarang clock in/out di luar area yang ditentukan tanpa alasan jelas.</li>
                </ul>
            </li>
        </ol>
    </div>

    <!-- C. WAKTU & LOKASI -->
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
        <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2 mb-3">
            <span class="material-icons text-teal-600">schedule</span> C. KETENTUAN WAKTU & LOKASI GPS
        </h2>
        <ul class="list-disc pl-6 space-y-2 text-sm">
            <li><strong>Toleransi keterlambatan ≤ 11 menit</strong> → tidak dihitung terlambat.</li>
            <li>Keterlambatan > 11 menit → tercatat penuh dan memotong gaji sesuai tarif per jam.</li>
            <li>Lokasi GPS wajib aktif. Jika tidak aktif atau di luar radius toko tanpa alasan jelas, absensi dianggap <strong>tidak valid</strong>.</li>
            <li>Shift malam satpam (18:00–04:00): jika melewati tengah malam, sistem otomatis mencari jadwal kemarin. <strong>Tidak perlu clock in ulang</strong>.</li>
        </ul>
    </div>

    <!-- D. PERUBAHAN JADWAL, LIBUR, TUKAR SHIFT -->
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
        <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2 mb-3">
            <span class="material-icons text-purple-600">swap_horiz</span> D. PERUBAHAN JADWAL, LIBUR, TUKAR SHIFT
        </h2>
        <ol class="list-decimal pl-6 space-y-2 text-sm">
            <li><strong>Pengajuan Perubahan</strong><br>Setiap permintaan perubahan jadwal, tukar shift, atau pengajuan libur harus disampaikan kepada Supervisor/Admin <strong>minimal 2 hari sebelum jadwal yang dimaksud</strong>.</li>
            <li><strong>Persetujuan</strong><br>Perubahan hanya berlaku setelah mendapat persetujuan dari atasan. Tanpa persetujuan, jadwal awal tetap berlaku.</li>
            <li><strong>Libur Mendadak</strong><br>Izin sakit atau keperluan mendadak harus dilaporkan secepatnya kepada atasan. Bukti pendukung (surat dokter, dsb.) dapat diminta kemudian.</li>
            <li><strong>Tukar Shift</strong>
                <ul class="list-disc pl-5 mt-1">
                    <li>Harus disetujui oleh kedua belah pihak yang bertukar.</li>
                    <li>Harus diketahui dan disetujui oleh Supervisor/Admin.</li>
                    <li>Tidak boleh mengganggu operasional toko.</li>
                </ul>
            </li>
        </ol>
    </div>

    <!-- E. ATURAN TAMBAHAN RELEVAN -->
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
        <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2 mb-3">
            <span class="material-icons text-indigo-600">library_books</span> E. ATURAN TAMBAHAN YANG RELEVAN
        </h2>
        <ol class="list-decimal pl-6 space-y-2 text-sm">
            <li><strong>Kebersihan & Kerapihan</strong><br>Karyawan wajib menjaga kebersihan area kerja, terutama area kasir dan plot area.</li>
            <li><strong>Kerapihan Pakaian</strong><br>Saat selfie, usahakan berpakaian rapi dan sopan sesuai seragam kerja.</li>
            <li><strong>Komunikasi</strong><br>Setiap kendala aplikasi (gagal upload, GPS mati, dll.) wajib segera dilaporkan ke atasan, bukan dibiarkan.</li>
            <li><strong>Penyalahgunaan Aplikasi</strong><br>Menggunakan aplikasi untuk hal di luar keperluan kerja (misal selfie tidak pada waktunya) dilarang.</li>
            <li><strong>Pemutakhiran Data</strong><br>Jika ada perubahan data pribadi (no. HP, email, dll.), segera beritahukan ke Admin untuk diperbarui.</li>
            <li><strong>Kerahasiaan Akun</strong><br>Password bersifat rahasia. Jangan memberitahukan ke siapapun, termasuk rekan kerja.</li>
        </ol>
    </div>

    <!-- F. SANKSI -->
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
        <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2 mb-3">
            <span class="material-icons text-red-600">warning</span> F. SANKSI PELANGGARAN
        </h2>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm border">
                <thead class="bg-slate-100">
                    <tr>
                        <th class="px-4 py-2 text-left">Tingkat</th>
                        <th class="px-4 py-2 text-left">Pelanggaran</th>
                        <th class="px-4 py-2 text-left">Sanksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-t">
                        <td class="px-4 py-2 font-medium">Ringan</td>
                        <td class="px-4 py-2">Selfie tidak jelas, background salah, lupa clock out 1x</td>
                        <td class="px-4 py-2">Teguran lisan oleh atasan</td>
                    </tr>
                    <tr class="border-t">
                        <td class="px-4 py-2 font-medium">Sedang</td>
                        <td class="px-4 py-2">Mengulangi pelanggaran ringan >3x, titip absen</td>
                        <td class="px-4 py-2">Peringatan tertulis & pemotongan gaji</td>
                    </tr>
                    <tr class="border-t">
                        <td class="px-4 py-2 font-medium">Berat</td>
                        <td class="px-4 py-2">Manipulasi foto, fake GPS, merusak sistem</td>
                        <td class="px-4 py-2">Sanksi tegas, termasuk kemungkinan PHK</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- G. BANTUAN -->
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
        <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2 mb-3">
            <span class="material-icons text-amber-600">help</span> G. BANTUAN & PERTANYAAN
        </h2>
        <p class="text-sm">Jika mengalami kendala teknis:</p>
        <ul class="list-disc pl-6 text-sm mt-2">
            <li>Hubungi atasan langsung (Supervisor/Manajer)</li>
            <li>Atau hubungi Admin via WA / email resmi perusahaan</li>
        </ul>
    </div>

    <!-- Footer -->
    <div class="text-center text-xs text-slate-500 mb-6">
        © 2026 VITA FASHION STORE — AbsensiVFS. Seluruh aturan bersifat mengikat.
    </div>
</body>
</html>