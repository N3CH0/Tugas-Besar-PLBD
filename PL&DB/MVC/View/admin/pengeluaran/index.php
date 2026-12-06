<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Data Pengeluaran - Admin</title>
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
                        <h1><i class="fa-solid fa-receipt"></i> Data Pengeluaran</h1>
                        <p>Catatan semua pengeluaran operasional toko</p>
                    </div>
                    <a href="index.php?page=pengeluaran&aksi=tambah" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Catat Pengeluaran</a>
                </div>
                <?php $status = $_GET['status'] ?? ''; ?>
                <?php if ($status === 'tambah_sukses'): ?>
                    <div class="alert-toast success"><i class="fa-solid fa-circle-check"></i> Pengeluaran berhasil dicatat!</div>
                <?php elseif ($status === 'edit_sukses'): ?>
                    <div class="alert-toast success"><i class="fa-solid fa-circle-check"></i> Pengeluaran berhasil diubah!</div>
                <?php elseif ($status === 'hapus_sukses'): ?>
                    <div class="alert-toast info"><i class="fa-solid fa-trash-can"></i> Pengeluaran berhasil dihapus!</div>
                <?php endif; ?>
                <?php
                $totalNominal = array_sum(array_map(
                    static fn(array $item): float => (float) ($item['nominal'] ?? 0),
                    $dataPengeluaran
                ));
                ?>
                <div class="card">
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th class="number-col">No</th>
                                    <th>Tanggal</th>
                                    <th>Keterangan</th>
                                    <th>Pencatat</th>
                                    <th>Nominal</th>
                                    <th class="action-col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($dataPengeluaran): ?>
                                    <?php foreach ($dataPengeluaran as $i => $p): ?>
                                        <tr>
                                            <td class="number-col"><?= $i + 1 ?></td>
                                            <td><?= date('d M Y', strtotime($p['tanggal'])) ?></td>
                                            <td><strong><?= htmlspecialchars($p['keterangan']) ?></strong></td>
                                            <td><?= htmlspecialchars($p['pencatat'] ?? 'Admin') ?></td>
                                            <td><strong>Rp <?= number_format((float) $p['nominal'], 0, ',', '.') ?></strong></td>
                                            <td class="action-col">
                                                <a href="index.php?page=pengeluaran&aksi=edit&id=<?= (int) $p['id_pengeluaran'] ?>" class="btn btn-warning btn-sm" title="Edit">
                                                    <i class="fa-solid fa-pen"></i>
                                                </a>
                                                <a href="index.php?page=pengeluaran&aksi=hapus&id=<?= (int) $p['id_pengeluaran'] ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin hapus pengeluaran ini?')">
                                                    <i class="fa-solid fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6">
                                            <div class="empty-state">
                                                <i class="fa-regular fa-folder-open"></i>
                                                <h2>Belum ada catatan pengeluaran</h2>
                                                <p>Klik Catat Pengeluaran untuk menambahkan.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="table-footer">
                        <span>Total: <strong><?= count($dataPengeluaran) ?></strong> catatan</span>
                        <span>Total Pengeluaran: <strong>Rp <?= number_format($totalNominal, 0, ',', '.') ?></strong></span>
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>
