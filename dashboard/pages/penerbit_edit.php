<?php
$id = $_REQUEST['id'];
include('../assets/koneksi.php');
$query = "SELECT * FROM penerbit WHERE id='$id'";
$q = mysqli_query($koneksi, $query);
$data = mysqli_fetch_array($q);

if ($data) {
    // Data ditemukan, tampilkan formulir
    ?>
    <div class="col-md-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title"><center>Edit Penerbit</center></h4>
                <form action="proses_edit/penerbit_edit.php" method="POST">
                    <?php
                    if (isset($_SESSION['msg']['error_global'])) {
                        echo '<div class="alert alert-danger" role="alert">' . $_SESSION['msg']['error_global'] . '</div>';
                    }
                    if (isset($_SESSION['msg']['success_global'])) {
                        echo '<div class="alert alert-success" role="alert">' . $_SESSION['msg']['success_global'] . '</div>';
                    }
                    unset($_SESSION['msg']);
                    ?>
                    <div class="form-group">
                        <label for="">Nama penerbit</label>
                        <input value="<?= $data['nama'] ?>" name="nama" type="text" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="">No HP</label>
                        <input value="<?= $data['hp'] ?>" name="hp" type="text" class="form-control">
                        <?php if (isset($_SESSION['msg']['error_hp'])) { echo '<span class="text-danger">' . $_SESSION['msg']['error_hp'] . '</span>'; } ?>
                    </div>
                    <div class="form-group">
                        <label for="">Alamat</label>
                        <input value="<?= $data['alamat'] ?>" name="alamat" type="text" class="form-control">
                        <?php if (isset($_SESSION['msg']['error_alamat'])) { echo '<span class="text-danger">' . $_SESSION['msg']['error_alamat'] . '</span>'; } ?>
                    </div>
                    <input type="hidden" name="id" value="<?= $data['id'] ?>">
                    <button type="submit" name="btn-submit" class="btn btn-primary mr-2">Submit</button>
                    <a href="index.php?page=semua_penerbit" class="btn btn-dark">Cancel</a>
                </form>
            </div>
        </div>
    </div>
    <?php
} else {
    echo "<p class='alert alert-danger'>Data penerbit dengan ID tersebut tidak ditemukan.</p>";
}
unset($_SESSION['msg']);
?>