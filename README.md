# Modul 9 - Menampilkan Record

Files:
- `config.php` : konfigurasi koneksi database.
- `menampilkan_record.php` : menampilkan data dari tabel `mahasiswa`.
- `setup.sql` : SQL untuk membuat database `akademik`, tabel `mahasiswa`, dan contoh data.

Cara pakai (Windows + XAMPP):
1. Salin folder `modul 9` ke `C:\xampp\htdocs\` (sudah di tempatkan).
2. Buka `phpMyAdmin` atau jalankan di terminal MySQL, lalu impor `setup.sql` untuk membuat DB dan tabel.
3. Edit `config.php` jika username/password/database berbeda.
4. Jalankan Apache dan MySQL lewat XAMPP Control Panel.
5. Buka browser ke:

   http://localhost/modul%209/menampilkan_record.php

Catatan: ganti nama database di `config.php` jika tidak menggunakan `akademik`.
