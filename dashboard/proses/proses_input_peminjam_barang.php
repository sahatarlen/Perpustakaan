<?php
if (!isset($_POST['btn-submit'])) {
    header('location:../index.php');
    exit();
}

// Ambil nilai dari form
$nama = $_POST['nama'];
$barang = $_POST['barang'];
$tgl_pinjam = $_POST['tgl_pinjam'];
$tgl_kembali = $_POST['tg_kembali'] ?? null;

session_start();

if (!isset($_POST['btn-submit'])) {
    header('location:../index.php?page=dashboard');
    exit();
}

// Validasi inputan
if (empty($nama)) {
    $_SESSION['msg']['error_nama'] = "Nama Peminjam tidak boleh kosong";
}
if (empty($tgl_pinjam)) {
    $_SESSION['msg']['error_tgl_pinjam'] = "Tanggal Pinjam tidak boleh kosong";
}
// Jika ada error, redirect kembali ke halaman input
if (!empty($_SESSION['msg'])) {
    header('location:../?page=input_peminjaman');
    exit();
}

include('../../assets/koneksi.php');
// Cek apakah NIK masih memiliki peminjaman yang belum dikembalikan
$query_check = "SELECT * FROM transaksi_barang WHERE nama = '$nama' AND tgl_kembali IS NULL";
$result_check = mysqli_query($koneksi, $query_check);

// Jika NIK belum mengembalikan buku, batalkan peminjaman baru
if (mysqli_num_rows($result_check) > 0) {
    $_SESSION['msg']['error_nik'] = "Si $nama masih memiliki peminjaman yang belum dikembalikan. Peminjaman baru tidak dapat dilakukan.";
    header('location:../?page=input_peminjaman');
    exit();
}
// Masukkan data ke tabel `transaksi`
$query_transaksi = "INSERT INTO transaksi_barang (nama, tgl_pinjam, tgl_kembali)
                          VALUES (?, ?, NULL)";
$stmt_transaksi = $koneksi->prepare($query_transaksi);
$stmt_transaksi->bind_param("ss", $nama, $tgl_pinjam);

if ($stmt_transaksi->execute()) {
    // Ambil ID terakhir dari tabel `transaksi`
    $last_id = $koneksi->insert_id;

    // Masukkan data ke tabel `transaksi_buku` menggunakan ID terakhir
    $query_transaksi_buku = "INSERT INTO transaksi_barang_2 (id_transaksi, nama)
                                  VALUES (?, ?)";
    $stmt_transaksi_buku = $koneksi->prepare($query_transaksi_buku);
    $stmt_transaksi_buku->bind_param("is", $last_id, $barang);

    if ($stmt_transaksi_buku->execute()) {
        // Atur pesan sukses
        $_SESSION['msg']['success'] = "Data peminjaman berhasil ditambahkan.";
        header('location:../?page=semua_data_barang');
        exit();
    } else {
        // Atur pesan error spesifik untuk kegagalan transaksi_buku
        $_SESSION['msg']['error_global'] = "Gagal menambahkan ke transaksi_buku: " . $stmt_transaksi_buku->error;
        header('location:../?page=input_peminjaman_barang');
        exit();
    }
} else {
    // Atur pesan error spesifik untuk kegagalan transaksi
    $_SESSION['msg']['error_global'] = "Gagal menambahkan ke transaksi: " . $stmt_transaksi->error;
    header('location:../?page=input_peminjaman_barang');
    exit();
}

// Hapus baris ini karena pesan error global sudah ditangani di dalam blok else
// $_SESSION['msg']['error_global'] = "Terjadi kesalahan saat menambahkan data: " . mysqli_error($koneksi);
// header('location:../?page=semua_data'); // Anda melakukan redirect di atas
// exit();
?>