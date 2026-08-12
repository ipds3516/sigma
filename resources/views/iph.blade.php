@extends('layouts.app')

@section('title', 'Indeks Perkembangan Harga (IPH)')
@section('page_title', 'Indeks Perkembangan Harga (IPH)')

@section('content')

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
                @if($iphData['current']->minggu)
                    <p class="text-sm text-gray-500 mb-4">Minggu ke-{{ $iphData['current']->minggu }} ({{ \Carbon\Carbon::parse($iphData['current']->periode_mulai)->locale('id')->translatedFormat('d') }}–{{ \Carbon\Carbon::parse($iphData['current']->periode_akhir)->locale('id')->translatedFormat('d M Y') }})</p>
                @else
                    <p class="text-sm text-gray-500 mb-4">{{ \Carbon\Carbon::parse($iphData['current']->periode_mulai)->locale('id')->translatedFormat('d M') }} – {{ \Carbon\Carbon::parse($iphData['current']->periode_akhir)->locale('id')->translatedFormat('d M Y') }}</p>
                @endif
                
                <div class="flex items-baseline space-x-2 mb-2">
                    <span class="text-4xl font-black text-gray-900">{{ number_format($iphData['current']->nilai_iph, 2, ',', '.') }}</span>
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
                
                @if($iphData['current']->keterangan)
                <p class="text-xs text-gray-500 mt-4 pt-3 border-t border-gray-100">
                    {{ $iphData['current']->keterangan }}
                </p>
                @endif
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
            <div id="iphTrendChart" class="w-full h-96"></div>
        </div>
    @endif
@endif

@endsection

@push('scripts')
@if(isset($iphData) && $iphData['has_data'])
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const iphComparison = @json($iphComparison);
        const iphTrend = @json($iphTrend);
        
        // --- Comparison Chart ---
        if (document.querySelector("#iphComparisonChart")) {
            const comparisonData = iphComparison.map(item => {
                return item.has_data ? parseFloat(item.iph.nilai_iph) : null;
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
                        dataLabels: { position: 'top' },
                    }
                },
                colors: [
                    function({ value, seriesIndex, dataPointIndex, w }) {
                        const regionName = w.globals.labels[dataPointIndex];
                        return regionName === 'Kabupaten Mojokerto' ? '#3b82f6' : '#9ca3af';
                    }
                ],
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
                    height: 384, // h-96
                    fontFamily: 'Inter, sans-serif',
                    toolbar: { show: false }
                },
                colors: ['#3b82f6', '#9ca3af', '#d1d5db', '#6b7280'],
                stroke: {
                    width: [4, 2, 2, 2],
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
