<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGMA - Sistem Informasi Gejolak Monitoring Harga</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 antialiased min-h-screen flex flex-col md:flex-row">
    
    <!-- Sidebar -->
    <aside class="w-full md:w-64 bg-white border-r border-gray-200 flex flex-col shadow-sm flex-shrink-0">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between md:justify-center">
            <h1 class="text-2xl font-bold text-blue-700 tracking-tight">SIGMA</h1>
        </div>
        
        <nav class="flex-1 p-4 space-y-1">
            <a href="/" class="flex items-center space-x-3 px-4 py-3 {{ request()->is('/') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:bg-gray-50' }} rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span>Dashboard</span>
            </a>
            <a href="/data-harga" class="flex items-center space-x-3 px-4 py-3 {{ request()->is('data-harga*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:bg-gray-50' }} rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                <span>Data Harga</span>
            </a>
            <a href="/iph" class="flex items-center space-x-3 px-4 py-3 {{ request()->is('iph*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:bg-gray-50' }} rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>IPH</span>
            </a>
        </nav>
        
        <div class="p-4 border-t border-gray-100 text-xs text-center text-gray-500">
            &copy; {{ date('Y') }} Kab. Mojokerto
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col min-w-0 overflow-hidden">
        
        <!-- Header -->
        <header class="bg-white border-b border-gray-200 px-6 py-4 lg:py-5 lg:px-8 flex flex-col lg:flex-row lg:items-center justify-between shadow-sm z-10">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Sistem Informasi Gejolak Monitoring Harga</h2>
                <p class="text-sm text-gray-500 font-medium">Kabupaten Mojokerto (3516)</p>
            </div>
            
            <div class="mt-4 lg:mt-0 flex flex-col items-start lg:items-end text-sm">
                @if($latestDateStr)
                    <div class="flex items-center space-x-2 text-gray-700">
                        <span class="inline-block w-2 h-2 rounded-full {{ $isDataNotYetAvailable ? 'bg-yellow-400' : 'bg-green-500' }}"></span>
                        <span class="font-medium">Data terakhir: {{ \Carbon\Carbon::parse($latestDateStr)->locale('id')->translatedFormat('d F Y') }}</span>
                    </div>
                    @if($isDataNotYetAvailable)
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
</body>
</html>
