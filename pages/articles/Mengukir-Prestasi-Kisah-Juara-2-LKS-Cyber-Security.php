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
                <h1>Mengukir Prestasi : Kisah Juara 2 LKS Cyber Security</h1>
                <p class="lead">Prestasi Membanggakan Murid-murid SMK Antartika 2</p>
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
                                    <span><i class="bi bi-person"></i>Naura Millah</span>
                                    <span><i class="bi bi-eye"></i> 1,234 views</span>
                                </div>
                                <div class="article-tags">
                                    <a href="#" class="article-tag">Prestasi</a>
                                    <a href="#" class="article-tag">Turnamen</a>
                                </div>
                            </div>

                            <div class="article-image">
                                <img src="../../assets/images/news/IMG-20250304-WA0003.jpg" alt="Tim Badminton SMK Antartika 2" class="img-fluid">
                            </div>

                            <div class="article-content">
                                <p class="lead">Kesuksesan dalam perlombaan tim tidak hanya bergantung pada kemampuan individu, tetapi juga pada kemampuan tim untuk bekerja sama dan mencapai tujuan bersama. Dalam sebuah tim yang terbentuk solidaritas, setiap anggota memiliki peran penting dalam mencapai kesuksesan dan memenangkan perlombaan. Perlombaan tim cyber security menjadi ajang untuk menguji kemampuan dan kekuatan tim dalam menghadapi era digital yang semakin canggih.
                                </p>

                                <p>Seperti lomba yang diikuti oleh salah satu siswa SMK Antartika 2 Sidoarjo yaitu Muhammad Syafiq Paradisam dari XI RPL 2 dalam Lomba Kompetensi Siswa Dikmen Kabupaten Sidoarjo tahun 2025. Lomba Kompetensi Siswa cyber security ini merupakan perlombaan tim yang dilaksanakan pada tanggal 19-20 Februari 2025 dan diselenggarakan di sekolah SMK Antartika 2 Sidoarjo. Melalui perlombaan yang melibatkan tim ini, ananda Syafiq dan teman-teman satu timnya berhasil meraih Juara 2 LKS bidang Cyber Security.
                                </p>

                                <p>Cyber security atau keamanan siber adalah praktik yang melindungi sistem, jaringan, dan data dari ancaman digital seperti serangan hacker, malware, dan pencurian data. Tujuan utama cyber security yaitu untuk menjaga kerahasiaan, integritas, dan ketersediaan informasi agar tidak disalahgunakan oleh pihak yang tidak berwenang. Oleh kerena itu, cyber security sering diikutsertakan dalam lomba-lomba antar sekolah tingkat kabupaten, provinsi, maupun tingkat nasional.
                                </p>

                                <p>Untuk meraih juara 2 dan menyelesaikan tantangan-tantangan yang diberikan saat lomba, ananda Syafiq membagikan bagaimana strategi yang dilakukan olehnya ketika lomba dilaksanakan. Karena lomba cyber security ini adalah perlombaan tim, maka dalam lomba kali ini Syafiq membagi tugas menjadi beberapa bidang. Ia berfokus pada bidang reverse engineering, binary exploitation, forensic, dan menjadi penyerang. Sedangkan temannya berfokus pada bidang web exploitation, cryptography, forensic, dan menjadi pertahanan. Syafiq juga menyebutkan bahwa tidak ada teknik khusus dalam cyber security.
                                </p>

                                <p>Cyber security hanya membutuhkan latihan CTF (Capture The Flag), menggunakan OS Linux, belajar dasar jaringan, dan lain sebagainya dengan sesering mungkin. Menurut Syafiq alat yang efektif ketika mendapat tantangan selama lomba adalah menggunakan sistem operasi linux, dan menginstall tools-tools yang dibutuhkan, seperti encoder dan decoder untuk mempermudahkan dalam bermain cryptography karena di tempat untuk melaksanakan perlombaan tidak disediakan internet untuk melakukan penginstalan.
                                </p>

                                <p>Dengan berhasilnya Ananda Syafiq dalam lomba cyber security, Syafiq ingin mencoba berlatih lagi dalam CFT (Capture The Flag), menambah lebih banyak jam praktek, serta mempelajari beberapa teknik hardening. Syafiq juga ingin mengikuti lomba antar kabupaten maupun kota. Ia ingin mengembangkan bakatnya hingga dapat memenangkan juara lomba tingkat provinsi, dan menjadi ahli dalam bidang cyber security. Karena menurut Syafiq, cyber security di era digital sangatlah penting serta cyber security sangat berkaitan dengan keamanan data, aplikasi, dan lain sebagainya dalam perusahaan. Menurut Syafiq, bidang ini sangat dibutuhkan oleh Perusahaan agar terhindar dari serangan hacker.</p>

                                <p>Motivasi ananda Syafiq dan timnya untuk mengikuti lomba cyber security yaitu untuk mendapatkan ilmu serta pengalaman baru. Untuk menghadapi lomba ini, Syafiq dan teman-teman satu timnya mempersiapkan diri dengan belajar dan memperbanyak latihan. Ketika mendengar pengumuman bahwa tim cyber security SMK Antartika 2 Sidoarjo meraih juara 2, Syafiq dan teman-temannya merasakan kesenangan yang luar biasa. Karena mereka merasakan semua usahanya dengan berlatih serta belajar sebelum mengikuti lomba cyber security dapat diimplementasikan dengan baik dan benar pada lomba kali ini. </p>
                            </div>

                            <!-- Gallery Section -->
                            <div class="gallery-lightbox">
                                <h3 style="color: var(--primary-blue); margin-bottom: 25px; font-weight: 600;">
                                    <i class="bi bi-images"></i> Galeri Foto
                                </h3>
                                <div class="gallery-grid">

                                    <div class="gallery-item" data-title="" data-description="">
                                        <img src="../../assets/images/news/IMG-20250304-WA0004.jpg" alt="">
                                        <div class="gallery-zoom-icon">
                                            <i class="bi bi-zoom-in"></i>
                                        </div>
                                    </div>

                                    <div class="gallery-item" data-title="" data-description="">
                                        <img src="../../assets/images/news/IMG-20250304-WA0005.jpg" alt="">
                                        <div class="gallery-zoom-icon">
                                            <i class="bi bi-zoom-in"></i>
                                        </div>
                                    </div>

                                    <div class="gallery-item" data-title="" data-description="">
                                        <img src="../../assets/images/news/IMG-20250304-WA0006.jpg" alt="">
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