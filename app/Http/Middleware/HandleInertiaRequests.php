<?php

namespace App\Http\Middleware;

use App\Models\SyncLog;
use App\Services\PriceAnalysisService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $service = app(PriceAnalysisService::class);
        $targetDate = $request->query('date');

        if ($targetDate && ! strtotime($targetDate)) {
            $targetDate = null;
        }

        $realLatestDateStr = $service->getLatestAvailableDate();
        $latestDateStr = $targetDate ?: $realLatestDateStr;

        $latestSync = SyncLog::whereIn('status', ['success', 'partial'])
            ->orderBy('started_at', 'desc')
            ->first();

        $todayStr = now()->timezone('Asia/Jakarta')->format('Y-m-d');
        $isTimeTravelMode = (bool) $targetDate;
        $isDataNotYetAvailable = ! $isTimeTravelMode && ($realLatestDateStr && $realLatestDateStr !== $todayStr);

        return [
            ...parent::share($request),
            'appMeta' => [
                'latestDateStr' => $latestDateStr,
                'latestDateFormatted' => $latestDateStr
                    ? Carbon::parse($latestDateStr)->locale('id')->translatedFormat('d F Y')
                    : null,
                'realLatestDateStr' => $realLatestDateStr,
                'isTimeTravelMode' => $isTimeTravelMode,
                'isDataNotYetAvailable' => $isDataNotYetAvailable,
                'latestSync' => $latestSync ? [
                    'started_at_formatted' => $latestSync->started_at?->format('d/m/Y H:i'),
                    'status' => $latestSync->status,
                ] : null,
                'currentYear' => (int) date('Y'),
                'currentPath' => $request->path() === '/' ? '/' : '/' . ltrim($request->path(), '/'),
            ],
        ];
    }
}
