@extends('layouts.app')

@section('content')

@if(empty($top3))
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
        <h3 class="text-lg font-medium text-gray-900">Belum ada data tersedia</h3>
        <p class="text-gray-500 mt-1">Sistem belum memiliki data harga yang cukup untuk melakukan analisis gejolak.</p>
    </div>
@else

    <!-- Early Warning Summary -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center justify-between border-l-4 border-l-green-500">
            <div>
                <p class="text-sm font-medium text-gray-500">Status Aman</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $summary['Aman'] }} <span class="text-sm font-normal text-gray-500">Komoditas</span></p>
            </div>
            <div class="p-3 bg-green-50 text-green-600 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center justify-between border-l-4 border-l-yellow-400">
            <div>
                <p class="text-sm font-medium text-gray-500">Status Waspada</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $summary['Waspada'] }} <span class="text-sm font-normal text-gray-500">Komoditas</span></p>
            </div>
            <div class="p-3 bg-yellow-50 text-yellow-600 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center justify-between border-l-4 border-l-red-500">
            <div>
                <p class="text-sm font-medium text-gray-500">Status Siaga</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $summary['Siaga'] }} <span class="text-sm font-normal text-gray-500">Komoditas</span></p>
            </div>
            <div class="p-3 bg-red-50 text-red-600 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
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
                
                <div class="p-6">
                    <div class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-{{ $color }}-100 text-{{ $color }}-800 mb-3">
                        Status: {{ $item['warning_level'] }}
                    </div>
                    
                    <h4 class="text-xl font-bold text-gray-900">{{ $item['variant_name'] }}</h4>
                    <p class="text-sm text-gray-500 mb-4">Per {{ $item['unit'] }}</p>
                    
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
            </div>
        @endforeach
    </div>

    <!-- Chart -->
    @if(!empty($trend['trends']))
        <h3 class="text-lg font-bold text-gray-800 mb-4">Pergerakan Komoditas Paling Bergejolak — 7 Hari</h3>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
            <div id="trendChart" class="w-full h-80"></div>
        </div>
    @endif
    
@endif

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
                enabled: false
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
@endpush
