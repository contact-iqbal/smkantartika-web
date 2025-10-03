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
                <h1> ANTARTIKA FAIR 2025</h1>
                <p class="lead">Meriah dan Penuh Inovasi, Antartika Fair 2025 Resmi Diselenggarakan di Alun-Alun Sidoarjo</p>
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
                                    <span><i class="bi bi-calendar3"></i>17 Mei 2025</span>
                                    <span><i class="bi bi-person"></i>Zahra Putri</span>
                                    <span><i class="bi bi-eye"></i> 5,351 views</span>
                                </div>
                                <div class="article-tags">
                                    <a href="#" class="article-tag">Acara</a>
                                </div>
                            </div>

                            <div class="article-image">
                                <img src="../../assets/images/news/IMG_0048.JPG" alt="" class="img-fluid">
                            </div>

                            <div class="article-content">
                                <p class="lead">Antartika Fair 2025 resmi dibuka dan berlangsung selama 2 hari, Jum'at dan Sabtu (16-17 Mei 2025) yang diselenggarakan oleh SMA dan SMK Antartika di Alun-alun Sidoarjo Monumen Jayandaru. Suasana semarak serta meriah tampak menyelimuti Alun-alun Sidoarjo. Kemeriahan hari pertama dimulai pukul 14.00 WIB, diawali dengan penampilan ekstrakurikuler dari SMA dan SMK Antartika Sidoarjo. Penampilan ekstrakurikuler tersebut meliputi solo vokal, band serta pertunjukan pramuka yang sukses menggambarkan semangat dan kreativitas para siswa. Acara dilanjutkan dengan berlangsungnya final E-sport antar siswa SMK Antartika 1 Sidoarjo. Pertandingan yang sukses membuat penonton bersorak sorai terutama dari kalangan remaja yang berlangsung kompetitif.</p>
                                <p>Menjelang petang, layar videotron besar menampilkan tayangan profil dari sekolah SMA dan SMK Antartika yang bertujuan mengenalkan visi, misi, serta menyajikan program unggulan masing-masing sekolah kepada masyarakat. Penutupan hari pertama pada jam 7 malam, diiringi band indie dari SMK Antartika 1 Sidoarjo yang sukses membuat suasana kemeriahan pada panggung.
                                </p>
                                <p>Pada hari Sabtu pagi, pembukaan acara Antartika Fair 2025 dimulai pukul 09.00 WIB. Rangkaian acara berlangsung khidmat, diawali oleh sambutan pembawa acara, menyanyikan lagu Indonesia Raya, serta pertunjukan tari emprak sebagai pembuka suasana. Bupati Sidoarjo, Bapak H. Subandi, S.H., M.Kn., turut hadir dan secara resmi membuka kegiatan Antartika Fair 2025. Dalam sambutannya, Beliau memberi apresiasi tinggi terhadap terselenggaranya acara ini dan menyoroti pentingnya peran pendidikan swasta dalam membentuk karakter dan potensi generasi muda. 
                                </p>
                                <p>"Hari ini cukup bergembira. Banyak pendidikan-pendidikan yang ada di Sidoarjo, khususnya pendidikan swasta, banyak berinovasi terutama anak-anak bangsa, dan Alhamdulillah hari ini Antartika mewujudkan," ungkapnya. 
                                </p>
                                <p>Serta ketua pelaksana Antartika Fair 2025, ibu Retno Purwolystiorini, S.E., M.MPd., memberikan sambutannya. Beliau menyampaikan bahwa acara ini bukan hanya tentang pencapaian akademik, melainkan menjadi wadah untuk menampilkan berbagai potensi dan kreativitas yang dimiliki para siswa sekaligus ruang untuk belajar hal baru.
                                </p>
                                <p>"Pendidikan bukan hanya tentang nilai akademik, tetapi juga tempat untuk menumbuhkan kreativitas dan keberanian mencoba hal baru," ujarnya."
                                </p>
                                <p>Acara ini juga dihadiri oleh Ketua Yayasan, Rubiyanto Hari Kurniawan, S.T., S.E., Plt. Kepala Dinas Pendidikan Kabupaten Sidoarjo, Dr. Kiswanto, S.Pd., M.Pd., dan Penasehat Yayasan, Dr. Imam Jawahir, S.Pd., M.M.</p>
                                <p>Dalam acara Antartika Fair ini, siswa-siswi memamerkan berbagai hasil temuan inovatif mereka. Salah satunya seperti mobil berbahan bakar minyak yang dikonversi menjadi mobil listrik, modul pembangkit listrik tenaga surya off-grid hybrid, karya lukis, serta produk makanan dan minuman. Dari karya-karya yang dihasilkan siswa-siswi tersebut, menjadi bukti bahwa pelajar di Sidoarjo telah berhasil menumbuhkan jiwa entrepreneur.</p>
                                <p> Acara dilanjutkan dengan penyerahan hadiah untuk para pemenang lomba e-sport serta SMATARDA Cup 2025 cabang voli dan futsal. Para juara dari berbagai SMP di Sidoarjo menerima trofi, sertifikat penghargaan serta hadiah uang tunai. Kategori best player, top score, dan best goalkeeper diberikan kepada individu terbaik. Acara berlangsung dengan pengundian kupon berhadiah dan diselingi penampilan karaoke yang membuat suasana makin meriah.</p>
                                <p>Pukul 15.00 WIB, bintang tamu spesial Antartika Fair 2025, Niken Salindri bersama timnya tampil memukau di atas panggung dengan suara nyanyiannya yang khas serta penampilan yang penuh semangat. Niken sukses menyita perhatian pengunjung yang memadati Alun-Alun Sidoarjo. Tak hanya bernyanyi, Niken Salindri dan timnya menghibur serta menciptakan suasana penuh kegembiraan dan meriah. Kehadirannya menjadi puncak kehiburan yang dinanti-nantikan dalam acara Antartika Fair 2025.</p>
                                <P>Antartika Fair 2025 sukses menjadi acara yang mengandung penuh inspiratif yang dapat menampilkan bakat, inovasi dan kolaboratif dari para siswa SMA dan SMK Antartika. Acara ini tidak hanya menghibur, tetapi juga memperkuat pendidikan swasta dalam membentuk generasi muda yang kreatif, memiliki jiwa entrepreneur dan berprestasi.</P>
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