@extends('layouts.app')

@section('content')

<!-- Date Filter Form -->
<div class="mb-6 flex justify-between items-center bg-white p-4 rounded-xl shadow-sm border border-gray-200">
    <div>
        <h3 class="text-sm font-bold text-gray-800">Pratinjau Data Tanggal</h3>
        <p class="text-xs text-gray-500">Pilih tanggal untuk melihat kondisi gejolak harga di hari tersebut.</p>
    </div>
    <form method="GET" action="{{ route('dashboard') }}" class="flex items-center space-x-3">
        <input type="date" name="date" id="date" value="{{ request('date', $latestDateStr ?? date('Y-m-d')) }}" 
            class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-2 px-3">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md text-sm transition-colors">
            Tampilkan
        </button>
        @if(request()->has('date'))
            <a href="{{ route('dashboard') }}" class="text-xs text-gray-500 hover:text-blue-600 underline">Reset ke Hari Ini</a>
        @endif
    </form>
</div>

@if(empty($top3))
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
        <h3 class="text-lg font-medium text-gray-900">Belum ada data tersedia</h3>
        <p class="text-gray-500 mt-1">Sistem belum memiliki data harga yang cukup untuk melakukan analisis gejolak.</p>
    </div>
@else

    <!-- Bulog Banner -->
    <a href="/laporan-bulog" class="block bg-gradient-to-r from-blue-700 to-blue-500 rounded-xl shadow-md p-6 mb-8 text-white hover:shadow-lg transition-shadow cursor-pointer relative overflow-hidden group">
        <div class="absolute -right-10 -top-10 w-40 h-40 bg-white opacity-10 rounded-full group-hover:scale-110 transition-transform duration-500"></div>
        <div class="absolute -right-4 -bottom-4 w-20 h-20 bg-white opacity-10 rounded-full group-hover:scale-110 transition-transform duration-500 delay-75"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center space-x-2 bg-blue-800 bg-opacity-50 px-3 py-1 rounded-full text-xs font-semibold tracking-wider mb-3">
                    <span class="w-2 h-2 rounded-full bg-blue-300 animate-pulse"></span>
                    <span>KHUSUS BULOG</span>
                </div>
                <h3 class="text-2xl font-bold mb-1">Laporan Stabilitas Harga Beras & Minyakita</h3>
                <p class="text-blue-100 text-sm max-w-2xl">Pantau pergerakan harga 30 hari terakhir untuk Beras Premium, Medium, SPHP, dan Minyakita dengan indikator Harga Eceran Tertinggi (HET).</p>
            </div>
            <div class="shrink-0">
                <span class="inline-flex items-center justify-center px-4 py-2 bg-white text-blue-700 font-semibold rounded-lg text-sm shadow-sm group-hover:bg-blue-50 transition-colors">
                    Lihat Laporan Khusus <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </span>
            </div>
        </div>
    </a>

    <!-- Early Warning Summary -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <a href="{{ route('perubahan-harga') }}#aman" class="relative bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center justify-between border-l-4 border-l-green-500 hover:bg-green-50/50 transition-colors cursor-pointer block group">
            <div class="absolute top-3 right-3 text-gray-400 opacity-50 group-hover:opacity-100 transition-opacity">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Status Aman</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $summary['Aman'] }} <span class="text-sm font-normal text-gray-500">Komoditas</span></p>
            </div>
            <div class="p-3 bg-green-50 text-green-600 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </a>
        
        <a href="{{ route('perubahan-harga') }}#waspada" class="relative bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center justify-between border-l-4 border-l-yellow-400 hover:bg-yellow-50/50 transition-colors cursor-pointer block group">
            <div class="absolute top-3 right-3 text-gray-400 opacity-50 group-hover:opacity-100 transition-opacity">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Status Waspada</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $summary['Waspada'] }} <span class="text-sm font-normal text-gray-500">Komoditas</span></p>
            </div>
            <div class="p-3 bg-yellow-50 text-yellow-600 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
        </a>
        
        <a href="{{ route('perubahan-harga') }}#siaga" class="relative bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center justify-between border-l-4 border-l-red-500 hover:bg-red-50/50 transition-colors cursor-pointer block group">
            <div class="absolute top-3 right-3 text-gray-400 opacity-50 group-hover:opacity-100 transition-opacity">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Status Siaga</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $summary['Siaga'] }} <span class="text-sm font-normal text-gray-500">Komoditas</span></p>
            </div>
            <div class="p-3 bg-red-50 text-red-600 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </a>
    </div>

    <!-- Top 3 Cards -->
    <h3 class="text-lg font-bold text-gray-800 mb-4">Komoditas Paling Bergejolak Hari Ini</h3>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        @foreach($top3 as $index => $item)
            @php
                $isUp = $item['direction'] === 'Naik';
                $isDown = $item['direction'] === 'Turun';
                $sign = $isUp ? '+' : ($isDown ? '' : '');
                $color = 'gray';
                if ($item['warning_level'] === 'Siaga') $color = 'red';
                elseif ($item['warning_level'] === 'Waspada') $color = 'yellow';
                elseif ($item['warning_level'] === 'Aman') $color = 'green';
            @endphp
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden relative">
                <div class="absolute top-0 right-0 p-4">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gray-100 text-gray-800 font-bold text-sm">#{{ $index + 1 }}</span>
                </div>
                
                <div class="p-6 flex items-center justify-between gap-4 relative z-10">
                    <div class="flex-1">
                        <div class="mb-5">
                            <div class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-{{ $color }}-100 text-{{ $color }}-800 mb-3">
                                Status: {{ $item['warning_level'] }}
                            </div>
                            <h4 class="text-xl font-bold text-gray-900 leading-tight">{{ $item['variant_name'] }}</h4>
                            <p class="text-sm text-gray-500 mt-0.5">Per {{ $item['unit'] }}</p>
                        </div>
                        
                        <div class="flex items-end space-x-3 mb-1">
                            <span class="text-3xl font-bold text-gray-900">Rp{{ number_format($item['current_price'], 0, ',', '.') }}</span>
                        </div>
                        
                        <div class="flex items-center mt-3 text-sm">
                            <span class="font-medium {{ $isUp ? 'text-red-600' : ($isDown ? 'text-green-600' : 'text-gray-600') }} flex items-center">
                                @if($isUp)
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                                @elseif($isDown)
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
                                @else
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                                @endif
                                {{ $sign }}Rp{{ number_format(abs($item['delta_price']), 0, ',', '.') }} ({{ $sign }}{{ number_format($item['percentage_change'], 2, ',', '.') }}%)
                            </span>
                        </div>
                        
                        <p class="text-xs text-gray-500 mt-2 border-t border-gray-100 pt-3">
                            Berubah dari Rp{{ number_format($item['previous_price'], 0, ',', '.') }} ({{ \Carbon\Carbon::parse($item['previous_date'])->format('d M') }})
                        </p>
                    </div>
                    
                    <div class="shrink-0">
                        @if(!empty($item['icon_path']))
                            <img src="{{ Storage::url($item['icon_path']) }}" alt="{{ $item['variant_name'] }}" class="w-20 h-20 sm:w-28 sm:h-28 object-contain">
                        @else
                            <div class="w-20 h-20 sm:w-28 sm:h-28 bg-gray-50 rounded-full flex items-center justify-center border border-gray-100">
                                <svg class="w-10 h-10 sm:w-14 sm:h-14 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path></svg>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Chart -->
    @if(!empty($trend['trends']))
        <h3 class="text-lg font-bold text-gray-800 mb-1">3 Komoditas Paling Volatil — 7 Hari Terakhir</h3>
        <p class="text-sm text-gray-500 mb-4">Pergerakan harga komoditas dengan volatilitas tertinggi berdasarkan perubahan harga harian.</p>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
            <div id="trendChart" class="w-full h-80"></div>
        </div>
    @endif
    
