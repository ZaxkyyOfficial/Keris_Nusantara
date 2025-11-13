<?php
include 'config.php';
session_start();

$q = mysqli_query($conn, "
    SELECT p.*, u.nama_lengkap, k.nama_keris 
    FROM tb_pemenang p
    JOIN tb_lelang l ON p.lelang_id = l.lelang_id
    JOIN tb_keris k ON l.keris_id = k.keris_id
    JOIN tb_user u ON p.user_id = u.user_id
    ORDER BY p.tanggal_menang DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Daftar Pemenang</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container py-5">
    <h2 class="fw-bold mb-4">Daftar Pemenang Lelang</h2>

    <table class="table table-striped text-center">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Keris</th>
                <th>Pemenang</th>
                <th>Harga Menang</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; while($d=mysqli_fetch_assoc($q)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $d['nama_keris'] ?></td>
                <td><?= $d['nama_lengkap'] ?></td>
                <td>Rp <?= number_format($d['harga_menang'],0,',','.') ?></td>
                <td><?= $d['tanggal_menang'] ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>
