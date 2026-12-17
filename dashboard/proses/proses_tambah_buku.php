<?php
include('../../assets/koneksi.php');
session_start();

// Pastikan id_transaksi ada
if (!isset($_POST['id_transaksi']) || empty($_POST['id_transaksi'])) {
    $_SESSION['msg']['error_global'] = "ID Transaksi tidak valid.";
    header("Location: ../index.php?page=daftar_peminjaman"); // Atau halaman lain yang sesuai
    exit();
}

$id_transaksi = $_POST['id_transaksi'];

// Pastikan isbn_buku ada
if (!isset($_POST['isbn_buku']) || empty($_POST['isbn_buku'])) {
    $_SESSION['msg']['error_global'] = "ISBN Buku tidak boleh kosong.";
    header("Location: ../index.php?page=detail_peminjaman&id_transaksi=$id_transaksi");
    exit();
}

$isbn_buku = $_POST['isbn_buku'];

// Validasi apakah buku sudah ada di transaksi
$query_check = "SELECT * FROM transaksi_buku WHERE id_transaksi = '$id_transaksi' AND isbn_buku = '$isbn_buku'";
$result_check = mysqli_query($koneksi, $query_check);

if (mysqli_num_rows($result_check) > 0) {
    $_SESSION['msg']['error_global'] = "Buku dengan ISBN '$isbn_buku' sudah ada dalam transaksi ini.";
    header("Location: ../index.php?page=detail_peminjaman&id_transaksi=$id_transaksi");
    exit();
}

// Validasi apakah ISBN buku ada di tabel buku (opsional, tapi disarankan)
$query_buku_exists = "SELECT isbn FROM buku WHERE isbn = '$isbn_buku'";
$result_buku_exists = mysqli_query($koneksi, $query_buku_exists);

if (mysqli_num_rows($result_buku_exists) == 0) {
    $_SESSION['msg']['error_global'] = "Buku dengan ISBN '$isbn_buku' tidak ditemukan.";
    header("Location: ../index.php?page=detail_peminjaman&id_transaksi=$id_transaksi");
    exit();
}

// Tambahkan buku ke transaksi_buku
$query_insert = "INSERT INTO transaksi_buku (id_transaksi, isbn_buku) VALUES ('$id_transaksi', '$isbn_buku')";
if (mysqli_query($koneksi, $query_insert)) {
    $_SESSION['msg']['success_global'] = "Buku dengan ISBN '$isbn_buku' berhasil ditambahkan ke transaksi.";
} else {
    $_SESSION['msg']['error_global'] = "Gagal menambahkan buku: " . mysqli_error($koneksi);
}

header("Location: ../index.php?page=detail_peminjaman&id_transaksi=$id_transaksi");
exit();
?>