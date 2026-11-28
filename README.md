# SIGMA — Sistem Informasi Gejolak Monitoring Harga

**SIGMA** adalah aplikasi web pemantauan, analisis, dan peringatan dini (*Early Warning System*) fluktuasi harga bahan kebutuhan pokok masyarakat yang dikembangkan oleh **Badan Pusat Statistik (BPS) Kabupaten Mojokerto (3516)** untuk mendukung Tim Pengendalian Inflasi Daerah (TPID).

Antarmuka publik SIGMA dibangun menggunakan **React + TypeScript + INA Digital Design System (`@idds/react`)** melalui **Inertia.js v2**, sedangkan panel administrasi menggunakan **Filament v5**.

---

## Fitur Utama

### Halaman Publik (React + INA Digital Design System)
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
- **Tentang SIGMA (`/tentang`)**
  - Latar belakang, fungsi utama, dan panduan klasifikasi *Early Warning System*.

### Pengalaman Pengguna & Responsivitas
- **Full komponen `@idds/react`** dengan tema oranye SIGMA dan **Light / Dark Mode** (*Slate Charcoal*) via `<ThemeToggle />`.
- **Navigasi Instan**: Inertia *Persistent Layout*, *Eager Page Resolution*, dan *Prefetch on Hover/Touch*.
- **Responsif Multi-Layar**:
  - **Mobile & Tablet**: *Fixed Bottom Navigation Bar* + nama komoditas tabel otomatis wrap agar kolom harga tetap terlihat.
  - **Desktop**: *Sticky Collapsible Sidebar*.
  - **Monitor Besar & Smart TV (Full HD / 2K / 4K)**: Layout *fluid full-width*, skala tipografi adaptif (`rem`), dan auto-resize grafik (`ResizeObserver`).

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

## Prasyarat

- **PHP** >= `8.5` (dengan ekstensi standar Laravel + PDO MySQL/SQLite)
- **Composer** >= `2.x`
- **Node.js** >= `18.x` & **npm**
- **MySQL / MariaDB** (atau SQLite untuk pengujian)

---

## Instalasi & Menjalankan Secara Lokal

1. **Clone repository & masuk ke direktori proyek**
   ```bash
   git clone <repository-url> sigma
   cd sigma
   ```

2. **Install dependensi PHP & JavaScript**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) pada file `.env`.

4. **Migrasi database & buat symlink storage** *(wajib agar ikon komoditas tampil)*
   ```bash
   php artisan migrate
   php artisan storage:link
   ```

5. **Build aset frontend (Production)**
   ```bash
   npm run build
   ```

6. **Jalankan mode Development**
   ```bash
   composer dev
   ```
   Aplikasi publik dapat diakses di `http://127.0.0.1:8000` dan panel admin Filament di `http://127.0.0.1:8000/admin`.

---

## Pengujian & Pemeriksaan Tipe

- **Cek TypeScript**:
  ```bash
  npx tsc --noEmit
  ```
- **Jalankan Feature Test (Publik & Filament Admin)**:
  ```bash
  php artisan test tests/Feature/DashboardControllerTest.php tests/Feature/PriceDataControllerTest.php tests/Feature/IphTest.php tests/Feature/FilamentAdminTest.php tests/Feature/AdminTableTest.php
  ```

---

## Struktur Direktori Utama

```text
app/
├── Filament/           # Resource, Page, & Widget Panel Admin Filament
├── Http/
│   ├── Controllers/    # DashboardController, PriceDataController, IphController, BulogController
│   └── Middleware/     # HandleInertiaRequests (shared appMeta)
├── Models/             # DailyPrice, Variant, Region, IphIndex, BulogCommodity, SyncLog
└── Services/           # PriceAnalysisService, PriceInsightService, IphService
resources/
├── css/app.css         # Tailwind v4 + token IDDS + tema oranye & dark mode
├── views/app.blade.php # Root template Inertia
└── js/
    ├── app.tsx         # Entry point React + Inertia Persistent Layout
    ├── Layouts/        # AppLayout.tsx (Desktop sticky sidebar & Mobile bottom nav)
    ├── Components/     # DateFilterBar, CommodityVolatilityCard, IphSummarySection, ApexChart, EmptyStateCard
    ├── Pages/          # Dashboard, PerubahanHarga, LaporanBulog, DataHarga, Iph, Tentang
    ├── types/          # Definisi TypeScript (sigma.ts)
    └── utils/          # Formatter Rupiah, desimal, & tanggal Indonesia
```

---

## Lisensi & Pengembang

Dikembangkan oleh **Badan Pusat Statistik (BPS) Kabupaten Mojokerto** untuk mendukung program pengendalian inflasi daerah.
