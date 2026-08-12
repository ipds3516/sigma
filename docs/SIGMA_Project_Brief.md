# PROJECT BRIEF --- SIGMA

## Sistem Informasi Gejolak Monitoring Harga

> **Status:** Draft baseline\
> **Wilayah utama:** Kabupaten Mojokerto\
> **Versi:** 1.0

------------------------------------------------------------------------

# 1. Project Overview

**SIGMA (Sistem Informasi Gejolak Monitoring Harga)** adalah aplikasi
web monitoring harga dan early warning yang berfokus pada Kabupaten
Mojokerto.

SIGMA mengintegrasikan data harga harian dari SP2KP Kementerian
Perdagangan dengan data IPH yang dikelola administrator.

Fokus sistem:

-   monitoring harga Kabupaten Mojokerto,
-   identifikasi gejolak harga,
-   tren harga,
-   early warning,
-   monitoring IPH,
-   perbandingan IPH empat wilayah,
-   histori dan download data.

------------------------------------------------------------------------

# 2. Core Principle

Ada dua domain data yang harus dipisahkan:

## Domain A --- Harga

**Wilayah:** Kabupaten Mojokerto (`3516`)

**Sumber:** SP2KP API

Data harga digunakan untuk:

-   Top 3 gejolak harga harian,
-   grafik tujuh hari,
-   harga harian,
-   peringatan dini,
-   histori harga,
-   laporan.

## Domain B --- IPH

**Wilayah:**

-   Kabupaten Sidoarjo (`3515`)
-   Kabupaten Mojokerto (`3516`) --- PRIMARY
-   Kabupaten Jombang (`3517`)
-   Kota Mojokerto (`3576`)

IPH digunakan untuk:

-   nilai IPH terbaru,
-   tren IPH,
-   perbandingan antarwilayah,
-   ranking IPH.

**Jangan mencampurkan wilayah harga dan IPH.**

------------------------------------------------------------------------

# 3. Technology Stack

## Backend

-   Laravel

## Public Frontend

-   Laravel Blade
-   Tailwind CSS
-   Alpine.js

## Charts

-   ApexCharts atau Chart.js

## Admin

-   Filament

## Database

-   MySQL

## Background Processing

-   Laravel Scheduler
-   Laravel Queue jika diperlukan

## External Data

-   SP2KP REST API

### Important

Public frontend **tidak menggunakan React**.

------------------------------------------------------------------------

# 4. User Roles

## Public User

Tidak membutuhkan authentication.

Akses:

-   Dashboard
-   Harga Harian
-   Indeks Mingguan
-   Perbandingan IPH
-   Peta Harga
-   Peringatan Dini
-   Laporan
-   Tentang SIGMA

## Administrator

Authentication melalui Filament.

URL:

`/admin`

Hak akses:

-   CRUD IPH
-   melihat data harga
-   melihat variant
-   melihat log sinkronisasi
-   melihat status sinkronisasi
-   mengelola konfigurasi threshold jika fitur tersebut diaktifkan

------------------------------------------------------------------------

# 5. Public Navigation

Sidebar:

1.  Dashboard
2.  Harga Harian
3.  Indeks Mingguan
4.  Peta Harga
5.  Peringatan Dini
6.  Laporan
7.  Tentang SIGMA

------------------------------------------------------------------------

# 6. Dashboard

## Header

Menampilkan:

-   SIGMA
-   Sistem Informasi Gejolak Monitoring Harga
-   Kabupaten Mojokerto
-   tanggal data terakhir
-   waktu update terakhir

------------------------------------------------------------------------

## Section A --- Top 3 Gejolak Harga

Tampilkan tiga variant dengan nilai:

`ABS(persentase_perubahan)`

terbesar pada tanggal data terbaru.

Setiap card menampilkan:

-   nama komoditas,
-   harga terbaru,
-   satuan,
-   harga sebelumnya,
-   delta harga,
-   persentase perubahan,
-   status naik/turun.

Contoh:

`Cabai Merah Keriting`

`Rp33.881/kg`

`▲ 1,06%`

------------------------------------------------------------------------

## Section B --- Grafik Harga 7 Hari

Gunakan tiga komoditas yang menjadi Top 3 pada tanggal data terbaru.

Tampilkan harga berdasarkan **tujuh tanggal data terakhir yang
tersedia**, bukan tujuh tanggal kalender secara paksa.

Jika terdapat weekend atau tanggal tanpa data, jangan mengisi harga
dengan `0`.

------------------------------------------------------------------------

## Section C --- IPH

Tampilkan:

