<?php
// Pastikan session sudah dimulai jika Anda mengandalkannya di bagian lain.
// session_start(); // Uncomment jika belum dimulai di bagian atas file utama Anda

include('../assets/koneksi.php'); // Ubah jika path berbeda

$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';
?>
<style>
    /* Reset some default styles */
    .card {
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        width: 320px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .card-body {
        padding: 20px;
        flex-grow: 1;
    }

    .card-title {
        font-size: 1.4rem;
        font-weight: 600;
        margin-bottom: 16px;
        color: #343a40;
        user-select: none;
    }

    .image-wrapper {
        width: 100%;
        aspect-ratio: 16 / 9;
        overflow: hidden;
        border-radius: 10px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
    }

    .image-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        border-radius: 10px;
        transition: transform 0.3s ease;
    }

    .image-wrapper img:hover {
        transform: scale(1.05);
    }

    /* Style untuk card dan tabel (dari file sebelumnya, jika masih relevan untuk tampilan lain) */
    .card.corona-gradient-card {
        background: linear-gradient(to right, #4CAF50,rgb(232, 46, 182)); /* Contoh gradient hijau */
        color: white;
    }
</style>
<div class="content-wrapper">
    <div class="row">
        <div class="col-12 grid-margin stretch-card">
            <div class="card corona-gradient-card">
                <div class="card-body py-0 px-0 px-sm-3">
                    <div class="row align-items-center">
                        <div class="col-4 col-sm-3 col-xl-2">
                            <img src="../assets/images/dashboard/Group126@2x.png" class="gradient-corona-img img-fluid" alt="">
                        </div>
                        <div class="col-5 col-sm-7 col-xl-8 p-0">
                            <h4 class="mb-1 mb-sm-0">PERPUSTAKAAN SDN 001 TELUK MAKMUR</h4>
                            <p class="mb-0 font-weight-normal d-none d-sm-block">Jln. Mat Taim, Teluk Makmur, Kec. Medang Kampai, Kota
                                Dumai, Riau</p>
                        </div>
                        <div class="col-3 col-sm-2 col-xl-2 pl-0 text-center">
                            <span>
                                <a href="https://www.bootstrapdash.com/product/corona-admin-template/" target="_blank"
                                    class="btn btn-outline-light btn-rounded get-started-btn">SOCIAL MEDIA</a>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Perpustakaan</h4>
                    <div class="image-wrapper">
                        <img src="../assets/images/perpus.jpg" alt="Portfolio image" />
                    </div>
                    <div class="d-flex py-4">
                        <div class="preview-list w-100">
                            <div class="preview-item p-0 d-flex align-items-center">
                                <div class="preview-thumbnail me-3">
                                    <img src="../assets/images/th.png" class="rounded-circle" alt="">
                                </div>
                                <div>
                                    <h6 class="preview-subject mb-1">Admin Perpustakaan</h6>
                                    <p class="text-muted mb-0">Pengurus Perpustakaan</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-3">Jadwal Perpustakaan</h4>
                    <div class="preview-list">
                        <?php
                        $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
                        $icon = ['file-document', 'cloud-download', 'clock', 'email-open', 'chart-pie'];
                        $color = ['primary', 'success', 'info', 'danger', 'warning'];
                        foreach ($hari as $i => $h) {
                            echo "
                                <div class='preview-item border-bottom py-2'>
                                    <div class='preview-thumbnail'>
                                        <div class='preview-icon bg-{$color[$i]}'><i class='mdi mdi-{$icon[$i]}'></i></div>
                                    </div>
                                    <div class='preview-item-content d-sm-flex flex-grow'>
                                        <div class='flex-grow'>
                                            <h6 class='preview-subject'>{$h}</h6>
                                            <p class='text-muted mb-0'>Perpustakaan SDN 001 Teluk Makmur</p>
                                        </div>
                                        <div class='text-sm-right'>
                                            <p class='text-muted mb-0'>Buka: 08.00</p>
                                            <p class='text-muted mb-0'>Tutup: 13.00</p>
                                        </div>
                                    </div>
                                </div>";
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section>
        <nav class="bg-body">
            <div class="container-fluid py-2">
                <form class="d-flex" role="search" method="GET" action="">
                    <input type="hidden" name="page" value="dashboard">
                    <input class="form-control me-2" type="search" name="search" placeholder="Search buku..." aria-label="Search"
                        value="<?php echo htmlspecialchars($search); ?>">
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
        </nav>
    </section>
    <section id="book">
        <div class="container py-4">
            <div class="row text-center mb-3">
                <div class="col">
                    <h2>Buku Dan Barang</h2>
                </div>
            </div>
            <div class="row">
<?php
                include('../assets/koneksi.php');

                $search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';

                $query = "SELECT * FROM buku";
                if ($search) {
                    $query .= " WHERE judul LIKE '%$search%'";
                }

                $result = mysqli_query($koneksi, $query);

                if ($result && mysqli_num_rows($result) > 0) {
                    while ($data = mysqli_fetch_assoc($result)) {
                        echo "
                        <div class='col-md-4 mb-4'>
                            <div class='card h-100'>
                                <img src='../dashboard/proses/file_gambar_judul/" . htmlspecialchars($data['sampul']) . "' class='card-img-top' style='object-fit: cover; height: 200px;' alt='Sampul Buku'>
                                <div class='card-body text-center'>
                                    <h5 class='card-title'>" . htmlspecialchars($data['judul']) . "</h5>
                                    <a href='pages/detail_gambar.php?judul=" . urlencode($data['judul']) . "' class='btn btn-primary mt-3'>Lihat Detail Buku</a>
                                </div>
                            </div>
                        </div>";
                    }
                } 
          

                // Query untuk barang
                $queryBarang = "SELECT * FROM barang";
                if (!empty($search)) {
                    $queryBarang .= " WHERE nama LIKE '%$search%'";
                }
                $resultBarang = mysqli_query($koneksi, $queryBarang);

                if ($resultBarang && mysqli_num_rows($resultBarang) > 0) {
                    $found_results = true;
                    while ($dataBarang = mysqli_fetch_assoc($resultBarang)) {
                        echo "
                            <div class='col-md-4 mb-4'>
                                <div class='card h-100'>
                                    <div class='image-wrapper'>
                                        <img src='../dashboard/proses/file_gambar_judul/" . htmlspecialchars($dataBarang['sampul']) . "'
                                            class='card-img-top' alt='Sampul Barang'>
                                    </div>
                                    <div class='card-body text-center'>
                                        <h5 class='card-title'>" . htmlspecialchars($dataBarang['nama']) . "</h5>
                                        <a href='pages/detail_barang.php?nama=" . urlencode($dataBarang['nama']) . "' class='btn btn-primary'>Lihat Detail Barang</a>
                                    </div>
                                </div>
                            </div>";
                    }
                }
                ?>
            </div>
        </div>
    </section>
    <script>
        $(document).ready(function () {
            $("#owl-carousel-basic").owlCarousel({
                items: 1,
                loop: true,
                margin: 10,
                nav: true,
                dots: true
            });
        });
    </script>
</div>