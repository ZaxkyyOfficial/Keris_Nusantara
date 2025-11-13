<?php
include 'config.php';
session_start();

// Jika tombol login ditekan
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Cek apakah email ada di database
    $query = mysqli_query($conn, "SELECT * FROM tb_user WHERE email='$email'");
    $data = mysqli_fetch_assoc($query);

    if ($data && password_verify($password, $data['password'])) {
        // Simpan sesi pengguna
        $_SESSION['user_id'] = $data['user_id'];
        $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
        $_SESSION['role'] = $data['role'];

        echo "<script>alert('Login berhasil! Selamat datang, {$data['nama_lengkap']}'); window.location='lelang.php';</script>";
    } else {
        echo "<script>alert('Email atau kata sandi salah!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - Keris Lelang</title>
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

        <h2>Selamat Datang Kembali</h2>

        <form method="POST">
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
          <button type="submit" name="login" class="submit-btn">Masuk</button>

          <div class="account-link">
            <p>Belum mempunyai akun? <a href="register.php">Daftar</a></p>
          </div>
        </form>

        <div class="alt-login">
          <p>Masuk dengan cara lain</p>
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
