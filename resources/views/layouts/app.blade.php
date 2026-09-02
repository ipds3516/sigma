<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGMA - Sistem Informasi Gejolak Monitoring Harga</title>
    <link rel="icon" type="image/svg+xml" href="/sigma.svg">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        @media (max-width: 767px) {
            .mobile-sidebar-open { display: flex !important; }
        }
        @media (min-width: 768px) {
            .desktop-sidebar-closed { display: none !important; }
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 antialiased min-h-screen flex flex-col md:flex-row">

    <!-- Sidebar Overlay for Mobile -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-gray-900 bg-opacity-50 z-40 hidden md:hidden"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="hidden md:flex fixed md:relative inset-y-0 left-0 z-50 w-64 bg-white border-r border-gray-200 flex-col shadow-2xl md:shadow-sm flex-shrink-0 transition-transform md:transition-none">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between md:justify-center relative">
            <div class="flex items-center space-x-3">
                <img src="/sigma.svg" alt="SIGMA Logo" class="w-8 h-8 md:w-10 md:h-10 rounded-md shadow-sm">
                <h1 class="text-2xl font-bold text-blue-700 tracking-tight">SIGMA</h1>
            </div>
            <!-- Mobile close button -->
            <button id="mobileCloseBtn" class="md:hidden p-2 text-gray-500 hover:bg-gray-100 rounded-md">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <nav class="flex-1 p-4 space-y-1">
            <a href="/" class="flex items-center space-x-3 px-4 py-3 {{ request()->is('/') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:bg-gray-50' }} rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span>Dashboard</span>
            </a>
            <a href="/perubahan-harga" class="flex items-center space-x-3 px-4 py-3 {{ request()->is('perubahan-harga*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:bg-gray-50' }} rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                <span>Perubahan Harga</span>
            </a>
            <a href="/laporan-bulog" class="flex items-center space-x-3 px-4 py-3 {{ request()->is('laporan-bulog*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:bg-gray-50' }} rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span>Laporan Bulog</span>
            </a>
            <a href="/data-harga" class="flex items-center space-x-3 px-4 py-3 {{ request()->is('data-harga*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:bg-gray-50' }} rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                <span>Data Harga</span>
            </a>
            <a href="/iph" class="flex items-center space-x-3 px-4 py-3 {{ request()->is('iph*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:bg-gray-50' }} rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>IPH</span>
            </a>
            <a href="/tentang" class="flex items-center space-x-3 px-4 py-3 {{ request()->is('tentang*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:bg-gray-50' }} rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>Tentang Sigma</span>
            </a>
        </nav>

        <div class="p-4 border-t border-gray-100 text-xs text-center text-gray-500">
            &copy; {{ date('Y') }} BPS Kab. Mojokerto
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col min-w-0 overflow-hidden relative">

        <!-- Header -->
        <header class="bg-white border-b border-gray-200 px-6 py-4 lg:py-5 lg:px-8 flex flex-col lg:flex-row lg:items-center justify-between shadow-sm z-10">
            <div class="flex items-center space-x-4">
                <button id="sidebarToggle" class="p-2 bg-gray-100 hover:bg-gray-200 rounded-md text-gray-600 focus:outline-none flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Sistem Informasi Gejolak Monitoring Harga</h2>
                    <p class="text-sm text-gray-500 font-medium">Kabupaten Mojokerto (3516)</p>
                </div>
            </div>

            <div class="mt-4 lg:mt-0 flex flex-col items-start lg:items-end text-sm">
                @if($latestDateStr)
                    <div class="flex items-center space-x-2 text-gray-700">
                        <span class="inline-block w-2 h-2 rounded-full {{ isset($isTimeTravelMode) && $isTimeTravelMode ? 'bg-purple-500' : ($isDataNotYetAvailable ? 'bg-yellow-400' : 'bg-green-500') }}"></span>
                        <span class="font-medium">Data tanggal: {{ \Carbon\Carbon::parse($latestDateStr)->locale('id')->translatedFormat('d F Y') }}</span>
                    </div>
                    @if(isset($isTimeTravelMode) && $isTimeTravelMode)
                        <span class="text-xs text-purple-600 mt-1 font-semibold flex items-center">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Mode Riwayat (Time Travel) Aktif
                        </span>
                    @elseif($isDataNotYetAvailable)
                        <span class="text-xs text-yellow-600 mt-1">Data terbaru hari ini belum tersedia di SP2KP.</span>
                    @endif
                @else
                    <span class="text-red-500 font-medium">Data tidak tersedia</span>
                @endif

                @if($latestSync)
                    <span class="text-xs text-gray-400 mt-1">Sinkronisasi SP2KP: {{ $latestSync->started_at->format('d/m/Y H:i') }} ({{ $latestSync->status }})</span>
                @endif
            </div>
        </header>

        <!-- Content Area -->
        <div class="flex-1 p-6 lg:p-8 overflow-auto">
            @yield('content')
        </div>

    </main>

    @stack('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const mobileCloseBtn = document.getElementById('mobileCloseBtn');
            const sidebarOverlay = document.getElementById('sidebarOverlay');

            function toggleSidebar() {
                if (window.innerWidth < 768) {
                    sidebar.classList.toggle('mobile-sidebar-open');
                    sidebarOverlay.classList.toggle('hidden');
                } else {
                    sidebar.classList.toggle('desktop-sidebar-closed');
                }
            }

            if(sidebarToggle) sidebarToggle.addEventListener('click', toggleSidebar);
            if(mobileCloseBtn) mobileCloseBtn.addEventListener('click', toggleSidebar);
            if(sidebarOverlay) sidebarOverlay.addEventListener('click', toggleSidebar);
        });
    </script>
</body>
</html>
