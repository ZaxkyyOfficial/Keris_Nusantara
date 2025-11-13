<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Landing Page - Keris Aeng Tong Tong</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    />
    <link rel="stylesheet" href="./assets/css/style.css" />
  </head>
  <body>
    <nav class="navbar navbar-expand-lg bg-white shadow-sm py-3">
      <div class="container">
        <a
          class="navbar-brand d-flex align-items-center"
          href="style_home.html"
        >
          <img src="./assets/images/trasnparantnonamelogo.png" alt="Logo Keris Lelang" width="35" class="me-2" />
          <span class="fw-semibold">Keris Lelang</span>
        </a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarNav"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div
          class="collapse navbar-collapse justify-content-end"
          id="navbarNav"
        >
          <ul class="navbar-nav align-items-center">
            <li class="nav-item">
              <a class="nav-link active" href="index.php">Beranda</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="about.php">Tentang</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#produk">Produk</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#testimoni">Testimoni</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="kontak.php">Kontak</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php">Lelang</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php">Masuk</a>
            </li>
            <li class="nav-item">
              <a
                href="register.php"
                class="btn btn-dark btn-sm ms-2"
                role="button"
              >
                Daftar
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <section class="hero py-5 hero-background"> 
    <img 
        src="./assets/images/masjid.jpeg" 
        alt="Masjid Sumenep Background" 
        class="hero-img-bg" 
    />
    
        <div class="container">
            <div class="row align-items-center justify-content-center text-start">
                <div class="col-lg-8 text-white"> 
                    <h1 class="fw-bold mb-3">
                    Pelelangan Keris Cipta <br />
                    Karya Dari Desa Aeng Tong <br />
                    Tong Sumenep
                    </h1>
                    <p class="mb-4"> Situs ini menyediakan berbagai koleksi keris autentik hasil karya
                    perajin Desa Aeng Tong-tong, Sumenep, yang dilelang secara terbuka
                    untuk pecinta budaya dan kolektor.
                    </p>
                        <button class="btn btn-dark px-4" onclick="navigateToPage()">
                    Pelajari Lebih Lanjut
                        </button>
                </div>
            </div>
        </div>
