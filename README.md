# Katalog UMKM Sekar Jagad Solo

Katalog produk UMKM berbasis PHP dan MySQL untuk tugas mata kuliah Pemrograman Web, Pertemuan 10. Project ini dikembangkan untuk menampilkan data produk dari database MySQL menggunakan PDO serta menyediakan fitur pencarian, filter, pengurutan, dan detail produk.

## Identitas

- Nama: Nikmatul Khoiriyah
- Kelas: A2-3A
- Program Studi: Informatika
- Mata Kuliah: Pemrograman Web

## Cara Menjalankan

1. Pastikan Laragon sudah aktif.
2. Letakkan folder project di `C:/laragon/www/toko-umkm`.
3. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
4. Buat database dengan menjalankan file SQL struktur database dan data awal sesuai urutan pada folder database.
5. Atur koneksi database pada file `koneksi.php` sesuai konfigurasi MySQL di komputer masing-masing.
6. Pastikan database `toko_umkm` sudah terisi.
7. Buka browser dan akses `http://localhost/toko-umkm/`.

## Fitur

- Menampilkan katalog produk dari database MySQL.
- Menggunakan PDO untuk menghubungkan PHP dengan MySQL.
- Pencarian produk berdasarkan nama dan deskripsi.
- Filter produk berdasarkan kategori.
- Pengurutan produk berdasarkan harga termurah, termahal, dan nama A-Z.
- Menampilkan detail produk berdasarkan kode produk.
- Menampilkan maksimal 3 produk lain dalam kategori yang sama.
- Menampilkan informasi berat produk dalam gram.
- Menampilkan ringkasan jumlah produk dan total nilai stok per kategori.
- Menyediakan form pemesanan dan daftar pesanan.

## Struktur File

- `index.php` : Halaman utama katalog, pencarian, filter, dan pengurutan produk.
- `data.php` : Menyimpan pengaturan toko dan lokasi file data pesanan.
- `koneksi.php` : Mengatur koneksi database MySQL menggunakan PDO.
- `functions.php` : Menyimpan fungsi pengolahan data, pencarian, dan pengambilan produk dari database.
- `produk.php` : Menampilkan detail produk dan produk lain dalam kategori yang sama.
- `pesan.php` : Menampilkan form pemesanan.
- `daftar-pesanan.php` : Menampilkan daftar pesanan.
- `ringkasan.php` : Menampilkan ringkasan produk dan nilai stok berdasarkan kategori.
- `style.css` : Mengatur tampilan halaman website.
- `database/` : Menyimpan file SQL untuk struktur, data awal, dan latihan DML.
- `data/` : Menyimpan data pesanan dalam format JSON.

## Database

Nama database: `toko_umkm`

Tabel yang digunakan:
- `kategori` : Menyimpan data kategori produk.
- `produk` : Menyimpan data produk, harga, stok, deskripsi, dan berat.
- `pesanan` : Menyimpan data pesanan.

## Latihan Mandiri

1. Menambahkan kolom `berat_gram` pada tabel produk dan menampilkannya di halaman detail.
2. Membuat halaman `ringkasan.php` untuk menampilkan jumlah produk dan total nilai stok setiap kategori.
3. Menambahkan fitur pengurutan produk berdasarkan harga termurah, termahal, dan nama A-Z.
4. Menambahkan bagian produk lain dalam kategori yang sama pada halaman detail produk.
5. Menyimpan perubahan project ke repository GitHub.

## Teknologi

- PHP
- MySQL
- PDO
- HTML
- CSS
- Laragon
- phpMyAdmin
- Git dan GitHub