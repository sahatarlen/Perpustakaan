<?php 

if(!isset($_POST['btn-submit'])){
    header('location:../index.php');
}

$hp = $_POST['hp'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$id = $_POST['id'];

session_start();
if($nama == ''){
    $_SESSION['msg']['error_nama'] = "Data nama tidak boleh kosong";
}

if($hp == ''){
    $_SESSION['msg']['error_hp'] = "Data hp tidak boleh kosong";
}

if($alamat == ''){
    $_SESSION['msg']['error_alamat'] = "Data alamat tidak boleh kosong";
}

if(isset($_SESSION['msg']['error_nama']) || isset($_SESSION['msg']['error_alamat']) || isset($_SESSION['msg']['error_nama'])){
    header('location:../?page=penerbit_edit&id='.$id);
    exit();
}

include('../../assets/koneksi.php');
$query = "SELECT * FROM penerbit WHERE (nama='$nama' OR hp='$hp' OR alamat='$alamat') AND id != '$id'";
$q = mysqli_query($koneksi, $query);
if(mysqli_num_rows($q)!=0){
    $_SESSION['msg']['error_global'] = "Data tidak boleh sama, cek kembali hp dan nama";
    header('location:../?page=penerbit_edit&id='.$id);
    exit();
}

$query = "UPDATE penerbit SET nama='$nama' , hp='$hp' , alamat='$alamat' WHERE id='$id'";
mysqli_query($koneksi, $query);


$_SESSION['msg']['success_global'] = "Data Penerbit $nama berhasil di perbaharui";
header('location:../?page=semua_penerbit');


