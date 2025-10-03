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
                <h1> SANG JUARA MONOLOG FLS2N 2024</h1>
                <p class="lead">Prestasi Membanggakan Siswi SMK Antartika 2</p>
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
                                    <span><i class="bi bi-calendar3"></i>28 September 2024</span>
                                    <span><i class="bi bi-person"></i>Adelia</span>
                                    <span><i class="bi bi-eye"></i> 1,234 views</span>
                                </div>
                                <div class="article-tags">
                                    <a href="#" class="article-tag">Prestasi</a>
                                    <a href="#" class="article-tag">Monolog</a>
                                    <a href="#" class="article-tag">Lomba</a>
                                </div>
                            </div>

                            <div class="article-image">
                                <img src="../../assets/images/news/IMG-20241007-WA0119.jpg" alt="" class="img-fluid">
                            </div>

                            <div class="article-content">
                                <p class="lead">Pada ajang Festival Lomba Seni Siswa Nasional (FLS2N). Lomba ini sendiri diadakan  di Universitas Pembangunan Nasional Jatim atau biasa disebut dengan UPN. Festival Lomba Seni Siswa Nasional</p>
                                <p> Rona Uli Gracia Valentin Sinaga, merupakan siswa SMK Antartika 2 Sidoarjo, mengharumkan nama sekolah dengan meraih juara dalam lomba monolog dengan tema "berakar pada budaya, melangkah ke dunia." Pada ajang Festival Lomba Seni Siswa Nasional (FLS2N). Lomba ini sendiri diadakan  di Universitas Pembangunan Nasional Jatim atau biasa disebut dengan UPN. Festival Lomba Seni Siswa Nasional (FLS2N) adalah salah satu kunci Indonesia berjaya dimasa depan. Pengembangan talenta di bidang seni dan budaya merupakan bagian penting dari pengelolaan sumber daya manusia unggul dan berdaya asing dalam menatap persaingan dunia yang bertumpu pada inovasi dan kreativitas. 
                                </p>
                                <p>Lomba monolog ini berlangsung pada tanggal 28 September 2024 yang diadakan secara online, lomba ini tentu membuat Gracia gugup dan khawatir. Ia mengikuti lomba monolog ini H-2 minggu dan ia memulai latihan saat seminggu sebelum lomba, karena naskah yang dibuat baru jadi saat itu. "Akan sulit kalau tidak adanya kekompakan didalam tim, kita saling membantu melengkapinya bersama walaupun kami mempunyai bagian masing-masing" ujar gracia. Dalam lomba monolog via online ini hanya menyetor video monolog dengan maksimal waktu 7-10 menit. Ia berlatih setiap harinya di lapangan merah sekolah SMK Antartika 2. Tentunya Gracia sangat bersungguh-sungguh dalam lomba monolog ini. Kesulitan bagi Gracia adalah saat ia belum hafal naskah pada hari H take video. Tetapi ia bisa menemukan solusi dengan teknik improvisasi. 
                                </p>
                                <p> Mas Bima adalah pelatih teater dari Rona Uli Gracia Valentin Sinaga dalam lomba monolog ini. Tidak hanya mas Bima saja yang menjadi support system bagi Gracia, ada teman-teman teater dan teman dekatnya yaitu Haiyi. Mereka seseorang yang penting bagi Gracia saat mental ia down selama latihan. Gracia begitu stress saat latihan dalam waktu seminggu, karena ia berada dikelas 3 yang tentu saja begitu sibuk dengan tugas-tugasnya. Sejak SMP Gracia sangat tertarik dengan acting, waktu itu di SMP belum ada ekstrakulikuler teater. Akhirnya, Gracia belajar autodidak dari rumah mulai melihat dari berbagai film, menirukan mimik wajahnya, serta mengikuti dialognya. Ia mengukuti ekstrakulikuler di SMK Antartika 2 dan ia menemukan bakatnya saat itu. 
                                </p>
                                <p>Di kelas 3 ini, Gracia tidak susah membagi waktunya, saat waktu pulang sekolah ia gunakan untuk latihan, selesainya ia langsung mengerjakan tugas-tugas sekolah yang harus diselesaikan hari itu, dan dilanjutkan untuk menghafal naskah. Tidak disangka, usaha yang dilakukan Gracia sangat memuaskan, ia tidak menyangka bahwa ia bisa menjuarai lomba monolog ini. Gracia hanya memikirkan bagaimana caranya agar ia bisa menunjukkan kemampuannya yang ia bisa. Penampilan Gracia berhasil memukau juri dengan ekspresi dan penghayatan yang mendalam. Ia mendapatkan semangat dan dukungan dari orang-orang yang berada disekitarnya, membuat ia konsisten meraih juara di lomba selanjutnya.
                                </p>
                                <p> Dengan dukungan yang terus mengalir dan semangat juang yang tinggi, diharapkan SMK Antartika 2 Sidoarjo dapat terus mempertahankan tradisi juara dan menginspirasi siswa lainnya untuk berprestasi dibidang seni. Gracia memberikan pesan-pesan bagi teman-teman SMK Antartika 2 untuk tetap semangat dalam meraih cita-cita, yakni "Setiap orang mempunyai bakat berbeda-beda, jangan pernah merasa kalau kalian tidak punya bakat, karena bakat itu dicari dan digali, aku yakin kalian bisa menemukan bakat kalian kalau ada niat dalam diri, yuk mulai cari bakat kita dan bergerak menggapai yang kita inginkan."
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