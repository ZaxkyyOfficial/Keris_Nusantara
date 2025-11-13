<?php
include 'config.php';
session_start();

// Ambil data user yang sedang login
$nama_pengguna = isset($_SESSION['nama_lengkap']) ? $_SESSION['nama_lengkap'] : null;

// Ambil data lelang dari database (PERBAIKAN QUERY)
$query_lelang = mysqli_query($conn, "
    SELECT 
        l.lelang_id,
        l.status AS status_lelang,
        l.tanggal_lelang,
        l.waktu_mulai,
        l.waktu_selesai,
        k.keris_id,
        k.nama_keris,
        k.foto,
        k.harga_awal,
        u.nama_lengkap AS empu
    FROM tb_lelang l
    JOIN tb_keris k ON l.keris_id = k.keris_id
    JOIN tb_user u ON k.empu_id = u.user_id
    ORDER BY l.lelang_id DESC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Beranda - Keris Lelang</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="./assets/css/lelang.css" />

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .auction-card {
            cursor: pointer;
            transition: 0.3s;
        }

        .auction-card:hover {
            transform: scale(1.02);
        }

        .status-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            padding: 6px 12px;
            color: white;
            border-radius: 5px;
            font-size: 13px;
        }
    </style>
</head>

<body>

<!-- NAVBAR (tetap sesuai file kamu) -->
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
        <li class="nav-item"><a class="nav-link" href="about1.php">Tentang</a></li>
        <li class="nav-item"><a class="nav-link" href="kontak1.php">Kontak</a></li>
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

              <?php if ($_SESSION['role'] == 'empu'): ?>
                <li><a class="dropdown-item" href="tambah_lelang.php"><i class="bi bi-plus-circle me-2"></i>Tambah Lelang</a></li>
                <li><a class="dropdown-item" href="daftar_lelang_empu.php"><i class="bi bi-list-task me-2"></i>Daftar Lelang Saya</a></li>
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

<div style="height: 85px;"></div>

<!-- SEARCH -->
<section class="search-section py-4 bg-light">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 text-center">
        <h2 class="fw-bold mb-3">Cari Lelang</h2>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-search"></i></span>
          <input type="text" class="form-control form-control-lg" placeholder="Masukkan nama keris atau empu...">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- DAFTAR LELANG -->
<section class="auction-section py-5 bg-white">
  <div class="container">
    <h3 class="fw-bold mb-4">Keris Antik</h3>

    <div class="row g-4">

      <?php if (mysqli_num_rows($query_lelang) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($query_lelang)): ?>

          <?php
            $badge = "bg-secondary";
            if ($row['status_lelang'] == "sedang berlangsung") $badge = "bg-success";
            else if ($row['status_lelang'] == "belum dimulai") $badge = "bg-warning";
            else if ($row['status_lelang'] == "berakhir") $badge = "bg-danger";
          ?>

          <div class="col-lg-4 col-md-6">
            <div class="card auction-card h-100 shadow-sm"
                 onclick="window.location.href='lelang_detail.php?id=<?= $row['lelang_id'] ?>'">

              <div class="card-img-container position-relative">
                <img src="<?= !empty($row['foto']) ? './uploads/' . $row['foto'] : './assets/images/keris1.png' ?>"
                     class="card-img-top"
                     style="height:260px; object-fit:cover;">

                <span class="status-badge <?= $badge ?>">
                  <?= ucfirst($row['status_lelang']) ?>
                </span>
              </div>

              <div class="card-body">
                <h5 class="card-title fw-bold"><?= htmlspecialchars($row['nama_keris']) ?></h5>
                <p class="card-text text-muted mb-2"><?= htmlspecialchars($row['empu']) ?></p>
                <p class="card-price fw-semibold">Rp <?= number_format($row['harga_awal'], 0, ',', '.') ?></p>
              </div>

              <div class="card-footer">
                <span><i class="bi bi-calendar3"></i> <?= date('d M Y', strtotime($row['tanggal_lelang'])) ?></span>
                <span class="ms-2"><i class="bi bi-clock"></i> <?= $row['waktu_mulai'] ?> - <?= $row['waktu_selesai'] ?></span>
              </div>
            </div>
          </div>

        <?php endwhile; ?>
      <?php else: ?>
        <p class="text-center text-muted">Belum ada data lelang tersedia.</p>
      <?php endif; ?>

    </div>
  </div>
</section>

<!-- FOOTER -->
<?php include "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