@endif

    <!-- Insight Harga Section -->
    @if(!empty($insights))
        <div class="mt-8 pt-8 border-t border-gray-200">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Insight Harga</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                @foreach($insights as $insight)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex flex-col relative overflow-hidden">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center bg-{{ $insight['severity'] === 'danger' ? 'red' : ($insight['severity'] === 'success' ? 'green' : ($insight['severity'] === 'warning' ? 'yellow' : 'blue')) }}-100 text-{{ $insight['severity'] === 'danger' ? 'red' : ($insight['severity'] === 'success' ? 'green' : ($insight['severity'] === 'warning' ? 'yellow' : 'blue')) }}-600">
                                @if($insight['icon'] === 'up')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                                @elseif($insight['icon'] === 'down')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
                                @elseif($insight['icon'] === 'volatile')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                                @else
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                                @endif
                            </div>
                            <h4 class="text-base font-bold text-gray-900">{{ $insight['variant_name'] }}</h4>
                        </div>
                        <p class="text-sm text-gray-600 leading-relaxed">{{ $insight['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

<!-- IPH Section -->
<div class="mt-12 pt-8 border-t border-gray-200">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Indeks Perkembangan Harga (IPH)</h2>
        <a href="/iph" class="text-sm font-medium text-blue-600 hover:text-blue-800 flex items-center">
            Lihat Detail IPH <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </a>
    </div>

    @if(!$iphData['has_data'])
        <div class="bg-gray-50 rounded-xl border border-gray-200 p-8 text-center">
            <p class="text-gray-500 font-medium">Data IPH belum tersedia.</p>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <!-- Primary IPH Card -->
            <div class="lg:col-span-1 bg-white rounded-xl shadow-sm border-2 border-blue-500 overflow-hidden relative">
                <div class="absolute top-0 right-0 bg-blue-500 text-white text-xs font-bold px-3 py-1 rounded-bl-lg">
                    Wilayah Utama
                </div>
                <div class="p-6">
                    <h4 class="text-lg font-bold text-gray-900 mb-1">Kabupaten Mojokerto</h4>
                    @php
                        $bulanNames = [
                            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                        ];
                    @endphp
                    <p class="text-sm text-gray-500 mb-4">Minggu ke-{{ $iphData['current']->minggu }} {{ $bulanNames[$iphData['current']->bulan] }} {{ $iphData['current']->tahun }}</p>
                    
                    <div class="flex items-baseline space-x-2 mb-2">
                        <span class="text-4xl font-black text-gray-900">{{ number_format($iphData['current']->perubahan_iph, 4, ',', '.') }}</span>
                    </div>
                    
                    <div class="flex items-center text-sm mt-3">
                        @if($iphData['change'] !== null)
                            @php
                                $isUp = $iphData['change'] > 0;
                                $isDown = $iphData['change'] < 0;
                                $sign = $isUp ? '+' : '';
                                $colorClass = $isUp ? 'text-red-600' : ($isDown ? 'text-green-600' : 'text-gray-600');
                            @endphp
                            <span class="font-bold {{ $colorClass }} flex items-center">
                                @if($isUp)
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                                @elseif($isDown)
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
                                @else
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                                @endif
                                {{ $sign }}{{ number_format($iphData['change'], 2, ',', '.') }}
                            </span>
                            <span class="text-gray-500 ml-2">dari periode sebelumnya</span>
                        @else
                            <span class="text-gray-500">Belum ada data pembanding</span>
                        @endif
                    </div>
                    
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <h5 class="text-sm font-semibold text-gray-700 mb-2">Ranking:</h5>
                        <ul class="text-sm text-gray-600 space-y-1">
                            <li>Nasional <span class="font-bold text-gray-900">{{ isset($iphData['current']->ranking_nasional) ? '#' . $iphData['current']->ranking_nasional : 'Belum tersedia' }}</span></li>
                            <li>Se-Jawa <span class="font-bold text-gray-900">{{ isset($iphData['current']->ranking_se_jawa) ? '#' . $iphData['current']->ranking_se_jawa : 'Belum tersedia' }}</span></li>
                            <li>Jawa Timur <span class="font-bold text-gray-900">{{ isset($iphData['current']->ranking_jawa_timur) ? '#' . $iphData['current']->ranking_jawa_timur : 'Belum tersedia' }}</span></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Comparison Chart -->
            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-base font-bold text-gray-800 mb-4">Perbandingan Wilayah (IPH Terbaru)</h3>
                <div id="iphComparisonChart" class="w-full h-48"></div>
            </div>
        </div>

        <!-- Trend Chart -->
        @if(!empty($iphTrend['series']))
            <h3 class="text-lg font-bold text-gray-800 mb-4">Tren IPH</h3>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
                <div id="iphTrendChart" class="w-full h-80"></div>
            </div>
        @endif
    @endif
</div>

@endsection

@push('scripts')
@if(!empty($trend['trends']))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const trendData = @json($trend);
        
        // Format dates for X-Axis
        const categories = trendData.dates.map(date => {
            const d = new Date(date);
            return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
        });

        // Format series
        const series = trendData.trends.map(item => {
            // Map the history array to match the dates array exactly
            const dataMap = {};
            item.history.forEach(h => {
                dataMap[h.date] = h.price;
            });
            
            const data = trendData.dates.map(date => {
                return dataMap[date] !== undefined ? dataMap[date] : null;
            });

            return {
                name: item.variant_name,
                data: data
            };
        });

        const options = {
            series: series,
            chart: {
                type: 'line',
                height: 350,
                fontFamily: 'Inter, sans-serif',
                toolbar: {
                    show: false
                },
                zoom: {
                    enabled: false
                }
            },
            colors: ['#ef4444', '#f59e0b', '#3b82f6'],
            dataLabels: {
                enabled: true,
                formatter: function (val) {
                    return "Rp" + new Intl.NumberFormat('id-ID').format(val);
                }
            },
            stroke: {
                curve: 'smooth',
                width: 3
            },
            grid: {
                borderColor: '#f1f1f1',
                row: {
                    colors: ['transparent', 'transparent'],
                    opacity: 0.5
                },
            },
            xaxis: {
                categories: categories,
                labels: {
                    style: {
                        colors: '#6b7280'
                    }
                }
            },
            yaxis: {
                labels: {
                    style: {
                        colors: '#6b7280'
                    },
                    formatter: function (value) {
                        return "Rp " + new Intl.NumberFormat('id-ID').format(value);
                    }
                }
            },
            legend: {
                position: 'top',
                horizontalAlign: 'right'
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return "Rp " + new Intl.NumberFormat('id-ID').format(val)
                    }
                }
            }
        };

        const chart = new ApexCharts(document.querySelector("#trendChart"), options);
        chart.render();
    });
