<nav class="sidebar sidebar-offcanvas" id="sidebar" style="padding-left: 0;">
  <div class="sidebar-brand-wrapper d-flex align-items-center justify-content-start fixed-top" style="padding-left: 0; margin-left: 0;">
    <a class="sidebar-brand brand-logo mr-0" href="index.php" style="margin-left: 0; padding-left: 0; display: block;">
      <img src="../assets/images/logo1.png" alt="logo" style="width: 250px; height: auto; margin-left: 0; padding-left: 0;" />
    </a>
  </div>
  <ul class="nav">
    <li class="nav-item nav-category">
      <span class="nav-link"></span>
    </li>
    <li class="nav-item nav-category">
      <span class="nav-link">Navigation</span>
    </li>
    <li class="nav-item menu-items <?= ($_REQUEST['page'] == 'dashboard') ? " active" : null ?>">
      <a class="nav-link" href="index.php?page=dashboard">
        <span class="menu-icon">
          <i class="mdi mdi-speedometer"></i>
        </span>
        <span class="menu-title">Dashboard</span>
      </a>
    </li>
    <li class="nav-item menu-items <?= ($_REQUEST['page'] == 'semua_kategori') ? " active" : null ?>">
      <a class="nav-link" href="index.php?page=semua_kategori">
        <span class="menu-icon">
          <i class="mdi mdi-playlist-play"></i>
        </span>
        <span class="menu-title">Kategori</span>
      </a>
    </li>
    <li class="nav-item menu-items <?= ($_REQUEST['page'] == 'semua_penerbit') ? " active" : null ?>">
      <a class="nav-link" href="index.php?page=semua_penerbit">
        <span class="menu-icon">
          <i class="mdi mdi-table-large"></i>
        </span>
        <span class="menu-title">Penerbit</span>
      </a>
    </li>
    <li class="nav-item menu-items <?= ($_REQUEST['page'] == 'semua_buku') ? " active" : null ?>">
      <a class="nav-link" href="index.php?page=semua_buku">
        <span class="menu-icon">
          <i class="mdi mdi-chart-bar"></i>
        </span>
        <span class="menu-title">Buku</span>
      </a>
    </li>
    <li class="nav-item menu-items <?= ($_REQUEST['page'] == 'semua_data') ? " active" : null ?>">
      <a class="nav-link" href="index.php?page=semua_data">
        <span class="menu-icon">
          <i class="mdi mdi-contacts"></i>
        </span>
        <span class="menu-title">Peminjaman Buku</span>
      </a>
    </li>
    <li class="nav-item menu-items <?= ($_REQUEST['page'] == 'semua_barang') ? " active" : null ?>">
      <a class="nav-link" href="index.php?page=semua_barang">
        <span class="menu-icon">
          <i class="mdi mdi-file-document-box"></i>
        </span>
        <span class="menu-title">Barang</span>
      </a>
    </li>
        <li class="nav-item menu-items <?= ($_REQUEST['page'] == 'semua_data_barang') ? " active" : null ?>">
      <a class="nav-link" href="index.php?page=semua_data_barang">
        <span class="menu-icon">
          <i class="mdi mdi-contacts"></i>
        </span>
        <span class="menu-title">Peminjaman Barang</span>
      </a>
    </li>
  </ul>
</nav>