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

    <!-- Top Komoditas Penyumbang Inflasi -->
    @if(isset($iphComparison) && count($iphComparison) > 0)
    @php
        $latestObj = collect($iphComparison)->firstWhere('is_primary', true)['iph'] ?? null;
        $titlePeriode = $latestObj ? "(Minggu Ke-{$latestObj->minggu}, {$bulanNames[$latestObj->bulan]} {$latestObj->tahun})" : "(Terbaru)";
    @endphp
    <h3 class="text-lg font-bold text-gray-800 mb-4">Perbandingan Komoditas Penyumbang Inflasi {{ $titlePeriode }}</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        @foreach($iphComparison as $comp)
            <div class="bg-white rounded-xl shadow-sm border {{ $comp['is_primary'] ? 'border-blue-400 ring-1 ring-blue-400' : 'border-gray-200' }} p-5 relative">
                @if($comp['is_primary'])
                    <div class="absolute top-0 right-0 bg-blue-500 text-white text-[10px] font-bold px-2 py-1 rounded-bl-lg rounded-tr-lg">UTAMA</div>
                @endif
                <h4 class="font-bold text-gray-900 mb-1">{{ $comp['region']->nama }}</h4>
                <div class="flex items-center space-x-2 text-sm mb-4">
                    <span class="text-gray-500">Nilai IPH:</span>
                    @if($comp['has_data'])
                        <span class="font-bold {{ $comp['iph']->perubahan_iph > 0 ? 'text-red-600' : 'text-green-600' }}">
                            {{ number_format($comp['iph']->perubahan_iph, 4, ',', '.') }}
                        </span>
                    @else
                        <span class="italic text-gray-400">Data Kosong</span>
                    @endif
                </div>

                <div class="space-y-3">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Top 3 Komoditas</p>
                    @if($comp['has_data'] && $comp['iph']->commodities->count() > 0)
                        @foreach($comp['iph']->commodities as $index => $commodity)
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-5 h-5 rounded-full bg-gray-100 flex items-center justify-center text-xs font-bold text-gray-500 mr-2 border border-gray-200">
                                    {{ $index + 1 }}
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900 leading-none">{{ $commodity->nama_komoditas }}</p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Andil: <span class="font-medium text-gray-700">{{ number_format($commodity->andil, 4, ',', '.') }}</span>
                                        @if($commodity->harga)
                                            <span class="mx-1 text-gray-300">•</span>
                                            <span class="font-bold text-gray-900">Rp{{ number_format($commodity->harga, 0, ',', '.') }}</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="py-3 px-3 bg-gray-50 rounded-lg text-center border border-dashed border-gray-200">
                            <span class="text-xs text-gray-500 italic">Rincian komoditas tidak tersedia</span>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
    @endif

    <!-- Analytical Table -->
    <h3 class="text-lg font-bold text-gray-800 mb-4">Rincian Perkembangan IPH Mingguan</h3>

    <!-- Filter Form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-4">
        <form method="GET" action="{{ url('/iph') }}" class="flex flex-wrap gap-4 items-end">
            <div>
                <label for="start_periode" class="block text-sm font-medium text-gray-700 mb-1">Periode Awal</label>
                <input type="month" id="start_periode" name="start_periode" value="{{ $startPeriode }}" class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2">
            </div>
            <div>
                <label for="end_periode" class="block text-sm font-medium text-gray-700 mb-1">Periode Akhir</label>
                <input type="month" id="end_periode" name="end_periode" value="{{ $endPeriode }}" class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2">
            </div>
            <div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md shadow-sm transition-colors">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-8">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 min-w-max border-collapse">
                <thead class="text-xs text-gray-700 bg-gray-100 uppercase sticky top-0 z-10">
                    <tr>
                        <th scope="col" class="px-4 py-3 border-b border-gray-200 text-center">Bulan & Tahun</th>
                        <th scope="col" class="px-4 py-3 border-b border-gray-200 text-center">Minggu Ke-</th>
                        <th scope="col" class="px-4 py-3 border-b border-gray-200 text-center bg-blue-50">IPH Kab. Mojokerto</th>
                        <th scope="col" class="px-4 py-3 border-b border-gray-200 text-center">IPH Kab. Sidoarjo</th>
                        <th scope="col" class="px-4 py-3 border-b border-gray-200 text-center">IPH Kab. Jombang</th>
                        <th scope="col" class="px-4 py-3 border-b border-gray-200 text-center">IPH Kota Mojokerto</th>
                        <th scope="col" class="px-4 py-3 border-b border-gray-200">Komoditas yang Mempengaruhi IPH Kab. Mojokerto</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($analyticalMatrix as $row)
                        <tr class="bg-white border-b hover:bg-gray-50">
                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                {{ $bulanNames[$row['bulan']] }} {{ $row['tahun'] }}
                            </td>
                            <td class="px-4 py-3 text-center font-medium">
                                {{ ['1' => 'I', '2' => 'II', '3' => 'III', '4' => 'IV', '5' => 'V'][$row['minggu']] ?? $row['minggu'] }}
                            </td>
                            <td class="px-4 py-3 text-center font-bold bg-blue-50">
                                @if(isset($row['regions']['3516']))
                                    {{ number_format($row['regions']['3516'], 4, ',', '.') }}
                                @else
                                    <span class="text-gray-300">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if(isset($row['regions']['3515']))
                                    {{ number_format($row['regions']['3515'], 4, ',', '.') }}
                                @else
                                    <span class="text-gray-300">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if(isset($row['regions']['3517']))
                                    {{ number_format($row['regions']['3517'], 4, ',', '.') }}
                                @else
                                    <span class="text-gray-300">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if(isset($row['regions']['3576']))
                                    {{ number_format($row['regions']['3576'], 4, ',', '.') }}
                                @else
                                    <span class="text-gray-300">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700 align-top">
                                <div class="mb-2">
                                    <div class="text-xs font-semibold text-gray-500 mb-1">Komoditas Penyumbang</div>
                                    @if(isset($row['commodities']) && $row['commodities']->count() > 0)
                                        <ul class="list-disc list-inside">
                                        @foreach($row['commodities'] as $com)
                                            <li>
                                                {{ $com->nama_komoditas }} (Andil: {{ number_format($com->andil, 4, ',', '.') }})
                                                @if($com->harga)
                                                    <span class="text-gray-400 mx-1">|</span> Harga: <span class="font-medium text-gray-900">Rp{{ number_format($com->harga, 0, ',', '.') }}</span>
                                                @endif
                                            </li>
                                        @endforeach
                                        </ul>
                                    @else
                                        <span class="text-gray-400 italic">Tidak ada rincian komoditas</span>
                                    @endif
                                </div>
                                @if(isset($row['regions']['3516']))
                                <div class="pt-2 border-t border-gray-100">
                                    <div class="text-xs font-semibold text-gray-500 mb-1">Ranking IPH</div>
                                    <div class="flex flex-wrap gap-x-3 gap-y-1 text-xs">
                                        <span>Nasional: <span class="font-bold text-gray-900">{{ isset($row['ranking_nasional']) ? '#' . $row['ranking_nasional'] : 'Belum tersedia' }}</span></span>
                                        <span>Se-Jawa: <span class="font-bold text-gray-900">{{ isset($row['ranking_se_jawa']) ? '#' . $row['ranking_se_jawa'] : 'Belum tersedia' }}</span></span>
                                        <span>Jawa Timur: <span class="font-bold text-gray-900">{{ isset($row['ranking_jawa_timur']) ? '#' . $row['ranking_jawa_timur'] : 'Belum tersedia' }}</span></span>
                                    </div>
                                </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                <p class="text-lg font-medium text-gray-900">Data IPH tidak ditemukan pada rentang periode ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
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
                    height: 384, // h-96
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
