<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Support\Facades\View;
use App\Models\SyncLog;
use App\Services\PriceAnalysisService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            $service = app(PriceAnalysisService::class);
            $latestDateStr = $service->getLatestAvailableDate();
            
            $latestSync = SyncLog::whereIn('status', ['success', 'partial'])
                ->orderBy('started_at', 'desc')
                ->first();
                
            $todayStr = now()->timezone('Asia/Jakarta')->format('Y-m-d');
            $isDataNotYetAvailable = ($latestDateStr && $latestDateStr !== $todayStr);
            
            $view->with(compact('latestDateStr', 'latestSync', 'isDataNotYetAvailable'));
        });
    }
}
