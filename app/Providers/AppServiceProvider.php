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
    {;
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            $service = app(PriceAnalysisService::class);
            $targetDate = request('date');
            
            // Validate targetDate is valid date format to prevent bad input
            if ($targetDate && !strtotime($targetDate)) {
                $targetDate = null;
            }
            
            $realLatestDateStr = $service->getLatestAvailableDate();
            $latestDateStr = $targetDate ?: $realLatestDateStr;
            
            $latestSync = SyncLog::whereIn('status', ['success', 'partial'])
                ->orderBy('started_at', 'desc')
                ->first();
                
            $todayStr = now()->timezone('Asia/Jakarta')->format('Y-m-d');
            $isTimeTravelMode = (bool) $targetDate;
            
            // It's considered 'not available yet' only if we're not time traveling and the latest real data isn't today
            $isDataNotYetAvailable = !$isTimeTravelMode && ($realLatestDateStr && $realLatestDateStr !== $todayStr);
            
            $view->with(compact('latestDateStr', 'latestSync', 'isDataNotYetAvailable', 'isTimeTravelMode', 'realLatestDateStr'));
        });
    }
}
