<p align="center"><img src="https://laravel.com/img/logotype.min.svg" width="400"></p>

# Aplikasi Laundry Sederhana

Aplikasi ini merupakan aplikasi laundry sederhana yang dibuat dengan framework Laravel 13 (awalnya Laravel 7). Aplikasi ini adalah project untuk menyelesaikan UAS Metodologi Penulisan Ilmiah ITB STIKOM Bali.

Daftar/Register admin dengan url `/register-admin`. Secret key wajib diisi di `.env` (`REGISTER_ADMIN_SECRET_KEY`); selama kosong, pendaftaran admin ditolak.

Login admin:  
Email : admin@laundryxyz.com  
Pass : admin123

## Kebutuhan

-   PHP 8.5+
-   Node.js 24+
-   MySQL 8+

## Instalasi

1. Install dependency:

```
composer install
npm install
```

2. Copy .env.example menjadi .env, lalu sesuaikan konfigurasi database dan `REGISTER_ADMIN_SECRET_KEY`
3. Buat app key dan link storage:

```
php artisan key:generate
php artisan storage:link
```

4. Jalankan migrasi dan seed (**menghapus semua data di database tersebut**):

```
php artisan migrate:fresh --seed
```

5. Build aset dan jalankan aplikasi:

```
npm run build
php artisan serve
```

Untuk development, `composer dev` menjalankan server, queue, dan Vite sekaligus.

## Test

Test memakai database MySQL terpisah, `app_laundry_test` (isinya dihapus setiap kali test dijalankan). Buat database itu sekali saja, lalu jalankan:

```
composer test
```

## Informasi Tambahan

Aplikasi ini juga menerapkan queue database untuk menghapus foto profil ketika diganti, kalian bisa mengganti environment variable `QUEUE_CONNECTION` menjadi database.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

-   [Simple, fast routing engine](https://laravel.com/docs/routing).
-   [Powerful dependency injection container](https://laravel.com/docs/container).
-   Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
-   Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
-   Database agnostic [schema migrations](https://laravel.com/docs/migrations).
-   [Robust background job processing](https://laravel.com/docs/queues).
-   [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.
