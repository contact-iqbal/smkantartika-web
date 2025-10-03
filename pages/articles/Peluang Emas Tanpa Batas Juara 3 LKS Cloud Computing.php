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
                <h1>TPeluang Emas Tanpa Batas:
                    Juara 3 LKS Cloud Computing
                </h1>
                <p class="lead"> Cloud computing telah menjadi teknologi yang sangat penting dalam era digital ini. Lomba cloud computing menjadi kesempatan bagi individu untuk menunjukkan kemampuan dan pengetahuan mereka dalam mengelola dan mengoptimalkan sumber daya cloud.</p>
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
                                    <span><i class="bi bi-person"></i>Ranneta Aizza</span>
                                    <span><i class="bi bi-eye"></i> 1,234 views</span>
                                </div>
                                <div class="article-tags">
                                    <a href="#" class="article-tag">Prestasi</a>
                                    <a href="#" class="article-tag">Turnamen</a>
                                </div>
                            </div>

                            <div class="article-image">
                                <img src="../../assets/images/news/IMG-20250221-WA0012.jpg" alt="" class="img-fluid">
                            </div>

                            <div class="article-content">
                                <p class="lead">  Cloud computing telah menjadi teknologi yang sangat penting dalam era digital ini. Lomba cloud computing menjadi kesempatan bagi individu untuk menunjukkan kemampuan dan pengetahuan mereka dalam mengelola dan mengoptimalkan sumber daya cloud. Lomba cloud computing menjadi ajang untuk menguji kemampuan dan kreativitas individu dalam menghadapi tantangan cloud computing yang semakin kompleks.
                                </p>

                                <p>   Ahmad Alfarizzi merupakan salah satu siswa berbakat dari SMK Antartika 2 Sidoarjo, kelas XII TKJ 1. Ia telah mencapai prestasi yang sangat membanggakan dengan meraih posisi ketiga dalam kategori kejuaraan lomba cloud computing pada ajang Lomba Kompetensi Siswa (LKS) Dikmen yang diselenggarakan di SMK Telkom Sidoarjo pada tanggal 19 hingga 20 Februari 2025. Dengan dedikasi dan kerja keras yang luar biasa, Ahmad Alfarizzi berhasil menunjukkan kemampuannya dalam bidang cloud computing dan membuktikan dirinya sebagai salah satu siswa terbaik di SMK Antartika 2 Sidoarjo.
                                </p>

                                <p>   Cloud computing adalah teknologi yang memungkinkan pengguna untuk mengakses dan menggunakan sumber daya komputasi, seperti server, penyimpanan, database, perangkat lunak, dan aplikasi, melalui internet. Cara kerja cloud computing adalah dengan mengakses cloud melalui internet menggunakan perangkat seperti laptop, smartphone, atau tablet. Adanya sumber daya komputasi, seperti server dan penyimpanan dikelola oleh penyedia cloud dan diakses oleh pengguna melalui internet.
                                </p>

                                <p>    Alfarizzi mengungkapkan bahwa alasan utama dirinya mengikuti kompetisi ini adalah karena cloud computing merupakan bidang yang sangat menjanjikan di dunia kerja saat ini. Oleh karena itu, ia sangat bersemangat dan bersinergi dalam mempersiapkan segala persiapan secara matang dan terstruktur. Sejak tanggal 13 Februari 2025, Alfarizzi telah memulai sesi latihan secara intensif untuk meningkatkan kemampuan dan pengetahuannya dalam bidang cloud computing. Dengan tekad yang kuat dan semangat yang tidak pernah padam, Alfarizzi berkomitmen untuk memberikan yang terbaik dalam kompetisi ini dan membuktikan dirinya sebagai salah satu yang terhebat di bidang cloud computing.
                                </p>

                                <p>    Sebelum menghadapi perlombaan, Alfarizzi menjalani persiapan dengan baik dan tekun untuk meningkatkan kemampuan dan pengetahuannya di bidang cloud computing. Alfarizzi Melakukan latihan dengan rutin secara mandiri, mulai dari memahami mekanisme service yang dipakai dalam AWS (Amazon Web Services) , memahami ulang Linux, Web Server, dan bahasa pemrograman PHP (Hypertext Preprocessor) . Ia juga menambahkan bahwa dirinya tidak ragu untuk bertanya kepada salah seorang guru apabila ada materi yang kurang dapat dipahami, sehingga ia dapat memperjelas konsep-konsep yang awalnya tidak dimengerti menurut Alfarizzi. Selain itu, Alfarizzi juga memanfaatkan waktu luang di sekolah sebagai peluang emas untuk belajar dan memperdalam pengetahuannya, sehingga ia dapat meningkatkan kemampuan dan pengetahuannya secara optimal.
                                </p>

                                <p>    Latihan demi latihan dilakukan sembari mengulas kembali materi sebelum hari perlombaan tiba. Terlebih lagi, memerlukan waktu yang lama untuk benar-benar memahami tiap-tiap service yang digunakan. Namun, usaha kerasnya tidak sia-sia. Ahmad Alfarizzi berhasil mencapai Juara 3 dalam ajang perlombaan cloud computing yang diselenggarakan dalam Lomba Kompetensi Siswa Dikmen Kabupaten Sidoarjo. Prestasi ini merupakan bukti nyata dari kerja keras dan dedikasi Alfarizzi dalam meningkatkan kemampuan dan pengetahuannya di bidang teknologi informasi. Selamat untuk Alfarizzi, karena meraih juara 3 dalam Lomba Kompetensi Siswa Dikmen Kabupaten Sidoarjo. Keberhasilan Alfarizzi dalam LKS Dikmen ini dapat menjadi inspirasi dan motivasi bagi teman-teman lain yang terus berjuang dan meningkatkan kemampuan di bidang teknologi dan informasi untuk mencapai kesuksesan yang sama.
                                </p>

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