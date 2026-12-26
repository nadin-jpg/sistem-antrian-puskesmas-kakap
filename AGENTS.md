# Sistem Antrean Puskesmas Kakap
Tim 3 orang: saya, Jumiati, Chelvia. Jawab dan beri komentar dalam Bahasa Indonesia.

## Stack
Laravel (Herd), Filament 5, MySQL, Tailwind v4 (Vite). Cek versi asli di composer.json sebelum mengubah kode.

## Fitur
- `/` ambil nomor, `/tiket/{id}` tiket, `/layar` monitor (refresh 5 detik)
- `/admin` petugas: kelola poli, panggil / selesai / lewati
- Nomor per poli, reset tiap hari (zona Asia/Pontianak)

## Aturan
- Status: menunggu, dipanggil, selesai, dilewati
- Jangan tampilkan nama pasien di halaman publik
- Jangan commit `.env`; jangan commit atau push atas nama anggota lain
- Jangan jalankan `migrate:fresh` di server hosting

## Tugas pertama untuk agent
1. Pastikan `app/Models/User.php` mengimplementasikan `Filament\Models\Contracts\FilamentUser` dengan `canAccessPanel(\Filament\Panel $panel): bool { return true; }` (wajib agar /admin bisa dibuka di hosting; aman hanya selama tidak ada registrasi publik).
2. Jalankan `php artisan migrate --seed` dan `npm run build`, lalu perbaiki error bila ada.
