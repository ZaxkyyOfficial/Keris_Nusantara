<?php
include 'config.php';
session_start();

// pastikan keris_id masuk
if (!isset($_GET['id'])) {
    header("Location: lelang.php");
    exit;
}

$keris_id = $_GET['id'];

// ambil data lelang berdasarkan keris_id
$lelang = mysqli_query($conn, "
    SELECT l.*, k.nama_keris, k.deskripsi, k.foto, k.harga_awal,
           u.nama_lengkap AS empu
    FROM tb_lelang l
    JOIN tb_keris k ON l.keris_id = k.keris_id
    JOIN tb_user u ON k.empu_id = u.user_id
    WHERE k.keris_id = '$keris_id'
    LIMIT 1
");

$data = mysqli_fetch_assoc($lelang);

// jika lelang tidak ada
if (!$data) {
    echo "<script>alert('Lelang tidak ditemukan!');window.location='lelang.php';</script>";
    exit;
}

$lelang_id = $data['lelang_id'];

// ambil tawaran tertinggi
$qMax = mysqli_query($conn, "
    SELECT MAX(harga_tawaran) AS max_bid 
    FROM tb_penawaran 
    WHERE lelang_id = '$lelang_id'
");
$max_bid = mysqli_fetch_assoc($qMax)['max_bid'] ?? $data['harga_awal'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Lelang - <?= $data['nama_keris'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container py-5">
    <div class="row g-4">

        <div class="col-lg-5">
            <img src="<?= !empty($data['foto']) ? './uploads/'.$data['foto'] : './assets/images/keris1.png' ?>" 
                 class="img-fluid rounded shadow" />
        </div>

        <div class="col-lg-7">
            <h2 class="fw-bold"><?= $data['nama_keris'] ?></h2>
            <p class="text-muted">Empu: <?= $data['empu'] ?></p>

            <p><?= nl2br($data['deskripsi']) ?></p>

            <h5>Harga Awal: Rp <?= number_format($data['harga_awal'],0,',','.') ?></h5>
            <h5>Penawaran Tertinggi: 
                <span class="text-success">Rp <?= number_format($max_bid,0,',','.') ?></span>
            </h5>

            <!-- Form Penawaran untuk USER -->
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'user'): ?>
                <form method="POST" action="proses_penawaran.php" class="mt-4">
                    <input type="hidden" name="lelang_id" value="<?= $lelang_id ?>">
                    <input type="hidden" name="user_id" value="<?= $_SESSION['user_id'] ?>">

                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" name="harga_tawaran" class="form-control" 
                               placeholder="Masukkan tawaran" min="<?= $max_bid + 1000 ?>" required>
                    </div>

                    <button class="btn btn-dark w-100 mt-3">Kirim Penawaran</button>
                </form>
            <?php endif; ?>

            <!-- Tombol tentukan pemenang untuk EMPU -->
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'empu'): ?>
                <a href="proses_pemenang.php?id=<?= $lelang_id ?>" 
                   class="btn btn-success w-100 mt-4"
                   onclick="return confirm('Tentukan pemenang lelang ini?')">
                   Tentukan Pemenang
                </a>
            <?php endif; ?>

        </div>
    </div>

    <hr class="my-5">

    <h4 class="fw-bold mb-3">Riwayat Penawaran</h4>
    <table class="table table-bordered text-center">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>User</th>
                <th>Harga Tawaran</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            $penawaran = mysqli_query($conn, "
                SELECT p.*, u.nama_lengkap FROM tb_penawaran p
                JOIN tb_user u ON p.user_id = u.user_id
                WHERE p.lelang_id = '$lelang_id'
                ORDER BY p.harga_tawaran DESC
            ");

            if (mysqli_num_rows($penawaran) == 0):
            ?>
                <tr><td colspan="4" class="text-muted">Belum ada penawaran</td></tr>
            <?php else: ?>
                <?php while($row = mysqli_fetch_assoc($penawaran)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['nama_lengkap'] ?></td>
                        <td>Rp <?= number_format($row['harga_tawaran'],0,',','.') ?></td>
                        <td><?= $row['waktu_tawar'] ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php endif; ?>
        </tbody>
    </table>

</div>

<?php include 'footer.php'; ?>

</body>
</html>
