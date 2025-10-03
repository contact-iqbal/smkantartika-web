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
                <h1>Prestasi Gemilang Tim Badminton SMK Antartika 2 Sidoarjo
                    SNA Cup 2025
                </h1>
                <p class="lead">Prestasi Membanggakan siswa-siswi SMK Antartika 2</p>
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
                                    <span><i class="bi bi-calendar3"></i>13 Februari 2024</span>
                                    <span><i class="bi bi-person"></i>-</span>
                                    <span><i class="bi bi-eye"></i> 1,234 views</span>
                                </div>
                                <div class="article-tags">
                                    <a href="#" class="article-tag">Prestasi</a>
                                    <a href="#" class="article-tag">Lomba</a>
                                </div>
                            </div>

                            <div class="article-image">
                                <img src="../../assets/images/news/IMG-20250528-WA0002.jpg" alt="" class="img-fluid">
                            </div>

                            <div class="article-content">
                                <p class="lead">tim bulutangkis dari SMK Antartika 2 Sidoarjo berhasil meraih prestasi membanggakan dengan meraih juara 3 dalam kategori Ganda Campuran pada turnamen SNA Cup 2025.</p>

                                <h2>Siapakah?</h2>
                                <p> Pada tanggal 13 Februari 2025, tim bulutangkis dari SMK Antartika 2 Sidoarjo berhasil meraih prestasi membanggakan dengan meraih juara 3 dalam kategori Ganda Campuran pada turnamen SNA Cup 2025. Prestasi ini diraih berkat kerja sama tim yang solid dari empat siswa, yaitu Qolbi Zahrotus Shita (XI AK 4), Ahmad Rizqi Putra Dwi Jaya (X PB 1), Irma Salimah (XI AKL 3), dan Muhammad Galang Insan S. (XII DKV 5).
                                </p>
                                <p> Dalam kesempatan wawancaranya, Irma Salimah mewakili rekan-rekannya untuk menceritakan proses perjuangan tim menuju kemenangan yang membanggakan, mengungkapkan perjalanan panjang yang mereka lalui dengan penuh dedikasi dan kerja keras. Ini merupakan pengalaman pertama mereka mengikuti kompetisi resmi setelah aktif dalam ekstrakurikuler badminton sejak kelas 10, di mana mereka telah melalui proses latihan yang intensif, membangun kerja sama tim yang solid, dan meningkatkan kemampuan individu secara signifikan. Dengan bangga, Irma Salimah membagikan cerita tentang bagaimana tim mereka menghadapi berbagai tantangan, mengatasi kesulitan, dan akhirnya mencapai kesuksesan yang membanggakan.
                                </p>
                                <p> Persiapan menuju turnamen dilakukan dalam waktu yang cukup singkat, yaitu sekitar satu minggu. Dalam masa persiapan tersebut, tim fokus memperdalam teknik permainan, meningkatkan fisik, serta memperkuat koordinasi antar pemain. Meski waktu latihan terbatas, semangat untuk terus berkembang membuat para pemain tetap disiplin dan fokus.
                                </p>
                                <p>Tantangan terbesar yang dihadapi adalah mengelola rasa gugup serta membangun kepercayaan diri saat bertanding. Selain itu, kemampuan untuk membaca strategi lawan dan menemukan celah kelemahan mereka menjadi kunci dalam menjalani setiap pertandingan. Strategi yang diterapkan dalam pertandingan meliputi bermain tenang, tidak terburu-buru dalam mengambil keputusan, serta menjaga komunikasi antar pasangan ganda agar permainan tetap solid.
                                </p>
                                <p>Momen kebersamaan dan saling mendukung antar anggota tim menjadi salah satu faktor penting yang memperkuat semangat bertanding mereka. Dukungan dari teman-teman sekolah dan bimbingan dari pelatih turut memberikan motivasi tambahan yang besar bagi tim.Selain mempersiapkan teknik dan fisik, tim juga berupaya mengelola waktu sebaik mungkin antara kegiatan akademik dan latihan. Dengan konsistensi dan komitmen tinggi, setiap sesi latihan yang dijalani membawa kemajuan yang berarti dalam keterampilan mereka.

                                </p>
                                <p>Keberhasilan meraih juara 3 ini menjadi motivasi yang sangat besar bagi seluruh anggota tim untuk terus mengembangkan kemampuan mereka di dunia bulutangkis, meningkatkan teknik, taktik, dan strategi permainan, serta memperluas pengetahuan mereka tentang olahraga ini. Meskipun saat ini belum ada rencana pasti untuk mengikuti turnamen berikutnya, mereka tetap terbuka untuk peluang ke depan, terus berusaha meningkatkan kualitas permainan, dan mempersiapkan diri untuk menghadapi tantangan yang lebih besar di masa mendatang. Dengan semangat dan dedikasi yang tinggi, tim ini yakin dapat mencapai prestasi yang lebih tinggi dan menjadi salah satu yang terbaik di dunia bulutangkis.
                                </p>
                                <p>Salah satu prinsip yang dipegang teguh oleh tim adalah untuk tidak meremehkan lawan dalam pertandingan, melainkan menghormati dan menghargai setiap lawan sebagai tantangan yang berarti dan peluang untuk belajar serta meningkatkan kemampuan. Sikap ini terbukti membantu mereka untuk tetap fokus, waspada, dan bermain maksimal dalam setiap laga, sehingga mereka dapat menampilkan performa terbaik, mengatasi berbagai tantangan dengan lebih efektif, dan meraih hasil yang memuaskan dalam kompetisi.
                                </p>
                                <p>Melalui kerja keras, kedisiplinan, dan semangat pantang menyerah yang telah teruji selama mengikuti ekstrakurikuler di SMK Antartika 2 Sidoarjo, tim ini menunjukkan bahwa dengan tekad kuat, kerja sama tim yang efektif, dan kemampuan untuk beradaptasi dengan tantangan, mereka dapat mengatasi berbagai rintangan dan meraih prestasi yang membanggakan, tidak hanya sebagai pencapaian individu, tetapi juga sebagai bukti keberhasilan sistem pendidikan dan pembinaan di sekolah tersebut di tingkat kompetisi yang bergengsi.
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