DROP DATABASE IF EXISTS db_toko_ikan;

CREATE DATABASE db_toko_ikan CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE db_toko_ikan;

-- Login Admin + Karyawan
CREATE TABLE pengguna (
    id_pengguna INT AUTO_INCREMENT,
    nama VARCHAR(50) NOT NULL,
    username VARCHAR(30) NOT NULL,
    password VARCHAR(255) NOT NULL,
    peran ENUM('pemilik', 'karyawan') NOT NULL DEFAULT 'karyawan',
    CONSTRAINT pk_pengguna PRIMARY KEY (id_pengguna),
    CONSTRAINT uq_pengguna_username UNIQUE (username)
) ENGINE = InnoDB;

-- Kategori
CREATE TABLE kategori (
    id_kategori INT AUTO_INCREMENT,
    nama_kategori VARCHAR(30) NOT NULL,
    CONSTRAINT pk_kategori PRIMARY KEY (id_kategori),
    CONSTRAINT uq_kategori_nama UNIQUE (nama_kategori)
) ENGINE = InnoDB;

-- Barang
CREATE TABLE barang (
    id_barang INT AUTO_INCREMENT,
    id_kategori INT NOT NULL,
    nama_barang VARCHAR(50) NOT NULL,
    harga_jual DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    stok INT NOT NULL DEFAULT 0,
    stok_minimum INT NOT NULL DEFAULT 0,
    CONSTRAINT pk_barang PRIMARY KEY (id_barang),
    CONSTRAINT uq_barang_nama UNIQUE (nama_barang),
    CONSTRAINT fk_barang_kategori FOREIGN KEY (id_kategori) REFERENCES kategori (id_kategori) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_barang_harga CHECK (harga_jual >= 0),
    CONSTRAINT chk_barang_stok CHECK (stok >= 0),
    CONSTRAINT chk_barang_stok_min CHECK (stok_minimum >= 0)
) ENGINE = InnoDB;

-- Penjualan
CREATE TABLE penjualan (
    id_penjualan INT AUTO_INCREMENT,
    id_pengguna INT NOT NULL,
    tanggal DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    metode_bayar ENUM('tunai', 'transfer', 'qris') NOT NULL DEFAULT 'tunai',
    total DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    CONSTRAINT pk_penjualan PRIMARY KEY (id_penjualan),
    CONSTRAINT fk_penjualan_pengguna FOREIGN KEY (id_pengguna) REFERENCES pengguna (id_pengguna) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_penjualan_total CHECK (total >= 0),
    INDEX idx_penjualan_tanggal (tanggal)
) ENGINE = InnoDB;

-- Detail Penjualan
CREATE TABLE detail_penjualan (
    id_penjualan INT NOT NULL,
    id_barang INT NOT NULL,
    jumlah INT NOT NULL,
    harga_satuan DECIMAL(12, 2) NOT NULL,
    subtotal DECIMAL(12, 2) NOT NULL,
    CONSTRAINT pk_detail_penjualan PRIMARY KEY (id_penjualan, id_barang),
    CONSTRAINT fk_dp_penjualan FOREIGN KEY (id_penjualan) REFERENCES penjualan (id_penjualan) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_dp_barang FOREIGN KEY (id_barang) REFERENCES barang (id_barang) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_dp_jumlah CHECK (jumlah > 0),
    CONSTRAINT chk_dp_harga CHECK (harga_satuan >= 0),
    CONSTRAINT chk_dp_subtotal CHECK (
        subtotal = jumlah * harga_satuan
    )
) ENGINE = InnoDB;

-- DATA AWAL JAKI (IGNORE)
-- Pengguna
INSERT INTO
    pengguna (
        nama,
        username,
        password,
        peran
    )
VALUES (
        'Azhar Maulani',
        'pemilik',
        'pemilik',
        'pemilik'
    ),
    (
        'Karyawan Toko',
        'karyawan',
        'karyawan',
        'karyawan'
    );

-- Kategori
INSERT INTO
    kategori (nama_kategori)
VALUES ('ikan'),
    ('pakan'),
    ('perlengkapan'),
    ('aksesoris'),
    ('obat');

-- Barang
INSERT INTO
    barang (
        id_kategori,
        nama_barang,
        harga_jual,
        stok,
        stok_minimum
    )
