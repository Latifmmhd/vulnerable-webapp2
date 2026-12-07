<?php
/**
 * ============================================================
 *  init_db.php — run this ONCE (via browser or CLI: php init_db.php)
 *  to create the SQLite database with dummy/fictional data.
 *
 *  ALL DATA BELOW IS 100% FICTIONAL, GENERATED FOR TESTING ONLY.
 *  Names, NIK numbers and addresses do NOT correspond to any real
 *  person. Do not use this data for anything other than security
 *  testing on a system you own / are authorized to test.
 * ============================================================
 */

require __DIR__ . '/config.php';

if (!is_dir(__DIR__ . '/data')) {
    mkdir(__DIR__ . '/data', 0777, true);
}

$pdo = get_db();

$pdo->exec("DROP TABLE IF EXISTS users");
$pdo->exec("DROP TABLE IF EXISTS identities");
$pdo->exec("DROP TABLE IF EXISTS comments");

$pdo->exec("
CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL,
    password TEXT NOT NULL,   -- plaintext on purpose (insecure storage demo)
    role TEXT NOT NULL DEFAULT 'user'
)");

$pdo->exec("
CREATE TABLE identities (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    nik TEXT NOT NULL,
    nama TEXT NOT NULL,
    tempat_lahir TEXT NOT NULL,
    tanggal_lahir TEXT NOT NULL,
    alamat TEXT NOT NULL,
    golongan_darah TEXT NOT NULL,
    status_dummy TEXT DEFAULT 'DATA FIKTIF - BUKAN ORANG ASLI'
)");

$pdo->exec("
CREATE TABLE comments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    author TEXT NOT NULL,
    message TEXT NOT NULL,
    created_at TEXT NOT NULL
)");

// --- Dummy users (weak/plaintext passwords on purpose) ---
// 20 akun dummy + 1 admin = 21 total. Semua username/password FIKTIF.
$users = [
    ['admin', 'admin123', 'admin'],
    ['budi_dummy1', 'password1', 'user'],
    ['siti_dummy1', 'kuncikita', 'user'],
    ['andi_dummy2', 'qwerty123', 'user'],
    ['rina_dummy2', 'passdummy', 'user'],
    ['agus_dummy3', 'letmein99', 'user'],
    ['dewi_dummy3', 'asalpass', 'user'],
    ['joko_dummy4', 'dummy2024', 'user'],
    ['lestari_dummy4', 'coba1234', 'user'],
    ['rudi_dummy5', 'rahasia123', 'user'],
    ['wulan_dummy5', 'dummy321', 'user'],
    ['hendra_dummy6', 'sandiku01', 'user'],
    ['fitri_dummy6', 'testaja01', 'user'],
    ['dedi_dummy7', 'test1234', 'user'],
    ['yuni_dummy7', 'random99x', 'user'],
    ['bayu_dummy8', 'admin1234', 'user'],
    ['sri_dummy8', 'passlemah', 'user'],
    ['eko_dummy9', 'bebas2024', 'user'],
    ['rahma_dummy9', 'mudahku01', 'user'],
    ['taufik_dummy10', 'gampang99', 'user'],
    ['indah_dummy10', 'simpel123', 'user'],
];
$stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?,?,?)");
foreach ($users as $u) { $stmt->execute($u); }

