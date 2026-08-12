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
}
