# Lab10Web — Praktikum 10 PHP OOP dan Framework Modular

Project ini mengimplementasikan materi Praktikum 10: PHP OOP, class library Form dan Database,
integrasi MySQL, CRUD artikel, template bersama, front controller, routing whitelist, dan URL rewrite.

## Kebutuhan
- PHP 8.0+ (extension `mysqli` aktif)
- Apache (XAMPP/Laragon) dengan `mod_rewrite` aktif
- MySQL/MariaDB
- Browser dan editor kode

## Instalasi di XAMPP
1. Ekstrak folder `Lab10Web` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Import file `database.sql` melalui menu **Import**, atau jalankan isi SQL tersebut.
5. Periksa `config.php`. Konfigurasi bawaan XAMPP: host `localhost`, user `root`, password kosong,
   database `latihan_oop`.
6. Pastikan Apache mengaktifkan `mod_rewrite` dan konfigurasi direktori mengizinkan `.htaccess`
   (`AllowOverride All`). Restart Apache jika mengubah konfigurasi.
7. Buka `http://localhost/Lab10Web/`.

## Jika URL rewrite belum berjalan
Project menyediakan fallback query string. Jika rewrite belum aktif, gunakan:
- `http://localhost/Lab10Web/index.php?route=artikel/index`
- `http://localhost/Lab10Web/index.php?route=artikel/tambah`

Untuk mengaktifkan rewrite:
- Buka `C:\xampp\apache\conf\httpd.conf`.
- Pastikan baris `LoadModule rewrite_module modules/mod_rewrite.so` aktif (tidak diawali `#`).
- Pada konfigurasi `<Directory "C:/xampp/htdocs">`, ubah `AllowOverride None` menjadi `AllowOverride All`.
- Restart Apache.

## Route aplikasi
| URL | Fungsi |
|---|---|
| `/Lab10Web/` | Dashboard |
| `/Lab10Web/artikel/index` | Daftar artikel |
| `/Lab10Web/artikel/tambah` | Tambah artikel |
| `/Lab10Web/artikel/ubah?id=1` | Ubah artikel |
| `/Lab10Web/artikel/hapus?id=1` | Hapus artikel |
| `/Lab10Web/mahasiswa/index` | Contoh class/object mahasiswa |
| `/Lab10Web/produk/index` | Contoh class Produk |
| `/Lab10Web/form-demo/index` | Demo seluruh tipe field Form |
| `/Lab10Web/mobil/index` | Contoh class Mobil |
| `/Lab10Web/admin/rahasia` | Contoh route tidak dikenal (404) |

## Struktur folder
```text
Lab10Web/
├── .htaccess
├── config.php
├── database.sql
├── index.php
├── README.md
├── class/
│   ├── Database.php
│   ├── Form.php
│   ├── Mahasiswa.php
│   ├── Mobil.php
│   └── Produk.php
├── module/
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── ubah.php
│   │   └── hapus.php
│   ├── form-demo/index.php
│   ├── mahasiswa/index.php
│   ├── mobil/index.php
│   └── produk/index.php
└── template/
    ├── header.php
    ├── sidebar.php
    └── footer.php
```

## Pengujian
1. Buka dashboard dan pastikan halaman tampil.
2. Buka **Demo Form**, coba isi text, email, password, tanggal, textarea, select, radio, dan checkbox.
3. Buka **Artikel → Tambah Artikel**, isi judul, kategori, status, tag, dan isi artikel.
4. Simpan, pastikan artikel muncul pada daftar.
5. Klik **Ubah**, edit data, lalu simpan.
6. Klik **Hapus** dan konfirmasi.
7. Uji URL `/Lab10Web/admin/rahasia`; harus menampilkan halaman 404.
8. Uji halaman Mobil, Mahasiswa, dan Produk.
9. Coba masukkan tanda kutip (`'`) dan karakter khusus ke judul/isi artikel; data harus tetap diproses aman.

## Catatan
- Ganti kredensial di `config.php` sesuai pengaturan MySQL lokal.
- Database memakai prepared statement untuk operasi yang menerima input agar mengurangi risiko SQL injection.
- Validasi dilakukan di sisi server. Output teks di-escape menggunakan `htmlspecialchars`.
- Ini project praktikum lokal, bukan konfigurasi produksi. Untuk produksi perlu autentikasi, otorisasi,
  CSRF token, pembatasan upload, logging, dan pengaturan secret yang lebih ketat.
