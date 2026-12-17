CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    role ENUM('admin', 'pelanggan') DEFAULT 'pelanggan'
);

CREATE TABLE unit (
    id_unit INT AUTO_INCREMENT PRIMARY KEY,
    kode_unit VARCHAR(20) NOT NULL UNIQUE,
    nama_unit VARCHAR(100) NOT NULL,
    kategori ENUM('Kamera', 'Lensa', 'Lighting', 'Audio', 'Aksesoris') NOT NULL,
    spesifikasi TEXT,
    harga_per_hari INT NOT NULL,
    foto VARCHAR(255) DEFAULT 'default.jpg',
    status ENUM('Tersedia', 'Maintenance') DEFAULT 'Tersedia'
);

CREATE TABLE transaksi (
    id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
    kode_booking VARCHAR(30) NOT NULL UNIQUE,
    id_user INT NOT NULL,
    id_unit INT NOT NULL,
    tgl_mulai DATE NOT NULL,
    tgl_selesai DATE NOT NULL,
    total_hari INT NOT NULL,
    total_biaya INT NOT NULL,
    status_sewa ENUM('Menunggu Konfirmasi', 'Disetujui', 'Sedang Disewa', 'Selesai', 'Dibatalkan') DEFAULT 'Menunggu Konfirmasi',
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_unit) REFERENCES unit(id_unit) ON DELETE CASCADE
);

CREATE TABLE blokir_jadwal (
    id_blokir INT AUTO_INCREMENT PRIMARY KEY,
    id_unit INT NOT NULL,
    tgl_mulai DATE NOT NULL,
    tgl_selesai DATE NOT NULL,
    keterangan VARCHAR(255) NOT NULL,
    FOREIGN KEY (id_unit) REFERENCES unit(id_unit) ON DELETE CASCADE
);

INSERT INTO users (nama, email, password, no_hp, role) VALUES
('Admin SIRENKA', 'admin@sirenka.com', 'admin123', '081234567890', 'admin'),
('Dewangga Putra', 'dewangga@mhs.uinsaizu.ac.id', '123456', '085712345678', 'pelanggan');

INSERT INTO unit (kode_unit, nama_unit, kategori, spesifikasi, harga_per_hari, status) VALUES
('CAM-01', 'Sony A7 III Body Only', 'Kamera', 'Full Frame 24.2MP, 4K Video, 2 Baterai + Charger', 250000, 'Tersedia'),
('LNS-01', 'Sigma 24-70mm f/2.8 DG DN Art', 'Lensa', 'E-Mount, Bukaan f/2.8 Konstan, Include Lens Hood & UV Filter', 150000, 'Tersedia');