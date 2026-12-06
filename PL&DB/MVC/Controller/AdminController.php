<?php
require_once __DIR__ . '/../Model/Barang.php';
require_once __DIR__ . '/../Model/Kategori.php';
require_once __DIR__ . '/../Model/Penjualan.php';
require_once __DIR__ . '/../Model/Pengguna.php';

class AdminController
{
    private Barang $barang;
    private Kategori $kategori;
    private Penjualan $penjualan;
    private Pengguna $pengguna;
    private string $filePengeluaran;

    public function __construct()
    {
        $this->barang = new Barang();
        $this->kategori = new Kategori();
        $this->penjualan = new Penjualan();
        $this->pengguna = new Pengguna();
        $this->filePengeluaran = __DIR__ . '/../pengeluaran.json';
    }

    public function jalankan(string $page): void
    {
        switch ($page) {
            case 'barang':
                $this->barang();
                break;
            case 'kategori':
                $this->kategori();
                break;
            case 'penjualan':
                $this->penjualan();
                break;
            case 'pengeluaran':
                $this->pengeluaran();
                break;
            case 'karyawan':
                $this->karyawan();
                break;
            default:
                $this->dashboard();
                break;
        }
    }

    private function dashboard(): void
    {
        $preset = $_GET['preset'] ?? '';
        $dari = trim($_GET['dari'] ?? '');
        $sampai = trim($_GET['sampai'] ?? '');

        $isValidDate = static fn(string $d): bool => (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $d);
        if (!$isValidDate($dari)) $dari = '';
        if (!$isValidDate($sampai)) $sampai = '';

        $today = new DateTimeImmutable('today');
        $labelPeriode = 'Keseluruhan';

        if ($preset !== '' && $preset !== 'custom') {
            switch ($preset) {
                case 'hari_ini':
                    $dari = $today->format('Y-m-d');
                    $sampai = $dari;
                    $labelPeriode = 'Hari Ini';
                    break;
                default:
                    $preset = 'semua';
                    $dari = '';
                    $sampai = '';
                    $labelPeriode = 'Keseluruhan';
                    break;
            }
        } elseif ($dari !== '' || $sampai !== '') {
            $preset = 'custom';
            if ($dari !== '' && $sampai !== '' && $dari > $sampai) {
                [$dari, $sampai] = [$sampai, $dari];
            }
            $fmtDari = $dari !== '' ? date('d M Y', strtotime($dari)) : '...';
            $fmtSampai = $sampai !== '' ? date('d M Y', strtotime($sampai)) : '...';
            $labelPeriode = "$fmtDari - $fmtSampai";
        } else {
            $preset = 'semua';
        }

        $totalBarang = $this->barang->totalBarang();
        $ringkasan = $this->penjualan->ringkasanRentang($dari, $sampai);
        $totalPenjualan = $ringkasan['total_penjualan'];
        $jumlahTransaksi = $ringkasan['jumlah_transaksi'];
        $totalPengeluaran = $this->hitungTotalPengeluaranRentang($this->bacaPengeluaran(), $dari, $sampai);
        $labaRugi = $totalPenjualan - $totalPengeluaran;
        $stokMenipis = $this->barang->stokMenipis();
        $penjualanTerbaru = array_slice($this->penjualan->semua(), 0, 5);
        require __DIR__ . '/../View/admin/dashboard/index.php';
    }

    private function barang(): void
    {
        $aksi = $_GET['aksi'] ?? 'index';

        switch ($aksi) {
            case 'tambah':
                $this->barangTambah();
                break;
            case 'edit':
                $this->barangEdit();
                break;
            case 'hapus':
                $this->barangHapus();
                break;
            default:
                $dataBarang = $this->barang->semua();
                $dataKategori = $this->kategori->semua();
                require __DIR__ . '/../View/admin/barang/index.php';
                break;
        }
    }

