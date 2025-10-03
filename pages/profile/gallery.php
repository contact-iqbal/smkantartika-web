<?php include '../../includes/components/gallery-lightbox.php'; ?>
<?php
// Ambil semua file gambar dari assets/images/news
$newsDir = __DIR__ . '/../../assets/images/news/';
$images = array_values(array_filter(scandir($newsDir), function($f) {
    return preg_match('/\.(jpg|jpeg|png)$/i', $f);
}));
// Urutkan agar konsisten
sort($images);
// Pagination
$perPage = 20;
$total = count($images);
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$start = ($page - 1) * $perPage;
$imagesPage = array_slice($images, $start, $perPage);
$totalPages = ceil($total / $perPage);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Foto SMK Antartika 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../../assets/images/logos/logo-smk-root.png">
    <link rel="stylesheet" href="../../assets/css/style2.css">
    <link rel="stylesheet" href="../../assets/css/style(main).css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Merriweather:wght@300;400;700;900&display=swap" rel="stylesheet">
    <style>
        .gallery-header-section {
            background: linear-gradient(135deg, #1a2237 0%, #2c3e50 100%);
            color: #fff;
            padding: 80px 0 50px 0;
            text-align: center;
            margin-bottom: 40px;
        }
        .gallery-header-section h1 {
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }
        .gallery-header-section p {
            font-size: 1.15rem;
            opacity: 0.92;
        }
        .gallery-section {
            min-height: 60vh;
        }
        .simple-gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
        }
        .simple-gallery-item {
            background: none;
            box-shadow: none;
            border-radius: 0;
            padding: 0;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: stretch;
        }
        .simple-gallery-item img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 0;
            box-shadow: none;
            margin-bottom: 0;
            transition: filter 0.2s;
        }
        .simple-gallery-item:hover img {
            filter: brightness(0.92);
        }
        @media (max-width: 600px) {
            .simple-gallery-grid { grid-template-columns: 1fr; }
            .simple-gallery-item img { height: 160px; }
        }
        .gallery-pagination {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin: 32px 0 0 0;
        }
        .gallery-pagination .page-link {
            color: #1a2237;
            border: 1px solid #d1d5db;
            background: #fff;
            padding: 6px 16px;
            border-radius: 6px;
            font-weight: 500;
            transition: background 0.2s, color 0.2s;
        }
        .gallery-pagination .page-link.active, .gallery-pagination .page-link:hover {
            background: #1a2237;
            color: #fff;
            border-color: #1a2237;
        }
    </style>
</head>
<body>
    <?php include '../../includes/components/navbar_secondary.php'; ?>
    <div class="gallery-header-section">
        <div class="container">
            <h1>Galeri Foto SMK Antartika 2</h1>
            <p>Kumpulan dokumentasi kegiatan, fasilitas, dan momen terbaik di SMK Antartika 2 Sidoarjo.</p>
        </div>
    </div>
    <div class="container gallery-section mb-5" style="margin-bottom:70px;">
        <div class="gallery-lightbox">
            <div class="simple-gallery-grid">
                <?php
                foreach ($imagesPage as $img) {
                    echo '<div class="gallery-item" data-title="" data-description="">';
                    echo '<img src="../../assets/images/news/' . htmlspecialchars($img) . '" alt="" loading="lazy">';
                    echo '</div>';
                }
                ?>
            </div>
            <?php if ($totalPages > 1): ?>
            <nav class="gallery-pagination" aria-label="Gallery page navigation">
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <a class="page-link<?= $p == $page ? ' active' : '' ?>" href="?page=<?= $p ?>"> <?= $p ?> </a>
                <?php endfor; ?>
            </nav>
            <?php endif; ?>
        </div>
    </div>
    <?php include '../../includes/components/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
