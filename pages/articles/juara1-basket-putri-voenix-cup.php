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
                <h1>JUARA 1 TIM BASKET PUTRI VOENIX CUP</h1>
                <p class="lead">Tim Basket Putri Juara 1 Lomba 3x3 Voenix Cup</p>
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
                                    <span><i class="bi bi-person"></i>Hafidziyya,Shofi</span>
                                    <span><i class="bi bi-eye"></i> 8,745 views</span>
                                </div>
                                <div class="article-tags">
                                    <a href="#" class="article-tag">Prestasi</a>
                                    <a href="#" class="article-tag">Lomba</a>
                                </div>
                            </div>

                            <div class="article-image">
                                <img src="../../assets/images/news/IMG_20250304_144104.jpg" alt="" class="img-fluid">
                            </div>

                            <div class="article-content">
                                <p class="lead">Surabaya, 13-14 Desember 2024 – Tim basket putri dari SMK Antartika 2 Sidoarjo berhasil meraih juara 1 dalam kompetisi Voenix Cup 3x3 yang berlangsung selama dua hari di Surabaya. Ajang bergengsi ini mempertemukan berbagai tim sekolah menengah atas terbaik dari wilayah Jawa Timur, menjadikan kemenangan ini prestasi yang luar biasa bagi SMK Antartika 2 Sidoarjo. Dalam pertandingan final yang sengit, tim SMK Antartika 2 Sidoarjo menunjukkan kekompakan, strategi matang, dan semangat juang yang tinggi. Dukungan dari pelatih, guru, serta rekan-rekan sekolah menjadi salah satu kunci keberhasilan mereka.</p>
                                <P>Sejak babak penyisihan, tim putri SMK Antartika 2 Sidoarjo telah menunjukkan performa yang mengesankan. Dengan kerja sama tim yang solid, mereka berhasil mengalahkan lawan-lawan tangguh dan melaju hingga babak final. Pertandingan puncak berlangsung intens, namun tim SMK Antartika 2 Sidoarjo berhasil menguasai permainan dengan skor akhir yang meyakinkan. Pemain basket tim putri, dalam wawancaranya, menyampaikan rasa bangga terhadap usaha dan dedikasi para pemain. "Mereka bekerja keras selama persiapan hingga hari pertandingan. Kemenangan ini adalah hasil dari kerja keras dan semangat pantang menyerah."</P>
                                <P>Tim basket putri SMK Antartika 2 Sidoarjo memasuki ajang Voenix Cup dengan semangat juang yang tinggi dan persiapan yang matang. Sebelum turnamen, tim ini menjalani berbagai latihan intensif, baik dari segi teknik bermain basket, penguatan fisik, hingga mentalitas bertanding. Latihan yang disiplin dan terfokus pada peningkatan keterampilan individu serta kekompakan tim membuat mereka siap menghadapi tantangan dalam setiap pertandingan. Pada babak penyisihan yang berlangsung pada 13 - 14 Desember, tim SMK Antartika 2 Sidoarjo tampil dominan dengan mengalahkan sejumlah lawan tangguh. Meskipun sebagian besar tim yang mereka hadapi memiliki kekuatan yang cukup seimbang, permainan kolektif dan komunikasi yang solid antara pemain menjadi kunci kemenangan mereka.</P>
                                <P>Dalam beberapa pertandingan, mereka berhasil tampil impresif dengan skill - skill yang luar biasa. Mereka juga menunjukkan permainan yang  sangat mengesankan dengan kemampuan bertahan yang solid dan pergerakan yang cerdas. Keberhasilan tim basket putri SMK Antartika 2 Sidoarjo meraih juara 1 di Voenix Cup 3x3 2024 tidak terlepas dari beberapa faktor kunci, antara lain: Persiapan yang Matang, Kekompakan Tim, Mentalitas Juara, Dukungan Penuh dari Sekolah dan Orang Tua</P>
                                <P>Dengan kemenangan ini, tim basket putri SMK Antartika 2 Sidoarjo berhasil meraih piala juara, uang tunai, dan juga sertifikat. Prestasi ini tidak hanya mengharumkan nama sekolah, tetapi juga menjadi motivasi bagi siswa-siswi lain di sekolah tersebut untuk mengembangkan bakat di bidang olahraga. Pelatih Bapak Muhammad Risqi Himawan juga memberikan motivasi untuk tim, "selalu bersyukur dan kembangkan diri dan percaya bahwa semua proses ada hasil." Dan juga ada motivasi dari salah satu pemain basket yaitu Nisa, motivasi Nisa ialah, " kemenangan butuh kekompakkan dan mentalitas yang baik. Selalu percaya dan nikmati prosesnya. Berikan yang terbaik disetiap langkah  yang di ambil."</P>
                                <P>Sekolah juga berharap agar kemenangan ini dapat menjadi inspirasi bagi sekolah-sekolah lain di Sidoarjo dan Jawa Timur untuk semakin memprioritaskan pengembangan olahraga di kalangan siswa, khususnya bola basket. Selain itu, semoga lebih banyak siswa yang tertarik dan terinspirasi untuk mengembangkan bakatnya, tidak hanya di bidang akademik, tetapi juga olahraga.</P>
                                <P>Kemenangan tim basket putri SMK Antartika 2 Sidoarjo dalam Voenix Cup 3x3 pada 13-14 Desember 2024 adalah bukti nyata dari hasil kerja keras, persiapan matang, dan semangat juang yang tinggi. Tim ini tidak hanya berhasil meraih juara, tetapi juga menunjukkan pentingnya kekompakan tim, mentalitas positif. Semoga prestasi ini dapat menginspirasi lebih banyak siswa untuk berprestasi, baik di bidang olahraga maupun bidang lainnya, serta mengharumkan nama sekolah dan daerah.</P>
                                <P>Selamat untuk tim basket SMK Antartika 2 Sidoarjo atas pencapaian yang luar biasa ini! Semoga prestasi ini menjadi awal dari kesuksesan yang lebih besar di masa depan.</P>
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