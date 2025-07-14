<?php

namespace App\Http\Controllers\Sunworld;

use App\Helpers\Helpers;
use App\Http\Controllers\Controller;
use App\Models\BookingSunworld;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use App\Models\OrderSunworld;
use App\Helpers\SettingsHelper;

class SunworldSearchController extends Controller
{

    private $base_url;
    private $token_url;
    private $scope;
    private $sub_key;
    private $client_id;
    private $client_secret;
    private $client;
    protected $tokenService;
    public function __construct()
    {
        $this->client = new Client();
        $this->base_url = env('SUNWORLD_BASE_URL');
        $this->token_url = env('SUNWORLD_TOKEN_URL');
        $this->scope = env('SUNWORLD_SCOPE');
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
                        'Authorization' => 'Bearer ' . $token,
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
        $third_party_number = $request->input('order_code');
        $customer_email = $request->input('customer_email');

        if ($third_party_number && $customer_email) {
            $booking = BookingSunworld::where([
                'third_party_number' => $third_party_number,
                'email' => $customer_email,
                'booking_status' => config('apps.common.sunworld_booking_status.paid')
            ])->first();

            if (!$booking) {
                return redirect()->back()->with('error', 'Đơn hàng của bạn chưa được xuất vé hoặc chưa thanh toán!');
            }

            $order = $booking->order;
            return redirect()->route('sunworld.booking.result', ['order_code' => $order->order_code]);
        }

        return view('sunworld.sunworld_search', compact('key', 'responseBody', 'result'));
    }

