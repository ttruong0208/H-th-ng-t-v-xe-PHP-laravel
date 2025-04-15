<?php

namespace App\Http\Controllers\Sunworld;

use App\Helpers\Helpers;
use App\Http\Controllers\Controller;
use App\Models\BookingSunworld;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SunworldSearchController extends Controller
{

    private $base_url;
    private $token_url;
    private $scope;
    private $sub_key;
    private $client_id;
    private $client_secret;
    private $client;


    public function __construct()
    {
        $this->client = new Client();
        $this->base_url = env('SUNWORLD_BASE_URL');
        $this->token_url = env('SUNWORLD_TOKEN_URL');
        $this->scope = env('SUNWOLRD_SCOPE');
        $this->sub_key = env('SUNWORLD_SUBSCRIPTION_KEY');
        $this->client_id = env('SUNWORLD_CLIENT_ID');
        $this->client_secret = env('SUNWORLD_CLIENT_SECRET');
    }

    public function index(Request $request)
    {
        $key = 4; // để active tab Sunworld
        try {
            $cacheKey = 'sunworld_site_listing';
            $cacheDuration = 3 * 60 * 24;

            $responseBody = Cache::remember($cacheKey, $cacheDuration, function () {
                $token = Helpers::getTokenSunWorld($this->token_url, $this->client_id, $this->client_secret, $this->scope);
                $response = $this->client->get($this->base_url . '/ota/site/listing', [
                    'headers' => [
                        'Authorization' => 'Bearer ' .  $token,
                        'Content-Type' => 'application/x-www-form-urlencoded',
                        'swg-subscription-key' => $this->sub_key,
                    ],
                ]);
                return json_decode($response->getBody(), true);
            });

            $result = $responseBody['result'] ?? null;
        } catch (\Throwable $th) {
            return view('sunworld.sunworld_search', [
                'key' => $key,
                'error' => 'Có lỗi xảy ra khi lấy danh sách địa điểm: ' . $th->getMessage()
            ]);
        }

        // Xử Lý Tìm kiếm
        $order_code = $request->input('order_code');
        $customer_email = $request->input('customer_email');

        if ($order_code && $customer_email) {
            $order = BookingSunworld::where('order_code', $order_code)->where('customer_email', $customer_email)->first();

            if ($order) {
                return redirect()->route('sunworld.order.result', ['order_code' => $order->order_code]);
            }
            return redirect()->back()->with('error', 'Không tìm thấy đơn hàng! Kiểm tra lại mã đơn hàng hoặc email');
        }

        return view('sunworld.sunworld_search', compact('key', 'responseBody', 'result'));
    }

    public function showProductList(Request $request)
    {
        // Lấy thông tin từ request
        $code = $request->code;
        $date = $request->date;
        $site = $request->q;
        $adult = (int)$request->adult ?: 1;
        $child = (int)$request->child ?: 0;
        // Tham số sắp xếp
        $sortOrder = $request->order ?? 'asc';

        // Tham số phân trang
        $page = (int)$request->page ?: 1;
        $perPage = (int)$request->perPage ?: 5;

        // Khởi tạo biến lưu trữ dữ liệu
        $allProducts = [];
        $performanceResult = [];
        $paginationData = [];

        $token = Helpers::getTokenSunWorld($this->token_url, $this->client_id, $this->client_secret, $this->scope);

        if (!$token) {
            if ($request->ajax()) {
                return response()->json([
                    'code' => 500,
                    'error' => "Failed to retrieve token",
                ], 500);
            }
            return view('sunworld.sunworld_list', [
                'error' => 'Không thể xác thực với hệ thống. Vui lòng thử lại sau!'
            ]);
        }

        try {
            $response = $this->client->get($this->base_url . "/ota/product/listing", [
                'query' => [
                    'siteCodes' => $code,
                    'date' => $date,
                    'page' => $page,
                    'per_page' => $perPage,
                    'order' => $sortOrder
                ],
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Content-Type' => 'application/x-www-form-urlencoded',
                    'swg-subscription-key' => $this->sub_key,
                ],
            ]);

            $responseBody = json_decode($response->getBody(), true);
            $allProducts = $responseBody['result'] ?? [];

            // Sort the products by price
            if (!empty($allProducts)) {
                usort($allProducts, function ($a, $b) use ($sortOrder) {
                    // Get price from pricePolicy object
                    $priceA = $a['pricePolicy']['unitPrice'] ?? 0;
                    $priceB = $b['pricePolicy']['unitPrice'] ?? 0;
                    if ($sortOrder === 'asc') {
                        return $priceA - $priceB;
                    } else {
                        return $priceB - $priceA;
                    }
                });
            }

            $paginationData = $responseBody['paginationData'] ?? [
                'current' => $page,
                'numItemsPerPage' => $perPage,
                'currentItemCount' => count($allProducts),
                'pageCount' => 1,
                'totalCount' => count($allProducts)
            ];

            // // Gọi API lấy thông tin suất diễn (nếu có)
            // try {
            //     $responsePerformance = $this->client->get($this->base_url . "/ota/product/performance", [
            //         'query' => [
            //             'siteCodes' => $code,
            //             'fromDate' => $date
            //         ],
            //         'headers' => [
            //             'Authorization' => 'Bearer ' . $token,
            //             'Content-Type' => 'application/json',
            //             'swg-subscription-key' => $this->sub_key,
            //         ],
            //     ]);

            //     $responseBodyPerformance = json_decode($responsePerformance->getBody(), true);
            //     $performanceResult = $responseBodyPerformance['result'] ?? [];
            // } catch (\Throwable $performanceEx) {
            //     // Xử lý nếu không lấy được thông tin suất diễn
            //     $performanceResult = [];
            // }

            if ($request->ajax()) {
                return response()->json([
                    'code' => 200,
                    'success' => "Lấy danh sách vé thành công!",
                    'data' => [
                        'products' => $allProducts,
                        'performances' => $performanceResult,
                        'pagination' => $paginationData,
                        'order' => $sortOrder,
                        'travelers' => [
                            'adult' => $adult,
                            'child' => $child
                        ]
                    ]
                ]);
            }

            return view('sunworld.sunworld_list', [
                'products' => $allProducts,
                'performanceResult' => $performanceResult,
                'code' => $code,
                'date' => $date,
                'adult' => $adult,
                'child' => $child,
                'order' => $sortOrder,
                'site' => $site,
                'pagination' => $paginationData
            ]);
        } catch (\Throwable $th) {
            if ($request->ajax()) {
                return response()->json([
                    'code' => 500,
                    'error' => 'Có lỗi xảy ra khi lấy danh sách vé!',
                    'message' => $th->getMessage()
                ], 500);
            }

            return view('sunworld.sunworld_list', [
                'error' => 'Có lỗi xảy ra khi lấy danh sách vé: ' . $th->getMessage(),
                'code' => $code,
                'date' => $date,
                'adult' => $adult,
                'child' => $child,
                'site' => $site,
                'order' => "asc",
                'pagination' => []
            ]);
        }
    }

    public function createOrder(Request $request)
    {
        $orderData = $request->all();
        // Generate a random 6-digit third party number
        $thirdPartyNumber = 'SBAY' . str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

        // Get token for API authentication
        $token = Helpers::getTokenSunWorld($this->token_url, $this->client_id, $this->client_secret, $this->scope);

        if (!$token) {
            return response()->json([
                'error' => "Failed to retrieve token",
            ], 500);
        }

        try {
            // Prepare the request payload
            $payload = [
                'products' => [
                    [
                        'productCode' => $orderData['productId'] ?? '',
                        'siteCode' => $orderData['siteCode'] ?? '',
                        'quantity' => $orderData['quantity'] ?? 1,
                        'usageDate' => $orderData['usageDate'] ?? '',
                        'usageDateTo' => $orderData['usageDateTo'] ?? null,
                        'performanceId' => $orderData['performanceId'] ?? null
                    ]
                ],
                'thirdPartyNumber' => $thirdPartyNumber,
                'email' => $orderData['customerEmail'] ?? '',
                'mobile' => $orderData['customerPhone'] ?? '',
                'fullname' => $orderData['customerName'] ?? '',
            ];

            return response()->json($payload);

            $response = $this->client->post($this->base_url . '/ota/order/create-order', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Content-Type' => 'application/json',
                    'swg-subscription-key' => $this->sub_key,
                ],
                'json' => $payload,
            ]);

            $responseBody = json_decode($response->getBody(), true);
            $result = $responseBody['result'];

            // Save to Booking Sunworld Table
            if (!empty($result)) {
                BookingSunworld::create([
                    'order_code' => $result['orderCode'],
                    'order_status' => $result['orderStatus'],
                    'customer_name' => $orderData['customerName'],
                    'customer_email' => $orderData['customerEmail'],
                    'customer_phone' => $orderData['customerPhone']

                ]);
            }

            // Check for errors in the response
            if (isset($responseBody["errors"]) && count($responseBody['errors']) > 0) {
                return response()->json([
                    'code' => 500,
                    'error' => 'Có lỗi xảy ra khi đặt vé!',
                    'message' => $responseBody['errors']
                ], 500);
            }

            return response()->json([
                'code' => 200,
                'success' => 'Đặt vé thành công!',
                'data' => $responseBody['result']
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'code' => 500,
                'error' => 'Có lỗi xảy ra khi đặt vé!',
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function resultOrder(Request $request, $order_code)
    {
        $res = $this->getDetailOrder($order_code);

        if (!$res['success']) {
            // Trường hợp không thành công - hiển thị trang lỗi
            $error = true;
            $errorMessage = 'Không tìm thấy thông tin đơn hàng hoặc đã có lỗi xảy ra!';
            $errorCode = $order_code;
            $orderData = [
                'orderCode' => $order_code
            ];

            return view('sunworld.result_order', compact('error', 'errorMessage', 'errorCode', 'orderData'));
        }

        // Trường hợp thành công - hiển thị thông tin đơn hàng
        $result = $res['result'];

        return view('sunworld.result_order', compact('result', 'order_code'));
    }

    private function getDetailOrder($order_code)
    {
        $token = Helpers::getTokenSunWorld($this->token_url, $this->client_id, $this->client_secret, $this->scope);
        try {
            $response = $this->client->get("{$this->base_url}/ota/order/get?orderCode={$order_code}", [
                'headers' => [
                    'Authorization' => "Bearer {$token}",
                    'Content-Type' => 'application/json',
                    'swg-subscription-key' => $this->sub_key,
                ]
            ]);

            $responseBody = json_decode($response->getBody(), true);
            return $responseBody;
        } catch (\Throwable $th) {
            return ['success' => false, 'error' => 'Error fetching order details', 'message' => ($th->getMessage())];
        }
    }
}
