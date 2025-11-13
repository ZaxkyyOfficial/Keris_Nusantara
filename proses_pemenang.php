<?php
include 'config.php';
session_start();

if ($_SESSION['role'] != 'empu') { exit; }

$lelang_id = $_GET['id'];

// ambil penawaran tertinggi
$q = mysqli_query($conn, "
    SELECT * FROM tb_penawaran 
    WHERE lelang_id='$lelang_id'
    ORDER BY harga_tawaran DESC
    LIMIT 1
");

$p = mysqli_fetch_assoc($q);

if (!$p) {
    echo "<script>alert('Belum ada penawaran!');history.back();</script>";
    exit;
}

$user_id = $p['user_id'];
$harga   = $p['harga_tawaran'];

mysqli_query($conn, "
    INSERT INTO tb_pemenang (lelang_id, user_id, harga_menang, tanggal_menang)
    VALUES ('$lelang_id', '$user_id', '$harga', NOW())
");

// update lelang
mysqli_query($conn, "UPDATE tb_lelang SET status='berakhir' WHERE lelang_id='$lelang_id'");

echo "<script>alert('Pemenang berhasil ditentukan!');window.location='daftar_pemenang.php';</script>";
