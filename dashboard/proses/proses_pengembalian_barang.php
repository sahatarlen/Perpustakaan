<?php
if (!isset($_POST['btn-submit'])) {
    header('location:../index.php?page=dashboard');
    exit();
}

// Ambil nilai dari form
$nama = $_POST['nama'];
$tgl_pengembali = $_POST['tgl_pengembali'];

session_start();

// Validasi inputan
if (empty($nama)) {
    $_SESSION['msg']['error_nama'] = "Nama Peminjam tidak boleh kosong";
}
if (empty($tgl_pengembali)) {
    $_SESSION['msg']['error_tgl_pengembali'] = "Tanggal Pengembalian tidak boleh kosong";
}

// Jika ada error, redirect kembali ke halaman input
if (!empty($_SESSION['msg'])) {
    header('location:../?page=input_pengembalian');
    exit();
}

include('../../assets/koneksi.php');

// Query untuk cek data transaksi yang belum dikembalikan
$query_check = "SELECT id FROM transaksi_barang WHERE nama = '$nama' AND tgl_kembali IS NULL";
$result_check = mysqli_query($koneksi, $query_check);

if (mysqli_num_rows($result_check) > 0) {
    // Update baris yang sesuai
    $query_update = "UPDATE transaksi_barang 
                    SET tgl_kembali = '$tgl_pengembali' 
                    WHERE nama = '$nama' AND tgl_kembali IS NULL";
    
    if (mysqli_query($koneksi, $query_update)) {
        $_SESSION['msg']['success'] = "Pengembalian berhasil dicatat";
        header('location:../?page=semua_data_barang');
        exit();
    } else {
        $_SESSION['msg']['error_global'] = "Terjadi kesalahan saat memperbarui data: " . mysqli_error($koneksi);
    }
} else {
    $_SESSION['msg']['error_global'] = "Tidak ada transaksi yang belum dikembalikan untuk Nama ini";
}

header('location:../?page=semua_data');
exit();
?>