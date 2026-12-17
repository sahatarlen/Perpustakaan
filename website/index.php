<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Public Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        /* Mengatur navbar agar memenuhi lebar halaman */
        .navbar {
            width: 100%;
        }

        /* Mengatur agar item "More" berada di pojok kiri */
        .navbar-nav {
            flex-direction: row;
            /* Mengatur item navbar dalam satu baris */
        }

        .nav-item {
            margin-right: 20px;
            /* Menambahkan jarak antar item */
        }

        /* Custom dark theme styles */
        body {
            background-color: #212529;
            /* Dark background for the body */
            color: #f8f9fa;
            /* Light text color for the body */
        }

        .card {
            background-color: #343a40;
            /* Darker background for cards */
            color: #f8f9fa;
            /* Light text color for cards */
            border: 1px solid rgba(255, 255, 255, 0.125);
            /* Lighter border for cards */
        }

        .card-title {
            color: #f8f9fa;
            /* Ensure card titles are light */
        }

        .form-control {
            background-color: #495057;
            /* Darker background for search input */
            color: #f8f9fa;
            /* Light text for search input */
            border-color: #6c757d;
            /* Border color for search input */
        }

        .form-control::placeholder {
            color: #ced4da;
            /* Lighter placeholder text */
        }

        .btn-outline-success {
            color: #28a745;
            /* Bootstrap success green */
            border-color: #28a745;
            /* Bootstrap success green */
        }

        .btn-outline-success:hover {
            background-color: #28a745;
            color: #fff;
        }

        /* Adjustments for the second navbar's text to be visible on a dark background */
        .navbar-light .navbar-brand,
        .navbar-light .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            /* Make text visible on dark background */
        }

        .navbar-light .navbar-toggler-icon {
            filter: invert(1);
            /* Invert the color of the toggler icon for dark theme */
        }

        /* Rover image styling for responsiveness */
        .rover-container {
            width: 100%;
            overflow: hidden;
            height: 100px;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #000;
        }

        .rover-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 0;
            border: none;
        }

        /* New styles for consistent image sizing */
        .card-img-container {
            height: 200px;
            width: 100%;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #495057; /* Fallback background */
        }
        
        .card-img-fixed {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transition: transform 0.3s ease; /* Smooth hover effect */
        }

        .card:hover .card-img-fixed {
            transform: scale(1.05); /* Slight zoom on hover */
        }
    </style>
</head>

<body>
    <section class="pb-3">
        <nav class="navbar navbar-expand-lg navbar bg-dark" data-bs-theme="dark">
            <div class="container-fluid">
                <a class="navbar-brand" href="#book">Public Pages | Baca Buku</a>
            </div>
        </nav>
    </section>

    <section>
        <div class="rover-container text-center p-0">
            <img src="../assets/images/rover.jpg" class="rover-img border border-primary" alt="rover">
        </div>
    </section>

    <section>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container-fluid">
                <a class="navbar-brand" href="#book">Navbar</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavDropdown">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="#book">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#book">Best Seller</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                More
                            </a>
                            <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="navbarDropdownMenuLink">
                                <li><a class="dropdown-item" href="../login.php">Login</a></li>
                                <li><a class="dropdown-item" href="#book">Home</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </section>

    <section>
        <nav class="bg-dark p-3">
            <div class="container-fluid">
                <form class="d-flex" role="search" method="GET">
                    <input class="form-control me-2" type="search" name="search" placeholder="Search" aria-label="Search" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <button class="btn btn-outline-light" type="submit">Search</button>
                </form>
            </div>
        </nav>
    </section>

    <section id="book">
        <div class="container">
            <div class="row text-center mb-3">
                <div class="col">
                    <h2 class="text-white">Buku Dan Peralatan Lainnya</h2>
                </div>
            </div>
            <div class="row">
                <?php
                include('../assets/koneksi.php');

                $search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';

                // Query untuk buku
                $query = "SELECT * FROM buku";
                if ($search) {
                    $query .= " WHERE judul LIKE '%$search%'";
                }

                $result = mysqli_query($koneksi, $query);

                if ($result && mysqli_num_rows($result) > 0) {
                    while ($data = mysqli_fetch_assoc($result)) {
                        $gambarBuku = (!empty($data['sampul']) && file_exists("../dashboard/proses/file_gambar_judul/" . $data['sampul'])) 
                            ? $data['sampul'] 
                            : 'default-book.jpg';
                        
                        echo "
                        <div class='col-md-4 mb-4'>
                            <div class='card h-100'>
                                <div class='card-img-container'>
                                    <img src='../dashboard/proses/file_gambar_judul/" . htmlspecialchars($gambarBuku) . "' 
                                         class='card-img-fixed' 
                                         alt='Sampul Buku'>
                                </div>
                                <div class='card-body text-center'>
                                    <h5 class='card-title'>" . htmlspecialchars($data['judul']) . "</h5>
                                    <a href='../dashboard/pages/detail_gambar.php?judul=" . urlencode($data['judul']) . "' 
                                       class='btn btn-primary mt-3'>Lihat Detail Buku</a>
                                </div>
                            </div>
                        </div>";
                    }
                } else {
                    echo "<div class='col text-center'>
                            <p class='text-muted'>Tidak ada buku ditemukan</p>
                          </div>";
                }

                // Query untuk barang
                $queryBarang = "SELECT * FROM barang";
                if (!empty($search)) {
                    $queryBarang .= " WHERE nama LIKE '%$search%'";
                }
                $resultBarang = mysqli_query($koneksi, $queryBarang);

                if ($resultBarang && mysqli_num_rows($resultBarang) > 0) {
                    while ($dataBarang = mysqli_fetch_assoc($resultBarang)) {
                        $gambarBarang = (!empty($dataBarang['sampul']) && file_exists("../dashboard/proses/file_gambar_judul/" . $dataBarang['sampul'])) 
                            ? $dataBarang['sampul'] 
                            : 'default-item.jpg';
                        
                        echo "
                        <div class='col-md-4 mb-4'>
                            <div class='card h-100'>
                                <div class='card-img-container'>
                                    <img src='../dashboard/proses/file_gambar_judul/" . htmlspecialchars($gambarBarang) . "'
                                         class='card-img-fixed' 
                                         alt='Sampul Barang'>
                                </div>
                                <div class='card-body text-center'>
                                    <h5 class='card-title'>" . htmlspecialchars($dataBarang['nama']) . "</h5>
                                    <a href='../dashboard/pages/detail_barang.php?nama=" . urlencode($dataBarang['nama']) . "' 
                                       class='btn btn-primary'>Lihat Detail Barang</a>
                                </div>
                            </div>
                        </div>";
                    }
                }
                ?>
            </div>
        </div>
    </section>

    <section>
        <footer class="bg-dark text-white text-center pb-2 pt-2">
            <p>Perpustakaan SDN 001 Teluk Makmur</p>
        </footer>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</body>

</html>