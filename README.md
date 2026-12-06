<div align="center">

<br/>

<img src="PL%26DB/MVC/View/img/2.jpg" alt="Sultan Taman Ikan" width="110" />

<br/>
<br/>

# Sultan Taman Ikan

**Aplikasi Web Katalog & Manajemen Toko Ikan Hias berbasis PHP Native MVC.**  
Dibangun tanpa framework — memadukan etalase publik responsif, kasir transaksi atomik, pemantauan stok kritis, dan kontrol akses berbasis peran.

<br/>

[![PHP](https://img.shields.io/badge/PHP-8.1%2B%20Native-0e7490?style=flat-square&logo=php&logoColor=white)](PL%26DB/MVC/index.php)
[![MySQL](https://img.shields.io/badge/MySQL-8.0%20InnoDB-0ea5e9?style=flat-square&logo=mysql&logoColor=white)](PL%26DB/Data%20Base/db_toko_ikan.sql)
[![Arsitektur](https://img.shields.io/badge/Arsitektur-MVC%20%2B%20Front%20Controller-10b981?style=flat-square)](#arsitektur-mvc)
[![Inventaris](https://img.shields.io/badge/Katalog-15%20Produk%20%C2%B7%205%20Kategori-f59e0b?style=flat-square)](#pratinjau-katalog-produk)
[![Proyek](https://img.shields.io/badge/Proyek-Tugas%20Besar%20PLBD-8b5cf6?style=flat-square)](#arsitektur-mvc)

<br/>

[Tentang Proyek](#tentang-sultan-taman-ikan) · [Keunggulan Sistem](#keunggulan-sistem) · [Pratinjau Katalog](#pratinjau-katalog-produk) · [Panduan Instalasi](#panduan-instalasi) · [Modul & Rute](#modul-dan-rute) · [Basis Data](#skema-basis-data) · [Arsitektur MVC](#arsitektur-mvc)

<br/>

---

</div>

## Tentang Sultan Taman Ikan

**Sultan Taman Ikan** adalah sistem informasi toko ikan hias yang dirancang menggunakan pola arsitektur **Model–View–Controller (MVC)** murni dengan **PHP Native**, **MySQLi**, dan antarmuka responsif bertema akuatik (`Plus Jakarta Sans` + `Font Awesome`).

Sistem ini memisahkan alur pengguna ke dalam dua portal terintegrasi melalui satu pintu masuk (**Front Controller**):

- **Etalase Pengunjung (*Guest Storefront*)** — Menampilkan koleksi ikan hias, pakan, perlengkapan akuarium, aksesoris, dan obat ikan secara real-time dengan filter kategori interaktif, indikator status stok otomatis, serta deteksi foto produk dinamis tanpa menyimpan path gambar di database.
- **Panel Operasional (*Admin & Kasir*)** — Menyediakan dashboard ringkasan penjualan berbasis rentang tanggal, peringatan stok menipis otomatis, manajemen inventaris & kategori, pencatatan transaksi multi-item dengan **Database Transaction atomik**, serta pengelolaan akun karyawan khusus peran pemilik.

```text
http://localhost/Tugas-Besar-PLBD/PL&DB/MVC/index.php
```

<br/>

## Keunggulan Sistem

### Matriks Hak Akses (Role-Based Access Control)

| Fitur / Modul | Pengunjung (`Guest`) | Kasir (`Karyawan`) | Pemilik (`Pemilik`) |
|---|:---:|:---:|:---:|
| Etalase Beranda & Statistik Toko | ✅ | ✅ | ✅ |
| Katalog Produk & Filter Kategori | ✅ | ✅ | ✅ |
| Dashboard & Filter Periode Penjualan | ❌ | ✅ | ✅ |
| Peringatan Stok Minimum (`stok <= stok_minimum`) | ❌ | ✅ | ✅ |
| CRUD Data Barang & Data Kategori | ❌ | ✅ | ✅ |
| Pencatatan Transaksi & Detail Struk | ❌ | ✅ | ✅ |
| Manajemen Akun Karyawan (Tambah / Edit / Hapus) | ❌ | ❌ | ✅ |
| Proteksi Sesi & Redirect Otomatis (`index.php`) | ✅ | ✅ | ✅ |

<br/>

### Keamanan & Integritas Data (*Defense in Depth*)

| Mekanisme | Implementasi di Kode | Manfaat |
|---|---|---|
| **Anti SQL Injection** | `prepare()` + `bind_param()` di seluruh Model & `filter_input(..., FILTER_VALIDATE_INT)` | Input URL maupun form tidak pernah disisipkan langsung ke query SQL |
| **Anti XSS** | Seluruh output teks pada `View/` dibungkus `htmlspecialchars()` | Mencegah eksekusi skrip berbahaya pada tampilan etalase & admin |
| **Transaksi Atomik** | `begin_transaction()`, `commit()`, dan `rollback()` di `Penjualan::tambah()` | Header nota, detail barang, dan pengurangan stok gagal/berhasil secara utuh |
| **Pola PRG (*Post-Redirect-Get*)** | Redirect `header('Location: ...&status=...')` setelah aksi POST / hapus | Mencegah pengiriman ulang form / duplikasi transaksi saat refresh browser |
| **Validasi Berlapis** | Validasi JS (`alert()` / `confirm()`) + validasi PHP Controller + SQL `CHECK` & `UNIQUE` | Umpan balik instan di browser sekaligus benteng ketat di server & database |
| **Proteksi Data Terakhir** | Penjagaan di View, Controller (`hapus_terakhir`), dan FK `ON DELETE RESTRICT` | Menjamin toko selalu memiliki minimal 1 barang, 1 kategori, dan 1 karyawan |

<br/>

---

## Pratinjau Katalog Produk

Seluruh foto produk di bawah ini berasal langsung dari aset aplikasi pada direktori `PL&DB/MVC/View/img/` dan dipasangkan otomatis dengan data awal di `db_toko_ikan.sql`.

<table>
  <tr>
    <td align="center" width="25%">
      <img src="PL%26DB/MVC/View/img/2.jpg" alt="Cupang" height="120" /><br/>
      <strong>Cupang</strong><br/>
      <code>ikan</code> · <strong>Rp 25.000</strong><br/>
      <sub>Stok awal: 19 unit (Min: 5)</sub>
    </td>
    <td align="center" width="25%">
      <img src="PL%26DB/MVC/View/img/4.webp" alt="Koi" height="120" /><br/>
      <strong>Koi</strong><br/>
      <code>ikan</code> · <strong>Rp 20.000</strong><br/>
      <sub>Stok awal: 7 unit (Min: 3)</sub>
    </td>
    <td align="center" width="25%">
      <img src="PL%26DB/MVC/View/img/12.jpg" alt="Channa" height="120" /><br/>
      <strong>Channa</strong><br/>
      <code>ikan</code> · <strong>Rp 50.000</strong><br/>
      <sub>Stok awal: 14 unit (Min: 2)</sub>
    </td>
    <td align="center" width="25%">
      <img src="PL%26DB/MVC/View/img/13.jpg" alt="Peacock Bass" height="120" /><br/>
      <strong>Peacock Bass</strong><br/>
      <code>ikan</code> · <strong>Rp 200.000</strong><br/>
      <sub>Stok awal: 4 unit (Min: 1)</sub>
    </td>
  </tr>
  <tr>
    <td align="center" width="25%">
      <img src="PL%26DB/MVC/View/img/5.jpeg" alt="Pakan Ikan" height="120" /><br/>
      <strong>Pakan Ikan</strong><br/>
      <code>pakan</code> · <strong>Rp 3.000</strong><br/>
      <sub>Stok awal: 42 unit (Min: 10)</sub>
    </td>
    <td align="center" width="25%">
      <img src="PL%26DB/MVC/View/img/6.jpg" alt="Lampu Aquarium" height="120" /><br/>
      <strong>Lampu Aquarium</strong><br/>
      <code>perlengkapan</code> · <strong>Rp 40.000</strong><br/>
      <sub>Stok awal: 4 unit (Min: 2)</sub>
    </td>
    <td align="center" width="25%">
      <img src="PL%26DB/MVC/View/img/9.jpg" alt="Batu Hias" height="120" /><br/>
      <strong>Batu Hias</strong><br/>
      <code>aksesoris</code> · <strong>Rp 14.000</strong><br/>
      <sub>Stok awal: 19 unit (Min: 5)</sub>
    </td>
    <td align="center" width="25%">
      <img src="PL%26DB/MVC/View/img/8.jpg" alt="Obat Ikan" height="120" /><br/>
      <strong>Obat Ikan</strong><br/>
      <code>obat</code> · <strong>Rp 14.000</strong><br/>
      <sub>Stok awal: 12 unit (Min: 3)</sub>
    </td>
  </tr>
</table>

<details>
<summary><strong>Lihat daftar lengkap seluruh 15 produk bawaan &amp; aset gambar di <code>db_toko_ikan.sql</code></strong></summary>

<br/>

| ID | Nama Barang | Kategori | Harga Jual | Stok Awal | Stok Min | Aset Gambar (`View/img/`) |
|:---:|---|---|---:|:---:|:---:|---|
| `1` | **Moley** | `ikan` | Rp 20.000 | 23 | 5 | `1.jpeg` |
| `2` | **Cupang** | `ikan` | Rp 25.000 | 19 | 5 | `2.jpg` |
| `3` | **Koki Panda** | `ikan` | Rp 30.000 | 10 | 3 | `3.webp` |
| `4` | **Koi** | `ikan` | Rp 20.000 | 7 | 3 | `4.webp` |
| `5` | **Pakan Ikan** | `pakan` | Rp 3.000 | 42 | 10 | `5.jpeg` |
| `6` | **Lampu Aquarium** | `perlengkapan` | Rp 40.000 | 4 | 2 | `6.jpg` |
| `7` | **Pompa Aquarium** | `perlengkapan` | Rp 65.000 | 2 | 1 | `7.jpg` |
| `8` | **Obat Ikan** | `obat` | Rp 14.000 | 12 | 3 | `8.jpg` |
| `9` | **Batu Hias** | `aksesoris` | Rp 14.000 | 19 | 5 | `9.jpg` |
| `10` | **Seluang** | `ikan` | Rp 10.000 | 5 | 2 | `10.jpg` |
| `11` | **Serok** | `perlengkapan` | Rp 10.000 | 3 | 1 | `11.jpg` |
| `12` | **Channa** | `ikan` | Rp 50.000 | 14 | 2 | `12.jpg` |
| `13` | **Peacock Bass** | `ikan` | Rp 200.000 | 4 | 1 | `13.jpg` |
| `14` | **Busa** | `perlengkapan` | Rp 10.000 | 19 | 3 | `14.jpg` |
| `15` | **Ikan Mas** | `ikan` | Rp 65.000 | 8 | 2 | `15.webp` |

</details>

<br/>

---

## Panduan Instalasi

### Persyaratan

- **PHP** `8.1+` (ekstensi `mysqli` aktif)
- **MySQL** `8.0+` atau **MariaDB** dengan engine `InnoDB`
- **Web Server** lokal seperti **Laragon**, **XAMPP**, atau Apache/Nginx

<br/>

### 1 — Siapkan Direktori Proyek

Letakkan repositori ke direktori root web server lokal (misalnya `C:\laragon\www\Tugas-Besar-PLBD` atau `htdocs/Tugas-Besar-PLBD`):

```bash
git clone https://github.com/N3CH0/Tugas-Besar-PLBD.git
```

<br/>

### 2 — Impor Basis Data & Verifikasi Koneksi

Impor berkas [db_toko_ikan.sql](PL%26DB/Data%20Base/db_toko_ikan.sql) melalui **phpMyAdmin**, **HeidiSQL**, atau terminal MySQL. Skrip ini otomatis membuat database `db_toko_ikan`, 5 tabel relasional, constraint integritas, dan data awal toko.

```bash
mysql -u root -p < "PL&DB/Data Base/db_toko_ikan.sql"
```

Pastikan konfigurasi pada [koneksi.php](PL%26DB/MVC/koneksi.php) sesuai dengan kredensial MySQL lokal Anda:

```php
// PL&DB/MVC/koneksi.php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_toko_ikan";

$conn = mysqli_connect($host, $user, $pass, $db);
```

<br/>

### 3 — Jalankan Aplikasi & Login Panel Admin

Buka alamat aplikasi di browser:

```text
http://localhost/Tugas-Besar-PLBD/PL&DB/MVC/index.php
```

Untuk masuk ke Panel Admin (`?page=login`), gunakan salah satu akun bawaan dari `db_toko_ikan.sql`:

| Peran | Username | Password | Hak Akses |
|---|---|---|---|
| **Pemilik** | `pemilik` | `pemilik` | Akses penuh seluruh modul termasuk kelola akun karyawan |
| **Karyawan** | `karyawan` | `karyawan` | Dashboard, kelola barang & kategori, serta catat penjualan |

<br/>

### Palet Desain Antarmuka (`View/style.css`)

Seluruh halaman publik, form login, dan sidebar admin dikendalikan secara terpusat melalui variabel CSS `:root`:

| Token CSS | Nilai | Peran Visual |
|---|---|---|
| `--primary` | `#0e7490` | Biru laut utama (navbar, hero, tombol aksi, border fokus) |
| `--primary-dark` | `#0c5f73` | Gradasi sidebar admin & hover tombol utama |
| `--primary-light` | `#e0f7fa` | Sorotan latar kartu gambar & preset aktif |
| `--accent` | `#f59e0b` | Kuning emas CTA hero, tombol login, dan avatar pengguna |
| `--success` | `#10b981` | Badge stok aman (`Tersedia`) & notifikasi sukses |
| `--danger` | `#ef4444` | Peringatan stok menipis (`MENIPIS`) & aksi hapus |

<br/>

---

## Modul dan Rute

Seluruh permintaan URL diproses melalui [index.php](PL%26DB/MVC/index.php) dengan parameter `?page=...` dan sub-aksi `?aksi=...`:

```text
# Halaman Publik (GuestController)
index.php?page=home                        # Beranda etalase + statistik + produk unggulan
index.php?page=produk                      # Katalog lengkap semua kategori
index.php?page=produk&kategori={id}        # Filter katalog berdasarkan kategori
index.php?page=login                       # Halaman autentikasi panel admin

# Panel Admin & Kasir (AdminController — wajib login sesi)
index.php?page=dashboard                   # Ringkasan toko, stok menipis, 5 penjualan terbaru
index.php?page=dashboard&preset=hari_ini   # Filter statistik transaksi hari ini
index.php?page=dashboard&dari=...&sampai=. # Filter rentang tanggal kustom (YYYY-MM-DD)

index.php?page=barang                      # Daftar barang & status stok (Aman / Menipis)
index.php?page=barang&aksi=tambah|edit|hapus

index.php?page=kategori                    # Daftar kategori produk
index.php?page=kategori&aksi=tambah|edit|hapus

index.php?page=penjualan                   # Riwayat transaksi penjualan
index.php?page=penjualan&aksi=tambah       # Form transaksi kasir multi-item dinamis
index.php?page=penjualan&aksi=detail&id=   # Struk & rincian item transaksi
index.php?page=penjualan&aksi=hapus&id=    # Hapus data transaksi

index.php?page=karyawan                    # Kelola akun karyawan (khusus peran: pemilik)
index.php?page=karyawan&aksi=tambah|edit|hapus

index.php?page=logout                      # Hapus sesi & kembali ke beranda
```

<br/>

### Daftar Fitur per Modul

### 🐟 Etalase & Katalog Publik
`hero-storefront` · `stats-bar-realtime` · `filter-kategori-ikon` · `badge-status-stok` · `auto-image-detection` · `fallback-placeholder`

### 📊 Dashboard Analitik
`preset-semua` · `preset-hari-ini` · `custom-date-range` · `regex-date-guard` · `auto-swap-tanggal` · `tabel-stok-menipis` · `5-transaksi-terbaru`

### 📦 Inventaris Barang & Kategori
`crud-barang` · `crud-kategori` · `validasi-duplikat-js` · `catch-sql-1062` · `proteksi-hapus-terakhir` · `toast-notifikasi-prg`

### 🧾 Kasir & Transaksi Penjualan
`baris-item-dinamis` · `anti-duplikat-barang` · `validasi-stok-client-server` · `tunai-transfer-qris` · `detail-struk` · `transaksi-atomik-rollback`

### 👥 Manajemen Akun & RBAC
`session-guard` · `filter-menu-sidebar` · `proteksi-url-karyawan` · `edit-password-opsional` · `kunci-peran-karyawan`

<br/>

---

## Skema Basis Data

Skrip [db_toko_ikan.sql](PL%26DB/Data%20Base/db_toko_ikan.sql) mengimplementasikan **5 tabel InnoDB** yang saling berelasi lengkap dengan constraint `CHECK`, `UNIQUE`, serta aturan `ON UPDATE CASCADE`:

```mermaid
erDiagram
    PENGGUNA {
        int id_pengguna PK
        varchar nama
        varchar username UK
        varchar password
        enum peran "pemilik | karyawan"
    }

    KATEGORI {
        int id_kategori PK
        varchar nama_kategori UK
    }

    BARANG {
        int id_barang PK
        int id_kategori FK
        varchar nama_barang UK
        decimal harga_jual
        int stok
        int stok_minimum
    }

    PENJUALAN {
        int id_penjualan PK
        int id_pengguna FK
        datetime tanggal
        enum metode_bayar "tunai | transfer | qris"
        decimal total
    }

    DETAIL_PENJUALAN {
        int id_penjualan PK,FK
        int id_barang PK,FK
        int jumlah
        decimal harga_satuan
        decimal subtotal
    }

    KATEGORI ||--o{ BARANG : "mengelompokkan"
    PENGGUNA ||--o{ PENJUALAN : "mencatat"
    PENJUALAN ||--|{ DETAIL_PENJUALAN : "memuat"
    BARANG ||--o{ DETAIL_PENJUALAN : "terjual dalam"
```

<br/>

### Ringkasan Tabel & Query Analitik

| Tabel | Aturan Integritas Utama | Perilaku Relasi |
|---|---|---|
| `pengguna` | `UNIQUE (username)`, `peran IN ('pemilik', 'karyawan')` | Induk dari `penjualan` |
| `kategori` | `UNIQUE (nama_kategori)` | Induk dari `barang` (`ON DELETE RESTRICT`) |
| `barang` | `UNIQUE (nama_barang)`, `CHECK (harga_jual >= 0, stok >= 0, stok_minimum >= 0)` | Terhubung ke `kategori` dan `detail_penjualan` |
| `penjualan` | `CHECK (total >= 0)`, `INDEX idx_penjualan_tanggal (tanggal)` | Terhubung ke `pengguna` (`ON DELETE RESTRICT`) |
| `detail_penjualan` | PK komposit `(id_penjualan, id_barang)`, `CHECK (jumlah > 0, subtotal = jumlah * harga_satuan)` | Cascade hapus dari `penjualan`; Restrict pada `barang` |

Selain DDL dan data awal, `db_toko_ikan.sql` juga memuat 4 query analitik siap pakai untuk **ringkasan pemasukan harian per metode bayar**, **pemantauan status stok (`MENIPIS` vs `AMAN`)**, **penjualan barang terlaris kategori ikan**, dan **rincian lengkap item transaksi**.

<details>
<summary><strong>Lihat Diagram &amp; Dokumentasi Pendukung di Repositori (ERD Chen Konseptual, UML &amp; Panduan Presentasi)</strong></summary>

<br/>

Repositori ini turut menyimpan rancangan visual dan dokumen bedah kode:
- **ERD Konseptual Awal (Chen)**: [PL&DB/ERD Chen Toko Ikan.jpg](PL%26DB/ERD%20Chen%20Toko%20Ikan.jpg) — diagram konseptual tahap perancangan (mencakup entitas tambahan seperti `PEMASOK`, `PEMBELIAN`, dan `IKAN_MATI` sebelum disederhanakan menjadi 5 tabel inti pada `db_toko_ikan.sql`).
- **Diagram Sumber (`.drawio`)**: [ERD CHEN FINAL.drawio](ERD%20CHEN%20FINAL.drawio) · [class_diagram.drawio](class_diagram.drawio) · [Diagram Alir.drawio](Diagram%20Alir.drawio)
- **Panduan Presentasi Kode (`.docx`)**: [PL&DB/Penjelasan_Presentasi_MVC_Toko_Ikan.docx](PL%26DB/Penjelasan_Presentasi_MVC_Toko_Ikan.docx)

<div align="center">
  <br/>
  <img src="PL%26DB/ERD%20Chen%20Toko%20Ikan.jpg" alt="ERD Chen Toko Ikan" width="760" />
</div>

</details>

<br/>

---

## Arsitektur MVC

### Struktur Direktori Repositori

```text
Tugas-Besar-PLBD/
├── README.md
├── ERD CHEN FINAL.drawio                  # Sumber diagram ERD Chen (draw.io)
├── class_diagram.drawio                   # Sumber diagram kelas MVC (draw.io)
├── Diagram Alir.drawio                    # Sumber diagram alir sistem (draw.io)
└── PL&DB/
    ├── ERD Chen Toko Ikan.jpg             # Ekspor gambar ERD Chen konseptual
    ├── Penjelasan_Presentasi_MVC_Toko_Ikan.docx
    ├── Data Base/
    │   └── db_toko_ikan.sql               # Skema 5 tabel InnoDB, data awal & query analitik
    └── MVC/
        ├── index.php                      # Front Controller, whitelist rute & penjaga sesi
        ├── koneksi.php                    # Konfigurasi koneksi MySQLi ($conn)
        ├── Controller/
        │   ├── GuestController.php        # Pengendali halaman publik & proses login
        │   └── AdminController.php        # Pengendali dashboard, CRUD & transaksi admin
        ├── Model/
        │   ├── Barang.php                 # Query produk, filter kategori & stokMenipis()
        │   ├── Kategori.php               # Query master kategori produk
        │   ├── Pengguna.php               # Autentikasi & manajemen akun karyawan
        │   └── Penjualan.php              # Transaksi penjualan atomik & ringkasan rentang tanggal
        └── View/
            ├── style.css                  # Stylesheet utama (tema laut, grid/flex, responsif)
            ├── img/                       # Aset foto produk (1.jpeg – 15.webp)
            ├── templates/sidebar.php      # Navigasi admin dinamis berbasis peran
            ├── auth/login.php             # Form login panel admin
            ├── guest/                     # home.php & produk.php
            └── admin/                     # dashboard/, barang/, kategori/, penjualan/, karyawan/
```

<br/>

### Alur Permintaan (*Request Lifecycle*)

```mermaid
flowchart LR
    U["Pengguna / Browser"] --> R["index.php (Front Controller)"]
    R -->|"page in guestPages"| GC["GuestController"]
    R -->|"page in adminPages & belum login"| LG["Redirect ?page=login"]
    R -->|"page in adminPages & sesi valid"| AC["AdminController"]
    GC --> M["Model (Barang, Kategori, Pengguna, Penjualan)"]
    AC -->|"Cek peran pemilik untuk menu karyawan"| M
    M <-->|"Prepared Statement & Transaksi Atomik"| DB[("MySQL db_toko_ikan")]
    GC --> V["View (guest/, auth/)"]
    AC -->|"Render UI atau PRG Redirect"| V2["View (admin/ + sidebar.php)"]
```

**Prinsip Utama Desain:**
1. **Satu Pintu Masuk (*Front Controller*)** — Pemeriksaan `session_start()`, whitelist halaman, dan proteksi rute admin terpusat di `index.php`.
2. **Pemisahan Tanggung Jawab MVC** — Query SQL hanya berada di folder `Model/`, validasi & kontrol akses di `Controller/`, dan rendering HTML/CSS/JS di `View/`.
3. **Deteksi Foto Tanpa Kolom DB** — `home.php` dan `produk.php` memindai `View/img/` untuk ekstensi `jpg`, `jpeg`, `png`, `webp` berbasis `id_barang` (`{id}.{ext}` atau `barang_{id}.{ext}`), dengan placeholder otomatis jika foto belum tersedia.
4. **Konsistensi Data Multi-Baris** — Pencatatan penjualan membungkus insert nota, multi-detail barang, dan pengurangan stok dalam satu transaksi SQL atomik.

<br/>

---

## Catatan Teknis & Rekomendasi Pengembangan

> **Catatan Operasional & Saran Peningkatan ke Produksi:**
>
> - ✅ **Penamaan Foto Produk:** Simpan foto produk baru di `PL&DB/MVC/View/img/` dengan format `{id_barang}.jpg` (atau `jpeg`/`png`/`webp`) agar langsung muncul di etalase tanpa perlu mengubah skema tabel.
> - ✅ **Akses Menu Karyawan:** Halaman `?page=karyawan` hanya muncul di `sidebar.php` dan hanya diizinkan di `AdminController::karyawan()` untuk pengguna dengan `peran === 'pemilik'`.
> - 💡 **Keamanan Password Produksi:** Saat ini autentikasi di `Pengguna::login()` dan `db_toko_ikan.sql` masih membandingkan plaintext untuk kemudahan pengujian tugas besar; disarankan beralih ke `password_hash()` dan `password_verify()` untuk deployment nyata.
> - 💡 **Pengembangan Lanjutan:** Menambahkan CSRF token pada seluruh form POST, pagination pada riwayat transaksi, ekspor struk/laporan ke PDF/CSV, serta mengimplementasikan modul `pembelian` & `ikan_mati` seperti pada rancangan ERD konseptual awal.

<br/>

---

<div align="center">

**Sultan Taman Ikan** — Sistem Katalog & Manajemen Toko Ikan Hias  
*Tugas Besar Pemrograman Lanjut & Basis Data (PLBD)*

<br/>

[![PHP Native](https://img.shields.io/badge/PHP-Native%20MVC-0e7490?style=flat-square)](PL%26DB/MVC/index.php)
[![MySQLi](https://img.shields.io/badge/Database-MySQLi-0ea5e9?style=flat-square)](PL%26DB/Data%20Base/db_toko_ikan.sql)
[![UI Theme](https://img.shields.io/badge/UI-Ocean%20Teal%20Theme-f59e0b?style=flat-square)](PL%26DB/MVC/View/style.css)

</div>
