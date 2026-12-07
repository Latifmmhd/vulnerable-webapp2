<?php
require __DIR__ . '/config.php';

$pdo = get_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $author = $_POST['author'] ?? 'Anonim';
    $message = $_POST['message'] ?? '';
    // (stored content rendered without escaping on purpose - stored XSS - see TESTING_GUIDE.md)
    $stmt = $pdo->prepare("INSERT INTO comments (author, message, created_at) VALUES (?,?,datetime('now'))");
    $stmt->execute([$author, $message]);
    header('Location: comment.php');
    exit;
}

$rows = $pdo->query("SELECT * FROM comments ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pengaduan Masyarakat - SIDUK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary">
    <div class="container"><a class="navbar-brand" href="index.php">🏛️ SIDUK Kota Fiktif</a></div>
</nav>
<div class="container mt-4">
    <div class="bg-white p-4 rounded shadow-sm mb-3">
        <h4>Pengaduan Masyarakat</h4>
        <p class="text-muted">Sampaikan keluhan, saran, atau pertanyaan seputar layanan kependudukan.
        Pengaduan yang masuk akan ditinjau oleh petugas.</p>
        <form method="POST">
            <div class="mb-2">
                <label class="form-label">Nama</label>
                <input type="text" name="author" class="form-control">
            </div>
            <div class="mb-2">
                <label class="form-label">Isi Pengaduan</label>
                <textarea name="message" class="form-control" rows="3"></textarea>
            </div>
            <button class="btn btn-primary">Kirim Pengaduan</button>
        </form>
    </div>

    <h6>Pengaduan Terkini</h6>
    <?php foreach ($rows as $r): ?>
        <div class="card p-2 mb-2">
            <b><?php echo $r['author']; ?></b> <small class="text-muted"><?php echo $r['created_at']; ?></small>
            <div><?php echo $r['message']; ?></div>
        </div>
    <?php endforeach; ?>
    <p class="mt-3"><a href="index.php">⬅ Kembali ke Beranda</a></p>
</div>
</body>
</html>
