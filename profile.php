<?php
require __DIR__ . '/config.php';

// (intentionally no ownership/auth check here - IDOR - see TESTING_GUIDE.md)
$id = $_GET['id'] ?? '1';

$pdo = get_db();
$stmt = $pdo->prepare("SELECT identities.*, users.username FROM identities JOIN users ON users.id = identities.user_id WHERE identities.id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detail Data Warga - SIDUK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary">
    <div class="container"><a class="navbar-brand" href="index.php">🏛️ SIDUK Kota Fiktif</a></div>
</nav>
<div class="container mt-4">
    <div class="bg-white p-4 rounded shadow-sm" style="max-width:600px">
        <h4>Detail Data Warga</h4>
        <?php if ($row): ?>
            <table class="table">
                <tr><th style="width:180px">NIK</th><td><?php echo $row['nik']; ?></td></tr>
                <tr><th>Nama Lengkap</th><td><?php echo $row['nama']; ?></td></tr>
                <tr><th>Tempat/Tgl Lahir</th><td><?php echo $row['tempat_lahir']; ?>, <?php echo $row['tanggal_lahir']; ?></td></tr>
                <tr><th>Alamat</th><td><?php echo $row['alamat']; ?></td></tr>
                <tr><th>Golongan Darah</th><td><?php echo $row['golongan_darah']; ?></td></tr>
                <tr><th>Akun Terdaftar</th><td><?php echo $row['username']; ?></td></tr>
            </table>
            <small class="text-muted"><?php echo $row['status_dummy']; ?></small>
        <?php else: ?>
            <div class="alert alert-warning">Data dengan ID tersebut tidak ditemukan.</div>
        <?php endif; ?>
    </div>
    <p class="mt-3"><a href="search.php">⬅ Kembali ke Pencarian</a></p>
</div>
</body>
</html>
