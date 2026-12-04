<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Edit Kategori - Admin</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link rel="stylesheet" href="View/style.css">
    </head>
    <body>
        <div class="admin-layout">
            <?php require __DIR__ . '/../../templates/sidebar.php'; ?>
            <main class="admin-main">
                <div class="page-header">
                    <div>
                        <h1><i class="fa-solid fa-pen"></i> Edit Kategori</h1>
                        <p>Ubah nama kategori</p>
                    </div>
                    <a href="index.php?page=kategori" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
                </div>

                <div class="card">
                    <div class="form-body">
                        <?php if ($pesan): ?>
                            <div class="alert-toast error"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($pesan) ?></div>
                        <?php endif; ?>
                        <form action="index.php?page=kategori&aksi=edit&id=<?= $dataForm['id_kategori'] ?>" method="post" onsubmit="return validasiEditKategori()">
                            <div class="form-group">
                                <label for="nama_kategori">Nama Kategori</label>
                                <div class="input-group">
                                    <i class="fa-solid fa-tag"></i>
                                    <input type="text" id="nama_kategori" name="nama_kategori" class="form-control" value="<?= htmlspecialchars($dataForm['nama_kategori']) ?>" required>
                                </div>
                            </div>
                            <div class="btn-group">
                                <a href="index.php?page=kategori" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Batal</a>
                                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>
        <script>
            const kategoriLain = <?= json_encode($daftarKategoriLain ?? []) ?>;
            function validasiEditKategori() {
                const nama = document.getElementById('nama_kategori').value.trim().toLowerCase();
                if (!nama) {
                    alert('Nama kategori tidak boleh kosong!');
                    return false;
                }
                if (kategoriLain.includes(nama)) {
                    alert('Nama kategori sudah ada! Gunakan nama kategori yang berbeda.');
                    return false;
                }
                return true;
            }
        </script>
    </body>
</html>

