<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Sp2kpService
{
    /**
     * Fetch variants from SP2KP API.
     *
     * @return array
     * @throws Exception
     */
    public function fetchVariants(): array
    {
        $url = 'https://api-sp2kp.kemendag.go.id/master/api/variant';
        
        try {
            $response = Http::timeout(30)->get($url, [
                'take' => 9999,
                'tipe_komoditas_id' => 1,
                'is_public' => 'true',
                'sort' => '[{"selector":"nama","desc":false}]',
            ]);
        } catch (Exception $e) {
            throw new Exception("Connection error to SP2KP API: " . $e->getMessage());
        }

        if ($response->failed()) {
            throw new Exception("Failed to fetch SP2KP variants. HTTP Status: " . $response->status());
        }

        $json = $response->json();

        if (!isset($json['data']) || !is_array($json['data'])) {
            throw new Exception("Invalid or missing 'data' in SP2KP variant response.");
        }

        return $json['data'];
    }

    /**
     * Fetch daily prices from SP2KP API.
     *
     * @param string $variantId
     * @param string $startDate (Y-m-d)
     * @param string $endDate (Y-m-d)
     * @return array
     * @throws Exception
     */
    public function fetchDailyPrices(string $variantId, string $startDate, string $endDate, string $regionCode = '3516'): array
    {
        $url = 'https://api-sp2kp.kemendag.go.id/report/api/average-price/export-variant-daily-json';

        try {
            $response = Http::timeout(60)
                ->retry(3, 2000, function ($exception, $request) {
                    return $exception instanceof \Illuminate\Http\Client\RequestException && $exception->response->status() === 429;
                })
                ->asMultipart()
                ->post($url, [
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'level' => '3',
                    'variant_id' => $variantId,
                    'kode_provinsi' => '35',
                    'kode_kab_kota' => $regionCode,
                    'skip_sat_sun' => 'true',
                    'tipe_komoditas' => '1',
                ]);
        } catch (Exception $e) {
            throw new Exception("Connection error to SP2KP API: " . $e->getMessage());
        }

        if ($response->failed()) {
            throw new Exception("Failed to fetch SP2KP prices. HTTP Status: " . $response->status());
        }

        $json = $response->json();

        if (($json['status'] ?? '') !== 'success') {
            throw new Exception("SP2KP API returned non-success status: " . ($json['message'] ?? 'Unknown error'));
        }

        if (!isset($json['data']) || !is_array($json['data'])) {
            // Null data or empty data is valid if the API returns no data, we can just return empty array
            // Wait, the spec says "handle data = null, empty data". 
            // So if it's not an array or it's null, we just return empty array.
            return [];
        }

        return $json['data'];
    }
}
