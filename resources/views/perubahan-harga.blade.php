@extends('layouts.app')

@section('title', 'Perubahan Harga Komoditas')
@section('page_title', 'Perubahan Harga Komoditas')

@section('content')

<div class="mb-8">
    <div class="flex items-center space-x-3 mb-2">
        <a href="/" class="text-gray-500 hover:text-blue-600 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h2 class="text-2xl font-bold text-gray-900">Perubahan Harga Komoditas</h2>
    </div>
    <p class="text-gray-500 ml-9">
        Menampilkan komoditas yang mengalami pergerakan harga
        @if($latestDateStr)
            pada tanggal <strong>{{ \Carbon\Carbon::parse($latestDateStr)->format('d M Y') }}</strong>
        @else
            hari ini
        @endif
    </p>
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
