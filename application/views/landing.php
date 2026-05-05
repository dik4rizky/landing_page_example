<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JTI Polinema — Jurusan Teknologi Informasi</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>

<!-- ============================================================
     NAVBAR
============================================================ -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="#">
            <img src="https://jti.polinema.ac.id/wp-content/uploads/2025/06/ti5.png" alt="Logo JTI">
            <span>Jurusan Teknologi Informasi<br><small style="font-weight:400;font-size:.75rem;opacity:.85">Politeknik Negeri Malang</small></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="#beranda">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="#sejarah">Sejarah</a></li>
                <li class="nav-item"><a class="nav-link" href="#program-studi">Program Studi</a></li>
                <li class="nav-item"><a class="nav-link" href="#prestasi">Prestasi</a></li>
                <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
            </ul>
        </div>
    </div>
</nav>


<!-- ============================================================
     HERO SLIDER
============================================================ -->
<section id="beranda" style="padding:0">
    <div id="heroSlider" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="4500">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="2"></button>
        </div>

        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active">
                <img src="https://jti.polinema.ac.id/wp-content/uploads/2026/05/IMG_7678-1170x600.jpg" alt="Kuliah Tamu JTI">
                <div class="carousel-caption">
                    <h2>Inovatif &amp; Adaptif</h2>
                    <p>Menghasilkan lulusan teknologi informasi yang kompetitif di tingkat nasional dan internasional.</p>
                    <a href="#program-studi" class="btn">Lihat Program Studi</a>
                </div>
            </div>
            <!-- Slide 2 -->
            <div class="carousel-item">
                <img src="https://jti.polinema.ac.id/wp-content/uploads/2026/04/DSF9260-1170x600.jpg" alt="Workshop CERDIG">
                <div class="carousel-caption">
                    <h2>Riset &amp; Inovasi</h2>
                    <p>Penelitian terapan di bidang informatika yang menghasilkan produk dan layanan bernilai praktis.</p>
                    <a href="#sejarah" class="btn">Tentang Kami</a>
                </div>
            </div>
            <!-- Slide 3 -->
            <div class="carousel-item">
                <img src="https://jti.polinema.ac.id/wp-content/uploads/2026/04/IMG_20260429_082956-1170x600.jpg" alt="Yudisium JTI">
                <div class="carousel-caption">
                    <h2>Lulusan Berdaya Saing</h2>
                    <p>Lebih dari 4.000 alumni yang berkarier di industri teknologi dalam dan luar negeri.</p>
                    <a href="#prestasi" class="btn">Lihat Prestasi</a>
                </div>
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</section>


<!-- ============================================================
     SEJARAH
============================================================ -->
<section id="sejarah">
    <div class="container">
        <div class="text-center mb-2">
            <h2 class="section-title">Sejarah JTI</h2>
        </div>
        <div class="section-divider"></div>

        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <img src="https://jti.polinema.ac.id/wp-content/uploads/2026/04/PILMAPRES-2-1080x600.png"
                     alt="Gedung JTI Polinema" class="img-fluid sejarah-img">
                <div class="row g-3 mt-3">
                    <div class="col-4 text-center">
                        <div class="stat-box">
                            <div class="stat-num">7</div>
                            <div class="stat-label">Program Studi</div>
                        </div>
                    </div>
                    <div class="col-4 text-center">
                        <div class="stat-box">
                            <div class="stat-num">1.200+</div>
                            <div class="stat-label">Mahasiswa Aktif</div>
                        </div>
                    </div>
                    <div class="col-4 text-center">
                        <div class="stat-box">
                            <div class="stat-num">4.000+</div>
                            <div class="stat-label">Alumni</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <p class="text-muted mb-4" style="font-size:1rem;line-height:1.8">
                    Jurusan Teknologi Informasi Politeknik Negeri Malang (JTI Polinema) berdiri dan terus berkembang menjadi
                    pusat keunggulan di bidang Teknologi Informasi dan Rekayasa Perangkat Lunak tingkat nasional dan internasional.
                </p>

                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-year">2005 — Berdiri</div>
                        <p>Program D3 Manajemen Informatika resmi berdiri pada 24 Juni 2005 (SK 2001/D/T/2005) di bawah Jurusan Elektro, diawali dengan 92 mahasiswa dan 6 dosen tetap.</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2010 — Program D4</div>
                        <p>Dibuka Program Diploma IV menjawab kebutuhan industri akan lulusan setara sarjana, dengan peminat awal 49 mahasiswa yang terus meningkat.</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2015 — Jurusan Mandiri</div>
                        <p>Program D3 dan D4 resmi dipisahkan dari Jurusan Elektro dan berdiri sebagai Jurusan Teknologi Informasi yang independen (SK Direktur No. 53).</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2019–2020 — Ekspansi</div>
                        <p>Jumlah mahasiswa mencapai 1.289 di berbagai lokasi; ditambah tiga program baru: D2, Magister Terapan, dan konversi D3 ke D4 Sistem Informasi Bisnis.</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">Kini — Visi Global</div>
                        <p>Memiliki 7 program studi terakreditasi, kelas internasional, double degree, dan mitra industri dalam &amp; luar negeri.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ============================================================
     PROGRAM STUDI
