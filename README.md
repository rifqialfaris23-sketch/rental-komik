# Sistem Informasi Rental Buku Komik (RBAC)

Tugas UAS Pemrograman Web II — aplikasi pengelolaan katalog komik, member, sirkulasi peminjaman/pengembalian (potong/pulih stok + denda Rp 2.000/hari), dan hak akses berbasis role.

## Stack

-   Laravel 12, PHP 8.2, Blade, Tailwind CSS
-   MySQL (XAMPP)
-   Spatie Laravel Permission (`admin`, `kasir`, `member`)

## Menjalankan di Lokal

1. `composer install`
2. `copy .env.example .env` lalu atur `DB_DATABASE=db_rental_komik`
3. `php artisan key:generate`
4. `php artisan migrate`
5. `php artisan db:seed --class=RoleSeeder`
6. `php artisan db:seed --class=DummyDataSeeder`
7. `php artisan serve`