    public function showProductList(Request $request)
    {
        // Lấy thông tin từ request
        $code = $request->code;
        $date = $request->date;
        $site = $request->q;
        $adult = (int) $request->adult ?: 1;
        $child = (int) $request->child ?: 0;
        // Tham số sắp xếp
        $sortOrder = $request->order ?? 'asc';

        // Tham số phân trang
        $page = (int) $request->page ?: 1;
        $perPage = (int) $request->perPage ?: 6;

        // Check date and current date
        if ($date = $request->date) {
            $date = date('Y-m-d', strtotime($date));
            // Nếu ngày nhập vào nhỏ hơn ngày hiện tại thì lấy ngày hiện tại
            if (strtotime($date) < strtotime(date('Y-m-d'))) {
                $date = date('Y-m-d');
            }
        }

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

            // Lấy commission Sunworld từ settings
            $commissionSunworld = (int) SettingsHelper::get('commission_sunworld', 0);

            // Cộng commission vào giá của từng sản phẩm
            if (!empty($allProducts) && $commissionSunworld > 0) {
                foreach ($allProducts as &$product) {
                    if (isset($product['pricePolicy']['unitPrice'])) {
                        $originalPrice = $product['pricePolicy']['unitPrice'];
                        $product['pricePolicy']['unitPrice'] = $originalPrice + $commissionSunworld;

                        // Lưu giá gốc để tham khảo nếu cần
                        $product['pricePolicy']['originalPrice'] = $originalPrice;
                        $product['pricePolicy']['commission'] = $commissionSunworld;
                    }
                }
                unset($product); // Unset reference để tránh lỗi
            }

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

    public function createBooking(Request $request)
    {
        // Validate input data
        $validated = $request->validate([
            'productId' => 'required|string',
            'siteCode' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'usageDate' => 'required|date_format:Y-m-d',
            'usageDateTo' => 'nullable|date_format:Y-m-d',
            'performanceId' => 'nullable|string',
            'customerEmail' => 'required|email',
            'customerPhone' => 'required|string',
            'customerName' => 'required|string',
            'specialRequest' => 'nullable|string',
            'bookingStatus' => 'nullable|integer',
            'showtime' => 'nullable|string',
            'restaurantCode' => 'nullable|string',
            'restaurantName' => 'nullable|string',
            'productName' => 'nullable|string',
            'unitPrice' => 'required|numeric',
            'totalAmount' => 'required|numeric',
            'publicPrice' => 'required|numeric',
            'personType' => 'nullable|string',
        ]);

        // Generate a unique third party number with better randomization
        $thirdPartyNumber = 'SBAY' . str_pad(rand(0, 99999999), 8, '0', STR_PAD_LEFT);

        // Get token for API authentication
        $token = Helpers::getTokenSunWorld($this->token_url, $this->client_id, $this->client_secret, $this->scope);

        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Không thể xác thực với hệ thống',
            ], 500);
        }

        try {
            // Prepare the request payload
            $payload = [
                'products' => [
                    [
                        'productCode' => $validated['productId'],
                        'siteCode' => $validated['siteCode'],
                        'quantity' => $validated['quantity'],
                        'usageDate' => $validated['usageDate'],
                        'usageDateTo' => $validated['usageDateTo'] ?? null,
                        'performanceId' => $validated['performanceId'] ?? null,
                        'personType' => $validated['personType'] ?? null,
                        'unitPrice' => $validated['unitPrice'],
                        'totalPrice' => $validated['totalAmount'],
                        'publicPrice' => $validated['publicPrice'],
                        'showtime' => $validated['showtime'] ?? null,
                        'restaurantCode' => $validated['restaurantCode'] ?? null,
                        'restaurantName' => $validated['restaurantName'] ?? null,
                        'productName' => $validated['productName'] ?? null,
                    ]
                ],
                'special_request' => $validated['specialRequest'] ?? null,
                'third_party_number' => $thirdPartyNumber,
                'email' => $validated['customerEmail'],
                'mobile' => $validated['customerPhone'],
                'fullname' => $validated['customerName'],
                'booking_status' => $validated['bookingStatus'] ?? 0,
            ];

            // Save to Booking Sunworld Table
            $booking = BookingSunworld::create($payload);

            // Kiểm tra xem đã lưu thành công chưa
            if (!$booking || !$booking->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể lưu thông tin đặt vé',
                ], 500);
            }

            //gửi tin nhắn zalo
            $arrayNumber = ['0967813250'];

            foreach ($arrayNumber as $phoneNumber) {
                Helpers::sendMessageZalo($phoneNumber, '
            Kính gửi Bộ phận Chăm sóc Khách hàng,
            Chúng tôi xin thông báo vừa có một đơn đặt vé Sunworld mới từ khách hàng. Dưới đây là thông tin chi tiết:

            Họ và tên khách hàng: ' . $payload['fullname'] . '
            Số điện thoại liên hệ: ' . $payload['mobile'] . '
            Email khách hàng: ' . $payload['email'] . '
            Mã sản phẩm: ' . $payload['products'][0]['productCode'] . '
            Mã điểm: ' . config('apps.common.sunworld_site_code')[$payload['products'][0]['siteCode']] . '
            Ngày sử dụng: ' . $payload['products'][0]['usageDate'] . '
            Số lượng: ' . $payload['products'][0]['quantity'] . '
            Số tiền: ' . number_format((int) $payload['products'][0]['totalPrice'], 0, ',', '.') . 'VNĐ' . '
            Mã đơn: ' . $thirdPartyNumber . '
            Trạng thái đơn hàng: Chờ thanh toán
            Yêu cầu thực hiện:

            Kiểm tra và xác nhận thông tin đặt vé với khách hàng trên hệ thống.
            Đảm bảo khách hàng được hỗ trợ đầy đủ trong trường hợp có yêu cầu.
            Cập nhật trạng thái vé lên hệ thống sau khi hoàn tất thanh toán.
            Nếu có bất kỳ vấn đề nào phát sinh, vui lòng báo cáo lại để xử lý kịp thời.
            Trân trọng,');
            }

            return response()->json([
                'success' => true,
                'message' => 'Đặt vé thành công!',
                'data' => [
                    'booking_id' => $booking->id,
                    'booking_code' => $thirdPartyNumber,
                    'product_info' => $payload['products'],
                    'customer_info' => [
                        'name' => $validated['customerName'],
                        'email' => $validated['customerEmail'],
                        'phone' => $validated['customerPhone']
                    ],
                    'special_request' => $validated['specialRequest'] ?? null,
                    'booking_status' => $validated['bookingStatus'] ?? 0
                ]
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $ve) {
            return response()->json([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $ve->errors()
            ], 422);
        } catch (\Throwable $th) {
            // Log the error
            Log::error('Sunworld booking error: ' . $th->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi đặt vé!',
                'error_details' => app()->environment('production') ? null : $th->getMessage()
            ], 500);
        }
    }

    public function resultBooking(Request $request, $order_code)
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
        $order = OrderSunworld::where('order_code', $order_code)->first();

        return view('sunworld.result_order', compact('result', 'order_code', 'order'));
    }

    public function getDetailOrder($order_code)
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

    public function createOrderSunworld($payload)
    {
        $token = Helpers::getTokenSunWorld($this->token_url, $this->client_id, $this->client_secret, $this->scope);

        $response = $this->client->post($this->base_url . '/ota/order/create-order', [
            'headers' => [
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
                'swg-subscription-key' => $this->sub_key,
            ],
            'json' => $payload,
        ]);

        $responseBody = json_decode($response->getBody(), true);

        return $responseBody;
    }

    public function getBalanceAccount()
    {
        $token = Helpers::getTokenSunWorld($this->token_url, $this->client_id, $this->client_secret, $this->scope);

        $response = $this->client->get($this->base_url . '/ota/account/balance', [
            'headers' => [
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
                'swg-subscription-key' => $this->sub_key,
            ],
        ]);

        $responseBody = json_decode($response->getBody(), true);

        return $responseBody;
    }
    public function checkStock(Request $request)
    {
        $request->validate([
            'productCode' => 'required|string',
            'date' => 'required|date',
        ]);

        try {
            $accessToken = Helpers::getTokenSunWorld(
                env('SUNWORLD_TOKEN_URL'),
                env('SUNWORLD_CLIENT_ID'),
                env('SUNWORLD_CLIENT_SECRET'),
                env('SUNWORLD_SCOPE')
            );

            if (!$accessToken || str_contains($accessToken, 'Lỗi')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không lấy được token từ hệ thống Sun World.',
                    'token' => $accessToken,
                ], 500);
            }

            $response = Http::withHeaders([
                'Authorization' => "Bearer $accessToken",
                'swg-subscription-key' => env('SWG_SUBSCRIPTION_KEY'),
                'Accept' => 'application/json',
            ])->post($this->base_url . '/ota/product/check-stock-available', [
                        'products' => [
                            [
                                'productCode' => $request->productCode,
                                'date' => $request->date,
                                'quantity' => 10
                            ]
                        ]
                    ]);

            if ($response->successful()) {
                $data = $response->json();

                if (!empty($data['result']) && isset($data['result'][0]['inStock'])) {
                    return response()->json([
                        'success' => true,
                        'remaining' => (int) $data['result'][0]['inStock'],
                    ]);
                }

                return response()->json([
                    'success' => false,
                    'message' => 'Không có dữ liệu tồn kho trả về từ API.',
                    'raw' => $data
                ], 422);
            }

            return response()->json([
                'success' => false,
                'message' => 'API gọi không thành công.',
                'status' => $response->status(),
                'response' => $response->body(),
            ], $response->status());

        } catch (\Throwable $e) {
            \Log::error('Lỗi checkStock SunWorld', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Lỗi hệ thống khi gọi API tồn kho.',
                'error' => $e->getMessage()
            ], 500);
        }
    }



}
