<?php require_once __DIR__ . '/../../includes/components/url_helper.php'; ?>
<?php require_once __DIR__ . '/../../includes/components/article-manager.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Artikel Sekolah - SMK Antartika 2</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../../assets/images/logos/logo-smk-root.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="../../assets/css/style2.css">
    <link rel="stylesheet" href="../../assets/css/style(main).css">
    <link rel="stylesheet" href="../../assets/css/style(DcJHsZx).css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Merriweather:wght@300;400;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #0A2647;
            --primary-light: rgba(10, 38, 71, 0.1);
            --primary-lighter: rgba(10, 38, 71, 0.05);
            --accent-red: #dc3545;
            --accent-orange: #fd7e14;
            --text-dark: #1a1a1a;
            --text-gray: #6c757d;
            --text-light: #868e96;
            --bg-light: #f8f9fa;
            --border-light: #e9ecef;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            background-color: #ffffff;
        }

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
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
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

        /* Featured Carousel */
        .featured-carousel {
            margin: 40px 0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            position: relative;
        }

        .carousel-item {
            height: 500px;
            position: relative;
        }

        .carousel-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .carousel-caption {
            background: linear-gradient(to top, rgba(0, 0, 0, 0.9), rgba(0, 0, 0, 0.5), transparent);
            left: 0;
            right: 0;
            bottom: 0;
            padding: 60px 40px 30px;
            text-align: left;
        }

        .carousel-caption .news-category {
            background: var(--accent-red);
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-block;
            margin-bottom: 15px;
        }

        .carousel-caption h3 {
            font-family: 'Merriweather', serif;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 15px;
            line-height: 1.3;
        }

        .carousel-caption p {
            font-size: 1rem;
            opacity: 0.9;
            margin-bottom: 20px;
        }

        /* Category Navigation */
        .category-nav {
            background: white;
            border-bottom: 2px solid var(--border-light);
            padding: 20px 0;
            margin-bottom: 40px;
        }

        .category-nav .nav-link {
            color: var(--text-gray);
            font-weight: 600;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 0 5px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .category-nav .nav-link:hover,
        .category-nav .nav-link.active {
            color: var(--primary-blue);
            background: var(--primary-lighter);
        }

        /* Search Bar */
        .search-section {
            background: var(--bg-light);
            padding: 30px 0;
            margin-bottom: 40px;
        }

        .search-container {
            max-width: 600px;
            margin: 0 auto;
        }

        .search-input {
            border: 2px solid var(--border-light);
            border-radius: 50px;
            padding: 15px 25px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
        }

        .search-input:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 0.2rem rgba(10, 38, 71, 0.25);
        }

        .search-btn {
            background: var(--primary-blue);
            border: none;
            border-radius: 50px;
            padding: 15px 30px;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .search-btn:hover {
            background: #0d3158;
            transform: translateY(-1px);
        }

        /* Main News Grid */
        .main-news-section {
            margin-bottom: 60px;
        }

        .section-title {
            font-family: 'Merriweather', serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 3px solid var(--primary-blue);
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            width: 60px;
            height: 3px;
            background: var(--accent-red);
        }

        /* News Cards */
        .news-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            margin-bottom: 30px;
            border: 1px solid var(--border-light);
        }

        .news-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        }

        .news-card-image {
            height: 220px;
            overflow: hidden;
            position: relative;
        }

        .news-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .news-card:hover .news-card-image img {
            transform: scale(1.05);
        }

        .news-card-category {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--accent-red);
            color: white;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .news-card-body {
            padding: 25px;
        }

        .news-card-title {
            font-family: 'Merriweather', serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 15px;
            line-height: 1.4;
        }

        .news-card-excerpt {
            color: var(--text-gray);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .news-card-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: var(--text-light);
            font-size: 0.85rem;
        }

        .news-card-date {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .news-card-date i {
            color: var(--accent-red);
        }

        /* Sidebar */
        .sidebar-section {
            background: var(--bg-light);
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
        }

        .sidebar-title {
            font-family: 'Merriweather', serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary-blue);
        }

        .sidebar-news-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid var(--border-light);
            transition: all 0.3s ease;
        }

        .sidebar-news-item:last-child {
            border-bottom: none;
        }

        .sidebar-news-item:hover {
            background: rgba(10, 38, 71, 0.05);
            border-radius: 8px;
            padding-left: 10px;
            padding-right: 10px;
            margin-left: -10px;
            margin-right: -10px;
        }

        .sidebar-news-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            overflow: hidden;
            flex-shrink: 0;
            margin-right: 15px;
        }

        .sidebar-news-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .sidebar-news-content h6 {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 5px;
            line-height: 1.4;
        }

        .sidebar-news-content .date {
            font-size: 0.8rem;
            color: var(--text-light);
        }

        /* Trending Tags */
        .trending-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 20px;
        }

        .trending-tag {
            background: var(--primary-blue);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .trending-tag:hover {
            background: var(--accent-red);
            color: white;
            transform: translateY(-1px);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .news-header-section h1 {
                font-size: 2.5rem;
            }

            .carousel-item {
                height: 350px;
            }

            .carousel-caption h3 {
                font-size: 1.5rem;
            }

            .news-card-image {
                height: 180px;
            }

            .category-nav .nav-link {
                padding: 8px 12px;
                font-size: 0.8rem;
                margin: 0 2px;
            }
        }

        @media (max-width: 576px) {
            .news-header-section {
                padding: 30px 0 40px;
            }

            .news-header-section h1 {
                font-size: 2rem;
            }

            .carousel-item {
                height: 250px;
            }

            .carousel-caption {
                padding: 30px 20px 20px;
            }

            .carousel-caption h3 {
                font-size: 1.2rem;
            }

            .news-card-body {
                padding: 20px;
            }

            .sidebar-section {
                padding: 20px;
            }
        }

        /* Filtering Animation Styles */
        .news-card {
            transition: all 0.3s ease;
        }

        .news-card.filtered-out {
            opacity: 0;
            transform: scale(0.95);
            pointer-events: none;
        }

        .news-card.filtered-in {
            opacity: 1;
            transform: scale(1);
            pointer-events: auto;
        }

        /* Category Navigation Enhanced */
        .category-nav .nav-link {
            position: relative;
            overflow: hidden;
        }

        .category-nav .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--primary-blue);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .category-nav .nav-link:hover::before,
        .category-nav .nav-link.active::before {
            width: 100%;
        }

        .category-nav .nav-link.active {
            background: var(--primary-lighter);
            color: var(--primary-blue);
            font-weight: 700;
        }

        /* Results Counter */
        .results-counter {
            background: var(--bg-light);
            padding: 15px 20px;
            border-radius: 8px;
            border-left: 4px solid var(--primary-blue);
            margin: 20px 0;
            font-weight: 500;
        }

        /* Loading Animation */
        .loading-overlay {
            backdrop-filter: blur(2px);
        }

        .loading-overlay .spinner-border {
            width: 3rem;
            height: 3rem;
        }

        /* Search Enhancement */
        .search-input:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 0.2rem rgba(10, 38, 71, 0.25);
        }

        .search-btn:hover {
            background: #0d3158;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(10, 38, 71, 0.3);
        }

        /* No Results Message */
        .no-results {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-gray);
        }

        .no-results i {
            font-size: 3rem;
            color: var(--border-light);
            margin-bottom: 20px;
        }

        .no-results h4 {
            color: var(--text-dark);
            margin-bottom: 10px;
        }

        .no-results p {
            font-size: 1rem;
            margin-bottom: 20px;
        }

        .no-results .btn {
            background: var(--primary-blue);
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .no-results .btn:hover {
            background: #0d3158;
            transform: translateY(-1px);
        }

        /* Filter Tags */
        .active-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 20px 0;
            align-items: center;
        }

        .filter-tag {
            background: var(--primary-blue);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-tag .remove-filter {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-tag .remove-filter:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        /* Keyboard Shortcuts Hint */
        .keyboard-hint {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: var(--primary-blue);
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 0.8rem;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .keyboard-hint.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* Enhanced News Card Hover */
        .news-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
        }

        .news-card:hover .news-card-image img {
            transform: scale(1.08);
        }

        /* Category Badge Enhancement */
        .news-card-category {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--accent-red);
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 8px rgba(220, 53, 69, 0.3);
            transition: all 0.3s ease;
        }

        .news-card:hover .news-card-category {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4);
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <?php include '../../includes/components/navbar_secondary.php'; ?>

        <div class="container">
            <!-- Featured Carousel -->
            <div class="featured-carousel">
                <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <a href="" class="text-decoration-none">
                                <img src="../../assets/images/lsp.jpg" class="d-block w-100" alt="PPDB Terbaru">
                                <div class="carousel-caption d-none d-md-block">
                                    <span class="news-category"></span>
                                    <h3>Pendaftaran PPDB Terbaru 2025/2026</h3>
                                    <p>Daftar sekarang dan bergabunglah dengan keluarga besar SMK Antartika 2</p>
                                </div>
                            </a>
                        </div>
                        <div class="carousel-item">
                            <a href="" class="text-decoration-none">
                                <img src="../../assets/images/bioskop.jpg" class="d-block w-100" alt="Deklarasi Sekolah ramah anak">
                                <div class="carousel-caption d-none d-md-block">
                                    <span class="news-category"></span>
                                    <h3>Deklarasi Sekolah Ramah Anak</h3>
                                    <p>Komitmen kami dalam menciptakan lingkungan belajar yang aman dan nyaman</p>
                                </div>
                            </a>
                        </div>
                        <div class="carousel-item">
                            <a href="" class="text-decoration-none">
                                <img src="../../assets/images/labkomputer.jpg" class="d-block w-100" alt="SMK BISA SMK HEBAT!">
                                <div class="carousel-caption d-none d-md-block">
                                    <span class="news-category"></span>
                                    <h3>SMK BISA SMK HEBAT!</h3>
                                    <p>Program unggulan yang membekali siswa dengan keterampilan siap kerja</p>
                                </div>
                            </a>
                        </div>
                        <div class="carousel-item">
                            <a href="" class="text-decoration-none">
                                <img src="../../assets/images/podcast.jpg" class="d-block w-100" alt="Berita lengkap dan terpercaya">
                                <div class="carousel-caption d-none d-md-block">
                                    <span class="news-category"></span>
                                    <h3>Berita Lengkap dan Terpercaya</h3>
                                    <p>Informasi terbaru seputar kegiatan dan prestasi sekolah</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>

            <div class="row g-4">
                <!-- Main News Section -->
                <div class="col-lg-8">
                    <div class="main-news-section">
                        <h2 class="section-title">Berita Utama</h2>
                        <div class="row g-4 main-news-div">
                            <?php
                            $articleManager = new ArticleManager();
                            echo $articleManager->generateLimitedNewsCards(6);
                            ?>
                        </div>
                        <div class="d-flex justify-content-center mt-4">
                            <a href="news_artikel.php" class="btn btn-primary btn-lg px-5" style="background: var(--primary-blue); border: none; border-radius: 8px; font-weight: 600;">Show All</a>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Latest News Sidebar -->
                    <div class="sidebar-section">
                        <h3 class="sidebar-title">Berita Terbaru</h3>
                        <div class="sidebar-news-list">
                            <a href="" class="text-decoration-none">
                                <div class="sidebar-news-item">
                                    <div class="sidebar-news-image">
                                        <img src="../../assets/images/labkomputer.jpg" alt="">
                                    </div>
                                    <div class="sidebar-news-content">
                                        <h6>Pembukaan Lab Komputer Terbaru</h6>
                                        <div class="date">20 Maret 2025</div>
                                    </div>
                                </div>
                            </a>
                            <a href="" class="text-decoration-none">
                                <div class="sidebar-news-item">
                                    <div class="sidebar-news-image">
                                        <img src="../../assets/images/masjid.jpg" alt="">
                                    </div>
                                    <div class="sidebar-news-content">
                                        <h6>Pembagian Ijazah Angkatan 2024</h6>
                                        <div class="date">18 Maret 2025</div>
                                    </div>
                                </div>
                            </a>
                            <a href="" class="text-decoration-none">
                                <div class="sidebar-news-item">
                                    <div class="sidebar-news-image">
                                        <img src="../../assets/images/logos/smk-bisa.png" alt="">
                                    </div>
                                    <div class="sidebar-news-content">
                                        <h6>Program SMK BISA 2025</h6>
                                        <div class="date">15 Maret 2025</div>
                                    </div>
                                </div>
                            </a>
                            <a href="" class="text-decoration-none">
                                <div class="sidebar-news-item">
                                    <div class="sidebar-news-image">
                                        <img src="../../assets/images/logos/tut-wuri-handayani.png" alt="">
                                    </div>
                                    <div class="sidebar-news-content">
                                        <h6>PPDB 2025/2026 Dibuka</h6>
                                        <div class="date">10 Maret 2025</div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Trending Topics -->
                    <div class="sidebar-section">
                        <h3 class="sidebar-title">Topik Trending</h3>
                        <div class="trending-tags">
                            <a href="#" class="trending-tag">Prestasi Siswa</a>
                            <a href="#" class="trending-tag">PPDB 2025</a>
                            <a href="#" class="trending-tag">Olahraga</a>
                            <a href="#" class="trending-tag">Seni Lukis</a>
                            <a href="#" class="trending-tag">Teknologi</a>
                            <a href="#" class="trending-tag">Akademik</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php include '../../includes/components/footer.php' ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/e1288edb06.js" crossorigin="anonymous"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="../../assets/js/script.js"></script>
</body>

</html>