</script>
@endif

@if(isset($iphData) && $iphData['has_data'])
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const iphComparison = @json($iphComparison);
        const iphTrend = @json($iphTrend);
        
        // --- Comparison Chart ---
        if (document.querySelector("#iphComparisonChart")) {
            const comparisonData = iphComparison.map(item => {
                return item.has_data ? parseFloat(item.iph.perubahan_iph) : null;
            });
            
            const comparisonCategories = iphComparison.map(item => item.region.nama);
            
            const comparisonOptions = {
                series: [{
                    name: 'IPH',
                    data: comparisonData
                }],
                chart: {
                    type: 'bar',
                    height: 192, // h-48
                    fontFamily: 'Inter, sans-serif',
                    toolbar: { show: false }
                },
                plotOptions: {
                    bar: {
                        horizontal: true,
                        borderRadius: 4,
                        distributed: true,
                        dataLabels: { position: 'top' },
                    }
                },
                colors: comparisonCategories.map(regionName => {
                    if (regionName === 'Kabupaten Mojokerto') return '#3b82f6'; // Biru
                    if (regionName === 'Kabupaten Sidoarjo') return '#ef4444'; // Merah
                    if (regionName === 'Kabupaten Jombang') return '#10b981'; // Hijau
                    if (regionName === 'Kota Mojokerto') return '#f59e0b'; // Oranye
                    return '#8b5cf6'; // Warna default
                }),
                dataLabels: {
                    enabled: true,
                    offsetX: 30,
                    style: {
                        colors: ['#374151']
                    },
                    formatter: function(val) {
                        if (val === null) return 'Data belum tersedia';
                        return new Intl.NumberFormat('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(val);
                    }
                },
                xaxis: {
                    categories: comparisonCategories,
                    labels: {
                        formatter: function(val) {
                            return new Intl.NumberFormat('id-ID').format(val);
                        }
                    }
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            if (val === null) return 'Data belum tersedia';
                            return new Intl.NumberFormat('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(val);
                        }
                    }
                }
            };
            const comparisonChart = new ApexCharts(document.querySelector("#iphComparisonChart"), comparisonOptions);
            comparisonChart.render();
        }
        
        // --- Trend Chart ---
        if (document.querySelector("#iphTrendChart") && iphTrend.series && iphTrend.series.length > 0) {
            const trendOptions = {
                series: iphTrend.series,
                chart: {
                    type: 'line',
                    height: 320,
                    fontFamily: 'Inter, sans-serif',
                    toolbar: { show: false }
                },
                colors: ['#3b82f6', '#ef4444', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899', '#14b8a6'],
                dataLabels: {
                    enabled: true,
                    formatter: function(val) {
                        return val !== null ? new Intl.NumberFormat('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(val) : '';
                    }
                },
                stroke: {
                    width: 3,
                    curve: 'smooth'
                },
                xaxis: {
                    categories: iphTrend.dates,
                },
                yaxis: {
                    labels: {
                        formatter: function(val) {
                            return new Intl.NumberFormat('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(val);
                        }
                    }
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            if (val === null) return 'Data belum tersedia';
                            return new Intl.NumberFormat('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(val);
                        }
                    }
                },
                legend: {
                    position: 'top',
                    horizontalAlign: 'right'
                }
            };
            const trendChart = new ApexCharts(document.querySelector("#iphTrendChart"), trendOptions);
            trendChart.render();
        }
    });
</script>
@endif
@endpush
