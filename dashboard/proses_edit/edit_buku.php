<?php
if (!isset($_POST['btn-submit'])) {
    header('location:../index.php');
}

session_start();
include('../../assets/koneksi.php');

// Ambil data dari form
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

// Validasi input
$errors = [];
if (empty($isbn)) $errors['error_isbn'] = "ISBN tidak boleh kosong";
if (empty($judul)) $errors['error_judul'] = "Judul tidak boleh kosong";
if (empty($tahun)) $errors['error_tahun'] = "Tahun tidak boleh kosong";
if (empty($stok) || !is_numeric($stok)) $errors['error_stok'] = "Stok harus angka dan tidak boleh kosong";
if (empty($tgl_terbit)) $errors['error_tgl_terbit'] = "Tanggal terbit tidak boleh kosong";
if (empty($sinopsis)) $errors['error_sinopsis'] = "Sinopsis tidak boleh kosong";
if (empty($halaman) || !is_numeric($halaman)) $errors['error_halaman'] = "Halaman harus angka dan tidak boleh kosong";

// Jika ada error, kembali ke halaman edit buku
if (!empty($errors)) {
    $_SESSION['msg'] = $errors;
    header('location:../?page=edit_buku&judul=' . urlencode($judul));
    exit();
}

// Proses upload file sampul
$upload_dir = '../proses/file_gambar_judul/';

// Pastikan direktori upload ada
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true); // Buat direktori jika tidak ada
}

if ($_FILES['sampul']['error'] === UPLOAD_ERR_NO_FILE) {
    // Jika tidak ada file yang diunggah, gunakan sampul lama
    $query = "SELECT sampul FROM buku WHERE judul='$judul'";
    $result = mysqli_query($koneksi, $query);
    $row = mysqli_fetch_assoc($result);
    $sampul = $row['sampul'];
} else {
    // Proses file sampul baru
    $sampul_name = $_FILES['sampul']['name'];
    $sampul_tmp = $_FILES['sampul']['tmp_name'];
    $sampul_ext = strtolower(pathinfo($sampul_name, PATHINFO_EXTENSION)); // Ambil ekstensi file
    $allowed_ext = ['jpg', 'jpeg', 'png']; // Ekstensi yang diizinkan

    // Validasi ekstensi file
    if (!in_array($sampul_ext, $allowed_ext)) {
        $_SESSION['msg']['error_sampul'] = "Jenis file tidak diizinkan. Hanya JPG, JPEG, dan PNG yang diperbolehkan.";
        header('location:../?page=edit_buku&judul=' . urlencode($judul));
        exit();
    }
    //Validasi ukuran file.
    $maxFileSize = 2 * 1024 * 1024; // 2MB
    if ($_FILES['sampul']['size'] > $maxFileSize) {
        $_SESSION['msg']['error_sampul'] = "Ukuran file terlalu besar. Maksimal 2MB.";
        header('location:../?page=edit_buku&judul=' . urlencode($judul));
        exit();
    }

    $sampul_new_name = uniqid() . '.' . $sampul_ext; // Nama file unik

    if (!move_uploaded_file($sampul_tmp, $upload_dir . $sampul_new_name)) {
        $_SESSION['msg']['error_sampul'] = "Gagal mengunggah sampul.";
        header('location:../?page=edit_buku&judul=' . urlencode($judul));
        exit();
    }

    // Hapus sampul lama jika ada
    $query = "SELECT sampul FROM buku WHERE judul='$judul'";
    $result = mysqli_query($koneksi, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $old_sampul = $row['sampul'];
        $old_sampul_path = $upload_dir . $old_sampul;
        if (file_exists($old_sampul_path)) {
            unlink($old_sampul_path);
        }
    }
    $sampul = $sampul_new_name;
}

// Query update data buku
$query_update = "UPDATE buku
                    SET isbn='$isbn',
                        kode_kategori='$kode_kategori',
                        sampul='$sampul',
                        id_penerbit='$id_penerbit',
                        stok='$stok',
                        tahun='$tahun',
                        halaman='$halaman',
                        sinopsis='$sinopsis',
                        tgl_terbit='$tgl_terbit'
                    WHERE judul='$judul'";

if (mysqli_query($koneksi, $query_update)) {
    $_SESSION['msg']['success_global'] = "Data $judul berhasil diperbarui.";
} else {
    $_SESSION['msg']['error_global'] = "Gagal memperbarui data: " . mysqli_error($koneksi);
}

header('location:../?page=semua_buku');
exit();
?>