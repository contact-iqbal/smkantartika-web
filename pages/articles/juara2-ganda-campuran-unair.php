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
                <h1>JUARA 2 GANDA CAMPURAN UNAIR OPEN 2024</h1>
                <p class="lead">Juara 2 Ganda Campuran Unair Open 2024</p>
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
                                    <span><i class="bi bi-calendar3"></i>5 Oktober 2024</span>
                                    <span><i class="bi bi-person"></i>Laras</span>
                                    <span><i class="bi bi-eye"></i> 9,287 views</span>
                                </div>
                                <div class="article-tags">
                                    <a href="#" class="article-tag">Prestasi</a>
                                    <a href="#" class="article-tag">Lomba</a>
                                </div>
                            </div>

                            <div class="article-image">
                                <img src="../../assets/images/news/IMG-20241108-WA0021.jpg" alt="" class="img-fluid">
                            </div>

                            <div class="article-content">
                                <p class="lead">M.Raka Al Ayubi, atau yang kerap di sapa Raka merupakan salah satu siswa dari kelas XI DKV 4 SMK Antartika 2 Sidoarjo yang telah mengukir prestasi yang luar biasa dengan berhasil meraih juara 2 kategori "Badminton ganda campuran" pada ajang kejuaraan bulutangkis Unair Open 2024 pada tanggal 5 Oktober 2024 yang dilaksankan di kampus B Universitas Airlangga.</p>
                                <P>Bulutangkis adalah olahraga yang mengutamakan kecepatan, keterampilan, dan kerjasama tim, apalagi dalam nomor ganda campuran. Di turnamen bulutangkis, meraih posisi juara kedua bukanlah pencapaian yang mudah. Meskipun bukan juara pertama, menempati posisi runner-up adalah bukti kemampuan dan perjuangan luar biasa dari pasangan ganda campuran. Raka dapat memetik banyak pembelajaran berharga. Salah satunya adalah pentingnya kekompakan dan kerjasama tim yang solid. Dalam olahraga ini, sering kali faktor mental dan ketahanan fisik lebih diuji dibandingkan dengan teknik semata.</P>
                                <P>Awal mula Raka mengikuti lomba ini karena ia mengikuti ekstrakurikuler badminton yang berada di sekolah. Ia merasa sangat beruntung karena mendapatkan banyak sekali pengalaman dan ilmu yang diperolehnya dari ekstrakurikuler tersebut. Lomba yang sedang ia ikuti ini sudah pasti tidak mudah, Raka memerlukan latihan yang cukup lama agar ketika lomba bisa bersaing dan lebih unggul dari lawan. Perjalanannya tak segampang membalikkan sebuah telapak tangan. Karena ini merupakan lomba yang kesekian kalinya, sangat memungkinkan jika seseorang perlu banyak latihan, Raka melontarkan bahwa dirinya memerlukan waktu latihan cukup lama, butuh waktu latihan intens setiap 1 bulan penuh persiapan. Ada juga tambahan porsi latihan, serta menjaga kesehatan mental dan tubuh.</P>
                                <P>Diwaktu kecil Raka mengikuti  lomba badminton kelas 3 SD, Raka mengikuti lomba tersebut karena dipaksa oleh orangtuanya, Masa itu Raka masih latihan dengan malas-malasan, tapi seketika berubah saat Raka menginjak jenjang SMP kelas 2. Mulai saat itulah Raka  mulai  jatuh cinta dengan badminton dan memiliki niat untuk lebih bersemangat saat latihan. Sehingga tidak butuh waktu lama, Raka mulai lihai dan ahli dalam bermain badminton. Hingga sering memenangkan juara hingga sekarang berhasil meraih juara nasional.</P>
                                <P>Koh Erwin Rendana Purnomo, beliau adalah pembimbing sekaligus pelatih Raka dalam lomba badminton. Tak hanya sebagai pembimbing, beliau juga menjadi salah satu support system bagi Raka, memberikan dukungan dan motivasi yang sangat berarti bagi Raka untuk mencapai prestasi terbaiknya. Dengan bimbingan dan dukungannya, Raka dapat meningkatkan keterampilan dan percaya dirinya dalam bermain badminton.</P>
                                <P>Menjadi atlet bulutangkis adalah cita-cita Raka, namun ada 2 hal yang dipikirkan oleh Raka. Raka merasa yakin untuk bisa menjadi pemain dunia, tapi terkadang juga merasa gagal dalam cita-cita yang diimpikannya. Namun Raka tetap semangat dan optimis untuk meraih cita-citanya. Untuk kali ini Raka sudah tidak terlalu memikirkan jika ia gagal menjadi pemain bulutangkis dunia, setidaknya Raka masih mempunyai tabungan hasil juara-juaranya selama ini untuk digunakan sebagai usaha yang bisa di andalkan.</P>
                                <P>Raka berhasil menempati posisi juara kedua dalam turnamen bulutangkis. Tentu hal ini menjadi motivasi bagi raka untuk terus berkembang. Meskipun belum meraih posisi pertama, pencapaian ini bisa menjadi batu loncatan menuju kemenangan berikutnya. Setiap juara kedua berhak bangga atas pencapaiannya, karena mereka telah berusaha dengan maksimal dan memberi yang terbaik di lapangan, "kalau kerjasama tim itu ada yang susah ada yang tidak, namun itu tidak masalah, yang penting fokus ke diri sendiri saja dan memberi support teman, dan jangan saling menyalahkan" , ujar Raka.</P>
                                <P>Pesan Raka untuk teman-teman SMK Antartika 2 Sidoarjo adalah, "Gunakan masa muda kalian untuk hal-hal yang positif dan membangun masa depan. Cari ilmu sebanyak-banyaknya, kumpulkan pengalaman berharga, dan jalin relasi yang baik. Percayalah, ini akan memudahkan hidup kalian di masa depan. Jadi, jangan sia-siakan kesempatan yang ada di depan mata. Lebih baik menikmati hidup dengan santai di masa tua nanti, daripada menyesali kesempatan yang terlewatkan di masa muda."</P>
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