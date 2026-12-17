<?php

if(!isset($_POST['btn-submit'])){
    header('location:../index.php');
    exit(); // Penting untuk menghentikan eksekusi skrip setelah melakukan redirect
}

$hp = $_POST['hp'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];

session_start();
if($hp == ''){
    $_SESSION['msg']['error_hp'] = "Data hp tidak boleh kosong";
}

if($nama == ''){
    $_SESSION['msg']['error_nama'] = "Data nama tidak boleh kosong";
}

if($alamat == ''){
    $_SESSION['msg']['error_alamat'] = "Data alamat tidak boleh kosong";
}

if(isset($_SESSION['msg']['error_hp']) || isset($_SESSION['msg']['error_nama']) || isset($_SESSION['msg']['error_alamat'])){
    header('location:../?page=input_penerbit');
    exit(); // Penting untuk menghentikan eksekusi skrip setelah melakukan redirect
}

include('../../assets/koneksi.php');
$query = "SELECT * FROM penerbit WHERE nama='$nama' OR alamat='$alamat' OR hp='$hp' ";
$q = mysqli_query($koneksi, $query);
if(mysqli_num_rows($q)!=0){
    $_SESSION['msg']['error_global'] = "Data tidak boleh sama, cek kembali hp, nama, dan alamat";
    header('location:../?page=input_penerbit');
    exit(); // Penting untuk menghentikan eksekusi skrip setelah melakukan redirect
}

$query = "INSERT INTO penerbit VALUES(NULL,'$nama','$alamat','$hp')";
if(mysqli_query($koneksi, $query)){
    $_SESSION['msg']['success_global'] = "Data penerbit $nama berhasil ditambahkan";
    header('location:../?page=semua_penerbit'); // Ubah redirect ke semua_penerbit
    exit(); // Penting untuk menghentikan eksekusi skrip setelah melakukan redirect
} else {
    // Tambahkan penanganan error jika query gagal
    $_SESSION['msg']['error_global'] = "Terjadi kesalahan saat menambahkan data penerbit.";
    header('location:../?page=input_penerbit');
    exit();
}
?>