<?php
require __DIR__ . '/config.php';
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Petugas - SIDUK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary">
    <div class="container"><a class="navbar-brand" href="index.php">🏛️ SIDUK Kota Fiktif</a></div>
</nav>
<div class="container mt-4">
    <div class="bg-white p-4 rounded shadow-sm">
        <h4>Dashboard Petugas</h4>
        <p>Selamat datang, <b><?php echo $_SESSION['username']; ?></b> (Role: <?php echo $_SESSION['role']; ?>)</p>
        <p>Silakan gunakan menu <a href="search.php">Cek Data Warga</a> untuk mengakses data kependudukan.</p>
        <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
    </div>
</div>
</body>
</html>
