<?php 
session_start();
$kode = $_REQUEST['kode'];
include('../../assets/koneksi.php');
$query = "DELETE FROM kategori WHERE kode='$kode'";
mysqli_query($koneksi, $query);
$_SESSION['msg']['success_global'] = "Data kategori $nama berhasil di hapus";
header('location:../?page=semua_kategori');
exit();