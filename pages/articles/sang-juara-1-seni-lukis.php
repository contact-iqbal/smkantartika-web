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
                <h1>Sang Juara 1 Seni Lukis-09 Oktober 2024</h1>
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
                                    <span><i class="bi bi-calendar3"></i>09 Oktober 2024</span>
                                    <span><i class="bi bi-person"></i>Pilaily Septia</span>
                                    <span><i class="bi bi-eye"></i> 1,234 views</span>
                                </div>
                                <div class="article-tags">
                                    <a href="#" class="article-tag">Prestasi</a>
                                    <a href="#" class="article-tag">Seni</a>
                                    <a href="#" class="article-tag">Lukisan</a>
                                    <a href="#" class="article-tag">Lomba</a>
                                </div>
                            </div>

                            <div class="article-image">
                                <img src="../../assets/images/news/IMG-20241011-WA0048.jpg" alt="" class="img-fluid">
                            </div>

                            <div class="article-content">
                                <p class="lead">Sidoarjo – Prestasi membanggakan kembali diraih oleh siswa SMK Antartika 2 Sidoarjo. Vania Puspita Rahma,</p>

                                <h2>Siapakah?</h2>
                                <p> Sidoarjo – Prestasi membanggakan kembali diraih oleh siswa SMK Antartika 2 Sidoarjo. Vania Puspita Rahma, siswi kelas X DKV 7, berhasil meraih Juara 1 dalam ajang Lomba Seni Lukis BHASTRAFEST 2024, sebuah kompetisi seni dan sastra Nusantara yang diselenggarakan oleh Program Studi Linguistik Indonesia, Universitas Pembangunan Nasional (UPN) Veteran Jawa Timur. Lomba ini dilaksanakan secara daring pada 9 September 2024, dan diikuti oleh peserta dari berbagai daerah di kawasan Gerbangkertosusila (Gresik, Bangkalan, Mojokerto, Surabaya, Sidoarjo, dan Lamongan).
                                    BHASTRAFEST merupakan ajang tahunan yang diadakan oleh UPN Veteran Jawa Timur, sebagai ruang ekspresi dan apresiasi untuk pelajar, mahasiswa, serta masyarakat umum dalam bidang bahasa, sastra, dan seni. Tahun ini, lomba diselenggarakan secara daring untuk memperluas jangkauan dan menjaring talenta dari seluruh wilayah Gerbangkertosusila.


                                </p>

                                <p>Lukisan Vania yang mengusung tema "Melangkah Maju Bersama Budaya Kita" berhasil memikat hati dewan juri. Karya tersebut menampilkan anak-anak muda dari berbagai suku di Indonesia yang mengenakan pakaian adat, digambarkan dalam suasana ceria dan penuh semangat. Elemen-elemen budaya lokal dikombinasikan dalam latar penuh warna cerah yang mencerminkan keberagaman dan semangat persatuan.

                                </p>

                                <p>Partisipasi Vania dalam lomba ini berawal dari ajakan seorang teman. Rasa penasaran yang tumbuh membuatnya tertarik untuk mencoba. Meskipun begitu, bakat dan ketertarikan Vania pada seni lukis sudah ada sejak lama. Ia mulai menggambar sejak kecil dan menjadikan seni sebagai media untuk menyalurkan perasaan serta ide-ide kreatifnya. "Dari kecil saya suka menggambar di buku-buku sekolah," ujar Vania sambil tertawa. "Seni bagi saya bukan Cuma hobi, tapi juga cara untuk bercerita."


                                </p>

                                <p>Perjalanan Vania dalam mempersiapkan karyanya tidak selalu mulus. Ia harus pandai membagi waktu antara belajar, tugas sekolah, kegiatan ekstrakurikuler, dan proses penciptaan lukisan. Bahkan, tidak jarang Vania harus begadang untuk menyelesaikan detail-detail pada karyanya, mengorbankan waktu istirahat demi hasil terbaik.


                                </p>

                                <p>Meskipun sempat dilanda keraguan, Vania tetap berpegang teguh pada prinsip bahwa proses lebih penting daripada hasil. Baginya, keberanian untuk mencoba dan belajar dari pengalaman adalah hal yang paling berharga dari sebuah kompetisi. "Sempat ragu karena warna yang saya pakai terlalu dominan dan teknik shading-nya belum maksimal," ungkapnya jujur. "Tapi saya putuskan tetap kirim, karena saya sudah berusaha sebaik mungkin."
                                </p>

                                <p>Kesuksesan Vania tentu tidak lepas dari peran orang-orang terdekat yang senantiasa memberikan dukungan. Ibunya selalu membantu menyediakan perlengkapan melukis, dari cat hingga kanvas. Sang kakak menjadi tempatnya berbagi cerita dan meminta pendapat. Selain itu, guru pembimbing seni rupa, Bu Nayu, juga berperan penting dengan memberi
                                </p>

                                <p>arahan teknis serta dorongan moral. Tak ketinggalan, teman sekelasnya, Winni, menjadi penyemangat utama selama proses pengerjaan karya. "Winni sering mengingatkan saya untuk tetap semangat dan percaya diri, bahkan sampai malam terakhir sebelum karya dikumpulkan," kenang Vania.
                                </p>
                                <p>Dewan juri BHASTRAFEST menilai lukisan Vania tidak hanya menarik secara visual, tetapi juga mampu menyampaikan pesan mendalam tentang nilai persatuan dalam keberagaman budaya. Orisinalitas konsep serta pemahaman tema menjadi poin keunggulan yang menempatkan Vania di posisi teratas.
                                </p>
                                <p>Kemenangan ini menjadi titik balik penting dalam perjalanan seni Vania. Sejak saat itu, namanya semakin dikenal di lingkungan sekolah. Ia mulai diminta untuk mengisi sesi berbagi pengalaman dalam kegiatan pelajar serta menjadi inspirasi bagi teman-temannya yang ingin terjun ke dunia seni, "Kalau punya minat di bidang tertentu, jangan ragu untuk ikut lomba. Menang atau tidak bukan yang utama, tapi prosesnya bisa membentuk kita menjadi pribadi yang lebih kuat," pesan Vania kepada siswa lainnya.
                                </p>
                                <p>Vania mengungkapkan bahwa prestasi ini menjadi pemacu semangatnya untuk terus berkembang. Ia bercita-cita melanjutkan pendidikan tinggi di bidang seni rupa dan bermimpi menggelar pameran tunggal yang mengangkat isu budaya dan kemanusiaan. "Ke depannya saya ingin lukisan-lukisan saya bisa menginspirasi banyak orang dan membangun kesadaran tentang pentingnya merawat budaya kita," tambahnya.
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