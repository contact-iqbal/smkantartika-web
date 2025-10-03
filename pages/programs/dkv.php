<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DKV Department - SMK Antaritka 2</title>

    <link rel="icon" type="image/png" href="img/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="/assets/css/style2.css" />
  <link rel="stylesheet" href="/assets/css/style(main).css" />
  <link rel="stylesheet" href="/assets/css/style(DcJHsZx).css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/style/component.css" rel="stylesheet">
    
    <style>
      /* Custom styling for DKV page */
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
                <h1 class="display-4 fw-bold mb-4">Desain Komunikasi Visual</h1>
                <p class="lead mb-5 opacity-90">
                    Kembangkan kreativitas dan keahlian desain Anda untuk industri kreatif masa depan
                </p>
            </div>
        </section>

        <!-- Introduction Section -->
        <section class="bg-white">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 mb-4 mb-md-0">
                        <h2 class="h2 fw-bold mb-4">Tentang Jurusan DKV</h2>
                        <p class="text-muted mb-4">
                            Program Desain Komunikasi Visual (DKV) di SMK Antaritka 2 adalah program unggulan yang mempersiapkan
                            siswa untuk menjadi profesional di bidang desain. Program ini dirancang untuk mengembangkan
                            keterampilan teknis, kreativitas, dan pemahaman teoretis tentang prinsip-prinsip desain dan komunikasi visual.
                        </p>
                        <p class="text-muted">
                            Dengan kurikulum yang komprehensif dan up-to-date, siswa akan mempelajari berbagai aspek desain mulai
                            dari desain grafis, tipografi, fotografi, ilustrasi, hingga animasi dan desain interaktif yang relevan
                            dengan kebutuhan industri saat ini.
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
                            <h3 class="h4 fw-bold mb-3">Kreativitas</h3>
                            <p class="text-muted">
                                Kembangkan pemikiran kreatif dan inovatif untuk memecahkan masalah desain dengan solusi yang unik dan efektif.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="bg-light p-4 rounded h-100">
                            <h3 class="h4 fw-bold mb-3">Keterampilan Teknis</h3>
                            <p class="text-muted">
                                Kuasai software desain profesional dan teknik produksi yang digunakan di industri desain modern.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="bg-light p-4 rounded h-100">
                            <h3 class="h4 fw-bold mb-3">Pemahaman Industri</h3>
                            <p class="text-muted">
                                Dapatkan wawasan tentang tren industri terkini dan keterampilan profesional untuk berkarir di bidang desain.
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
                <h2 class="h2 fw-bold text-center mb-5">Keunggulan Program DKV</h2>
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h3 class="h4 fw-bold mb-3">Kurikulum Industri</h3>
                                <p class="text-muted">
                                    Dirancang bersama praktisi industri untuk memastikan relevansi dengan kebutuhan pasar.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h3 class="h4 fw-bold mb-3">Praktik Langsung</h3>
                                <p class="text-muted">
                                    70% pembelajaran berbasis praktik dengan proyek nyata dari klien industri.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h3 class="h4 fw-bold mb-3">Sertifikasi Profesi</h3>
                                <p class="text-muted">
                                    Kesempatan mendapatkan sertifikasi kompetensi yang diakui industri.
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
                <h2 class="h2 fw-bold text-center mb-4">Peluang Karir Lulusan DKV</h2>
                <p class="lead text-center text-muted mb-5">
                    Lulusan program DKV memiliki prospek karir yang luas di berbagai industri kreatif.
                </p>
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="bg-light p-4 rounded h-100">
                            <h3 class="h4 fw-bold mb-3">Desainer Grafis</h3>
                            <p class="text-muted">
                                Bekerja di perusahaan media, periklanan, atau startup untuk menciptakan visual yang menarik dan efektif.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="bg-light p-4 rounded h-100">
                            <h3 class="h4 fw-bold mb-3">Ilustrator & Animator</h3>
                            <p class="text-muted">
                                Menjadi kreator ilustrasi digital, animasi 2D/3D untuk kebutuhan multimedia dan hiburan.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="bg-light p-4 rounded h-100">
                            <h3 class="h4 fw-bold mb-3">UI/UX Designer</h3>
                            <p class="text-muted">
                                Terlibat dalam pengembangan desain antarmuka dan pengalaman pengguna untuk aplikasi dan website.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-md-4 mb-4">
                        <div class="bg-light p-4 rounded h-100">
                            <h3 class="h4 fw-bold mb-3">Fotografer Profesional</h3>
                            <p class="text-muted">
                                Mengembangkan karir sebagai fotografer untuk komersial, media sosial, maupun dokumentasi kreatif.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="bg-light p-4 rounded h-100">
                            <h3 class="h4 fw-bold mb-3">Creative Director</h3>
                            <p class="text-muted">
                                Mengarahkan tim kreatif dalam proyek-proyek branding, kampanye iklan, dan produksi visual.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="bg-light p-4 rounded h-100">
                            <h3 class="h4 fw-bold mb-3">Wirausaha Kreatif</h3>
                            <p class="text-muted">
                                Membuka studio desain sendiri atau menjual karya digital secara mandiri di platform kreatif global.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- PPDB Section -->
        <section class="text-white" style="background-color: rgb(53, 74, 139);">
            <div class="container text-center">
                <h2 class="h2 fw-bold mb-4">Pendaftaran PPDB SMK Antaritka 2</h2>
                <p class="lead mb-4">
                    Bergabunglah dengan komunitas kreatif kami dan mulai perjalanan Anda menuju karir di industri desain yang menjanjikan.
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