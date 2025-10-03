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
                <h1>Kisah Perjalanan Inspiratif dalam Dunia Berkuda:
                    Dari Ketertarikan hingga Menjadi Juara
                </h1>
                <p class="lead">Berkuda merupakan olahraga yang menguji fisik sekaligus melatih mental dan emosi dengan cara unik dan menantang.</p>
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
                                    <span><i class="bi bi-calendar3"></i>20 April 2025</span>
                                    <span><i class="bi bi-person"></i>Zahra Putri</span>
                                    <span><i class="bi bi-eye"></i> 1,234 views</span>
                                </div>
                                <div class="article-tags">
                                    <a href="#" class="article-tag">Prestasi</a>
                                    <a href="#" class="article-tag">Turnamen</a>
                                </div>
                            </div>

                            <div class="article-image">
                                <img src="../../assets/images/news/IMG-20250423-WA0024.jpg" alt="" class="img-fluid">
                            </div>

                            <div class="article-content">
                                <p class="lead">
                                    Berkuda merupakan olahraga yang menguji fisik sekaligus melatih mental dan emosi dengan cara unik dan menantang. Widya Ayu Pratista Salsabila atau yang akrab disapa Widya, merupakan seorang penunggang kuda muda dari kelas 12 Akuntansi 6 telah membuktikan bahwa dengan ketekunan semangat dan dedikasi kuat, impian untuk berprestasi di dunia berkuda dapat terwujud. Widya menunjukkan bahwa olahraga berkuda bukan hanya tentang menunggang kuda tetapi juga membangun kepercayaan diri, disiplin, dan kemampuan mengatasi rintangan. Dengan kesabaran dan kerja keras, Widya membuktikan bahwa usia muda bukan penghalang untuk mencapai kesuksesan di bidang olahraga yang membutuhkan ketangkasan dan ketepatan ini.
                                </p>

                                <p> Perlombaan ini berlangsung pada tanggal 17-20 April 2025 di Agis Horse Club. Dari kompetisi inilah Widya meraih kemenangan yang berlimpah. Beberapa prestasinya yang diraih yaitu, dalam kategori Dressage, ia berhasil meraih Juara 1 Dressage Introductory Open dan Juara 3 Dressage Preliminary German, serta Juara 3 Dressage Introductory U18. Di sisi lain, dalam kompetisi Show Jumping, Widya menunjukkan keahliannya dengan menjadi Juara 1 Show Jumping 60cm dan Juara 2 Show Jumping 75cm. Prestasi lainnya termasuk posisi ke-4 dalam Dressage Preliminary German U18.
                                </p>

                                <p> Widya mengawali perjalanan berkudanya sejak duduk di kelas 3 SD. Ketertarikan awalnya muncul ketika ia melihat orang lain menunggangi kuda dengan penuh kesenangan. “Saat pertama melihat orang menunggangi kuda, saya langsung terkesan dan merasa penasaran ingin mencoba,” ungkapnya. Dari rasa penasaran tersebut, ia mulai berlatih dan mengikuti kompetisi berkuda. Perjalanan yang dilaluinya penuh dengan tantangan. Ia harus menghadapi suka dan duka, termasuk jatuh dari kuda, namun juga menemukan teman-teman baru yang memiliki minat yang sama.
                                </p>

                                <p> Tantangan terbesar yang dihadapi Widya selama persiapan lomba adalah membangun hubungan yang baik dengan kudanya. “Harus bisa menyatu dengan kuda, terutama,” jelasnya. Hal ini menunjukkan bahwa berkuda bukan hanya tentang keterampilan fisik, tetapi juga tentang membangun ikatan emosional dengan hewan yang ditunggangi. Untuk menjalani perlombaan, Widya juga menekankan pentingnya persiapan mental dan fisik. Rutinitas latihan harian Widya sangat disiplin. Ia berlatih setiap hari di Yussar Horse Club, tempat di mana ia mengasah keterampilan dan membangun kepercayaan diri. Namun, saat menjelang lomba, rasa tegang dan tekanan sering kali menghampiri. “Tentu ada rasa tegang, minder melihat lawan yang lebih unggul,” akunya. Untuk mengatasi rasa tersebut, Widya mengandalkan doa dan berusaha untuk tetap menikmati prosesnya.
                                </p>

                                <p> Strategi yang digunakan Widya untuk meraih kemenangan dalam lomba adalah menjalaninya dengan serius dan selalu fokus tetapi santai. Pendekatan ini membantunya untuk tetap fokus tanpa terbebani oleh tekanan. Inspirasi Widya dalam dunia berkuda adalah kakak Nabila Syakieb, yang menjadi panutannya dalam mengejar prestasi. Widya menilai perkembangan dirinya sebagai penunggang kuda masih perlu banyak belajar. “Masih perlu belajar lebih banyak lagi,” ungkapnya dengan rendah hati. Lomba yang diikuti juga terdiri dari kategori tim dan tunggal.
                                </p>

                                <p>
                                    Melihat masa depan kariernya di dunia berkuda, Widya optimis. “Saya merasa lebih baik dari yang kemarin,” ungkap Widya. Ia menyadari bahwa kesuksesannya tidak lepas dari peran pelatihnya, M. Idham Purnama, yang berkontribusi besar dalam pencapaian prestasinya. “Beliau berperan sangat penting, karena saya bisa memenangkan kompetisi yang luar biasa seperti ini berkat beliau,” ungkapnya
                                </p>

                                <p>
                                    Widya juga memiliki pesan untuk teman-teman di SMK Antartika 2 Sidoarjo yang ingin menggapai mimpi mereka. “Jangan pernah berputus asa dan selalu belajar lagi. Jangan melihat lawan sebagai musuh, tapi jadikan lawan sebagai teman,” pesannya. Dengan semangat dan dedikasi yang tinggi, Widya menjadi contoh nyata bahwa dengan kerja keras dan ketekunan, impian untuk berprestasi di dunia berkuda dapat dicapai. Perjalanan Widya dalam dunia berkuda dapat menjadi inspirasi bagi banyak orang, terutama bagi mereka yang ingin mengejar dan meraih prestasi. Dengan terus berlatih dan tidak pernah menyerah, siapa pun dapat mencapai puncak kesuksesan dalam bidang yang mereka cintai.
                                </p>
                            </div>

                            <!-- Gallery Section -->
                            <div class="gallery-lightbox">
                                <h3 style="color: var(--primary-blue); margin-bottom: 25px; font-weight: 600;">
                                    <i class="bi bi-images"></i> Galeri Foto
                                </h3>
                                <div class="gallery-grid">

                                    <div class="gallery-item" data-title="" data-description="">
                                        <img src="../../assets/images/news/IMG-20250423-WA0013.jpg" alt="">
                                        <div class="gallery-zoom-icon">
                                            <i class="bi bi-zoom-in"></i>
                                        </div>
                                    </div>

                                    <div class="gallery-item" data-title="" data-description="">
                                        <img src="../../assets/images/news/IMG-20250423-WA0018.jpg" alt="">
                                        <div class="gallery-zoom-icon">
                                            <i class="bi bi-zoom-in"></i>
                                        </div>
                                    </div>

                                    <div class="gallery-item" data-title="" data-description="">
                                        <img src="../../assets/images/news/IMG-20250423-WA0022.jpg" alt="">
                                        <div class="gallery-zoom-icon">
                                            <i class="bi bi-zoom-in"></i>
                                        </div>
                                    </div>

                                    <div class="gallery-item" data-title="" data-description="">
                                        <img src="../../assets/images/news/IMG-20250423-WA0026.jpg" alt="">
                                        <div class="gallery-zoom-icon">
                                            <i class="bi bi-zoom-in"></i>
                                        </div>
                                    </div>

                                    <div class="gallery-item" data-title="" data-description="">
                                        <img src="../../assets/images/news/IMG-20250423-WA0027.jpg" alt="">
                                        <div class="gallery-zoom-icon">
                                            <i class="bi bi-zoom-in"></i>
                                        </div>
                                    </div>

                                    <div class="gallery-item" data-title="" data-description="">
                                        <img src="../../assets/images/news/IMG-20250423-WA0028.jpg" alt="">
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