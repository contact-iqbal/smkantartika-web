<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Rekayasa Perangkat Lunak - SMK Antartika 2</title>

  <link rel="icon" type="image/png" href="img/favicon.png" />
  <link rel="stylesheet" href="/assets/css/style2.css" />
  <link rel="stylesheet" href="/assets/css/style(main).css" />
  <link rel="stylesheet" href="/assets/css/style(DcJHsZx).css" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
  <link href="/style/component.css" rel="stylesheet" />
  
  <style>
    /* Custom styling for RPL page */
    .hero {
      background: linear-gradient(135deg, #1a2237 0%, #2c3e50 100%);
      padding: 120px 0;
      position: relative;
      overflow: hidden;
    }
    
    .hero::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url('/assets/images/backgrounds/background.jpg') center/cover;
      opacity: 0.1;
      z-index: 1;
    }
    
    .hero .container {
      position: relative;
      z-index: 2;
    }
    
    .hero h1 {
      font-size: 3.2rem;
      font-weight: 800;
      margin-bottom: 1.5rem;
    }
    
    .hero .lead {
      font-size: 1.25rem;
      opacity: 0.9;
      margin-bottom: 2rem;
    }
    
    /* Section spacing improvements */
    section {
      padding: 60px 0;
    }
    
    section.bg-light {
      padding: 60px 0;
    }
    
    /* Typography improvements */
    .h2 {
      font-size: 2.2rem;
      font-weight: 700;
      margin-bottom: 1.5rem;
    }
    
    .h4 {
      font-size: 1.3rem;
      font-weight: 600;
      margin-bottom: 1rem;
    }
    
    /* Card improvements */
    .card {
      border: none;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }
    
    .card:hover {
      transform: translateY(-5px);
    }
    
    .card-body {
      padding: 1.5rem;
    }
    
    /* Teacher section improvements */
    .profil-guru {
      margin: 2rem 0;
      gap: 1.5rem;
      max-width: 100%;
    }
    
    .item-profil-guru {
      flex-direction: column;
      align-items: center;
      text-align: center;
      min-width: 150px;
    }
    
    .item-profil-guru h4 {
      font-size: 1.1rem;
      font-weight: 600;
      margin-bottom: 0.5rem;
    }
    
    .item-profil-guru p {
      font-size: 0.9rem;
      color: #6c757d;
    }
    
    /* Button improvements */
    .btn-container {
      justify-content: center;
      margin: 2rem 0;
    }
    
    .btn-primary {
      padding: 12px 30px;
      font-weight: 500;
      border-radius: 8px;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
      .hero h1 {
        font-size: 2.5rem;
      }
      
      .hero .lead {
        font-size: 1.1rem;
      }
      
      .h2 {
        font-size: 1.8rem;
      }
      
      section {
        padding: 40px 0;
      }
    }
  </style>
</head>

