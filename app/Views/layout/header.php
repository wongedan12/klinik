<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Klinik Kesehatan Utama</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('css/style.css'); ?>">
  </head>

  <body>
    <nav class="navbar navbar-expand-lg custom-navbar">
      <div class="container-fluid">
        <!-- Kiri: Logo + Nama Klinik -->
        <a class="navbar-brand d-flex align-items-center" href="<?= base_url('/') ?>">
          <img src="<?= base_url('img/logo.png') ?>" alt="Logo Klinik" width="75" height="50" class="me-2">
          <span class="brand-text">KLINIK KESEHATAN UTAMA</span>
        </a>

        <!-- Tombol collapse untuk tampilan mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Kanan: Menu -->
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
          <ul class="navbar-nav align-items-center">
            <li class="nav-item">
              <a class="nav-link <?= url_is('beranda') ? 'active' : '' ?>" href="<?= base_url('/beranda') ?>">BERANDA</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= url_is('jadwal*') ? 'active' : '' ?>" href="<?= base_url('/jadwal') ?>">JADWAL DOKTER</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= url_is('layanan*') ? 'active' : '' ?>" href="<?= base_url('layanan') ?>">LAYANAN</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= url_is('galeri*') ? 'active' : '' ?>" href="<?= base_url('galeri') ?>">GALERI</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= url_is('tentang*') ? 'active' : '' ?>" href="<?= base_url('tentang') ?>">TENTANG KAMI</a>
            </li>
            <!-- Ikon profil -->
            <li class="nav-item ms-3">
              <a href="#"><img src="<?= base_url('img/profil.png') ?>" alt="User" class="profile-icon"></a>

            </li>
          </ul>
        </div>
      </div>
    </nav>

    <div class="container py-4">
      <?= $this->renderSection('content'); ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
