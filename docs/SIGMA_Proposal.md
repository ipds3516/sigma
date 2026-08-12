# PROPOSAL PENGEMBANGAN SIGMA

## Sistem Informasi Gejolak Monitoring Harga

**Instansi:** Badan Pusat Statistik Kabupaten Mojokerto\
**Wilayah utama:** Kabupaten Mojokerto\
**Sumber data harga:** SP2KP Kementerian Perdagangan

------------------------------------------------------------------------

## 1. Latar Belakang

Perubahan harga komoditas kebutuhan pokok perlu dipantau secara berkala
untuk mengetahui komoditas yang mengalami gejolak harga dan mendukung
proses deteksi dini. Data harga dari Sistem Pemantauan Pasar dan
Kebutuhan Pokok (SP2KP) Kementerian Perdagangan dapat menjadi salah satu
sumber data utama untuk melakukan monitoring harga di Kabupaten
Mojokerto.

Di sisi lain, Indeks Perkembangan Harga (IPH) memberikan gambaran
perkembangan harga secara agregat pada suatu wilayah dan periode
tertentu. Informasi IPH Kabupaten Mojokerto juga perlu dilihat secara
komparatif dengan wilayah sekitar, yaitu Kabupaten Sidoarjo, Kabupaten
Jombang, dan Kota Mojokerto.

Oleh karena itu, diperlukan sebuah sistem informasi yang
mengintegrasikan data harga harian SP2KP dengan data IPH sehingga
informasi monitoring harga dapat disajikan secara terpusat, mudah
dipahami, dan dapat digunakan sebagai bahan pemantauan serta early
warning.

Sistem tersebut diberi nama **SIGMA (Sistem Informasi Gejolak Monitoring
Harga)**.

------------------------------------------------------------------------

## 2. Tujuan

SIGMA dikembangkan untuk:

1.  Menyediakan dashboard monitoring harga komoditas kebutuhan pokok di
    Kabupaten Mojokerto.
2.  Mengidentifikasi komoditas dengan perubahan harga harian terbesar.
3.  Menampilkan tren harga komoditas selama tujuh hari data terakhir.
4.  Menyediakan informasi peringatan dini berdasarkan perubahan harga.
5.  Menyediakan data harga historis yang dapat difilter berdasarkan
    periode dan komoditas.
6.  Menyediakan fasilitas pengunduhan data dan laporan.
7.  Menampilkan IPH Kabupaten Mojokerto.
8.  Membandingkan IPH Kabupaten Mojokerto dengan Kabupaten Sidoarjo,
    Kabupaten Jombang, dan Kota Mojokerto.
9.  Mengotomatisasi pengambilan data harga dari SP2KP pada hari kerja.
10. Menyediakan panel administrasi untuk pengelolaan data IPH dan
    monitoring sinkronisasi.

------------------------------------------------------------------------

## 3. Ruang Lingkup

### 3.1 Monitoring Harga

Wilayah utama monitoring harga adalah:

-   Kabupaten Mojokerto
-   Kode kabupaten/kota: `3516`
-   Kode provinsi Jawa Timur: `35`

Data harga berasal dari API SP2KP dan mencakup variant kebutuhan pokok
yang tersedia pada master variant SP2KP.

### 3.2 Monitoring IPH

IPH dikelola untuk empat wilayah:

  Wilayah                 Kode Peran
  --------------------- ------ ---------------
  Kabupaten Sidoarjo      3515 Pembanding
  Kabupaten Mojokerto     3516 Wilayah utama
  Kabupaten Jombang       3517 Pembanding
  Kota Mojokerto          3576 Pembanding

Kabupaten Mojokerto menjadi fokus utama sistem, sedangkan tiga wilayah
lainnya digunakan untuk analisis komparatif IPH.

### 3.3 Administrasi

Dashboard publik dapat diakses tanpa login.

Akses administrator digunakan untuk pengelolaan data IPH dan fungsi
administratif melalui Filament.

------------------------------------------------------------------------

## 4. Konsep Sistem

SIGMA menggunakan dua kelompok data utama:

### A. Data Harga

Data harga diambil dari SP2KP secara otomatis dan disimpan ke database
SIGMA.

Alur:

`SP2KP → Laravel Scheduler → SP2KP Service → Database → Dashboard`

### B. Data IPH

Data IPH dimasukkan atau dikelola oleh administrator melalui panel
admin.

