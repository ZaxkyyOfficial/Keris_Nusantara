<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
$nama_pengguna = isset($_SESSION['nama_lengkap']) ? $_SESSION['nama_lengkap'] : null;
$role = isset($_SESSION['role']) ? $_SESSION['role'] : null;
?>

<nav class="navbar navbar-expand-lg bg-white shadow-sm py-3 fixed-top">
  <div class="container">
    <!-- LOGO -->
    <a class="navbar-brand d-flex align-items-center" href="lelang.php">
      <img src="./assets/images/trasnparantnonamelogo.png" alt="Logo" width="35" class="me-2" />
      <span class="fw-semibold">Keris Lelang</span>
    </a>

    <!-- TOGGLER -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- NAVIGATION -->
    <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'lelang.php' ? 'active fw-bold' : '' ?>" href="lelang.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'about1.php' ? 'active fw-bold' : '' ?>" href="about1.php">Tentang</a></li>
        <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'kontak1.php' ? 'active fw-bold' : '' ?>" href="kontak1.php">Kontak</a></li>
        <!-- <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'lelang.php' ? 'active fw-bold' : '' ?>" href="lelang.php">Lelang</a></li> -->
      </ul>

      <!-- ICON MENU -->
      <ul class="navbar-nav d-flex align-items-center">
        <?php if ($role == 'user'): ?>
          <li class="nav-item">
            <a class="nav-link" href="#" aria-label="Dompet"><i class="bi bi-wallet2 fs-5"></i></a>
          </li>
        <?php endif; ?>

        <?php if ($role == 'empu'): ?>
          <li class="nav-item">
            <a class="nav-link" href="tambah_lelang.php" aria-label="Tambah Lelang">
            </a>
          </li>
        <?php endif; ?>

        <!-- DROPDOWN USER -->
        <li class="nav-item ms-2 dropdown">
          <a class="nav-link" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-person-circle fs-4"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-end shadow-sm">
            <?php if ($nama_pengguna): ?>
              <li><h6 class="dropdown-header text-capitalize"><?= htmlspecialchars($nama_pengguna) ?> <span class="badge bg-secondary"><?= $role ?></span></h6></li>

              <?php if ($role == 'empu'): ?>
                <li><a class="dropdown-item" href="tambah_lelang.php"><i class="bi bi-plus-circle me-2"></i>Tambah Lelang</a></li>
                <li><a class="dropdown-item" href="daftar_lelang_empu.php"><i class="bi bi-list-task me-2"></i>Daftar Lelang Saya</a></li>
                <li><hr class="dropdown-divider"></li>
              <?php endif; ?>

              <?php if ($role == 'user'): ?>
                <li><a class="dropdown-item" href="profil.php"><i class="bi bi-person-lines-fill me-2"></i>Profil Saya</a></li>
                <li><a class="dropdown-item" href="riwayat_bid.php"><i class="bi bi-clock-history me-2"></i>Riwayat Bid</a></li>
                <li><hr class="dropdown-divider"></li>
              <?php endif; ?>

              <?php if ($role == 'admin'): ?>
                <li><a class="dropdown-item" href="admin_dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard Admin</a></li>
                <li><hr class="dropdown-divider"></li>
              <?php endif; ?>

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

<!-- Spacer biar konten gak ketutupan navbar -->
<div style="height: 85px;"></div>
