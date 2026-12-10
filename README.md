# SIKAM

**SIKAM (Sistem Informasi Keamanan dan Ketertiban)** adalah aplikasi berbasis Laravel untuk mengelola data pelanggaran dan ketertiban Warga Binaan Pemasyarakatan (WBP), termasuk Register F, Register H, Mapenalink, histori, akun pengguna, dan dashboard.

## Fitur Utama

- Login dan logout pengguna
- Hak akses **Admin** dan **User**
- Dashboard statistik
- Register F untuk pelanggaran berat
- Register H untuk pelanggaran ringan dan sedang
- Manajemen Mapenalink
- Histori Register F, Register H, dan Mapenalink
- Pengaturan profil dan kata sandi
- Manajemen pengguna untuk admin
- Tampilan responsif untuk desktop dan mobile

## Teknologi

| Komponen | Versi/Detail |
|---|---|
| Laravel | 12.x |
| PHP | 8.2 atau lebih baru |
| Database | MySQL/MariaDB atau SQLite |
| Frontend | Blade, Tailwind CSS, Vite |
| Node.js | 18 atau lebih baru |
| Database GUI | HeidiSQL, phpMyAdmin, atau sejenisnya |

## Persyaratan Sistem

### Windows dengan Laragon

Pastikan perangkat telah memiliki:

- Laragon versi terbaru
- PHP 8.2 atau lebih baru
- Composer
- Node.js dan npm
- MySQL atau MariaDB
- Git

Pemeriksaan versi dapat dilakukan melalui Terminal/Command Prompt:

```bash
php -v
composer --version
node --version
npm --version
git --version
```

> Jika Laragon sudah aktif, jalankan semua perintah PHP dan Composer melalui Terminal Laragon agar PHP dan ekstensi yang dibutuhkan dikenali.

## Instalasi untuk Pengguna Baru

### 1. Clone repository

Buka Terminal Laragon atau Command Prompt, lalu masuk ke folder web Laragon:

```bash
cd C:\laragon\www
```

Clone repository dan masuk ke folder proyek:

```bash
git clone <URL_REPOSITORY_GITHUB> sikam-laravel
cd sikam-laravel
```

Ganti `<URL_REPOSITORY_GITHUB>` dengan URL repository yang diberikan oleh pemilik proyek.

### 2. Aktifkan Laragon

Buka Laragon, lalu klik **Start All** untuk mengaktifkan Apache, MySQL, dan layanan pendukung.

### 3. Instal dependency PHP

```bash
composer install
```

Perintah tersebut mengunduh semua library PHP yang digunakan oleh Laravel ke folder `vendor`.

### 4. Instal dependency frontend

```bash
npm install
```

Perintah tersebut mengunduh library frontend seperti Tailwind CSS dan Vite.

### 5. Buat file konfigurasi lingkungan

Salin file contoh konfigurasi:

```bash
copy .env.example .env
```

Atau pada PowerShell:

```powershell
Copy-Item .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

Application key digunakan Laravel untuk mengenkripsi data dan sesi aplikasi.

### 6. Buat database

Buka HeidiSQL atau phpMyAdmin dari Laragon, lalu buat database baru.

Contoh nama database:

```text
agung
```

Atau buat melalui MySQL Command Line:

```sql
CREATE DATABASE agung CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 7. Sesuaikan konfigurasi database

Buka file `.env`, lalu ubah bagian database. Contoh konfigurasi Laragon:

```env
APP_NAME="SIKAM"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://sikam-laravel.test

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=agung
DB_USERNAME=root
DB_PASSWORD=
```

Keterangan:

- `DB_DATABASE`: nama database yang baru dibuat
- `DB_USERNAME`: biasanya `root` pada Laragon
- `DB_PASSWORD`: kosong bila Laragon menggunakan password default kosong
- `APP_URL`: sesuaikan dengan URL akses yang digunakan

Jika Laragon tidak membuat virtual host otomatis, URL akses dapat menggunakan:

```text
http://127.0.0.1:8000
```

### 8. Jalankan migrasi database

```bash
php artisan migrate
```

Perintah ini membuat tabel-tabel aplikasi pada database.

### 9. Buat akun awal

Akun administrator dan pengguna bawaan dapat dibuat melalui seeder:

```bash
php artisan db:seed
```

Akun bawaan:

| Peran | Username | Password |
|---|---|---|
| Administrator | `admin` | `admin` |
| User | `user` | `user` |

> Demi keamanan, segera ubah password akun bawaan setelah login pertama kali.

Untuk membuat ulang database beserta data awal di lingkungan pengembangan:

