<style>
  /* Pertahankan warna card dan tabel */
  .card, .table {
    background-color: #2A3038 !important;
    color: #fff !important;
  }
  
  /* Style untuk header tabel */
  #datatable thead th {
    background-color: #343a40 !important;
    color: #fff !important;
  }
  
  /* Style untuk baris tabel */
  #datatable tbody tr {
    background-color: #2A3038 !important;
    color: #fff !important;
  }
  
  /* Style untuk hover baris */
  #datatable tbody tr:hover {
    background-color: #3e444c !important;
  }
  
  /* Style untuk semua elemen kontrol DataTables */
  .dataTables_wrapper .dataTables_length,
  .dataTables_wrapper .dataTables_filter,
  .dataTables_wrapper .dataTables_info,
  .dataTables_wrapper .dataTables_processing,
  .dataTables_wrapper .dataTables_paginate {
    color: white !important;
  }
  
  /* Style khusus untuk dropdown "Tampilkan data per halaman" */
  .dataTables_wrapper .dataTables_length select {
    background-color: #343a40 !important;
    color: white !important;
    border: 1px solid #495057 !important;
  }
  
  /* Style untuk input pencarian */
  .dataTables_wrapper .dataTables_filter input {
    background-color: #343a40 !important;
    color: white !important;
    border: 1px solid #495057 !important;
  }
  
  /* Style untuk pagination */
  .dataTables_wrapper .dataTables_paginate .paginate_button {
    color: white !important;
  }
  
  /* Style untuk pagination aktif */
  .dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background: #3e444c !important;
    color: white !important;
    border: 1px solid #495057 !important;
  }
  .dt-buttons .btn {
    color: white !important;
    background-color: #3e444c !important;
    border-color: #495057 !important;
    margin-right: 5px;
  }
  .dt-buttons .btn:hover {
    background-color: #495057 !important;
  }
</style> 
<div class="page-header d-flex justify-content-between align-items-center">
  <div>
    <h3 class="page-title"> Semua Buku </h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php?page=semua_buku">Semua Buku</a></li>
      </ol>
    </nav>
  </div>
  <!-- Tombol Tambah Tugas -->
  <div>
    <a href="index.php?page=input_buku" class="btn btn-primary">+ Tambah Buku</a>
  </div>
</div>

<!-- Form Pencarian -->
<div class="input-group mb-3">
  <input type="text" id="searchInput" class="form-control" placeholder="Cari data...">
  <button class="btn btn-outline-primary" type="button">Cari</button>
</div>
<!-- Table -->
<div class="col-lg-12 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">Semua Buku</h4>
      <p class="card-description">Daftar Buku Yang Telah Di Input</p>
      <?php
            if (isset($_SESSION['msg']['success_global'])) {
                echo '
                    <div class="alert alert-success" role="alert">
                        ' . $_SESSION['msg']['success_global'] . '
                    </div>
                ';
            }
            unset($_SESSION['msg']);
      ?>
      <div class="table-responsive">
      <table class="table table-bordered table-dark" id="datatable">
          <thead>
          <tr>
                                <th>NO</th>
                                <th>JUDUL</th>
                                <th>ISBN</th>
                                <th>KATEGORI</th>
                                <th>PENERBIT</th>
                                <th>TAHUN</th>
                                <th>STOK</th>
                                <th>SAMPUL</th>
                                <th>TANGGAL</th>
                                <th>HALAMAN</th>
                                <th>SINOPSIS</th>
                                <th class="no-export">AKSI</th>
                            </tr>
          </thead>
          <tbody>
                            <?php
                                include('../assets/koneksi.php');
                                $query = "
                                SELECT 
                                    buku.*, 
                                    kategori.nama AS kategori 
                                FROM buku
                                LEFT JOIN kategori ON buku.kode_kategori = kategori.kode
                                ";
                                $q = mysqli_query($koneksi, $query);
                                $no = 1;
                                while ($data = mysqli_fetch_array($q)) {
                                ?>
                            <tr>
                            <th scope="row"><?= $no++ ?></th>
                                <td> <?= $data['judul'] ?> </td>
                                <td> <?= $data['isbn'] ?> </td>
                                <td> <?= $data['kategori'] ?> </td>
                                <td> <?= $data['id_penerbit'] ?> </td>
                                <td> <?= $data['tahun'] ?> </td>
                                <td> <?= $data['stok'] ?> </td>
                                <td>
                                    <img src="proses/file_gambar_judul/<?= $data['sampul'] ?>" width="50" height="50" style="object-fit: cover;" >
                                </td>
                                <td> <?= $data['tgl_terbit'] ?> </td>
                                <td> <?= $data['halaman'] ?> </td>
                                <td> <?= $data['sinopsis'] ?> </td>
                                <td>
                                <div class="btn-group btn-group-sm" style="float: none;">
                                <a onclick="return confirm('Apakah anda yakin menghapus buku ini ?')" href="proses_delete/buku_delete.php?judul=<?= $data['judul'] ?>" class="btn btn-danger"><i class="mdi mdi-archive"></i></a>
                                <a href="?page=edit_buku&judul=<?= $data['judul'] ?>" class="btn btn-primary"><i class="mdi mdi-border-color"></i></a>
                                </td>
                            </tr>
                            <?php
                                }
                            ?>
                            </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<!-- Script DataTables -->
