<?php
include 'config.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'empu') {
  header("Location: login.php");
  exit();
}

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM tb_keris WHERE keris_id='$id'");
echo "<script>alert('Lelang berhasil dihapus!');window.location='daftar_lelang_empu.php';</script>";
?>
