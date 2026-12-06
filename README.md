# SIGMA — Sistem Informasi Gejolak Monitoring Harga

**SIGMA** adalah aplikasi web pemantauan, analisis, dan peringatan dini (*Early Warning System*) fluktuasi harga bahan kebutuhan pokok masyarakat yang dikembangkan di **Badan Pusat Statistik (BPS) Kabupaten Mojokerto (3516)** untuk mendukung Tim Pengendalian Inflasi Daerah (TPID).

Antarmuka publik SIGMA dibangun menggunakan **React 19 + TypeScript + INA Digital Design System (`@idds/react`)** melalui **Inertia.js v2**, sedangkan panel administrasi menggunakan **Filament v5**.

---

## Pembuat & Pengembang

- **Nama**: [**Mukhamad Aziz Firmansyah**](https://www.linkedin.com/in/mazizf13/)
- **Peran**: Asisten Pranata Komputer Maganghub Batch 1 (2026)
- **Instansi**: Badan Pusat Statistik (BPS) Kabupaten Mojokerto
- **Repository**: [github.com/ipds3516/sigma](https://github.com/ipds3516/sigma)

---

## Fitur Utama

### Halaman Publik
- **Dashboard (`/`)**
  - Pratinjau data berdasarkan tanggal (*Time Travel Mode*) dengan `DatePicker` IDDS.
  - Ringkasan *Early Warning System* (**Aman** `< 1,0%`, **Waspada** `1,0% – 2,9%`, **Siaga** `≥ 3,0%`).
  - Kartu **Top 3 Komoditas Paling Bergejolak** + grafik tren volatilitas 7 hari terakhir.
  - **Insight Harga** otomatis & ringkasan **Indeks Perkembangan Harga (IPH)**.
- **Perubahan Harga (`/perubahan-harga`)**
  - Daftar lengkap komoditas yang mengalami perubahan harga harian, dapat difilter per status (*Semua / Siaga / Waspada / Aman*) menggunakan `TabHorizontal` IDDS.
- **Laporan Khusus Bulog (`/laporan-bulog`)**
  - Pemantauan stabilitas harga **Beras Premium, Beras Medium, Beras SPHP Bulog, dan Minyakita** terhadap **HET Zona 1 / Nasional** (Kepka Bapanas No. 299 Tahun 2025 & Permendag No. 18/2024 – 43/2025).
  - Tabel komparasi harga antar 4 wilayah sekitar (*Kab. Mojokerto, Kab. Sidoarjo, Kab. Jombang, Kota Mojokerto*).
  - Grafik tren 30 hari dengan garis batas HET dinamis sesuai konfigurasi database.
- **Data Harga Harian (`/data-harga`)**
  - Matriks harga harian lengkap (`Harga`, `Δ Rp`, `Δ %`) dengan kolom komoditas sticky.
  - Filter rentang tanggal (`DatePicker`), multi-pilih komoditas searchable (`SelectDropdown`), pagination (`Pagination`), dan **Export CSV**.
- **Indeks Perkembangan Harga / IPH (`/iph`)**
  - Nilai IPH terbaru & ranking (*Nasional, Se-Jawa, Jawa Timur*), grafik perbandingan wilayah & tren historis, Top 3 komoditas penyumbang inflasi, serta tabel analitik mingguan dengan filter `MonthPicker` & `YearPicker`.
- **Tentang SIGMA (`/tentang`) & Panduan Pengembangan (`/pengembangan`)**
  - Latar belakang, fungsi utama, panduan *Early Warning System*, sertifikat resmi **HAKI** (pratinjau gambar + unduh `.pdf`), serta halaman khusus panduan developer.

### Panel Admin (`/admin`)
- Dibangun dengan **Filament v5.12** untuk pengelolaan data komoditas, ikon, wilayah, harga harian SP2KP, konfigurasi komoditas & HET Bulog, serta data IPH mingguan.

---

## Teknologi yang Digunakan

| Lapisan | Teknologi |
| --- | --- |
| **Backend** | PHP `^8.5`, Laravel `^13.44`, Inertia Laravel `^2.0` |
| **Admin Panel** | Filament `^5.12` |
| **Frontend** | React `^19`, TypeScript, Inertia React `^2.3`, Vite `^8` |
| **UI & Styling** | INA Digital Design System (`@idds/react`), Tailwind CSS `^4`, Tabler Icons (`@tabler/icons-react`) |
| **Visualisasi Data** | ApexCharts `^6.8` |

---

## Untuk Developer (For Developers)

Developer maupun instansi lain dipersilakan untuk mem-**fork**, mempelajari, atau mengadaptasi proyek ini untuk kebutuhan pemantauan harga daerah masing-masing.

> **Disarankan menggunakan Fork:** Jika ingin mengadaptasi SIGMA untuk kabupaten/kota atau instansi yang berbeda, silakan klik **Fork** di [github.com/ipds3516/sigma](https://github.com/ipds3516/sigma) ke akun GitHub Anda terlebih dahulu agar perubahan spesifik daerah Anda terkelola terpisah.

### 1. Prasyarat
- **PHP** >= `8.5` (ekstensi standar Laravel + `pdo_mysql` / `pdo_sqlite`)
- **Composer** >= `2.x`
- **Node.js** >= `18.x` & **npm**
- **MySQL / MariaDB** (atau SQLite untuk pengujian)
- **Standar Antarmuka**: **INA Digital Design System (`@idds/react`)** + Tailwind CSS v4

### 2. Fork, Clone & Instalasi Lokal
```bash
# 1. Fork repository dari https://github.com/ipds3516/sigma
# 2. Clone dari hasil fork Anda:
git clone https://github.com/<username-anda>/sigma.git
cd sigma

composer install
npm install

cp .env.example .env
php artisan key:generate
```

Sesuaikan konfigurasi database di `.env` (`DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), lalu jalankan:
```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

Build aset frontend atau jalankan mode development:
```bash
npm run build
composer dev
```
Aplikasi publik berjalan di `http://127.0.0.1:8000` dan panel admin Filament di `http://127.0.0.1:8000/admin`.

---

### 3. Integrasi API SP2KP (Kemendag RI)

SIGMA mengambil data harga langsung dari endpoint publik **SP2KP Kementerian Perdagangan RI** (`app/Services/Sp2kpService.php`), sehingga **tidak memerlukan API Key atau Token khusus**.

#### A. Endpoint yang Digunakan
1. **Master Varian Komoditas**
   - **Method & URL**: `GET https://api-sp2kp.kemendag.go.id/master/api/variant`
   - **Query Parameters**:
     - `take=9999`
     - `tipe_komoditas_id=1`
     - `is_public=true`
     - `sort=[{"selector":"nama","desc":false}]`
   - **Data yang diambil**: `id` (`sp2kp_variant_id`), `nama`, `kode`, `komoditas.nama`, `satuan.display`, `is_public`, `is_active`.

2. **Harga Harian per Varian & Kabupaten/Kota**
   - **Method & URL**: `POST https://api-sp2kp.kemendag.go.id/report/api/average-price/export-variant-daily-json` (Multipart Form)
   - **Payload Parameters**:
     - `start_date`: Tanggal awal (`Y-m-d`)
     - `end_date`: Tanggal akhir (`Y-m-d`)
     - `level`: `'3'` (Tingkat Kabupaten/Kota)
     - `variant_id`: ID varian dari SP2KP (`sp2kp_variant_id`)
     - `kode_provinsi`: `'35'` (Kode Provinsi Jawa Timur — ubah sesuai provinsi Anda)
     - `kode_kab_kota`: Kode Kabupaten/Kota (lihat tabel ID di bawah)
     - `skip_sat_sun`: `'true'`
     - `tipe_komoditas`: `'1'`

#### B. Daftar ID Wilayah (`kode_kab_kota` BPS / SP2KP)
| Kode Provinsi | Kode Kab/Kota (ID) | Nama Wilayah | Peran di SIGMA |
| --- | --- | --- | --- |
| `35` | `3516` | Kabupaten Mojokerto | Wilayah Utama (seluruh varian aktif) |
| `35` | `3515` | Kabupaten Sidoarjo | Pembanding Bulog & IPH |
| `35` | `3517` | Kabupaten Jombang | Pembanding Bulog & IPH |
| `35` | `3576` | Kota Mojokerto | Pembanding Bulog & IPH |

> Untuk mengadaptasi ke kabupaten/kota lain, ubah data `RegionSeeder` dan filter `kode_kab_kota` (`'3516'`) di controller/command sesuai kode BPS daerah Anda.

#### C. ID Varian Komoditas Khusus Bulog (`bulog:init`)
| `key_name` | `variant_id` (Lokal) | Komoditas | Batas HET Default (Zona 1) |
| --- | --- | --- | --- |
| `premium` | `7` | Beras Premium | Rp14.900 / kg |
| `medium` | `6` | Beras Medium | Rp13.500 / kg |
| `sphp` | `8` | Beras SPHP Bulog | Rp12.500 / kg |
| `minyakita` | `47` | Minyakita | Rp15.700 / liter |

#### D. Perintah Artisan & Cron Job
```bash
# 1. Sinkronisasi master varian komoditas (disarankan bulanan: 0 0 1 * *)
php artisan sp2kp:sync-variants

# 2. Inisialisasi master HET komoditas Bulog (sekali saat setup)
php artisan bulog:init

# 3. Sinkronisasi harga harian otomatis (disarankan harian: 0 6,7,9 * * *)
php artisan sp2kp:sync-prices

# 4. Import harga historis berdasarkan rentang tanggal
php artisan sp2kp:import-prices --start=2026-01-01 --end=2026-12-31

# 5. Backfill harga Bulog 30 hari terakhir untuk wilayah pembanding
php artisan sp2kp:backfill-bulog --days=30
```

---

## Pengujian & Pemeriksaan Tipe

```bash
# Cek TypeScript
npx tsc --noEmit

# Jalankan Feature Test (Halaman Publik & Panel Admin Filament)
php artisan test tests/Feature/DashboardControllerTest.php tests/Feature/PriceDataControllerTest.php tests/Feature/IphTest.php tests/Feature/FilamentAdminTest.php tests/Feature/AdminTableTest.php
```

---

## Kontribusi & Pengembangan Lanjut

Di bawah lisensi **MIT**, siapa pun diperbolehkan untuk menggunakan, memodifikasi, mengembangkan ulang, maupun menyesuaikan aplikasi SIGMA untuk kebutuhan daerah/satuan kerja masing-masing.

- **Saran Fitur & Laporan Bug**: Silakan buka [**GitHub Issues**](https://github.com/ipds3516/sigma/issues) untuk mengusulkan fitur baru, melaporkan kendala, atau berdiskusi mengenai integrasi data.
- **Kontribusi Kode (*Pull Request*)**:
  1. **Fork** repository ini.
  2. Buat branch baru untuk fitur atau perbaikan Anda (`git checkout -b fitur/nama-fitur`).
  3. Commit perubahan dengan pesan yang jelas dan pastikan pengujian (`npx tsc --noEmit` & `php artisan test`) berjalan baik.
  4. Ajukan **Pull Request** ke branch `main`.

---

## Hak Kekayaan Intelektual (HAKI) & Lisensi

1. **Hak Kekayaan Intelektual (HAKI)**:
   - Terdaftar resmi pada **Direktorat Jenderal Kekayaan Intelektual (DJKI), Kementerian Hukum Republik Indonesia** dengan **Surat Pencatatan Ciptaan Nomor `001614153`** (Nomor Permohonan `EC002026228480`, 12 November 2026).
   - **Judul Ciptaan**: *SIGMA : Sistem Informasi Gejolak Harga* (Jenis: *Program Komputer*).
   - **Pemegang Hak Cipta**: **Badan Pusat Statistik (BPS) Kabupaten Mojokerto** (pelindungan berlaku selama 50 tahun sejak pengumuman pertama pada 14 Agustus 2026).
   - Salinan sertifikat tersedia di `public/dokumen/HAKI_SIGMA.pdf`.
2. **Lisensi Kode Sumber ([`LICENSE`](LICENSE) — MIT License)**:
   - Kode sumber proyek ini berlisensi **MIT License** (`Copyright (c) 2026 BPS Kabupaten Mojokerto (Mukhamad Aziz Firmansyah)`), sehingga dapat di-fork, dimodifikasi, dan didistribusikan dengan syarat:
     - Tetap menyertakan file [`LICENSE`](LICENSE) beserta pemberitahuan hak cipta dan atribusi pembuat ([**Mukhamad Aziz Firmansyah**](https://www.linkedin.com/in/mazizf13/) — Asisten Pranata Komputer Maganghub Batch 1, 2026 — BPS Kabupaten Mojokerto).
     - Tidak menggunakan nama, logo, atau identitas resmi **BPS Kabupaten Mojokerto** untuk produk turunan tanpa izin tertulis.
