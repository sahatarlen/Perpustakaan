<div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title"><center>Input Kategori</center></h4>
                    <form action="proses/input_kategori_process.php" method="POST">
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
                                        <input name="kode" type="text" class="form-control" id="kode" placeholder="Masukkan Kode Kategori">
                                        <?php 
                                        if (isset($_SESSION['msg']['error_kode'])) {
                                            echo '<span class="text-danger">' . $_SESSION['msg']['error_kode'] . '</span>';
                                        }?>
                                    </div>

                                    <div class="form-group">
                                        <i class="ri-user-2-line auti-custom-input-icon"></i>
                                        <label for="nama">Nama</label>
                                        <input type="text" name="nama" class="form-control" id="nama" placeholder="Masukkan Nama">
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