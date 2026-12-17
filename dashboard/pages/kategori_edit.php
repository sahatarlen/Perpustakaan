<?php
$kode = $_REQUEST['kode'];
include('../assets/koneksi.php');
$query = "SELECT * FROM kategori WHERE kode='$kode'";
$q = mysqli_query($koneksi, $query);
$data = mysqli_fetch_array($q);
?>
<div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title"><center>Edit Kategori</center></h4>
                    <form action="proses_edit/kategori_edit.php" method="POST">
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

                        // Setelah pesan ditampilkan, baru hapus session
                        unset($_SESSION['msg']);
                        ?>


                                    <div class="form-group">
                                        <i class="ri-lock-2-line auti-custom-input-icon"></i>
                                        <label for="kode">Kode</label>
                                            <input readonly value="<?= $data['kode'] ?>" name="kode" type="text"
                                                class="form-control bg-dark">
                                    </div>

                                    <div class="form-group">
                                        <i class="ri-user-2-line auti-custom-input-icon"></i>
                                        <label for="nama">Nama</label>
                                            <input value="<?= $data['nama'] ?>" name="nama" type="text"
                                                class="form-control">
                                            <?php
                                            if (isset($_SESSION['msg']['error_nama'])) {
                                                echo '<span class="text-danger">' . $_SESSION['msg']['error_nama'] . '</span>';
                                            }
                                            ?>
                                    </div>

                    <button type="submit" name="btn-submit" class="btn btn-primary mr-2">Submit</button>
                      <a href="index.php?page=semua_kategori" class="btn btn-dark">Cancel</a>
                    </form>
                  </div>
                </div>
              </div>
              <?php 
unset($_SESSION['msg']);
?> 