<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGMA - Sistem Informasi Gejolak Monitoring Harga</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased">
    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Sidebar placeholder -->
        <aside class="w-full md:w-64 bg-white shadow-md border-r border-gray-200">
            <div class="p-4 border-b border-gray-200">
                <h1 class="text-xl font-bold text-blue-700">SIGMA</h1>
                <p class="text-xs text-gray-500">Kabupaten Mojokerto</p>
            </div>
            <nav class="p-4 space-y-2">
                <a href="/" class="block px-4 py-2 text-sm font-medium rounded-lg bg-blue-50 text-blue-700">Dashboard</a>
                <a href="#" class="block px-4 py-2 text-sm font-medium rounded-lg text-gray-600 hover:bg-gray-100">Harga Harian</a>
                <a href="#" class="block px-4 py-2 text-sm font-medium rounded-lg text-gray-600 hover:bg-gray-100">Indeks Mingguan</a>
                <a href="#" class="block px-4 py-2 text-sm font-medium rounded-lg text-gray-600 hover:bg-gray-100">Peta Harga</a>
                <a href="#" class="block px-4 py-2 text-sm font-medium rounded-lg text-gray-600 hover:bg-gray-100">Peringatan Dini</a>
                <a href="#" class="block px-4 py-2 text-sm font-medium rounded-lg text-gray-600 hover:bg-gray-100">Laporan</a>
                <a href="#" class="block px-4 py-2 text-sm font-medium rounded-lg text-gray-600 hover:bg-gray-100">Tentang SIGMA</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-4 md:p-8">
            <header class="flex flex-col md:flex-row md:items-center justify-between mb-8 border-b border-gray-200 pb-4">
                <div>
                    <h2 class="text-2xl font-semibold text-gray-800">Sistem Informasi Gejolak Monitoring Harga</h2>
                    <p class="text-sm text-gray-500">Update Terakhir: Belum ada data</p>
                </div>
            </header>
            
            <div class="content">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