<body>
  <?php include '../../includes/components/navbar_secondary.php'; ?>

  <main>
    <!-- Hero Section -->
    <section class="hero">
      <div class="container text-center text-white">
        <h1 class="display-4 fw-bold mb-4 fade-in">Rekayasa Perangkat Lunak</h1>
        <p class="lead mb-5 opacity-90 fade-in-up">
          Jurusan yang membentuk calon programmer dan developer andal untuk dunia digital masa depan.
        </p>
      </div>
    </section>

    <!-- Introduction Section -->
    <section class="bg-white">
      <div class="container">
        <div class="row">
          <div class="col-md-6 mb-4 mb-md-0">
            <h2 class="h2 fw-bold mb-4">Tentang Jurusan RPL</h2>
            <p class="text-muted mb-4">
              Rekayasa Perangkat Lunak (RPL) adalah jurusan yang mempelajari dan mendalami cara pengembangan perangkat lunak,
              mulai dari perencanaan, analisis, desain, pengujian, hingga pemeliharaan sistem dan aplikasi.
            </p>
            <p class="text-muted">
              Siswa akan belajar berbagai bahasa pemrograman, pengembangan aplikasi berbasis web, mobile, hingga desktop, serta penggunaan teknologi cloud dan version control seperti Git.
            </p>
          </div>
          <div class="col-md-6">
            <div class="bg-secondary h-100" style="min-height: 300px;"></div>
          </div>
        </div>

        <!-- Teacher Profile -->
        <?php include '../../includes/components/kaproli_teknik.php'; ?>

        <!-- Key Features -->
        <div class="row mt-5">
          <div class="col-md-4 mb-4">
            <div class="bg-light p-4 rounded h-100">
              <h3 class="h4 fw-bold mb-3">Pemrograman Web & Mobile</h3>
              <p class="text-muted">
                Pelajari HTML, CSS, JavaScript, PHP, Laravel, Flutter, dan teknologi terkini dalam pengembangan aplikasi.
              </p>
            </div>
          </div>
          <div class="col-md-4 mb-4">
            <div class="bg-light p-4 rounded h-100">
              <h3 class="h4 fw-bold mb-3">Basis Data & Cloud</h3>
              <p class="text-muted">
                Pahami konsep database dengan MySQL, PostgreSQL, hingga layanan cloud seperti Firebase dan Supabase.
              </p>
            </div>
          </div>
          <div class="col-md-4 mb-4">
            <div class="bg-light p-4 rounded h-100">
              <h3 class="h4 fw-bold mb-3">Proyek Nyata</h3>
              <p class="text-muted">
                Siswa mengembangkan software berbasis kebutuhan industri dan UMKM, dari frontend hingga backend.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="bg-white">
      <div class="gapper" style="height:5vh;"></div>
      <div class="container text-center">
        <h2 class="h2 fw-bold mb-5">Guru Mata Pelajaran</h2>
      </div>
      <div class="container d-flex justify-content-center">
        <div class="profil-guru d-flex justify-content-center flex-wrap">
          <a href="">
            <div class="item-profil-guru d-flex">
              <div class="thumbnail-item-profil-guru">
                <div></div>
              </div>
              <h4>Mujianto S.Pd</h4>
              <p>Matematika</p>
            </div>
          </a>
          <a href="">
            <div class="item-profil-guru d-flex">
              <div class="thumbnail-item-profil-guru">
                <div></div>
              </div>
              <h4>Cynthia E.Y S.Pd</h4>
              <p>B. Inggris</p>
            </div>
          </a>
          <a href="">
            <div class="item-profil-guru d-flex">
              <div class="thumbnail-item-profil-guru">
                <div></div>
              </div>
              <h4>John doe S.Pd.i</h4>
              <p>Agama</p>
            </div>
          </a>
          <a href="">
            <div class="item-profil-guru d-flex">
              <div class="thumbnail-item-profil-guru">
                <div></div>
              </div>
              <h4>Fulana S.H.</h4>
              <p>Ppkn</p>
            </div>
          </a>
          <a href="">
            <div class="item-profil-guru d-flex">
              <div class="thumbnail-item-profil-guru">
                <div></div>
              </div>
              <h4>Arya S.Pi</h4>
              <p>Matematika</p>
            </div>
          </a>
          <a href="">
            <div class="item-profil-guru d-flex">
              <div class="thumbnail-item-profil-guru">
                <div></div>
              </div>
              <h4>Cynthia E.Y S.Pd</h4>
              <p>B. Inggris</p>
            </div>
          </a>
          <a href="">
            <div class="item-profil-guru d-flex">
              <div class="thumbnail-item-profil-guru">
                <div></div>
              </div>
              <h4>John doe S.Pd.i</h4>
              <p>Agama</p>
            </div>
          </a>
          <a href="">
            <div class="item-profil-guru d-flex">
              <div class="thumbnail-item-profil-guru">
                <div></div>
              </div>
              <h4>Fulana S.H.</h4>
              <p>Ppkn</p>
            </div>
          </a>
        </div>
      </div>

      <div class="container d-flex justify-content-center">
        <div class="btn-container">
          <a href="#" class="btn btn-primary">Selengkapnya</a>
        </div>
      </div>
      <div class="gapper" style="height:5vh;"></div>
    </section>

    <!-- Program Excellence -->
    <section class="bg-light">
      <div class="container">
        <h2 class="h2 fw-bold text-center mb-5">Keunggulan Program RPL</h2>
        <div class="row">
          <div class="col-md-4 mb-4">
            <div class="card h-100">
              <div class="card-body">
                <h3 class="h4 fw-bold mb-3">Fasilitas Lengkap</h3>
                <p class="text-muted">
                  Lab komputer modern, koneksi internet cepat, dan perangkat untuk pengujian aplikasi mobile.
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-4 mb-4">
            <div class="card h-100">
              <div class="card-body">
                <h3 class="h4 fw-bold mb-3">Pengajar Profesional</h3>
                <p class="text-muted">
                  Guru-guru bersertifikat dan praktisi industri teknologi informasi sebagai pembimbing siswa.
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-4 mb-4">
            <div class="card h-100">
              <div class="card-body">
                <h3 class="h4 fw-bold mb-3">Koneksi Industri</h3>
                <p class="text-muted">
                  Bekerjasama dengan startup dan software house lokal untuk magang dan kolaborasi proyek nyata.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Career Opportunities -->
    <section class="bg-white">
      <div class="container">
        <h2 class="h2 fw-bold text-center mb-4">Peluang Karir Lulusan RPL</h2>
        <p class="lead text-center text-muted mb-5">
          Lulusan RPL dibekali skill pemrograman dan pengembangan software untuk berkarir di berbagai bidang teknologi.
        </p>
        <div class="row">
          <div class="col-md-4 mb-4">
            <div class="bg-light p-4 rounded h-100">
              <h3 class="h4 fw-bold mb-3">Web Developer</h3>
              <p class="text-muted">
                Membangun dan memelihara website dinamis menggunakan teknologi modern seperti HTML, CSS, JS, dan PHP.
              </p>
            </div>
          </div>
          <div class="col-md-4 mb-4">
            <div class="bg-light p-4 rounded h-100">
              <h3 class="h4 fw-bold mb-3">Mobile App Developer</h3>
              <p class="text-muted">
                Mengembangkan aplikasi Android/iOS menggunakan Flutter, Kotlin, atau React Native.
              </p>
            </div>
          </div>
          <div class="col-md-4 mb-4">
            <div class="bg-light p-4 rounded h-100">
              <h3 class="h4 fw-bold mb-3">Software Engineer</h3>
              <p class="text-muted">
                Bekerja pada pengembangan sistem perangkat lunak skala besar dalam tim profesional.
              </p>
            </div>
          </div>
        </div>
        <div class="row mt-4">
          <div class="col-md-4 mb-4">
            <div class="bg-light p-4 rounded h-100">
              <h3 class="h4 fw-bold mb-3">UI/UX Designer</h3>
              <p class="text-muted">
                Mendesain antarmuka aplikasi dan pengalaman pengguna yang menarik dan intuitif.
              </p>
            </div>
          </div>
          <div class="col-md-4 mb-4">
            <div class="bg-light p-4 rounded h-100">
              <h3 class="h4 fw-bold mb-3">Freelancer</h3>
              <p class="text-muted">
                Bekerja secara mandiri membuat proyek aplikasi untuk klien lokal maupun internasional.
              </p>
            </div>
          </div>
          <div class="col-md-4 mb-4">
            <div class="bg-light p-4 rounded h-100">
              <h3 class="h4 fw-bold mb-3">Entrepreneur IT</h3>
              <p class="text-muted">
                Membangun startup digital atau jasa pembuatan aplikasi berbasis kebutuhan pasar.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- PPDB Section -->
    <section class="text-white" style="background-color: rgb(53, 74, 139);">
      <div class="container text-center">
        <h2 class="h2 fw-bold mb-4">Pendaftaran PPDB SMK Antartika 2</h2>
        <p class="lead mb-4">
          Daftarkan dirimu di jurusan RPL untuk menjadi bagian dari generasi digital kreatif dan solutif.
        </p>
        <a href="https://ppdb.smkantartika2.sch.id" target="_blank" rel="noopener noreferrer"
          class="btn btn-light btn-lg fw-bold px-4">
          Daftar PPDB Online
        </a>
      </div>
    </section>
  </main>

  <?php include '../../includes/components/footer.php' ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <script src="https://kit.fontawesome.com/e1288edb06.js" crossorigin="anonymous"></script>
  <script src="../../assets/js/script.js"></script>
</body>

</html>