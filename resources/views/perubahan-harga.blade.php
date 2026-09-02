@extends('layouts.app')

@section('title', 'Perubahan Harga Komoditas')
@section('page_title', 'Perubahan Harga Komoditas')

@section('content')

<!-- Date Filter Form -->
<div class="mb-6 flex justify-between items-center bg-white p-4 rounded-xl shadow-sm border border-gray-200">
    <div>
        <h3 class="text-sm font-bold text-gray-800">Pratinjau Data Tanggal</h3>
        <p class="text-xs text-gray-500">Pilih tanggal untuk melihat daftar perubahan harga.</p>
    </div>
    <form method="GET" action="{{ route('perubahan-harga') }}" class="flex items-center space-x-3">
        <input type="date" name="date" id="date" value="{{ request('date', $latestDateStr ?? date('Y-m-d')) }}" 
            class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-2 px-3">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md text-sm transition-colors">
            Tampilkan
        </button>
        @if(request()->has('date'))
            <a href="{{ route('perubahan-harga') }}" class="text-xs text-gray-500 hover:text-blue-600 underline">Reset ke Hari Ini</a>
        @endif
    </form>
</div>

<div class="mb-8">
    <div class="flex items-center space-x-3 mb-2">
        <h2 class="text-2xl font-bold text-gray-900">Perubahan Harga Komoditas</h2>
    </div>
    <p class="text-gray-500">
        Menampilkan komoditas yang mengalami pergerakan harga
        @if($latestDateStr)
            pada tanggal <strong>{{ \Carbon\Carbon::parse($latestDateStr)->format('d M Y') }}</strong>
        @else
            hari ini
        @endif
    </p>
</div>

<!-- Panduan / Legend Box -->
<div class="bg-blue-50 border border-blue-100 rounded-xl p-5 mb-8">
    <h4 class="text-sm font-bold text-blue-900 mb-3 flex items-center">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        Panduan Klasifikasi Gejolak Harga (Ambang Batas)
    </h4>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
        <div class="flex items-start">
            <span class="w-3 h-3 rounded-full bg-red-500 mt-1 mr-2 shrink-0"></span>
            <div>
                <p class="font-semibold text-gray-900">Siaga (Merah)</p>
                <p class="text-gray-600">Terjadi perubahan <strong>&ge; 3,0%</strong> (Naik/Turun). Menandakan gejolak harga yang sangat tajam.</p>
            </div>
        </div>
        <div class="flex items-start">
            <span class="w-3 h-3 rounded-full bg-yellow-500 mt-1 mr-2 shrink-0"></span>
            <div>
                <p class="font-semibold text-gray-900">Waspada (Kuning)</p>
                <p class="text-gray-600">Terjadi perubahan <strong>1,0% &ndash; 2,9%</strong>. Menandakan pergerakan yang cukup mencolok.</p>
            </div>
        </div>
        <div class="flex items-start">
            <span class="w-3 h-3 rounded-full bg-green-500 mt-1 mr-2 shrink-0"></span>
            <div>
                <p class="font-semibold text-gray-900">Aman (Hijau)</p>
                <p class="text-gray-600">Terjadi perubahan <strong>&lt; 1,0%</strong>. Fluktuasi sangat ringan dan masih dalam batas wajar pasar.</p>
            </div>
        </div>
    </div>
</div>

@if(!$latestDateStr)
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
        <h3 class="text-lg font-medium text-gray-900">Belum ada data tersedia</h3>
        <p class="text-gray-500 mt-1">Belum ada data pergerakan harga untuk dianalisis.</p>
    </div>
@else

    @php
        $groups = [
            [
                'id' => 'siaga',
                'title' => 'Kelompok Siaga',
                'desc' => 'Pergerakan harga sangat signifikan, butuh perhatian segera.',
                'items' => $siaga,
                'color' => 'red',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>'
            ],
            [
                'id' => 'waspada',
                'title' => 'Kelompok Waspada',
                'desc' => 'Terdapat pergerakan harga yang cukup mencolok.',
                'items' => $waspada,
                'color' => 'yellow',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>'
            ],
            [
                'id' => 'aman',
                'title' => 'Kelompok Aman (Ada Perubahan)',
                'desc' => 'Harga mengalami perubahan namun masih dalam batas wajar/normal.',
                'items' => $aman,
                'color' => 'green',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>'
            ]
        ];
    @endphp

    @foreach($groups as $group)
        @php
            $color = $group['color'];
        @endphp
        <div id="{{ $group['id'] }}" class="mb-12 pt-4">
            <div class="flex items-center space-x-3 mb-6 border-b border-gray-200 pb-4">
                <div class="p-3 bg-{{ $color }}-50 text-{{ $color }}-600 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $group['icon'] !!}</svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900">{{ $group['title'] }}</h3>
                    <p class="text-sm text-gray-500">{{ $group['desc'] }}</p>
                </div>
            </div>

            @if(count($group['items']) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($group['items'] as $item)
                        @php
                            $isUp = $item['direction'] === 'Naik';
                            $isDown = $item['direction'] === 'Turun';
                            $sign = $isUp ? '+' : ($isDown ? '' : '');
                        @endphp
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden relative">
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
            @else
                <div class="bg-gray-50 rounded-xl border border-gray-200 p-8 text-center">
                    <p class="text-gray-500 font-medium">Tidak ada komoditas dalam status tersebut saat ini.</p>
                </div>
            @endif
        </div>
    @endforeach

@endif
@endsection
