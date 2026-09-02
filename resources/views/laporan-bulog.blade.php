@extends('layouts.app')

@section('title', 'Laporan Khusus Bulog')
@section('page_title', 'Laporan Khusus Bulog')

@section('content')

<!-- Date Filter Form -->
<div class="mb-6 flex justify-between items-center bg-white p-4 rounded-xl shadow-sm border border-gray-200">
    <div>
        <h3 class="text-sm font-bold text-gray-800">Pratinjau Data Tanggal</h3>
        <p class="text-xs text-gray-500">Pilih tanggal untuk melihat laporan bulog di hari tersebut.</p>
    </div>
    <form method="GET" action="{{ route('laporan-bulog') }}" class="flex items-center space-x-3">
        <input type="date" name="date" id="date" value="{{ request('date', $latestDateStr ?? date('Y-m-d')) }}" 
            class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-2 px-3">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md text-sm transition-colors">
            Tampilkan
        </button>
        @if(request()->has('date'))
            <a href="{{ route('laporan-bulog') }}" class="text-xs text-gray-500 hover:text-blue-600 underline">Reset ke Hari Ini</a>
        @endif
    </form>
</div>

<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <div class="flex items-center space-x-3 mb-2">
            <h2 class="text-2xl font-bold text-gray-900">Laporan Pemantauan Bulog Kab. Mojokerto</h2>
        </div>
        <p class="text-gray-500">
            Pemantauan stabilitas harga Beras dan Minyakita terhadap Harga Eceran Tertinggi (HET) selama 30 hari terakhir.
        </p>
    </div>
</div>

<!-- RINGKASAN HARI INI -->
<h3 class="text-lg font-bold text-gray-800 mb-4">Harga Terkini vs HET</h3>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    @foreach($summary as $key => $item)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 relative overflow-hidden">
            @if($item['is_above_het'])
                <div class="absolute top-0 right-0 w-16 h-16 overflow-hidden">
                    <div class="absolute transform rotate-45 bg-red-500 text-white text-[10px] font-bold py-1 right-[-35px] top-[32px] w-[170px] text-center shadow-sm">
                        DI ATAS HET
                    </div>
                </div>
            @endif

            <h4 class="text-gray-500 text-sm font-medium mb-1">{{ $item['name'] }}</h4>
            <div class="flex items-baseline space-x-2 mb-3">
                <span class="text-2xl font-bold {{ $item['is_above_het'] ? 'text-red-600' : 'text-gray-900' }}">Rp{{ number_format($item['current_price'], 0, ',', '.') }}</span>
            </div>

            <div class="flex items-center justify-between text-sm pt-3 border-t border-gray-100">
                <div class="flex flex-col">
                    <span class="text-xs text-gray-400">Batas HET</span>
                    <span class="font-semibold text-gray-700">
                        {{ $item['het'] > 0 ? 'Rp' . number_format($item['het'], 0, ',', '.') : 'Belum Ditetapkan' }}
                    </span>
                </div>

                @if($item['delta'] != 0)
                    <div class="flex flex-col items-end">
                        <span class="text-[10px] text-gray-400 font-medium uppercase tracking-wider mb-0.5">{{ $item['delta'] > 0 ? 'Naik dari kemarin' : 'Turun dari kemarin' }}</span>
                        <div class="flex items-center font-medium {{ $item['delta'] > 0 ? 'text-red-600' : 'text-green-600' }} bg-{{ $item['delta'] > 0 ? 'red' : 'green' }}-50 px-2 py-1 rounded-md">
                            @if($item['delta'] > 0)
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                            @else
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
                            @endif
                            Rp{{ number_format(abs($item['delta']), 0, ',', '.') }}
                        </div>
                    </div>
                @else
                    <div class="flex flex-col items-end">
                        <span class="text-[10px] text-gray-400 font-medium uppercase tracking-wider mb-0.5">Tren Harga</span>
                        <div class="flex items-center font-medium text-gray-500 bg-gray-50 px-2 py-1 rounded-md">
                            Stabil
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endforeach
</div>

