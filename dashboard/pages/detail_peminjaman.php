<?php
include('../assets/koneksi.php');

$id_transaksi = $_GET['id_transaksi'] ?? null;

if (!$id_transaksi) {
    die('ID transaksi tidak diberikan.');
}

// Process form submission for adding a book
$add_book_error = '';
$add_book_success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['isbn_buku'])) {
    $isbn_buku = $_POST['isbn_buku'];

    // Check if the book is already added in this transaction
    $stmt_check = $koneksi->prepare("SELECT COUNT(*) FROM transaksi_buku WHERE id_transaksi = ? AND isbn_buku = ?");
    $stmt_check->bind_param("ss", $id_transaksi, $isbn_buku);
    $stmt_check->execute();
    $stmt_check->bind_result($count);
    $stmt_check->fetch();
    $stmt_check->close();

    if ($count > 0) {
        $add_book_error = 'Buku sudah ada dalam transaksi.';
    } else {
        // Insert the book to transaksi_buku
        $stmt_insert = $koneksi->prepare("INSERT INTO transaksi_buku (id_transaksi, isbn_buku) VALUES (?, ?)");
        $stmt_insert->bind_param("ss", $id_transaksi, $isbn_buku);
        if ($stmt_insert->execute()) {
            $add_book_success = 'Buku berhasil ditambahkan.';
        } else {
            $add_book_error = 'Gagal menambahkan buku.';
        }
        $stmt_insert->close();
    }
}

// Ambil data transaksi
$query_transaksi = "SELECT * FROM transaksi WHERE id = ?";
$stmt_transaksi = $koneksi->prepare($query_transaksi);
$stmt_transaksi->bind_param("s", $id_transaksi);
$stmt_transaksi->execute();
$result_transaksi = $stmt_transaksi->get_result();
$transaksi = $result_transaksi->fetch_assoc();
$stmt_transaksi->close();

if (!$transaksi) {
    die('Transaksi tidak ditemukan.');
}

// Ambil data buku dalam transaksi
$stmt_buku = $koneksi->prepare("
    SELECT tb.isbn_buku, b.judul 
    FROM transaksi_buku tb
    JOIN buku b ON tb.isbn_buku = b.isbn
    WHERE tb.id_transaksi = ?");
$stmt_buku->bind_param("s", $id_transaksi);
$stmt_buku->execute();
$result_buku = $stmt_buku->get_result();

// Ambil daftar buku yang belum ada di transaksi (untuk dropdown)
$stmt_available_books = $koneksi->prepare("
    SELECT isbn, judul FROM buku
    WHERE isbn NOT IN (
        SELECT isbn_buku FROM transaksi_buku WHERE id_transaksi = ?
    )
    ORDER BY judul ASC
");
$stmt_available_books->bind_param("s", $id_transaksi);
$stmt_available_books->execute();
$result_available_books = $stmt_available_books->get_result();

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

<div class="transaction-detail-container">
    <h2>Detail Transaksi</h2>
    <p><strong>Nama Peminjam:</strong> <?= htmlspecialchars($transaksi['nik_member']) ?></p>
    <p><strong>Tanggal Pinjam:</strong> <?= htmlspecialchars($transaksi['tgl_pinjam']) ?></p>
    <p><strong>Tanggal Kembali:</strong> <?= htmlspecialchars($transaksi['tgl_kembali'] ?? 'Belum Dikembalikan') ?></p>

    <h4>Buku yang Dipinjam:</h4>
    <ul class="books-list">
        <?php while ($buku = $result_buku->fetch_assoc()): ?>
            <li><?= htmlspecialchars($buku['judul']) ?> (ISBN: <?= htmlspecialchars($buku['isbn_buku']) ?>)</li>
        <?php endwhile; ?>
    </ul>

    <?php if (is_null($transaksi['tgl_kembali'])): ?>
        <p class="status-message status-ongoing">Transaksi belum selesai, Anda dapat menambah buku.</p>

        <!-- Form to add book -->
        <form method="post" action="">
            <label for="isbn_buku">Pilih Buku untuk Ditambahkan:</label>
            <select name="isbn_buku" id="isbn_buku" required>
                <option value="" disabled selected>-- Pilih Buku --</option>
                <?php while ($book = $result_available_books->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($book['isbn']) ?>"><?= htmlspecialchars($book['judul']) ?> (ISBN: <?= htmlspecialchars($book['isbn']) ?>)</option>
                <?php endwhile; ?>
            </select>
            <button type="submit">Tambah Buku</button>
            <a href="index.php?page=semua_data" class="btn-cancel" style="margin-left:10px; padding:8px 12px; background:#dc3545; color:#fff; border-radius:4px; text-decoration:none; border:none; display:inline-block;">Cancel</a>
        </form>

        <?php if ($add_book_error): ?>
            <p class="message error"><?= htmlspecialchars($add_book_error) ?></p>
        <?php elseif ($add_book_success): ?>
            <p class="message success"><?= htmlspecialchars($add_book_success) ?></p>
            <script>
                setTimeout(() => window.location.href = window.location.href, 1500);
            </script>
        <?php endif; ?>

    <?php else: ?>
        <p class="status-message status-finished">Transaksi sudah selesai, tidak bisa menambah buku.</p>
        <a href="index.php?page=semua_data" class="btn-cancel" style="margin-top:15px; padding:8px 12px; background:#dc3545; color:#fff; border-radius:4px; text-decoration:none; border:none; display:inline-block;">Kembali ke Daftar Peminjaman Buku</a>
    <?php endif; ?>
</div>

