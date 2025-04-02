<?php

namespace App\Http\Controllers\Sunworld;

use App\Helpers\Helpers;
use App\Http\Controllers\Controller;
use GuzzleHttp\Client;
use Illuminate\Http\Request;

class SunworldSearchController extends Controller
{

    private $base_url;
    private $token_url;
    private $scope;
    private $sub_key;
    private $client_id;
    private $client_secret;


    public function __construct()
    {
        $this->base_url = env('SUNWORLD_BASE_URL');
        $this->token_url = env('SUNWORLD_TOKEN_URL');
        $this->scope = env('SUNWOLRD_SCOPE');
        $this->sub_key = env('SUNWORLD_SUBSCRIPTION_KEY');
        $this->client_id = env('SUNWORLD_CLIENT_ID');
        $this->client_secret = env('SUNWORLD_CLIENT_SECRET');
    }

    public function index()
    {
        $key = 4; // để active tab Sunworld

        //Get Token
        $token = Helpers::getTokenSunWorld($this->token_url, $this->client_id, $this->client_secret, $this->scope);

        if (!$token) {
            return response()->json([
                'error' => 'Failed to retrieve token',
            ], 500);
        }

        try {
            $client = new Client();
            // Call API Get Site List
            $response = $client->get($this->base_url . '/ota/site/listing', [
                'headers' => [
                    'Authorization' => 'Bearer ' .  $token,
                    'Content-Type' => 'application/x-www-form-urlencoded',
                    'swg-subscription-key' => $this->sub_key,
                ],
            ]);

            $responseBody = json_decode($response->getBody(), true);
            $result = $responseBody['result'];
        } catch (\Throwable $th) {
            return null;
        }

        return view('sunworld.sunworld_search', compact('key', 'responseBody', 'result'));
    }

    public function getProductList(Request $request)
    {
        //Get Request From Client Trans To Controller
        $code = $request->code;
        $date = $request->date;
        $adult = $request->adult;
        $child = $request->child;

        //Get Token
        $token = Helpers::getTokenSunWorld($this->token_url, $this->client_id, $this->client_secret, $this->scope);

        if (!$token) {
            return response()->json([
                'error' => "Failed to retrieve token",
            ]);
        }

        try {
            $client = new Client();

            // Call API Get Product List
            $response = $client->get($this->base_url . "/ota/product/listing?siteCodes={$code}&date={$date}", [
                'headers' => [
                    'Authorization' => 'Bearer ' .  $token,
                    'Content-Type' => 'application/x-www-form-urlencoded',
                    'swg-subscription-key' => $this->sub_key,
                ],
            ]);

            $responseBody = json_decode($response->getBody(), true);
            $product = $responseBody['result'];


            // Call API Get Performance List
            $responsePerformance = $client->get($this->base_url . "/ota/product/performance?siteCodes={$code}&fromDate={$date}", [
                'headers' => [
                    'Authorization' => 'Bearer ' .  $token,
                    'Content-Type' => 'application/json',
                    'swg-subscription-key' => $this->sub_key,
                ],
            ]);

            $responseBodyPerformance = json_decode($responsePerformance->getBody(), true);
            $performanceResult = $responseBodyPerformance['result'];

            // Save to session  
            session()->put('productData', $product);
            session()->put('adult', $adult);
            session()->put('child', $child);
            session()->put('performanceResult', $performanceResult);

            //URL Redirect
            $url = '/sunworld/product-list';

            // Return response
            return response()->json(['url' => $url, 'code' => 200, 'success' => "Lấy danh sách vé thành công!"]);
        } catch (\Throwable $th) {
            $product = [];
            session()->put('productData', $product);
            return response()->json([
                'code' => "404",
                'error' => 'Có lỗi xảy ra!',
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function showProductList()
    {
        $product = session('productData', []);
        $performanceResult = session('performanceResult', []);

        return view('sunworld.sunworld_list', compact('product', 'performanceResult'));
    }
}
