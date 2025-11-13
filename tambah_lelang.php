<?php
include 'config.php';
session_start();

// Cek apakah empu sudah login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'empu') {
  echo "<script>alert('Akses ditolak! Hanya empu yang bisa menambahkan lelang.');window.location='login.php';</script>";
  exit;
}

$empu_id = $_SESSION['user_id'];
$nama_pengguna = $_SESSION['nama_lengkap'];

// Jika form disubmit
if (isset($_POST['simpan'])) {
  $nama_keris = mysqli_real_escape_string($conn, $_POST['nama_keris']);
  $deskripsi  = mysqli_real_escape_string($conn, $_POST['deskripsi']);
  $harga_awal = floatval($_POST['harga_awal']);
  $tanggal_mulai = $_POST['tanggal_mulai'];
  $tanggal_selesai = $_POST['tanggal_selesai'];
  $waktu_mulai = $_POST['waktu_mulai'];
  $waktu_selesai = $_POST['waktu_selesai'];
  $status = 'sedang berlangsung';

  // Upload foto
  $foto = '';
  if (!empty($_FILES['foto']['name'])) {
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir);
    $foto_name = time() . '_' . basename($_FILES['foto']['name']);
    $target_file = $target_dir . $foto_name;
    move_uploaded_file($_FILES['foto']['tmp_name'], $target_file);
    $foto = $foto_name;
  }

  // Simpan ke tb_keris
  $sql_keris = "INSERT INTO tb_keris (nama_keris, empu_id, deskripsi, foto, harga_awal, tanggal_mulai, tanggal_selesai, status)
                VALUES ('$nama_keris', $empu_id, '$deskripsi', '$foto', $harga_awal, '$tanggal_mulai', '$tanggal_selesai', '$status')";
  $result_keris = mysqli_query($conn, $sql_keris);

  if ($result_keris) {
    $keris_id = mysqli_insert_id($conn);

    // Simpan ke tb_lelang
    $sql_lelang = "INSERT INTO tb_lelang (keris_id, tanggal_lelang, waktu_mulai, waktu_selesai, status, dibuat_oleh)
                   VALUES ($keris_id, '$tanggal_mulai', '$waktu_mulai', '$waktu_selesai', '$status', $empu_id)";
    mysqli_query($conn, $sql_lelang);

    echo "<script>alert('Lelang berhasil ditambahkan!');window.location='lelang.php';</script>";
  } else {
    echo "<script>alert('Gagal menambahkan lelang.');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tambah Lelang - Keris Lelang</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
    }
    .card {
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container py-5">
  <div class="card border-0 shadow-sm p-4">
    <h3 class="fw-bold mb-4 text-center">Tambah Lelang Keris Baru</h3>

    <form method="POST" enctype="multipart/form-data">
      <div class="row">
        <div class="col-md-6">
          <div class="mb-3">
            <label class="form-label">Nama Keris</label>
            <input type="text" name="nama_keris" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" rows="5" class="form-control" placeholder="Tuliskan deskripsi keris..." required></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Harga Awal</label>
            <input type="number" name="harga_awal" class="form-control" min="0" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Foto Keris</label>
            <input type="file" name="foto" accept="image/*" class="form-control">
          </div>
        </div>

        <div class="col-md-6">
          <div class="mb-3">
            <label class="form-label">Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Waktu Mulai</label>
            <input type="time" name="waktu_mulai" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Waktu Selesai</label>
            <input type="time" name="waktu_selesai" class="form-control" required>
          </div>

          <button type="submit" name="simpan" class="btn btn-dark w-100 mt-3">
            <i class="bi bi-plus-circle"></i> Tambahkan Lelang
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
