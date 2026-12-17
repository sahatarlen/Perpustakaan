<?php
session_start(); // Start the session at the top

if (!isset($_POST['btn-submit'])) {
    header('location:../index.php');
    exit();
}

// Retrieve form data
$isbn = $_POST['isbn'];
$judul = $_POST['judul'];
$kode_kategori = $_POST['kode_kategori'];
$id_penerbit = $_POST['id_penerbit'];
$stok = $_POST['stok'];
$sampul = $_FILES['sampul'];
$tgl_terbit = $_POST['tgl_terbit'];
$tahun = $_POST['tahun'];
$halaman = $_POST['halaman'];
$sinopsis = $_POST['sinopsis'];

// Validate input
$errors = [];
if (empty($isbn)) $errors['error_isbn'] = "ISBN tidak boleh kosong";
if (empty($judul)) $errors['error_judul'] = "Judul tidak boleh kosong";
if (empty($tahun)) $errors['error_tahun'] = "Tahun tidak boleh kosong";
if (empty($stok) || !is_numeric($stok)) $errors['error_stok'] = "Stok tidak boleh kosong dan harus angka";
if (empty($tgl_terbit)) $errors['error_tgl_terbit'] = "Tanggal terbit tidak boleh kosong";
if (empty($sinopsis)) $errors['error_sinopsis'] = "Sinopsis tidak boleh kosong";
if (empty($halaman) || !is_numeric($halaman)) $errors['error_halaman'] = "Halaman tidak boleh kosong dan harus angka";
if ($sampul['error'] === UPLOAD_ERR_NO_FILE) $errors['error_sampul'] = "Sampul tidak boleh kosong";

// If there are errors, store them in session and redirect
if (!empty($errors)) {
    $_SESSION['msg'] = $errors; // Store all errors in session
    header('location:../?page=input_buku');
    exit();
}

include('../../assets/koneksi.php');

// Process file upload
if ($sampul['error'] === UPLOAD_ERR_OK) {
    $filejudul = $sampul['name'];
    $filesize = $sampul['size'];
    $tmpname = $sampul['tmp_name'];

    $validformat = ['jpg', 'jpeg', 'png'];
    $sampulformat = strtolower(pathinfo($filejudul, PATHINFO_EXTENSION));

    if (!in_array($sampulformat, $validformat)) {
        $_SESSION['msg']['error_sampul'] = "Format sampul tidak valid";
        header('location:../?page=input_buku');
        exit();
    } elseif ($filesize > 10000000) {
        $_SESSION['msg']['error_sampul'] = "Ukuran sampul terlalu besar";
        header('location:../?page=input_buku');
        exit();
    } else {
        $newsampulname = uniqid() . '.' . $sampulformat;
        $destination = 'file_gambar_judul/' . $newsampulname; // Pastikan baris ini benar

        if (move_uploaded_file($tmpname, $destination)) {
            $query = "INSERT INTO buku (isbn, judul, kode_kategori, id_penerbit, tahun, stok, tgl_terbit, halaman, sinopsis, sampul)
                      VALUES ('$isbn', '$judul', '$kode_kategori', '$id_penerbit', '$tahun', '$stok', '$tgl_terbit', '$halaman', '$sinopsis', '$newsampulname')";
            if (mysqli_query($koneksi, $query)) {
                $_SESSION['msg']['success_global'] = "Data $judul berhasil ditambahkan";
                header('location:../?page=semua_buku');
                exit();
            } else {
                $_SESSION['msg']['error_global'] = "Error MySQL: " . mysqli_error($koneksi);
                header('location:../?page=input_buku');
                exit();
            }
        } else {
            $_SESSION['msg']['error_sampul'] = "Gagal upload sampul";
            header('location:../?page=input_buku');
            exit();
        }
    }
} else {
    $_SESSION['msg']['error_sampul'] = "Error saat upload sampul: " . $sampul['error'];
    header('location:../?page=input_buku');
    exit();
}

