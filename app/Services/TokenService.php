<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class TokenService
{
    protected $cacheKey = 'swg_token';

    public function getToken()
    {
        if (Cache::has($this->cacheKey)) {
            return Cache::get($this->cacheKey);
        }

        return $this->fetchAndCacheNewToken();
    }

    protected function fetchAndCacheNewToken()
    {
        $response = Http::asForm()->post(env('SUNWORLD_TOKEN_URL'), [
            'grant_type' => 'client_credentials',
            'client_id' => env('SUNWORLD_CLIENT_ID'),
            'client_secret' => env('SUNWORLD_CLIENT_SECRET'),
            'scope' => env('SUNWORLD_SCOPE'),
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $accessToken = $data['access_token'];
            $expiresIn = $data['expires_in'];

            Cache::put($this->cacheKey, $accessToken, now()->addSeconds($expiresIn - 60));

            return $accessToken;
        }

        throw new \Exception('Không lấy được access token');
    }
}
