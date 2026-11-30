<?php
$namaSekolah = "NEXUS SCHOOL";
$tahunAjaran = "2027 / 2028";

$statistik = [
    "pendaftar" => "1.250+",
    "kuota" => "480",
    "jurusan" => "4"
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PPDB <?= $namaSekolah ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS buatan sendiri -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top" id="navbar">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center gap-2" href="#">
            <div class="brand-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>

            <div>
                <span><?= $namaSekolah ?></span>
                <div class="brand-subtitle">STUDENT ADMISSION</div>
            </div>
        </a>

        <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <i class="bi bi-list fs-2"></i>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#jurusan">Program</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#alur">Alur Pendaftaran</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#faq">FAQ</a>
                </li>
            </ul>

            <div class="d-flex gap-2 mt-3 mt-lg-0">
                <a href="informasi.php" class="btn btn-outline-main">
                    Informasi
                </a>

                <a href="login.php" class="btn btn-main">
                    Login <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

        </div>
    </div>
</nav>


<!-- HERO SECTION -->
<section class="hero" id="home">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6 reveal">

                <div class="hero-badge">
                    <i class="bi bi-stars"></i>
                    Pendaftaran Siswa Baru <?= $tahunAjaran ?>
                </div>

                <h1>
                    Awali Masa Depanmu
                    <span>Di Sini.</span>
                </h1>

                <p class="hero-description">
                    Wujudkan impian dan kembangkan potensi dirimu bersama
                    lingkungan belajar yang inovatif, kreatif, dan siap menghadapi masa depan.
                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="daftarsekarang.php" class="btn btn-main">
                        Daftar Sekarang
                        <i class="bi bi-arrow-up-right ms-2"></i>
                    </a>

                    <a href="#jurusan" class="btn btn-outline-main">
                        <i class="bi bi-play-circle me-2"></i>
                        Jelajahi Sekolah
                    </a>
                </div>

                <div class="student-info mt-4">
                    <div class="student-avatars">
                        <span><i class="bi bi-person-fill"></i></span>
                        <span><i class="bi bi-person-fill"></i></span>
                        <span><i class="bi bi-person-fill"></i></span>
                    </div>

                    <div>
                        <strong>1.250+ Siswa Bergabung</strong>
                        <small>Menjadi bagian dari generasi unggul</small>
                    </div>
                </div>

            </div>

            <div class="col-lg-6 reveal">
                <div class="hero-image">

                    <img src="images/foto-tampilan.jpg.jpeg"
                         alt="Lingkungan pendidikan sekolah">

                    <div class="floating-card">
                        <div class="d-flex align-items-center gap-3">

                            <div class="floating-icon">
                                <i class="bi bi-mortarboard-fill"></i>
                            </div>

                            <div>
                                <strong>Pendaftaran Dibuka!</strong>
                                <small>Tahun ajaran <?= $tahunAjaran ?></small>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


<!-- STATISTIK -->
<section class="stats-section">
    <div class="container">
        <div class="row text-center">

            <div class="col-6 col-md-4 stat-box">
                <div class="stat-number"><?= $statistik["pendaftar"] ?></div>
                <div class="stat-label">Total Pendaftar</div>
            </div>

            <div class="col-6 col-md-4 stat-box">
                <div class="stat-number"><?= $statistik["kuota"] ?></div>
                <div class="stat-label">Kuota Siswa Baru</div>
            </div>

            <div class="col-12 col-md-4 stat-box">
                <div class="stat-number"><?= $statistik["jurusan"] ?></div>
                <div class="stat-label">Program Keahlian</div>
            </div>

        </div>
    </div>
</section>


<!-- PROGRAM KEAHLIAN -->
<section class="section-padding" id="jurusan">
    <div class="container">

        <div class="section-heading text-center reveal">
            <div class="section-label">Program Keahlian</div>

            <h2 class="section-title">
                Temukan Passion & Potensimu
            </h2>

            <p class="section-description mx-auto">
                Pilih program keahlian yang sesuai dengan minatmu
                dan mulai perjalanan menuju masa depan yang cerah.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-3 reveal">
                <div class="jurusan-card">
                    <div class="jurusan-icon purple">
                        <i class="bi bi-code-slash"></i>
                    </div>
                    <div class="jurusan-code">RPL</div>
                    <h5>Rekayasa Perangkat Lunak</h5>
                    <p>Belajar membuat website, aplikasi, software, dan teknologi digital.</p>
                    <a href="daftarsekarang.php" class="jurusan-link">
                        Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 reveal">
                <div class="jurusan-card">
                    <div class="jurusan-icon blue">
                        <i class="bi bi-router"></i>
                    </div>
                    <div class="jurusan-code">TKJ</div>
                    <h5>Teknik Komputer & Jaringan</h5>
                    <p>Mempelajari jaringan komputer, server, dan teknologi infrastruktur.</p>
                    <a href="daftarsekarang.php" class="jurusan-link">
                        Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 reveal">
                <div class="jurusan-card">
                    <div class="jurusan-icon orange">
                        <i class="bi bi-palette"></i>
                    </div>
                    <div class="jurusan-code">DKV</div>
                    <h5>Desain Komunikasi Visual</h5>
                    <p>Mengembangkan kreativitas melalui desain grafis, visual, dan multimedia.</p>
                    <a href="daftarsekarang.php" class="jurusan-link">
                        Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 reveal">
                <div class="jurusan-card">
                    <div class="jurusan-icon green">
                        <i class="bi bi-cpu"></i>
                    </div>
                    <div class="jurusan-code">TE</div>
                    <h5>Teknik Elektronika</h5>
                    <p>Mempelajari rangkaian elektronik, perangkat, dan teknologi modern.</p>
                    <a href="daftarsekarang.php" class="jurusan-link">
                        Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ALUR PENDAFTARAN -->
<section class="section-padding alur-section" id="alur">
    <div class="container">

        <div class="section-heading text-center reveal">
            <div class="section-label">Proses Pendaftaran</div>

            <h2 class="section-title">
                Daftar Mudah, Langkah demi Langkah
            </h2>

            <p class="section-description mx-auto">
                Ikuti tahapan pendaftaran berikut untuk menjadi bagian dari sekolah kami.
            </p>
        </div>

        <div class="row g-3">

            <div class="col-6 col-lg reveal">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h6>Daftar Akun</h6>
                    <p>Buat akun pendaftaran menggunakan email dan data diri.</p>
                </div>
            </div>

            <div class="col-6 col-lg reveal">
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h6>Isi Formulir</h6>
                    <p>Lengkapi identitas dan pilih program keahlian.</p>
                </div>
            </div>

            <div class="col-6 col-lg reveal">
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h6>Upload Berkas</h6>
                    <p>Unggah dokumen yang dibutuhkan untuk pendaftaran.</p>
                </div>
            </div>

            <div class="col-6 col-lg reveal">
                <div class="step-card">
                    <div class="step-number">4</div>
                    <h6>Verifikasi</h6>
                    <p>Data pendaftaran akan diperiksa oleh pihak sekolah.</p>
                </div>
            </div>

            <div class="col-6 col-lg reveal">
                <div class="step-card">
                    <div class="step-number">5</div>
                    <h6>Pengumuman</h6>
                    <p>Lihat hasil seleksi melalui website pendaftaran.</p>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- CTA PENDAFTARAN -->
<section class="section-padding" id="daftar">
    <div class="container reveal">

        <div class="cta-box">
            <div class="row align-items-center">

                <div class="col-lg-8">
                    <span class="cta-badge">
                        <i class="bi bi-calendar-check me-1"></i>
                        <?= $tahunAjaran ?>
                    </span>

                    <h2>Siap Memulai Perjalananmu?</h2>

                    <p>
                        Jangan lewatkan kesempatan untuk bergabung dan berkembang
                        bersama kami. Pendaftaran siswa baru telah dibuka!
                    </p>
                </div>

                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <a href="daftarsekarang.php" class="btn btn-white">
                        Mulai Pendaftaran
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>

            </div>
        </div>

    </div>
</section>


<!-- FAQ -->
<section class="section-padding faq-section" id="faq">
    <div class="container">

        <div class="row align-items-start">

            <div class="col-lg-5 reveal mb-4">
                <div class="section-label">FAQ</div>

                <h2 class="section-title">
                    Pertanyaan yang Sering Ditanyakan
                </h2>

                <p class="section-description mt-3">
                    Temukan jawaban dari pertanyaan seputar proses pendaftaran siswa baru.
                </p>
            </div>

            <div class="col-lg-7 reveal">

                <div class="accordion" id="faqAccordion">

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faq0">
                                Bagaimana cara mendaftar sebagai siswa baru?
                            </button>
                        </h2>
                        <div id="faq0" class="accordion-collapse collapse show"
                             data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Klik tombol Daftar Sekarang, buat akun, lalu lengkapi formulir pendaftaran dan dokumen yang diperlukan.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faq1">
                                Apakah pendaftaran bisa dilakukan secara online?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse"
                             data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Ya, proses pendaftaran dapat dilakukan secara online melalui website PPDB ini.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faq2">
                                Apa saja program keahlian yang tersedia?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse"
                             data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Sekolah menyediakan program RPL, TKJ, DKV, dan Teknik Elektronika.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faq3">
                                Bagaimana cara mengetahui hasil seleksi?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse"
                             data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Informasi hasil seleksi akan disampaikan melalui akun pendaftaran dan pengumuman resmi sekolah.
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
</section>


<!-- FOOTER -->
<footer>
    <div class="container">

        <div class="row g-4">

            <div class="col-lg-5">

                <a class="footer-brand d-flex align-items-center gap-2 mb-3" href="#">
                    <div class="brand-icon">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>

                    <?= $namaSekolah ?>
                </a>

                <p>
                    Platform informasi dan pendaftaran siswa baru.
                    Bersama membangun masa depan melalui pendidikan berkualitas.
                </p>

                <div class="social-links mt-3">
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-youtube"></i></a>
                </div>

            </div>

            <div class="col-6 col-lg-3">
                <h6>Menu</h6>
                <p><a href="#">Home</a></p>
                <p><a href="#jurusan">Program Keahlian</a></p>
                <p><a href="#alur">Alur Pendaftaran</a></p>
                <p><a href="#faq">FAQ</a></p>
            </div>

            <div class="col-6 col-lg-4">
                <h6>Kontak</h6>
                <p><i class="bi bi-geo-alt me-2"></i>Alamat sekolah</p>
                <p><i class="bi bi-envelope me-2"></i>info@nexus-school.sch.id</p>
                <p><i class="bi bi-telephone me-2"></i>08xx-xxxx-xxxx</p>
            </div>

        </div>

        <hr class="footer-line">

        <div class="footer-bottom">
            <p>&copy; <?= date("Y") ?> <?= $namaSekolah ?>. All rights reserved.</p>
            <p>Student Admission System</p>
        </div>

    </div>
</footer>


<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- JavaScript buatan sendiri -->
<script src="script.js"></script>

</body>
</html>