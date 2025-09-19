# LPPTKA BKPRMI - Makassar

LPPTKA BKPRMI adalah Lembaga Pembinaan dan Pengembangan Taman Kanak-kanak Al-Qur'an yang merupakan salah satu dari sembilan lembaga di bawah naungan Badan Komunikasi Pemuda Remaja Masjid Indonesia (BKPRMI).

## Deskripsi

Aplikasi web ini dikembangkan untuk mengelola dan mempublikasikan informasi seputar kegiatan LPPTKA BKPRMI Makassar, termasuk pengelolaan berita, lembaga, dan konten website.

## Fitur Utama

## Fitur Utama
- **Manajemen Berita**: CRUD berita dengan status draft/published
- **Manajemen Lembaga**: Pengelolaan data lembaga TK Al-Qur'an
- **Website Publik**: Halaman utama yang menampilkan informasi LPPTKA BKPRMI
- **Sistem Autentikasi**: Login/logout untuk admin

## Teknologi

- **Backend**: Laravel 10
- **Frontend**: Bootstrap 5, Font Awesome
- **Database**: MySQL
- **Authentication**: Laravel Breeze
- **Backend**: Laravel 10
- **Frontend**: Bootstrap 5, Font Awesome
- **Database**: MySQL
1. Clone repository ini
2. Install dependencies: `composer install`
3. Copy `.env.example` ke `.env` dan sesuaikan konfigurasi database
4. Generate key: `php artisan key:generate`
5. Jalankan migration: `php artisan migrate`
6. Jalankan seeder: `php artisan db:seed`
7. Link storage: `php artisan storage:link`
8. Jalankan aplikasi: `php artisan serve`

## Login Admin
## Struktur Database

- **users**: Tabel pengguna admin
- **news**: Tabel berita dan informasi
- **institutions**: Tabel lembaga TK Al-Qur'an
Silakan berkontribusi untuk pengembangan aplikasi ini sesuai dengan kebutuhan LPPTKA BKPRMI Makassar.