-   nilai IPH Kabupaten Mojokerto,
-   perubahan terhadap periode sebelumnya,
-   status,
-   tren.

------------------------------------------------------------------------

## Section D --- Perbandingan IPH

Bandingkan:

-   Kabupaten Sidoarjo
-   Kabupaten Mojokerto
-   Kabupaten Jombang
-   Kota Mojokerto

Kabupaten Mojokerto harus mendapatkan visual emphasis sebagai wilayah
utama.

------------------------------------------------------------------------

## Section E --- Early Warning

Tampilkan daftar komoditas dengan status:

-   Aman
-   Waspada
-   Siaga

Status berdasarkan:

`ABS(persentase_perubahan)`

Threshold harus configurable.

Default awal:

-   `< 1%` = Aman
-   `1% sampai < 2%` = Waspada
-   `>= 2%` = Siaga

------------------------------------------------------------------------

# 7. Harga Harian

Halaman harga harian menggunakan data dari database SIGMA.

Filter:

-   tanggal awal,
-   tanggal akhir,
-   variant/komoditas.

Fitur:

-   tabel,
-   pagination,
-   sorting,
-   filtering,
-   download CSV,
-   download Excel.

Data utama hanya untuk:

`kode_provinsi = 35`

`kode_kab_kota = 3516`

------------------------------------------------------------------------

# 8. IPH / Indeks Mingguan

Halaman IPH harus memiliki dua perspektif:

## A. Kabupaten Mojokerto

Menampilkan:

-   IPH terbaru,
-   perubahan,
-   histori,
-   grafik tren.

## B. Perbandingan Empat Wilayah

Menampilkan:

-   Kabupaten Sidoarjo
-   Kabupaten Mojokerto
-   Kabupaten Jombang
-   Kota Mojokerto

Fitur:

-   comparison cards,
-   line chart,
-   ranking,
-   tabel perbandingan.

Kabupaten Mojokerto diberi emphasis.

------------------------------------------------------------------------

# 9. Data Wilayah

Wilayah IPH:

  Nama                    Provinsi   Kabupaten/Kota Role
  --------------------- ---------- ---------------- ------------
  Kabupaten Sidoarjo            35             3515 comparison
  Kabupaten Mojokerto           35             3516 primary
  Kabupaten Jombang             35             3517 comparison
  Kota Mojokerto                35             3576 comparison

Parameter `is_nasional=true` pada request SP2KP merupakan parameter API
dan bukan role wilayah di database.

------------------------------------------------------------------------

# 10. SP2KP Integration

## 10.1 Master Variant

Endpoint:

`GET https://api-sp2kp.kemendag.go.id/master/api/variant`

Parameter:

-   `take=9999`
-   `tipe_komoditas_id=1`
-   `is_public=true`
-   sort berdasarkan `nama` ascending.

SIGMA harus mengambil variant dari endpoint tersebut dan menyimpannya ke
database.

Jangan hard-code daftar variant sebagai satu-satunya sumber.

------------------------------------------------------------------------

# 11. Daily Price API

Endpoint:

`POST https://api-sp2kp.kemendag.go.id/report/api/average-price/export-variant-daily-json`

Parameter:

-   `start_date`
-   `end_date`
-   `level=3`
-   `variant_id`
-   `kode_provinsi=35`
-   `kode_kab_kota=3516`
-   `skip_sat_sun=true`
-   `tipe_komoditas=undefined`

Request menggunakan `multipart/form-data`.

API dapat mengembalikan:

-   `data = null`, atau
-   array data wilayah yang berisi `daftarHarga`.

SIGMA harus menangani kedua kondisi tersebut tanpa membuat aplikasi
error.

------------------------------------------------------------------------

# 12. Price Data Pipeline

Arsitektur:

`SP2KP → Scheduler → Sp2kpService → Database → Analysis → Dashboard`

Public user tidak boleh membuat request langsung ke SP2KP setiap kali
membuka dashboard.

Dashboard membaca data dari database SIGMA.

------------------------------------------------------------------------

# 13. Synchronization Schedule

Target:

**Hari kerja sekitar 10:15 WIB.**

Karena SP2KP dapat terlambat memperbarui data, desain scheduler harus
mendukung retry.

Contoh:

-   10:15 WIB --- primary sync
-   10:30 WIB --- retry jika belum ada data baru
-   10:45 WIB --- retry jika masih belum tersedia

Jangan menganggap weekend sebagai error.

Scheduler harus dapat membedakan:

-   data sudah tersedia,
-   data belum tersedia,
-   API error,
-   request gagal,
-   variant tidak memiliki data.

