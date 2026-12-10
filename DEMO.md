# Skenario Demo UAS - Sistem Perpustakaan Digital Kampus

## Persiapan

1. Jalankan migrasi dan seeding:
   ```bash
   php artisan migrate:fresh --seed
   ```
2. Jalankan dua server pada terminal terpisah:
   ```bash
   php artisan serve --port=8000
   php artisan serve --port=8011
   ```
3. Siapkan Postman untuk menguji endpoint `/api/books`, `/api/members`, `/api/loans`, dan `/api/stats`.

## Urutan Demo

1. Buka `http://127.0.0.1:8000/login`.
2. Login menggunakan `admin@pens.ac.id` dengan password `password`.
3. Pastikan pengguna diarahkan ke Dashboard. Tunjukkan nama `Bambang Sutrisno`, statistik Total Buku, Total Anggota, dan Peminjaman Aktif.
4. Buka menu **Kategori**, lalu tambahkan satu kategori baru dan simpan. Tunjukkan kategori baru pada daftar kategori.
5. Buka menu **Buku**, lalu tambahkan satu buku baru beserta kategori yang telah dibuat. Tunjukkan perubahan pada daftar buku.
6. Buka menu **Anggota**, lalu tambahkan satu anggota baru beserta NIM, email, nomor telepon, alamat, dan status. Tunjukkan anggota pada daftar anggota.
7. Buka menu **Peminjaman**, lalu buat transaksi peminjaman dengan memilih anggota, buku, tanggal pinjam, dan tanggal kembali.
8. Tunjukkan transaksi baru pada daftar peminjaman aktif beserta anggota dan petugas yang membuat transaksi.
9. Pada transaksi tersebut, pilih aksi pengembalian atau ubah status menjadi `dikembalikan`. Tunjukkan tanggal dikembalikan yang tercatat.
10. Buka menu **Laporan** atau klik **Lihat Laporan Peminjaman**. Tunjukkan data hasil `GET /api/loans`, lengkap dengan anggota, petugas, buku, tanggal, status, dan pagination.
11. Demo API di Postman:
    - `GET http://127.0.0.1:8011/api/stats`
    - `GET http://127.0.0.1:8011/api/books`
    - `GET http://127.0.0.1:8011/api/members`
    - `GET http://127.0.0.1:8011/api/loans`
    - `POST http://127.0.0.1:8011/api/loans` untuk menguji pembuatan peminjaman dengan `member_id`, `user_id`, `tanggal_pinjam`, `tanggal_kembali`, dan `book_ids`.
12. Opsional: hentikan server port `8011`, lalu refresh Dashboard dan Laporan. Pastikan halaman tetap terbuka dan menampilkan angka nol atau tabel kosong tanpa error 500.
