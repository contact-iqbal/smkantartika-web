<?php require_once __DIR__ . '/../../includes/components/url_helper.php'; ?>
<?php require_once __DIR__ . '/../../includes/components/article-manager.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Berita - SMK Antartika 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../../assets/images/logos/logo-smk-root.png">
    <link rel="stylesheet" href="../../assets/css/style2.css">
    <link rel="stylesheet" href="../../assets/css/style(main).css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Merriweather:wght@300;400;700;900&display=swap" rel="stylesheet">
</head>
<body>
    <?php include '../../includes/components/navbar_secondary.php'; ?>
    <div class="container py-5">
        <!-- Banner Slider -->
        <div class="banner-slider mb-4">
            <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <a href="#" class="text-decoration-none">
                            <img src="../../assets/images/lsp.jpg" class="d-block w-100" alt="PPDB Terbaru">
                            <div class="carousel-caption d-none d-md-block">
                                <span class="news-category"></span>
                                <h3>Pendaftaran PPDB Terbaru 2025/2026</h3>
                                <p>Daftar sekarang dan bergabunglah dengan keluarga besar SMK Antartika 2</p>
                            </div>
                        </a>
                    </div>
                    <div class="carousel-item">
                        <a href="#" class="text-decoration-none">
                            <img src="../../assets/images/bioskop.jpg" class="d-block w-100" alt="Deklarasi Sekolah ramah anak">
                            <div class="carousel-caption d-none d-md-block">
                                <span class="news-category"></span>
                                <h3>Deklarasi Sekolah Ramah Anak</h3>
                                <p>Komitmen kami dalam menciptakan lingkungan belajar yang aman dan nyaman</p>
                            </div>
                        </a>
                    </div>
                    <div class="carousel-item">
                        <a href="#" class="text-decoration-none">
                            <img src="../../assets/images/labkomputer.jpg" class="d-block w-100" alt="SMK BISA SMK HEBAT!">
                            <div class="carousel-caption d-none d-md-block">
                                <span class="news-category"></span>
                                <h3>SMK BISA SMK HEBAT!</h3>
                                <p>Program unggulan yang membekali siswa dengan keterampilan siap kerja</p>
                            </div>
                        </a>
                    </div>
                    <div class="carousel-item">
                        <a href="#" class="text-decoration-none">
                            <img src="../../assets/images/podcast.jpg" class="d-block w-100" alt="Berita lengkap dan terpercaya">
                            <div class="carousel-caption d-none d-md-block">
                                <span class="news-category"></span>
                                <h3>Berita Lengkap dan Terpercaya</h3>
                                <p>Informasi terbaru seputar kegiatan dan prestasi sekolah</p>
                            </div>
                        </a>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
        <!-- Search Bar -->
        <div class="search-section mb-4">
            <div class="container">
                <div class="search-container">
                    <div class="input-group search-bar-group">
                        <input type="search" class="form-control search-input" placeholder="Cari berita atau informasi sekolah..." aria-label="Search" id="searchInput">
                        <button class="btn search-btn" type="button" onclick="searchNews()">
                            <i class="bi bi-search"></i>
                            <span class="d-none d-md-inline ms-2">Cari</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
            <h1 class="bbc-section-title mb-0">Semua Berita & Artikel</h1>
            <div class="layout-toggle-container ms-0 ms-md-3 mt-3 mt-md-0">
                <!-- Single Layout Toggle Button (Desktop Only) -->
                <button id="btnLayoutToggle" class="layout-toggle-btn d-none d-md-flex me-2" title="Ganti Layout" onclick="toggleLayout()">
                    <i id="layoutToggleIcon" class="bi bi-grid-3x3-gap-fill"></i>
                </button>
                <select class="form-select ms-2" id="newsLimitSelect" onchange="setNewsLimit()" style="min-width:70px;max-width:90px;">
                    <option value="6">6</option>
                    <option value="9">9</option>
                    <option value="12">12</option>
                    <option value="24">24</option>
                    <option value="999">Semua</option>
                </select>
            </div>
        </div>
        <div class="news-grid" id="newsGrid">
            <?php
            $articleManager = new ArticleManager();
            echo $articleManager->generateAllNewsCards();
            ?>
        </div>
        <div id="paginationNav" class="d-flex justify-content-center mt-4"></div>
    </div>
    <?php include '../../includes/components/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/e1288edb06.js" crossorigin="anonymous"></script>
    <script>
    // Cookie helpers
    function setCookie(name, value, days) {
        var expires = '';
        if (days) {
            var date = new Date();
            date.setTime(date.getTime() + (days*24*60*60*1000));
            expires = '; expires=' + date.toUTCString();
        }
        document.cookie = name + '=' + (value || '')  + expires + '; path=/';
    }
    function getCookie(name) {
        var nameEQ = name + '=';
        var ca = document.cookie.split(';');
        for(var i=0;i < ca.length;i++) {
            var c = ca[i];
            while (c.charAt(0)==' ') c = c.substring(1,c.length);
            if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length,c.length);
        }
        return null;
    }
    var currentPage = 1;
    function getAllCards() {
        return Array.from(document.querySelectorAll('#newsGrid .col-12[data-category]'));
    }
    function updatePagination() {
        var limit = parseInt(document.getElementById('newsLimitSelect').value);
        var cards = getAllCards();
        var total = cards.length;
        var totalPages = Math.ceil(total / limit);
        var nav = document.getElementById('paginationNav');
        nav.innerHTML = '';
        if(totalPages <= 1) return;
        var ul = document.createElement('ul');
        ul.className = 'pagination custom-pagination';
        for(var i=1; i<=totalPages; i++) {
            var li = document.createElement('li');
            li.className = 'page-item' + (i === currentPage ? ' active' : '');
            var btn = document.createElement('button');
            btn.className = 'page-link';
            btn.textContent = i;
            btn.onclick = (function(page){ return function(){ goToPage(page); }; })(i);
            li.appendChild(btn);
            ul.appendChild(li);
        }
        nav.appendChild(ul);
    }
    function goToPage(page) {
        var limit = parseInt(document.getElementById('newsLimitSelect').value);
        var cards = getAllCards();
        var totalPages = Math.ceil(cards.length / limit);
        if(page < 1) page = 1;
        if(page > totalPages) page = totalPages;
        currentPage = page;
        cards.forEach(function(card, idx){
            if(idx >= (page-1)*limit && idx < page*limit) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
        updatePagination();
    }
    function setNewsLimit() {
        var select = document.getElementById('newsLimitSelect');
        var limit = parseInt(select.value);
        setCookie('news_limit', select.value, 30);
        currentPage = 1;
        goToPage(currentPage);
    }
    function searchNews() {
        var input = document.getElementById('searchInput').value.toLowerCase();
        var cards = document.querySelectorAll('#newsGrid .col-12[data-category]');
        var newsLimitSelect = document.getElementById('newsLimitSelect');
        var paginationNav = document.getElementById('paginationNav');
        if (input === '') {
            // Reset: tampilkan semua, aktifkan dropdown, paginasi normal
            newsLimitSelect.disabled = false;
            cards.forEach(function(card) {
                card.style.display = '';
            });
            // Hapus pesan no result jika ada
            var noResult = document.getElementById('noResultMsg');
            if (noResult) noResult.remove();
            currentPage = 1;
            goToPage(currentPage);
            // Pastikan pagination muncul
            updatePagination();
        } else {
            // Saat search: nonaktifkan dropdown, tampilkan semua hasil search tanpa paginasi
            newsLimitSelect.disabled = true;
            var resultCount = 0;
            cards.forEach(function(card) {
                var title = card.querySelector('.news-card-title').innerText.toLowerCase();
                var excerpt = card.querySelector('.news-card-excerpt').innerText.toLowerCase();
                if (title.includes(input) || excerpt.includes(input)) {
                    card.style.display = '';
                    resultCount++;
                } else {
                    card.style.display = 'none';
                }
            });
            // Sembunyikan pagination
            paginationNav.innerHTML = '';
            // Tampilkan pesan jika tidak ada hasil
            var noResult = document.getElementById('noResultMsg');
            if (resultCount === 0) {
                if (!noResult) {
                    var msg = document.createElement('div');
                    msg.id = 'noResultMsg';
                    msg.className = 'no-results';
                    msg.innerHTML = '<i class="bi bi-emoji-frown"></i><h4>Tidak ada berita ditemukan</h4><p>Coba kata kunci lain atau kosongkan pencarian.</p>';
                    document.getElementById('newsGrid').appendChild(msg);
                }
            } else {
                if (noResult) noResult.remove();
            }
        }
    }
    document.getElementById('searchInput').addEventListener('input', searchNews);
    document.addEventListener('DOMContentLoaded', function() {
        var select = document.getElementById('newsLimitSelect');
        var saved = getCookie('news_limit');
        if(saved && select) {
            select.value = saved;
        }
        currentPage = 1;
        goToPage(currentPage);
    });
    document.getElementById('newsLimitSelect').addEventListener('change', function() {
        // Reload halaman setiap kali jumlah berita diubah
        location.reload();
    });
    // Single layout toggle logic
    var currentLayout = 'grid';
    function toggleLayout() {
        var grid = document.getElementById('newsGrid');
        var icon = document.getElementById('layoutToggleIcon');
        if(currentLayout === 'grid') {
            grid.classList.add('vertical-layout');
            icon.classList.remove('bi-grid-3x3-gap-fill');
            icon.classList.add('bi-list-ul');
            currentLayout = 'vertical';
        } else {
            grid.classList.remove('vertical-layout');
            icon.classList.remove('bi-list-ul');
            icon.classList.add('bi-grid-3x3-gap-fill');
            currentLayout = 'grid';
        }
        setCookie('news_layout', currentLayout, 30);
    }
    // Set default layout to grid or from cookie on load
    document.addEventListener('DOMContentLoaded', function() {
        var savedLayout = getCookie('news_layout');
        var grid = document.getElementById('newsGrid');
        var icon = document.getElementById('layoutToggleIcon');
        if(savedLayout === 'vertical') {
            grid.classList.add('vertical-layout');
            icon.classList.remove('bi-grid-3x3-gap-fill');
            icon.classList.add('bi-list-ul');
            currentLayout = 'vertical';
        } else {
            grid.classList.remove('vertical-layout');
            icon.classList.remove('bi-list-ul');
            icon.classList.add('bi-grid-3x3-gap-fill');
            currentLayout = 'grid';
        }
    });
    </script>
</body>
</html> 