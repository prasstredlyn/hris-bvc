<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Login | VITA FASHION STORE – Absensi & Penggajian</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#f59e0b">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="AbsensiVFS">
    <style>
        * { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .animated-gradient {
            background: linear-gradient(135deg, #0f172a, #1e1b2e, #2d1a3a, #0f172a);
            background-size: 300% 300%;
            animation: gradientShift 12s ease infinite;
        }
        
        @keyframes starFall {
            0% { transform: translateY(-10vh) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(100vh) rotate(360deg); opacity: 0; }
        }
        .star {
            position: fixed;
            top: -10px;
            font-size: 1.5rem;
            pointer-events: none;
            z-index: 0;
            opacity: 0;
            animation: starFall linear infinite;
        }
        
        .glass-card {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(245, 158, 11, 0.3);
            box-shadow: 0 25px 45px -12px rgba(0,0,0,0.5);
        }
        .glass-side {
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(8px);
        }
        
        .input-futuristic:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.3), 0 0 15px rgba(245, 158, 11, 0.5);
            transform: scale(1.01);
            transition: all 0.2s ease;
        }
        
        .btn-shine {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .btn-shine::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -60%;
            width: 200%;
            height: 200%;
            background: linear-gradient(115deg, rgba(255,255,255,0) 10%, rgba(255,255,255,0.3) 50%, rgba(255,255,255,0) 90%);
            transform: rotate(25deg);
            transition: all 0.5s;
            opacity: 0;
        }
        .btn-shine:hover::after {
            left: 100%;
            opacity: 1;
            transition: 0.7s;
        }
        
        .feature-item {
            transition: all 0.2s;
        }
        .feature-item:hover {
            transform: translateX(8px);
            color: #f59e0b;
        }
        
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up {
            animation: fadeUp 0.8s ease-out forwards;
        }
        
        .credit-link {
            transition: all 0.2s;
            cursor: pointer;
        }
        .credit-link:hover {
            text-shadow: 0 0 6px #f59e0b;
            letter-spacing: 1px;
        }
        
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #1e293b; }
        ::-webkit-scrollbar-thumb { background: #f59e0b; border-radius: 10px; }
    </style>
</head>
<body class="h-full animated-gradient flex items-center justify-center p-4 relative overflow-x-hidden">
    <div id="star-container"></div>
    
    <div class="w-full max-w-5xl z-10 animate-fade-up">
        <div class="glass-card rounded-3xl overflow-hidden shadow-2xl transition-all duration-500 hover:shadow-[0_0_30px_rgba(245,158,11,0.3)]">
            <div class="grid md:grid-cols-5">
                <!-- Sisi kiri: Branding & Fitur -->
                <div class="md:col-span-2 glass-side p-6 sm:p-8 flex flex-col justify-between text-white">
                    <div>
                        @php
                            $logo = \App\Models\Setting::getValue('logo', null);
                        @endphp
                        <div class="flex items-center gap-3 mb-6">
                            @if($logo)
                                <img src="{{ asset('storage/'.$logo) }}" class="w-12 h-12 rounded-xl object-cover shadow-lg">
                            @else
                                <div class="w-12 h-12 bg-amber-500 rounded-xl flex items-center justify-center shadow-lg animate-pulse">
                                    <span class="material-icons text-2xl text-slate-900">stars</span>
                                </div>
                            @endif
                            <div>
                                <h1 class="text-xl font-extrabold tracking-wider bg-gradient-to-r from-amber-300 to-amber-500 bg-clip-text text-transparent">
                                    {{ setting('company_name', 'VITA FASHION STORE') }}
                                </h1>
                                <p class="text-xs text-amber-300/70">Absensi & Penggajian • Masa Depan</p>
                            </div>
                        </div>
                        <h2 class="text-3xl font-bold mb-3 leading-tight">Selamat <span class="text-amber-400">Datang</span> ✨</h2>
                        <p class="text-slate-300 text-sm mb-8 leading-relaxed">Sistem absensi pintar dengan <span class="text-amber-300 font-semibold">selfie verifikasi</span> & <span class="text-amber-300 font-semibold">GPS real-time</span> untuk seluruh tim VITA FASHION STORE.</p>
                        
                        <div class="space-y-4 text-sm">
                            <div class="feature-item flex items-center gap-3 transition-all cursor-default">
                                <span class="material-icons text-amber-400">photo_camera</span>
                                <span>Selfie Kamera + AI Detection</span>
                            </div>
                            <div class="feature-item flex items-center gap-3 transition-all cursor-default">
                                <span class="material-icons text-amber-400">location_on</span>
                                <span>GPS Tracking Presisi Tinggi</span>
                            </div>
                            <div class="feature-item flex items-center gap-3 transition-all cursor-default">
                                <span class="material-icons text-amber-400">security</span>
                                <span>Enkripsi End-to-End</span>
                            </div>
                            <div class="feature-item flex items-center gap-3 transition-all cursor-default">
                                <span class="material-icons text-amber-400">receipt_long</span>
                                <span>Payroll Otomatis & Rekap Real-time</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Developer Credit -->
                    <div class="mt-8 pt-4 border-t border-amber-500/30 text-center group">
                        <div class="flex items-center justify-center gap-1 text-[11px] text-slate-400">
                            <span class="material-icons text-amber-400 text-sm">code</span>
                            <span>Developed by</span>
                            <span class="font-bold text-amber-300 credit-link transition-all duration-300 group-hover:tracking-wider">@prasstredlyn</span>
                            <span class="inline-block w-1 h-1 rounded-full bg-amber-500 mx-1 animate-pulse"></span>
                        </div>
                        <div class="text-[9px] text-slate-500 mt-1 opacity-70 group-hover:opacity-100 transition">
                            © Hak Cipta VITA FASHION STORE • Sistem Absensi & Penggajian
                        </div>
                    </div>
                </div>
                
                <!-- Sisi kanan: Form Login -->
                <div class="md:col-span-3 p-6 sm:p-8 bg-white/10 backdrop-blur-sm flex flex-col justify-center">
                    <div class="max-w-sm mx-auto w-full">
                        <div class="text-center mb-6">
                            <h3 class="text-2xl font-bold text-white">Masuk ke Dashboard</h3>
                            <p class="text-sm text-slate-300 mt-1">Akses sistem dengan akun kantor Anda</p>
                        </div>
                        
                        @if ($errors->any())
                            <div class="bg-red-500/20 border border-red-500/50 text-red-200 px-4 py-3 rounded-xl mb-6 text-sm flex items-start gap-2 backdrop-blur">
                                <span class="material-icons text-red-300 text-base">error_outline</span>
                                <span>{{ $errors->first() }}</span>
                            </div>
                        @endif
                        
                        <form method="POST" action="{{ route('login') }}" class="space-y-5">
                            @csrf
                            <div>
                                <label class="block text-sm font-medium text-slate-200 mb-1.5">Email Kantor</label>
                                <div class="relative">
                                    <span class="material-icons absolute left-3 top-1/2 -translate-y-1/2 text-amber-400 text-xl">mail</span>
                                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                                           class="w-full pl-11 pr-4 py-3 bg-slate-800/50 border border-slate-600 rounded-xl text-white placeholder:text-slate-500 focus:outline-none input-futuristic transition-all"
                                           placeholder="karyawan@vitafashion.com">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-200 mb-1.5">Password</label>
                                <div class="relative">
                                    <span class="material-icons absolute left-3 top-1/2 -translate-y-1/2 text-amber-400 text-xl">lock</span>
                                    <input type="password" name="password" required
                                           class="w-full pl-11 pr-4 py-3 bg-slate-800/50 border border-slate-600 rounded-xl text-white placeholder:text-slate-500 focus:outline-none input-futuristic transition-all"
                                           placeholder="••••••••">
                                </div>
                            </div>
                            <div class="flex items-center justify-between">
                                <label class="inline-flex items-center gap-2 text-sm text-slate-300">
                                    <input type="checkbox" name="remember" class="rounded border-slate-500 bg-transparent text-amber-500 focus:ring-amber-500 focus:ring-offset-0">
                                    <span>Ingat saya</span>
                                </label>
                            </div>
                            <button type="submit"
                                    class="btn-shine w-full bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-slate-900 font-bold py-3 rounded-xl shadow-lg transition-all flex items-center justify-center gap-2 text-base">
                                <span class="material-icons text-xl">login</span> Masuk ke Dashboard
                            </button>
                        </form>
                        <div class="text-center text-xs text-slate-400 mt-4 space-x-2">
                            <a href="{{ route('privacy') }}" class="hover:text-slate-300">Kebijakan Privasi</a>
                            <span>|</span>
                            <a href="{{ route('terms') }}" class="hover:text-slate-300">Syarat Penggunaan</a>
                            <span>|</span>
                            <a href="{{ route('guide') }}" class="hover:text-slate-300">Panduan Aplikasi</a>
                        </div>
                        <div class="mt-6 text-center text-[11px] text-slate-400">
                            <span>🔒 Sistem terenkripsi & aman</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-6 text-[10px] text-slate-400/60">
            <span>VITA FASHION STORE • Absensi Masa Depan • v3.0</span>
        </div>
    </div>
    
    <script>
        function createStar() {
            const starContainer = document.getElementById('star-container');
            const star = document.createElement('div');
            star.className = 'star';
            const icons = ['✨', '⭐', '🌟', '💫', '⚡', '🌙'];
            star.innerHTML = icons[Math.floor(Math.random() * icons.length)];
            star.style.left = Math.random() * 100 + '%';
            star.style.fontSize = (Math.random() * 20 + 10) + 'px';
            star.style.animationDuration = (Math.random() * 3 + 2) + 's';
            star.style.animationDelay = Math.random() * 5 + 's';
            star.style.opacity = Math.random() * 0.5 + 0.2;
            starContainer.appendChild(star);
            setTimeout(() => {
                star.remove();
            }, 8000);
        }
        setInterval(createStar, 800);
        
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/serviceworker.js')
                    .then(reg => console.log('SW registered'))
                    .catch(err => console.log('SW failed', err));
            });
        }
        
        console.log("%c✨ VITA FASHION STORE – Attendance & Payroll System | Developed by @prasstredlyn ✨", "color: #f59e0b; font-family: monospace; font-size: 14px; font-weight: bold;");
    </script>
</body>
</html>