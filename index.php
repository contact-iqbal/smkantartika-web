<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="Smk Antartika 2 Sidoarjo">
    <meta name="description" content="Sekolah Kejuruan terbaik di sidoarjo sekolah nya sang juara">
    <meta name="keywords" content="sekolahnya sang juara!, sekolah kejuruan, sekolah SMK, SMK, Antartika, Pendidikan, SMK Sidoarjo">
    <meta name="robots" content="index, follow">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="language" content="English">

    <title>SMK Antartika 2</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="assets/css/style2.css">
    <link rel="stylesheet" href="assets/css/style(main).css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

</head>

<body x-data="{ bgColor: 'transparent', ActiveColor: 'white', Navitem : '#c7c7c7', logoImg: 'assets/images/logos/logo-putih.png' }"
    @scroll.window="
          bgColor = window.scrollY > 10 ? 'white' : 'transparent';
          ActiveColor = window.scrollY > 10 ? 'black' : 'white';
          Navitem = window.scrollY > 10 ? '#c7c7c7' : 'white';
          logoImg = window.scrollY > 10 ? 'assets/images/logos/logo-hitam.png' : 'assets/images/logos/logo-putih.png';
      ">

    <div class="wrapper">

        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
            <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header">
                    <strong class="me-auto">SMART 2</strong>
                    <small class="text-body-secondary">1 Sec ago</small>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">
                    <p>PPDB 2025-2026 kini telah dibuka!</p>
                    <a href="" class="btn btn-primary">selengkapnya</a>
                </div>
            </div>
        </div>

        <!-- Navigation -->

        <?php include 'includes/components/navbar_index.php'; ?>

        <!-- Banner -->

        <div class="jumbotron jumbotron-fluid">
            <div class="container-fluid banner"></div>
            <div class="container-fluid banner-wrapper">
                <div class="container banner-item">
                    <div class="gapper"></div>
                    <p class="fw-bold text-uppercase text-secondary">Motto</p>
                    <h2 class="fs-3" style="width: 60%;"><b>SMK ANTARTIKA 2, Cerdas, Beretika dan Berkarakter. Sekolahnya sang juara!</b></h2>
                    <a href="#kontak" class="btn btn-primary mt-3">Kontak Kami</a>
                </div>
            </div>
        </div>

        <!-- Main Content -->

        <div class="container-fluid">
            <div class="gapper" style="height:10vh;"></div>
            <div class="container">
                <div class="container-fluid d-flex sambutan-div">
                    <div class="image-div">
                    </div>
                    <div class="item-div">
                        <h3>Sambutan Kepala Sekolah SMK Antartika 2 Sidoarjo</h3>
                        <p>Assalamu'alaikum Warahmatullahi Wabarakatuh
                            Syukur Alhamdulillah tidak henti saya ucapkan karena berkat rahmat, anugerah...
                        </p>
                        <a href="/pages/about/sambutan-kepala-sekolah.php" class="btn btn-primary mt-3">Lebih Lanjut</a>
                    </div>
                </div>
            </div>
            <div class="gapper" style="height:10vh;"></div>
        </div>

        <div class="container-fluid profil-sekolah">
            <div class="gapper" style="height:10vh;"></div>
            <div class="container">
                <div class="row row-cols-1 row-cols-md-3 g-4 profil">
                    <div class="col d-flex text-card">
                        <h3>Profil sekolah</h3>
                        <p>Di samping ini adalah profil sekolah SMK Antartika 2 Sidoarjo, mencantumkan berbagai informasi dan data yang relevan dengan sekolah ini.</p>
                        <a href="" class="btn btn-primary">Lebih lanjut</a>
                    </div>
                    <div style="border-left:1px solid #000;height:340px; width:1px;" id="verticalHR"></div>
                    <div style="border-bottom:1px solid #000;width:100%; display:none;" id="horizontalHR"></div>
                    <div class="col col-2">
                        <div class="container-fluid card-item d-flex">
                            <a href="infrastruktur.php">
                                <div class="card-body-profil">
                                    <i class="fa-solid fa-computer" style="color: #60C1F8;"></i>
                                    <h5 class="card-title">Fasilitas</h5>
                                    <p>fasilitas sekolah SMK Antartika 2 sidoarjo</p>
                                    <span>⤷</span>
                                </div>
                            </a>
                            <a href="#kontak">
                                <div class="card-body-profil">
                                    <i class="fa-solid fa-location-dot" style="color: #F8C301;"></i>
                                    <h5 class="card-title">Lokasi</h5>
                                    <p>lokasi sekolah SMK Antartika 2 sidoarjo</p>
                                    <span>⤷</span>
                                </div>
                            </a>
                        </div>
                        <div class="container-fluid card-item d-flex">
                            <a href="sejarah-singkat.php">
                                <div class="card-body-profil">
                                    <i class="fa-solid fa-scroll" style="color: #F8C301;"></i>
                                    <h5 class="card-title">Sejarah</h5>
                                    <p>Sejarah tentang SMK Antartika 2 sidoarjo</p>
                                    <span>⤷</span>
                                </div>
                            </a>
                            <a href="">
                                <div class="card-body-profil">
                                    <i class="fa-solid fa-brain" style="color: #60C1F8;"></i>
                                    <h5 class="card-title">Prestasi</h5>
                                    <p>Lihat prestasi anak SMK Antartika 2 sidoarjo</p>
                                    <span>⤷</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="gapper" style="height:10vh;"></div>
        </div>

        <div class="container-fluid">
            <div class="gapper" style="height:10vh;"></div>
            <div class="container">
                <div class="d-flex news-header">
                    <h2>Berita dan agenda</h2>
                    <div class="input-group rounded">
                        <input type="search" class="form-control rounded" placeholder="Cari Berita terbaru..." aria-label="Search" aria-describedby="search-addon" />
                        <span class="input-group-text border-0" id="search-addon">
                            <i class="fas fa-search"></i>
                        </span>
                    </div>
                </div>
                <div class="row row-cols-1 row-cols-lg-3 g-4" style="margin-top: 20px;">
                    <div class="col-2 main-news-div">

                        <a href="">
                            <div class="d-flex news-item">
                                <div class="news-thumbnail loading">
                                    <div></div>
                                </div>
                                <div class="time-line-news d-flex">
                                    <h3>Smk Antartika</h3>
                                    <p>ini adalah deskripsi berita yang sengaja di buat sepanjang ini karena keperluan desain dan layout</p>
                                    <div class="timeline-time d-flex">
                                        <p>24 Februari</p>
                                        <p>→</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                        <a href="">
                            <div class="d-flex news-item">
                                <div class="news-thumbnail loading">
                                    <div></div>
                                </div>
                                <div class="time-line-news d-flex">
                                    <h3>Funtartika 2025</h3>
                                    <p>ini adalah deskripsi berita yang sengaja di buat sepanjang ini karena keperluan desain dan layout</p>
                                    <div class="timeline-time d-flex">
                                        <p>25 Februari</p>
                                        <p>→</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                        <a href="">
                            <div class="d-flex news-item">
                                <div class="news-thumbnail loading">
                                    <div></div>
                                </div>
                                <div class="time-line-news d-flex">
                                    <h3>PPdb 2025-2026</h3>
                                    <p>ini adalah deskripsi berita yang sengaja di buat sepanjang ini karena keperluan desain dan layout</p>
                                    <div class="timeline-time d-flex">
                                        <p>25 Februari</p>
                                        <p>→</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                        <a href="">
                            <div class="d-flex news-item">
                                <div class="news-thumbnail loading">
                                    <div></div>
                                </div>
                                <div class="time-line-news d-flex">
                                    <h3>Judul berita</h3>
                                    <p>ini adalah deskripsi berita yang sengaja di buat sepanjang ini karena keperluan desain dan layout</p>
                                    <div class="timeline-time d-flex">
                                        <p>24 Februari</p>
                                        <p>→</p>
                                    </div>
                                </div>
                            </div>
                        </a>

                    </div>
                    <div style="border-left:1px solid #000;height:340px; width:1px; padding:0px;" id="verticalHR"></div>
                    <div class="col secondary-news-div" style="width: 39.8%;">

                        <a href="">
                            <div class="secondary-item-news d-flex" id="secondary-item">
                                <div class="image-secondary-news">
                                    <div></div>
                                </div>
                                <div class="info-secondary-news">
                                    <div class="d-flex timeline-time-secondary">
                                        <p>20 februari</p>
                                        <p>→</p>
                                    </div>
                                    <h6><b>Deklarasi sekolah ramah anak</b></h6>
                                </div>
                            </div>
                        </a>
                        <a href="">
                            <div class="secondary-item-news d-flex">
                                <div class="image-secondary-news">
                                    <div></div>
                                </div>
                                <div class="info-secondary-news">
                                    <div class="d-flex timeline-time-secondary">
                                        <p>20 februari</p>
                                        <p>→</p>
                                    </div>
                                    <h6><b>Pembagian Ijazah</b></h6>
                                </div>
                            </div>
                        </a>
                        <a href="">
                            <div class="secondary-item-news d-flex">
                                <div class="image-secondary-news">
                                    <div></div>
                                </div>
                                <div class="info-secondary-news">
                                    <div class="d-flex timeline-time-secondary">
                                        <p>20 februari</p>
                                        <p>→</p>
                                    </div>
                                    <h6><b> PPDB 2025/2026</b></h6>
                                </div>
                            </div>
                        </a>

                    </div>
                </div>
            </div>
            <div class="gapper" style="height:10vh;"></div>
        </div>

        <div class="container-fluid profil-guru-fluid">
            <div class="gapper" style="height:10vh;"></div>
            <div class="container d-flex justify-content-center">
                <h2><b>Profil Guru</b></h2>
            </div>
            <div class="container profil-guru d-flex">

                <a href="">
                    <div class="item-profil-guru d-flex">
                        <div class="thumbnail-item-profil-guru">
                            <div></div>
                        </div>
                        <h4>Mujianto S.Pd</h4>
                        <p>Matematika</p>
                    </div>
                </a>
                <a href="">
                    <div class="item-profil-guru d-flex">
                        <div class="thumbnail-item-profil-guru">
                            <div></div>
                        </div>
                        <h4>Cynthia E.Y S.Pd</h4>
                        <p>B. Inggris</p>
                    </div>
                </a>
                <a href="">
                    <div class="item-profil-guru d-flex">
                        <div class="thumbnail-item-profil-guru">
                            <div></div>
                        </div>
                        <h4>John doe S.Pd.i</h4>
                        <p>Agama</p>
                    </div>
                </a>
                <a href="">
                    <div class="item-profil-guru d-flex">
                        <div class="thumbnail-item-profil-guru">
                            <div></div>
                        </div>
                        <h4>Fulana S.H.</h4>
                        <p>Ppkn</p>
                    </div>
                </a>
                <a href="">
                    <div class="item-profil-guru d-flex">
                        <div class="thumbnail-item-profil-guru">
                            <div></div>
                        </div>
                        <h4>Arya S.Pi</h4>
                        <p>Matematika</p>
                    </div>
                </a>
                <a href="">
                    <div class="item-profil-guru d-flex">
                        <div class="thumbnail-item-profil-guru">
                            <div></div>
                        </div>
                        <h4>Cynthia E.Y S.Pd</h4>
                        <p>B. Inggris</p>
                    </div>
                </a>
                <a href="">
                    <div class="item-profil-guru d-flex">
                        <div class="thumbnail-item-profil-guru">
                            <div></div>
                        </div>
                        <h4>John doe S.Pd.i</h4>
                        <p>Agama</p>
                    </div>
                </a>
                <a href="">
                    <div class="item-profil-guru d-flex">
                        <div class="thumbnail-item-profil-guru">
                            <div></div>
                        </div>
                        <h4>Fulana S.H.</h4>
                        <p>Ppkn</p>
                    </div>
                </a>
            </div>
            
            <div class="container d-flex btn-container">
                <a href="#" class="btn btn-primary">selengkapnya</a>
            </div>
            <div class="gapper" style="height:10vh;"></div>
        </div>

        <div class="container-fluid">
            <div class="gapper" style="height:10vh;"></div>
            <div class="container my-5">
                <h2 class="text-center mb-4"><b>Gallery</b></h2>
                <div class="row g-4">
                    <!-- Large item -->
                    <div class="col-md-8">
                        <div class="bento-item bento-tall">
                            <a href="pages/profile/gallery.php">
                                <img src="assets/images/news/FUNTARTIKA-49 (1).jpg" alt="Gallery 1" style="width:100%;height:100%;object-fit:cover;display:block;">
                            </a>
                        </div>
                    </div>
                    <!-- Two small items -->
                    <div class="col-md-4">
                        <div class="row g-4">
                            <div class="col-12">
                                <div class="bento-item">
                                    <a href="pages/profile/gallery.php">
                                        <img src="assets/images/news/IMG-20250423-WA0013.jpg" alt="Gallery 2" style="width:100%;height:100%;object-fit:cover;display:block;">
                                    </a>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="bento-item">
                                    <a href="pages/profile/gallery.php">
                                        <img src="assets/images/news/news2.jpeg" alt="Gallery 3" style="width:100%;height:100%;object-fit:cover;display:block;">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Medium item -->
                    <div class="col-md-4">
                        <div class="bento-item">
                            <a href="pages/profile/gallery.php">
                                <img src="assets/images/news/IMG-20250423-WA0024.jpg" alt="Gallery 4" style="width:100%;height:100%;object-fit:cover;display:block;">
                            </a>
                        </div>
                    </div>
                    <!-- Medium item -->
                    <div class="col-md-4">
                        <div class="bento-item">
                            <a href="pages/profile/gallery.php">
                                <img src="assets/images/news/FUNTARTIKA-577.jpg" alt="Gallery 5" style="width:100%;height:100%;object-fit:cover;display:block;">
                            </a>
                        </div>
                    </div>
                    <!-- Medium item -->
                    <div class="col-md-4">
                        <div class="bento-item">
                            <a href="pages/profile/gallery.php">
                                <img src="assets/images/news/IMG-20250423-WA0027.jpg" alt="Gallery 6" style="width:100%;height:100%;object-fit:cover;display:block;">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="gapper" style="height:10vh;"></div>
        </div>

        <div class="container-fluid" id="kontak">
            <div class="gapper" style="height:10vh;"></div>
            <div class="container my-5">
                <h2 class="text-center mb-4"><b>Kontak Kami</b></h2>
                <div class="row">
                    <div class="col-md-6">
                        <div class="map-container">
                            <iframe src="https://www.google.com/maps?q=SMK+Antartika+2+Sidoarjo,+Jawa+Timur&output=embed" width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <form>
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Pesan</label>
                                <textarea class="form-control" id="message" rows="5" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="gapper" style="height:10vh;"></div>
        </div>

        <div class="container-fluid">
            <div class="gapper" style="height:10vh;"></div>
            <div class="container"></div>
            <div class="gapper" style="height:10vh;"></div>
        </div>

        <?php include 'includes/components/footer.php' ?>

    </div>
</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script src="https://kit.fontawesome.com/e1288edb06.js" crossorigin="anonymous"></script>
<script src="script/script.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var toastElement = document.getElementById('liveToast');
        var toast = new bootstrap.Toast(toastElement);
        toast.show();
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const searchInput = document.querySelector(".input-group input");
        const newsItems = document.querySelectorAll(".main-news-div a");

        searchInput.addEventListener("input", function() {
            const query = searchInput.value.toLowerCase();

            newsItems.forEach(item => {
                const title = item.querySelector("h3, h6").innerText.toLowerCase();
                const description = item.querySelector("p").innerText.toLowerCase();

                if (title.includes(query) || description.includes(query)) {
                    item.style.display = "flex";
                } else {
                    item.style.display = "none";
                }
            });
        });
    });
</script>
<script>
    window.addEventListener('DOMContentLoaded', () => {
        const myModal = new bootstrap.Modal(document.getElementById('autoPopupModal'));
        myModal.show();
    });
</script>

</html>