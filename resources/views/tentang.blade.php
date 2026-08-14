@extends('layouts.app')

@section('title', 'Tentang SIGMA')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="bg-blue-600 px-8 py-10 text-white text-center">
            <h1 class="text-3xl font-bold mb-2">Sistem Informasi Gejolak Monitoring Harga (SIGMA)</h1>
            <p class="text-blue-100 text-lg">Pemerintah Kabupaten Mojokerto</p>
        </div>

        <div class="p-8 prose prose-blue max-w-none text-gray-700">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Latar Belakang</h2>
            <p class="mb-4">
                <strong>SIGMA</strong> dikembangkan sebagai wujud komitmen Pemerintah Kabupaten Mojokerto dalam memantau, menganalisis, dan memitigasi fluktuasi harga bahan kebutuhan pokok masyarakat secara tepat waktu (<em>real-time</em>) dan akurat.
            </p>
            <p class="mb-6">
                Dengan mengintegrasikan data harian dari SP2KP (Sistem Pemantauan Pasar dan Kebutuhan Pokok), SIGMA memberikan kemudahan bagi pembuat kebijakan untuk mendeteksi gejolak harga sejak dini dan merumuskan langkah strategis demi menjaga stabilitas inflasi daerah.
            </p>

            <h2 class="text-2xl font-bold text-gray-900 mb-4">Fungsi Utama</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-blue-50 p-5 rounded-lg border border-blue-100">
                    <h3 class="text-lg font-bold text-blue-800 mb-2 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        Pemantauan Gejolak Harga
                    </h3>
                    <p class="text-sm text-blue-900">Mendeteksi tren kenaikan atau penurunan ekstrem pada komoditas tertentu setiap hari secara otomatis.</p>
                </div>

                <div class="bg-blue-50 p-5 rounded-lg border border-blue-100">
                    <h3 class="text-lg font-bold text-blue-800 mb-2 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        Matriks Komparasi
                    </h3>
                    <p class="text-sm text-blue-900">Menampilkan rekam jejak harga historis harian dalam bentuk tabel yang mudah diekspor untuk analisis lanjutan.</p>
                </div>

                <div class="bg-blue-50 p-5 rounded-lg border border-blue-100">
                    <h3 class="text-lg font-bold text-blue-800 mb-2 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Analisis IPH
                    </h3>
                    <p class="text-sm text-blue-900">Menyajikan Indeks Perkembangan Harga (IPH) mingguan yang mengidentifikasi komoditas utama pendorong inflasi.</p>
                </div>

                <div class="bg-blue-50 p-5 rounded-lg border border-blue-100">
                    <h3 class="text-lg font-bold text-blue-800 mb-2 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        Data Terpusat
                    </h3>
                    <p class="text-sm text-blue-900">Sistem administrator yang menjamin integritas pembaharuan data komoditas secara aman.</p>
                </div>
            </div>

            <div class="border-t border-gray-100 pt-6 mt-6">
                <p class="text-center text-sm text-gray-500">
                    Dikembangkan untuk mendukung program penanganan inflasi Pemerintah Kabupaten Mojokerto.<br>
                    &copy; {{ date('Y') }} Hak Cipta Dilindungi Undang-Undang.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
