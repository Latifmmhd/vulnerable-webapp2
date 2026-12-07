<?php require __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>SIDUK - Sistem Informasi Data Kependudukan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">🏛️ SIDUK Kota Fiktif</a>
        <div>
            <a href="index.php" class="btn btn-sm btn-light me-2">Beranda</a>
            <a href="search.php" class="btn btn-sm btn-light me-2">Cek Data Warga</a>
            <a href="comment.php" class="btn btn-sm btn-light me-2">Pengaduan Masyarakat</a>
            <a href="login.php" class="btn btn-sm btn-outline-light">Login Petugas</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="p-4 mb-4 bg-white rounded shadow-sm">
        <h2>Selamat Datang di SIDUK</h2>
        <p class="lead">Sistem Informasi Data Kependudukan Digital Kota Fiktif — layanan pengecekan
        data kependudukan dan pengaduan masyarakat secara daring.</p>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card p-3 h-100">
                <h5>🔎 Cek Data Warga</h5>
                <p>Cari data warga terdaftar berdasarkan nama lengkap.</p>
                <a href="search.php" class="btn btn-primary mt-auto">Mulai Pencarian</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 h-100">
                <h5>📢 Pengaduan Masyarakat</h5>
                <p>Sampaikan keluhan atau saran terkait pelayanan kependudukan.</p>
                <a href="comment.php" class="btn btn-primary mt-auto">Ajukan Pengaduan</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 h-100">
                <h5>👤 Portal Petugas</h5>
                <p>Login khusus petugas Dinas Kependudukan untuk akses data lengkap.</p>
                <a href="login.php" class="btn btn-primary mt-auto">Login</a>
            </div>
        </div>
    </div>

    <div class="mt-4 p-3 bg-white rounded shadow-sm">
        <h6>Pengumuman</h6>
        <ul>
            <li>Layanan pengecekan data warga tersedia 24 jam.</li>
            <li>Untuk kendala teknis, hubungi petugas Dinas Kependudukan setempat.</li>
            <li>Sistem sedang dalam tahap pengembangan — beberapa fitur mungkin belum optimal.</li>
        </ul>
    </div>
</div>

<footer class="text-center text-muted mt-5 mb-3">
    <small>&copy; 2026 Dinas Kependudukan Kota Fiktif — SIDUK v1.0</small>
</footer>
</body>
</html>
