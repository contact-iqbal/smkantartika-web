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
                <h1>Juara 2 Kata Perorangan Karate International UNESA Rector Cup 2</h1>
                <p class="lead">Novita Dwi Intan adalah seorang siswi kelas XI Perbankan 2 di SMK Antartika 2 Sidoarjo yang baru-baru ini berhasil meraih prestasi membanggakan dengan memenangkan juara 2 dalam kategori kata perorangan pada Lomba Karate Internasional UNESA Rector Cup 2.</p>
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
                                    <span><i class="bi bi-calendar3"></i>20 Desember 2024</span>
                                    <span><i class="bi bi-person"></i>Marcha Elizabeth</span>
                                    <span><i class="bi bi-eye"></i> 1,234 views</span>
                                </div>
                                <div class="article-tags">
                                    <a href="#" class="article-tag">Prestasi</a>
                                    <a href="#" class="article-tag">Turnamen</a>
                                </div>
                            </div>

                            <div class="article-image">
                                <img src="../../assets/images/news//IMG-20250216-WA0001.jpg" alt="Tim Badminton SMK Antartika 2" class="img-fluid">
                            </div>

                            <div class="article-content">
                                <p class="lead">Novita Dwi Intan adalah seorang siswi kelas XI Perbankan 2 di SMK Antartika 2 Sidoarjo yang baru-baru ini berhasil meraih prestasi membanggakan dengan memenangkan juara 2 dalam kategori kata perorangan pada Lomba Karate Internasional UNESA Rector Cup 2. Lomba bergengsi ini diselenggarakan pada tanggal 1 hingga 20 Desember 2024 di Universitas Negeri Surabaya (UNESA). Lomba tersebut diikuti oleh peserta dari berbagai daerah, dan Novita turut berpartisipasi bersama teman-teman ekstrakurikuler karatenya yang juga berhasil meraih prestasi di kategori masing-masing.
                                </p>

                                <p>Persiapan yang dilakukan oleh Novita menjelang perlombaan sangat matang. Selain membawa perlengkapan karate yang diperlukan, yang paling penting adalah persiapan mental dan strategi untuk menghadapi lawan-lawannya. Selama perjalanan menuju kompetisi, Novita mendapat dukungan yang luar biasa dari keluarganya, pelatih, para guru, dan teman-temannya. Mereka semua memberikan semangat dan motivasi agar Novita tetap fokus dan tidak mudah menyerah. Hal ini membuat Novita semakin bersemangat dan percaya diri untuk mengikuti perlombaan. Dukungan tersebut sangat berarti bagi Novita, karena ia merasa dihargai dan semakin yakin bahwa ia mampu meraih prestasi yang lebih tinggi.

                                </p>

                                <p>Novita mulai menekuni karate sejak ia masuk ke SMK kelas dua. Pada awalnya, ia merasa penasaran dan tertarik dengan olahraga ini, kemudian ia memutuskan untuk bergabung dengan ekstrakurikuler karate di sekolah. Dari sana, ia mulai berlatih dengan tekun dan berfokus untuk mengembangkan keterampilannya. Seiring berjalannya waktu, Novita semakin serius dalam berlatih dan mengikuti berbagai kompetisi, termasuk lomba internasional yang diadakan oleh UNESA ini.
                                </p>

                                <p> Novita mengungkapkan bahwa salah satu alasan mengapa ia tertarik mengikuti lomba ini adalah untuk mengasah kemampuannya dalam karate. Selain itu, ia juga ingin mendapatkan pengalaman yang lebih banyak dan tentunya memperluas jaringan dengan peserta dari berbagai daerah. Salah satu motivasi Novita mengikuti lomba ini adalah untuk menguji kemampuan dirinya sendiri dan membuktikan bahwa dengan usaha keras, seseorang dapat mencapai hasil yang luar biasa. Ia juga ingin meraih sebanyak mungkin prestasi dan memberikan kontribusi yang positif dalam dunia karate.
                                </p>

                                <p> Saat Novita mengetahui bahwa ia berhasil meraih juara 2 dalam lomba karate ini, perasaan bahagia dan bangga langsung mengalir dalam dirinya. Kemenangan tersebut adalah hasil dari kerja keras, latihan yang tak kenal lelah, dan usaha yang maksimal selama ini, la merasa bahwa apa yang ia lakukan selama ini tidak sia-sia, dan hasil tersebut semakin memotivasi dirinya untuk terus berprestasi di bidang karate. Novita merasa dihargai atas usaha yang ia berikan, dan kemenangan ini semakin memperkuat tekadnya untuk terus mengembangkan diri dalam bidang yang ia cintai.
                                </p>

                                <p> Novita juga menekankan pentingnya untuk tidak takut mencoba hal-hal baru dalam diri sendiri. Dalam proses belajar, kita pasti akan menghadapi banyak tantangan, tetapi hal itu adalah bagian dari perkembangan diri. Selain itu, Novita juga mengingatkan untuk selalu terbuka terhadap kritik dan masukan dari orang lain, karena kritik yang membangun dapat membantu kita menjadi lebih baik dalam segala hal mencapai keahlian yang tinggi.
                                </p>
                                <p> Dengan semangat yang tinggi dan tekad yang kuat, Novita berharap bisa terus berprestasi dan menginspirasi banyak orang untuk mengejar impian mereka. Ia bersemangat mengasah kemampuan di bidang karate dan memberikan yang terbaik di setiap kesempatan yang ada. Bagi Novita, karate bukan hanya tentang meraih kemenangan, tetapi juga tentang proses belajar dan terus berkembang, serta bagaimana kita bisa mengatasi segala rintangan dan tantangan yang ada di sepanjang perjalanan hidup.</p>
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