------------------------------------------------------------------------

# 14. Price Change Calculation

Jangan menjadikan endpoint `generate-perbandingan-harga` sebagai sumber
utama perhitungan harga Kabupaten Mojokerto.

SIGMA menyimpan harga mentah harian.

Perubahan dihitung dari data internal:

`delta_harga = harga_hari_ini - harga_sebelumnya`

`persentase_perubahan = ((harga_hari_ini - harga_sebelumnya) / harga_sebelumnya) × 100`

Gunakan tanggal data sebelumnya yang tersedia.

Contoh:

Jika Jumat adalah tanggal data terakhir sebelum Senin, maka Senin
dibandingkan dengan Jumat, bukan Sabtu/Minggu.

------------------------------------------------------------------------

# 15. Top 3 Volatility

Ranking:

`ORDER BY ABS(persentase_perubahan) DESC`

`LIMIT 3`

Jangan ranking hanya berdasarkan delta Rupiah karena satuan dan skala
harga antarvariant berbeda.

------------------------------------------------------------------------

# 16. Comparison Price Endpoint

Endpoint:

`POST https://api-sp2kp.kemendag.go.id/report/api/average-price/generate-perbandingan-harga`

Payload yang ditemukan:

-   `tanggal`
-   `tanggal_pembanding`
-   `kode_provinsi`

Endpoint ini tidak menerima `kode_kab_kota`.

Karena itu endpoint tersebut **bukan sumber utama harga Kabupaten
Mojokerto**.

Boleh digunakan sebagai referensi atau cross-check jika diperlukan.

------------------------------------------------------------------------

# 17. Database

Minimal tables:

-   `regions`
-   `variants`
-   `daily_prices`
-   `iph_indices`
-   `sync_logs`
-   `users`

------------------------------------------------------------------------

# 18. regions

Fields:

-   `id`
-   `kode_provinsi`
-   `kode_kab_kota`
-   `nama`
-   `is_primary`
-   timestamps

Primary region:

`3516 — Kabupaten Mojokerto`

------------------------------------------------------------------------

# 19. variants

Fields:

-   `id`
-   `sp2kp_variant_id`
-   `nama`
-   `kode`
-   `komoditas`
-   `satuan`
-   `is_public`
-   `is_active`
-   timestamps

`sp2kp_variant_id` harus unique.

------------------------------------------------------------------------

# 20. daily_prices

Fields:

-   `id`
-   `variant_id`
-   `region_id`
-   `tanggal`
-   `harga`
-   `source`
-   timestamps

Unique constraint:

`variant_id + region_id + tanggal`

Harga Kabupaten Mojokerto menggunakan `region_id` yang mengarah ke kode
`3516`.

------------------------------------------------------------------------

# 21. iph_indices

Fields:

-   `id`
-   `region_id`
-   `periode_mulai`
-   `periode_akhir`
-   `minggu`
-   `nilai_iph`
-   `status`
-   `keterangan`
-   `created_by`
-   timestamps

Admin memasukkan data IPH melalui Filament.

Perubahan terhadap periode sebelumnya sebaiknya dihitung oleh aplikasi
apabila data sebelumnya tersedia, bukan diinput manual.

------------------------------------------------------------------------

# 22. sync_logs

Fields:

-   `id`
-   `tanggal`
-   `status`
-   `total_variant`
-   `total_data`
-   `started_at`
-   `finished_at`
-   `error_message`
-   timestamps

Status contoh:

-   `running`
-   `success`
-   `partial`
-   `failed`

------------------------------------------------------------------------

# 23. Service Layer

Jangan melakukan request SP2KP langsung dari Controller.

Minimal service:

-   `Sp2kpService`
-   `PriceAnalysisService`
-   `IphService`

Controller harus menggunakan service.

Contoh:

`DashboardController → PriceAnalysisService → DailyPrice Model`

`SyncSp2kpPricesCommand → Sp2kpService → DailyPrice Model`

------------------------------------------------------------------------

# 24. Admin Panel

Filament resources minimal:

-   IPH
-   Regions
-   Variants
-   Sync Logs

Admin dapat:

### IPH

-   list
-   create
-   edit
-   delete
-   filter wilayah
-   filter periode

### Sync Logs

Read-only monitoring:

-   tanggal sync,
-   status,
-   jumlah variant,
-   jumlah data,
-   durasi,
-   error.

------------------------------------------------------------------------

# 25. Reports

Laporan publik harus dapat:

