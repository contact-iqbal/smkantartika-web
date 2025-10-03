<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include '../../includes/components/article-title.php'; ?>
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
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('../../assets/images/backgrounds/background.jpg');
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

        .breadcrumb-item+.breadcrumb-item::before {
            content: ">";
            color: #666;
        }

        .content-section {
            padding: 40px 0;
        }

        .article-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-bottom: 30px;
        }

        .article-header {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--primary-lighter);
        }

        .article-meta {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 15px;
            color: #666;
            font-size: 0.9rem;
        }

        .article-meta i {
            color: var(--primary-blue);
            margin-right: 5px;
        }

        .article-tags {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 15px;
        }

        .article-tag {
            background: var(--primary-lighter);
            color: var(--primary-blue);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .article-tag:hover {
            background: var(--primary-blue);
            color: white;
        }

        .article-image {
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .article-image img {
            width: 100%;
            height: auto;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .article-image:hover img {
            transform: scale(1.02);
        }

        .article-content {
            color: #444;
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .article-content h2 {
            color: var(--primary-blue);
            margin: 30px 0 15px 0;
            font-weight: 600;
        }

        .article-content h3 {
            color: var(--primary-blue);
            margin: 25px 0 12px 0;
            font-weight: 500;
        }

        .article-content p {
            margin-bottom: 15px;
        }

        .article-content .highlight {
            background: var(--primary-lighter);
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid var(--primary-blue);
            margin: 20px 0;
        }

        .article-content blockquote {
            background: #f8f9fa;
            border-left: 4px solid var(--primary-blue);
            padding: 15px 20px;
            margin: 20px 0;
            font-style: italic;
            color: #555;
        }

        .share-section {
            background: var(--primary-lighter);
            padding: 20px;
            border-radius: 8px;
            margin-top: 30px;
        }

        .share-buttons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .share-btn {
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            font-size: 0.9rem;
            transition: opacity 0.2s ease;
        }

        .share-btn:hover {
            opacity: 0.8;
            color: white;
        }

        .share-btn.facebook {
            background: #1877f2;
        }

        .share-btn.twitter {
            background: #1da1f2;
        }

        .share-btn.whatsapp {
            background: #25d366;
        }

        .share-btn.telegram {
            background: #0088cc;
        }

        .related-articles {
            margin-top: 50px;
        }

        .related-article-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease;
            text-decoration: none;
            color: inherit;
        }

        .related-article-card:hover {
            transform: translateY(-2px);
            color: inherit;
        }

        .related-article-image {
            height: 200px;
            background-size: cover;
            background-position: center;
        }

        .related-article-content {
            padding: 15px;
        }

        .related-article-content h5 {
            color: var(--primary-blue);
            margin-bottom: 8px;
            font-size: 1rem;
        }

        .related-article-content p {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 8px;
        }

        .related-article-meta {
            font-size: 0.8rem;
            color: #999;
        }

        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 2.5rem;
            }

            .article-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .share-buttons {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <?php include '../../includes/components/navbar_secondary.php'; ?>

        <div class="hero-section">
            <div class="container">
                <h1>Prestasi Akuntansi yang Menginspirasi Generasi Muda,
                    Juara 3 LKS Bidang Akuntansi </h1>
                <p class="lead">Nurul Aisyah, atau yang akrab disapa Monic adalah siswi dari SMK Antartika 2 Sidoarjo kelas XII AKL 5</p>
            </div>
        </div>

        <div class="container">
            <?php include '../../includes/components/breadcrumb-articles.php'; ?>

            <div class="content-section">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="article-card">
                            <div class="article-header">
                                <div class="article-meta">
                                    <span><i class="bi bi-calendar3"></i>19 Februari 2025</span>
                                    <span><i class="bi bi-person"></i>Marcha Elizabeth</span>
                                    <span><i class="bi bi-eye"></i> 1,234 views</span>
                                </div>
                                <div class="article-tags">
                                    <a href="#" class="article-tag">Prestasi</a>
                                    <a href="#" class="article-tag">Turnamen</a>
                                </div>
                            </div>

                            <div class="article-image">
                                <img src="../../assets/images/news/IMG-20250304-WA000099.jpg" alt="Tim Badminton SMK Antartika 2" class="img-fluid">
                            </div>

                            <div class="article-content">
                                <p class="lead">Nurul Aisyah, atau yang akrab disapa Monic adalah siswi dari SMK Antartika 2 Sidoarjo kelas XII AKL 5. Monic kembali lagi membanggakan sekolah dengan menjuarai Lomba Kompetensi Siswa bidang akuntansi Kabupaten Sidoarjo 2025. Monic berhasil menjuarai lomba akuntansi yang diselenggarakan pada tanggal 19-20 Februari 2025 yang bertempat di SMK Negeri 2 Buduran Sidoarjo dan berhasil mendapatkan juara 3 pada lomba tersebut. Ia mengungkapkan bahwa membutuhkan berlatih sekitar 2 minggu sebelum lomba tersebut dimulai. Ia juga berlatih seorang diri di sekolah dan di rumahnya.
                                </p>

                                <p>Prestasi yang Monic dapatkan ini sangat membanggakan bagi sekolah dan orang tua. Monic bisa mengikuti lomba akuntansi tersebut karena ia ditunjuk oleh gurunya, yaitu Pak Dwi, untuk mengikuti lomba tersebut. Monic mempersiapkan lomba akuntansi dengan berlatih sendiri. Tetapi jika Monic mengalami kesulitan atau kebingungan, ia langsung bertanya kepada Pak Dwi, Bu Novi dan Pak Reza yang bersedia membantu Monic selama pembelajaran. Dengan bantuan para guru, ia mulai merasa percaya diri dan siap menghadapi lomba. Ia juga bersyukur atas dukungan dan bimbingan yang diberikan oleh guru-gurunya.
                                </p>

                                <p>Monic mengungkapkan bahwa dari lomba tersebut ia banyak mendapatkan pengalaman dan juga pelajaran yang memotivasi Monic untuk selalu belajar dengan lebih semangat. Ia banyak mendapatkan dukungan dari keluarga, teman-temannya dan juga guru-guru yang mengajar Monic. Melalui dukungan tersebut ia menjadi lebih semangat untuk mengikuti lomba akuntansi. Monic menjelaskan bahwa selama belajar ia terus mengusahakan belajar untuk persiapan LKS. Untuk sementara waktu, Monic mengesampingkan tugas-tugas yang diberikan oleh gurunya, karena ia tidak mau terbebani oleh tugasnya dan ingin fokus terhadap lomba tersebut. 
                                </p>

                                <p>Monic menceritakan pada saat lomba, ia merasa tegang. Dan waktu mendengar bahwa ia menang juara 3, Monic senang dengan hasil tersebut. Tetapi ia sedikit kecewa dengan hasilnya, karena di tahun lalu ia pernah mengikuti lomba ini dan mendapatkan juara 2. Namun ia tetap menghargai hasil dan usahanya untuk mendapatkan juara. Hasil yang diperoleh Monic tidaklah sia-sia, karena ia telah berusaha semaksimal mungkin untuk meraih juara dan dapat membanggakan nama sekolah.
                                </p>

                                <p>Persiapan yang Monic lakukan sebelum lomba akuntansi tersebut diselenggarakan, yaitu ia selalu belajar dengan giat. Terkadang disela-sela pembelajaran, Monic meminta izin kepada gurunya untuk belajar di perpustakaan maupun belajar di Bank Artada yang ada di sekolah. Monic juga mengungkapkan bahwa mentalnya juga harus selalu tenang, supaya tetap fokus pada perlombaan tersebut dan yang paling penting ia terus berdoa. Kendala yang Monic alami saat mengerjakan soal akuntansi adalah banyaknya eror saat Monic sedang membuat akun dan juga mengalami kesusahan saat proses penyelesaian membuat sub akun lain atau baru. Tetapi ia tetap semangat mengerjakan dan berusaha yang terbaik untuk mendapatkan prestasi yang membanggakan.
                                </p>

                                <p>Monic juga membagikan pesan atau motivasi untuk teman-teman, “Jangan pantang menyerah pada kegagalan yang kita alami dan tetap semangat belajar dengan baik dan giat untuk mendapatkan hasil yang terbaik untuk kita sendiri.” Ia juga menekankan bahwa kesabaran dan ketekunan adalah kunci untuk mencapai kesuksesan. Monic berharap dapat memotivasi orang lain untuk terus berjuang dan mencapai tujuan mereka. Ia berharap bahwa pesannya dapat menjadi inspirasi bagi orang lain untuk terus berusaha dan tidak menyerah pada kegagalan serta berharap bahwa orang lain dapat mengambil pelajaran dari pengalamannya dan terus berjuang untuk mencapai tujuan mereka. Dengan semangat dan motivasi yang tepat, seseorang dapat mencapai kesuksesannya yang diinginkan dan menjadi versi terbaik dari diri mereka sendiri.
                                </p>
                            </div>

                            <!-- Gallery Section -->
                            <div class="gallery-lightbox">
                                <h3 style="color: var(--primary-blue); margin-bottom: 25px; font-weight: 600;">
                                    <i class="bi bi-images"></i> Galeri Foto
                                </h3>
                                <div class="gallery-grid">

                                    <div class="gallery-item" data-title="" data-description="">
                                        <img src="../../assets/images/news/IMG_20250304_115224.jpg" alt="">
                                        <div class="gallery-zoom-icon">
                                            <i class="bi bi-zoom-in"></i>
                                        </div>
                                    </div>

                                    <div class="gallery-item" data-title="" data-description="">
                                        <img src="../../assets/images/news/IMG-20250301-WA0002.jpg" alt="">
                                        <div class="gallery-zoom-icon">
                                            <i class="bi bi-zoom-in"></i>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="share-section">
                                <h5><i class="bi bi-share"></i> Bagikan Artikel Ini</h5>
                                <div class="share-buttons">
                                    <a href="#" class="share-btn facebook"><i class="bi bi-facebook"></i> Facebook</a>
                                    <a href="#" class="share-btn twitter"><i class="bi bi-twitter"></i> Twitter</a>
                                    <a href="#" class="share-btn whatsapp"><i class="bi bi-whatsapp"></i> WhatsApp</a>
                                    <a href="#" class="share-btn telegram"><i class="bi bi-telegram"></i> Telegram</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php include '../../includes/components/artikel-terkait.php' ?>
                </div>
            </div>
        </div>
    </div>

    <?php include '../../includes/components/footer.php' ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php include '../../includes/components/image-lightbox.php'; ?>
    <?php include '../../includes/components/gallery-lightbox.php'; ?>
</body>

</html>