<?php
include 'config.php';
session_start();
$nama_pengguna = isset($_SESSION['nama_lengkap']) ? $_SESSION['nama_lengkap'] : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tentang – Keris Lelang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="./assets/css/lelang.css" />
</head>

<body style="font-family: 'Poppins', sans-serif;">
  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg bg-white shadow-sm fixed-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="lelang.php">
        <img src="./assets/images/trasnparantnonamelogo.png" alt="Logo Keris Lelang" width="28" class="me-2" />
        <span class="fw-semibold text-dark fs-5">Keris Lelang</span>
      </a>

      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'lelang.php' ? 'active' : '' ?>" href="lelang.php">Beranda</a></li>
          <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'about1.php' ? 'active' : '' ?>" href="about1.php">Tentang</a></li>
          <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'kontak1.php' ? 'active' : '' ?>" href="kontak1.php">Kontak</a></li>
          <!-- <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'lelang.php' ? 'active' : '' ?>" href="lelang1.php">Lelang</a></li> -->
        </ul>

        <ul class="navbar-nav align-items-center">
          <li class="nav-item dropdown">
            <a class="nav-link" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-person-circle fs-4"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm">
              <?php if ($nama_pengguna): ?>
                <li><h6 class="dropdown-header"><?= htmlspecialchars($nama_pengguna) ?></h6></li>
                <li><a class="dropdown-item" href="profil.php"><i class="bi bi-person me-2"></i>Profil Saya</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
              <?php else: ?>
                <li><a class="dropdown-item" href="login.php"><i class="bi bi-box-arrow-in-right me-2"></i>Login</a></li>
                <li><a class="dropdown-item" href="register.php"><i class="bi bi-person-plus me-2"></i>Register</a></li>
              <?php endif; ?>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <style>
    body { padding-top: 85px; }
    .navbar-nav .nav-link { color: #555 !important; font-weight: 500; margin-right: 14px; transition: .2s; }
    .navbar-nav .nav-link:hover, .navbar-nav .nav-link.active { color: #000 !important; }
  </style>

  <!-- CONTENT -->
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold mb-3">Tentang Kami</h2>
      <p class="text-muted mx-auto" style="max-width: 700px;">
        Selamat datang di <strong>Keris Lelang</strong>, platform digital untuk lelang keris antik
        dan karya empu legendaris Nusantara. Kami hadir untuk menjaga warisan budaya, sekaligus memberikan
        akses bagi kolektor, pecinta seni, dan masyarakat untuk ikut berpartisipasi dalam pelestarian pusaka.
      </p>
    </div>

    <!-- Sejarah & Visi -->
    <div class="row align-items-center mb-5">
      <div class="col-lg-6 mb-4 mb-lg-0">
        <img src="./assets/images/kerisabout.png" alt="Sejarah Keris Lelang" class="img-fluid rounded-4 shadow-sm" />
      </div>
      <div class="col-lg-6">
        <h4 class="fw-bold mb-3">Warisan Budaya Nusantara</h4>
        <p>
          Keris bukan sekadar senjata, tetapi simbol spiritual, kekuatan, dan identitas bangsa Indonesia.
          Desa <strong>Aeng Tong-Tong</strong> di Sumenep dikenal sebagai desa empu terbesar di Indonesia,
          tempat ratusan empu menempa pusaka dengan nilai sejarah yang tinggi.
        </p>
        <p>
          Melalui platform ini, kami membantu empu memperkenalkan karya mereka ke dunia dengan sistem
          lelang modern dan transparan.
        </p>
      </div>
    </div>

    <!-- Misi Kami -->
    <div class="text-center mb-5">
      <h4 class="fw-bold mb-4">Misi Kami</h4>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
              <i class="bi bi-heart fs-2 text-danger mb-3"></i>
              <h5 class="fw-semibold">Melestarikan Budaya</h5>
              <p class="text-muted">Menjaga warisan leluhur melalui apresiasi terhadap karya empu Nusantara.</p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
              <i class="bi bi-shield-check fs-2 text-success mb-3"></i>
              <h5 class="fw-semibold">Transparansi Lelang</h5>
              <p class="text-muted">Proses lelang online yang jujur, aman, dan diawasi langsung oleh empu terkait.</p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
              <i class="bi bi-globe fs-2 text-primary mb-3"></i>
              <h5 class="fw-semibold">Jangkauan Luas</h5>
              <p class="text-muted">Menghubungkan empu dan kolektor dari seluruh Indonesia melalui platform digital.</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Tim Kami -->
    <div class="text-center mb-5">
      <h4 class="fw-bold mb-4">Tim dan Dukungan</h4>
      <div class="row justify-content-center">
        <div class="col-md-3 col-6 mb-4">
          <img src="./assets/images/masjid.jpeg" alt="Empu Barata" class="rounded-circle shadow-sm mb-3" width="120" height="120">
          <h6 class="fw-semibold mb-0">Empu Barata</h6>
          <p class="text-muted small">Empu Senior</p>
        </div>
        <div class="col-md-3 col-6 mb-4">
          <img src="./assets/images/masjid.jpeg" alt="Empu Keling" class="rounded-circle shadow-sm mb-3" width="120" height="120">
          <h6 class="fw-semibold mb-0">Empu Keling</h6>
          <p class="text-muted small">Pengrajin Pusaka</p>
        </div>
        <div class="col-md-3 col-6 mb-4">
          <img src="./assets/images/masjid.jpeg" alt="Zaxkyy" class="rounded-circle shadow-sm mb-3" width="120" height="120">
          <h6 class="fw-semibold mb-0">Zaxkyy</h6>
          <p class="text-muted small">Founder & Admin</p>
        </div>
      </div>
    </div>

    <!-- Lokasi -->
    <div class="text-center">
      <h4 class="fw-bold mb-3">Lokasi Kami</h4>
      <p class="text-muted mb-4">
        Kunjungi kami langsung di Desa Aeng Tong-Tong, Sumenep, Jawa Timur — pusat pembuatan keris terbesar di Indonesia.
      </p>
      <div class="ratio ratio-16x9 rounded-4 shadow-sm">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.935203721214!2d113.90177297499542!3d-7.005531570808933!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd78f93c3b0a6f5%3A0x73f34b2e03cf3d35!2sAeng%20Tong-Tong%2C%20Kec.%20Saronggi%2C%20Kabupaten%20Sumenep%2C%20Jawa%20Timur!5e0!3m2!1sid!2sid!4v1700060000000!5m2!1sid!2sid"
          allowfullscreen=""
          loading="lazy"
        ></iframe>
      </div>
    </div>
  </div>
</section>


  <!-- FOOTER -->
  <?php include 'footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
