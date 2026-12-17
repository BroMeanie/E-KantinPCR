# E-KantinPCR

Sistem e-commerce kantin Politeknik Caltex Riau (Bengkel Pemrograman Framework, kelompok 12, 2 TI E). Dibangun dengan Laravel 13 (PHP 8.3 atau lebih baru).

- **Pembeli** mendaftar, memilih menu dari beberapa stan, dan memesan.
- **Penjual** mengelola produk dan pesanan **stannya sendiri**.
- **Driver** mendaftar (perlu persetujuan admin), mengambil pesanan, lalu mengunggah foto bukti pengantaran.
- **Admin** mengelola stan, akun penjual, dan menyetujui atau menolak pendaftar driver.

## Menjalankan di lokal

```bash
composer install
cp .env.example .env              # Windows: copy .env.example .env
php artisan key:generate
touch database/database.sqlite    # Windows: type nul > database\database.sqlite
php artisan migrate:fresh --seed
php artisan serve
```

Buka `http://127.0.0.1:8000/login`. Tidak perlu `npm` dan tidak perlu internet: CSS, ikon, dan font sudah ada di `public/assets`.

Memakai MySQL (Laragon)? Ubah `DB_CONNECTION=mysql`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`, lalu jalankan `php artisan migrate:fresh --seed`.

## Akun demo

Kata sandi semua akun: `Kantin123!`

| Peran | Email | Keterangan |
|---|---|---|
| Admin | `admin@kantin.test` | |
| Pembeli | `pembeli@kantin.test` | |
| Penjual | `penjual@kantin.test` | Stan Nasi |
| Penjual | `gorengan@kantin.test` | Penjual Gorengan |
| Penjual | `koperasi@kantin.test` | Koperasi PCR |
| Driver | `driver@kantin.test` | aktif |
| Driver | `driver.baru@kantin.test` | menunggu persetujuan admin |

Seeder **selalu mengatur ulang** kata sandi akun demo. Jika login gagal di database lama, jalankan `php artisan db:seed --class=DemoAccountSeeder` (atau `migrate:fresh --seed`). Batas login: 5 percobaan **gagal** per menit per email dan IP.

## Tes

```bash
php artisan test
```

Mencakup login, registrasi, akses per peran, fitur admin, pemisahan data antar stan, alur pesanan, bukti pembayaran, pengaduan, dan pencarian menu (63 tes).

## Mengubah tampilan

Gaya memakai Tailwind CSS yang sudah dikompilasi ke `public/assets/css/app.css`. Jika kamu menambah atau mengubah kelas Tailwind di view, kompilasi ulang:

```bash
npm install
npm run build:css
```

Sumber gaya komponen ada di `resources/css/kantin.css`, konfigurasi warna di `tailwind.config.js`.

## Struktur singkat

- `app/Http/Controllers/KantinController.php`: dashboard pembeli, penjual, driver, dan pemesanan.
- `app/Http/Controllers/Admin/`: dashboard, stan, penjual, dan persetujuan driver.
- `app/Http/Controllers/Auth/`: login, registrasi, dan profil toko penjual.
- `app/Http/Middleware/`: `role:` (akses per peran) dan `seller.profile`.
- `resources/views/layouts/kantin`: tata letak dashboard; `layouts/auth.blade.php`: tata letak login dan daftar.

## Kredit dan lisensi

- Tema tampilan diadaptasi dari repositori *Sistem Restoran Laravel* oleh RezaZidan (pastikan lisensi repositori tersebut mengizinkan pemakaian ulang).
- Tailwind CSS (MIT), Font Awesome Free 6.5.0 (ikon CC BY 4.0, font SIL OFL, kode MIT), Inter (SIL OFL).
- Laravel (MIT).