Alur:

`Admin → Filament → Database → Dashboard`

------------------------------------------------------------------------

## 5. Indikator Utama

### 5.1 Gejolak Harga Harian

Gejolak harga ditentukan berdasarkan magnitude perubahan harga:

`ABS(persentase perubahan harga)`

Tiga komoditas dengan nilai magnitude terbesar pada tanggal data terbaru
ditampilkan pada dashboard utama.

### 5.2 Tren Harga

Dashboard menampilkan perkembangan harga tiga komoditas paling
bergejolak selama tujuh tanggal data terakhir yang tersedia.

### 5.3 IPH

Dashboard menampilkan:

-   nilai IPH terbaru Kabupaten Mojokerto,
-   perubahan terhadap periode sebelumnya,
-   tren IPH,
-   perbandingan IPH empat wilayah,
-   ranking wilayah berdasarkan IPH.

### 5.4 Early Warning

Status peringatan dini ditentukan berdasarkan magnitude perubahan harga.
Nilai ambang batas harus dapat dikonfigurasi sehingga tidak dikunci
secara permanen pada kode aplikasi.

Contoh nilai awal:

-   `< 1%` → Aman
-   `1% sampai < 2%` → Waspada
-   `>= 2%` → Siaga

Nilai tersebut merupakan konfigurasi awal dan dapat disesuaikan
berdasarkan arahan BPS Kabupaten Mojokerto.

------------------------------------------------------------------------

## 6. Manfaat

SIGMA diharapkan dapat:

-   mempercepat pemantauan perkembangan harga,
-   mempermudah identifikasi komoditas yang mengalami gejolak,
-   menyediakan informasi historis dalam satu sistem,
-   membantu proses early warning,
-   memberikan konteks perkembangan IPH melalui perbandingan wilayah,
-   mengurangi kebutuhan pengambilan data SP2KP secara manual,
-   menyediakan informasi yang mudah dipahami oleh pengguna publik
    maupun administrator.

------------------------------------------------------------------------

## 7. Teknologi

Teknologi yang direncanakan:

-   Laravel
-   Laravel Blade
-   Tailwind CSS
-   Alpine.js
-   ApexCharts atau Chart.js
-   Filament
-   MySQL
-   Laravel Scheduler
-   Laravel Queue jika diperlukan
-   REST API SP2KP

Frontend publik **tidak menggunakan React**. Dashboard dibuat
menggunakan Laravel Blade dengan Alpine.js untuk interaksi ringan.

------------------------------------------------------------------------

## 8. Akses Pengguna

### Publik

Tidak membutuhkan login.

Dapat mengakses:

-   Dashboard
-   Harga Harian
-   Indeks Mingguan
-   Perbandingan IPH
-   Peta Harga
-   Peringatan Dini
-   Laporan
-   Tentang SIGMA

### Administrator

Mengakses panel:

`/admin`

Fungsi utama:

-   mengelola IPH,
-   mengelola wilayah,
-   melihat data harga,
-   memantau sinkronisasi SP2KP,
-   melihat log sinkronisasi.

------------------------------------------------------------------------

## 9. Hasil yang Diharapkan

Hasil akhir berupa aplikasi web SIGMA yang memiliki:

1.  Dashboard monitoring harga.
2.  Integrasi otomatis dengan SP2KP.
3.  Penyimpanan histori harga.
4.  Analisis gejolak harga.
5.  Grafik harga tujuh hari.
6.  Early warning.
7.  Dashboard IPH.
8.  Perbandingan IPH empat wilayah.
9.  Admin panel berbasis Filament.
10. Fitur filter dan download data.
11. Sistem scheduler untuk sinkronisasi data.

------------------------------------------------------------------------

## 10. Batasan

1.  Data harga bergantung pada ketersediaan dan pembaruan data SP2KP.
2.  SP2KP bukan sumber data streaming sehingga SIGMA menggunakan
    pendekatan near real-time melalui sinkronisasi berkala.
3.  Pembaruan harga diperkirakan dilakukan pada hari kerja sehingga
    scheduler perlu menangani akhir pekan, hari libur, dan keterlambatan
    pembaruan.
4.  IPH pada tahap awal dikelola melalui input administrator.
5.  Perhitungan dan threshold early warning harus dapat disesuaikan
    dengan metodologi atau arahan resmi yang digunakan BPS Kabupaten
    Mojokerto.