============================================================ -->
<section id="program-studi">
    <div class="container">
        <div class="text-center mb-2">
            <h2 class="section-title">Program Studi</h2>
        </div>
        <div class="section-divider"></div>
        <p class="text-center text-muted mb-5" style="max-width:600px;margin:0 auto">
            JTI Polinema menyelenggarakan 7 program studi dari jenjang D2 hingga Magister Terapan, siap mencetak
            tenaga IT profesional yang kompetitif secara global.
        </p>

        <div class="row g-4">
            <!-- D4 Teknik Informatika -->
            <div class="col-lg-4 col-md-6">
                <div class="prodi-card card">
                    <div class="prodi-card-header">
                        <span class="prodi-icon"><i class="bi bi-cpu"></i></span>
                        <div class="badge-level">D-IV</div>
                        <h5>Teknik Informatika</h5>
                    </div>
                    <div class="card-body">
                        <p>Membekali mahasiswa dengan kompetensi rekayasa perangkat lunak, kecerdasan buatan, keamanan siber, dan pengembangan sistem berbasis teknologi terkini.</p>
                    </div>
                </div>
            </div>

            <!-- D4 Sistem Informasi Bisnis -->
            <div class="col-lg-4 col-md-6">
                <div class="prodi-card card">
                    <div class="prodi-card-header">
                        <span class="prodi-icon"><i class="bi bi-bar-chart-line"></i></span>
                        <div class="badge-level">D-IV</div>
                        <h5>Sistem Informasi Bisnis</h5>
                    </div>
                    <div class="card-body">
                        <p>Mengintegrasikan ilmu sistem informasi dengan manajemen bisnis untuk menghasilkan lulusan yang mampu merancang solusi digital di dunia industri.</p>
                    </div>
                </div>
            </div>

            <!-- D3 Manajemen Informatika Kediri -->
            <div class="col-lg-4 col-md-6">
                <div class="prodi-card card">
                    <div class="prodi-card-header">
                        <span class="prodi-icon"><i class="bi bi-diagram-3"></i></span>
                        <div class="badge-level">D-III · PSDKU Kediri</div>
                        <h5>Manajemen Informatika</h5>
                    </div>
                    <div class="card-body">
                        <p>Program vokasi terapan di kampus PSDKU Kediri, fokus pada pengelolaan sistem informasi dan pengembangan aplikasi untuk kebutuhan organisasi.</p>
                    </div>
                </div>
            </div>

            <!-- D3 Manajemen Informatika Pamekasan -->
            <div class="col-lg-4 col-md-6">
                <div class="prodi-card card">
                    <div class="prodi-card-header">
                        <span class="prodi-icon"><i class="bi bi-hdd-network"></i></span>
                        <div class="badge-level">D-III · PSDKU Pamekasan</div>
                        <h5>Manajemen Informatika</h5>
                    </div>
                    <div class="card-body">
                        <p>Hadir di kampus PSDKU Pamekasan, memberikan akses pendidikan vokasi IT berkualitas bagi masyarakat Madura dan sekitarnya.</p>
                    </div>
                </div>
            </div>

            <!-- D3 Teknologi Informasi Lumajang -->
            <div class="col-lg-4 col-md-6">
                <div class="prodi-card card">
                    <div class="prodi-card-header">
                        <span class="prodi-icon"><i class="bi bi-globe2"></i></span>
                        <div class="badge-level">D-III · PSDKU Lumajang</div>
                        <h5>Teknologi Informasi</h5>
                    </div>
                    <div class="card-body">
                        <p>Program di kampus PSDKU Lumajang yang mencetak tenaga IT siap kerja dengan kompetensi teknis dan kemampuan adaptasi industri yang tinggi.</p>
                    </div>
                </div>
            </div>

            <!-- D2 Pengembangan Piranti Lunak -->
            <div class="col-lg-4 col-md-6">
                <div class="prodi-card card">
                    <div class="prodi-card-header">
                        <span class="prodi-icon"><i class="bi bi-code-slash"></i></span>
                        <div class="badge-level">D-II</div>
                        <h5>Pengembangan Piranti Lunak Situs</h5>
                    </div>
                    <div class="card-body">
                        <p>Program akselerasi 2 tahun yang memfokuskan pada pengembangan web dan aplikasi situs, dirancang agar lulusan cepat siap terjun ke industri.</p>
                    </div>
                </div>
            </div>

            <!-- Magister Terapan -->
            <div class="col-lg-4 col-md-6 mx-auto">
                <div class="prodi-card card">
                    <div class="prodi-card-header">
                        <span class="prodi-icon"><i class="bi bi-mortarboard"></i></span>
                        <div class="badge-level">Magister Terapan</div>
                        <h5>Rekayasa Teknologi Informasi</h5>
                    </div>
                    <div class="card-body">
                        <p>Program S2 terapan bagi profesional dan lulusan D4/S1 yang ingin mendalami penelitian dan inovasi di bidang rekayasa teknologi informasi mutakhir.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Keunggulan tambahan -->
        <div class="row g-4 mt-4">
            <div class="col-12">
                <div class="p-4 rounded-3" style="background:linear-gradient(135deg,#003d7a,#0066cc);color:#fff">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h5 class="fw-bold mb-2">Program Unggulan Lainnya</h5>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge bg-warning text-dark fw-semibold px-3 py-2"><i class="bi bi-globe me-1"></i>Kelas Internasional</span>
                                <span class="badge bg-warning text-dark fw-semibold px-3 py-2"><i class="bi bi-award me-1"></i>Double Degree</span>
                                <span class="badge bg-warning text-dark fw-semibold px-3 py-2"><i class="bi bi-arrow-repeat me-1"></i>Alih Jenjang</span>
                                <span class="badge bg-warning text-dark fw-semibold px-3 py-2"><i class="bi bi-patch-check me-1"></i>Sertifikasi Kompetensi</span>
                                <span class="badge bg-warning text-dark fw-semibold px-3 py-2"><i class="bi bi-briefcase me-1"></i>Program Magang Industri</span>
                            </div>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <a href="https://jti.polinema.ac.id" target="_blank" class="btn btn-light fw-semibold px-4">
                                <i class="bi bi-arrow-right me-2"></i>Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ============================================================
     PRESTASI
