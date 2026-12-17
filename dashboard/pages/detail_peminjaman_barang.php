<?php
include('../assets/koneksi.php');

$id_transaksi = $_GET['id_transaksi'] ?? null;
if (!$id_transaksi) {
    die('ID transaksi tidak diberikan.');
}

$add_barang_error = '';
$add_barang_success = '';

// Proses tambah barang ke transaksi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kode_barang'])) {
    $nama_barang = $_POST['kode_barang'];

    // Cek apakah barang sudah ada di transaksi
    $stmt_check = $koneksi->prepare("SELECT COUNT(*) FROM transaksi_barang_2 WHERE id_transaksi = ? AND nama = ?");
    $stmt_check->bind_param("is", $id_transaksi, $nama_barang);
    $stmt_check->execute();
    $stmt_check->bind_result($count);
    $stmt_check->fetch();
    $stmt_check->close();

    if ($count > 0) {
        $add_barang_error = 'Barang sudah ada dalam transaksi.';
    } else {
        // Cek stok barang tersedia
        $stmt_stok = $koneksi->prepare("SELECT stok FROM barang WHERE nama = ?");
        $stmt_stok->bind_param("s", $nama_barang);
        $stmt_stok->execute();
        $stmt_stok->bind_result($stok);
        $stmt_stok->fetch();
        $stmt_stok->close();

        if ($stok > 0) {
            // Insert barang ke transaksi
            $stmt_insert = $koneksi->prepare("INSERT INTO transaksi_barang_2 (id_transaksi, nama) VALUES (?, ?)");
            $stmt_insert->bind_param("is", $id_transaksi, $nama_barang);
            
            if ($stmt_insert->execute()) {
                // Kurangi stok
                $stmt_update = $koneksi->prepare("UPDATE barang SET stok = stok - 1 WHERE nama = ?");
                $stmt_update->bind_param("s", $nama_barang);
                $stmt_update->execute();
                $stmt_update->close();
                
                $add_barang_success = 'Barang berhasil ditambahkan.';
            } else {
                $add_barang_error = 'Gagal menambahkan barang.';
            }
            $stmt_insert->close();
        } else {
            $add_barang_error = 'Stok barang tidak tersedia.';
        }
    }
}

// Ambil data transaksi
$query_transaksi = "SELECT * FROM transaksi_barang WHERE id = ?";
$stmt_transaksi = $koneksi->prepare($query_transaksi);
$stmt_transaksi->bind_param("i", $id_transaksi);
$stmt_transaksi->execute();
$result_transaksi = $stmt_transaksi->get_result();
$transaksi = $result_transaksi->fetch_assoc();
$stmt_transaksi->close();

if (!$transaksi) {
    die('Transaksi tidak ditemukan.');
}