```bash
php artisan migrate:fresh --seed
```

> Peringatan: perintah `migrate:fresh --seed` akan menghapus seluruh data pada database.

### 10. Jalankan aplikasi

Kompilasi aset frontend:

```bash
npm run build
```

Untuk mode pengembangan dengan pembaruan otomatis:

```bash
npm run dev
```

Buka Terminal lain, lalu jalankan server Laravel:

```bash
php artisan serve
```

Akses aplikasi melalui:

```text
http://127.0.0.1:8000
```

Jika Laragon menggunakan virtual host, buka URL yang ditentukan pada `.env`, misalnya:

```text
http://sikam-laravel.test
```

## Jalankan dengan Laragon tanpa artisan serve

Bila proyek berada di folder berikut:

```text
C:\laragon\www\sikam-laravel
```

Laragon biasanya dapat mengakses proyek melalui:

```text
http://sikam-laravel.test
```

Pastikan Laragon sudah menjalankan Apache dan MySQL melalui **Start All**, lalu nyalakan Vite untuk aset frontend:

```bash
npm run dev
```

Atau bangun aset untuk dipakai permanen:

```bash
npm run build
```

## Konfigurasi Alternatif: SQLite

Untuk penggunaan lokal yang sederhana, aplikasi juga dapat menggunakan SQLite.

1. Buat file database:

```powershell
New-Item database\database.sqlite
```

2. Ubah `.env`:

```env
DB_CONNECTION=sqlite
DB_DATABASE=C:\laragon\www\sikam-laravel\database\database.sqlite
```

Hilangkan atau beri komentar pada pengaturan MySQL seperti `DB_HOST`, `DB_PORT`, `DB_USERNAME`, dan `DB_PASSWORD`.

3. Jalankan migrasi dan seeder:

```bash
php artisan migrate --seed
```

## Perintah Pengembangan

| Tujuan | Perintah |
|---|---|
| Menjalankan server Laravel | `php artisan serve` |
| Menjalankan Vite mode development | `npm run dev` |
| Membangun aset production | `npm run build` |
| Menjalankan migrasi | `php artisan migrate` |
| Menjalankan seeder | `php artisan db:seed` |
| Migrasi ulang dan isi data awal | `php artisan migrate:fresh --seed` |
| Menghapus cache konfigurasi | `php artisan optimize:clear` |
| Menyimpan cache Blade | `php artisan view:cache` |
| Menjalankan test | `php artisan test` |
| Memperbaiki format PHP | `vendor/bin/pint` |

## Struktur Direktori Penting

```text
app/                  Logika aplikasi, controller, model, dan middleware
bootstrap/            Bootstrap Laravel
config/               Konfigurasi aplikasi
database/migrations/  Struktur database
database/seeders/     Data awal pengguna
public/               File publik dan hasil build frontend
resources/views/      Template Blade
resources/css/        CSS sumber Tailwind
resources/js/         JavaScript frontend
routes/web.php        Route halaman aplikasi
storage/              Log, cache, session, dan file aplikasi
tests/                Pengujian otomatis
```

## Troubleshooting

### `vendor/autoload.php` tidak ditemukan

```bash
composer install
```

### `node_modules` tidak ditemukan atau aset tidak muncul

```bash
npm install
npm run build
```

### Tabel database belum tersedia

```bash
php artisan migrate
```

### Perubahan `.env` tidak terbaca

```bash
php artisan optimize:clear
```

### Error application key

```bash
php artisan key:generate
php artisan optimize:clear
```

### Koneksi database gagal

Periksa kembali:

- Apakah MySQL/MariaDB sudah aktif?
- Nama database sudah benar?
- Username dan password pada `.env` sudah benar?
- Port database sesuai, biasanya `3306`?

### Error permission pada Linux/Mac

```bash
chmod -R 775 storage bootstrap/cache
```

### Port `8000` sudah digunakan

Gunakan port lain:

```bash
php artisan serve --port=8080
```

Kemudian buka:

```text
http://127.0.0.1:8080
```

## Testing

```bash
php artisan test
```

## Catatan Serah Terima

- Jangan commit file `.env` ke Git.
- Jangan commit folder `vendor` atau `node_modules`.
- Gunakan password database yang sesuai dengan lingkungan penerima.
- Ganti password akun bawaan setelah instalasi selesai.
- Untuk deployment server produksi, atur `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL` sesuai domain server.

## Lisensi

Project ini ditujukan untuk pengembangan dan pengelolaan Sistem Informasi Keamanan dan Ketertiban SIKAM.