<script>
$(document).ready(function() {
    if ($('#datatable').length) {
        var table = $('#datatable').DataTable({
            "language": {
                "search": "Cari:",
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "zeroRecords": "Data tidak ditemukan",
                "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                "infoEmpty": "Tidak ada data tersedia",
                "infoFiltered": "(disaring dari _MAX_ total data)",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": "Selanjutnya",
                    "previous": "Sebelumnya"
                }
            },
            "responsive": true,
            "dom": '<"top"Blf>rt<"bottom"ip>',
            "buttons": [
                {
                    extend: 'print',
                    text: '<i class="mdi mdi-printer"></i> Print',
                    className: 'btn btn-secondary',
                    title: '', // Kosongkan title agar tidak double
                    exportOptions: {
                        columns: ':visible:not(.no-export)',
                        modifier: {
                            page: 'all'
                        }
                    },
                    customize: function (win) {
                        // Set font dan margin
                        $(win.document.body).css({
                            'font-family': 'Arial, sans-serif',
                            'margin': '20px'
                        });

                        // Tambahkan kop surat
                        $(win.document.body).prepend(`
                            <div style="text-align:center; margin-bottom:20px;">
                                <img src="../assets/images/th.png" alt="Logo" style="height:70px; float:left; margin-right:15px;">
                                <div style="display:inline-block;">
                                    <h2 style="margin:0;">PERPUSTAKAAN SDN 001 TELUK MAKMUR</h2>
                                    <p style="margin:0; font-size:14px;">
                                        Jln. Mat Taim, Teluk Makmur, Kec. Medang Kampai, Kota Dumai, Riau
                                    </p>
                                </div>
                                <div style="clear:both;"></div>
                                <hr style="border:1px solid #000; margin-top:10px;">
                            </div>
                        `);

                        // Styling tabel
                        $(win.document.body).find('table')
                            .addClass('display')
                            .css({
                                'font-size': '12px',
                                'border-collapse': 'collapse',
                                'width': '100%'
                            });

                        $(win.document.body).find('table th, table td').css({
                            'border': '1px solid #000',
                            'padding': '5px'
                        });

                        // Garis-garis baris ganjil
                        $(win.document.body).find('tr:nth-child(odd) td').each(function(){
                            $(this).css('background-color','#F0F0F0');
                        });

                        // Tambahkan tanggal dan tanda tangan di bawah tabel
                        const today = new Date();
                        const tanggalCetak = today.toLocaleDateString('id-ID', {
                            weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
                        });

                        $(win.document.body).append(`
                            <div style="margin-top:40px; width:100%; font-size:14px;">
                                <div style="float:right; text-align:center;">
                                    Dumai, ${tanggalCetak}<br>
                                    Kepala Sekolah / Petugas<br><br><br><br>
                                    <u>__________________________</u>
                                </div>
                                <div style="clear:both;"></div>
                            </div>
                        `);
                    }
                },
                {
                    extend: 'excel',
                    text: '<i class="mdi mdi-file-excel"></i> Excel',
                    className: 'btn btn-success',
                    title: 'Perpustakaan SDN 001 Teluk Makmur',
                    exportOptions: {
                        columns: ':visible:not(.no-export)'
                    }
                }
            ],
            "initComplete": function() {
                // Tambahkan class untuk memastikan warna putih
                $('.dataTables_length').addClass('text-white');
                $('.dataTables_filter label').addClass('text-white');
                $('.dataTables_info').addClass('text-white');

                // Pindahkan tombol ke kanan
                $('.dt-buttons').addClass('float-end');
            }
        });

        $('#searchInput').on('keyup', function(){
            table.search(this.value).draw();
        });
    }
});
</script>