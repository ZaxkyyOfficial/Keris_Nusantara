<?php
include 'config.php';
session_start();

$nama_pengguna = isset($_SESSION['nama_lengkap']) ? $_SESSION['nama_lengkap'] : null;

if (isset($_POST['kirim'])) {
  $nama   = mysqli_real_escape_string($conn, $_POST['nama']);
  $email  = mysqli_real_escape_string($conn, $_POST['email']);
  $pesan  = mysqli_real_escape_string($conn, $_POST['pesan']);

  mysqli_query($conn, "INSERT INTO tb_kontak (nama, email, pesan, waktu) VALUES ('$nama','$email','$pesan', NOW())");
  $berhasil = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kontak – Keris Lelang</title>

  <!-- Bootstrap & Icons -->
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
          <li class="nav-item"><a class="nav-link" href="lelang.php">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="about1.php">Tentang</a></li>
          <li class="nav-item"><a class="nav-link active" href="kontak1.php">Kontak</a></li>
          <!-- <li class="nav-item"><a class="nav-link" href="lelang1.php">Lelang</a></li> -->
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

  <!-- FORM KONTAK -->
  <section class="py-5 bg-light">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
          <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
              <h2 class="fw-bold mb-4 text-center">Hubungi Kami</h2>
              <p class="text-center text-muted mb-4">
                Kirim pesan Anda kepada kami. Kami akan merespons secepatnya.
              </p>

              <form method="POST">
                <div class="mb-3">
                  <label class="form-label fw-semibold">Nama</label>
                  <input type="text" name="nama" class="form-control" placeholder="Masukkan nama Anda" required />
                </div>
                <div class="mb-3">
                  <label class="form-label fw-semibold">Email</label>
                  <input type="email" name="email" class="form-control" placeholder="Masukkan email Anda" required />
                </div>
                <div class="mb-3">
                  <label class="form-label fw-semibold">Pesan</label>
                  <textarea name="pesan" class="form-control" rows="4" placeholder="Tulis pesan Anda..." required></textarea>
                </div>
                <button type="submit" name="kirim" class="btn btn-dark px-4 py-2 fw-semibold">
                  <i class="bi bi-send me-2"></i>Kirim Pesan
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ALERT MODAL -->
  <?php if (!empty($berhasil)): ?>
  <div class="modal fade" id="alertModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title"><i class="bi bi-check-circle me-2"></i>Pesan Terkirim</h5>
        </div>
        <div class="modal-body text-center">
          <p>Terima kasih, pesan Anda telah berhasil dikirim!</p>
        </div>
        <div class="modal-footer border-0 text-center">
          <button type="button" class="btn btn-success w-100" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>
  <script>
    const alertModal = new bootstrap.Modal(document.getElementById('alertModal'));
    alertModal.show();
  </script>
  <?php endif; ?>

  <!-- FOOTER -->
  <?php include 'footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
