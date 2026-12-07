<?php
require __DIR__ . '/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // (intentionally vulnerable to SQL injection underneath - see TESTING_GUIDE.md)
    $pdo = get_db();
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $stmt = $pdo->query($query);
    $user = $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : false;

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Username atau password tidak sesuai. Silakan coba lagi.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Petugas - SIDUK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary">
    <div class="container"><a class="navbar-brand" href="index.php">🏛️ SIDUK Kota Fiktif</a></div>
</nav>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card p-4 shadow-sm">
                <h4 class="mb-3">Login Petugas Dinas Kependudukan</h4>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Username / NIP</label>
                        <input type="text" name="username" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kata Sandi</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <button class="btn btn-primary w-100">Masuk</button>
                </form>
                <p class="mt-3 text-center"><a href="index.php">⬅ Kembali ke Beranda</a></p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
