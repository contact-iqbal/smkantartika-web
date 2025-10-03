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
                <h1>Meraih Kejuaraan Seleksi Daerah Tahun 2024
                    Calon Kompetitor The 14th WordsSkills ASEAN Competition tahun 2025 Bidang Keterampilan Industrial Automation
                </h1>
                <p class="lead"> Meraih prestasi merupakan kemampuan ketangguhan dan keberanian dalam menghadapi suatu rintangan dengan berbagai usaha yang dilakukan hingga membuahkan hasil yang diinginkan.</p>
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
                                    <span><i class="bi bi-calendar3"></i>September 2024</span>
                                    <span><i class="bi bi-person"></i>Zahra Putri</span>
                                    <span><i class="bi bi-eye"></i> 1,234 views</span>
                                </div>
                                <div class="article-tags">
                                    <a href="#" class="article-tag">Prestasi</a>
                                    <a href="#" class="article-tag">Turnamen</a>
                                </div>
                            </div>

                            <div class="article-image">
                                <img src="../../assets/images/news/18cf205abef6c018a7e231e3927193603520b2d6f02421a6d27eeee46193b9ee.0.jpg" alt="" class="img-fluid">
                            </div>

                            <div class="article-content">
                                <p class="lead">
                                    Meraih prestasi merupakan kemampuan ketangguhan dan keberanian dalam menghadapi suatu rintangan dengan berbagai usaha yang dilakukan hingga membuahkan hasil yang diinginkan. Banyaknya rintangan dan tantangan yang dihadapi dalam perlombaan akan dilalui dengan mudah dan lancar bila seseorang tersebut telah mempersiapkan diri secara mental dan fisik. Sebuah cerita inspiratif meraih kemenangan yang dapat menginspirasi banyak orang datang dari Muhammad Rafi’ Afif dari kelas XII Teknik Mekatronika atau yang lebih akrab disapa Afif, telah berhasil meraih prestasi juara 2 dalam Seleksi Daerah tahun 2024 dan menjadi calon kompetitor the 14th WordsSkills ASEAN competition tahun 2025 di bidang keterampilan Industrial Automation.

                                </p>

                                <p> Industrial Automation adalah bidang yang memfokuskan pada instrumentasi pada mesin-mesin pada industri supaya bisa dijalankan secara otomatis. Teknologi ini merupakan gabungan dari mekanik, komputer, elektronika dan informasi. Berdasarkan pengalaman dari Afif, ia bercerita bahwa kegiatan yang dilakukan dalam industrial automation adalah dengan mempelajari cara memprogram suatu mesin industri menggunakan PLC atau Programmable Logic Controller, cara memasang kabel, mempelajari sensor, serta mempelajari troubleshooting ketika ada masalah yang terjadi pada sistem otomasi.
                                </p>

                                <p>Perlombaan Seleksi Daerah tahun 2024 bidang keterampilan industrial automation dilaksanakan pada tanggal 23-27 September 2024 yang berlokasi di SMKN 1 Batam, Provinsi kepulauan Riau yang diselenggarakan oleh Direktorat Jenderal Pembinaan Pelatihan Vokasi dan Produktivitas, serta Kementerian Ketenagakerjaan Republik Indonesia. Awal permulaan Afif untuk mengikuti lomba ini adalah dengan mengikuti pelatihan di BBVP (Balai Besar Pelatihan Vokasi dan Produktivitas) Bekasi bidang industrial control. Setelah mengikuti pelatihan beberapa minggu, Afif mendapatkan informasi bahwa akan diadakan seleksi daerah bidang lomba industrial automation di Batam. Setelah mendapatkan informasi tersebut, Afif mendaftarkan dirinya dan lolos seleksi yang dilakukan secara online serta mengikuti seleksi daerah onsite di Batam.
                                </p>

                                <p> Sebelum perlombaan tiba, Afif berlatih selama 3 bulan di BBVP Bekasi. Afif mengatakan bahwa ia membagi waktu sekolah dengan waktu berlatih adalah pada saat berada di sekolah, ia fokuskan belajar terlebih dahulu. Dan setelah pulang sekolah, ia belajar dan berlatih untuk lomba. Selain mempelajari teknik dan teori untuk perlombaan, Afif melengkapi dokumen-dokumen yang dibutuhkan agar bisa mengikuti seleksi daerah bidang industrial automation. Sebelum perlombaan dimulai, tentunya Afif mempersiapkan terlebih dahulu apa yang dibutuhkan saat perlombaan dilaksanakan seperti peralatan yang akan digunakan, serta mempelajari beberapa soal dan kisi-kisi yang dibuat oleh panitia lomba. Pada saat perlombaan dimulai, Afif mengatakan bahwa ia bingung harus memulai dari mana, dan harus melakukan apa. Tetapi pada sesi lomba berikutnya, ia bisa mengatasi permasalahan yang terjadi setelah belajar dari beberapa pengalaman yang dialaminya. Dalam menghadapi tantangan yang dihadapi oleh Afif, tentunya kedua orang tuanya, para guru dari SMK Antartika 2 Sidoarjo, serta teman-temannya mendukung Afif untuk menjadi lebih semangat dalam meraih prestasi.
                                </p>

                                <p> Afif mengatakan jika ia mempunyai motivasi untuk dirinya sendiri, ia memiliki motivasi untuk bisa menjadi kompetitor di ASEAN Competition tahun 2025 di Filipina dan menjaga posisi Indonesia menjadi juara umum seperti tahun-tahun sebelumnya. Setelah perlombaan selesai, Afif bercerita bahwa ia mendapatkan banyak hal, seperti mendapatkan teman-teman baru, serta pengalaman yang dijadikan oleh Afif sebagai pelajaran dan perasaan senang ketika bisa memenangkan juara 2 karena ia bisa mengharumkan nama sekolah dan dapat membanggakan kedua orang tuanya.
                                </p>
                            </div>

                            <!-- Gallery Section -->
                            <div class="gallery-lightbox">
                                <h3 style="color: var(--primary-blue); margin-bottom: 25px; font-weight: 600;">
                                    <i class="bi bi-images"></i> Galeri Foto
                                </h3>
                                <div class="gallery-grid">

                                    <div class="gallery-item" data-title="" data-description="">
                                        <img src="../../assets/images/news/IMG-20250417-WA0008.jpg" alt="">
                                        <div class="gallery-zoom-icon">
                                            <i class="bi bi-zoom-in"></i>
                                        </div>
                                    </div>

                                    <div class="gallery-item" data-title="" data-description="">
                                        <img src="../../assets/images/news/91273fc0339ac51214b5f7b32f9798d998430a228a1b4d9d5e4535fc9a9c6bd6.0.jpg" alt="">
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