============================================================ -->
<section id="prestasi">
    <div class="container">
        <div class="text-center mb-2">
            <h2 class="section-title">Prestasi &amp; Pencapaian</h2>
        </div>
        <div class="section-divider"></div>
        <p class="text-center text-muted mb-5" style="max-width:580px;margin:0 auto">
            Mahasiswa dan civitas akademika JTI Polinema terus menorehkan prestasi di kompetisi nasional maupun internasional.
        </p>

        <div class="row g-4">
            <!-- Prestasi 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="prestasi-card card h-100">
                    <img src="https://jti.polinema.ac.id/wp-content/uploads/2026/04/upload19-1080x600.png" alt="Juara UX Design">
                    <div class="card-body">
                        <span class="badge-prestasi"><i class="bi bi-trophy me-1"></i>Juara 2</span>
                        <h6>Lomba UX Design — Fesmaro 2026</h6>
                        <p>Mahasiswa JTI meraih Juara 2 pada kompetisi UX Design "Fesmaro 2026" yang diselenggarakan oleh DTEI Universitas Negeri Malang.</p>
                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>April 2026</small>
                    </div>
                </div>
            </div>

            <!-- Prestasi 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="prestasi-card card h-100">
                    <img src="https://jti.polinema.ac.id/wp-content/uploads/2026/02/WhatsApp-Image-2026-02-18-at-14.51.59-720x600.jpeg" alt="Juara Essay">
                    <div class="card-body">
                        <span class="badge-prestasi"><i class="bi bi-trophy me-1"></i>Juara 3</span>
                        <h6>Lomba Esai Umum — Pekan HIMAKOM 2026</h6>
                        <p>Meraih Juara 3 pada Lomba Esai Umum "Pekan HIMAKOM 2026" yang diselenggarakan oleh Universitas Muhammadiyah Jakarta.</p>
                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>Februari 2026</small>
                    </div>
                </div>
            </div>

            <!-- Prestasi 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="prestasi-card card h-100">
                    <img src="https://jti.polinema.ac.id/wp-content/uploads/2026/04/PILMAPRES-2-1080x600.png" alt="Pilmapres">
                    <div class="card-body">
                        <span class="badge-prestasi"><i class="bi bi-star me-1"></i>Mahasiswa Berprestasi</span>
                        <h6>Pemilihan Mahasiswa Berprestasi 2026</h6>
                        <p>JTI Polinema aktif mengikuti ajang Pemilihan Mahasiswa Berprestasi (PILMAPRES) sebagai wujud komitmen pengembangan potensi mahasiswa.</p>
                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>April 2026</small>
                    </div>
                </div>
            </div>

            <!-- Prestasi 4 -->
            <div class="col-lg-4 col-md-6">
                <div class="prestasi-card card h-100">
                    <img src="https://jti.polinema.ac.id/wp-content/uploads/2026/04/DSF9260-1170x600.jpg" alt="Sertifikasi Certiport">
                    <div class="card-body">
                        <span class="badge-prestasi"><i class="bi bi-patch-check me-1"></i>Sertifikasi Internasional</span>
                        <h6>Certiport PLAY IT! 2026</h6>
                        <p>Mahasiswa JTI berhasil meraih sertifikasi kompetensi internasional Certiport, membuktikan standar kemampuan teknis bertaraf global.</p>
                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>April 2026</small>
                    </div>
                </div>
            </div>

            <!-- Prestasi 5 -->
            <div class="col-lg-4 col-md-6">
                <div class="prestasi-card card h-100">
                    <img src="https://jti.polinema.ac.id/wp-content/uploads/2026/05/IMG_7678-1170x600.jpg" alt="Kuliah Tamu">
                    <div class="card-body">
                        <span class="badge-prestasi"><i class="bi bi-people me-1"></i>Akademik</span>
                        <h6>Kuliah Tamu: Transformasi Digital</h6>
                        <p>"Tantangan dan Strategi Dalam Meningkatkan Daya Saing Lulusan di Dunia Kerja" — menghadirkan praktisi industri terkemuka.</p>
                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>Mei 2026</small>
                    </div>
                </div>
            </div>

            <!-- Prestasi 6 — Lab Riset -->
            <div class="col-lg-4 col-md-6">
                <div class="prestasi-card card h-100">
                    <img src="https://jti.polinema.ac.id/wp-content/uploads/2026/04/IMG_20260429_082956-1170x600.jpg" alt="Yudisium">
                    <div class="card-body">
                        <span class="badge-prestasi"><i class="bi bi-mortarboard me-1"></i>Kelulusan</span>
                        <h6>Yudisium Semester Ganjil 2025/2026</h6>
                        <p>JTI Polinema kembali meluluskan ratusan sarjana terapan yang siap berkontribusi di industri teknologi informasi nasional dan global.</p>
                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>April 2026</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Laboratorium -->
        <div class="mt-5">
            <h5 class="text-center fw-bold mb-4" style="color:var(--primary)">8 Laboratorium Riset &amp; Pengembangan</h5>
            <div class="row g-3 justify-content-center">
                <?php
                $labs = [
                    ['bi-shield-lock',      'Jaringan &amp; Keamanan Siber'],
                    ['bi-braces',           'Rekayasa Perangkat Lunak'],
                    ['bi-eye',              'Visi &amp; Sistem Cerdas'],
                    ['bi-lightbulb',        'InLET'],
                    ['bi-graph-up',         'Analisa Bisnis'],
                    ['bi-server',           'Teknologi Data'],
                    ['bi-phone',            'Multimedia &amp; Mobile'],
                    ['bi-tools',            'Informatika Terapan'],
                ];
                foreach ($labs as $lab): ?>
                <div class="col-lg-3 col-md-4 col-6">
                    <div class="d-flex align-items-center gap-2 p-3 bg-white rounded-3 shadow-sm h-100">
                        <i class="bi <?= $lab[0] ?> text-primary fs-5 flex-shrink-0"></i>
                        <span style="font-size:.85rem;font-weight:600;color:#444"><?= $lab[1] ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>


