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
                <h1>FUNTARTIKA 2 SMART AND HEALTHY</h1>
                <p class="lead">Event besar Funtartika 2 Smart and Healthy</p>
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
                                    <span><i class="bi bi-calendar3"></i>2 Februari 2025</span>
                                    <span><i class="bi bi-person"></i>Stefany Putri,Fadhil Zufar</span>
                                    <span><i class="bi bi-eye"></i> 2,252 views</span>
                                </div>
                                <div class="article-tags">
                                    <a href="#" class="article-tag">Acara</a>
                                    <a href="#" class="article-tag">Acara</a>
                                </div>
                            </div>

                            <div class="article-image">
                                <img src="../../assets/images/news/FUNTARTIKA-49 (1).jpg" alt="" class="img-fluid">
                            </div>

                            <div class="article-content">
                                <p class="lead">Pada tanggal 2 Februari 2025, SMK Antartika 2 Sidoarjo menjadi tuan rumah bagi event besar Funtartika 2 Smart and Healthy, sebuah lomba lari yang menarik perhatian ribuan peserta dari berbagai kalangan. Event ini diadakan di lingkungan sekitar SMK Antartika 2 dan diikuti oleh pelajar serta masyarakat umum yang sangat antusias dan bersemangat. Dengan slogan "Smart and Healthy", event ini bertujuan untuk mempromosikan gaya hidup sehat dan aktif di kalangan masyarakat secara luas dan menyeluruh. Lomba lari ini sejauh 4000 meter mengelilingi lingkungan sekitar SMK Antartika 2 Sidoarjo dengan rute yang telah ditentukan sebelumnya dan sangat menantang. </p>
                                <P>Peserta dapat memilih kategori yang sesuai dengan usia dan kemampuan mereka. Kategori pemenang dari lomba lari ini adalah kategori umum putri, umum putra, kategori pelajar putri dan pelajar putra. Setiap kategori terdapat juara 1, 2, dan 3 yang akan diberikan penghargaan dan hadiah yang sangat menarik dan mengagumkan. Tri menjadi sponsor utama dalam event ini, didukung oleh sponsor-sponsor lain seperti Yamaha, Cheers, Prima, Jank Jank Wings, Tum Tum, Polaris, dan Songz Production yang sangat berperan penting dalam kesuksesan acara ini. Guest star special DJ. Rizky Morello juga hadir untuk menghibur peserta dan penonton dengan musik yang sangat energik dan menyenangkan.</P>
                                <P>Acara ini berlangsung dengan sangat sukses, dengan kurang lebih 750 peserta yang berpartisipasi dan menikmati suasana yang menyenangkan dan penuh semangat. Setiap peserta yang berhasil mencapai garis finish akan mendapatkan medali sebagai penghargaan atas usaha dan ketekunan mereka. "Saya sangat senang dengan acara ini. Suasana yang menyenangkan dan hadiah yang menarik membuat saya ingin berpartisipasi lagi tahun depan," kata salah satu peserta yang sangat puas dengan acara ini.</P>
                                <P>Dengan suksesnya acara Funtartika 2 Smart and Healthy ini, SMK Antartika 2 Sidoarjo berharap dapat terus mempromosikan gaya hidup sehat dan aktif di kalangan masyarakat dan menjadi inspirasi bagi sekolah-sekolah lain untuk menyelenggarakan acara serupa. "Event ini bukan hanya tentang lomba lari, tetapi juga tentang membangun semangat dan ketahanan. Kami berharap peserta dapat mengambil pelajaran berharga dari event ini dan terus meningkatkan kemampuan mereka," kata panitia acara yang sangat berkomitmen untuk membuat acara ini menjadi lebih baik di tahun-tahun mendatang.</P>
                                <P>Funtartika 2 Smart and Healthy adalah salah satu contoh event yang dapat mempromosikan gaya hidup sehat dan aktif di kalangan masyarakat. Dengan adanya event seperti ini, diharapkan masyarakat dapat lebih peduli dengan kesehatan dan kebugaran mereka. Dalam acara ini, para pemenang lomba lari diberikan penghargaan dan hadiah yang menarik. Namun, bagi yang belum berhasil, jangan berkecil hati. Lomba ini adalah pelajaran berharga untuk terus berkembang dan memperbaiki diri. Ingatlah, yang terpenting bukanlah hasil akhir, tetapi proses dan perjuangan yang telah kita lalui dengan penuh semangat dan kesabaran.</P>
                                <P>Event ini juga diharapkan dapat menjadi inspirasi bagi masyarakat untuk lebih peduli dengan kesehatan dan kebugaran mereka. Dengan adanya event seperti ini, diharapkan dapat meningkatkan kesadaran masyarakat akan pentingnya gaya hidup sehat dan aktif. Dengan demikian, event Funtartika 2 Smart and Healthy dapat menjadi contoh bagi event-event lainnya yang dapat mempromosikan gaya hidup sehat dan aktif di kalangan masyarakat.</P>
                                <P>Selain itu, acara ini juga menjadi ajang untuk mempererat silaturahmi antara peserta, panitia, dan sponsor. Dengan adanya acara seperti ini, diharapkan dapat meningkatkan kesadaran masyarakat akan pentingnya gaya hidup sehat dan aktif.</P>
                                <P>Event ini juga dapat menjadi ajang untuk mempererat silaturahmi antara peserta, panitia, dan sponsor. Semoga event ini dapat terus berlangsung di tahun-tahun mendatang dan menjadi lebih baik dari tahun ke tahun. Sampai jumpa di event-event SMK Antartika 2 Sidoarjo berikutnya!</P>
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