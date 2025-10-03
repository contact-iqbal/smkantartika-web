<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prestasi Sekolah - SMK Antartika</title>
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
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('../../assets/images/backgrounds/background.jpg');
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

        .achievement-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            height: 100%;
        }

        .achievement-card:hover {
            transform: translateY(-5px);
        }

        .achievement-image {
            height: 200px;
            overflow: hidden;
        }

        .achievement-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .achievement-content {
            padding: 20px;
        }

        .achievement-date {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 8px;
        }

        .achievement-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--primary-blue);
            margin-bottom: 10px;
        }

        .achievement-description {
            font-size: 0.95rem;
            color: #444;
            margin-bottom: 15px;
        }

        .achievement-category {
            display: inline-block;
            padding: 4px 12px;
            background: var(--primary-light);
            color: var(--primary-blue);
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .filter-buttons {
            margin-bottom: 30px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .filter-btn {
            padding: 8px 20px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            background: white;
            color: #444;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .filter-btn:hover, .filter-btn.active {
            background: var(--primary-blue);
            color: white;
            border-color: var(--primary-blue);
        }

        .year-divider {
            text-align: center;
            margin: 40px 0;
            position: relative;
        }

        .year-divider::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            width: 100%;
            height: 1px;
            background: #e0e0e0;
            z-index: -1;
        }

        .year-label {
            background: white;
            padding: 0 20px;
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary-blue);
            display: inline-block;
        }

        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 2.5rem;
            }
            
            .achievement-card {
                margin-bottom: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <?php include '../../includes/components/navbar_secondary.php'; ?>

        <div class="hero-section">
            <div class="container">
                <h1>Prestasi Sekolah</h1>
                <p class="lead">Pencapaian dan Kebanggaan SMK Antartika</p>
            </div>
        </div>

        <div class="container mb-5" style="margin-bottom: 70px;">
            <div class="row g-4">
                <?php
                require_once __DIR__ . '/../../includes/components/article-manager.php';
                $articleManager = new ArticleManager();
                $prestasiArticles = $articleManager->getArticlesByCategory('prestasi');
                if (empty($prestasiArticles)) {
                    echo '<div class="col-12 text-center"><h4>Belum ada data prestasi.</h4></div>';
                } else {
                    // Kelompokkan artikel berdasarkan bulan-tahun
                    $grouped = [];
                    $invalidDateArticles = [];
                    foreach ($prestasiArticles as $article) {
                        $dateStr = trim($article['date']);
                        // Jika hanya format 'Bulan YYYY', tambahkan tanggal 1
                        if (preg_match('/^[A-Za-z]+ [0-9]{4}$/', $dateStr)) {
                            $dateStr = '1 ' . $dateStr;
                        }
                        $date = strtotime($dateStr);
                        if (!$date || $date < strtotime('2000-01-01')) {
                            $invalidDateArticles[] = $article;
                            continue;
                        }
                        $bulan = [
                            'January'=>'Januari','February'=>'Februari','March'=>'Maret','April'=>'April','May'=>'Mei','June'=>'Juni',
                            'July'=>'Juli','August'=>'Agustus','September'=>'September','October'=>'Oktober','November'=>'November','December'=>'Desember'
                        ];
                        $enMonth = date('F', $date);
                        $idMonth = isset($bulan[$enMonth]) ? $bulan[$enMonth] : $enMonth;
                        $headline = $idMonth . ' ' . date('Y', $date);
                        $grouped[$headline][] = $article;
                    }
                    // Urutkan headline dari terbaru ke terlama
                    uksort($grouped, function($a, $b) {
                        $bulanMap = [
                            'Januari'=>'January','Februari'=>'February','Maret'=>'March','April'=>'April','Mei'=>'May','Juni'=>'June',
                            'Juli'=>'July','Agustus'=>'August','September'=>'September','Oktober'=>'October','November'=>'November','Desember'=>'December',
                        ];
                        $da = DateTime::createFromFormat('F Y', strtr($a, $bulanMap));
                        $db = DateTime::createFromFormat('F Y', strtr($b, $bulanMap));
                        return $db <=> $da;
                    });
                    foreach ($grouped as $headline => $articles) {
                        echo '<div class="col-12"><h4 class="mb-4 mt-5" style="font-weight:700;color:#0A2647;letter-spacing:1px;border-bottom:2px solid #e0e0e0;padding-bottom:6px;">' . $headline . '</h4></div>';
                        foreach ($articles as $article) {
                            echo '<div class="col-md-6 col-lg-4">';
                            echo '<a href="' . $article['url'] . '" class="text-decoration-none">';
                            echo '<div class="achievement-card">';
                            echo '  <div class="achievement-image">';
                            echo '    <img src="' . htmlspecialchars($article['image']) . '" alt="' . htmlspecialchars($article['title']) . '">';
                            echo '  </div>';
                            echo '  <div class="achievement-content">';
                            echo '    <div class="achievement-date">' . htmlspecialchars($article['date']) . '</div>';
                            echo '    <h3 class="achievement-title">' . htmlspecialchars($article['title']) . '</h3>';
                            echo '    <p class="achievement-description">' . htmlspecialchars($article['excerpt']) . '</p>';
                            echo '  </div>';
                            echo '</div>';
                            echo '</a>';
                            echo '</div>';
                        }
                    }
                    // Setelah foreach $grouped, tampilkan artikel invalid date
                    if (!empty($invalidDateArticles)) {
                        echo '<div class="col-12"><h4 class="mb-4 mt-5" style="font-weight:700;color:#0A2647;letter-spacing:1px;border-bottom:2px solid #e0e0e0;padding-bottom:6px;">Prestasi Lainnya</h4></div>';
                        foreach ($invalidDateArticles as $article) {
                            echo '<div class="col-md-6 col-lg-4">';
                            echo '<a href="' . $article['url'] . '" class="text-decoration-none">';
                            echo '<div class="achievement-card">';
                            echo '  <div class="achievement-image">';
                            echo '    <img src="' . htmlspecialchars($article['image']) . '" alt="' . htmlspecialchars($article['title']) . '">';
                            echo '  </div>';
                            echo '  <div class="achievement-content">';
                            echo '    <div class="achievement-date">' . htmlspecialchars($article['date']) . '</div>';
                            echo '    <h3 class="achievement-title">' . htmlspecialchars($article['title']) . '</h3>';
                            echo '    <p class="achievement-description">' . htmlspecialchars($article['excerpt']) . '</p>';
                            echo '  </div>';
                            echo '</div>';
                            echo '</a>';
                            echo '</div>';
                        }
                    }
                }
                ?>
            </div>
        </div>

        <?php include '../../includes/components/footer.php' ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.filter-btn');
            
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    // Add filtering logic here
                });
            });
        });
    </script>
</body>
</html> 