VALUES (1, 1, 'Moley', 20000.00, 23, 5),
(2, 1, 'Cupang', 25000.00, 19, 5),
(3, 1, 'Koki Panda', 30000.00, 10, 3),
(4, 1, 'Koi', 20000.00, 7, 3),
(5, 2, 'Pakan Ikan', 3000.00, 42, 10),
(6, 3, 'Lampu Aquarium', 40000.00, 4, 2),
(7, 3, 'Pompa Aquarium', 65000.00, 2, 1),
(8, 5, 'Obat Ikan', 14000.00, 12, 3),
(9, 4, 'Batu Hias', 14000.00, 19, 5),
(10, 1, 'Seluang', 10000.00, 5, 2),
(11, 3, 'Serok', 10000.00, 3, 1),
(12, 1, 'Channa', 50000.00, 14, 2),
(13, 1, 'Peacock Bass', 200000.00, 4, 1),
(14, 3, 'Busa', 10000.00, 19, 3),
(15, 1, 'Ikan Mas', 65000.00, 8, 2);

-- Penjualan
INSERT INTO
    penjualan (
        id_pengguna,
        tanggal,
        metode_bayar,
        total
    )
VALUES (
        2,
        '2026-10-12',
        'tunai',
        10000
    ),
    (
        2,
        '2026-10-12',
        'tunai',
        40000
    ),
    (
        2,
        '2026-10-12',
        'tunai',
        65000
    ),
    (
        2,
        '2026-10-12',
        'transfer',
        28000
    );

-- Detail Penjualan
INSERT INTO
    detail_penjualan (
        id_penjualan,
        id_barang,
        jumlah,
        harga_satuan,
        subtotal
    )
VALUES (1, 11, 1, 10000.00, 10000.00),
(2, 10, 2, 10000.00, 20000.00),
(3, 1, 1, 20000.00, 20000.00),
(4, 1, 1, 20000.00, 20000.00),
(5, 12, 1, 50000.00, 50000.00),
(6, 10, 1, 10000.00, 10000.00),
(7, 5, 4, 3000.00, 12000.00),
(8, 4, 1, 20000.00, 20000.00),
(9, 9, 1, 14000.00, 14000.00),
(10, 1, 1, 20000.00, 20000.00),
(11, 14, 1, 10000.00, 10000.00),
(12, 5, 3, 3000.00, 9000.00),
(13, 10, 1, 10000.00, 10000.00),
(14, 13, 1, 200000.00, 200000.00),
(15, 10, 3, 10000.00, 30000.00),
(16, 11, 1, 10000.00, 10000.00),
(17, 14, 1, 10000.00, 10000.00),
(18, 12, 1, 50000.00, 50000.00),
(19, 10, 1, 10000.00, 10000.00),
(20, 1, 1, 20000.00, 20000.00),
(21, 15, 1, 65000.00, 65000.00),
(22, 14, 1, 10000.00, 10000.00);

-- Ringkasan penjualan per hari & metode bayar
SELECT
    DATE(tanggal) AS tanggal,
    metode_bayar,
    COUNT(*) AS jumlah_transaksi,
    SUM(total) AS total_pemasukan
FROM penjualan
GROUP BY
    DATE(tanggal),
    metode_bayar
ORDER BY tanggal, metode_bayar;

-- Cek status stok
SELECT
    nama_barang,
    stok,
    stok_minimum,
    CASE
        WHEN stok <= stok_minimum THEN 'MENIPIS'
        ELSE 'AMAN'
    END AS status_stok
FROM barang
ORDER BY (stok - stok_minimum), nama_barang;

-- Barang terlaris
SELECT
    b.nama_barang,
    SUM(dp.jumlah) AS total_terjual,
    SUM(dp.subtotal) AS total_nilai
FROM
    detail_penjualan dp
    JOIN barang b ON b.id_barang = dp.id_barang
    JOIN kategori k ON k.id_kategori = b.id_kategori
WHERE
    k.nama_kategori = 'ikan'
GROUP BY
    b.id_barang,
    b.nama_barang
ORDER BY total_terjual DESC, b.nama_barang;

-- Rincian transaksi penjualan
SELECT p.id_penjualan, p.tanggal, u.nama AS pencatat, b.nama_barang, dp.jumlah, dp.harga_satuan, dp.subtotal, p.metode_bayar
FROM
    penjualan p
    JOIN pengguna u ON u.id_pengguna = p.id_pengguna
    JOIN detail_penjualan dp ON dp.id_penjualan = p.id_penjualan
    JOIN barang b ON b.id_barang = dp.id_barang
ORDER BY p.id_penjualan, b.nama_barang;