<!-- ============================================================
     FOOTER
============================================================ -->
<footer id="kontak">
    <div class="container">
        <div class="row g-5">
            <!-- Brand -->
            <div class="col-lg-4">
                <div class="footer-brand">
                    <img src="https://jti.polinema.ac.id/wp-content/uploads/2025/06/ti5.png" alt="Logo JTI">
                    <p class="mt-2">
                        Jurusan Teknologi Informasi Politeknik Negeri Malang — pusat keunggulan pendidikan vokasi IT
                        yang inovatif, adaptif, dan berdaya saing global.
                    </p>
                    <div class="social-links mt-3">
                        <a href="https://www.instagram.com/jtipolinema/" target="_blank" title="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="https://www.youtube.com/@jtipolinema367" target="_blank" title="YouTube">
                            <i class="bi bi-youtube"></i>
                        </a>
                        <a href="https://polinema.ac.id" target="_blank" title="Polinema">
                            <i class="bi bi-globe2"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Link Cepat -->
            <div class="col-lg-2 col-md-4">
                <h6>Link Cepat</h6>
                <ul>
                    <li><a href="#beranda">Beranda</a></li>
                    <li><a href="#sejarah">Sejarah</a></li>
                    <li><a href="#program-studi">Program Studi</a></li>
                    <li><a href="#prestasi">Prestasi</a></li>
                    <li><a href="https://jti.polinema.ac.id" target="_blank">Website Resmi</a></li>
                </ul>
            </div>

            <!-- Program Studi -->
            <div class="col-lg-3 col-md-4">
                <h6>Program Studi</h6>
                <ul>
                    <li><a href="#">D4 Teknik Informatika</a></li>
                    <li><a href="#">D4 Sistem Informasi Bisnis</a></li>
                    <li><a href="#">D3 Manajemen Informatika</a></li>
                    <li><a href="#">D2 Pengembangan Piranti Lunak</a></li>
                    <li><a href="#">Magister Terapan RTI</a></li>
                </ul>
            </div>

            <!-- Kontak -->
            <div class="col-lg-3 col-md-4">
                <h6>Kontak</h6>
                <div class="contact-item">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span>Jl. Soekarno Hatta No.9, Jatimulyo, Kec. Lowokwaru, Kota Malang, Jawa Timur 65141</span>
                </div>
                <div class="contact-item">
                    <i class="bi bi-instagram"></i>
                    <a href="https://www.instagram.com/jtipolinema/" target="_blank" style="color:rgba(255,255,255,.7)">@jtipolinema</a>
                </div>
                <div class="contact-item">
                    <i class="bi bi-youtube"></i>
                    <a href="https://www.youtube.com/@jtipolinema367" target="_blank" style="color:rgba(255,255,255,.7)">JTI Polinema</a>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            &copy; <?= date('Y') ?> Jurusan Teknologi Informasi — Politeknik Negeri Malang. All rights reserved.
        </div>
    </div>
</footer>


<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Smooth scroll + active nav highlight
    const sections = document.querySelectorAll('section[id], footer[id]');
    const navLinks = document.querySelectorAll('.nav-link');

    window.addEventListener('scroll', () => {
        let current = '';
        sections.forEach(sec => {
            if (window.scrollY >= sec.offsetTop - 80) current = sec.id;
        });
        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === '#' + current) link.classList.add('active');
        });
    });
</script>
</body>
</html>
