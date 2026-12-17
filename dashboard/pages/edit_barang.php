<?php
$nama = $_REQUEST['nama'];
include('../assets/koneksi.php');
$query = "SELECT * FROM barang WHERE nama='$nama'";
$q = mysqli_query($koneksi, $query);
$data = mysqli_fetch_array($q);
?>
<div class="col-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Form Edit Barang</h4>
            <p class="card-description">Edit informasi barang</p>
            <form action="proses_edit/edit_barang.php" method="POST" enctype="multipart/form-data">
                <?php
                if (isset($_SESSION['msg']['error_global'])) {
                    echo '
                        <div class="alert alert-danger" role="alert">
                            ' . $_SESSION['msg']['error_global'] . '
                        </div>
                    ';
                }

                if (isset($_SESSION['msg']['success_global'])) {
                    echo '
                        <div class="alert alert-success" role="alert">
                            ' . $_SESSION['msg']['success_global'] . '
                        </div>
                    ';
                }
                unset($_SESSION['msg']); // Hapus pesan setelah ditampilkan
                ?>
                <div class="form-group">
                    <label for="nama">Nama</label>
                                            <input readonly value="<?= $data['nama'] ?>" name="nama" type="text"
                                                class="form-control bg-dark">
                </div>
                <div class="form-group">
                    <label for="kode_kategori">Kategori</label>
                    <select name="kode_kategori" class="form-control">
                        <?php
                        $kategoriQuery = "SELECT * FROM kategori";
                        $kategoriResult = mysqli_query($koneksi, $kategoriQuery);
                        while ($kategori = mysqli_fetch_array($kategoriResult)) {
                            $selected = $data['kode_kategori'] == $kategori['kode'] ? 'selected' : '';
                            echo "<option value='" . htmlspecialchars($kategori['kode']) . "' $selected>" . htmlspecialchars($kategori['nama']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="sampul">Sampul Buku</label>
                    <input name="sampul" type="file" class="form-control" id="sampul"
                           placeholder="Input URL sampul">
                    <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengubah sampul.</small>
                    <?php if (isset($_SESSION['msg']['error_sampul'])) {
                        echo '<span class="text-danger">' . $_SESSION['msg']['error_sampul'] . '</span>';
                    } ?>
                    <?php if (!empty($data['sampul'])): ?>
                        <div class="mt-2">
                            <img src="proses/file_gambar_judul/<?= htmlspecialchars($data['sampul']) ?>" alt="Sampul Saat Ini" width="100">
                            <p class="mt-1">Sampul saat ini</p>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="stok">Stok</label>
                    <input value="<?= htmlspecialchars($data['stok']) ?>" name="stok"
                           type="text" class="form-control" id="stok" placeholder="Masukkan Stok">
                    <?php if (isset($_SESSION['msg']['error_stok'])) {
                        echo '<span class="text-danger">' . $_SESSION['msg']['error_stok'] . '</span>';
                    } ?>
                </div>
                <button type="submit" class="btn btn-primary mr-2">Simpan</button>
                <a href="index.php?page=semua_barang" class="btn btn-dark">Cancel</a>
            </form>
        </div>
    </div>
</div>