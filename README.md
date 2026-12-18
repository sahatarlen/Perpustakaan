# Aplikasi Perpustakaan

Aplikasi pengelolaan perpustakaan berbasis PHP dan MySQL untuk mendukung administrasi koleksi serta pencatatan peminjaman di Perpustakaan SDN 001 Teluk Makmur.

## Fitur Utama

### Autentikasi
- Login administrator menggunakan username dan password.
- Validasi formulir login beserta pesan kesalahan untuk username atau password yang kosong.
- Pembatasan akses halaman dashboard bagi pengguna yang belum login.

### Dashboard
- Menampilkan identitas dan jadwal operasional perpustakaan.
- Menampilkan koleksi buku dan barang beserta sampulnya.
- Menyediakan pencarian buku dan barang dari halaman dashboard.
- Menampilkan informasi detail buku atau barang yang dipilih.

### Pengelolaan Kategori
- Menambah, mengubah, dan menghapus kategori.
- Mengelompokkan koleksi buku dan barang berdasarkan kategori.

### Pengelolaan Penerbit
- Menambah, mengubah, dan menghapus data penerbit.
- Menyimpan nama, alamat, dan nomor telepon penerbit.

### Pengelolaan Buku
- Menambah data buku beserta ISBN, kategori, penerbit, judul, tahun terbit, stok, sampul, tanggal terbit, jumlah halaman, dan sinopsis.
- Mengubah dan menghapus data buku.
- Menampilkan daftar buku dalam tabel yang mendukung pencarian, pengurutan, dan pencetakan.

### Pengelolaan Barang
- Menambah, mengubah, dan menghapus data barang.
- Menyimpan nama, kategori, stok, dan gambar sampul barang.
- Menampilkan daftar barang beserta informasi detailnya.

### Peminjaman Buku
- Mencatat nama peminjam, tanggal peminjaman, dan tanggal pengembalian.
- Memilih buku yang dipinjam dalam satu transaksi.
- Menampilkan daftar dan detail riwayat peminjaman buku.
- Menyediakan pencatatan pengembalian serta laporan peminjaman berdasarkan bulan.

### Peminjaman Barang
- Mencatat nama peminjam, tanggal peminjaman, tanggal pengembalian, dan barang yang dipinjam.
- Menampilkan daftar serta detail transaksi peminjaman barang.
- Menyediakan pencatatan pengembalian barang.

### Halaman Publik
- Menampilkan daftar buku dan barang tanpa perlu login.
- Menyediakan fitur pencarian berdasarkan judul buku atau nama barang.
- Menampilkan detail buku dan barang beserta informasi yang tersedia.
- Menghubungkan pengguna publik ke halaman login administrator.

## Teknologi
- PHP
- MySQL/MariaDB
- HTML, CSS, dan JavaScript
- Bootstrap dan Corona Admin
- DataTables

<h2>Tampilan Public Page</h2>
<img src="assets/images/public.png">

<h2>Tampilan Dashboard</h2>
<img src="assets/images/dashboard.png">