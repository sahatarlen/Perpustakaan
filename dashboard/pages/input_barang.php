<div class="col-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Form Input Barang</h4>
            <p class="card-description">Masukkan informasi Barang baru</p>
            <form action="proses/input_barang_process.php" method="POST" enctype="multipart/form-data">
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
                    <input name="nama" type="text" class="form-control" id="nama"
                           placeholder="Masukkan nama">
                    <?php if (isset($_SESSION['msg']['error_nama'])) {
                        echo '<span class="text-danger">' . $_SESSION['msg']['error_nama'] . '</span>';
                        unset($_SESSION['msg']['error_nama']);
                    } ?>
                </div>
                <div class="form-group">
                    <label for="kode_kategori">Kategori</label>
                    <select name="kode_kategori" class="form-control" id="kode_kategori">
                        <option value="">Pilih Kategori</option>
                        <?php
                        include('../assets/koneksi.php');
                        $query_kategori = "SELECT * FROM kategori";
                        $q_kategori = mysqli_query($koneksi, $query_kategori);
                        while ($data_kategori = mysqli_fetch_array($q_kategori)) {
                            ?>
                            <option value="<?= $data_kategori['kode'] ?>"><?= $data_kategori['nama'] ?></option>
                            <?php
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="stok">Stok</label>
                    <input name="stok" type="text" class="form-control" id="stok"
                           placeholder="Masukkan Jumlah Stok">
                    <?php if (isset($_SESSION['msg']['error_stok'])) {
                        echo '<span class="text-danger">' . $_SESSION['msg']['error_stok'] . '</span>';
                        unset($_SESSION['msg']['error_stok']);
                    } ?>
                </div>
                <div class="form-group">
                    <label for="sampul">Gambar</label>
                    <input type="file" class="form-control" id="sampul" name="sampul">
                    <?php if (isset($_SESSION['msg']['error_sampul'])) {
                        echo '<span class="text-danger">' . $_SESSION['msg']['error_sampul'] . '</span>';
                        unset($_SESSION['msg']['error_sampul']);
                    } ?>
                </div>
                <div class="mt-3">
                    <button type="submit" name="btn-submit" class="btn btn-primary mr-2">Simpan</button>
                    <a href="index.php?page=semua_barang" class="btn btn-dark">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>