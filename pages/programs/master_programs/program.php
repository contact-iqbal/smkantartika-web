<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Keahlian - SMK Antartika 2</title>

    <link rel="icon" type="image/png" href="../../../assets/images/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="../../../assets/css/style2.css">
    <link rel="stylesheet" href="../../../assets/css/style(main).css">
    <link rel="stylesheet" href="../../../assets/css/style(DcJHsZx).css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../../../assets/css/component.css" rel="stylesheet">
</head>

<body>
    <?php include '../../../includes/components/navbar_secondary.php'; ?>

    <main>
        <!-- Hero Section -->
        <div class="hero-section">
            <div class="container">
                <h1>Program Keahlian Unggulan</h1>
                <p class="lead"> Pilih program keahlian yang sesuai dengan passion dan cita-cita Anda.
                Setiap program dirancang untuk mempersiapkan Anda menjadi profesional yang siap bersaing di era digital.</p>
            </div>
        </div>

        <!-- Stats Section -->
        <section class="program-stats">
            <div class="container">
                <div class="row">
                    <div class="col-md-3 col-6">
                        <div class="stat-item">
                            <div class="stat-number">6</div>
                            <div class="stat-label">Program Keahlian</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="stat-item">
                            <div class="stat-number">100%</div>
                            <div class="stat-label">Praktik Langsung</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="stat-item">
                            <div class="stat-number">95%</div>
                            <div class="stat-label">Tingkat Penyerapan Kerja</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="stat-item">
                            <div class="stat-number">50+</div>
                            <div class="stat-label">Mitra Industri</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Programs Section -->
        <section id="programs" class="programs-section">
            <div class="container">
                <div class="section-header">
                    <div class="section-header-content">
                        <h2>Pilih Program Keahlian Anda</h2>
                        <p>Setiap program keahlian dirancang dengan kurikulum yang sesuai dengan kebutuhan industri dan dilengkapi dengan fasilitas praktik yang modern.</p>
                    </div>
                    
                    <!-- Layout Toggle Button -->
                    <div class="layout-toggle-container">
                        <button id="layoutToggle" class="btn btn-outline-primary layout-toggle-btn">
                            <i class="bi bi-grid-3x3-gap" id="gridIcon"></i>
                            <i class="bi bi-list-ul" id="listIcon" style="display: none;"></i>
                            <span id="layoutText">Tampilan Grid</span>
                        </button>
                    </div>
                </div>

                <div class="row g-4" id="programsContainer">
                    <!-- DKV -->
                    <div class="col-lg-4 col-md-6 program-item">
                        <div class="program-card">
                            <div class="program-card-body">
                                <div class="program-icon dkv-icon">
                                    <i class="bi bi-palette"></i>
                                </div>
                                <div class="program-content">
                                    <h3>Desain Komunikasi Visual</h3>
                                    <p class="program-description">
                                        Kembangkan kreativitas visual Anda dalam desain grafis, multimedia, dan komunikasi visual yang menarik dan efektif.
                                    </p>
                                    <ul class="program-features">
                                        <li><i class="bi bi-check-circle"></i>Desain Grafis & Multimedia</li>
                                        <li><i class="bi bi-check-circle"></i>Animasi & Motion Graphics</li>
                                        <li><i class="bi bi-check-circle"></i>Branding & Marketing Visual</li>
                                    </ul>
                                    <a href="../dkv.php" class="btn-explore">Jelajahi DKV</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Akuntansi -->
                    <div class="col-lg-4 col-md-6 program-item">
                        <div class="program-card">
                            <div class="program-card-body">
                                <div class="program-icon akuntansi-icon">
                                    <i class="bi bi-calculator"></i>
                                </div>
                                <div class="program-content">
                                    <h3>Akuntansi dan Keuangan Lembaga</h3>
                                    <p class="program-description">
                                        Kuasai ilmu akuntansi dan keuangan lembaga untuk menjadi profesional di bidang ekonomi dan bisnis yang kompeten.
                                    </p>
                                    <ul class="program-features">
                                        <li><i class="bi bi-check-circle"></i>Akuntansi Keuangan</li>
                                        <li><i class="bi bi-check-circle"></i>Keuangan Lembaga</li>
                                        <li><i class="bi bi-check-circle"></i>Pajak & Audit</li>
                                    </ul>
                                    <a href="../akuntansi.php" class="btn-explore">Jelajahi Akuntansi</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Perbankan -->
                    <div class="col-lg-4 col-md-6 program-item">
                        <div class="program-card">
                            <div class="program-card-body">
                                <div class="program-icon perbankan-icon">
                                    <i class="bi bi-building"></i>
                                </div>
                                <div class="program-content">
                                    <h3>Perbankan dan Keuangan Mikro</h3>
                                    <p class="program-description">
                                        Pelajari operasional perbankan, layanan keuangan mikro, dan manajemen risiko untuk menjadi profesional di industri perbankan.
                                    </p>
                                    <ul class="program-features">
                                        <li><i class="bi bi-check-circle"></i>Operasional Perbankan</li>
                                        <li><i class="bi bi-check-circle"></i>Layanan Keuangan Mikro</li>
                                        <li><i class="bi bi-check-circle"></i>Manajemen Risiko</li>
                                    </ul>
                                    <a href="../perbankan-keuangan.php" class="btn-explore">Jelajahi Perbankan</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TKJ -->
                    <div class="col-lg-4 col-md-6 program-item">
                        <div class="program-card">
                            <div class="program-card-body">
                                <div class="program-icon tkj-icon">
                                    <i class="bi bi-hdd-network"></i>
                                </div>
                                <div class="program-content">
                                    <h3>Teknik Komputer dan Jaringan</h3>
                                    <p class="program-description">
                                        Pelajari teknologi jaringan komputer, sistem administrasi, dan keamanan siber untuk era digital.
                                    </p>
                                    <ul class="program-features">
                                        <li><i class="bi bi-check-circle"></i>Administrasi Sistem</li>
                                        <li><i class="bi bi-check-circle"></i>Jaringan Komputer</li>
                                        <li><i class="bi bi-check-circle"></i>Keamanan Siber</li>
                                    </ul>
                                    <a href="../tkj.php" class="btn-explore">Jelajahi TKJ</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Mekatronika -->
                    <div class="col-lg-4 col-md-6 program-item">
                        <div class="program-card">
                            <div class="program-card-body">
                                <div class="program-icon mekatronika-icon">
                                    <i class="bi bi-gear-wide-connected"></i>
                                </div>
                                <div class="program-content">
                                    <h3>Teknik Mekatronika</h3>
                                    <p class="program-description">
                                        Gabungkan mekanik, elektronik, dan informatika untuk mengembangkan sistem otomasi yang canggih.
                                    </p>
                                    <ul class="program-features">
                                        <li><i class="bi bi-check-circle"></i>Robotika & Otomasi</li>
                                        <li><i class="bi bi-check-circle"></i>Kontrol Sistem</li>
                                        <li><i class="bi bi-check-circle"></i>Mekatronika Industri</li>
                                    </ul>
                                    <a href="../mekatronika.php" class="btn-explore">Jelajahi Mekatronika</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- RPL -->
                    <div class="col-lg-4 col-md-6 program-item">
                        <div class="program-card">
                            <div class="program-card-body">
                                <div class="program-icon rpl-icon">
                                    <i class="bi bi-code-slash"></i>
                                </div>
                                <div class="program-content">
                                    <h3>Rekayasa Perangkat Lunak</h3>
                                    <p class="program-description">
                                        Kembangkan aplikasi dan software yang inovatif dengan teknologi terkini dan metodologi pengembangan yang modern.
                                    </p>
                                    <ul class="program-features">
                                        <li><i class="bi bi-check-circle"></i>Pengembangan Web & Mobile</li>
                                        <li><i class="bi bi-check-circle"></i>Database & Sistem Informasi</li>
                                        <li><i class="bi bi-check-circle"></i>AI & Machine Learning</li>
                                    </ul>
                                    <a href="../rekayasa.php" class="btn-explore">Jelajahi RPL</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Why Choose Us Section -->
        <section class="why-choose-section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <h2 class="why-choose-title fs-2">Mengapa Memilih SMK Antartika 2?</h2>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="feature-item">
                                    <div class="feature-icon award-icon">
                                        <i class="bi bi-award"></i>
                                    </div>
                                    <div class="feature-content">
                                        <h5>Sertifikasi Internasional</h5>
                                        <p>Sertifikasi yang diakui industri</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="feature-item">
                                    <div class="feature-icon industry-icon">
                                        <i class="bi bi-building"></i>
                                    </div>
                                    <div class="feature-content">
                                        <h5>Kerjasama Industri</h5>
                                        <p>50+ mitra industri terkemuka</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="feature-item">
                                    <div class="feature-icon facility-icon">
                                        <i class="bi bi-tools"></i>
                                    </div>
                                    <div class="feature-content">
                                        <h5>Fasilitas Modern</h5>
                                        <p>Lab dan peralatan terkini</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="feature-item">
                                    <div class="feature-icon teacher-icon">
                                        <i class="bi bi-people"></i>
                                    </div>
                                    <div class="feature-content">
                                        <h5>Guru Berpengalaman</h5>
                                        <p>Tim pengajar profesional</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="registration-card">
                            <h4>Informasi Pendaftaran</h4>
                            <p>
                                Pendaftaran siswa baru untuk tahun ajaran 2024/2025 sudah dibuka.
                                Dapatkan informasi lengkap tentang persyaratan dan prosedur pendaftaran.
                            </p>
                            <div class="registration-buttons">
                                <a href="#" class="btn btn-primary">Daftar Sekarang</a>
                                <a href="#" class="btn btn-outline-primary">Download Brosur</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include '../../../includes/components/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../../assets/js/script.js"></script>

    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Layout Toggle Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const layoutToggle = document.getElementById('layoutToggle');
            const programsSection = document.getElementById('programs');
            const gridIcon = document.getElementById('gridIcon');
            const listIcon = document.getElementById('listIcon');
            const layoutText = document.getElementById('layoutText');
            
            // Check if device is mobile
            const isMobile = window.innerWidth <= 768;
            
            // Check for saved layout preference (only on desktop)
            const savedLayout = isMobile ? 'grid' : (localStorage.getItem('programLayout') || 'grid');
            
            // Apply saved layout on page load
            if (savedLayout === 'vertical' && !isMobile) {
                programsSection.classList.add('vertical-layout');
                gridIcon.style.display = 'none';
                listIcon.style.display = 'inline-block';
                layoutText.textContent = 'Tampilan Vertikal';
            } else {
                // Force grid layout on mobile
                programsSection.classList.remove('vertical-layout');
                gridIcon.style.display = 'inline-block';
                listIcon.style.display = 'none';
                layoutText.textContent = 'Tampilan Grid';
            }
            
            // Only add event listener if toggle button exists (desktop only)
            if (layoutToggle && !isMobile) {
                layoutToggle.addEventListener('click', function() {
                    const isVertical = programsSection.classList.contains('vertical-layout');
                    
                    if (isVertical) {
                        // Switch to Grid Layout
                        programsSection.classList.remove('vertical-layout');
                        gridIcon.style.display = 'inline-block';
                        listIcon.style.display = 'none';
                        layoutText.textContent = 'Tampilan Grid';
                        localStorage.setItem('programLayout', 'grid');
                        
                        // Add smooth transition effect
                        programsSection.style.transition = 'all 0.5s ease';
                        setTimeout(() => {
                            programsSection.style.transition = '';
                        }, 500);
                    } else {
                        // Switch to Vertical Layout
                        programsSection.classList.add('vertical-layout');
                        gridIcon.style.display = 'none';
                        listIcon.style.display = 'inline-block';
                        layoutText.textContent = 'Tampilan Vertikal';
                        localStorage.setItem('programLayout', 'vertical');
                        
                        // Add smooth transition effect
                        programsSection.style.transition = 'all 0.5s ease';
                        setTimeout(() => {
                            programsSection.style.transition = '';
                        }, 500);
                    }
                });
            }
            
            // Handle window resize
            window.addEventListener('resize', function() {
                const newIsMobile = window.innerWidth <= 768;
                
                if (newIsMobile && !isMobile) {
                    // Switched to mobile - force grid layout
                    programsSection.classList.remove('vertical-layout');
                    if (layoutToggle) {
                        layoutToggle.style.display = 'none';
                    }
                } else if (!newIsMobile && isMobile) {
                    // Switched to desktop - show toggle button
                    if (layoutToggle) {
                        layoutToggle.style.display = 'inline-flex';
                    }
                }
            });
        });
    </script>
</body>

</html>