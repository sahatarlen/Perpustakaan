<?php
$judul = $_REQUEST['judul'];
include('../assets/koneksi.php');
$query = "SELECT * FROM buku WHERE judul='$judul'";
$q = mysqli_query($koneksi, $query);
$data = mysqli_fetch_array($q);
?>
<div class="col-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Form Input Buku</h4>
            <p class="card-description">Masukkan informasi buku baru</p>
                                <form action="proses_edit/edit_buku.php" method="POST" enctype="multipart/form-data">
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
                                            <input readonly value="<?= $data['judul'] ?>" name="judul" type="text"
                                                class="form-control bg-dark">
                        </div>
                        <div class="form-group">
                            <label for="isbn">ISBN</label>
                            <input value="<?= htmlspecialchars($data['isbn']) ?>" name="isbn"
                                                type="text" class="form-control" id="isbn" placeholder="Masukkan ISBN">
                                            <?php if (isset($_SESSION['msg']['error_isbn'])) {
                                                echo '<span class="text-danger">' . $_SESSION['msg']['error_isbn'] . '</span>';
                                            } ?>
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
                              <label for="id_penerbit">Penerbit</label>
                            <input value="<?= htmlspecialchars($data['id_penerbit']) ?>" name="id_penerbit"
                                                type="text" class="form-control" id="id_penerbit" placeholder="Masukkan Penerbit">
                                            <?php if (isset($_SESSION['msg']['error_id_penerbit'])) {
                                                echo '<span class="text-danger">' . $_SESSION['msg']['error_id_penerbit'] . '</span>';
                                            } ?>
                        </div>
                        <div class="form-group">
                            <label for="tahun">Tahun Terbit</label>
                            <input value="<?= htmlspecialchars($data['tahun']) ?>" name="tahun"
                                                type="text" class="form-control" id="tahun"
                                                placeholder="Masukkan Tahun">
                                            <?php if (isset($_SESSION['msg']['error_tahun'])) {
                                                echo '<span class="text-danger">' . $_SESSION['msg']['error_tahun'] . '</span>';
                                            } ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="stok">Stok</label>
                            <input value="<?= htmlspecialchars($data['stok']) ?>" name="stok"
                                                type="text" class="form-control" id="stok" placeholder="Masukkan Stok">
                                            <?php if (isset($_SESSION['msg']['error_stok'])) {
                                                echo '<span class="text-danger">' . $_SESSION['msg']['error_stok'] . '</span>';
                                            } ?>
                        </div>
                        <div class="form-group">
                            <label for="sampul">Sampul Buku</label>
                            <input value="<?= $data['sampul'] ?>" name="sampul" type="file"
                                                class="form-control" id="sampul" placeholder="Input URL sampul">
                                            <?php if (isset($_SESSION['msg']['error_sampul'])) {
                                                echo '<span class="text-danger">' . $_SESSION['msg']['error_sampul'] . '</span>';
                                            } ?>
                        </div>
                        <div class="form-group">
                            <label for="tgl_terbit">Tanggal Terbit</label>
                            <input value="<?= htmlspecialchars($data['tgl_terbit']) ?>"
                                                name="tgl_terbit" type="date" class="form-control" id="tanggal">
                        </div>
                        <div class="form-group">
                            <label for="halaman">Jumlah Halaman</label>
                            <input value="<?= htmlspecialchars($data['halaman']) ?>" name="halaman"
                                                type="text" class="form-control" id="halaman"
                                                placeholder="Masukkan Halaman">
                                            <?php if (isset($_SESSION['msg']['error_halaman'])) {
                                                echo '<span class="text-danger">' . $_SESSION['msg']['error_halaman'] . '</span>';
                                            } ?>
                        </div>
                        <div class="form-group">
                            <label for="sinopsis">Sinopsis</label>
                            <textarea name="sinopsis" class="form-control" id="sinopsis"
                                        rows="3"><?= htmlspecialchars($data['sinopsis']) ?></textarea>
                                    <?php if (isset($_SESSION['msg']['error_sinopsis'])) {
                                        echo '<span class="text-danger">' . $_SESSION['msg']['error_sinopsis'] . '</span>';
                                    } ?>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mr-2">Simpan</button>
                <a href="index.php?page=semua_buku" class="btn btn-dark">Cancel</a>
            </form>
        </div>
    </div>
</div>