<?php
$namaSekolah = "NEXUS SCHOOL";
$tahunAjaran = "2027 / 2028";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi PPDB - <?= $namaSekolah ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top" id="navbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <div class="brand-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <div>
                <span><?= $namaSekolah ?></span>
                <div class="brand-subtitle">STUDENT ADMISSION</div>
            </div>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <i class="bi bi-list fs-2"></i>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#jurusan">Program</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#alur">Alur Pendaftaran</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#faq">FAQ</a></li>
            </ul>

            <div class="d-flex gap-2 mt-3 mt-lg-0">
                <a href="informasi.php" class="btn btn-outline-main">Informasi</a>
                <a href="login.php" class="btn btn-main">Login <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
</nav>

<!-- HEADER INFORMASI -->
<section class="hero" style="padding-bottom: 30px;">
    <div class="container text-center reveal">
        <div class="hero-badge mx-auto">
            <i class="bi bi-info-circle-fill"></i>
            Informasi PPDB <?= $tahunAjaran ?>
        </div>
        <h1 class="mt-2">Syarat & Berkas <span>Pendaftaran</span></h1>
        <p class="hero-description mx-auto">
            Siapkan dokumen berikut sebelum mengisi formulir pendaftaran siswa baru.
        </p>
    </div>
</section>

<!-- DAFTAR PERSYARATAN & FOTO -->
<section class="section-padding pt-3">
    <div class="container">

       <!-- 1. KK, Akta & Rapor -->
<div class="row align-items-center g-4 mb-5 reveal">
    <div class="col-md-5">
        <img src="images/dokumen-datakeluarga.jpeg"
             alt="Kartu Keluarga, Akta Kelahiran, dan Rapor"
             class="img-fluid rounded-4 shadow-sm w-100"
             style="height: 240px; object-fit: cover;">
    </div>
    <div class="col-md-7">
        <span class="badge bg-primary-subtle text-primary mb-2">Syarat 01</span>
        <h3>Kartu Keluarga, Akta Kelahiran & Rapor</h3>
        <p class="text-muted">
            Digunakan untuk mencocokkan identitas calon siswa, data orang tua/wali, serta nilai akademik semester terakhir. Pastikan tulisan pada dokumen terlihat jelas dan tidak buram.
        </p>
    </div>
</div>

<!-- 2. Ijazah / SKL & Pas Foto -->
<div class="row align-items-center g-4 mb-5 reveal">
    <div class="col-md-5">
        <img src="images/dokumen-kelulusan.jpeg"
             alt="Ijazah atau SKL dan Pas Foto Siswa"
             class="img-fluid rounded-4 shadow-sm w-100"
             style="height: 240px; object-fit: cover;">
    </div>
    <div class="col-md-7">
        <span class="badge bg-primary-subtle text-primary mb-2">Syarat 02</span>
        <h3>Ijazah / SKL & Pas Foto</h3>
        <p class="text-muted">
            Lampirkan Ijazah atau Surat Keterangan Lulus (SKL) serta pas foto terbaru ukuran 3x4 dengan latar belakang rapi sesuai ketentuan sekolah.
        </p>
    </div>
</div>

<!-- 3. Ketentuan Scan & Upload -->
<div class="row align-items-center g-4 mb-5 reveal">
    <div class="col-md-5">
        <img src="images/dokumen-scan.jpeg"
             alt="Ketentuan Scan dan Unggah Berkas"
             class="img-fluid rounded-4 shadow-sm w-100"
             style="height: 240px; object-fit: cover;">
    </div>
    <div class="col-md-7">
        <span class="badge bg-primary-subtle text-primary mb-2">Syarat 03</span>
        <h3>Ketentuan Scan & Unggah Berkas</h3>
        <p class="text-muted">
            Scan atau foto seluruh berkas secara lurus, terang, dan tidak terpotong. Simpan dalam format PDF atau JPG agar mudah diunggah saat pendaftaran.
        </p>
    </div>
</div>

        <!-- CTA PENDAFTARAN -->
        <div class="cta-box reveal">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2>Sudah Menyiapkan Berkasnya?</h2>
                    <p class="mb-0">Lanjutkan ke halaman pendaftaran untuk mengisi data diri dan mengunggah berkas.</p>
                </div>
                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                    <a href="daftarsekarang.php" class="btn btn-white">
                        Daftar Sekarang <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="container">
        <div class="footer-bottom">
            <p>&copy; <?= date("Y") ?> <?= $namaSekolah ?>. All rights reserved.</p>
            <p>Student Admission System</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>