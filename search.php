<?php
require __DIR__ . '/config.php';

$q = $_GET['q'] ?? '';
$results = [];
$error = '';

if ($q !== '') {
    // (intentionally vulnerable to SQLi/XSS underneath - see TESTING_GUIDE.md)
    $pdo = get_db();
    try {
        $query = "SELECT id, nama, nik, tempat_lahir FROM identities WHERE nama LIKE '%$q%'";
        $stmt = $pdo->query($query);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cek Data Warga - SIDUK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary">
    <div class="container"><a class="navbar-brand" href="index.php">🏛️ SIDUK Kota Fiktif</a></div>
</nav>
<div class="container mt-4">
    <div class="bg-white p-4 rounded shadow-sm">
        <h4>Cek Data Warga</h4>
        <p class="text-muted">Masukkan nama lengkap warga untuk melihat data yang terdaftar di sistem.</p>
        <form method="GET" class="d-flex gap-2 mb-3" style="max-width:500px">
            <input type="text" name="q" class="form-control" value="<?php echo $q; ?>" placeholder="Contoh: Budi">
            <button class="btn btn-primary">Cari</button>
        </form>

        <?php if ($q !== ''): ?>
            <p>Menampilkan hasil untuk: <b><?php echo $q; ?></b></p>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-secondary"><small><?php echo $error; ?></small></div>
        <?php endif; ?>

        <?php if ($q !== '' && empty($results) && !$error): ?>
            <div class="alert alert-light border">Data tidak ditemukan.</div>
        <?php endif; ?>

        <?php if (!empty($results)): ?>
        <table class="table table-bordered">
            <tr><th>ID</th><th>Nama</th><th>NIK</th><th>Tempat Lahir</th><th></th></tr>
            <?php foreach ($results as $r): ?>
            <tr>
                <td><?php echo $r['id']; ?></td>
                <td><?php echo $r['nama']; ?></td>
                <td><?php echo $r['nik']; ?></td>
                <td><?php echo $r['tempat_lahir']; ?></td>
                <td><a href="profile.php?id=<?php echo (int)$r['id']; ?>" class="btn btn-sm btn-outline-primary">Detail</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
    <p class="mt-3"><a href="index.php">⬅ Kembali ke Beranda</a></p>
</div>
</body>
</html>
