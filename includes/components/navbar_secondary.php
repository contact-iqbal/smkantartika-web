<?php
// Include URL helper functions
require_once __DIR__ . '/url_helper.php';
?>
<header>
    <style>
        .nav-link.dropdown-toggle::after {
            display: none;
        }

        .nav-link .arrow-icon {
            margin-left: 4px;
            font-size: 12px;
            vertical-align: middle;
            color: inherit;
        }

        .dropdown-submenu {
            position: relative;
        }

        .dropdown-submenu .dropdown-menu {
            top: 0;
            left: 100%;
            margin-top: -1px;
            display: none;
        }

        .dropdown-submenu:hover > .dropdown-menu {
            display: block;
        }

        .dropdown-submenu .submenu-toggle {
            position: relative;
            padding-right: 32px;
        }

        .dropdown-submenu .submenu-toggle .arrow-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 12px;
            color: inherit;
        }

        .dropdown-item.dropdown-toggle {
            position: relative;
            padding-right: 32px;
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border-radius: 8px;
            padding: 8px 0;
        }

        .dropdown-item {
            padding: 8px 24px;
            font-size: 0.95rem;
        }

        .dropdown-item:hover {
            background-color: rgba(10, 38, 71, 0.05);
            color: var(--primary-blue);
        }

        .dropdown-item.active-dropdown {
            background-color: rgba(10, 38, 71, 0.08);
            color: var(--primary-blue);
            font-weight: 500;
        }

        .dropdown-divider {
            margin: 8px 0;
        }

        /* Mobile responsive for submenu */
        @media (max-width: 991.98px) {
            .nav-link .arrow-icon {
                position: absolute;
                right: 20px;
                top: 50%;
                transform: translateY(-50%);
            }

            .nav-link.dropdown-toggle {
                position: relative;
                padding-right: 40px;
            }

            .dropdown-submenu {
                position: static;
            }

            .dropdown-submenu .dropdown-menu {
                position: static;
                float: none;
                width: 100%;
                margin-top: 0;
                margin-left: 0;
                background-color: rgba(0, 0, 0, 0.03);
                border: 0;
                box-shadow: none;
                border-radius: 0;
                padding: 8px 0;
                padding-left: 20px;
                display: none;
            }

            .dropdown-submenu .submenu-toggle {
                padding-right: 40px;
            }

            .dropdown-submenu .submenu-toggle .arrow-icon {
                right: 20px;
            }

            .dropdown-submenu .dropdown-menu .dropdown-item {
                padding: 8px 16px;
                font-size: 0.9rem;
                border-left: 2px solid rgba(10, 38, 71, 0.1);
                margin-left: 8px;
                background-color: transparent;
            }

            .dropdown-submenu .dropdown-menu .dropdown-item:hover {
                background-color: rgba(10, 38, 71, 0.05);
                border-left-color: var(--primary-blue);
            }
        }
    </style>
    <nav class="navbar navbar-expand-lg" style="background-color: rgb(26, 34, 57);">
        <div class="container">
            <a class="navbar-brand" href="<?php echo getRootUrl('index.php'); ?>">
                <img src="<?php echo getAssetUrl('images/logos/logo-putih.png'); ?>" alt="Logo SMK Antartika 2 Sidoarjo" width="162">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasNavbarLabel" style="color: rgb(26, 34, 57);"><b>SMART2</b></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link <?php echo getActiveClass('index.php'); ?>" href="<?php echo getRootUrl('index.php'); ?>" style="color: white;">
                                Beranda
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: white;">
                                Tentang <i class="bi bi-chevron-down arrow-icon"></i>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item <?php echo getActiveClass('visi-misi.php'); ?>" href="<?php echo getPageUrl('about/visi-misi.php'); ?>">Visi & Misi</a></li>
                                <li><a class="dropdown-item <?php echo getActiveClass('sejarah-singkat.php'); ?>" href="<?php echo getPageUrl('about/sejarah-singkat.php'); ?>">Sejarah singkat</a></li>
                                <li class="dropdown-submenu">
                                    <a href="#" class="dropdown-item submenu-toggle">Fasilitas <i class="bi bi-chevron-right arrow-icon"></i></a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item <?php echo getActiveClass('infrastruktur.php'); ?>" href="<?php echo getPageUrl('facilities/infrastruktur.php'); ?>">Infrastruktur</a></li>
                                        <li><a class="dropdown-item <?php echo getActiveClass('ekstrakurikuler.php'); ?>" href="<?php echo getPageUrl('facilities/ekstrakurikuler.php'); ?>">Ekstrakurikuler</a></li>
                                    </ul>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item <?php echo getActiveClass('sambutan-kepala-sekolah.php'); ?>" href="<?php echo getPageUrl('about/sambutan-kepala-sekolah.php'); ?>">Sambutan kepala sekolah</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: white;">
                                Profil <i class="bi bi-chevron-down arrow-icon"></i>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item <?php echo getActiveClass('artikel.php'); ?>" href="<?php echo getPageUrl('profile/artikel.php'); ?>">Artikel</a></li>
                                <li><a class="dropdown-item <?php echo getActiveClass('prestasi-sekolah.php'); ?>" href="<?php echo getPageUrl('profile/prestasi-sekolah.php'); ?>">Prestasi Sekolah</a></li>
                                <li><a class="dropdown-item <?php echo getActiveClass('gallery.php'); ?>" href="<?php echo getPageUrl('profile/gallery.php'); ?>">Gallery</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo getActiveClass('program.php'); ?>" href="<?php echo getPageUrl('programs/master_programs/program.php'); ?>" style="color: white;">
                                Program Keahlian
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <script>
        // JavaScript untuk menangani submenu pada mobile
        document.addEventListener('DOMContentLoaded', function() {
            const submenuToggles = document.querySelectorAll('.submenu-toggle');
            
            submenuToggles.forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const submenu = this.nextElementSibling;
                    const isVisible = submenu.style.display === 'block';
                    
                    // Tutup semua submenu lain terlebih dahulu
                    document.querySelectorAll('.dropdown-submenu .dropdown-menu').forEach(menu => {
                        if (menu !== submenu) {
                            menu.style.display = 'none';
                            const otherArrow = menu.previousElementSibling.querySelector('.arrow-icon');
                            if (otherArrow) {
                                otherArrow.classList.remove('bi-chevron-down');
                                otherArrow.classList.add('bi-chevron-right');
                            }
                        }
                    });
                    
                    // Toggle submenu visibility
                    submenu.style.display = isVisible ? 'none' : 'block';
                    
                    // Toggle arrow icon
                    const arrow = this.querySelector('.arrow-icon');
                    if (arrow) {
                        arrow.classList.toggle('bi-chevron-right');
                        arrow.classList.toggle('bi-chevron-down');
                    }
                });
            });

            // Tutup submenu saat dropdown utama ditutup
            const dropdownToggles = document.querySelectorAll('.nav-link.dropdown-toggle');
            dropdownToggles.forEach(toggle => {
                toggle.addEventListener('click', function() {
                    // Tunggu sebentar untuk memastikan dropdown sudah ditutup
                    setTimeout(() => {
                        const dropdownMenu = this.nextElementSibling;
                        if (!dropdownMenu.classList.contains('show')) {
                            // Tutup semua submenu
                            dropdownMenu.querySelectorAll('.dropdown-submenu .dropdown-menu').forEach(submenu => {
                                submenu.style.display = 'none';
                                const arrow = submenu.previousElementSibling.querySelector('.arrow-icon');
                                if (arrow) {
                                    arrow.classList.remove('bi-chevron-down');
                                    arrow.classList.add('bi-chevron-right');
                                }
                            });
                        }
                    }, 100);
                });
            });
        });
    </script>
</header>