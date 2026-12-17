<?php
session_start();

$nama = $_REQUEST['nama'];
include('../../assets/koneksi.php');

// Ambil nama file foto berdasarkan nama
$query = "SELECT * FROM barang WHERE nama = '$nama'";
$result = mysqli_query($koneksi, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $sampul = $row['sampul'];

    $filePath = '../proses/file_gambar_nama/' . $sampul;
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


$query = "DELETE FROM barang WHERE nama = '$nama'";
if (mysqli_query($koneksi, $query)) {
    $_SESSION['msg']['success_global'] .= " Data $nama berhasil dihapus.";
} else {
    $_SESSION['msg']['error_global'] = "Error menghapus data: " . mysqli_error($koneksi);
}


header('location:../?page=semua_barang');
exit();
?>