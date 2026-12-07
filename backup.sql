-- ============================================================
-- MISCONFIGURATION: database backup accidentally left in web root.
-- ALL DATA BELOW IS FICTIONAL / DUMMY, generated for lab purposes only.
-- ============================================================
-- Database: app_dummy_lab

CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL,
    password TEXT NOT NULL,
    role TEXT NOT NULL DEFAULT 'user'
);

INSERT INTO users (id, username, password, role) VALUES (1, 'admin', 'admin123', 'admin');
INSERT INTO users (id, username, password, role) VALUES (2, 'budi_dummy1', 'password1', 'user');
INSERT INTO users (id, username, password, role) VALUES (3, 'siti_dummy1', 'kuncikita', 'user');
INSERT INTO users (id, username, password, role) VALUES (4, 'andi_dummy2', 'qwerty123', 'user');
INSERT INTO users (id, username, password, role) VALUES (5, 'rina_dummy2', 'passdummy', 'user');
INSERT INTO users (id, username, password, role) VALUES (6, 'agus_dummy3', 'letmein99', 'user');
INSERT INTO users (id, username, password, role) VALUES (7, 'dewi_dummy3', 'asalpass', 'user');
INSERT INTO users (id, username, password, role) VALUES (8, 'joko_dummy4', 'dummy2024', 'user');
INSERT INTO users (id, username, password, role) VALUES (9, 'lestari_dummy4', 'coba1234', 'user');
INSERT INTO users (id, username, password, role) VALUES (10, 'rudi_dummy5', 'rahasia123', 'user');
INSERT INTO users (id, username, password, role) VALUES (11, 'wulan_dummy5', 'dummy321', 'user');
INSERT INTO users (id, username, password, role) VALUES (12, 'hendra_dummy6', 'sandiku01', 'user');
INSERT INTO users (id, username, password, role) VALUES (13, 'fitri_dummy6', 'testaja01', 'user');
INSERT INTO users (id, username, password, role) VALUES (14, 'dedi_dummy7', 'test1234', 'user');
INSERT INTO users (id, username, password, role) VALUES (15, 'yuni_dummy7', 'random99x', 'user');
INSERT INTO users (id, username, password, role) VALUES (16, 'bayu_dummy8', 'admin1234', 'user');
INSERT INTO users (id, username, password, role) VALUES (17, 'sri_dummy8', 'passlemah', 'user');
INSERT INTO users (id, username, password, role) VALUES (18, 'eko_dummy9', 'bebas2024', 'user');
INSERT INTO users (id, username, password, role) VALUES (19, 'rahma_dummy9', 'mudahku01', 'user');
INSERT INTO users (id, username, password, role) VALUES (20, 'taufik_dummy10', 'gampang99', 'user');
INSERT INTO users (id, username, password, role) VALUES (21, 'indah_dummy10', 'simpel123', 'user');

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
);

