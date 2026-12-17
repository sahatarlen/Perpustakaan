<?php
session_start();
$id = $_REQUEST['id'];
include('../../assets/koneksi.php');
$query = "DELETE FROM penerbit WHERE id='$id'";
mysqli_query($koneksi, $query);
$_SESSION['msg'] ['success_global'] = "Data penerbit $nama berhasil di hapus";
header('location:../?page=semua_penerbit');
exit();