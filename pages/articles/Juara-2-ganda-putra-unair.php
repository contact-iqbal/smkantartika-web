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
                <h1>Juara-2-ganda-putra-unair</h1>
                <p class="lead">Prestasi Membanggakan Siswa SMK Antartika 2</p>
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
                                    <span><i class="bi bi-calendar3"></i>November 2024</span>
                                    <span><i class="bi bi-person"></i>AZZAHRA</span>
                                    <span><i class="bi bi-eye"></i> 1,234 views</span>
                                </div>
                                <div class="article-tags">
                                    <a href="#" class="article-tag">Prestasi</a>
                                    <a href="#" class="article-tag">Olahraga</a>
                                    <a href="#" class="article-tag">Badminton</a>
                                    <a href="#" class="article-tag">Turnamen</a>
                                </div>
                            </div>

                            <div class="article-image">
                                <img src="../../assets/images/news/IMG-20241007-WA0015.jpg" alt="Tim Badminton SMK Antartika 2" class="img-fluid">
                            </div>

                            <div class="article-content">
                                <p class="lead">SMK Antartika 2 Sidoarjo kembali menorehkan prestasi membanggakan di bidang olahraga.</p>

                                <h2>Siapakah?</h2>
                                <p>M.Raka Al Ayubi, atau yang kerap di sapa Raka, merupakan salah satu siswa berprestasi dari kelas XI DKV 4 SMK Antartika 2 Sidoarjo yang telah mengukir prestasi yang luar biasa dengan berhasil meraih juara 2 kategori "badminton ganda putra" pada ajang kejuaraan provinsi se Jawa Timur 2024, yang menunjukkan dedikasi dan kemampuan atletiknya yang sangat baik.
                                    Dengan pencapaian ini, Raka tidak hanya mengharumkan nama sekolahnya, tetapi juga menjadi inspirasi bagi siswa lainnya untuk terus berlatih dan mengembangkan bakat mereka di bidang olahraga, khususnya bulu tangkis.
                                </p>

                                <p>Lomba yang ia ikuti ini sudah pasti tidak mudah, ia memerlukan latihan yang cukup lama agar ketika lomba ia bisa dengan lancar bermain badminton. Perjalanan ia tak segampang membalikkan sebuah telapak tangan. Waktu itu tepatnya tanggal 1 Oktober 2024, merupakan lomba pertama tingkat provinsi yang ia ikuti, perlombaan tersebut dilaksanakan di GOR bulutangkis Sudirman
                                    Karena itu lomba pertama tingkat provinsi, sangat memungkinkan jika seseorang perlu banyak latihan,Raka biasanya latihan badminton di tempat khusus yang berada di Gempol, Raka melontarkan bahwa dirinya memerlukan latihan cukup lama, butuh latihan intens setiap hari ada 3 jam latihan, pagi, siang, dan malam.


                                    Sebelum Raka Memulai perlombaan ada tambahan persiapan untuk Raka, seperti tambahan porsi latihan, jaga kesehatan, mental dan tubuh
                                    "Aslinya target Raka juara 1 kalo tingkat Jawa Timur nah pas waktu di final partner ku cedera ankle yang membuat kami mainnya nggak lepas seperti biasanya, saya sebagai partner cuman ngasih semangat ajaa kalah nggapapa yang penting di jalanin dulu ternyata memang kita di beri rejeki sama tuhan buat juara 2" ujar raka
                                </p>

                                <p>Awal mula Raka bisa mengikuti lomba ini karena ia mengikuti ekstrakulikuler badminton yang ada di sekolah. Ia merasa sangat beruntung karena mendapatkan banyak sekali pengalaman dan ilmu yang diperolehnya dari ekstra kulikuler tersebut.
                                    Waktu kecil Raka mengikuti badminton kelas 3 SD, itupun karena Raka dipaksa orangtuanya, Raka masih latihan malas-malasan, tapi seketika berubah pada waktu menginjak ke jenjang SMP kelas 2 itu Raka sudah mulai cinta dan punya niat untuk latihan dengan semangat sehingga tidak butuh waktu lama, sudah mulai sering juara hingga sekarang juara nasional


                                    Koh Erwin Rendana Purnomo, beliau adalah pembimbing sekaligus pelatih Raka dalam lomba badminton yang sangat berpengalaman dan berdedikasi. Tak hanya sebagai pembimbing, beliau juga menjadi salah satu support system bagi Raka, memberikan motivasi dan dukungan moral yang sangat berarti bagi perkembangan atlet muda ini.

                                </p>

                                <p>Dengan pengalaman dan pengetahuannya, Koh Erwin membantu Raka meningkatkan keterampilan dan strategi dalam bermain badminton, serta mempersiapkan mental dan fisiknya untuk menghadapi kompetisi tingkat provinsi. Dukungan dan bimbingannya telah membantu Raka mencapai prestasi yang luar biasa, menjadi juara 2 dalam kategori ganda putra.

                                    Koh Erwin Rendana Purnomo merupakan contoh nyata dari seorang pelatih yang tidak hanya fokus pada pengembangan keterampilan atletik, tetapi juga peduli terhadap perkembangan pribadi dan mental anak asuhnya. Semoga keberhasilan Raka dapat menjadi inspirasi bagi siswa lainnya, dan Koh Erwin terus menjadi sumber motivasi bagi para atlet muda di SMK Antartika 2 Sidoarjo.
                                    Ilmu yang diberikan Koh Erwin sangat berarti bagi Raka, begitu pula sebaliknya ilmu yang diberikan kepada Raka berarti bagi sekolah.

                                </p>

                                <p>Cara Raka mengatur kerjasama tim adalah dengan cara fokus ke diri sendiri aja dan nge support temannya, jangan malah nyalahin. Sejauh ini yang menjadi support system bagi Raka adalah keluarga, pelatih dan sahabat-sahabat Raka. Ia mendapat banyak semangat dari orang - orang terdekat, yang membuat ia sangat bersungguh - sungguh dalam setiap latihan hingga event – event.

                                    Menjadi atlet bulutangkis adalah cita-cita Raka, tapi ada 2 hal yang dipikirkan oleh Raka, terkadang Raka merasa yakin bisa jadi pemain dunia, tapi terkadang juga merasa seperti gagal, tetapi Raka tetap semangat untuk meraih cita-citanya

                                    Pesan Raka untuk teman-teman SMK Antartika 2 Sidoarjo adalah, manfaatkan masa muda mu untuk hal-hal yang menguntungkan dan bisa menjamin di masa depan, mencari ilmu, pengalaman dan mencari relasi karena lebih enak muda nya susah dulu tua nya senang daripada muda nya nyantai-nyantai tua-tua nya malah sengsara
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