    private function barangTambah(): void
    {
        $pesan = '';
        $dataKategori = $this->kategori->semua();
        $daftarNamaBarang = array_map(fn($b) => mb_strtolower($b['nama_barang']), $this->barang->semua());
        $dataForm = ['id_kategori' => '', 'nama_barang' => '', 'harga_jual' => '', 'stok' => '', 'stok_minimum' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dataForm = [
                'id_kategori' => (int) ($_POST['id_kategori'] ?? 0),
                'nama_barang' => trim($_POST['nama_barang'] ?? ''),
                'harga_jual' => (float) ($_POST['harga_jual'] ?? 0),
                'stok' => (int) ($_POST['stok'] ?? 0),
                'stok_minimum' => (int) ($_POST['stok_minimum'] ?? 0),
            ];

            if ($dataForm['nama_barang'] === '' || $dataForm['id_kategori'] === 0) {
                $pesan = 'Nama barang dan kategori wajib diisi.';
            } else {
                try {
                    $this->barang->tambah(
                        $dataForm['id_kategori'],
                        $dataForm['nama_barang'],
                        $dataForm['harga_jual'],
                        $dataForm['stok'],
                        $dataForm['stok_minimum']
                    );
                    header('Location: index.php?page=barang&status=tambah_sukses');
                    exit;
                } catch (mysqli_sql_exception $e) {
                    $pesan = 'Gagal menyimpan. Nama barang mungkin sudah ada.';
                }
            }
        }
        require __DIR__ . '/../View/admin/barang/tambah.php';
    }

