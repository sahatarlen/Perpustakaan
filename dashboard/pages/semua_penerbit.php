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
    <h3 class="page-title"> Semua Penerbit </h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php?page=semua_penerbit">Semua Penerbit</a></li>
      </ol>
    </nav>
  </div>
  <!-- Tombol Tambah Tugas -->
  <div>
    <a href="index.php?page=input_penerbit" class="btn btn-primary">+ Tambah Penerbit</a>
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
      <h4 class="card-title">Semua Penerbit</h4>
      <p class="card-description">Daftar Penerbit Yang Telah Di Input</p>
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
                    <th>Nama Penerbit</th>
                    <th>No HP</th>
                    <th>Alamat Penerbit</th>
                    <th class="no-export">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    include('../assets/koneksi.php');
                    $query = "SELECT * FROM penerbit";
                    $q = mysqli_query($koneksi, $query);
                    $no = 1;
                    while ($data = mysqli_fetch_array($q)) {
                ?>
            <tr>
                <th scope="row"><?= $no++ ?></th>
                    <td> <?= $data['nama'] ?> </td>
                    <td> <?= $data['hp'] ?> </td>
                    <td> <?= $data['alamat'] ?> </td>
                    <td>
                    <div class="btn-group mt-4 mt-md-0" role="group" aria-label="Basic example">
                        <a onclick="return confirm('Apakah anda yakin menghapus penerbit ini')" href="proses_delete/penerbit_delete.php?id=<?= $data['id'] ?>" class="btn btn-danger"><i class="mdi mdi-archive"></i></a>
                        <a href="?page=penerbit_edit&id=<?= $data['id'] ?>" class="btn btn-primary"><i class="mdi mdi-border-color"></i></a>
                    </div>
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
                    title: 'Perpustakaan SDN 001 Teluk Makmur',
                    exportOptions: {
                        // Ini bagian yang diubah: abaikan kolom dengan kelas 'no-export'
                        columns: ':visible:not(.no-export)',
                        modifier: {
                            page: 'all'
                        }
                    },
                    customize: function (win) {
                        $(win.document.body).find('table').addClass('display').css('font-size', '12px');
                        $(win.document.body).find('tr:nth-child(odd) td').each(function(index){
                            $(this).css('background-color','#F0F0F0');
                        });
                        $(win.document.body).find('h1').css('text-align','center');
                    }
                },
                {
                    extend: 'excel',
                    text: '<i class="mdi mdi-file-excel"></i> Excel',
                    className: 'btn btn-success',
                    title: 'Perpustakaan SDN 001 Teluk Makmur',
                    exportOptions: {
                        // Ini bagian yang diubah: abaikan kolom dengan kelas 'no-export'
                        columns: ':visible:not(.no-export)'
                    }
                },
                {
                    extend: 'pdf',
                    text: '<i class="mdi mdi-file-pdf"></i> PDF',
                    className: 'btn btn-danger',
                    title: 'Perpustakaan SDN 001 Teluk Makmur',
                    exportOptions: {
                        // Ini bagian yang diubah: abaikan kolom dengan kelas 'no-export'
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