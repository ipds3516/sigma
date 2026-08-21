<?php

namespace App\Filament\Widgets;

use App\Models\DailyPrice;
use App\Models\SyncLog;
use App\Models\Variant;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStats extends BaseWidget
{
    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        $totalVariants = Variant::where('is_active', true)->count();
        $totalPrices = DailyPrice::count();
        
        $latestDate = DailyPrice::whereNotNull('harga')->max('tanggal');
        $latestDateFormatted = $latestDate ? \Carbon\Carbon::parse($latestDate)->format('d M Y') : 'N/A';
        
        $latestSync = SyncLog::orderBy('started_at', 'desc')->first();
        
        $syncDesc = 'Belum ada sync';
        $syncColor = 'gray';
        $syncIcon = 'heroicon-o-x-circle';
        
        if ($latestSync) {
            $syncDesc = $latestSync->started_at->format('d M Y H:i');
            if ($latestSync->status === 'success') {
                $syncColor = 'success';
                $syncIcon = 'heroicon-o-check-circle';
            } elseif ($latestSync->status === 'running') {
                $syncColor = 'warning';
                $syncIcon = 'heroicon-o-arrow-path';
            } else {
                $syncColor = 'danger';
                $syncIcon = 'heroicon-o-exclamation-triangle';
            }
        }

        return [
            Stat::make('Total Komoditas Aktif', $totalVariants)
                ->description('Sumber dari SP2KP')
                ->descriptionIcon('heroicon-m-rectangle-stack')
                ->color('primary'),
                
            Stat::make('Total Record Harga', number_format($totalPrices, 0, ',', '.') . ' Baris')
                ->description("Data terakhir: {$latestDateFormatted}")
                ->descriptionIcon('heroicon-m-calendar')
                ->color('success'),
                
            Stat::make('Status Sync Terakhir', $latestSync ? ucfirst($latestSync->status) : 'N/A')
                ->description($syncDesc)
                ->descriptionIcon($syncIcon)
                ->color($syncColor),
        ];
    }
}
