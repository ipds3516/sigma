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
                @foreach($variants as $variant)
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
        
        @if($prices->total() > 0)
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

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                <tr>
                    <th scope="col" class="px-6 py-3 w-16 text-center">No</th>
                    <th scope="col" class="px-6 py-3">Tanggal</th>
                    <th scope="col" class="px-6 py-3">Komoditas</th>
                    <th scope="col" class="px-6 py-3 text-right">Harga</th>
                    <th scope="col" class="px-6 py-3">Satuan</th>
                    <th scope="col" class="px-6 py-3 text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($prices as $index => $price)
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-6 py-4 text-center">{{ $prices->firstItem() + $index }}</td>
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($price->tanggal)->locale('id')->translatedFormat('d F Y') }}
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-900">
                            {{ $price->variant->nama ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-right font-bold text-gray-900">
                            @if($price->harga !== null)
                                Rp{{ number_format($price->harga, 0, ',', '.') }}
                            @else
                                <span class="text-gray-400 font-normal">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            {{ $price->variant->satuan ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($price->harga !== null)
                                <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Tersedia</span>
                            @else
                                <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Tidak Tersedia</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            <p class="text-lg font-medium text-gray-900">Data tidak ditemukan untuk filter yang dipilih.</p>
                            <p class="text-sm mt-1">Silakan sesuaikan filter tanggal atau komoditas.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($prices->hasPages())
        <div class="p-4 border-t border-gray-200">
            {{ $prices->links() }}
        </div>
    @endif
</div>

@endsection
