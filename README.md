<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Dashboard E-Kantin PCR

Proyek ini memakai Laravel 13 dan dapat dijalankan dengan PHP 8.4. Ekstrak ZIP, buka terminal pada folder proyek (folder yang berisi file `artisan`), lalu jalankan perintah sesuai jenis terminal.

**Jika memakai Laragon Terminal / Command Prompt (`λ` atau `D:\...>`):**

```bat
composer install
if not exist .env copy .env.example .env
php artisan key:generate
if not exist database\database.sqlite (type nul > database\database.sqlite)
php artisan migrate --seed
call npm.cmd install
call npm.cmd run build
php artisan serve
```

**Jika memakai PowerShell (prompt diawali `PS`):**

```powershell
composer install
if (!(Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
if (!(Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File | Out-Null }
php artisan migrate --seed
npm.cmd install
npm.cmd run build
php artisan serve
```

Lalu buka `http://127.0.0.1:8000/login`. Setelah masuk, aplikasi mengarahkanmu ke dashboard sesuai peran akun.

Dashboard wajib login dan aksesnya dibatasi sesuai peran akun. Akun demo (kata sandi awal semua `Kantin123!`):

| Peran | Email |
|---|---|
| Pembeli | `pembeli@kantin.test` |
| Penjual | `penjual@kantin.test` |
| Driver | `driver@kantin.test` |

Akun demo dibuat oleh seeder untuk penggunaan lokal. Ganti kata sandinya sebelum aplikasi digunakan oleh pengguna sungguhan.
Nama akun demo hanya memakai label peran (Pembeli, Penjual, Driver); pesanan demo menampilkan label umum Pembeli. Nama pribadi hanya muncul pada pesanan baru jika diisi di formulir checkout.
Jika database sudah terlanjur dibuat dari versi sebelumnya, setelah menyalin kode baru jalankan `php artisan db:seed --class=Database\Seeders\DemoAccountSeeder` untuk memperbarui label akun dan lima pesanan demo tanpa mengatur ulang stok produk.

Login pertama sebagai penjual akan meminta nama toko atau nama penjual. Setelah disimpan, nama tersebut dipakai pada sapaan dashboard (contoh: “Halo, Warung Bu Rina”). Untuk database yang sudah ada, jalankan `php artisan migrate` setelah menyalin versi baru agar kolom profil toko ditambahkan.

Setiap login penjual akan menampilkan pilihan untuk masuk ke lobi toko atau keluar lagi. Pembeli mengisi nama dan nomor HP pada checkout; driver dapat menekan tautan telepon dari pesanan dan mengunggah foto bukti saat menyelesaikan pengantaran. Pembeli dapat membuka bukti dari riwayat pesanannya.

Produk baru otomatis terhubung ke toko yang namanya diisi penjual saat pengaturan awal. Form produk tidak memerlukan pilihan stan terpisah.

Tampilan dashboard memakai komponen navigasi CoreUI Free 3.2.0 dan tema biru gradasi; lisensinya ada di `LICENSE-COREUI`. Perintah `php artisan migrate --seed` membuat tabel stan, produk, pesanan, serta item pesanan dan mengisinya dengan data demo yang bisa diubah lewat aplikasi.

Pembeli dapat memesan menu dengan nama, nomor HP, dan lokasi pengantaran. Penjual dapat menambah, mengubah, mengaktifkan, menghapus produk, mengunggah foto produk, dan menerima pesanan. Driver dapat mengubah status ketersediaan, mengambil pesanan, menelepon pembeli, lalu mengunggah foto bukti sebelum menyelesaikan pengantaran. Pembayaran belum diintegrasikan; alur demo menggunakan pembayaran langsung di kantin.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
