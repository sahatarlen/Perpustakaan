<?php
session_start();

$judul = $_REQUEST['judul'];
include('../../assets/koneksi.php');

// Ambil nama file foto berdasarkan judul
$query = "SELECT * FROM buku WHERE judul = '$judul'";
$result = mysqli_query($koneksi, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $sampul = $row['sampul'];

    $filePath = '../proses/file_gambar_judul/' . $sampul;
    if (file_exists($filePath)) {
        if (unlink($filePath)) {
            $_SESSION['msg']['success_global'] = "File foto berhasil dihapus.";
        } else {
            $_SESSION['msg']['error_global'] = "File foto gagal dihapus.";
        }
    }
} else {
    $_SESSION['msg']['error_global'] = "Data tidak ditemukan atau tidak ada file foto.";
}


$query = "DELETE FROM buku WHERE judul = '$judul'";
if (mysqli_query($koneksi, $query)) {
    $_SESSION['msg']['success_global'] .= " Data $judul berhasil dihapus.";
} else {
    $_SESSION['msg']['error_global'] = "Error menghapus data: " . mysqli_error($koneksi);
}


header('location:../?page=semua_buku');
exit();
?>