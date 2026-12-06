<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Dashboard - Admin Toko Ikan Hias</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link rel="stylesheet" href="View/style.css?v=<?= filemtime(__DIR__ . '/../../style.css') ?>">
    </head>
    <body>
        <div class="admin-layout">
            <?php require __DIR__ . '/../../templates/sidebar.php'; ?>

            <main class="admin-main">
                <div class="page-header">
                    <div>
                        <h1>Dashboard</h1>
                        <p>Selamat datang, <?= htmlspecialchars($_SESSION['user_nama']) ?>!</p>
                    </div>
                </div>

                <div class="filter-bar">
                    <div class="preset-group">
                        <?php
                        $presets = [
                            'semua' => 'Semua',
                            'hari_ini' => 'Hari Ini',
                        ];
                        foreach ($presets as $key => $label):
                        ?>
                            <a href="index.php?page=dashboard&preset=<?= $key ?>" class="preset-btn <?= $preset === $key ? 'active' : '' ?>"><?= $label ?></a>
                        <?php endforeach; ?>
                    </div>
                    <form action="index.php" method="get" class="date-range-form" onsubmit="return validasiRentangTanggal()">
                        <input type="hidden" name="page" value="dashboard">
                        <input type="hidden" name="preset" value="custom">
                        <input type="date" id="dari" name="dari" class="date-input" value="<?= htmlspecialchars($dari) ?>" title="Dari tanggal">
                        <span class="date-sep">s/d</span>
                        <input type="date" id="sampai" name="sampai" class="date-input" value="<?= htmlspecialchars($sampai) ?>" title="Sampai tanggal">
                        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i> Terapkan</button>
                    </form>
                </div>

                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon blue"><i class="fa-solid fa-box"></i></div>
                        <div class="stat-info">
                            <div class="stat-num"><?= $totalBarang ?></div>
                            <div class="stat-label">Total Barang</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon green"><i class="fa-solid fa-cash-register"></i></div>
                        <div class="stat-info">
                            <div class="stat-num"><?= $jumlahTransaksi ?></div>
                            <div class="stat-label">Total Transaksi (<?= htmlspecialchars($labelPeriode) ?>)</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon amber"><i class="fa-solid fa-coins"></i></div>
                        <div class="stat-info">
                            <div class="stat-num">Rp <?= number_format($totalPenjualan, 0, ',', '.') ?></div>
                            <div class="stat-label">Total Penjualan (<?= htmlspecialchars($labelPeriode) ?>)</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon red"><i class="fa-solid fa-receipt"></i></div>
                        <div class="stat-info">
                            <div class="stat-num">Rp <?= number_format($totalPengeluaran, 0, ',', '.') ?></div>
                            <div class="stat-label">Pengeluaran (<?= htmlspecialchars($labelPeriode) ?>)</div>
                        </div>
                    </div>
                    <?php
                    $isRugi = $labaRugi < 0;
                    $teksLabaRugi = ($isRugi ? '-Rp ' : 'Rp ') . number_format(abs($labaRugi), 0, ',', '.');
                    $judulLabaRugi = $isRugi ? 'Rugi' : ($labaRugi > 0 ? 'Laba' : 'Laba / Rugi');
                    $kelasIkonLabaRugi = $isRugi ? 'red' : ($labaRugi > 0 ? 'green' : 'blue');
                    $kelasAngkaLabaRugi = $isRugi ? 'text-danger' : ($labaRugi > 0 ? 'text-success' : '');
                    ?>
                    <div class="stat-card">
                        <div class="stat-icon <?= $kelasIkonLabaRugi ?>">
                            <i class="fa-solid <?= $isRugi ? 'fa-arrow-trend-down' : 'fa-arrow-trend-up' ?>"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-num <?= $kelasAngkaLabaRugi ?>"><?= $teksLabaRugi ?></div>
                            <div class="stat-label"><?= $judulLabaRugi ?> (<?= htmlspecialchars($labelPeriode) ?>)</div>
                        </div>
                    </div>
                </div>

                <div class="card" style="margin-bottom: 24px;">
                    <div class="card-header">
                        <h2><i class="fa-solid fa-triangle-exclamation" style="color: var(--danger);"></i> Peringatan Stok Menipis</h2>
                    </div>
                    <div class="table-container">
                        <table>
                            <thead><tr><th>Barang</th><th>Kategori</th><th>Stok</th><th>Minimum</th><th>Status</th></tr></thead>
                            <tbody>
                                <?php foreach ($stokMenipis as $s): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($s['nama_barang']) ?></strong></td>
                                        <td><span class="badge badge-teal"><?= htmlspecialchars($s['nama_kategori']) ?></span></td>
                                        <td><?= $s['stok'] ?></td>
                                        <td><?= $s['stok_minimum'] ?></td>
                                        <td><span class="badge badge-red">MENIPIS</span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2><i class="fa-solid fa-clock-rotate-left"></i> Penjualan Terbaru</h2>
                        <a href="index.php?page=penjualan" class="btn btn-primary btn-sm">Lihat Semua</a>
                    </div>
                    <div class="table-container">
                        <table>
                            <thead><tr><th class="number-col">ID</th><th>Tanggal</th><th>Pencatat</th><th>Metode</th><th>Total</th></tr></thead>
                            <tbody>
                                <?php if (empty($penjualanTerbaru)): ?>
                                    <tr>
                                        <td colspan="5">
                                            <div class="empty-state"><p>Belum ada transaksi</p></div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($penjualanTerbaru as $p): ?>
                                        <tr>
                                            <td class="number-col">#<?= $p['id_penjualan'] ?></td>
                                            <td><?= date('d M Y H:i', strtotime($p['tanggal'])) ?></td>
                                            <td><?= htmlspecialchars($p['pencatat']) ?></td>
                                            <td><span class="badge badge-blue"><?= strtoupper($p['metode_bayar']) ?></span></td>
                                            <td><strong>Rp <?= number_format($p['total'], 0, ',', '.') ?></strong></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
        <script>
            function validasiRentangTanggal() {
                const dari = document.getElementById('dari').value;
                const sampai = document.getElementById('sampai').value;
                if (!dari && !sampai) {
                    alert('Silakan pilih minimal satu tanggal (Dari atau Sampai).');
                    return false;
                }
                if (dari && sampai && dari > sampai) {
                    alert('Tanggal "Dari" tidak boleh lebih besar dari tanggal "Sampai"!');
                    return false;
                }
                return true;
            }
        </script>
    </body>
</html>