</section>

    <section class="about-section py-5 bg-white" id="tentang">
      <div class="container">
        <h2 class="fw-bold mb-4">Tentang</h2>
        <div class="row g-4 align-items-center">
          <div class="col-lg-6">
            <h3 class="fw-semibold mb-3">Keris Sumenep</h3>
            <p class="text-secondary mb-4">
              Keris Sumenep adalah keris khas dari Sumenep, Madura, yang
              terkenal karena sejarah panjang, filosofi mendalam, serta
              keindahan ukirannya. Setiap bilah keris dibuat dengan ketelitian
              tinggi dan penuh makna simbolik, mencerminkan nilai-nilai
              kehormatan, keberanian, dan kebijaksanaan. Desa Aeng Tong-tong di
              Kecamatan Saronggi menjadi pusat pengrajin keris legendaris,
              menjadikan Sumenep dikenal sebagai "Kota Keris" yang melestarikan
              warisan budaya turun-temurun.
            </p>
            <button class="btn btn-dark px-4" onclick="window.location.href='login.php'">
              Ikuti Lelang
            </button>
          </div>
          <div class="col-lg-6">
            <img
                src="./assets/images/kerisabout.png"
                alt="Keris Sumenep"
                class="img-fluid rounded about-image"
            />
          </div>
        </div>
      </div>
    </section>

    <section class="product-section py-5 bg-white" id="produk">
      <div class="container">
        <h2 class="fw-bold mb-4">Produk</h2>
        <div class="row g-4">
          <div class="col-lg-4 col-md-6">
            <div class="card product-card h-100 border-0">
              <img
                src="./assets/images/keris1.png"
                class="card-img-top"
                alt="Keris Souvenir"
              />
              <div class="card-body">
                <h5 class="card-title">Keris Souvenir/Ekonomis</h5>
                <p class="card-text text-secondary">
                  Mulai Rp 400.000 (empat ratus ribu) hingga Rp 2.000.000 (dua
                  juta rupiah)
                </p>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="card product-card h-100 border-0">
              <img
                src="./assets/images/keris2.png"
                class="card-img-top"
                alt="Keris Menengah"
              />
              <div class="card-body">
                <h5 class="card-title">Keris Menengah</h5>
                <p class="card-text text-secondary">
                  Harganya Rp 5.000.000 (lima juta) hingga Rp 10.000.000
                  (sepuluh juta)
                </p>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="card product-card h-100 border-0">
              <img
                src="./assets/images/keris3.png"
                class="card-img-top"
                alt="Keris Istimewa"
              />
              <div class="card-body">
                <h5 class="card-title">Keris Istimewa/Mahakarya</h5>
                <p class="card-text text-secondary">
                  Puluhan juta rupiah hingga miliaran Rupiah, bahkan tak
                  ternilai (price less)
                </p>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="card product-card h-100 border-0">
              <img
                src="./assets/images/keris3.png"
                class="card-img-top"
                alt="Keris Istimewa"
              />
              <div class="card-body">
                <h5 class="card-title">Keris Istimewa/Mahakarya</h5>
                <p class="card-text text-secondary">
                  Puluhan juta rupiah hingga miliaran Rupiah, bahkan tak
                  ternilai (price less)
                </p>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="card product-card h-100 border-0">
              <img
                src="./assets/images/keris3.png"
                class="card-img-top"
                alt="Keris Istimewa"
              />
              <div class="card-body">
                <h5 class="card-title">Keris Istimewa/Mahakarya</h5>
                <p class="card-text text-secondary">
                  Puluhan juta rupiah hingga miliaran Rupiah, bahkan tak
                  ternilai (price less)
                </p>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="card product-card h-100 border-0">
              <img
                src="./assets/images/keris3.png"
                class="card-img-top"
                alt="Keris Istimewa"
              />
              <div class="card-body">
                <h5 class="card-title">Keris Istimewa/Mahakarya</h5>
                <p class="card-text text-secondary">
                  Puluhan juta rupiah hingga miliaran Rupiah, bahkan tak
                  ternilai (price less)
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="testimonial-section py-5" id="testimoni">
      <div class="container">
        <h2 class="fw-bold mb-4">Testimoni</h2>
        <div class="row g-4">
          <div class="col-lg-4 col-md-6">
            <div class="card testimonial-card h-100 border-0 shadow-sm">
              <div class="card-body">
                <p class="card-text mb-4">
                  "Ikut lelang 'Aeng Tong-tong' jadi sarana berinvestasi
                  sekaligus ikut melestarikan warisan budaya."
                </p>
                <div class="user-info">
                  <img
                    src="./assets/images/image.png"
                    class="rounded-circle me-3"
                    alt="Rizki Jaya"
                  />
                  <div>
                    <h6 class="mb-0">Rizki Jaya</h6>
                    <small class="text-muted">Pengusaha Properti</small>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="card testimonial-card h-100 border-0 shadow-sm">
              <div class="card-body">
                <p class="card-text mb-4">
                  "Saya bangga bisa memiliki keris pusaka asli buatan Empu
                  Madura. Kualitasnya sangat tinggi dan bernilai seni tinggi."
                </p>
                <div class="user-info">
                  <img
                    src="./assets/images/image.png"
                    class="rounded-circle me-3"
                    alt="Bapak Jaya Ningtias"
                  />
                  <div>
                    <h6 class="mb-0">Bapak Jaya Ningtias</h6>
                    <small class="text-muted">Kolektor Seni</small>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="card testimonial-card h-100 border-0 shadow-sm">
              <div class="card-body">
                <p class="card-text mb-4">
                  "Saya bangga bisa memiliki keris pusaka asli buatan Empu
                  Madura. Kualitasnya sangat tinggi dan bernilai seni tinggi."
                </p>
                <div class="user-info">
                  <img
                    src="./assets/images/image.png"
                    class="rounded-circle me-3"
                    alt="Bapak Jaya Ningtias"
                  />
                  <div>
                    <h6 class="mb-0">Bapak Selamet</h6>
                    <small class="text-muted">Kolektor Seni</small>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="card testimonial-card h-100 border-0 shadow-sm">
              <div class="card-body">
                <p class="card-text mb-4">
                  "Saya bangga bisa memiliki keris pusaka asli buatan Empu
                  Madura. Kualitasnya sangat tinggi dan bernilai seni tinggi."
                </p>
                <div class="user-info">
                  <img
                    src="./assets/images/image.png"
                    class="rounded-circle me-3"
                    alt="Bapak Jaya Ningtias"
                  />
                  <div>
                    <h6 class="mb-0">Bapak Abadi Agus</h6>
                    <small class="text-muted">Kolektor Seni</small>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="card testimonial-card h-100 border-0 shadow-sm">
              <div class="card-body">
                <p class="card-text mb-4">
                  "Saya bangga bisa memiliki keris pusaka asli buatan Empu
                  Madura. Kualitasnya sangat tinggi dan bernilai seni tinggi."
                </p>
                <div class="user-info">
                  <img
                    src="./assets/images/image.png"
                    class="rounded-circle me-3"
                    alt="Bapak Jaya Ningtias"
                  />
                  <div>
                    <h6 class="mb-0">Bapak Aldo Pamuungkas</h6>
                    <small class="text-muted">Kolektor Seni</small>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="card testimonial-card h-100 border-0 shadow-sm">
              <div class="card-body">
                <p class="card-text mb-4">
                  "Kunjungan ke Desa Aeng Tong-Tong memberikan pengalaman baru
                  tentang kerajinan dan filosofi keris."
                </p>
                <div class="user-info">
                  <img
                    src="./assets/images/image.png"
                    class="rounded-circle me-3"
                    alt="Aline Mufid"
                  />
                  <div>
                    <h6 class="mb-0">Aline Mufid</h6>
                    <small class="text-muted">Budayawan</small>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="contact-form-section py-5" id="contact">
      <div class="container">
        <div class="row g-5 align-items-center">
          <div class="col-lg-5">
            <h2 class="fw-bold mb-3 display-5">Saran anda bahagia kami!</h2>
            <p class="text-secondary fs-5">Kami selalu terbuka dengan masukan. Bantu kami menjadi lebih baik dengan memberikan kritik dan saran terbaik Anda!</p>
          </div>

          <div class="col-lg-7">
            <div class="card contact-form-card border-0 shadow-lg p-4 p-md-5">
              <div class="card-body">
                <h3 class="fw-bold mb-4">Masukan dan Saran</h3>
                <form>
                  <div class="row g-4">
                    <div class="col-md-6">
                      <input
                        type="text"
                        class="form-control form-control-underline"
                        placeholder="Nama"
                      />
                    </div>
                    <div class="col-md-6">
                      <input
                        type="email"
                        class="form-control form-control-underline"
                        placeholder="Email"
                      />
                    </div>
                    <div class="col-md-6">
                      <input
                        type="tel"
                        class="form-control form-control-underline"
                        placeholder="No. Telepon"
                      />
                    </div>
                    <div class="col-md-6">
                      <input
                        type="text"
                        class="form-control form-control-underline"
                        placeholder="Alamat"
                      />
                    </div>
                    <div class="col-12">
                      <textarea
                        class="form-control form-control-box"
                        rows="4"
                        placeholder="Pesan"
                      ></textarea>
                    </div>
                    <div class="col-12 text-end">
                      <button type="submit" class="btn btn-dark px-4">
                        Kirim
                      </button>
                    </div>
                    <div class="col-12">
                      <p class="form-policy-text">
                        Jika mengklik 'kirim' maka anda menyetujui kebijakan
                        kami
                      </p>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <footer class="footer-section pt-5 pb-4">
      <div class="container">
        <h2 class="fw-bold mb-4 text-white">Keris Nusantara</h2>
        <div class="row g-4">
          <div class="col-lg-4 col-md-12">
            <h5 class="fw-semibold mb-3">Desa Keris Aeng Tong - Tong</h5>
            <p class="footer-text">
              Duko, Aeng Tong-tong, Kec. Saronggi, Kabupaten Sumenep, Jawa Timur
              69467
            </p>
            <div class="social-icons mt-3">
              <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
              <a href="#" class="social-icon"><i class="bi bi-linkedin"></i></a>
              <a href="#" class="social-icon"><i class="bi bi-youtube"></i></a>
              <a href="#" class="social-icon"
                ><i class="bi bi-instagram"></i
              ></a>
            </div>
          </div>

          <div class="col-lg-2 col-md-4 col-6 footer-col-bordered">
            <h5 class="fw-semibold mb-3">Informasi</h5>
            <ul class="list-unstyled footer-links">
              <li><a href="#contact">Kontak</a></li>
              <li><a href="#produk">Produk</a></li>
              <li><a href="#testimoni">Testimoni</a></li>
            </ul>
          </div>

          <div class="col-lg-3 col-md-4 col-6 footer-col-bordered">
            <h5 class="fw-semibold mb-3">Lelang</h5>
            <ul class="list-unstyled footer-links">
              <li><a href="login.php">Lelang Langsung</a></li>
              <li><a href="login.php">Lelang Langsung</a></li>
              <li><a href="login.php">Lelang Langsung</a></li>
            </ul>
          </div>

          <div class="col-lg-3 col-md-4 footer-col-bordered">
            <ul class="list-unstyled footer-contact-info">
              <li>
                <i class="bi bi-telephone-fill"></i>
                <span>+62 877-2388-2233</span>
              </li>
              <li>
                <i class="bi bi-envelope-fill"></i>
                <span>aengtongtongcraft@gmail.com</span>
              </li>
              <li>
                <i class="bi bi-instagram"></i>
                <span>@desa_keris_aengtongtong</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
