<?php
include('../../assets/koneksi.php');

// Pastikan koneksi database ($koneksi) sudah dibuat dan berfungsi dengan baik.

// Ambil judul dari URL (seharusnya 'nama' barang)
$judul = isset($_GET['nama']) ? $_GET['nama'] : ''; // Variabel ini sebenarnya berisi 'nama' barang, bukan 'judul'

// Periksa apakah nama barang tidak kosong
if (empty($judul)) { // Variabel $judul di sini sebenarnya nama barang
    echo "Nama barang tidak diberikan.";
    exit;
}

// Query untuk mendapatkan detail barang menggunakan prepared statement
// Ini adalah cara AMAN untuk mencegah SQL Injection
$query = "
    SELECT barang.*, kode_kategori AS kategori
    FROM barang
    LEFT JOIN kategori ON barang.kode_kategori = kategori.kode
    WHERE barang.nama = ?
";

// Persiapkan statement
if ($stmt = mysqli_prepare($koneksi, $query)) {
    // Bind parameter 'nama' ke placeholder (?)
    mysqli_stmt_bind_param($stmt, "s", $judul); // "s" menunjukkan tipe data string, variabel $judul masih berisi nama barang

    // Jalankan statement
    mysqli_stmt_execute($stmt);

    // Dapatkan hasilnya
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
    } else {
        echo "Barang tidak ditemukan.";
        exit;
    }

    // Tutup statement
    mysqli_stmt_close($stmt);
} else {
    echo "Gagal mempersiapkan query: " . mysqli_error($koneksi);
    exit;
}
?>

<style>
    /* --- Tema Gelap (Dark Mode) --- */
    body {
        background-color: #121212; /* Latar belakang halaman yang sangat gelap */
        color: #E0E0E0; /* Warna teks default terang */
        margin: 0; /* Menghilangkan margin default browser */
        padding: 0; /* Menghilangkan padding default browser */
    }

    /* Scoped container style */
    .transaction-detail-container {
        max-width: 700px;
        margin: 30px auto;
        padding: 25px;
        background: #1E1E1E; /* Latar belakang kontainer sedikit lebih terang dari body */
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4); /* Bayangan lebih gelap */
        border-radius: 8px;
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        color: #E0E0E0; /* Warna teks dalam kontainer */
    }

    .transaction-detail-container h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #90CAF9; /* Warna judul yang lebih terang dan kontras */
        font-weight: 700;
        border-bottom: 2px solid #3A3A3A; /* Border lebih gelap */
        padding-bottom: 10px;
    }

    .transaction-detail-container img {
        /* Mengatur lebar gambar agar 100% dari kolomnya,
           dan tinggi menyesuaikan untuk menjaga aspek rasio */
        width: 100%;
        height: auto;
        max-height: 400px; /* Batasi tinggi maksimum jika gambar aslinya sangat tinggi */
        object-fit: contain; /* Sesuaikan sesuai kebutuhan: 'cover' atau 'contain' */
        display: block; /* Menghilangkan spasi ekstra di bawah gambar */
        padding: 10px; /* Contoh: sedikit padding di sekitar gambar */
        border: 1px solid #3A3A3A; /* Border gambar disesuaikan dengan tema gelap */
    }

    .transaction-detail-container p {
        font-size: 1rem;
        margin-bottom: 10px;
    }

    .transaction-detail-container .books-list { /* Ini mungkin tidak terpakai jika Anda tidak menampilkan daftar buku */
        margin-top: 20px;
        padding-left: 20px;
    }

    .transaction-detail-container .books-list li { /* Ini mungkin tidak terpakai jika Anda tidak menampilkan daftar buku */
        padding: 8px 0;
        border-bottom: 1px solid #3A3A3A; /* Border disesuaikan */
    }

    .transaction-detail-container .books-list li:last-child { /* Ini mungkin tidak terpakai jika Anda tidak menampilkan daftar buku */
        border-bottom: none;
    }

    .transaction-detail-container .status-message { /* Ini mungkin tidak terpakai */
        margin-top: 20px;
        font-style: italic;
        font-weight: 600;
        color: #B0B0B0; /* Warna teks pesan status */
    }

    .transaction-detail-container .status-ongoing { /* Ini mungkin tidak terpakai */
        color: #FF7043; /* Warna peringatan yang lebih cerah untuk dark mode */
        font-weight: 700;
    }

    .transaction-detail-container .status-finished { /* Ini mungkin tidak terpakai */
        color: #B0B0B0; /* Warna teks muted untuk dark mode */
    }

    .transaction-detail-container form { /* Ini mungkin tidak terpakai */
        margin-top: 30px;
        border-top: 1px solid #3A3A3A; /* Border form lebih gelap */
        padding-top: 20px;
    }

    .transaction-detail-container label { /* Ini mungkin tidak terpakai */
        font-weight: 600;
        display: block;
        margin-bottom: 8px;
        color: #90CAF9; /* Warna label yang lebih terang */
    }

    .transaction-detail-container select,
    .transaction-detail-container button { /* Ini mungkin tidak terpakai */
        padding: 8px 12px;
        font-size: 1rem;
        border-radius: 4px;
        border: 1px solid #555; /* Border input/button lebih gelap */
    }

    .transaction-detail-container button { /* Ini mungkin tidak terpakai */
        margin-top: 10px;
        background-color: #90CAF9; /* Warna tombol yang lebih terang */
        color: #121212; /* Teks tombol gelap agar kontras */
        border: none;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .transaction-detail-container button:hover { /* Ini mungkin tidak terpakai */
        background-color: #64B5F6; /* Warna hover tombol yang lebih terang */
    }

    .message { /* Ini mungkin tidak terpakai */
        margin-top: 15px;
        font-weight: 600;
    }

    .message.error { /* Ini mungkin tidak terpakai */
        color: #FF7043; /* Warna error yang lebih cerah */
    }

    .message.success { /* Ini mungkin tidak terpakai */
        color: #81C784; /* Warna sukses yang lebih cerah */
    }
</style>

<div class="transaction-detail-container">
    <div class="container">
        <h2>Detail Barang: <?= htmlspecialchars($data['nama']) ?></h2>
        <div class="row">
            <div class="col-md-4">
                <img src="../proses/file_gambar_judul/<?= htmlspecialchars($data['sampul']) ?>" class="img-fluid" alt="Sampul Buku">
            </div>
            <div class="col-md-8">
                <p><strong>Nama:</strong> <?= htmlspecialchars($data['nama']) ?></p>
                <p><strong>Kategori:</strong> <?= htmlspecialchars($data['kategori']) ?></p>
                <p><strong>Stok:</strong> <?= htmlspecialchars($data['stok']) ?></p>
            </div>
        </div>
    </div>
</div>