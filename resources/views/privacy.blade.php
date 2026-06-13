<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kebijakan Privasi | AbsensiVFS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        .accordion-content { max-height: 0; overflow: hidden; transition: max-height 0.3s ease; }
        .accordion-active .accordion-content { max-height: 500px; }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-50 min-h-screen">
    <div class="max-w-4xl mx-auto p-4 sm:p-8">
        {{-- Header --}}
        <div class="text-center mb-10">
            <span class="material-icons text-6xl text-blue-600 mb-4">verified_user</span>
            <h1 class="text-4xl font-extrabold text-slate-800 mb-2">Kebijakan Privasi</h1>
            <p class="text-slate-500">Terakhir diperbarui: 16 Mei 2026</p>
        </div>

        {{-- Card Utama --}}
        <div class="bg-white rounded-3xl shadow-2xl p-6 sm:p-8 space-y-8">
            {{-- Section 1 --}}
            <div class="flex gap-4">
                <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                    <span class="material-icons text-blue-600">description</span>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-slate-800 mb-2">Informasi yang Dikumpulkan</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm text-slate-600">
                        <span class="bg-blue-50 px-3 py-2 rounded-lg">📸 Foto Selfie</span>
                        <span class="bg-blue-50 px-3 py-2 rounded-lg">📍 Lokasi GPS</span>
                        <span class="bg-blue-50 px-3 py-2 rounded-lg">⏱ Waktu Absensi</span>
                        <span class="bg-blue-50 px-3 py-2 rounded-lg">💰 Data Penggajian</span>
                    </div>
                </div>
            </div>

            {{-- Section 2 --}}
            <div class="flex gap-4">
                <div class="w-12 h-12 bg-green-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                    <span class="material-icons text-green-600">psychology</span>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-slate-800 mb-2">Tujuan Pengumpulan</h2>
                    <ul class="list-disc pl-5 text-sm text-slate-600 space-y-1">
                        <li>Mencatat kehadiran secara akurat</li>
                        <li>Menghitung gaji berdasarkan jam kerja</li>
                        <li>Mencegah kecurangan absensi</li>
                    </ul>
                </div>
            </div>

            {{-- FAQ Accordion --}}
            <div>
                <h2 class="text-xl font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <span class="material-icons text-amber-500">quiz</span> FAQ
                </h2>
                <div class="space-y-3">
                    @php $faq = [
                        ['q'=>'Apakah data saya aman?', 'a'=>'Ya, data disimpan di server terenkripsi dan hanya diakses oleh pihak berwenang.'],
                        ['q'=>'Siapa yang bisa melihat selfie saya?', 'a'=>'Hanya admin dan manajer yang dapat melihat selfie untuk verifikasi.'],
                        ['q'=>'Berapa lama data disimpan?', 'a'=>'Data disimpan selama Anda aktif bekerja, dan diarsipkan sesuai kebijakan perusahaan.']
                    ]; @endphp
                    @foreach($faq as $i => $item)
                    <div class="border border-slate-200 rounded-xl overflow-hidden">
                        <button onclick="toggleAccordion(this)" class="w-full flex justify-between items-center p-4 text-left text-sm font-medium text-slate-700 hover:bg-slate-50">
                            {{ $item['q'] }}
                            <span class="material-icons text-slate-400 transform transition">expand_more</span>
                        </button>
                        <div class="accordion-content bg-slate-50 px-4 pb-4 text-sm text-slate-600">
                            {{ $item['a'] }}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="text-center text-sm text-slate-500 pt-4 border-t">
                Kontak: <a href="mailto:prasetyok188@gmail.com" class="text-blue-600 hover:underline">prasetyok188@gmail.com</a>
            </div>
        </div>

        {{-- Back to Login --}}
        <div class="text-center mt-6">
            <a href="/" class="text-blue-600 hover:underline text-sm">← Kembali ke Aplikasi</a>
        </div>
    </div>

    <script>
        function toggleAccordion(btn) {
            const content = btn.nextElementSibling;
            const icon = btn.querySelector('.material-icons');
            if (content.style.maxHeight) {
                content.style.maxHeight = null;
                icon.textContent = 'expand_more';
            } else {
                content.style.maxHeight = content.scrollHeight + 'px';
                icon.textContent = 'expand_less';
            }
        }
    </script>
</body>
</html>