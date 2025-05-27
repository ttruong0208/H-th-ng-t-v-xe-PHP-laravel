<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Helpers
{
    public static function cacheData($nameCache, $token, $url, $queryParams = [], $time = 3600, $isGetAll = false)
    {
        $cacheKey = self::generateCacheKey($nameCache, $url, $queryParams);
        return Cache::remember($cacheKey, $time, function () use ($token, $url, $isGetAll) {
            return self::getDataApi($token, $url, $isGetAll);
        });
    }

    public static function getDataApi($token, $url, $isGetAll = false)
    {
        try {
            $res = Http::withToken($token)->get($url);
            if ($res->successful()) {
                $responseData = $res->json();
                return $isGetAll ? $responseData : ($responseData['data'] ?? []);
            }
            return $res->json() ?? []; // Trả về mảng rỗng nếu có lỗi
        } catch (\Exception $e) {
            Log::error("API call failed: " . $e->getMessage());
        }
    }

    public static function generateCacheKey($nameCache, $url, $queryParams = [])
    {
        return $nameCache . '_' . crc32($url . json_encode($queryParams));
    }

    public static function getToken($main_url, $client_id, $client_secret)
    {
        $tokenData = Cache::get('api_token_vexere');

        if (!$tokenData || !isset($tokenData['expires_at']) || $tokenData['expires_at'] <= now()) {
            try {
                $response = Http::asForm()->post($main_url . "/v3/token", [
                    'grant_type' => 'client_credentials',
                    'client_id' => $client_id,
                    'client_secret' => $client_secret,
                ]);

                if ($response->successful()) {
                    $tokenData = $response->json();
                    $expiresAt = now()->addSeconds($tokenData['expires_in']);
                    Cache::put('api_token_vexere', [
                        'token' => $tokenData['access_token'],
                        'expires_at' => $expiresAt,
                    ], $tokenData['expires_in']);

                    return $tokenData['access_token'];
                }
            } catch (\Exception $e) {
                return null;
            }
            return null;
        }

        return $tokenData['token'];
    }

    public static function getTokenSunWorld($token_url, $client_id, $client_secret, $scope)
    {
        $tokenData = Cache::get('api_token_sunworld');

        if (!$tokenData || !isset($tokenData['expires_at']) || $tokenData['expires_at'] <= now()) {
            try {
                $response = Http::asForm()->post($token_url, [
                    'client_id' => $client_id,
                    'client_secret' => $client_secret,
                    'grant_type' => 'client_credentials',
                    'scope' => $scope
                ]);

                if ($response->successful()) {
                    $tokenData = $response->json();
                    $expiresAt = now()->addSeconds($tokenData['expires_in']);
                    Cache::put('api_token_sunworld', [
                        'token' => $tokenData['access_token'],
                        'expires_at' => $expiresAt,
                    ], $tokenData['expires_in']);

                    return $tokenData['access_token'];
                }
            } catch (\Exception $e) {
                return "Lỗi rồi " . $e->getMessage();
            }
            return null;
        }

        return $tokenData['token'];
    }


    public static function sendMessageZalo($phoneNumber, $message)
    {
        // Dữ liệu cần gửi
        $data = [
            "api_key" => "fb5cb7fa-5a65-4104-b9e8-798cd8a7b92e",
            "phone" => $phoneNumber,
            "message" => $message,
        ];

        try {
            // Gửi yêu cầu POST tới API
            $response = Http::withHeaders([
            ])->post('https://autozalo.sanwp.com/public-api/zalo/ZaloSendMessageToPhone', $data);

            // Xử lý phản hồi
            if ($response->successful()) {
                return response()->json([
                    'success' => true,
                    'data' => $response->json()
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'error' => $response->json()
                ], $response->status());
            }
        } catch (\Exception $e) {
            // Bắt lỗi nếu xảy ra vấn đề khi gửi request
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
