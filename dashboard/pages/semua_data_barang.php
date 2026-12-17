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
    <h3 class="page-title"> Daftar Nama Peminjam Barang </h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php?page=semua_data">Daftar Nama Peminjam Barang</a></li>
      </ol>
    </nav>
  </div>
  <!-- Tombol Tambah Tugas -->
<div style="display: flex; gap: 10px;">
    <a href="index.php?page=input_peminjaman_barang" class="btn btn-primary">+ Peminjaman</a>
    <a href="index.php?page=input_pengembalian_barang" class="btn btn-primary">+ Pengembalian</a>
</div>
</div>

<!-- Form Pencarian -->
<div class="input-group mb-3">
  <input type="text" id="searchInput" class="form-control" placeholder="Cari data...">
  <button class="btn btn-outline-primary" type="button">Cari</button>
</div>
<!-- Form Laporan Bulan -->
<form id="formLaporanBulan" class="mb-3 d-flex align-items-center" style="gap:10px;">
  <label for="bulanLaporan" class="mb-0">Laporan Bulan:</label>
  <input type="month" id="bulanLaporan" class="form-control" style="max-width:180px;" required>
  <button type="button" id="btnPrintLaporan" class="btn btn-warning">
    <i class="mdi mdi-printer"></i> Print Laporan Bulan
  </button>
</form>
<!-- Table -->
<div class="col-lg-12 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">Daftar Nama Peminjam Barang</h4>
      <p class="card-description">Daftar Nama Peminjam Barang Yang Telah Di Input</p>
<?php
                        if (isset($_SESSION['msg']['success'])) {
                            echo '
                            <div class="alert alert-success">
                            '.$_SESSION['msg']['success'].'
                            </div>
                            ';
                            unset($_SESSION['msg']['success']); // Hapus pesan setelah ditampilkan
                        }
                        ?>
      <div class="table-responsive">
      <table class="table table-bordered table-dark" id="datatable">
          <thead>
                <tr>
                                    <th>No</th>
                                    <th>Nama Peminjam</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Tgl Kembali</th>
                                    <th class="no-export">Aksi</th>
                                </tr>
            </thead>
            <tbody>
                                <?php
                                include('../assets/koneksi.php');
                                $query = "SELECT * FROM transaksi_barang ORDER BY tgl_pinjam DESC";
                                $db = mysqli_query($koneksi, $query);
                                $no = 1;
                                while ($data = mysqli_fetch_array($db)) {
                                ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($data['nama']) ?></td>
                                        <td><?= date('d-m-Y', strtotime($data['tgl_pinjam'])) ?></td>
                                        <td>
                                            <?= $data['tgl_kembali'] ? date('d-m-Y', strtotime($data['tgl_kembali'])) : 'Belum dikembalikan' ?>
                                        </td>
                                        <td>
                                            <a href="index.php?page=detail_peminjaman_barang&id_transaksi=<?= $data['id'] ?>" class="btn btn-info btn-sm">
                                                <i class="fa fa-info-circle"></i> Detail
                                            </a>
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
                // Tombol PDF sudah dihapus dari array buttons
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

        // Tombol laporan per bulan
        $('#btnPrintLaporan').on('click', function() {
            var bulan = $('#bulanLaporan').val();
            if (!bulan) {
                alert('Pilih bulan terlebih dahulu!');
                return;
            }
            // Filter DataTables berdasarkan bulan
            var bulanTahun = bulan.split('-'); // [YYYY, MM]
            var regex = '^' + bulanTahun[1] + '-\\d{2}-' + bulanTahun[0] + '$'; // MM-DD-YYYY
            // Data di kolom tanggal pinjam format: dd-mm-YYYY
            // Kita filter berdasarkan MM-YYYY
            table.column(2).search(bulanTahun[1] + '-' + bulanTahun[0], true, false).draw();

            // Trigger print hanya data yang tampil
            table.button('.buttons-print').trigger();

            // Reset filter setelah print
            setTimeout(function() {
                table.column(2).search('').draw();
            }, 1000);
        });
    }
});
</script>