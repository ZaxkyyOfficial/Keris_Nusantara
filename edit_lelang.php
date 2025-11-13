<?php
include 'config.php';
session_start();

// Pastikan user empu
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'empu') {
  header("Location: login.php");
  exit();
}

$keris_id = $_GET['id'] ?? 0;

// Ambil data keris & lelang
$query = mysqli_query($conn, "
  SELECT k.*, l.tanggal_lelang, l.waktu_mulai, l.waktu_selesai, l.status AS status_lelang
  FROM tb_keris k
  LEFT JOIN tb_lelang l ON k.keris_id = l.keris_id
  WHERE k.keris_id = '$keris_id'
");

if (mysqli_num_rows($query) == 0) {
  echo "<script>alert('Data lelang tidak ditemukan!');window.location='daftar_lelang_empu.php';</script>";
  exit;
}

$data = mysqli_fetch_assoc($query);

// Update data
if (isset($_POST['update'])) {
  $nama_keris = mysqli_real_escape_string($conn, $_POST['nama_keris']);
  $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
  $harga_awal = mysqli_real_escape_string($conn, $_POST['harga_awal']);
  $tanggal_lelang = $_POST['tanggal_lelang'];
  $waktu_mulai = $_POST['waktu_mulai'];
  $waktu_selesai = $_POST['waktu_selesai'];
  $status_lelang = $_POST['status_lelang'];

  // Upload foto jika ada
  $foto_baru = $data['foto'];
  if (!empty($_FILES['foto']['name'])) {
    $target_dir = "uploads/";
    $foto_baru = time() . "_" . basename($_FILES["foto"]["name"]);
    $target_file = $target_dir . $foto_baru;
    move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file);
  }

  // Update tb_keris
  mysqli_query($conn, "
    UPDATE tb_keris 
    SET nama_keris='$nama_keris', deskripsi='$deskripsi', harga_awal='$harga_awal', foto='$foto_baru'
    WHERE keris_id='$keris_id'
  ");

  // Update atau insert ke tb_lelang
  $cek_lelang = mysqli_query($conn, "SELECT * FROM tb_lelang WHERE keris_id='$keris_id'");
  if (mysqli_num_rows($cek_lelang) > 0) {
    mysqli_query($conn, "
      UPDATE tb_lelang 
      SET tanggal_lelang='$tanggal_lelang', waktu_mulai='$waktu_mulai', waktu_selesai='$waktu_selesai', status='$status_lelang'
      WHERE keris_id='$keris_id'
    ");
  } else {
    $dibuat_oleh = $_SESSION['user_id'];
    mysqli_query($conn, "
      INSERT INTO tb_lelang (keris_id, tanggal_lelang, waktu_mulai, waktu_selesai, status, dibuat_oleh)
      VALUES ('$keris_id','$tanggal_lelang','$waktu_mulai','$waktu_selesai','$status_lelang','$dibuat_oleh')
    ");
  }

  echo "<script>alert('Data lelang berhasil diperbarui!');window.location='daftar_lelang_empu.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Lelang - Keris Lelang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body style="font-family: 'Poppins', sans-serif;">
<?php include 'navbar.php'; ?>

<div class="container py-5">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-dark text-white">
      <h4 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Lelang Keris</h4>
    </div>
    <div class="card-body p-4">
      <form method="POST" enctype="multipart/form-data">
        <!-- Foto -->
        <div class="mb-4 text-center">
          <img src="<?= !empty($data['foto']) ? './uploads/'.$data['foto'] : './assets/images/keris1.png' ?>" 
               width="200" class="rounded mb-3 border shadow-sm" style="object-fit: cover;">
          <div class="mb-3">
            <label class="form-label">Ganti Foto (opsional)</label>
            <input type="file" name="foto" class="form-control" accept="image/*">
          </div>
        </div>

        <!-- Nama -->
        <div class="mb-3">
          <label class="form-label fw-semibold">Nama Keris</label>
          <input type="text" name="nama_keris" class="form-control" value="<?= htmlspecialchars($data['nama_keris']) ?>" required>
        </div>

        <!-- Deskripsi -->
        <div class="mb-3">
          <label class="form-label fw-semibold">Deskripsi</label>
          <textarea name="deskripsi" rows="4" class="form-control"><?= htmlspecialchars($data['deskripsi']) ?></textarea>
        </div>

        <!-- Harga -->
        <div class="mb-3">
          <label class="form-label fw-semibold">Harga Awal</label>
          <input type="number" name="harga_awal" class="form-control" value="<?= $data['harga_awal'] ?>" required>
        </div>

        <!-- Tanggal & Waktu -->
        <div class="row mb-3">
          <div class="col-md-4">
            <label class="form-label fw-semibold">Tanggal Lelang</label>
            <input type="date" name="tanggal_lelang" class="form-control" value="<?= $data['tanggal_lelang'] ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Waktu Mulai</label>
            <input type="time" name="waktu_mulai" class="form-control" value="<?= $data['waktu_mulai'] ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Waktu Selesai</label>
            <input type="time" name="waktu_selesai" class="form-control" value="<?= $data['waktu_selesai'] ?>">
          </div>
        </div>

        <!-- Status -->
        <div class="mb-4">
          <label class="form-label fw-semibold">Status Lelang</label>
          <select name="status_lelang" class="form-select">
            <option value="belum dimulai" <?= ($data['status_lelang'] == 'belum dimulai') ? 'selected' : '' ?>>Belum Dimulai</option>
            <option value="sedang berlangsung" <?= ($data['status_lelang'] == 'sedang berlangsung') ? 'selected' : '' ?>>Sedang Berlangsung</option>
            <option value="berakhir" <?= ($data['status_lelang'] == 'berakhir') ? 'selected' : '' ?>>Berakhir</option>
          </select>
        </div>

        <div class="text-end">
          <a href="daftar_lelang_empu.php" class="btn btn-secondary px-4 me-2"><i class="bi bi-arrow-left"></i> Kembali</a>
          <button type="submit" name="update" class="btn btn-dark px-4"><i class="bi bi-save"></i> Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
