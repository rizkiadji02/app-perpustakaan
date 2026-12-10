# Sistem Perpustakaan Digital Kampus

Aplikasi perpustakaan berbasis Laravel untuk mengelola kategori, buku, anggota, peminjaman, pengembalian, laporan, dan API internal.

## Persyaratan

- PHP 8.2 atau lebih baru
- Composer
- Ekstensi PHP yang dibutuhkan Laravel
- SQLite

## Instalasi

```bash
git clone https://github.com/rizkiadji02/app-perpustakaan.git
cd app-perpustakaan
composer install
cp .env.example .env
php artisan key:generate
```

Pada Windows Command Prompt, gunakan `copy .env.example .env` jika `cp` tidak tersedia.

## Konfigurasi Database

Pastikan `.env` menggunakan SQLite:

```env
DB_CONNECTION=sqlite
```

Pastikan file `database/database.sqlite` tersedia, lalu jalankan:

```bash
touch database/database.sqlite
```

Pada Windows, buat file kosong dengan `type nul > database\database.sqlite` atau melalui File Explorer.

Tambahkan URL API internal pada `.env`:

```env
INTERNAL_API_URL=http://127.0.0.1:8011
APP_FAKER_LOCALE=id_ID
```

## Migrasi dan Data Awal

```bash
php artisan migrate:fresh --seed
```

Data awal menyediakan akun:

| Role | Email | Password |
|---|---|---|
| Admin | admin@pens.ac.id | password |
| Petugas | petugas1@pens.ac.id | password |
| Petugas | petugas2@pens.ac.id | password |

## Menjalankan Aplikasi

Dashboard dan laporan menggunakan API internal, sehingga dibutuhkan dua server Laravel yang berjalan bersamaan pada terminal berbeda.

Terminal 1 - server utama untuk browser:

```bash
php artisan serve --port=8000
```

Terminal 2 - server khusus API internal:

```bash
php artisan serve --port=8011
```

Buka aplikasi di `http://127.0.0.1:8000/login`.

## Endpoint API

- `GET /api/books`
- `GET /api/books/{id}`
- `POST /api/books`
- `PUT /api/books/{id}`
- `DELETE /api/books/{id}`
- `GET /api/members`
- `GET /api/members/{id}`
- `GET /api/loans`
- `POST /api/loans`
- `PUT /api/loans/{id}/kembalikan`
- `GET /api/stats`

## Pengujian

```bash
php artisan test
```
