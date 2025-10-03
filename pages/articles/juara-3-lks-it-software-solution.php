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
                <h1>Juara 3 LKS IT Software Solution</h1>
                <p class="lead">Prestasi Membanggakan Siswa - siswi SMK Antartika 2</p>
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
                                    <span><i class="bi bi-person"></i>Fabiola Ramziyah</span>
                                    <span><i class="bi bi-eye"></i> 1,234 views</span>
                                </div>
                                <div class="article-tags">
                                    <a href="#" class="article-tag">Prestasi</a>
                                    <a href="#" class="article-tag">IT Software</a>
                                    <a href="#" class="article-tag">Kejuruan</a>
                                    <a href="#" class="article-tag">LKS</a>
                                </div>
                            </div>

                            <div class="article-image">
                                <img src="../../assets/images/news/IMG-20250228-WA0031.jpg" alt="" class="img-fluid">
                            </div>

                            <div class="article-content">
                                <p class="lead">SMK Antartika 2 Sidoarjo merupakan sekolahnya sang juara yang lagi-lagi kembali menorehkan sebuah prestasi.</p>

                                <h2>Siapakah?</h2>
                                <p> Kafka Ahmad Sanjaya, atau yang lebih akrab disapa Kafka, merupakan salah satu siswa berbakat dari kelas 11 RPL 1 SMK Antartika 2 Sidoarjo. Baru-baru ini, Kafka berhasil meraih prestasi luar biasa dengan menjadi juara 3 dalam kategori "IT Software Solution" pada ajang Lomba Kompetensi Tingkat Dikmen Kabupaten Sidoarjo 2025. Lomba ini berlangsung pada tanggal 19 hingga 20 Februari 2025 di SMKN 2 Buduran Sidoarjo dan diikuti oleh berbagai peserta dari sekolah-sekolah di Kabupaten Sidoarjo.
                                </p>

                                <p>
                                    Lomba ini mengharuskan peserta untuk membuat aplikasi bisnis menggunakan bahasa pemrograman C# dan Kotlin. C# merupakan bahasa pemrograman berorientasi objek yang dikembangkan oleh Microsoft. Sedangkan Kotlin adalah bahasa pemrograman open source yang mendukung pemrograman berorientasi objek dan fungsional. Kafka, yang sedang menjalani magang di sebuah perusahaan, mengikuti lomba ini meskipun mengalami beberapa kendala teknis, salah satunya adalah masalah pada aktivasi Excel yang ternyata dibutuhkan dalam lomba tersebut. "Saya tidak tahu kalau dalam perlombaan ini menggunakan Excel," ungkap Kafka, menceritakan kesulitan yang ia alami saat mengikuti lomba.
                                </p>

                                <p>Namun, kendala tersebut tidak menghalangi Kafka untuk terus berusaha memberikan yang terbaik. Ia telah mempersiapkan dirinya dengan matang sejak kelas 10 semester 2. Kafka memilih untuk menggunakan metode mengerjakan LKS IT Software Nasional tahun 2019 sebagai acuan, yang ia pelajari dengan bimbingan yang intensif dari guru-guru di sekolahnya, Pak Pur dan Bu Ruri. Selain itu, dukungan dari orang tua dan teman-temannya, terutama yang tergabung dalam Club RPL, memberikan kekuatan tambahan bagi Kafka untuk tetap semangat dan percaya diri.


                                </p>

                                <p> Keinginan Kafka untuk terus berkembang tidak berhenti pada juara 3 ini. Ia memiliki motivasi yang kuat untuk meraih sertifikat tingkat provinsi. "Saya ingin mendapatkan sertifikat tambahan untuk masuk ke universitas," ujarnya. Untuk mencapai tujuan tersebut, Kafka tidak hanya bergantung pada keberuntungannya. Ia terus berlatih dan belajar dengan giat, membagi waktu antara magang dan latihan. "Setiap pulang magang, saya langsung ke sekolah untuk belajar di lab RPL bersama teman-teman yang lain," ujar Kafka. Waktu yang dimilikinya sangat terbatas karena ia harus mengikuti magang dari jam 08.00 pagi hingga jam 17.00 sore, namun ia tetap menyisihkan waktu untuk berlatih hingga larut malam. "Saya belajar di sekolah hingga sekitar jam 21.00 malam, baru pulang ke rumah," tambahnya.

                                </p>

                                <p> Prestasi Kafka ini menjadi bukti bahwa kerja keras, disiplin, dan motivasi yang kuat dapat membawa seseorang mencapai kesuksesan. Meskipun ia harus menghadapi banyak tantangan, Kafka tetap menunjukkan bahwa semangat pantang menyerah adalah kunci untuk meraih impian. Ia juga menekankan pentingnya dukungan dari orang-orang terdekat, yang menjadi sumber motivasi terbesar baginya.

                                </p>

                                <p> Bagi Kafka, meraih juara 3 adalah langkah pertama menuju tujuannya yang lebih besar. Ia berharap dapat terus berprestasi dan mencapai sertifikat tingkat provinsi yang menjadi salah satu syarat untuk melanjutkan pendidikan ke jenjang universitas. Semoga Kafka dapat terus berkembang, tidak hanya dalam hal prestasi akademik, tetapi juga dalam keterampilan dan pengalaman di dunia industri. Keberhasilan yang ia raih kali ini adalah awal dari perjalanan panjang menuju kesuksesan yang lebih besar di masa depan.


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
</body>

</html>