<?php
include 'config.php';
session_start();

// Cek role empu
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'empu') {
  header("Location: login.php");
  exit();
}

$empu_id = $_SESSION['user_id'];

// Ambil semua lelang yang dibuat oleh empu
$query = mysqli_query($conn, "
  SELECT k.keris_id, k.nama_keris, k.harga_awal, k.status, k.foto, 
         l.tanggal_lelang, l.status AS status_lelang
  FROM tb_keris k
  LEFT JOIN tb_lelang l ON k.keris_id = l.keris_id
  WHERE k.empu_id = '$empu_id'
  ORDER BY k.keris_id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Lelang Saya - Keris Lelang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body style="font-family: 'Poppins', sans-serif; background-color: #f9f9f9;">
<?php include 'navbar.php'; ?>

<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Daftar Lelang Saya</h2>
    <a href="tambah_lelang.php" class="btn btn-dark"><i class="bi bi-plus-circle me-1"></i> Tambah Lelang</a>
  </div>

  <div class="card shadow-sm border-0">
    <div class="card-body">
      <table class="table table-striped align-middle text-center">
        <thead class="table-dark">
          <tr>
            <th>No</th>
            <th>Foto</th>
            <th>Nama Keris</th>
            <th>Harga Awal</th>
            <th>Status</th>
            <th>Tanggal Lelang</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($query) > 0): ?>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td>
                  <img src="<?= !empty($row['foto']) ? './uploads/'.$row['foto'] : './assets/images/keris1.png' ?>" 
                       width="70" height="70" class="rounded" style="object-fit: cover;">
                </td>
                <td><?= htmlspecialchars($row['nama_keris']) ?></td>
                <td>Rp <?= number_format($row['harga_awal'], 0, ',', '.') ?></td>
                <td>
                  <?php
                    $status = $row['status_lelang'] ?: 'belum dimulai';
                    $badge = ($status == 'sedang berlangsung') ? 'bg-success' : (($status == 'berakhir') ? 'bg-secondary' : 'bg-warning');
                  ?>
                  <span class="badge <?= $badge ?> text-capitalize"><?= $status ?></span>
                </td>
                <td><?= $row['tanggal_lelang'] ? date('d M Y', strtotime($row['tanggal_lelang'])) : '-' ?></td>
                <td>
                  <a href="edit_lelang.php?id=<?= $row['keris_id'] ?>" class="btn btn-sm btn-primary">
                    <i class="bi bi-pencil-square"></i> Edit
                  </a>
                  <a href="hapus_lelang.php?id=<?= $row['keris_id'] ?>" 
                     onclick="return confirm('Yakin ingin menghapus lelang ini?')" 
                     class="btn btn-sm btn-danger">
                    <i class="bi bi-trash"></i> Hapus
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="7" class="text-center text-muted py-4">Belum ada lelang yang Anda buat.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
