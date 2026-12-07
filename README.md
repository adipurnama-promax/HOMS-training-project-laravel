# HOMS — Hospital Operational Management System

Starter source code HOMS berbasis **Laravel 12 + MySQL** sesuai blueprint HOMS v2. Versi Laravel sengaja dipatok ke 12 agar cocok dengan blueprint yang sudah kamu miliki; sesuaikan jika proyek harus mengikuti major release terbaru. Ini adalah kode aplikasi awal yang ditempelkan ke proyek Laravel baru; folder `vendor/` dan dependensi framework tidak disertakan.

## Modul yang sudah ditulis
- Login/logout berbasis session, pengecekan akun aktif, middleware role.
- Peran: admin, manager, supervisor, petugas, pegawai.
- Dashboard ringkas dan daftar insiden terbaru.
- Master area bertingkat (lantai/ruang/lokasi), token QR unik per area, QR dirender oleh browser.
- Master kategori laporan.
- CRUD pengguna internal (admin), departemen, dan kategori.
- Public incident reporting dari link/QR tanpa login, dengan unggah foto.
- Verifikasi insiden oleh admin/supervisor.
- Pembuatan work order dari insiden terverifikasi, penugasan satu atau banyak petugas.
- Petugas menerima pekerjaan, menambahkan progres/foto, lalu mengirim penyelesaian untuk diverifikasi.
- Supervisor memverifikasi work order; insiden ditutup setelah seluruh work order pada insiden tersebut selesai.
- Audit log dasar, login log, notifikasi database saat work order ditugaskan.
- Ekspor CSV daftar insiden untuk admin/manager/supervisor.

## Yang belum termasuk
Ini belum sistem produksi penuh. Belum ada PWA offline/service worker, notifikasi realtime, SLA timer/escalation, UI notifikasi, filter/paginasi lanjutan, automated tests menyeluruh, QR printing batch, atau deployment production. QR di halaman master area dirender dengan library JS dari CDN dan membutuhkan koneksi internet saat halaman dibuka.

## Instalasi di Windows / VS Code

Cara semi-otomatis: ekstrak ZIP, buka PowerShell di folder hasil ekstrak, jalankan `Set-ExecutionPolicy -Scope Process Bypass` bila diperlukan, lalu `./install-homs.ps1`. Script akan membuat Laravel 12 baru dan menyalin overlay HOMS. Pastikan Composer dan koneksi internet tersedia.

Cara manual:
Pastikan PHP 8.2+, Composer, dan MySQL terpasang. Untuk lingkungan Laravel 12, gunakan PHP yang didukung framework dan periksa dokumentasi resmi Laravel 12.

1. Buat aplikasi Laravel 12 baru:
   ```powershell
   composer create-project laravel/laravel homs-app "^12.0"
   ```
2. Ekstrak ZIP ini. Salin isi folder `overlay/` ke dalam folder `homs-app/`, lalu izinkan overwrite saat diminta. File yang ada akan menggantikan route dan beberapa file aplikasi; salinan file lama jika dibutuhkan.
3. Masuk ke folder aplikasi:
   ```powershell
   cd homs-app
   Copy-Item .env.example .env -ErrorAction SilentlyContinue
   php artisan key:generate
   ```
4. Buat database MySQL bernama `homs`, kemudian sesuaikan `.env`:
   ```dotenv
   APP_NAME="HOMS"
   APP_URL=http://127.0.0.1:8000
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=homs
   DB_USERNAME=root
   DB_PASSWORD=
   HOMS_ADMIN_NAME="Administrator HOMS"
   HOMS_ADMIN_EMAIL="admin@homs.local"
   HOMS_ADMIN_PASSWORD="GANTI-DENGAN-KATA-SANDI-KUAT"
   ```
   Gunakan kata sandi milikmu sendiri. Jangan gunakan contoh ini pada server publik.
5. Jalankan migrasi dan seeder:
   ```powershell
   php artisan migrate --seed
   php artisan storage:link
   ```
6. Jalankan aplikasi:
   ```powershell
   php artisan serve
   ```
7. Buka `http://127.0.0.1:8000`, lalu login menggunakan email dan kata sandi yang diset di `.env`.

### Docker MySQL (opsional)
File `docker-compose.yml` di root ZIP hanya menjalankan service MySQL untuk development. Dari folder hasil ekstraksi:
```powershell
docker compose up -d
```
Karena port host default adalah `3307`, untuk konfigurasi compose bawaan gunakan `DB_HOST=127.0.0.1`, `DB_PORT=3307`, `DB_DATABASE=homs`, `DB_USERNAME=homs`, `DB_PASSWORD=homs_dev_password`. Ini hanya kredensial development lokal; ubah untuk lingkungan lain.

## Alur penggunaan singkat
1. Login admin.
2. Buat departemen dan area (contoh: Gedung A → Lantai 1 → Ruang 101).
3. Buka menu Area dan gunakan QR/link area. Orang yang scan QR dapat membuat laporan tanpa login.
4. Supervisor membuka menu Insiden dan memverifikasi laporan.
5. Dari halaman detail insiden terverifikasi, buat work order dan pilih satu atau beberapa petugas.
6. Petugas login, membuka Work Order, menerima pekerjaan, mengisi progres, mengunggah foto, lalu menekan “Ajukan Verifikasi”.
7. Supervisor/Admin membuka work order dan menyetujui penyelesaian. Insiden menjadi selesai bila seluruh work order terkait sudah selesai.

## Catatan desain / keamanan
- QR token dibuat acak dan tidak mengekspos ID numerik area. Jika QR bocor, siapa pun yang memiliki tautan dapat mengirim laporan untuk area tersebut; ini memang desain laporan publik. Ganti token jika perlu dengan mekanisme rotasi.
- Validasi file menerima gambar maksimal 10 MB. Batasi ukuran upload juga pada PHP/web server.
- Gunakan HTTPS, backup database, pengelolaan secrets yang benar, rate limiting tambahan, dan review keamanan sebelum production.
- Ekspor CSV bersifat ringkas dan tidak menyertakan foto.
- Pastikan akun admin pertama tidak memakai password contoh.

## Referensi
- Laravel 12 Installation: https://laravel.com/docs/12.x/installation
- Laravel 12 Middleware: https://laravel.com/docs/12.x/middleware
- Laravel 12 Migrations: https://laravel.com/docs/12.x/migrations
