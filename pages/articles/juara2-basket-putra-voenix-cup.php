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
                <h1>JUARA 2 TIM BASKET PUTRA VOENIX CUP</h1>
                <p class="lead">Tim Basket Putra SMK Antartika 2 Sidoarjo Raih Juara 2 di Voenix Cup</p>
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
                                    <span><i class="bi bi-calendar3"></i>14 Desember 2024</span>
                                    <span><i class="bi bi-person"></i>Shynta,Stefanya</span>
                                    <span><i class="bi bi-eye"></i> 7,241 views</span>
                                </div>
                                <div class="article-tags">
                                    <a href="#" class="article-tag">Prestasi</a>
                                    <a href="#" class="article-tag">Lomba</a>
                                </div>
                            </div>

                            <div class="article-image">
                                <img src="../../assets/images/news/IMG-20250417-WA0072.jpg" alt="" class="img-fluid">
                            </div>

                            <div class="article-content">
                                <p class="lead">Pada tanggal 13-14 Desember 2024, tim basket putra SMK Antartika 2 Sidoarjo menunjukkan semangat juang yang luar biasa dan kemampuan bermain basket yang sangat baik dalam turnamen basket 3×3 Voenix Cup yang berlangsung di SMA Pirngadi, Surabaya. Kompetisi ini diikuti oleh berbagai tim tangguh dari sejumlah sekolah di Jawa Timur, menjadikan ajang ini sebagai salah satu kompetisi basket paling bergengsi di wilayah tersebut. Dengan kemampuan dan kerja sama tim yang solid, SMK Antartika 2 Sidoarjo berhasil mengukir prestasi membanggakan dengan meraih juara 2 dalam turnamen ini. Prestasi ini tidak hanya menunjukkan kemampuan tim basket putra SMK Antartika 2 Sidoarjo dalam bermain basket, tetapi juga membuktikan bahwa sekolah ini memiliki potensi besar dalam bidang olahraga, khususnya basket.</p>
                                <P>Persiapan menuju turnamen basket 3×3 Voenix Cup memakan waktu kurang lebih satu bulan, dengan latihan intensif yang dilakukan di lapangan sekolah SMK Antartika 2 Sidoarjo. Menurut salah satu pemain, pengalaman ini telah memberikan banyak pelajaran berharga, termasuk pentingnya kerja sama tim, saling percaya, dan tidak meremehkan lawan. "Kami belajar banyak hal, mulai dari kerja sama tim, saling percaya, hingga tidak meremehkan lawan. Ini menjadi pelajaran berharga bagi kami," ungkapnya.</P>
                                <P>Selama turnamen, tim basket menghadapi berbagai tantangan. Meskipun tidak ada kendala signifikan selama pertandingan, faktor cuaca sempat menjadi penghambat. Hujan deras membuat salah satu pertandingan harus dihentikan dan diundur keesokan harinya. Namun, hal ini tidak mengurangi semangat tim untuk tetap fokus pada target mereka. Dalam mempersiapkan diri untuk turnamen basket 3×3 Voenix Cup, tim basket putra SMK Antartika 2 Sidoarjo dibawah bimbingan pelatih bapak Muhammad Risqi Himawan menjalani proses persiapan yang intensif dan terarah. Para pemain bekerja keras untuk membangun chemistry yang kuat, memperkuat kerja sama tim, serta menjaga motivasi diri untuk mencapai hasil yang maksimal. Selain itu, tim juga memastikan bahwa seluruh syarat administrasi turnamen terpenuhi dengan baik, sehingga mereka dapat fokus pada persiapan teknis dan taktis di lapangan. Strategi di lapangan yang terarah dan komunikasi antar pemain yang efektif menjadi kunci keberhasilan tim, memungkinkan mereka untuk mengantisipasi dan merespons situasi yang berkembang selama pertandingan.</P>
                                <P>"Perasaan saya sangat senang dan bangga bisa meraih juara 2. Ini adalah hasil kerja keras kami bersama," ujar salah satu pemain dengan penuh rasa syukur. Ia juga menambahkan bahwa dukungan dari orang tua, teman-teman, rekan satu tim, dan pelatih menjadi dorongan besar untuk mencapai prestasi ini. Meski jadwal latihan dan turnamen cukup padat, para pemain mampu mengelola waktu mereka dengan baik. "Kami membuat jadwal yang jelas dan memprioritaskan apa yang penting untuk dikerjakan terlebih dahulu," jelasnya.</P>
                                <P>Keberhasilan ini diharapkan dapat menjadi motivasi bagi dapat menjadi motivasi bagi siswa-siswa lainnya untuk terus berprestasi dan mengembangkan bakat mereka dalam berbagai bidang, termasuk olahraga. Prestasi ini menjadi bukti bahwa semangat, kerja keras, dan kerja sama yang baik mampu menghasilkan pencapaian yang membanggakan. Tim basket SMK Antartika 2 Sidoarjo juga berharap dapat terus mengembangkan kemampuan mereka dan meraih prestasi lebih tinggi di masa depan. Dengan demikian, SMK Antartika 2 Sidoarjo dapat menjadi sekolah yang unggul dalam meraih prestasi di berbagai bidang.</P>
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
</body>

</html>