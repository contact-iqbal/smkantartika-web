# SMK Antartika Website

Website resmi SMK Antartika 2 Sidoarjo

## Struktur Folder

```
smkantartika/
├── index.php                          # Halaman utama
├── pages/                             # Halaman-halaman website
│   ├── about/                         # Halaman tentang sekolah
│   │   ├── visi-misi.php
│   │   ├── sambutan-kepala-sekolah.php
│   │   └── sejarah-singkat.php
│   ├── profile/                       # Halaman profil sekolah
│   │   ├── profil-sekolah.php
│   │   ├── prestasi-sekolah.php
│   │   └── gallery.php
│   ├── programs/                      # Halaman program keahlian
│   │   ├── dkv.php
│   │   ├── akuntansi.php
│   │   ├── tkj.php
│   │   ├── mekatronika.php
│   │   └── rekayasa.php
│   └── facilities/                    # Halaman fasilitas
│       ├── infrastruktur.php
│       └── ekstrakurikuler.php
├── assets/                            # Aset website
│   ├── css/                           # File CSS
│   │   ├── style(main).css
│   │   ├── style2.css
│   │   ├── style.css
│   │   ├── style(DcJHsZx).css
│   │   └── component.css
│   ├── js/                            # File JavaScript
│   │   └── script.js
│   └── images/                        # Gambar-gambar
│       ├── logos/                     # Logo sekolah
│       ├── backgrounds/               # Gambar background
│       ├── news/                      # Gambar berita
│       ├── people/                    # Foto orang
│       └── [gambar lainnya]
└── includes/                          # File-file yang di-include
    ├── components/                    # Komponen yang dapat digunakan ulang
    │   ├── navbar_index.php
    │   ├── navbar_secondary.php
    │   ├── footer.php
    │   ├── kaproli_teknik.php
    │   └── kaproli_bismen.php
    └── layouts/                       # Layout template (jika ada)
```

## Cara Penggunaan

1. **Menambah Halaman Baru**: Buat file PHP baru di folder `pages/` sesuai kategori
2. **Menambah Komponen**: Buat file PHP di `includes/components/`
3. **Menambah CSS**: Buat file CSS di `assets/css/`
4. **Menambah JavaScript**: Buat file JS di `assets/js/`
5. **Menambah Gambar**: Simpan di `assets/images/` sesuai kategori

## Update Path

Setelah reorganisasi ini, perlu mengupdate path di file-file PHP:

- `components/` → `includes/components/`
- `style/` → `assets/css/`
- `script/` → `assets/js/`
- `images/` → `assets/images/`

## Keuntungan Struktur Baru

1. **Lebih Terorganisir**: File dikelompokkan berdasarkan fungsi
2. **Mudah Dikelola**: Struktur yang jelas memudahkan maintenance
3. **Scalable**: Mudah menambah konten baru
4. **Best Practice**: Mengikuti standar pengembangan web modern 