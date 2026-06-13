<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syarat Penggunaan | AbsensiVFS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-orange-50 to-red-50 min-h-screen">
    <div class="max-w-4xl mx-auto p-4 sm:p-8">
        <div class="text-center mb-10">
            <span class="material-icons text-6xl text-orange-600 mb-4">gavel</span>
            <h1 class="text-4xl font-extrabold text-slate-800 mb-2">Syarat Penggunaan</h1>
            <p class="text-slate-500">Terakhir diperbarui: 16 Mei 2026</p>
        </div>

        <div class="bg-white rounded-3xl shadow-2xl p-6 sm:p-8 space-y-8">
            {{-- Aturan --}}
            <div class="flex gap-4">
                <div class="w-12 h-12 bg-orange-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                    <span class="material-icons text-orange-600">rule</span>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-slate-800 mb-2">Aturan Penggunaan</h2>
                    <div class="space-y-2 text-sm text-slate-600">
                        @foreach(['Gunakan akun pribadi','Dilarang titip absen & manipulasi GPS','Clock in/out sesuai jadwal','Jaga kerahasiaan password'] as $rule)
                        <div class="flex items-center gap-2">
                            <span class="material-icons text-green-500 text-sm">check_circle</span>
                            <span>{{ $rule }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Sanksi --}}
            <div class="flex gap-4">
                <div class="w-12 h-12 bg-red-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                    <span class="material-icons text-red-600">warning</span>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-slate-800 mb-2">Sanksi Pelanggaran</h2>
                    <div class="relative pl-6 border-l-2 border-red-200 space-y-4">
                        @foreach(['Pemotongan gaji','Teguran lisan/tertulis','Penangguhan akun','Pemutusan hubungan kerja (PHK)'] as $i => $sanksi)
                        <div class="relative">
                            <div class="absolute -left-[31px] w-4 h-4 bg-red-500 rounded-full border-2 border-white"></div>
                            <p class="text-sm text-slate-600">{{ $i+1 }}. {{ $sanksi }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Hak Cipta --}}
            <div class="bg-slate-50 rounded-2xl p-4 text-center">
                <p class="text-sm text-slate-600">
                    © 2026 <strong>VITA FASHION STORE</strong> — Dikembangkan oleh <strong>Prasstredlyn</strong><br>
                    <span class="text-xs text-slate-400">Hak cipta dilindungi undang-undang</span>
                </p>
            </div>

            <div class="text-center text-sm text-slate-500 pt-4 border-t">
                Kontak: <a href="mailto:prasetyok188@gmail.com" class="text-orange-600 hover:underline">prasetyok188@gmail.com</a>
            </div>
        </div>

        <div class="text-center mt-6">
            <a href="/" class="text-orange-600 hover:underline text-sm">← Kembali ke Aplikasi</a>
        </div>
    </div>
</body>
</html>