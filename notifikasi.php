<?php
include 'config.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];
// Ambil notifikasi dari tabel tb_notifikasi (buat tabel: id, user_id, pesan, waktu, baca)
$query = mysqli_query($conn, "SELECT * FROM tb_notifikasi WHERE user_id='$user_id' ORDER BY waktu DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Notifikasi – Keris Lelang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="./assets/css/lelang.css" />
</head>
<body>
  <?php include 'navbar.php'; ?>
  <section class="py-5">
    <div class="container">
      <h2 class="fw-bold mb-4">Notifikasi Saya</h2>
      <?php if (mysqli_num_rows($query) > 0): ?>
        <ul class="list-group">
          <?php while ($notif = mysqli_fetch_assoc($query)): ?>
            <li class="list-group-item">
              <?= htmlspecialchars($notif['pesan']) ?> <br>
              <small class="text-muted"><?= date('d M Y H:i', strtotime($notif['waktu'])) ?></small>
            </li>
          <?php endwhile; ?>
        </ul>
      <?php else: ?>
        <p class="text-center">Tidak ada notifikasi baru.</p>
      <?php endif; ?>
    </div>
  </section>
  <footer class="footer-section pt-5 pb-4 bg-dark text-white">
    <div class="container">
      <h2 class="fw-bold mb-4">Keris Nusantara</h2>
      <p>Duko, Aeng Tong-tong, …</p>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
