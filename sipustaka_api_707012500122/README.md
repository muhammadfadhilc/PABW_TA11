# Tugas Praktikum F.1: SiPustaka REST API

Laravel 13 + Sanctum, API tanpa frontend. **Source tidak menyertakan vendor, .env, atau kredensial.**

## Instalasi
1. Buka folder ini pada VS Code; jalankan `composer install`.
2. Copy `.env.example` menjadi `.env`, sesuaikan MySQL dan jalankan `php artisan key:generate`.
3. Buat database sesuai `.env` di phpMyAdmin.
4. Jalankan `php artisan migrate` (opsional `php artisan db:seed` untuk akun latihan).
5. Jalankan `php artisan serve` dan akses Postman `http://localhost:8000/api`.
6. Import Collection Postman yang disertakan di folder `postman`.

## Pengujian
Jalankan `php artisan test` jika PHP memiliki extension pdo_sqlite.
Bukti HTTP sesungguhnya harus diuji di komputer dengan Laravel, MySQL, dan Postman berjalan.

## Akun demo seeder
- budi@example.com / praktikum123
- andi@example.com / praktikum123

Ganti password latihan sebelum mempublikasikan server.

## Upload
File disimpan di disk `local` privat. Jangan menjalankan `storage:link` untuk file privat ini; akses lewat endpoint file atau cover.

## Catatan
Form-data untuk update file: POST dengan `_method=PATCH` (Laravel method spoofing).
Berkas `tests/Feature` berisi pengujian Laravel berbasis API.

## Pengecekan CORS
`curl.exe -i -X OPTIONS http://localhost:8000/api/posts -H "Origin: http://localhost:5173" -H "Access-Control-Request-Method: GET"` untuk project Blog; ganti `/api/posts` menjadi `/api/books` untuk SiPustaka.

## Penting sebelum menjalankan Collection Postman
Collection dimulai dari register Budi/Andi. Jalankan pada database kosong atau lewati test register 201 jika akun yang sama telah dibuat melalui seeder. Pilih file fixture secara manual pada field berjenis File. Atur `upload_max_filesize` dan `post_max_size` di php.ini lebih besar dari 5 MB saat pengujian file besar.