-   memilih tanggal awal,
-   memilih tanggal akhir,
-   memilih variant,
-   melihat data,
-   download CSV,
-   download Excel.

Download harus menggunakan data database SIGMA, bukan request ulang ke
SP2KP setiap kali user mengunduh.

------------------------------------------------------------------------

# 26. Non-Functional Requirements

## Performance

Dashboard harus membaca data dari database lokal SIGMA.

## Reliability

Kegagalan API SP2KP tidak boleh menyebabkan public dashboard down.

## Maintainability

Integrasi SP2KP harus terisolasi pada service layer.

## Security

-   Admin routes wajib authentication.
-   Public routes tidak membutuhkan login.
-   Validasi seluruh input admin.
-   CSRF protection Laravel.
-   Jangan menyimpan credential/API secret di source code.

## Responsive

Dashboard harus usable pada:

-   desktop,
-   tablet,
-   mobile.

------------------------------------------------------------------------

# 27. UI Direction

Gaya visual:

-   profesional,
-   pemerintahan,
-   data-centric,
-   modern,
-   clean,
-   mudah dibaca.

Warna utama dapat menggunakan identitas visual BPS/SIGMA, tetapi jangan
memenuhi seluruh layar dengan satu warna.

Gunakan hierarchy visual yang jelas:

-   primary,
-   success,
-   warning,
-   danger,
-   neutral.

Chart harus sederhana dan tidak overloaded.

------------------------------------------------------------------------

# 28. Important Data Rules

1.  Harga utama hanya Kabupaten Mojokerto.
2.  IPH mencakup empat wilayah.
3.  Kabupaten Mojokerto adalah primary region.
4.  Bawang Putih Honan dan Bawang Putih Kating tetap variant terpisah.
5.  Jangan menggabungkan variant tanpa requirement eksplisit.
6.  Jangan mengisi data kosong dengan `0`.
7.  Weekend tidak dianggap sebagai harga nol.
8.  Gunakan tanggal data terakhir yang tersedia untuk perbandingan.
9.  Variant dari master SP2KP tidak boleh seluruhnya di-hard-code.
10. API error tidak boleh menghapus histori data yang sudah tersimpan.

------------------------------------------------------------------------

# 29. Development Rules for AI Coding Agent

Antigravity harus:

1.  Membaca `PROJECT_BRIEF.md` sebelum melakukan perubahan.
2.  Jangan mengubah stack teknologi tanpa persetujuan.
3.  Jangan mengganti Blade dengan React.
4.  Jangan mengimplementasikan semua fitur sekaligus.
5.  Implementasi harus dilakukan bertahap.
6.  Setelah setiap tahap, jalankan test yang relevan.
7.  Jangan menghapus data atau migration yang sudah dibuat tanpa alasan
    dan persetujuan.
8.  Jangan hard-code credential.
9.  Jangan membuat dummy data sebagai pengganti integrasi SP2KP tanpa
    menandainya secara jelas.
10. Jika ada requirement ambigu, dokumentasikan dan minta keputusan
    sebelum membuat asumsi yang berdampak pada database atau business
    logic.

------------------------------------------------------------------------

# 30. Definition of Done --- MVP

MVP dianggap selesai jika:

-   [ ] Laravel project berjalan.
-   [ ] Database migrations berjalan.
-   [ ] Master variant SP2KP berhasil disinkronkan.
-   [ ] Harga Kabupaten Mojokerto berhasil disinkronkan.
-   [ ] Histori harga tersimpan tanpa duplicate.
-   [ ] Scheduler berjalan.
-   [ ] Sync log tersedia.
-   [ ] Dashboard publik dapat dibuka tanpa login.
-   [ ] Top 3 gejolak harga tampil.
-   [ ] Grafik 7 hari tampil.
-   [ ] Halaman harga harian tersedia.
-   [ ] Filter tanggal berfungsi.
-   [ ] Download CSV/Excel berfungsi.
-   [ ] IPH dapat dikelola dari Filament.
-   [ ] Perbandingan IPH empat wilayah tampil.
-   [ ] Admin authentication berfungsi.
-   [ ] Responsive layout tersedia.
-   [ ] Basic error handling dan logging tersedia.

------------------------------------------------------------------------

# 31. Out of Scope untuk MVP

Fitur berikut tidak wajib pada tahap pertama:

-   mobile application,
-   React frontend,
-   WebSocket real-time,
-   predictive machine learning,
-   automated IPH ingestion,
-   complex GIS mapping,
-   multi-level user permissions,
-   public user accounts.

Fitur tersebut dapat dipertimbangkan pada fase lanjutan.
