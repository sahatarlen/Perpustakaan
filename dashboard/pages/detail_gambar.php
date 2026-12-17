<?php
include('../../assets/koneksi.php');

// Ambil ISBN dari URL
$judul = isset($_GET['judul']) ? $_GET['judul'] : '';

// Query untuk mendapatkan detail buku
// PENTING: Query ini masih rentan SQL Injection karena $judul langsung dimasukkan.
// Sebaiknya gunakan prepared statements seperti pada contoh sebelumnya untuk keamanan.
$query = "
    SELECT buku.*, kode_kategori AS kategori
    FROM buku
    LEFT JOIN kategori ON buku.kode_kategori = kategori.kode
    WHERE buku.judul = '$judul'
";
$result = mysqli_query($koneksi, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_assoc($result);
} else {
    echo "Buku tidak ditemukan.";
    exit;
}
?>

<style>
    /* --- Perubahan untuk Tema Gelap (Dark Mode) --- */
    body {
        background-color: #121212; /* Latar belakang halaman yang sangat gelap */
        color: #E0E0E0; /* Warna teks default terang */
        margin: 0;
        padding: 0;
    }

    .transaction-detail-container {
        background: #1E1E1E; /* Latar belakang kontainer sedikit lebih terang dari body */
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4); /* Bayangan lebih gelap */
        color: #E0E0E0; /* Warna teks dalam kontainer */
        max-width: 700px;
        margin: 30px auto;
        padding: 25px;
        border-radius: 8px;
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    .transaction-detail-container h2 {
        color: #90CAF9; /* Warna judul yang lebih terang dan kontras */
        border-bottom: 2px solid #3A3A3A; /* Border lebih gelap */
        text-align: center;
        margin-bottom: 25px;
        font-weight: 700;
        padding-bottom: 10px;
    }

    .transaction-detail-container img {
        width: 100%;
        height: auto;
        max-height: 400px;
        object-fit: contain;
        display: block;
        padding: 10px;
        border: 1px solid #3A3A3A; /* Border gambar disesuaikan */
    }

    .transaction-detail-container p {
        font-size: 1rem;
        margin-bottom: 10px;
    }

    .transaction-detail-container .books-list {
        margin-top: 20px;
        padding-left: 20px;
    }

    .transaction-detail-container .books-list li {
        padding: 8px 0;
        border-bottom: 1px solid #3A3A3A; /* Border pemisah item daftar */
    }

    .transaction-detail-container .books-list li:last-child {
        border-bottom: none;
    }

    .transaction-detail-container .status-message {
        margin-top: 20px;
        font-style: italic;
        font-weight: 600;
        color: #B0B0B0; /* Warna teks pesan status */
    }

    .transaction-detail-container .status-ongoing {
        color: #FF7043; /* Warna peringatan yang lebih cerah untuk dark mode */
        font-weight: 700;
    }

    .transaction-detail-container .status-finished {
        color: #B0B0B0; /* Warna teks muted untuk dark mode */
    }

    .transaction-detail-container form {
        margin-top: 30px;
        border-top: 1px solid #3A3A3A; /* Border form lebih gelap */
        padding-top: 20px;
    }

    .transaction-detail-container label {
        font-weight: 600;
        display: block;
        margin-bottom: 8px;
        color: #90CAF9; /* Warna label yang lebih terang */
    }

    .transaction-detail-container select,
    .transaction-detail-container button {
        padding: 8px 12px;
        font-size: 1rem;
        border-radius: 4px;
        border: 1px solid #555; /* Border input/button lebih gelap */
    }

    .transaction-detail-container button {
        margin-top: 10px;
        background-color: #90CAF9; /* Warna tombol yang lebih terang */
        color: #121212; /* Teks tombol gelap agar kontras */
        border: none;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .transaction-detail-container button:hover {
        background-color: #64B5F6; /* Warna hover tombol yang lebih terang */
    }

    .message {
        margin-top: 15px;
        font-weight: 600;
    }

    .message.error {
        color: #FF7043; /* Warna error yang lebih cerah */
    }

    .message.success {
        color: #81C784; /* Warna sukses yang lebih cerah */
    }
</style>
<body>

<div class="transaction-detail-container">
    <div class="container">
        <h2>Detail Buku: <?= htmlspecialchars($data['judul']) ?></h2>
        <div class="row">
            <div class="col-md-8">
                <img src="../proses/file_gambar_judul/<?= htmlspecialchars($data['sampul']) ?>" class="img-fluid" alt="Sampul Buku">
            </div>
            <div class="col-md-8">
                <p><strong>Judul:</strong> <?= htmlspecialchars($data['judul']) ?></p>
                <p><strong>Penerbit:</strong> <?= htmlspecialchars($data['id_penerbit']) ?></p>
                <p><strong>Kategori:</strong> <?= htmlspecialchars($data['kategori']) ?></p>
                <p><strong>Tahun Terbit:</strong> <?= htmlspecialchars($data['tahun']) ?></p>
                <p><strong>Deskripsi:</strong> <?= htmlspecialchars($data['sinopsis']) ?></p>
                <p><strong>ISBN:</strong> <?= htmlspecialchars($data['isbn']) ?></p>
            </div>
        </div>
    </div>
</div>

</body>
</html>