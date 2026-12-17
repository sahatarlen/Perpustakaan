<div class="row">
    <div class="card">
        <div class="card-body">
            <div class="col-md-12">
                <div class="center">
                    <header class="panel-heading text-center">
                        <h2 class="panel-title">Form Pinjaman</h2>
                        <p class="panel-subtitle">
                            Masukkan Nama Si Peminjam Dan Tanggal Pinjam Yang benar
                        </p>
                    </header>
                </div>
                <form action="proses/proses_input_peminjam_barang.php" method="POST">
                    <div class="panel-body">
                        <?php
                        if (isset($_SESSION['msg']['error_global'])) {
                            echo '
                                <div class="alert alert-danger" role="alert">
                                    ' . $_SESSION['msg']['error_global'] . '
                                </div>
                            ';
                            unset($_SESSION['msg']['error_global']);
                        }

                        if (isset($_SESSION['msg']['success'])) {
                            echo '
                                <div class="alert alert-success" role="alert">
                                    ' . $_SESSION['msg']['success'] . '
                                </div>
                            ';
                            unset($_SESSION['msg']['success']);
                        }
                        ?>
                        <div class="form-group mb-4">
                            <label>Nama Peminjam</label>
                            <div class="input-group">
                                <input type="text" class="form-control" name="nama" placeholder="Nama Peminjam" id="nama" />
                            </div>
                            <?php if (isset($_SESSION['msg']['error_nama'])) : ?>
                                <span class="text-danger"><?= $_SESSION['msg']['error_nama'] ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="form-group mb-4">
                            <label>Tanggal Pinjam</label>
                            <input type="datetime-local" class="form-control mb-3" name="tgl_pinjam" id="" />
                            <?php if (isset($_SESSION['msg']['error_tgl_pinjam'])) : ?>
                                <span class="text-danger"><?= $_SESSION['msg']['error_tgl_pinjam'] ?></span>
                            <?php endif; ?>
                        </div>
                        <div>
                            <div class="form-group mb-4">
                                <label for="kategori">Barang</label>
                                <select class="form-control custom-select" id="barang" name="barang">
                                    <?php
                                    include('../assets/koneksi.php');
                                    $query = "SELECT * FROM barang";
                                    $db = mysqli_query($koneksi, $query);
                                    while ($data = mysqli_fetch_array($db)) {
                                    ?>
                                        <option value="<?= htmlspecialchars($data['nama']) ?>"><?= htmlspecialchars($data['nama']) ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                                <?php if (isset($_SESSION['msg']['error_barang'])) : ?>
                                    <span class="text-danger"><?= $_SESSION['msg']['error_barang'] ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="panel-footer text-right">
                        <button class="btn btn-primary" type="submit" name="btn-submit">Lakukan Pinjaman</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
// Hapus hanya pesan error setelah ditampilkan
unset($_SESSION['msg']['error_global']);
unset($_SESSION['msg']['error_nik_member']);
unset($_SESSION['msg']['error_tgl_pinjam']);
unset($_SESSION['msg']['error_buku1']);
unset($_SESSION['msg']['error_buku2']);
// Biarkan pesan sukses jika ada, agar bisa ditampilkan di redirect
?>