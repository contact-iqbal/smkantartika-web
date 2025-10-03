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
                <h1>Apresiasi dan Gelar Prestasi Siswa Angkatan XXI</h1>
                <p class="lead">Apresiasi dan Gelar Prestasi Siswa Angkatan XXI</p>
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
                                    <span><i class="bi bi-calendar3"></i>24 Mei 2025</span>
                                    <span><i class="bi bi-person"></i>Zahra Putri </span>
                                    <span><i class="bi bi-eye"></i> 1,234 views</span>
                                </div>
                                <div class="article-tags">
                                    <a href="#" class="article-tag">Acara</a>
                                    <a href="#" class="article-tag">Gelar karya</a>
                                    <a href="#" class="article-tag">Apresiasi</a>
                                </div>
                            </div>

                            <div class="article-image">
                                <img src="../../assets/images/news/DSC00043.JPG" alt="" class="img-fluid">
                            </div>

                            <div class="article-content">
                                <p class="lead">Satu Langkah Menuju Masa Depan:
                                    Apresiasi dan Gelar Prestasi Siswa Angkatan XXI
                                </p>
                                <p> Sabtu, 24 Mei 2025 menjadi momen yang begitu istimewa dan berharga bagi siswa kelas XII dan XIII SMK Antartika 2 Sidoarjo. Bertempat di halaman sekolah, digelar acara "Apresiasi dan Gelar Prestasi Siswa Kelas XII dan XIII Tahun Ajaran 2024–2025." Kegiatan ini merupakan bentuk penghargaan kepada para siswa karena telah menyelesaikan perjalanan pendidikan mereka dengan penuh perjuangan, sekaligus menjadi momen perpisahan yang mengharukan serta membanggakan.
                                </p>
                                <p>Acara dimulai dengan suasana khidmat menyanyikan lagu Indonesia raya dan Mars SMK Antartika 2 Sidoarjo, kemudian dilanjutkan dengan penampilan tarian pembuka yang menyemarakkan suasana. Pembukaan acara dilanjutkan dengan pembacaan Asmaul Husna, doa bersama, serta pembacaan ayat suci Al-Qur'an juga mengisi sesi awal, yang dapat menghadirkan harapan supaya acara dapat berjalan dengan lancar dari awal sampai akhir.
                                </p>
                                <p> Rangkaian sambutan menjadi bagian penting dari acara ini. Beberapa tokoh yang memberikan sambutan antara lain kepala sekolah SMK Antartika 2 Sidoarjo, ibu Retno Purwolystiorini, S.E., M.MPd, Ketua Yayasan Antartika, Bapak Rubiyanto Hari Kurniawan ST, SE, dan Bapak Imam Arifin, M.T, yang merupakan pengawas Yayasan Antartika sekaligus dosen dari Institut Teknologi Sepuluh November (ITS). Kehadiran para tokoh tersebut memperkuat makna dan kehormatan dalam acara apresiasi ini, menunjukkan dukungan penuh dari berbagai pihak terhadap perkembangan dan prestasi siswa-siswi SMK Antartika 2 Sidoarjo.
                                </p>
                                <p> Tak hanya dari dunia pendidikan, perwakilan dari dunia industri juga turut hadir, yakni Bapak Reza Pahlevi dari PT. Alpha Karya Mekatronik. Selain menyampaikan sambutan, pihak PT. Alpha Karya Mekatronik juga menayangkan video profil perusahaan yang memberikan gambaran tentang perkembangan teknologi serta peluang karier yang dapat menjadi inspirasi bagi para lulusan. Pada kesempatan ini pula dilakukan penandatanganan piagam kerja sama antara SMK Antartika 2 Sidoarjo dan PT. Alpha Karya Mekatronik, yang ditandatangani langsung oleh ibu Retno Purwolystiorini, S.E., M.MPd dan Bapak Reza Pahlevi.
                                </p>
                                <p> Acara mencapai puncaknya saat diumumkan nama-nama 7 siswa berprestasi yang meraih nilai akademik tertinggi dari masing-masing jurusan. Para siswa berprestasi tersebut dipanggil satu per satu untuk menerima piagam penghargaan sebagai bentuk apresiasi atas jerih payah dari semangat pantang menyerah dan perjuangan mereka selama menempuh pendidikan. Hal ini menjadi bukti bahwa kerja keras mereka selama ini membuahkan hasil yang membanggakan, tidak hanya untuk diri sendiri tetapi juga bagi orang tua dan sekolah. Tidak hanya itu, sebanyak 89 siswa yang telah diterima melalui jalur Seleksi Nasional Berdasarkan Prestasi (SNBP) juga turut dipanggil ke atas panggung bersama orang tua mereka. Momen ini menjadi sangat berharga dan spesial, karena selain mengapresiasi pencapaian siswa, acara ini juga melibatkan langsung keluarga tercinta sebagai bagian dari perayaan keberhasilan tersebut.
                                </p>
                                <p>ambil meskipun kecil, akan membawa kalian lebih dekat dengan tujuan. Teruslah belajar, berlatih, dan berusaha tanpa mengenal lelah. Percayalah pada kemampuan diri sendiri, jadikan setiap pengalaman sebagai modal untuk meraih cita-cita yang lebih tinggi." Ucap Akbar memberikan motivasi untuk teman-teman SMK Antartika 2 Sidoarjo. Semoga pesan motivasi dari Akbar dapat menjadi wadah inspirasi bagi teman-teman SMK Antartika 2 Sidoarjo untuk terus mengejar impian dan cita-cita. Dengan semangat dan dedikasi, tidak ada yang tidak mungkin untuk diraih.
                                </p>
                                <p>eusai pemberian penghargaan kepada siswa berprestasi, acara dilanjutkan dengan momen penuh makna saat seluruh siswa kelas XII dan XIII dipanggil satu per satu untuk naik ke atas panggung dan bersalaman dengan ibu kepala sekolah. Setiap siswa yang maju menerima ucapan selamat secara langsung dari beliau sebagai bentuk apresiasi atas perjuangan mereka selama menempuh pendidikan, dan juga sebagai wujud penghargaan serta pengakuan atas keberhasilan mereka yang telah menyelesaikan pendidikan di SMK Antartika 2 Sidoarjo.
                                </p>
                                <p>Sebagai penutup, pembawa acara menyampaikan ucapan terima kasih kepada seluruh pihak yang bertugas karena telah mendukung dan menyukseskan acara. Walaupun momen ini menjadi perpisahan, SMK Antartika 2 Sidoarjo berharap kepada seluruh lulusan dapat terus melangkah dengan percaya diri, membawa bekal ilmu, pengalaman, dan nilai-nilai baik yang telah ditanamkan selama di sekolah. Dengan semangat dan doa dari seluruh warga sekolah, para lulusan diharapkan dapat menjadi pribadi yang tangguh, cerdas, dan berakhlak mulia, serta mampu menorehkan prestasi di dunia kerja maupun perguruan tinggi.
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