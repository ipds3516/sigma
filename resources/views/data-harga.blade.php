@extends('layouts.app')

@section('content')

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Data Harga Harian</h2>
    <p class="text-sm text-gray-500 mt-1">Kabupaten Mojokerto (3516)</p>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
    <form method="GET" action="{{ url('/data-harga') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        <div>
            <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Awal</label>
            <input type="date" id="start_date" name="start_date" value="{{ request('start_date', $startDate) }}" 
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2">
        </div>
        
        <div>
            <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Akhir</label>
            <input type="date" id="end_date" name="end_date" value="{{ request('end_date', $endDate) }}" 
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2">
        </div>
        
        <div>
            <label for="variant_id" class="block text-sm font-medium text-gray-700 mb-1">Komoditas</label>
            <select id="variant_id" name="variant_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2">
                <option value="">Semua Komoditas</option>
                @foreach($allVariantsList as $variant)
                    <option value="{{ $variant->id }}" {{ request('variant_id') == $variant->id ? 'selected' : '' }}>
                        {{ $variant->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="flex space-x-2">
            <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md shadow-sm transition-colors">
                Tampilkan
            </button>
            <a href="{{ url('/data-harga') }}" class="flex-none bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-4 rounded-md shadow-sm transition-colors text-center border border-gray-300">
                Reset
            </a>
        </div>
    </form>
    
    @if ($errors->any())
        <div class="mt-4 p-3 bg-red-50 text-red-700 text-sm rounded-md border border-red-200">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>

<!-- Table & Actions -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="p-4 border-b border-gray-200 flex justify-between items-center bg-gray-50">
        <h3 class="font-semibold text-gray-800">Hasil Pengecekan Harga</h3>
        
        @if($variantsPaginated->total() > 0 && !empty($latestDates))
            <form method="GET" action="{{ url('/data-harga') }}">
                <input type="hidden" name="start_date" value="{{ request('start_date', $startDate) }}">
                <input type="hidden" name="end_date" value="{{ request('end_date', $endDate) }}">
                <input type="hidden" name="variant_id" value="{{ request('variant_id') }}">
                <input type="hidden" name="export" value="csv">
                <button type="submit" class="inline-flex items-center space-x-2 bg-green-600 hover:bg-green-700 text-white font-medium py-1.5 px-3 rounded-md shadow-sm transition-colors text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    <span>Download CSV</span>
                </button>
            </form>
        @endif
    </div>

    <div class="overflow-x-auto relative shadow-inner">
        <table class="w-full text-sm text-left text-gray-500 min-w-max border-collapse">
            <thead class="text-xs text-gray-700 bg-gray-100 uppercase sticky top-0 z-30">
                <tr>
                    <th scope="col" rowspan="2" class="px-4 py-3 text-center border-b border-gray-200 md:sticky md:left-0 md:z-20 bg-gray-100 min-w-[50px] md:shadow-[1px_0_0_0_#e5e7eb]">No</th>
                    <th scope="col" rowspan="2" class="px-4 py-3 border-b border-gray-200 sticky left-0 md:left-[50px] z-20 bg-gray-100 min-w-[150px] md:min-w-[200px] shadow-[1px_0_0_0_#e5e7eb]">Komoditas</th>
                    <th scope="col" rowspan="2" class="px-4 py-3 border-b border-gray-200 md:sticky md:left-[250px] md:z-20 bg-gray-100 min-w-[80px] md:shadow-[2px_0_4px_-1px_rgba(0,0,0,0.1)]">Satuan</th>
                    
                    @foreach($latestDates as $date)
                        <th scope="col" colspan="3" class="px-4 py-2 text-center border-b border-r border-gray-300 bg-gray-50">
                            {{ \Carbon\Carbon::parse($date)->locale('id')->translatedFormat('j M Y') }}
                        </th>
                    @endforeach
                </tr>
                <tr>
                    @foreach($latestDates as $date)
                        <th scope="col" class="px-3 py-2 text-right border-b border-gray-200 bg-gray-50 min-w-[90px]">Harga</th>
                        <th scope="col" class="px-3 py-2 text-right border-b border-gray-200 bg-gray-50 min-w-[100px]">Δ Rp</th>
                        <th scope="col" class="px-3 py-2 text-right border-b border-r border-gray-300 bg-gray-50 min-w-[90px]">Δ %</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse($variantsPaginated as $index => $variant)
                    <tr class="bg-white border-b hover:bg-gray-50 group">
                        <td class="px-4 py-3 text-center font-medium text-gray-900 md:sticky md:left-0 md:z-10 bg-white group-hover:bg-gray-50 md:shadow-[1px_0_0_0_#e5e7eb]">
                            {{ $variantsPaginated->firstItem() + $index }}
                        </td>
                        <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap sticky left-0 md:left-[50px] z-10 bg-white group-hover:bg-gray-50 shadow-[1px_0_0_0_#e5e7eb]">
                            {{ $variant->nama }}
                        </td>
                        <td class="px-4 py-3 text-gray-600 whitespace-nowrap md:sticky md:left-[250px] md:z-10 bg-white group-hover:bg-gray-50 md:shadow-[2px_0_4px_-1px_rgba(0,0,0,0.05)]">
                            {{ $variant->satuan }}
                        </td>
                        
                        @foreach($latestDates as $date)
                            @php
                                $cellData = $matrix[$variant->id][$date] ?? ['harga' => null, 'delta_rp' => null, 'delta_pct' => null];
                                $harga = $cellData['harga'];
                                $deltaRp = $cellData['delta_rp'];
                                $deltaPct = $cellData['delta_pct'];
                                
                                $isUp = $deltaRp > 0;
                                $isDown = $deltaRp < 0;
                                $isNeutral = $deltaRp === 0 || $deltaRp === 0.0;
                                
                                $colorClass = $isUp ? 'text-red-600' : ($isDown ? 'text-green-600' : 'text-gray-500');
                                $sign = $isUp ? '+' : '';
                            @endphp
                            
                            <td class="px-3 py-3 text-right font-bold text-gray-900 border-l border-gray-100">
                                @if($harga !== null)
                                    {{ number_format($harga, 0, ',', '.') }}
                                @else
                                    <span class="text-gray-300 font-normal">-</span>
                                @endif
                            </td>
                            
                            <td class="px-3 py-3 text-right text-xs {{ $colorClass }}">
                                @if($harga !== null && $deltaRp !== null)
                                    {{ $sign }}{{ number_format($deltaRp, 0, ',', '.') }}
                                @else
                                    <span class="text-gray-300 font-normal">-</span>
                                @endif
                            </td>
                            
                            <td class="px-3 py-3 text-right text-xs {{ $colorClass }} border-r border-gray-200">
                                @if($harga !== null && $deltaPct !== null)
                                    {{ $sign }}{{ number_format($deltaPct, 2, ',', '.') }}%
                                @else
                                    <span class="text-gray-300 font-normal">-</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ 3 + (count($latestDates) * 3) }}" class="px-6 py-12 text-center text-gray-500 sticky left-0">
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            <p class="text-lg font-medium text-gray-900">Data tidak ditemukan untuk filter yang dipilih.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($variantsPaginated->hasPages())
        <div class="p-4 border-t border-gray-200">
            {{ $variantsPaginated->links() }}
        </div>
    @endif
</div>

@endsection
