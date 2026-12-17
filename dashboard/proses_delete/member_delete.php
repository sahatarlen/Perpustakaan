<?php
session_start();

$nik = $_REQUEST['nik'];
include('../../assets/koneksi.php');

// Ambil nama file foto berdasarkan nik
$query = "SELECT photo FROM member WHERE nik = '$nik'";
$result = mysqli_query($koneksi, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $photo = $row['photo'];

    $filePath = '../proses/file_gambar/' . $photo;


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


$query = "DELETE FROM member WHERE nik = '$nik'";
if (mysqli_query($koneksi, $query)) {
    $_SESSION['msg']['success_global'] .= " Data $nik berhasil dihapus.";
} else {
    $_SESSION['msg']['error_global'] = "Error menghapus data: " . mysqli_error($koneksi);
}


header('location:../?page=semua_member');
exit();