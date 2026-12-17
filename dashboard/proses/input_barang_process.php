<?php
session_start(); // Start the session at the top

if (!isset($_POST['btn-submit'])) {
    header('location:../index.php');
    exit();
}

// Retrieve form data
$nama = $_POST['nama'];
$kode_kategori = $_POST['kode_kategori'];
$sampul = $_FILES['sampul'];
$stok = $_POST['stok'];

// Validate input
$errors = [];
if (empty($nama)) $errors['error_nama'] = "Nama tidak boleh kosong";
if (empty($kode_kategori)) $errors['error_kode_kategori'] = "Kategori tidak boleh kosong";
if (empty($stok) || !is_numeric($stok)) $errors['error_stok'] = "Stok tidak boleh kosong dan harus angka";
if ($sampul['error'] === UPLOAD_ERR_NO_FILE) $errors['error_sampul'] = "Sampul tidak boleh kosong";

// If there are errors, store them in session and redirect
if (!empty($errors)) {
    $_SESSION['msg'] = $errors; // Store all errors in session
    header('location:../?page=input_barang');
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
        $_SESSION['msg']['error_sampul'] = "Format sampul tidak valid. Hanya JPG, JPEG, dan PNG yang diperbolehkan.";
        header('location:../?page=input_barang');
        exit();
    } elseif ($filesize > 2000000) { // Batas ukuran file 2MB (disesuaikan)
        $_SESSION['msg']['error_sampul'] = "Ukuran sampul terlalu besar. Maksimal 2MB.";
        header('location:../?page=input_barang');
        exit();
    } else {
        $newsampulname = uniqid() . '.' . $sampulformat;
        $destination = 'file_gambar_judul/' . $newsampulname; // Pastikan path ini benar

        if (move_uploaded_file($tmpname, $destination)) {
            $query = "INSERT INTO barang (nama, kode_kategori, sampul, stok)
                      VALUES ('$nama', '$kode_kategori', '$newsampulname', '$stok')";
            if (mysqli_query($koneksi, $query)) {
                $_SESSION['msg']['success_global'] = "Data '$nama' berhasil ditambahkan.";
                header('location:../?page=semua_barang');
                exit();
            } else {
                $_SESSION['msg']['error_global'] = "Terjadi kesalahan saat menyimpan data ke database: " . mysqli_error($koneksi);
                header('location:../?page=input_barang');
                exit();
            }
        } else {
            $_SESSION['msg']['error_sampul'] = "Gagal mengupload file sampul.";
            header('location:../?page=input_barang');
            exit();
        }
    }
} else {
    // Handle kasus jika tidak ada file yang diupload (seharusnya sudah divalidasi di atas)
    if ($sampul['error'] !== UPLOAD_ERR_NO_FILE) {
        $_SESSION['msg']['error_sampul'] = "Terjadi kesalahan saat mengupload sampul: " . $sampul['error'];
        header('location:../?page=input_barang');
        exit();
    }
    // Jika tidak ada file yang diupload dan tidak ada error lain,
    // validasi di atas seharusnya sudah menangkapnya.
}

// Tutup koneksi (disarankan setelah selesai digunakan, meskipun script akan berakhir)
mysqli_close($koneksi);
?>