<div class="row">
    <div class="card">
        <div class="card-body">
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-heading text-center">
                        <h2 class="panel-title">Form Pengembalian</h2>
                        <p class="panel-subtitle">
                            Mohon Memasukkan Nama Si Peminjam dan Tanggal Kembali Yang Benar
                        </p>
                        <p class="panel-subtitle">

                        </p>
                    </div>
                    <div class="panel-body">
                        <form action="proses/proses_pengembalian.php" method="POST">
                            <div class="form-group">
                                <label for="nik_member">Nama Peminjam</label>
                                <input type="text" class="form-control" name="nik_member" placeholder="Nama Peminjam" id="nik_member" />
                                <?php if (isset($_SESSION['msg']['error_nik_member'])) : ?>
                                    <span class="text-danger"><?= $_SESSION['msg']['error_nik_member'] ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="form-group">
                                <label for="tgl_pengembali">Tanggal Pengembalian</label>
                                <input type="datetime-local" class="form-control" name="tgl_pengembali" id="tgl_pengembali" />
                                <?php if (isset($_SESSION['msg']['error_tgl_pengembali'])) : ?>
                                    <span class="text-danger"><?= $_SESSION['msg']['error_tgl_pengembali'] ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="panel-footer text-right">
                                <button class="btn btn-primary" type="submit" name="btn-submit">Lakukan Pengembalian</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
unset($_SESSION['msg']);
?>