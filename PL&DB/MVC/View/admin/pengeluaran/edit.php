<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Edit Pengeluaran - Admin</title>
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
                        <h1><i class="fa-solid fa-pen"></i> Edit Pengeluaran</h1>
                        <p>Ubah catatan: <?= htmlspecialchars($dataForm['keterangan']) ?></p>
                    </div>
                    <a href="index.php?page=pengeluaran" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
                </div>
                <div class="card">
                    <div class="form-body">
                        <?php if ($pesan): ?>
                            <div class="alert-toast error"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($pesan) ?></div>
                        <?php endif; ?>
                        <form action="index.php?page=pengeluaran&aksi=edit&id=<?= (int) $dataForm['id_pengeluaran'] ?>" method="post" onsubmit="return validasiPengeluaran()">
                            <div class="form-group">
                                <label for="tanggal">Tanggal</label>
                                <div class="input-group">
                                    <i class="fa-solid fa-calendar"></i>
                                    <input type="date" id="tanggal" name="tanggal" class="form-control" value="<?= htmlspecialchars($dataForm['tanggal']) ?>" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="keterangan">Keterangan</label>
                                <div class="input-group">
                                    <i class="fa-solid fa-file-lines"></i>
                                    <input type="text" id="keterangan" name="keterangan" class="form-control" value="<?= htmlspecialchars($dataForm['keterangan']) ?>" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="nominal">Nominal (Rp)</label>
                                <div class="input-group">
                                    <i class="fa-solid fa-money-bill-wave"></i>
                                    <input type="number" id="nominal" name="nominal" class="form-control" min="1" step="1" value="<?= htmlspecialchars((string) $dataForm['nominal']) ?>" required>
                                </div>
                            </div>
                            <div class="btn-group">
                                <a href="index.php?page=pengeluaran" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Batal</a>
                                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>
        <script>
            function validasiPengeluaran() {
                const ket = document.getElementById('keterangan').value.trim();
                const nominal = parseFloat(document.getElementById('nominal').value) || 0;
                if (!ket) {
                    alert('Keterangan pengeluaran wajib diisi!');
                    return false;
                }
                if (nominal <= 0) {
                    alert('Nominal pengeluaran harus lebih dari 0!');
                    return false;
                }
                return true;
            }
        </script>
    </body>
</html>
