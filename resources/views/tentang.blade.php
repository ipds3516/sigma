@extends('layouts.app')

@section('title', 'Tentang SIGMA')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="bg-blue-600 px-8 py-10 text-white text-center">
            <h1 class="text-3xl font-bold mb-2">Sistem Informasi Gejolak Monitoring Harga (SIGMA)</h1>
            <p class="text-blue-100 text-lg">Badan Pusat Statistik (BPS) Kabupaten Mojokerto</p>
        </div>

        <div class="p-8 prose prose-blue max-w-none text-gray-700">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Latar Belakang</h2>
            <p class="mb-4">
                <strong>SIGMA</strong> dikembangkan oleh Badan Pusat Statistik (BPS) Kabupaten Mojokerto sebagai wujud komitmen dan dukungan penuh terhadap upaya pemerintah daerah dalam memantau, menganalisis, serta memitigasi fluktuasi harga bahan kebutuhan pokok masyarakat secara tepat waktu (<em>real-time</em>) dan akurat.
            </p>
            <p class="mb-6">
                Melalui integrasi data harian dari SP2KP (Sistem Pemantauan Pasar dan Kebutuhan Pokok), SIGMA memberikan kemudahan bagi Tim Pengendalian Inflasi Daerah (TPID) dan pembuat kebijakan untuk mendeteksi gejolak harga sejak dini dan merumuskan langkah strategis demi menjaga stabilitas inflasi di Kabupaten Mojokerto.
            </p>

            <h2 class="text-2xl font-bold text-gray-900 mb-4">Fungsi Utama</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-blue-50 p-5 rounded-lg border border-blue-100">
                    <h3 class="text-lg font-bold text-blue-800 mb-2 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        Dasbor & Perubahan Harga
                    </h3>
                    <p class="text-sm text-blue-900">Menampilkan daftar komoditas yang mengalami gejolak harga harian secara <em>real-time</em>, diklasifikasikan ke dalam status Siaga, Waspada, atau Aman.</p>
                </div>

                <div class="bg-blue-50 p-5 rounded-lg border border-blue-100">
                    <h3 class="text-lg font-bold text-blue-800 mb-2 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        Laporan Khusus Bulog
                    </h3>
                    <p class="text-sm text-blue-900">Pemantauan khusus terhadap harga Beras dan Minyakita. Dilengkapi komparasi Harga Eceran Tertinggi (HET) serta perbandingan tren dengan wilayah tetangga (Sidoarjo, Jombang).</p>
                </div>

                <div class="bg-blue-50 p-5 rounded-lg border border-blue-100">
                    <h3 class="text-lg font-bold text-blue-800 mb-2 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Analisis IPH Mingguan
                    </h3>
                    <p class="text-sm text-blue-900">Menyajikan evaluasi Indeks Perkembangan Harga (IPH) mingguan untuk mengidentifikasi komoditas utama yang sedang menjadi pendorong (penyumbang) inflasi daerah.</p>
                </div>

                <div class="bg-blue-50 p-5 rounded-lg border border-blue-100">
                    <h3 class="text-lg font-bold text-blue-800 mb-2 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        Data Harga Historis
                    </h3>
                    <p class="text-sm text-blue-900">Menyediakan rekam jejak fluktuasi harga dalam bentuk matriks data harian. Memudahkan pencarian historis komoditas tertentu serta bisa diekspor ke dalam format CSV.</p>
                </div>
            </div>

            <h2 class="text-2xl font-bold text-gray-900 mb-4 mt-8">Sistem Peringatan Dini (Early Warning System)</h2>
            <p class="mb-4">
                Untuk mempermudah pemantauan, SIGMA mengklasifikasikan tingkat gejolak harga komoditas harian ke dalam 3 status berdasarkan persentase perubahannya (kenaikan maupun penurunan):
            </p>
            <ul class="list-disc pl-5 mb-8 space-y-2">
                <li>
                    <strong>Siaga (Merah):</strong> Diberikan jika terjadi lonjakan atau anjlok harga <strong>&ge; 3,0%</strong> dalam sehari. Mengindikasikan perlunya perhatian dan intervensi segera.
                </li>
                <li>
                    <strong>Waspada (Kuning):</strong> Diberikan jika terjadi perubahan harga sebesar <strong>1,0% &ndash; 2,9%</strong>. Mengindikasikan adanya pergerakan pasar yang cukup mencolok namun masih bisa ditoleransi.
                </li>
                <li>
                    <strong>Aman (Hijau):</strong> Diberikan jika perubahan harga kurang dari <strong>1,0%</strong>. Fluktuasi ini dianggap wajar sebagai dinamika pasar sehari-hari.
                </li>
            </ul>

            <div class="border-t border-gray-100 pt-6 mt-6">
                <p class="text-center text-sm text-gray-500">
                    Dikembangkan oleh Badan Pusat Statistik (BPS) Kabupaten Mojokerto untuk mendukung program penanganan inflasi daerah.<br>
                    &copy; {{ date('Y') }} Hak Cipta Dilindungi Undang-Undang.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
