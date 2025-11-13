<?php
include 'config.php';

// Proses form registrasi
if (isset($_POST['register'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Cek apakah email sudah terdaftar
    $cek_email = mysqli_query($conn, "SELECT * FROM tb_user WHERE email='$email'");
    if (mysqli_num_rows($cek_email) > 0) {
        echo "<script>alert('Email sudah terdaftar, silakan login.'); window.location='login.php';</script>";
    } else {
        $query = mysqli_query($conn, "INSERT INTO tb_user (nama_lengkap, email, password, role) VALUES ('$nama', '$email', '$password', 'user')");
        if ($query) {
            echo "<script>alert('Pendaftaran berhasil! Silakan login.'); window.location='login.php';</script>";
        } else {
            echo "<script>alert('Terjadi kesalahan saat mendaftar.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Daftar - Keris Lelang</title>
    <link rel="stylesheet" href="./assets/css/register.css" />
  </head>

  <body>
    <div class="container">
      <div class="form-section">
        <div class="logo">
          <img
            src="./assets/images/trasnparantnonamelogo.png"
            alt="Logo Keris Lelang"
          />
          <span>Keris Lelang</span>
        </div>

        <h2>Selamat Datang</h2>

        <form method="POST">
          <input 
            type="text" 
            name="nama" 
            placeholder="Nama Lengkap" 
            required 
          />
          <input 
            type="email" 
            name="email" 
            placeholder="Email" 
            required 
          />
          <input
            type="password"
            name="password"
            placeholder="Kata Sandi"
            required
          />
          <button type="submit" name="register" class="submit-btn">Daftar</button>

          <div class="account-link">
            <p>Sudah mempunyai akun? <a href="login.php">Masuk</a></p>
          </div>
        </form>

        <div class="alt-login">
          <p>Daftar dengan cara lain</p>
          <div class="social-icons">
            <img src="./assets/images/google-Icon.png" alt="Google" />
            <img src="./assets/images/apple-icon.png" alt="Apple" />
            <img src="./assets/images/facebook-icon.png" alt="Facebook" />
          </div>
        </div>
      </div>

      <div class="image-section">
        <img
          src="./assets/images/masjid-Jamik-Sumenep.jpg"
          alt="Masjid Sumenep"
        />
      </div>
    </div>
  </body>
</html>
