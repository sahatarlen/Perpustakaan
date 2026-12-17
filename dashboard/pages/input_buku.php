<div class="col-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Form Input Buku</h4>
            <p class="card-description">Masukkan informasi buku baru</p>
                                <form action="proses/input_buku_process.php" method="POST" enctype="multipart/form-data">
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
                                    ?>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="judul">Judul</label>
                            <input name="judul" type="text" class="form-control" id="judul"
                                placeholder="Masukkan Judul">
                            <?php if (isset($_SESSION['msg']['error_judul'])) {
                                echo '<span class="text-danger">' . $_SESSION['msg']['error_judul'] . '</span>';
                                unset($_SESSION['msg']['error_judul']); // Hapus pesan error setelah ditampilkan
                            } ?>
                        </div>
                        <div class="form-group">
                            <label for="isbn">ISBN</label>
                            <input name="isbn" type="text" class="form-control" id="isbn"
                                placeholder="Masukkan ISBN">
                            <?php if (isset($_SESSION['msg']['error_isbn'])) {
                                echo '<span class="text-danger">' . $_SESSION['msg']['error_isbn'] . '</span>';
                                unset($_SESSION['msg']['error_isbn']); // Hapus pesan error setelah ditampilkan
                            } ?>
                        </div>
                        <div class="form-group">
                            <label for="kode_kategori">Kategori</label>
                            <select name="kode_kategori" class="form-control" id="kode_kategori" aria-placeholder="Silahkan Pilih">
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
                            <label for="id_penerbit">Penerbit</label>
                            <input name="id_penerbit" type="text" class="form-control" id="id_penerbit"
                                placeholder="Masukkan Penerbit">
                            <?php if (isset($_SESSION['msg']['error_id_penerbit'])) {
                                echo '<span class="text-danger">' . $_SESSION['msg']['error_id_penerbit'] . '</span>';
                                unset($_SESSION['msg']['error_id_penerbit']); // Hapus pesan error setelah ditampilkan
                            } ?>
                        </div>
                        <div class="form-group">
                            <label for="tahun">Tahun Terbit</label>
                            <input name="tahun" type="text" class="form-control" id="tahun"
                                placeholder="Masukkan Tahun Terbit">
                            <?php if (isset($_SESSION['msg']['error_tahun'])) {
                                echo '<span class="text-danger">' . $_SESSION['msg']['error_tahun'] . '</span>';
                                unset($_SESSION['msg']['error_tahun']); // Hapus pesan error setelah ditampilkan
                            } ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="stok">Stok</label>
                            <input name="stok" type="text" class="form-control" id="stok"
                                placeholder="Masukkan Jumlah Stok">
                            <?php if (isset($_SESSION['msg']['error_stok'])) {
                                echo '<span class="text-danger">' . $_SESSION['msg']['error_stok'] . '</span>';
                                unset($_SESSION['msg']['error_stok']); // Hapus pesan error setelah ditampilkan
                            } ?>
                        </div>
                        <div class="form-group">
                            <label for="sampul">Sampul Buku</label>
                            <input type="file" class="form-control" id="sampul" name="sampul">
                            <?php if (isset($_SESSION['msg']['error_sampul'])) {
                                echo '<span class="text-danger">' . $_SESSION['msg']['error_sampul'] . '</span>';
                                unset($_SESSION['msg']['error_sampul']); // Hapus pesan error setelah ditampilkan
                            } ?>
                        </div>
                        <div class="form-group">
                            <label for="tgl_terbit">Tanggal Terbit</label>
                            <input name="tgl_terbit" type="date" class="form-control" id="tgl_terbit"
                                placeholder="Pilih Tanggal Terbit">
                        </div>
                        <div class="form-group">
                            <label for="halaman">Jumlah Halaman</label>
                            <input name="halaman" type="text" class="form-control" id="halaman"
                                placeholder="Masukkan Jumlah Halaman">
                            <?php if (isset($_SESSION['msg']['error_halaman'])) {
                                echo '<span class="text-danger">' . $_SESSION['msg']['error_halaman'] . '</span>';
                                unset($_SESSION['msg']['error_halaman']); // Hapus pesan error setelah ditampilkan
                            } ?>
                        </div>
                        <div class="form-group">
                            <label for="sinopsis">Sinopsis</label>
                            <textarea name="sinopsis" class="form-control" id="sinopsis" rows="3"
                                placeholder="Masukkan Sinopsis Buku"></textarea>
                            <?php if (isset($_SESSION['msg']['error_sinopsis'])) {
                                echo '<span class="text-danger">' . $_SESSION['msg']['error_sinopsis'] . '</span>';
                                unset($_SESSION['msg']['error_sinopsis']); // Hapus pesan error setelah ditampilkan
                            } ?>
                        </div>
                    </div>
                </div>
                <button type="submit" name="btn-submit" class="btn btn-primary mr-2">Simpan</button>
                <a href="index.php?page=semua_buku" class="btn btn-dark">Cancel</a>
            </form>
        </div>
    </div>
</div>