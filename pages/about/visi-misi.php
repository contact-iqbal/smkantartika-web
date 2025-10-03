<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visi & Misi - SMK Antartika</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../../assets/images/favicon.png">
    <link rel="stylesheet" href="../../assets/css/style2.css">
    <link rel="stylesheet" href="../../assets/css/style(main).css">
    <link rel="stylesheet" href="../../assets/css/style(DcJHsZx).css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #0A2647;
            --primary-light: rgba(10, 38, 71, 0.1);
            --primary-lighter: rgba(10, 38, 71, 0.05);
        }

        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('../../assets/images/backgrounds/background.jpg');
            background-size: cover;
            background-position: center;
            padding: 120px 0;
            margin-bottom: 40px;
            color: white;
            text-align: center;
        }

        .hero-section h1 {
            font-size: 3.5rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1rem;
            position: relative;
            display: inline-block;
        }

        .hero-section h1::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background-color: var(--primary-blue);
            border-radius: 2px;
        }

        .hero-section .lead {
            font-size: 1.25rem;
            opacity: 0.9;
        }

        .breadcrumb {
            background: transparent;
            padding: 0;
            margin: 20px 0;
        }

        .breadcrumb-item a {
            color: var(--primary-blue);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .breadcrumb-item.active {
            color: #666;
        }

        .breadcrumb-item + .breadcrumb-item::before {
            content: ">";
            color: #666;
        }

        .content-section {
            padding: 40px 0 60px;
        }

        .visi-misi-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .visi-misi-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 30px;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .visi-misi-card h2 {
            color: var(--primary-blue);
            font-size: 1.75rem;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 3px solid var(--primary-light);
        }

        .visi-misi-card .content {
            color: #444;
            font-size: 1.1rem;
            line-height: 1.6;
        }

        .visi-misi-card ul {
            padding-left: 20px;
            margin-bottom: 0;
        }

        .visi-misi-card li {
            margin-bottom: 15px;
        }

        .container-fluid {
            padding: 0;
        }

        .decoy-recommendation {
            display: flex;
            gap: 20px;
            overflow-x: auto;
            padding: 20px 0;
        }

        .decoy-item-news {
            min-width: 280px;
            transition: transform 0.3s ease;
        }

        .decoy-item-news:hover {
            transform: translateY(-5px);
        }

        .thumbnail-decoy-news {
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 15px;
        }

        .thumbnail-decoy-news img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .decoy-item-news h4 {
            font-size: 1.1rem;
            color: var(--primary-blue);
            margin: 10px 0;
        }

        .decoy-item-news .text {
            margin: 0;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .visi-misi-container {
                grid-template-columns: 1fr;
                margin: 0 15px;
            }
            
            .hero-section h1 {
                font-size: 2.5rem;
            }
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <?php include '../../includes/components/navbar_secondary.php'; ?>

        <div class="hero-section">
            <div class="container">
                <h1>Visi & Misi</h1>
                <p class="lead">Arah dan Tujuan SMK Antartika</p>
            </div>
        </div>

        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                    <li class="breadcrumb-item active">Visi & Misi</li>
                </ol>
            </nav>

            <div class="content-section">
                <div class="visi-misi-container">
                    <div class="visi-misi-card">
                        <h2>Visi SMK Antartika 2</h2>
                        <div class="content">
                            Terwujudnya siswa dan siswi SMK Antartika Sidoarjo yang memiliki budi pekerti luhur, wawasan Imtaq dan Iptek, keterampilan, jiwa berwirausaha, dan <b>mampu bersaing di Era Global.</b>
                        </div>
                    </div>

                    <div class="visi-misi-card">
                        <h2>Misi SMK Antartika 2</h2>
                        <div class="content">
                            <ul>
                                <li>Terwujudnya siswa siswi yang berbudi pekerti luhur, beriman, dan bertaqwa.</li>
                                <li>Terwujudnya tenaga terampil tingkat menengah yang produktif, adaptif, kreatif serta memiliki jiwa wirausaha sehingga dapat menciptakan lapangan kerja.</li>
                                <li>Terwujudnya siswa siswi memasuki lapangan kerja, memilih karir, mampu berkompetensi serta mengembangkan jiwa profesionalisme.</li>
                                <li>Melaksanakan pendidikan dan pelatihan kejuruan yang adaptif, fleksibel, dan berwawasan global.</li>
                                <li>Mengembangkan potensi sekolah yang bernuansa industri dan mampu bersaing di tingkat nasional dan internasional.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="gapper" style="height:10vh;"></div>
            <div class="container">
                <h2><b>Berita lainnya</b></h2>
            </div>
            <div class="container d-flex decoy-recommendation">
                <a href="">
                    <div class="decoy-item-news">
                        <div class="thumbnail-decoy-news loading">
                            <img class="img-thumbnail" src="../../assets/images/news/lsp.jpg" alt="Thumbnail Image">
                        </div>
                        <h4 class="mt-3">Topik utama hari ini</h4>
                        <div class="d-flex justify-content-md-between">
                            <p style="max-width: 230px; overflow:hidden;" class="text text-secondary">description</p>
                            <p class="text text-secondary">→</p>
                        </div>
                    </div>
                </a>
                <a href="">
                    <div class="decoy-item-news">
                        <div class="thumbnail-decoy-news loading">
                            <img class="img-thumbnail" src="../../assets/images/news/news2.jpeg" alt="Thumbnail Image">
                        </div>
                        <h4 class="mt-3">SMK Antartika 2 Raih Prestasi!</h4>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="text-secondary mb-0">Baca selengkapnya</p>
                            <i class="bi bi-arrow-right text-primary"></i>
                        </div>
                    </div>
                </a>
                <a href="">
                    <div class="decoy-item-news">
                        <div class="thumbnail-decoy-news loading">
                            <img class="img-thumbnail" src="../../assets/images/backgrounds/background.jpg" alt="Thumbnail Image">
                        </div>
                        <h4 class="mt-3">Revolusi industri 4.0!</h4>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="text-secondary mb-0">Baca selengkapnya</p>
                            <i class="bi bi-arrow-right text-primary"></i>
                        </div>
                    </div>
                </a>
                <a href="">
                    <div class="decoy-item-news">
                        <div class="thumbnail-decoy-news loading">
                            <img class="img-thumbnail" src="../../assets/images/news/news1.jpg" alt="Thumbnail Image">
                        </div>
                        <h4 class="mt-3">Pemenang Lomba LKS oleh SMK Antartika 2</h4>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="text-secondary mb-0">Baca selengkapnya</p>
                            <i class="bi bi-arrow-right text-primary"></i>
                        </div>
                    </div>
                </a>
                <a href="">
                    <div class="decoy-item-news">
                        <div class="thumbnail-decoy-news loading">
                            <img class="img-thumbnail" src="../../assets/images/news/news3.jpeg" alt="Thumbnail Image">
                        </div>
                        <h4 class="mt-3">HUT Yayasan Wahyuana 2025</h4>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="text-secondary mb-0">Baca selengkapnya</p>
                            <i class="bi bi-arrow-right text-primary"></i>
                        </div>
                    </div>
                </a>
            </div>
            <div class="gapper" style="height:10vh;"></div>
        </div>

        <?php include '../../includes/components/footer.php' ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>