INSERT INTO identities VALUES (1, 2, '3200001901900001', 'Budi Dummy Santoso', 'Kota Fiktif', '1990-01-19', 'Jl. Contoh Testing No. 1, Kota Fiktif', 'O', 'DATA FIKTIF - BUKAN ORANG ASLI');
INSERT INTO identities VALUES (2, 3, '3200006802950002', 'Siti Dummy Aminah', 'Kota Fiktif', '1995-02-28', 'Jl. Contoh Testing No. 2, Kota Fiktif', 'A', 'DATA FIKTIF - BUKAN ORANG ASLI');
INSERT INTO identities VALUES (3, 4, '3200001503880003', 'Andi Dummy Wijaya', 'Kota Fiktif', '1988-03-15', 'Jl. Contoh Testing No. 3, Kota Fiktif', 'A', 'DATA FIKTIF - BUKAN ORANG ASLI');
INSERT INTO identities VALUES (4, 5, '3200005004920004', 'Rina Dummy Kartika', 'Kota Fiktif', '1992-04-10', 'Jl. Contoh Testing No. 4, Kota Fiktif', 'B', 'DATA FIKTIF - BUKAN ORANG ASLI');
INSERT INTO identities VALUES (5, 6, '3200000505850005', 'Agus Dummy Pratama', 'Kota Fiktif', '1985-05-05', 'Jl. Contoh Testing No. 5, Kota Fiktif', 'B', 'DATA FIKTIF - BUKAN ORANG ASLI');
INSERT INTO identities VALUES (6, 7, '3200005908900006', 'Dewi Dummy Permata', 'Kota Fiktif', '1990-08-19', 'Jl. Contoh Testing No. 6, Kota Fiktif', 'AB', 'DATA FIKTIF - BUKAN ORANG ASLI');
INSERT INTO identities VALUES (7, 8, '3200002207930007', 'Joko Dummy Nugroho', 'Kota Fiktif', '1993-07-22', 'Jl. Contoh Testing No. 7, Kota Fiktif', 'AB', 'DATA FIKTIF - BUKAN ORANG ASLI');
INSERT INTO identities VALUES (8, 9, '3200004310960008', 'Lestari Dummy Utami', 'Kota Fiktif', '1996-10-03', 'Jl. Contoh Testing No. 8, Kota Fiktif', 'O', 'DATA FIKTIF - BUKAN ORANG ASLI');
INSERT INTO identities VALUES (9, 10, '3200001109910009', 'Rudi Dummy Saputra', 'Kota Fiktif', '1991-09-11', 'Jl. Contoh Testing No. 9, Kota Fiktif', 'O', 'DATA FIKTIF - BUKAN ORANG ASLI');
INSERT INTO identities VALUES (10, 11, '3200006701930010', 'Wulan Dummy Puspita', 'Kota Fiktif', '1993-01-27', 'Jl. Contoh Testing No. 10, Kota Fiktif', 'A', 'DATA FIKTIF - BUKAN ORANG ASLI');
INSERT INTO identities VALUES (11, 12, '3200003011870011', 'Hendra Dummy Setiawan', 'Kota Fiktif', '1987-11-30', 'Jl. Contoh Testing No. 11, Kota Fiktif', 'A', 'DATA FIKTIF - BUKAN ORANG ASLI');
INSERT INTO identities VALUES (12, 13, '3200004512910012', 'Fitri Dummy Maharani', 'Kota Fiktif', '1991-12-05', 'Jl. Contoh Testing No. 12, Kota Fiktif', 'B', 'DATA FIKTIF - BUKAN ORANG ASLI');
INSERT INTO identities VALUES (13, 14, '3200001402940013', 'Dedi Dummy Gunawan', 'Kota Fiktif', '1994-02-14', 'Jl. Contoh Testing No. 13, Kota Fiktif', 'B', 'DATA FIKTIF - BUKAN ORANG ASLI');
INSERT INTO identities VALUES (14, 15, '3200006106970014', 'Yuni Dummy Anggraini', 'Kota Fiktif', '1997-06-21', 'Jl. Contoh Testing No. 14, Kota Fiktif', 'AB', 'DATA FIKTIF - BUKAN ORANG ASLI');
INSERT INTO identities VALUES (15, 16, '3200000806860015', 'Bayu Dummy Firmansyah', 'Kota Fiktif', '1986-06-08', 'Jl. Contoh Testing No. 15, Kota Fiktif', 'AB', 'DATA FIKTIF - BUKAN ORANG ASLI');
INSERT INTO identities VALUES (16, 17, '3200004903940016', 'Sri Dummy Wulandari', 'Kota Fiktif', '1994-03-09', 'Jl. Contoh Testing No. 16, Kota Fiktif', 'O', 'DATA FIKTIF - BUKAN ORANG ASLI');
INSERT INTO identities VALUES (17, 18, '3200002512920017', 'Eko Dummy Hidayat', 'Kota Fiktif', '1992-12-25', 'Jl. Contoh Testing No. 17, Kota Fiktif', 'O', 'DATA FIKTIF - BUKAN ORANG ASLI');
INSERT INTO identities VALUES (18, 19, '3200005409880018', 'Rahma Dummy Safitri', 'Kota Fiktif', '1988-09-14', 'Jl. Contoh Testing No. 18, Kota Fiktif', 'A', 'DATA FIKTIF - BUKAN ORANG ASLI');
INSERT INTO identities VALUES (19, 20, '3200001704890019', 'Taufik Dummy Ramadhan', 'Kota Fiktif', '1989-04-17', 'Jl. Contoh Testing No. 19, Kota Fiktif', 'A', 'DATA FIKTIF - BUKAN ORANG ASLI');
INSERT INTO identities VALUES (20, 21, '3200006211900020', 'Indah Dummy Oktaviani', 'Kota Fiktif', '1990-11-22', 'Jl. Contoh Testing No. 20, Kota Fiktif', 'B', 'DATA FIKTIF - BUKAN ORANG ASLI');
INSERT INTO identities VALUES (21, 1, '3200009900850005', 'Admin Dummy Tester', 'Kota Fiktif', '1985-05-05', 'Jl. Contoh Testing No. 21, Kota Fiktif', 'O', 'DATA FIKTIF - BUKAN ORANG ASLI');

-- Dump completed (fictional data, for authorized security-testing labs only)
