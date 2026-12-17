<?php 
session_start();
$kode = $_REQUEST['kode'];
include('../../assets/koneksi.php');
$query = "DELETE FROM penerbit WHERE kode='$kode'";
mysqli_query($koneksi, $query);
$_SESSION['msg']['success_global'] = "Data penerbit $kode berhasil di hapus";
header('location:../?page=semua_penerbit');
exit();