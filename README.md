# AbsensiVFS — Sistem Absensi & Penggajian Karyawan

![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php)
![TailwindCSS](https://img.shields.io/badge/TailwindCSS-3.x-06B6D4?logo=tailwindcss)
![License](https://img.shields.io/badge/License-Proprietary-red)

**HRIS (Human Resource Information System)** modern untuk manajemen karyawan,  
dibangun dengan **Laravel 11 + PHP 8.3**.  
Dirancang untuk mengotomatisasi **absensi mandiri (selfie + GPS)**, **penjadwalan shift**, **penggajian akurat**, dan **monitoring dashboard** — semua dalam satu platform profesional.

---

## ✨ Highlight Fitur

| Modul | Deskripsi |
|-------|-----------|
| 📸 **Absensi Mandiri** | Clock in / out dengan selfie kamera langsung & lokasi GPS real‑time. Rekaman foto + koordinat tersimpan otomatis. |
| 📅 **Jadwal Shift Otomatis** | Generate jadwal bulanan, atur massal per karyawan, libur mingguan, dukungan shift reguler & satpam 10 jam. |
| 💰 **Penggajian Transparan** | Hitung gaji otomatis berdasarkan jam kerja aktual (dibatasi jam shift), potongan keterlambatan, & bonus. Export PDF/Excel. |
| 👥 **Multi‑Role** | Super Admin, Manajer, dan Karyawan dengan tampilan & hak akses terpisah. |
| 📊 **Dashboard Interaktif** | Jam real‑time, sapaan sesuai waktu, statistik kehadiran, shortcut menu utama. |
| 📱 **PWA Ready** | Bisa diinstal langsung di HP (Android/iOS) tanpa Play Store. |
| 🌐 **Responsif & Mobile-Friendly** | Sidebar off‑canvas, hamburger menu, tampilan optimal di semua perangkat. |

---

## 🧰 Teknologi & Tools

| Teknologi | Keterangan |
|-----------|------------|
| **Backend** | Laravel 11, PHP 8.3, MySQL |
| **Frontend** | Tailwind CSS (via CDN), Material Icons |
| **Package** | spatie/laravel-permission, barryvdh/laravel-dompdf, maatwebsite/excel |
| **Hosting** | InfinityFree (gratis) / shared hosting |
| **CI/CD** | GitHub Actions (opsional) |

---

## ⚙️ Instalasi Cepat

# bash
git clone https://github.com/username/absensi-gaji.git
cd absensi-gaji
composer install
cp .env.example .env          # sesuaikan database
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve


Catatan untuk production:
Pastikan APP_ENV=production, APP_DEBUG=false, dan atur folder storage agar writable.

🔑 Demo Account
Role	Email	Password
Super Admin	super@admin.com	password
Manajer	manager@company.com	password
Karyawan A	emp.a@company.com	password

```
📂 Struktur Proyek (Ringkas)
absensi-gaji/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/          # Jadwal, Absensi, Karyawan, Payroll, Settings
│   │   ├── Employee/       # Absensi, Jadwal, Slip Gaji, Riwayat
│   │   └── Manager/        # Monitoring Tim
│   └── Models/
├── resources/views/
│   ├── layouts/            # Sidebar, topbar
│   ├── dashboard/          # Dashboard tiap role
│   ├── admin/              # View untuk admin
│   └── employee/           # View untuk karyawan
├── routes/
│   └── web.php
├── public/
│   ├── show-image.php      # Akses selfie tanpa symlink
│   └── storage/            # Folder publik selfie
└── ...

```
#######🛡️ Hak Cipta & Kredit
© 2026 VITA FASHION STORE — Seluruh kode dan aset digital adalah milik perusahaan.
Dikembangkan secara profesional oleh s y n s y n g a t e s — System Architect & Fullstack Developer.

Hak cipta dilindungi undang‑undang.
Dilarang memperbanyak, mendistribusikan, atau menggunakan kode ini tanpa izin tertulis dari pemilik.

######🤝 Kontributor
Nama	Peran	GitHub
@prasstredlyn	System Architect & Developer	synsyngates99
📫 Dukungan & Pengembangan
Untuk pertanyaan, penyesuaian fitur, atau kerjasama pengembangan lebih lanjut, hubungi pengembang melalui:

GitHub Issues: https://github.com/synsyngates99/vfs/issues

Email: prasetyok188@gmail.com

Selamat mengelola tim Anda dengan lebih profesional! 🚀"# hris-bvc" 