// Ambil data barang yang sudah dipinjam
$stmt_barang = $koneksi->prepare("
    SELECT tb2.nama, b.kode_kategori, b.nama 
    FROM transaksi_barang_2 tb2
    LEFT JOIN barang b ON tb2.nama = b.nama
    WHERE tb2.id_transaksi = ?
");
$stmt_barang->bind_param("i", $id_transaksi);
$stmt_barang->execute();
$result_barang = $stmt_barang->get_result();

// Ambil daftar barang yang tersedia (stok > 0)
$stmt_available_items = $koneksi->prepare("
    SELECT nama, kode_kategori FROM barang
    WHERE stok > 0 AND nama NOT IN (
        SELECT nama FROM transaksi_barang_2 WHERE id_transaksi = ?
    )
    ORDER BY nama ASC
");
$stmt_available_items->bind_param("i", $id_transaksi);
$stmt_available_items->execute();
$result_available_items = $stmt_available_items->get_result();
?>
<style>
    /* Scoped container style */
    .transaction-detail-container {
        max-width: 700px;
        margin: 30px auto;
        padding: 25px;
        background: #fff;
        box-shadow: 0 2px 6px rgb(0 0 0 / 0.15);
        border-radius: 8px;
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        color: #333;
    }
    .transaction-detail-container h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #004085;
        font-weight: 700;
        border-bottom: 2px solid #cce5ff;
        padding-bottom: 10px;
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
        border-bottom: 1px solid #eee;
    }
    .transaction-detail-container .books-list li:last-child {
        border-bottom: none;
    }
    .transaction-detail-container .status-message {
        margin-top: 20px;
        font-style: italic;
        font-weight: 600;
        color: #888;
    }
    .transaction-detail-container .status-ongoing {
        color: #d9534f; /* Bootstrap danger red-ish */
        font-weight: 700;
    }
    .transaction-detail-container .status-finished {
        color: #5a6268; /* muted text */
    }
    .transaction-detail-container form {
        margin-top: 30px;
        border-top: 1px solid #ddd;
        padding-top: 20px;
    }
    .transaction-detail-container label {
        font-weight: 600;
        display: block;
        margin-bottom: 8px;
        color: #004085;
    }
    .transaction-detail-container select, 
    .transaction-detail-container button {
        padding: 8px 12px;
        font-size: 1rem;
        border-radius: 4px;
        border: 1px solid #ccc;
    }
    .transaction-detail-container button {
        margin-top: 10px;
        background-color: #004085;
        color: white;
        border: none;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }
    .transaction-detail-container button:hover {
        background-color: #003366;
    }
    .message {
        margin-top: 15px;
        font-weight: 600;
    }
    .message.error {
        color: #d9534f;
    }
    .message.success {
        color: #28a745;
    }
</style>
<!-- Tampilan HTML (Sesuaikan dengan barang) -->
<div class="transaction-detail-container">
    <h2>Detail Peminjaman Barang</h2>
    <p><strong>Peminjam:</strong> <?= htmlspecialchars($transaksi['nama']) ?></p>
    <p><strong>Tanggal Pinjam:</strong> <?= htmlspecialchars($transaksi['tgl_pinjam']) ?></p>
    <p><strong>Tanggal Kembali:</strong> <?= htmlspecialchars($transaksi['tgl_kembali'] ?? 'Belum Dikembalikan') ?></p>

    <h4>Barang yang Dipinjam:</h4>
    <ul class="books-list">
        <?php while ($barang = $result_barang->fetch_assoc()): ?>
            <li>
                <?= htmlspecialchars($barang['nama']) ?> 
                (Kode: <?= htmlspecialchars($barang['kode_kategori']) ?>)
            </li>
        <?php endwhile; ?>
    </ul>

    <?php if (is_null($transaksi['tgl_kembali'])): ?>
        <p class="status-message status-ongoing">Peminjaman aktif, bisa menambah barang.</p>

        <form method="post" action="">
            <label for="kode_barang">Tambah Barang:</label>
            <select name="kode_barang" id="kode_barang" required>
                <option value="">-- Pilih Barang --</option>
                <?php while ($item = $result_available_items->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($item['nama']) ?>">
                        <?= htmlspecialchars($item['nama']) ?> (Kode: <?= htmlspecialchars($item['kode_kategori']) ?>)
                    </option>
                <?php endwhile; ?>
            </select>
            <button type="submit">Tambah Barang</button>
            <a href="index.php?page=semua_data_barang" class="btn-cancel" style="margin-left:10px; padding:8px 12px; background:#dc3545; color:#fff; border-radius:4px; text-decoration:none; border:none; display:inline-block;">Cancel</a>
        </form>

        <?php if ($add_barang_error): ?>
            <p class="message error"><?= htmlspecialchars($add_barang_error) ?></p>
        <?php elseif ($add_barang_success): ?>
            <p class="message success"><?= htmlspecialchars($add_barang_success) ?></p>
            <script>
                setTimeout(() => window.location.reload(), 1500);
            </script>
        <?php endif; ?>

    <?php else: ?>
        <p class="status-message status-finished">Peminjaman sudah selesai.</p>
        <a href="index.php?page=semua_data_barang" class="btn-cancel" style="margin-top:15px; padding:8px 12px; background:#dc3545; color:#fff; border-radius:4px; text-decoration:none; border:none; display:inline-block;">Kembali ke Daftar Peminjaman Barang</a>
    <?php endif; ?>
</div>