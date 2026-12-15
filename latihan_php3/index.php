<?php
//menyertakan code dari file koneksi.php
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Daily Journal</title>

    
    <link rel="icon" href="img/logobaru.avif" type="logo"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
  </head>
  <body>
    <!-- Navigasi -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
      <div class="container">
        <a class="navbar-brand" href="#">Daily Journal</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
            <li class="nav-item">
              <a class="nav-link" href="#">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#article">Article</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#gallery">Gallery</a>
            </li>
            <li>
              <a class="nav-link" href="#schedule">Schedule</a>
            </li>
            <li>
              <a class="nav-link" href="#profile">Profile</a>
            </li>
            <li>
              <a class="nav-link" href="login.php" target="_blank">login</a>
            </li>
          </ul>
        </div>
        <button class="btn btn-outline-secondary btn-sm" id="themeToggle" aria-label="Ganti Tema">
          <i class="bi bi-moon-fill" id="themeIcon"></i>
        </button>
      </div>
    </nav>

    <!-- Hero -->
    <section id="hero" class="text-center p-5 bg-primary-subtle text-md-start">
      <div class="container">
        <div class="d-md-flex flex-md-row-reverse align-items-center">
          <img src="img/banner.jpg" alt="banner" class="img-fluid" width="300" />
          <div>
            <h1 class="fw-bold display-4">Laman yang berisi penuh dengan tulisan</h1>
            <h4 class="lead display-6">Hai, Silakan liat coretan, pikiran, dan refleksi hidupku</h4>
            <span id="tanggal"></span>
            <span id="jam"></span>
          </div>
        </div>
      </div>
    </section>

    <!-- Article Begin -->
    <section id="article" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Article</h1>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
          <?php
          $sql = "SELECT * FROM article ORDER BY tanggal DESC";
          $hasil = mysqli_query($conn, $sql);

          while ($row = $hasil->fetch_assoc()){
          ?>
          <!-- col begin -->
          <div class="col">
            <div class="card h-100">
              <img src="img/<?= $row['gambar']?>" class="card-img-top object-fit-cover" style="height: 200px;" alt="..." />
              <div class="card-body">
                <h5 class="card-title"><?= $row['judul']?></h5>
                <p class="card-text">
                  <?= $row['isi']?>
                </p>
              </div>
              <div class="card-footer">
                <small class="text-body-secondary"><?= $row['tanggal']?></small>
              </div>
            </div>
          </div>
          <!--  col end -->
          <?php
          }
          ?>
        </div>
      </div>
    </section>
    <!-- Article End -->

    <!-- Gallery -->
    <section id="gallery" class="text-center p-5 bg-primary-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Gallery</h1>
        <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6 text-center">
        <div id="carouselExample" class="carousel slide">
            <div class="carousel-inner">
                <div class="carousel-item active">
                <img src="img/coding.jpg" class="d-block w-100" alt="..." />
                </div>
                <div class="carousel-item">
                <img src="img/lawu.jpg" class="d-block w-100" alt="..." />
                </div>
                <div class="carousel-item">
                <img src="img/kotalama.jpg" class="d-block w-100" alt="..." />
                </div>
                <div class="carousel-item">
                <img src="img/tugumuda.jpg" class="d-block w-100" alt="..." />
                </div>
                <div class="carousel-item">
                <img src="img/sunset.jpg" class="d-block w-100" alt="..." />
                </div>
            </div>
            <button
                class="carousel-control-prev"
                type="button"
                data-bs-target="#carouselExample"
                data-bs-slide="prev"
            >
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button
                class="carousel-control-next"
                type="button"
                data-bs-target="#carouselExample"
                data-bs-slide="next"
            >
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
            </div>
            </div>
            </div>
      </div>
    </section>

    <!-- Schedule -->
    <section id="schedule" class="text-center p-5">
    <div class="container">
        <h1 class="fw-bold display-4 pb-3">Jadwal Kuliah & Kegiatan Mahasiswa</h1>
        <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">
          <div class="col">
            <div class="card h-100 border-primary">
                <h5 class="card-header bg-primary text-white">Senin</h5>
                <div class="card-body d-flex justify-content-center align-items-center">
                  <div class="card-text">
                    <h4>09:30 - 12:00</h4>
                    <p class="mb-0">Logika Informatika</p>
                    <p>Ruang H.3.1</p>
                    <h4>14:10 - 15:30</h4>
                    <p class="mb-0">Basis Data</p>
                    <p>Ruang H.3.1</p>
                  </div>
                </div>
            </div>
          </div>
           <div class="col">
            <div class="card h-100 border-success">
                <h5 class="card-header bg-success text-white">Selasa</h5>
                <div class="card-body d-flex justify-content-center align-items-center">
                  <div class="card-text">
                    <h4>07:00 - 09:30</h4>
                    <p class="mb-0">Sistem Operasi</p>
                    <p>Ruang H.3.1</p>
                    <h4>12:30 - 15:00</h4>
                    <p class="mb-0">Rekayasa Perangkat Lunak</p>
                    <p>Ruang H.5.8</p>
                  </div>
                </div>
            </div>
          </div>
           <div class="col">
             <div class="card h-100 border-danger">
                <h5 class="card-header bg-danger text-white">Rabu</h5>
                <div class="card-body d-flex justify-content-center align-items-center">
                  <div class="card-text">
                    <h4>09:30 - 12:00</h4>
                    <p class="mb-0">Kriptografi</p>
                    <p>Ruang H.7.2</p>
                    <h4>12:30 - 15:00</h4>
                    <p class="mb-0">Pemrograman Berbasis Web</p>
                    <p>Ruang H.7.1</p>
                    <h4>16:20 - 18:00</h4>
                    <p class="mb-0">Basis Data</p>
                    <p>Ruang D.3.M</p>
                  </div>
                </div>
            </div>
          </div>
           <div class="col">
            <div class="card h-100 border-warning">
                <h5 class="card-header bg-warning text-white">Kamis</h5>
                <div class="card-body d-flex justify-content-center align-items-center">
                  <div class="card-text">
                    <h4>Tidak ada jadwal perkuliahan</h4>
                  </div>
                </div>
            </div>
          </div>
           <div class="col">
            <div class="card h-100 border-info">
                <h5 class="card-header bg-info text-white">Jumat</h5>
                <div class="card-body d-flex justify-content-center align-items-center">
                  <div class="card-text">
                    <h4>09:30 - 12:00</h4>
                    <p class="mb-0">Probabilitas dan Statistik</p>
                    <p>Ruang H.3.2</p>
                    <h4>12:30 - 15:00</h4>
                    <p class="mb-0">Data Mining</p>
                    <p>Ruang H.5.6</p>
                  </div>
              </div>
            </div>
           </div>
             <div class="col">
              <div class="card h-100 border-secondary">
                  <h5 class="card-header bg-secondary text-white">Sabtu</h5>
                  <div class="card-body d-flex justify-content-center align-items-center">
                    <div class="card-text">
                      <h4>05:30 - 07:00</h4>
                      <p class="mb-0">Olahraga</p>
                      <p>Stadion lomba tri juang</p>
                      <h4>15:00 - 18:00</h4>
                      <p class="mb-0">Belajar</p>
                      <p>Kopi Kenangan</p>
                    </div>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="card h-100 border-black">
                  <h5 class="card-header bg-black text-white">Minggu</h5>
                  <div class="card-body d-flex justify-content-center align-items-center">
                    <div class="card-text">
                      <h4>05:30 - 07:00</h4>
                      <p class="mb-0">CFD</p>
                      <p>Simpang Lima</p>
                    </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Profile -->
    <section id="profile" class="p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3 text-center">Profile</h1>
       <div class="card h-100 w-100 bg-body-tertiary border-0 p-4 mx-auto" style="box-shadow: 2px 2px 5px rgba(56, 55, 55, 0.5);">
        <div class="d-flex flex-column flex-md-row gap-4 align-items-center">
          <img src="img/yanu.jpeg" alt="yanu" class="rounded-circle mx-5" style="width: 200px; height: 200px; object-fit: cover;" />
          <div class="w-100 table-responsive">
            <div class="w-100 text-center"><h1 class="fw-bold mb-3 align-items-center">Yanuar Rizqi Kuncorojati</h1></div>
            <hr class="border-5 border-black w-100 d-block d-md-none">
            <table class="table table-borderless align-middle m-0">
              <tbody>
                <tr>
                  <td class="fw-bold fs-7 text-secondary" style="width: 30%;">NIM</td>
                  <td class="fw-bold text-secondary text-center" style="width: 5%;">:</td>
                  <td class="fs-6">A11.2025.16402</td>
                </tr>
                <tr>
                  <td class="fw-bold fs-7 text-secondary">Program Studi</td>
                  <td class="fw-bold text-secondary text-center">:</td>
                  <td class="fs-6">Teknik Informatika</td>
                </tr>
                <tr>
                  <td class="fw-bold fs-7 text-secondary">Email</td>
                  <td class="fw-bold text-secondary text-center">:</td>
                  <td class="fs-6">yanuarrizqi@gmail.com</td>
                </tr>
                <tr>
                  <td class="fw-bold fs-7 text-secondary">Telepon</td>
                  <td class="fw-bold text-secondary text-center">:</td>
                  <td class="fs-6">+62882005250935</td>
                </tr>
                <tr>
                  <td class="fw-bold fs-7 text-secondary">Alamat</td>
                  <td class="fw-bold text-secondary text-center">:</td>
                  <td class="fs-6">Jl. Krokosono No. 123, Kota Semarang</td>
                </tr>
              </tbody>
            </table>
          </div>
          </div>
        </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="text-center p-5">
        <div>
            <a href="https://www.instagram.com/yanuarrizzki/"><i class="bi bi-instagram h2 p-2 text-dark"></i></a>
            <a href="https://wa.me/+628124713955"><i class="bi bi-whatsapp h2 p-2 text-dark"></i></a>
            <a href="https://github.com/yanuarizz"><i class="bi bi-github h2 p-2 text-dark"></i></a>
        </div>
        <div>Yanuar Rizqi Kuncorojati &copy; 2026</div>
    </footer>
    <button
      id="backToTop"
      class="btn btn-primary rounded-circle position-fixed bottom-0 end-0 m-3"
    >
      <i class="bi bi-arrow-up" title="Back to Top"></i>
    </button>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
    <script type="text/javascript">
      function tampilWaktu() {
        const waktu = new Date();
    
        const tanggal = waktu.getDate();
        const bulan = waktu.getMonth();
        const tahun = waktu.getFullYear();
        const jam = waktu.getHours();
        const menit = waktu.getMinutes();
        const detik = waktu.getSeconds();

        const arrBulan = ["1", "2", "3", "4","5","6","7","8","9","10","11","12"];

        const tanggal_full = tanggal + "/" + arrBulan[bulan] + "/" + tahun;
        const jam_full = jam + ":" + menit + ":" + detik;
        
        document.getElementById("tanggal").innerHTML = tanggal_full;
        document.getElementById("jam").innerHTML = jam_full;

        console.log(tanggal_full);
        console.log(jam_full);
        console.log(arrBulan[bulan]);
        console.log(waktu);

        document.getElementById("tanggal").innerHTML = tanggal_full;
        document.getElementById("jam").innerHTML = jam_full;
      }
    
      setInterval(tampilWaktu, 1000);
  </script>
  <script type="text/javascript"> 
    const backToTop = document.getElementById("backToTop");

    window.addEventListener("scroll", function () {
            if (window.scrollY > 300) {
            backToTop.classList.remove("d-none");
            backToTop.classList.add("d-block");
            } 
            else {
            backToTop.classList.remove("d-block");
            backToTop.classList.add("d-none");
          }
        });

    backToTop.addEventListener("click", function () {
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
  </script>
  <script>
    const btn = document.getElementById("themeToggle");
    const icon = document.getElementById("themeIcon");
    const html = document.documentElement;

    function setTheme(theme) {
      html.setAttribute("data-bs-theme", theme);
      localStorage.setItem("theme", theme);
      icon.className = theme === "dark" ? "bi bi-sun-fill" : "bi bi-moon-fill";
    }

    const savedTheme = localStorage.getItem("theme") || "light";
    setTheme(savedTheme);

    btn.addEventListener("click", () => {
      const currentTheme = html.getAttribute("data-bs-theme");
      const nextTheme = currentTheme === "dark" ? "light" : "dark";
      setTheme(nextTheme);
    });
  </script>
  </body>
</html>