<!-- Cross Region Comparison Table -->
<h3 class="text-lg font-bold text-gray-800 mt-10 mb-4">Komparasi Harga Komoditas Bulog Antar Wilayah Sekitar (Hari Ini)</h3>
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-10">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500 border-collapse">
            <thead class="text-xs text-gray-700 bg-gray-100 uppercase">
                <tr>
                    <th class="px-4 py-3 border-b border-gray-200">Komoditas</th>
                    <th class="px-4 py-3 border-b border-gray-200 text-center">Batas HET</th>
                    @foreach($targetRegions as $reg)
                        <th class="px-4 py-3 border-b border-gray-200 text-center {{ $reg->kode_kab_kota == '3516' ? 'bg-blue-50' : '' }}">
                            {{ str_replace(['Kabupaten ', 'Kota '], ['Kab. ', 'Kota '], $reg->nama) }}
                            @if($reg->kode_kab_kota == '3516')
                                <br><span class="text-[10px] text-blue-600">(Wilayah Utama)</span>
                            @endif
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($comparisonMatrix as $key => $item)
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">
                            {{ $item['nama'] }}
                        </td>
                        <td class="px-4 py-3 text-center text-gray-600 font-semibold border-r border-gray-100">
                            {{ $item['het'] > 0 ? 'Rp' . number_format($item['het'], 0, ',', '.') : '-' }}
                        </td>
                        @foreach($targetRegions as $reg)
                            @php
                                $regionData = $item['regions'][$reg->kode_kab_kota] ?? null;
                                $harga = $regionData['harga'] ?? null;
                                $isAboveHet = $regionData['is_above_het'] ?? false;
                            @endphp
                            <td class="px-4 py-3 text-center {{ $reg->kode_kab_kota == '3516' ? 'bg-blue-50/30' : '' }}">
                                @if($harga !== null)
                                    <span class="font-bold {{ $isAboveHet ? 'text-red-600' : 'text-gray-900' }}">
                                        Rp{{ number_format($harga, 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="text-gray-400 italic">Belum rilis</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- CHART BERAS -->
<div class="mb-8">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h3 class="text-lg font-bold text-gray-800">Komparasi Tren Harga Beras (30 Hari)</h3>
            <p class="text-sm text-gray-500">Melihat gap harga antara Beras Premium, Medium, dan SPHP.</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div id="chartBeras" class="w-full h-[400px]"></div>
    </div>
</div>

<!-- CHART MINYAKITA -->
<div class="mb-8">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h3 class="text-lg font-bold text-gray-800">Tren Harga Minyakita (30 Hari)</h3>
            <p class="text-sm text-gray-500">Pemantauan kepatuhan harga pasar terhadap HET Minyakita.</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div id="chartMinyakita" class="w-full h-[350px]"></div>
    </div>
</div>



@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const datesRaw = @json($dates);
        const chartData = @json($chartData);

        // Format dates for X-Axis (e.g. "12 Aug")
        const categories = datesRaw.map(date => {
            const d = new Date(date);
            return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
        });

        // -----------------------------
        // CHART 1: BERAS
        // -----------------------------
        const berasSeries = [
            chartData.premium,
            chartData.medium,
            chartData.sphp
        ];

        const berasOptions = {
            series: berasSeries,
            chart: {
                type: 'line',
                height: 400,
                fontFamily: 'Inter, sans-serif',
                toolbar: { show: false },
                zoom: { enabled: false }
            },
            colors: ['#8b5cf6', '#f59e0b', '#3b82f6'], // Purple (Premium), Yellow (Medium), Blue (SPHP)
            dataLabels: {
                enabled: true,
                formatter: function (val) {
                    return val ? "Rp" + new Intl.NumberFormat('id-ID').format(val) : "";
                }
            },
            stroke: {
                curve: 'smooth',
                width: 3
            },
            grid: {
                borderColor: '#f1f1f1',
                padding: { bottom: 20 }
            },
            annotations: {
                y: [
                    {
                        y: 12500,
                        borderColor: '#ef4444',
                        strokeDashArray: 5,
                        label: {
                            borderColor: '#ef4444',
                            style: { color: '#fff', background: '#ef4444', fontWeight: 600 },
                            text: 'HET SPHP & Medium (Rp 12.500)'
                        }
                    },
                    {
                        y: 14900,
                        borderColor: '#f97316',
                        strokeDashArray: 5,
                        label: {
                            borderColor: '#f97316',
                            style: { color: '#fff', background: '#f97316', fontWeight: 600 },
                            text: 'HET Premium (Rp 14.900)'
                        }
                    }
                ]
            },
            xaxis: {
                categories: categories,
                labels: { style: { colors: '#6b7280' } }
            },
            yaxis: {
                labels: {
                    style: { colors: '#6b7280' },
                    formatter: function (value) {
                        return "Rp " + new Intl.NumberFormat('id-ID').format(value);
                    }
                },
                min: function(min) { return (min && min < 10000) ? min : 10000; }, // Ensure HET lines are visible
                max: function(max) { return (max && max > 16000) ? max : 16000; }
            },
            legend: {
                position: 'top',
                horizontalAlign: 'right'
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return val ? "Rp " + new Intl.NumberFormat('id-ID').format(val) : 'Data Kosong';
                    }
                }
            }
        };

        const chartBeras = new ApexCharts(document.querySelector("#chartBeras"), berasOptions);
        chartBeras.render();

        // -----------------------------
        // CHART 2: MINYAKITA
        // -----------------------------
        const minyakitaSeries = [chartData.minyakita];

        const minyakitaOptions = {
            series: minyakitaSeries,
            chart: {
                type: 'area', // Area chart looks good for single commodity
                height: 350,
                fontFamily: 'Inter, sans-serif',
                toolbar: { show: false },
                zoom: { enabled: false }
            },
            colors: ['#eab308'], // Minyakita color (Yellow-ish)
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.4,
                    opacityTo: 0.05,
                    stops: [0, 90, 100]
                }
            },
            dataLabels: {
                enabled: true,
                formatter: function (val) {
                    return val ? "Rp" + new Intl.NumberFormat('id-ID').format(val) : "";
                }
            },
            stroke: {
                curve: 'smooth',
                width: 3
            },
            grid: {
                borderColor: '#f1f1f1'
            },
            annotations: {
                y: [
                    {
                        y: 15700,
                        borderColor: '#ef4444',
                        strokeDashArray: 5,
                        label: {
                            borderColor: '#ef4444',
                            style: { color: '#fff', background: '#ef4444', fontWeight: 600, fontSize: '13px' },
                            text: 'Batas HET Minyakita (Rp 15.700)'
                        }
                    }
                ]
            },
            xaxis: {
                categories: categories,
                labels: { style: { colors: '#6b7280' } }
            },
            yaxis: {
                labels: {
                    style: { colors: '#6b7280' },
                    formatter: function (value) {
                        return "Rp " + new Intl.NumberFormat('id-ID').format(value);
                    }
                },
                min: function(min) { return (min && min < 14000) ? min : 14000; },
                max: function(max) { return (max && max > 17000) ? max : 17000; }
            },
            legend: { show: false },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return val ? "Rp " + new Intl.NumberFormat('id-ID').format(val) : 'Data Kosong';
                    }
                }
            }
        };

        const chartMinyakita = new ApexCharts(document.querySelector("#chartMinyakita"), minyakitaOptions);
        chartMinyakita.render();
    });
</script>
@endpush