    private function barangEdit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) { header('Location: index.php?page=barang'); exit; }

        $dataForm = $this->barang->cariById($id);
        if (!$dataForm) { header('Location: index.php?page=barang'); exit; }

        $pesan = '';
        $dataKategori = $this->kategori->semua();
        $daftarNamaBarangLain = array_values(array_map(
            fn($b) => mb_strtolower($b['nama_barang']),
            array_filter($this->barang->semua(), fn($b) => (int) $b['id_barang'] !== $id)
        ));

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dataForm = [
                'id_barang' => $id,
                'id_kategori' => (int) ($_POST['id_kategori'] ?? 0),
                'nama_barang' => trim($_POST['nama_barang'] ?? ''),
                'harga_jual' => (float) ($_POST['harga_jual'] ?? 0),
                'stok' => (int) ($_POST['stok'] ?? 0),
                'stok_minimum' => (int) ($_POST['stok_minimum'] ?? 0),
            ];

            if ($dataForm['nama_barang'] === '') {
                $pesan = 'Nama barang wajib diisi.';
            } else {
                try {
                    $this->barang->ubah($id, $dataForm['id_kategori'], $dataForm['nama_barang'], $dataForm['harga_jual'], $dataForm['stok'], $dataForm['stok_minimum']);
                    header('Location: index.php?page=barang&status=edit_sukses');
                    exit;
                } catch (mysqli_sql_exception $e) {
                    if ($e->getCode() === 1062) {
                        $pesan = 'Nama barang sudah ada! Gunakan nama lain.';
                    } else {
                        $pesan = 'Gagal mengubah data.';
                    }
                }
            }
        }
        require __DIR__ . '/../View/admin/barang/edit.php';
    }

    private function barangHapus(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            if (count($this->barang->semua()) <= 1) {
                header('Location: index.php?page=barang&status=hapus_terakhir');
                exit;
            }
            try {
                $this->barang->hapus($id);
                header('Location: index.php?page=barang&status=hapus_sukses');
            } catch (mysqli_sql_exception $e) {
                header('Location: index.php?page=barang&status=hapus_gagal');
            }
            exit;
        }
        header('Location: index.php?page=barang');
        exit;
    }

    private function kategori(): void
    {
        $aksi = $_GET['aksi'] ?? 'index';

        switch ($aksi) {
            case 'tambah':
                $this->kategoriTambah();
                break;
            case 'edit':
                $this->kategoriEdit();
                break;
            case 'hapus':
                $this->kategoriHapus();
                break;
            default:
                $dataKategori = $this->kategori->semua();
                require __DIR__ . '/../View/admin/kategori/index.php';
                break;
        }
    }

    private function kategoriTambah(): void
    {
        $pesan = '';
        $dataForm = ['nama_kategori' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dataForm['nama_kategori'] = trim($_POST['nama_kategori'] ?? '');
            if ($dataForm['nama_kategori'] === '') {
                $pesan = 'Nama kategori wajib diisi.';
            } else {
                try {
                    $this->kategori->tambah($dataForm['nama_kategori']);
                    header('Location: index.php?page=kategori&status=tambah_sukses');
                    exit;
                } catch (mysqli_sql_exception $e) {
                    $pesan = 'Kategori sudah ada.';
                }
            }
        }
        require __DIR__ . '/../View/admin/kategori/tambah.php';
    }

    private function kategoriEdit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) { header('Location: index.php?page=kategori'); exit; }

        $dataForm = $this->kategori->cariById($id);
        if (!$dataForm) { header('Location: index.php?page=kategori'); exit; }

        $pesan = '';
        $daftarKategoriLain = array_values(array_map(
            fn($k) => mb_strtolower($k['nama_kategori']),
            array_filter($this->kategori->semua(), fn($k) => (int) $k['id_kategori'] !== $id)
        ));

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dataForm['nama_kategori'] = trim($_POST['nama_kategori'] ?? '');
            if ($dataForm['nama_kategori'] === '') {
                $pesan = 'Nama kategori wajib diisi.';
            } else {
                try {
                    $this->kategori->ubah($id, $dataForm['nama_kategori']);
                    header('Location: index.php?page=kategori&status=edit_sukses');
                    exit;
                } catch (mysqli_sql_exception $e) {
                    if ($e->getCode() === 1062) {
                        $pesan = 'Nama kategori sudah ada! Gunakan nama lain.';
                    } else {
                        $pesan = 'Gagal mengubah kategori.';
                    }
                }
            }
        }
        require __DIR__ . '/../View/admin/kategori/edit.php';
    }

    private function kategoriHapus(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            if (count($this->kategori->semua()) <= 1) {
                header('Location: index.php?page=kategori&status=hapus_terakhir');
                exit;
            }
            try {
                $this->kategori->hapus($id);
                header('Location: index.php?page=kategori&status=hapus_sukses');
            } catch (mysqli_sql_exception $e) {
                header('Location: index.php?page=kategori&status=hapus_gagal');
            }
            exit;
        }
        header('Location: index.php?page=kategori');
        exit;
    }

    private function penjualan(): void
    {
        $aksi = $_GET['aksi'] ?? 'index';

        switch ($aksi) {
            case 'tambah':
                $this->penjualanTambah();
                break;
            case 'detail':
                $this->penjualanDetail();
                break;
            case 'hapus':
                $this->penjualanHapus();
                break;
            default:
                $dataPenjualan = $this->penjualan->semua();
                require __DIR__ . '/../View/admin/penjualan/index.php';
                break;
        }
    }

    private function penjualanTambah(): void
    {
        $pesan = '';
        $dataBarang = $this->barang->semua();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $metode_bayar = $_POST['metode_bayar'] ?? 'tunai';
            $items = [];

            if (isset($_POST['id_barang']) && is_array($_POST['id_barang'])) {
                $terpilih = [];
                for ($i = 0; $i < count($_POST['id_barang']); $i++) {
                    $idBarang = (int) $_POST['id_barang'][$i];
                    $jumlah = (int) ($_POST['jumlah'][$i] ?? 0);
                    if ($idBarang > 0 && $jumlah > 0) {
                        if (isset($terpilih[$idBarang])) {
                            $pesan = 'Barang tidak boleh duplikat dalam satu transaksi.';
                            break;
                        }
                        $terpilih[$idBarang] = true;
                        $barangInfo = $this->barang->cariById($idBarang);
                        if (!$barangInfo) {
                            $pesan = 'Barang tidak ditemukan.';
                            break;
                        }
                        if ($jumlah > (int) $barangInfo['stok']) {
                            $pesan = 'Jumlah "' . $barangInfo['nama_barang'] . '" melebihi stok tersedia (' . $barangInfo['stok'] . ').';
                            break;
                        }
                        $items[] = [
                            'id_barang' => $idBarang,
                            'jumlah' => $jumlah,
                            'harga_satuan' => (float) $barangInfo['harga_jual'],
                        ];
                    }
                }
            }

            if ($pesan !== '') {
                // Tampilkan pesan validasi
            } elseif (empty($items)) {
                $pesan = 'Pilih minimal satu barang.';
            } else {
                try {
                    $this->penjualan->tambah($_SESSION['user_id'], $metode_bayar, $items);
                    header('Location: index.php?page=penjualan&status=tambah_sukses');
                    exit;
                } catch (mysqli_sql_exception $e) {
                    if ($e->getCode() === 1062) {
                        $pesan = 'Barang tidak boleh duplikat dalam satu transaksi.';
                    } else {
                        $pesan = 'Gagal menyimpan penjualan. Periksa kembali stok dan data barang.';
                    }
                } catch (Exception $e) {
                    $pesan = 'Gagal menyimpan penjualan.';
                }
            }
        }
        require __DIR__ . '/../View/admin/penjualan/tambah.php';
    }

    private function penjualanDetail(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) { header('Location: index.php?page=penjualan'); exit; }

        $penjualan = $this->penjualan->cariById($id);
        $detailPenjualan = $this->penjualan->detail($id);

        if (!$penjualan) { header('Location: index.php?page=penjualan'); exit; }
        require __DIR__ . '/../View/admin/penjualan/detail.php';
    }

    private function penjualanHapus(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $this->penjualan->hapus($id);
            header('Location: index.php?page=penjualan&status=hapus_sukses');
            exit;
        }
        header('Location: index.php?page=penjualan');
        exit;
    }

    private function bacaPengeluaran(): array
    {
        if (!file_exists($this->filePengeluaran)) {
            return [];
        }
        $json = file_get_contents($this->filePengeluaran);
        $data = json_decode($json ?: '[]', true);
        if (!is_array($data)) {
            return [];
        }
        usort($data, static function (array $a, array $b): int {
            $cmp = strcmp((string) ($b['tanggal'] ?? ''), (string) ($a['tanggal'] ?? ''));
            if ($cmp !== 0) {
                return $cmp;
            }
            return ((int) ($b['id_pengeluaran'] ?? 0)) <=> ((int) ($a['id_pengeluaran'] ?? 0));
        });
        return $data;
    }

    private function simpanPengeluaran(array $data): void
    {
        file_put_contents(
            $this->filePengeluaran,
            json_encode(array_values($data), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }

    private function hitungTotalPengeluaranRentang(array $daftarPengeluaran, string $dari, string $sampai): float
    {
        $total = 0.0;
        foreach ($daftarPengeluaran as $item) {
            $tgl = substr((string) ($item['tanggal'] ?? ''), 0, 10);
            if ($dari !== '' && $tgl < $dari) {
                continue;
            }
            if ($sampai !== '' && $tgl > $sampai) {
                continue;
            }
            $total += (float) ($item['nominal'] ?? 0);
        }
        return $total;
    }

    private function pengeluaran(): void
    {
        $aksi = $_GET['aksi'] ?? 'index';

        switch ($aksi) {
            case 'tambah':
                $this->pengeluaranTambah();
                break;
            case 'edit':
                $this->pengeluaranEdit();
                break;
            case 'hapus':
                $this->pengeluaranHapus();
                break;
            default:
                $dataPengeluaran = $this->bacaPengeluaran();
                require __DIR__ . '/../View/admin/pengeluaran/index.php';
                break;
        }
    }

    private function ambilDanValidasiPengeluaran(?int $id = null): array
    {
        $data = [
            'tanggal' => trim($_POST['tanggal'] ?? ''),
            'keterangan' => trim($_POST['keterangan'] ?? ''),
            'nominal' => (float) ($_POST['nominal'] ?? 0),
        ];
        if ($id !== null) {
            $data['id_pengeluaran'] = $id;
        }

        $pesan = '';
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['tanggal'])) {
            $pesan = 'Tanggal pengeluaran tidak valid.';
        } elseif ($data['keterangan'] === '') {
            $pesan = 'Keterangan pengeluaran wajib diisi.';
        } elseif ($data['nominal'] <= 0) {
            $pesan = 'Nominal pengeluaran harus lebih dari 0.';
        }

        return [$data, $pesan];
    }

    private function pengeluaranTambah(): void
    {
        $pesan = '';
        $dataForm = [
            'tanggal' => date('Y-m-d'),
            'keterangan' => '',
            'nominal' => '',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            [$dataForm, $pesan] = $this->ambilDanValidasiPengeluaran();

            if ($pesan === '') {
                $daftar = $this->bacaPengeluaran();
                $maxId = 0;
                foreach ($daftar as $row) {
                    $maxId = max($maxId, (int) ($row['id_pengeluaran'] ?? 0));
                }
                $daftar[] = [
                    'id_pengeluaran' => $maxId + 1,
                    'tanggal' => $dataForm['tanggal'],
                    'keterangan' => $dataForm['keterangan'],
                    'nominal' => $dataForm['nominal'],
                    'pencatat' => $_SESSION['user_nama'] ?? 'Admin',
                ];
                $this->simpanPengeluaran($daftar);
                header('Location: index.php?page=pengeluaran&status=tambah_sukses');
                exit;
            }
        }
        require __DIR__ . '/../View/admin/pengeluaran/tambah.php';
    }

    private function pengeluaranEdit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) { header('Location: index.php?page=pengeluaran'); exit; }

        $daftar = $this->bacaPengeluaran();
        $indexTarget = null;
        foreach ($daftar as $idx => $item) {
            if ((int) ($item['id_pengeluaran'] ?? 0) === $id) {
                $indexTarget = $idx;
                break;
            }
        }
        if ($indexTarget === null) { header('Location: index.php?page=pengeluaran'); exit; }

        $pesan = '';
        $row = $daftar[$indexTarget];
        $dataForm = [
            'id_pengeluaran' => $id,
            'tanggal' => substr((string) ($row['tanggal'] ?? date('Y-m-d')), 0, 10),
            'keterangan' => (string) ($row['keterangan'] ?? ''),
            'nominal' => (float) ($row['nominal'] ?? 0),
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            [$dataForm, $pesan] = $this->ambilDanValidasiPengeluaran($id);

            if ($pesan === '') {
                $daftar[$indexTarget]['tanggal'] = $dataForm['tanggal'];
                $daftar[$indexTarget]['keterangan'] = $dataForm['keterangan'];
                $daftar[$indexTarget]['nominal'] = $dataForm['nominal'];
                $this->simpanPengeluaran($daftar);
                header('Location: index.php?page=pengeluaran&status=edit_sukses');
                exit;
            }
        }
        require __DIR__ . '/../View/admin/pengeluaran/edit.php';
    }

    private function pengeluaranHapus(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $daftar = array_filter(
                $this->bacaPengeluaran(),
                static fn(array $item): bool => (int) ($item['id_pengeluaran'] ?? 0) !== $id
            );
            $this->simpanPengeluaran($daftar);
            header('Location: index.php?page=pengeluaran&status=hapus_sukses');
            exit;
        }
        header('Location: index.php?page=pengeluaran');
        exit;
    }

    private function karyawan(): void
    {
        if ($_SESSION['user_peran'] !== 'pemilik') {
            header('Location: index.php?page=dashboard');
            exit;
        }

        $aksi = $_GET['aksi'] ?? 'index';

        switch ($aksi) {
            case 'tambah':
                $this->karyawanTambah();
                break;
            case 'edit':
                $this->karyawanEdit();
                break;
            case 'hapus':
                $this->karyawanHapus();
                break;
            default:
                $dataKaryawan = $this->pengguna->semuaKaryawan();
                require __DIR__ . '/../View/admin/karyawan/index.php';
                break;
        }
    }

    private function karyawanTambah(): void
    {
        $pesan = '';
        $dataForm = ['nama' => '', 'username' => '', 'password' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dataForm = [
                'nama' => trim($_POST['nama'] ?? ''),
                'username' => trim($_POST['username'] ?? ''),
                'password' => trim($_POST['password'] ?? ''),
            ];

            if ($dataForm['nama'] === '' || $dataForm['username'] === '' || $dataForm['password'] === '') {
                $pesan = 'Data karyawan tidak boleh kosong (Nama, Username, dan Password wajib diisi).';
            } else {
                try {
                    $this->pengguna->tambah($dataForm['nama'], $dataForm['username'], $dataForm['password']);
                    header('Location: index.php?page=karyawan&status=tambah_sukses');
                    exit;
                } catch (mysqli_sql_exception $e) {
                    $pesan = 'Username sudah digunakan.';
                }
            }
        }
        require __DIR__ . '/../View/admin/karyawan/tambah.php';
    }

    private function karyawanEdit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) { header('Location: index.php?page=karyawan'); exit; }

        $dataForm = $this->pengguna->cariById($id);
        if (!$dataForm) { header('Location: index.php?page=karyawan'); exit; }

        $pesan = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dataForm['nama'] = trim($_POST['nama'] ?? '');
            $dataForm['username'] = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if ($dataForm['nama'] === '' || $dataForm['username'] === '') {
                $pesan = 'Nama dan username karyawan tidak boleh kosong.';
            } else {
                try {
                    $this->pengguna->ubah($id, $dataForm['nama'], $dataForm['username'], $password);
                    header('Location: index.php?page=karyawan&status=edit_sukses');
                    exit;
                } catch (mysqli_sql_exception $e) {
                    $pesan = 'Gagal mengubah data.';
                }
            }
        }
        require __DIR__ . '/../View/admin/karyawan/edit.php';
    }

    private function karyawanHapus(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $totalKaryawan = count($this->pengguna->semuaKaryawan());
            if ($totalKaryawan <= 1) {
                header('Location: index.php?page=karyawan&status=hapus_terakhir');
                exit;
            }
            $this->pengguna->hapus($id);
            header('Location: index.php?page=karyawan&status=hapus_sukses');
            exit;
        }
        header('Location: index.php?page=karyawan');
        exit;
    }
}
