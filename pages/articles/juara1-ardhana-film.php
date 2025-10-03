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
                <h1>JUARA 1 ARDHANA FILM</h1>
                <p class="lead">Dari Sekolah ke Layar Lebar : Kisah Tim SMK Antartika dalam Lomba Pembuatan Film</p>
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
                                    <span><i class="bi bi-person"></i>Laras</span>
                                    <span><i class="bi bi-eye"></i> 7,124 views</span>
                                </div>
                                <div class="article-tags">
                                    <a href="#" class="article-tag">Prestasi</a>
                                    <a href="#" class="article-tag">Lomba</a>
                                </div>
                            </div>

                            <div class="article-image">
                                <img src="../../assets/images/news/20250422_181935.jpeg" alt="" class="img-fluid">
                            </div>

                            <div class="article-content">
                                <p class="lead">Lomba pembuatan film memang menjadi salah satu ajang yang sangat dinantikan oleh para pelajar, tak terkecuali di SMK Antartika. Salah satu tim yang baru saja mengikuti lomba pembuatan film ini berbagi pengalaman dan perjalanan mereka dalam proses produksi. Mereka mengungkapkan bagaimana mereka mempersiapkan diri dan menjalani lomba, serta berbagai tantangan yang dihadapi selama pembuatan film.</p>
                                <P>Lomba ini diadakan setiap tahun sekali dan biasanya dimulai dengan pembukaan pendaftaran pada bulan Mei. Tahun ini, lomba tersebut diselenggarakan secara online, sementara acara awarding atau pengumuman pemenang dilaksanakan secara offline di SMA Islam Dian Didaktikadidaktika, Depok. Meskipun dilaksanakan secara daring, para peserta tetap memiliki kesempatan untuk bertemu langsung dalam acara penghargaan yang sangat dinantikan. Acara awarding ini menjadi momen yang sangat spesial karena dihadiri oleh berbagai pihak, termasuk juri dan peserta lainnya yang telah berjuang keras sepanjang kompetisi.</P>
                                <P>Proses pembuatan film yang mereka ikuti membutuhkan waktu sekitar 3 hingga 4 bulan, mulai dari pra-produksi hingga pasca-produksi. Lokasi syuting diambil di SMK Antartika dan Desa Siwalan Panji, dengan banyak tantangan yang harus dihadapi, seperti waktu yang terbatas serta penggunaan perangkat yang terbatas dan harus dimaksimalkan. Namun, dengan semangat yang tinggi dan kerja sama yang baik, tim ini berhasil menjalankan produksi dengan lancar. Di luar tantangan teknis, mereka juga harus mengatur waktu dengan baik agar tetap bisa menjalani kegiatan sekolah secara normal.</P>
                                <P>Sebelum memulai lomba, mereka melakukan persiapan yang matang. Persiapan tersebut meliputi pengembangan cerita, penyusunan timeline produksi, dan pengelolaan dana. Setiap anggota tim memiliki peran masing-masing, mulai dari sutradara hingga teknisi. Tim yang solid sangat diperlukan agar produksi film bisa berjalan sesuai rencana. Salah satu tantangan terbesar adalah pengelolaan waktu, mengingat mereka harus menyelesaikan pekerjaan ini sambil tetap menjalani aktivitas sekolah. Oleh karena itu, mereka sepakat untuk memanfaatkan waktu akhir pekan untuk melakukan produksi, sementara pada hari-hari biasa tetap fokus pada sekolah.</P>
                                <P>Dalam proses pengerjaan film, kerja sama tim menjadi kunci utama. Sutradara tim, yang juga merupakan salah satu peserta lomba, mengungkapkan bahwa menjaga suasana yang menyenangkan dan menyuntikkan humor dalam proses produksi menjadi faktor penting dalam menciptakan chemistry yang baik di antara anggota tim. Meskipun pekerjaan ini tidak mudah, mereka merasa lebih mudah menjalani setiap tahapan produksi karena memiliki frekuensi yang sama dan saling memahami satu sama lain. Hal ini menciptakan ikatan yang lebih kuat antar anggota tim, yang tentu saja sangat penting dalam menghasilkan karya yang berkualitas.</P>
                                <P>Selain itu, mereka juga menghadapi kendala dalam hal editing, terutama terkait dengan perangkat yang digunakan dan penataan suara. Beberapa anggota tim sempat merasa kesulitan dengan perangkat keras yang tidak terlalu mendukung, namun mereka tidak patah semangat. Mereka terus berusaha untuk mengatasi kendala tersebut dengan bantuan dari pelatih mereka, Pak Bismar, yang telah banyak memberikan arahan dan bimbingan sepanjang proses. Beliau tidak hanya membantu dalam aspek teknis, tetapi juga memberikan motivasi agar tim tetap optimis meski menghadapi berbagai rintangan.</P>
                                <P>Pembuatan film ini bukan hanya sekedar tentang lomba, tetapi juga tentang passion yang dimiliki oleh setiap anggota tim. Sejak kelas 10, mereka sudah tertarik dengan dunia broadcasting, dan mengikuti ekstrakurikuler di bidang tersebut menjadi langkah awal yang sangat berarti. Motivasi mereka pun tidak hanya berhenti pada lomba ini, tetapi untuk berkarir di industri film yang lebih luas, terutama di rumah produksi film layar lebar. Mereka berharap, pengalaman ini bisa menjadi batu loncatan untuk mengejar impian mereka di dunia perfilman.</P>
                                <P>Menghadapi tantangan yang ada, mereka pun memberikan pesan untuk teman-teman di SMK Antartika 2. Pesan yang mereka sampaikan adalah untuk tetap konsisten pada bidang yang disukai dan menciptakan kenyamanan dalam bekerja di dalamnya. Dengan semangat yang kuat dan kerja keras, semua tantangan dapat dihadapi, dan cita-cita pun akan tercapai. Mereka menekankan pentingnya ketekunan dan kegigihan dalam mengejar mimpi, karena setiap langkah yang diambil akan mengarah pada pencapaian yang lebih besar di masa depan.</P>
                                <P>Proses ini mengajarkan bahwa dalam dunia film, seperti halnya dalam kehidupan, kerja keras, persiapan yang matang, dan kerja sama tim adalah hal yang sangat penting. Walaupun menghadapi kendala dan tantangan, dengan semangat yang tinggi dan usaha yang tidak kenal lelah, setiap impian pasti bisa diwujudkan. Selain itu, pengalaman ini juga membuktikan bahwa saat kita mengejar sesuatu dengan penuh cinta dan dedikasi, prosesnya sendiri akan menjadi perjalanan yang sangat berharga dan penuh pembelajaran.</P>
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