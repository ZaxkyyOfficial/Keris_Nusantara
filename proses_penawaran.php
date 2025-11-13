<?php
include 'config.php';
session_start();

$lelang_id = $_POST['lelang_id'];
$user_id   = $_POST['user_id'];
$harga     = $_POST['harga_tawaran'];

mysqli_query($conn, "
    INSERT INTO tb_penawaran (lelang_id, user_id, harga_tawaran, waktu_tawar)
    VALUES ('$lelang_id', '$user_id', '$harga', NOW())
");

echo "<script>alert('Penawaran berhasil!');window.location='lelang_detail.php?id=$lelang_id';</script>";