// --- Dummy KTP-like identities (fully fictional, minimal 20 data) ---
// Format meniru NIK (16 digit) tapi nomor dan data di bawah ini FIKTIF,
// dibuat acak untuk keperluan lab, tidak merujuk siapa pun yang nyata.
$identities = [
    [2, '3200001901900001', 'Budi Dummy Santoso', 'Kota Fiktif', '1990-01-19', 'Jl. Contoh Testing No. 1, Kota Fiktif', 'O'],
    [3, '3200006802950002', 'Siti Dummy Aminah', 'Kota Fiktif', '1995-02-28', 'Jl. Contoh Testing No. 2, Kota Fiktif', 'A'],
    [4, '3200001503880003', 'Andi Dummy Wijaya', 'Kota Fiktif', '1988-03-15', 'Jl. Contoh Testing No. 3, Kota Fiktif', 'A'],
    [5, '3200005004920004', 'Rina Dummy Kartika', 'Kota Fiktif', '1992-04-10', 'Jl. Contoh Testing No. 4, Kota Fiktif', 'B'],
    [6, '3200000505850005', 'Agus Dummy Pratama', 'Kota Fiktif', '1985-05-05', 'Jl. Contoh Testing No. 5, Kota Fiktif', 'B'],
    [7, '3200005908900006', 'Dewi Dummy Permata', 'Kota Fiktif', '1990-08-19', 'Jl. Contoh Testing No. 6, Kota Fiktif', 'AB'],
    [8, '3200002207930007', 'Joko Dummy Nugroho', 'Kota Fiktif', '1993-07-22', 'Jl. Contoh Testing No. 7, Kota Fiktif', 'AB'],
    [9, '3200004310960008', 'Lestari Dummy Utami', 'Kota Fiktif', '1996-10-03', 'Jl. Contoh Testing No. 8, Kota Fiktif', 'O'],
    [10, '3200001109910009', 'Rudi Dummy Saputra', 'Kota Fiktif', '1991-09-11', 'Jl. Contoh Testing No. 9, Kota Fiktif', 'O'],
    [11, '3200006701930010', 'Wulan Dummy Puspita', 'Kota Fiktif', '1993-01-27', 'Jl. Contoh Testing No. 10, Kota Fiktif', 'A'],
    [12, '3200003011870011', 'Hendra Dummy Setiawan', 'Kota Fiktif', '1987-11-30', 'Jl. Contoh Testing No. 11, Kota Fiktif', 'A'],
    [13, '3200004512910012', 'Fitri Dummy Maharani', 'Kota Fiktif', '1991-12-05', 'Jl. Contoh Testing No. 12, Kota Fiktif', 'B'],
    [14, '3200001402940013', 'Dedi Dummy Gunawan', 'Kota Fiktif', '1994-02-14', 'Jl. Contoh Testing No. 13, Kota Fiktif', 'B'],
    [15, '3200006106970014', 'Yuni Dummy Anggraini', 'Kota Fiktif', '1997-06-21', 'Jl. Contoh Testing No. 14, Kota Fiktif', 'AB'],
    [16, '3200000806860015', 'Bayu Dummy Firmansyah', 'Kota Fiktif', '1986-06-08', 'Jl. Contoh Testing No. 15, Kota Fiktif', 'AB'],
    [17, '3200004903940016', 'Sri Dummy Wulandari', 'Kota Fiktif', '1994-03-09', 'Jl. Contoh Testing No. 16, Kota Fiktif', 'O'],
    [18, '3200002512920017', 'Eko Dummy Hidayat', 'Kota Fiktif', '1992-12-25', 'Jl. Contoh Testing No. 17, Kota Fiktif', 'O'],
    [19, '3200005409880018', 'Rahma Dummy Safitri', 'Kota Fiktif', '1988-09-14', 'Jl. Contoh Testing No. 18, Kota Fiktif', 'A'],
    [20, '3200001704890019', 'Taufik Dummy Ramadhan', 'Kota Fiktif', '1989-04-17', 'Jl. Contoh Testing No. 19, Kota Fiktif', 'A'],
    [21, '3200006211900020', 'Indah Dummy Oktaviani', 'Kota Fiktif', '1990-11-22', 'Jl. Contoh Testing No. 20, Kota Fiktif', 'B'],
    [1, '3200009900850005', 'Admin Dummy Tester', 'Kota Fiktif', '1985-05-05', 'Jl. Contoh Testing No. 21, Kota Fiktif', 'O'],
];
$stmt = $pdo->prepare("INSERT INTO identities (user_id, nik, nama, tempat_lahir, tanggal_lahir, alamat, golongan_darah) VALUES (?,?,?,?,?,?,?)");
foreach ($identities as $i) { $stmt->execute($i); }

// --- Sample guestbook comments ---
$pdo->exec("INSERT INTO comments (author, message, created_at) VALUES
    ('Dummy Visitor', 'Halo, ini komentar contoh.', datetime('now'))");

echo "Database initialized with dummy/fictional data at " . DB_PATH . "\n";
echo "You can delete this file (init_db.php) after first run.\n";
