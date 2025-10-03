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
                <h1>Tim Karate SMK Antartika 2 Sidoarjo Sukses Raih Juara 2 Kata Beregu Internasional UNESA Rector Cup 2</h1>
                <p class="lead"> Karate bukan hanya tentang menang atau kalah, tetapi tentang perjuangan, pengembangan diri dan kebanggaan yang tak terkalahkan. Perjalanan untuk menuju kemenangan tidaklah mudah, tetapi dengan kerja sama tim dan dedikasi yang tinggi akan berhasil mencapai puncak kesuksesan.</p>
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
                                    <span><i class="bi bi-person"></i>Suci</span>
                                    <span><i class="bi bi-eye"></i> 1,234 views</span>
                                </div>
                                <div class="article-tags">
                                    <a href="#" class="article-tag">Prestasi</a>
                                    <a href="#" class="article-tag">Turnamen</a>
                                </div>
                            </div>

                            <div class="article-image">
                                <img src="../../assets/images/news/IMG-20250104-WA0000.jpg" alt="" class="img-fluid">
                            </div>

                            <div class="article-content">
                                <p class="lead">   Karate bukan hanya tentang menang atau kalah, tetapi tentang perjuangan, pengembangan diri dan kebanggaan yang tak terkalahkan. Perjalanan untuk menuju kemenangan tidaklah mudah, tetapi dengan kerja sama tim dan dedikasi yang tinggi akan berhasil mencapai puncak kesuksesan.
                                </p>

                                <p>   Pada 28 Desember 2024, tim karate SMK Antartika 2 Sidoarjo berhasil meraih prestasi membanggakan dengan menjuarai posisi kedua dalam ajang Internasional UNESA Rector Cup 2 yang diselenggarakan di Universitas Surabaya. Prestasi ini menjadi pengalaman luar biasa sekaligus awal dari perjalanan mereka dalam dunia kompetisi karate tingkat besar. Dalam persiapan untuk mengikuti lomba karate ini, salah satu tim karate mengungkapkan bahwa lomba karate ini memerlukan waktu latihan yang cukup lama, terutama untuk menyamakan gerakan dalam tim. Dari lomba ini, mereka bisa belajar banyak hal dan mendapat pengalaman berharga agar ke depannya bisa tampil lebih baik lagi dan harapannya agar bisa lebih meraih prestasi sebanyak mungkin.
                                </p>

                                <p>   Persiapan menuju perlombaan ini membutuhkan usaha yang gigih dan perjuangan yang panjang. Sebagai tim beregu, mereka harus mampu menyamakan gerakan dengan sempurna. Latihan rutin dilakukan di aula sekolah SMK Antartika 2 Sidoarjo, di bawah bimbingan pelatih mereka, bapak Slamet Hariyadi. Berkat kerja sama yang solid, dedikasi tinggi, dan arahan pelatih, mereka berhasil tampil maksimal dalam kompetisi ini. Latihan yang konsisten, kerja keras, dan dukungan dari berbagai pihak, mereka mampu meraih hasil terbaik meski harus bersaing dengan banyak tim hebat lainnya.
                                </p>

                                <p>  Motivasi untuk mengikuti kompetisi ini berawal dari informasi yang diberikan oleh pelatih mereka mengenai adanya perlombaan di UNESA. Dengan penuh semangat, mereka memutuskan untuk berani berpartisipasi mengikuti perlombaan. Hasilnya, meskipun ini adalah perlombaan besar pertama yang mereka ikuti, tim berhasil meraih juara kedua. Perasaan bahagia dan bangga menyelimuti seluruh anggota tim atas pencapaian yang telah dilalui. Pencapaian ini juga menjadi bukti bahwa kerja sama tim dan semangat yang kuat serta memiliki kemampuan dari tim karate dapat mengantarkan kesuksesan yang lebih besar di masa depan.
                                </p>

                                <p>   Selain mempersiapkan fisik, mereka juga memprioritaskan mental dan material. Rasa gugup sempat dirasakan, tetapi hal ini teratasi berkat dukungan dari orang tua, teman-teman, dan semangat tim yang saling menguatkan. Mereka percaya bahwa dengan kerja sama yang baik, setiap tantangan dapat dilalui dengan sukses. “Kami juga membagi waktu latihan dengan kegiatan sehari-hari, sehingga tidak ada waktu yang terbuang sia-sia. Disiplin dan kesadaran menjadi kunci utama,” tambah salah satu anggota tim.
                                </p>

                                <p>   Karate bukan hanya sekadar hobi bagi mereka, tetapi juga cara untuk menjaga diri, terutama di era saat ini yang penuh dengan tantangan, termasuk pergaulan bebas. Semangat ini terus mereka bawa dalam setiap latihan dan kompetisi. Prestasi ini juga memberikan pelajaran berharga bahwa keberhasilan bukan hanya soal hasil akhir, tetapi juga proses perjalanan yang penuh perjuangan. Tim karate SMK Antartika 2 Sidoarjo membuktikan bahwa dengan latihan yang intensif, dedikasi yang tinggi serta kerja sama tim yang kuat dapat menghadapi tantangan dan meraih kesuksesan yang gemilang. 
                                </p>

                                <p>Pada awal perlombaan atau pada saat ia mempersiapkan puisi tersebut, ia sempat ingin tidak melanjutkan perlombaan tersebut, tetapi pada akhirnya tetap dilanjutkan karena sudah terlanjur daftar dan menginfokan kepada Bu Nadia, guru bahasa Indonesia dari Farra.Pada saat pengumuman ia tidak langsung melihat hasil dari pengumuman lomba tersebut, karena ia tidak yakin kalau ia menang dalam lomba tersebut, karena kurangnya persiapan, apalagi ia baru membuat puisi tersebut 1 hari sebelum batas pengumpulan tersebut. Farra membuat puisinya tersebut pada tanggal 27 September 2024 dan mengumpulkannya di tanggal 28 September 2024, sedangkan deadline pengumpulan puisi tersebut tanggal 28 September 2024. Bahkan sampai selesainya lomba tersebut, Farra masih tidak menyangka kalau ia menduduki peringkat kedua dalam lomba tersebut.</p>
                                <p>Farra juga bersemangat karena banyak orang yang selalu menyemangatinya dan salah satunya adalah Bu Nadia. Bu Nadia adalah guru yang mengajar Farra dalam pelajaran Bahasa Indonesia dan Bu Nadia juga adalah sosok yang selalu mensupport dan mengapresiasi setiap pencapaian Farra di bidang sastra. Tentu juga selain Bu Nadia, keluarga dan teman-teman Farra juga selalu memberi semangat kepadanya dan ia juga sering meminta teman-temannya untuk membaca dan memberi pendapat mereka.
                                </p>

                                <p>
                                    Tim karate juga tidak lupa memberikan pesan inspiratif  kepada teman-teman SMK Antartika 2 Sidoarjo yang sedang berjuang, “Hidup adalah perjalanan, bukan tujuan. Nikmatilah setiap langkahnya, karena di sana tersimpan keajaiban sejati. Jangan takut gagal, karena kegagalan adalah pijakan menuju keberhasilan. Bangunlah impianmu dengan keyakinan yang kuat.” Prestasi ini menjadi awal dari langkah besar mereka ke depan. Dengan semangat dan kerja keras, tim karate SMK Antartika 2 Sidoarjo siap menghadapi tantangan berikutnya dan terus mengharumkan nama sekolah mereka.
                                </p>
                            </div>

                            <!-- Gallery Section -->
                            <div class="gallery-lightbox">
                                <h3 style="color: var(--primary-blue); margin-bottom: 25px; font-weight: 600;">
                                    <i class="bi bi-images"></i> Galeri Foto
                                </h3>
                                <div class="gallery-grid">

                                    <div class="gallery-item" data-title="" data-description="">
                                        <img src="../../assets/images/news/IMG-20250110-WA0019.jpg" alt="">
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