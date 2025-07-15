<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\BookingSunworld;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use GuzzleHttp\Client;
use App\Helpers\helpers;
use App\Http\Controllers\BookingController;
use App\Mail\ExampleMail;
use App\Models\BookingTrain;
use Exception;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Sunworld\SunworldSearchController;
use Illuminate\Support\Facades\Auth;
use App\Models\OrderSunworld;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\User;
class AdminBookingController extends Controller
{
    private $main_url;
    private $route_url;
    private $client_id;
    private $client_secret;
    private $use_profile_url;
    private $gom_url;
    public function __construct()
    {
        $this->main_url = env('VXR_MAIN_URL_PRO');
        $this->route_url = env('VXR_ROUTE_URL_PRO');
        $this->use_profile_url = env('VXR_USER_PROFILE_URL_PRO');
        $this->client_id = env('VEXERE_CLIENT_ID');
        $this->client_secret = env('VEXERE_CLIENT_SECRET');
        $this->gom_url = env('VXR_GOM_URL_PRO');
    }
    //
    public function index($param)
    {
        if ($param == "bus") {
            $title = 'Danh sách người dùng Booking bus';
            return view('admin.booking.index', compact('title'));
        } elseif ($param == 'train') {
            $title = 'Danh sách người dùng Booking train';
            return view('admin.booking.index', compact('title'));
        }
    }

    public function showDataTable($type)
    {
        if ($type == 'bus') {
            $bookings = Booking::whereIn('type', [config('apps.common.type_booking.bus'), config('apps.common.type_booking.one_way'), config('apps.common.type_booking.two_way')])->get();
            return response()->json(['data' => $bookings]);
        } elseif ($type == 'train') {
            $bookings = Booking::where('type', config('apps.common.type_booking.train'))->get();
            return response()->json(['data' => $bookings]);
        }
    }

    public function showTrainIndex()
    {
        return view('admin.booking.booking_train');
    }

    public function showDataTrainTable()
    {
        $bookings = BookingTrain::get();
        return response()->json(['data' => $bookings]);
    }

    public function showDataTransactionsTable()
    {
        // Gọi api giao dịch
        $response = Http::get('https://sbaygroup.net/global-apis/bun-vcb.php', [
            'key' => env('PAYMENT_VCB_KEY', 'tin_sbay_key_vcb'),
            'gidzl' => env('PAYMENT_VCB_GIDZL')
        ]);

        if ($response !== null) {
            $data = json_decode($response, true);

            if (json_last_error() === JSON_ERROR_NONE) {
                $filteredData = collect($data['data'] ?? [])->filter(function ($item) {
                    $createdAt = Carbon::createFromTimestamp($item['createdAt']);
                    $threeDaysAgo = Carbon::now()->subDays(3);

                    return $createdAt >= $threeDaysAgo
                        && strpos($item['memo'], 'HD') === 0
                        && $item['type'] === 'deposit';
                })->values()->all();
                // Đảm bảo trả về một mảng, ngay cả khi không có dữ liệu
                return response()->json(['data' => $filteredData]);
            } else {
                return response()->json([]);
            }
        } else {
            return response()->json([]);
        }
    }

    public function show($id)
    {
        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
        $client = new Client();
        try {
            $response = $client->get($this->main_url . '/v3/booking?code=' . $id, [
                'headers' => [
                    'Postman-Token' => (string) $token,
                    'cache-control' => 'no-cache',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            $responseBody = json_decode($response->getBody(), true);
            // dd($responseBody);
            return view('admin.booking.booking_detail', ['data' => $responseBody['data'][0]]);
        } catch (Exception $e) {
            // Xử lý lỗi
            return response()->json(['message' => 'Error occurred: ' . $e->getMessage()], 500);
        }
    }

    public function edit($id)
    {
        // Kiểm tra order_code trong bảng booking trước
        $infoBooking = Booking::where('id', $id)->first();

        // Nếu không tìm thấy, trả về lỗi 404
        if (!$infoBooking) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy thông tin đặt vé'
            ], 404);
        }

        // Nếu tìm thấy, trả về dữ liệu
        return response()->json([
            'success' => true,
            'user' => $infoBooking
        ]);
    }

    public function editTrain($id)
    {
        // Kiểm tra order_code trong bảng booking trước
        $infoBooking = BookingTrain::where('id', $id)->first();

        // Nếu không tìm thấy, trả về lỗi 404
        if (!$infoBooking) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy thông tin đặt vé'
            ], 404);
        }

        // Nếu tìm thấy, trả về dữ liệu
        return response()->json([
            'success' => true,
            'user' => $infoBooking
        ]);
    }

    public function update(Request $request, $id)
    {
        // Xác thực dữ liệu đầu vào
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'seats' => 'required|string',
            'code' => 'nullable|string',
            'booking_code' => 'nullable|string',
            'ticket' => 'required|string',
            'price' => 'required|string',
            'pickup_id' => 'nullable|string',
            'droff_off_info' => 'nullable|string',
            'droff_off_id' => 'nullable|string',
            'status' => 'required|string',
        ]);

        // Lấy thông tin booking theo ID
        $booking = Booking::where('id', $id)->first();

        // Nếu không tìm thấy booking
        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy thông tin đặt chỗ.'
            ], 404);
        }

        $bookingController = new BookingController();
        $dataBooking = $bookingController->getInfoBookings($booking->booking_code);
        // dd($dataBooking);
        if ($request->status == config('apps.common.status_booking.paid')) {
            $paymentBooking = $bookingController->paymentBooking($booking->booking_code);
            if ($paymentBooking != null) {
                $booking->ticket_code = $paymentBooking['ticket_code'];
                $booking->vxr_transaction_id = $paymentBooking['vxr_transaction_id'];
                $booking->status = config('apps.common.status_booking.paid');
                Mail::to($booking->customer_email)->send(new ExampleMail($dataBooking));
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy Booking'
                ]);
            }
        } else if ($request->status == config('apps.common.status_booking.cancel')) {
            $cancelBooking = $bookingController->cancelBooking($booking->booking_code);
            if ($cancelBooking != null) {
                $booking->status = config('apps.common.status_booking.cancel');

                Mail::to($booking->customer_email)->send(new ExampleMail($dataBooking));
            } else {
                return response()->json([
                    'success' => false,
                    'message' => "Booking đã bị huỷ"
                ]);
            }
        } else {
            $booking->status = $request->status;
        }

        $booking->customer_name = $request->name;
        $booking->customer_email = $request->email;
        $booking->customer_phone = $request->phone;
        $booking->seats = $request->seats;
        $booking->code = $request->code;
        $booking->booking_code = $request->booking_code;
        $booking->tickets = $request->ticket;
        $booking->price = $request->price;
        $booking->pickup_id = $request->pickup_id;
        $booking->drop_off_info = $request->droff_off_info;
        $booking->drop_off_id = $request->droff_off_id;
        $booking->save();

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật thông tin đặt chỗ thành công.'
        ]);
    }

    public function cancel(Request $request)
    {
        try {
            $orderCode = $request->order_code;
            $bookingCode = $request->booking_code;

            if (!$orderCode || !$bookingCode) {
                return response()->json([
                    'success' => false,
                    'message' => "Thiếu thông tin mã đơn hàng hoặc mã booking"
                ], 400);
            }

            $booking = Booking::where('order_code', $orderCode)->where('booking_code', $bookingCode)->first();

            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => "Không tìm thấy thông tin đặt vé"
                ], 404);
            }

            // Kiểm tra nếu booking đã bị hủy rồi
            if ($booking->status === config('apps.common.status_booking.cancel')) {
                return response()->json([
                    'success' => false,
                    'message' => "Booking đã bị huỷ trước đó"
                ]);
            }

            $bookingController = new BookingController();
            $dataBooking = $bookingController->getInfoBookings($booking->booking_code);
            $cancelBooking = $bookingController->cancelBookingByOne($orderCode, $bookingCode);

            if ($cancelBooking != null) {
                $booking->status = config('apps.common.status_booking.cancel');
                $booking->save();

                return response()->json([
                    'success' => true,
                    'message' => "Huỷ đặt vé thành công"
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => "Không thể huỷ đặt vé, vui lòng thử lại sau"
                ]);
            }
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => "Đã xảy ra lỗi: " . $e->getMessage()
            ], 500);
        }
    }

    public function updateTrain(Request $request, $id)
    {
        // Xác thực dữ liệu đầu vào
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'seats' => 'required|string',
            'code' => 'nullable|string',
            'booking_code' => 'nullable|string',
            'ticket' => 'required|string',
            'price' => 'required|string',
            'pickup_id' => 'nullable|string',
            'droff_off_info' => 'nullable|string',
            'droff_off_point_id' => 'nullable|string',
            'status' => 'required|string',
        ]);

        // Lấy thông tin booking theo ID
        $booking = BookingTrain::where('id', $id)->first();

        // Nếu không tìm thấy booking
        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy thông tin đặt chỗ.'
            ], 404);
        }

        $bookingController = new BookingController();
        $dataBooking = $bookingController->getInfoBookings($booking->booking_code);
        // dd($dataBooking);
        if ($request->status == config('apps.common.status_booking.paid')) {
            $paymentBooking = $bookingController->paymentBooking($booking->booking_code);
            if ($paymentBooking != null) {
                $booking->ticket_code = $paymentBooking['ticket_code'];
                $booking->vxr_transaction_id = $paymentBooking['vxr_transaction_id'];
                $booking->status = config('apps.common.status_booking.paid');
                // Mail::to($booking->customer_email)->send(new ExampleMail($dataBooking));
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy Booking'
                ]);
            }
        } else if ($request->status == config('apps.common.status_booking.cancel')) {
            $cancelBooking = $bookingController->cancelBooking($booking->booking_code);
            if ($cancelBooking != null) {
                $booking->status = config('apps.common.status_booking.cancel');
                // Mail::to($booking->customer_email)->send(new ExampleMail($dataBooking));
            } else {
                return response()->json([
                    'success' => false,
                    'message' => "Booking đã bị huỷ"
                ]);
            }
        } else {
            $booking->status = $request->status;
        }

        $booking->customer_name = $request->name;
        $booking->customer_email = $request->email;
        $booking->customer_phone = $request->phone;
        $booking->seats = $request->seats;
        $booking->code = $request->code;
        $booking->booking_code = $request->booking_code;
        $booking->tickets = $request->ticket;
        $booking->price = $request->price;
        $booking->pickup_date = $request->pickup_date;
        $booking->save();

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật thông tin đặt chỗ thành công.'
        ]);
    }


    public function showTrainDetail(Request $request, $id)
    {
        $clientGroups = [
            'ADT' => 'Người lớn',
            'CHD' => 'Trẻ em',
            'STU' => 'Học sinh/Sinh viên',
            'ELD' => 'Người già',
            'UNI' => 'Đoàn viên'
        ];

        // Kiểm tra trạng thái đơn hàng (từ API)
        if ($request->query('q') == config('apps.common.status_booking.paid')) {
            try {
                $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
                $client = new Client();
                $response = $client->get($this->gom_url . '/v1/ams/order/agent/' . $id, [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $token,
                        'Content-Type' => 'application/json'
                    ]
                ]);
                $responseBody = json_decode($response->getBody(), true);

                if (!empty($responseBody['order_info'])) {
                    $orderInfo = $responseBody['order_info'];
                    $bookingData = [
                        'order_id' => $orderInfo['id'],
                        'order_code' => $orderInfo['code'],
                        'status' => $orderInfo['status'],
                        'amount' => $orderInfo['amount'],
                        'created_time' => $orderInfo['created_time'],
                        'updated_time' => $orderInfo['updated_time'],
                        'agent_id' => $orderInfo['agent_id'],
                        'contact_info' => [
                            'first_name' => $orderInfo['contact_first_name'],
                            'last_name' => $orderInfo['contact_last_name'],
                            'phone' => $orderInfo['contact_phone'],
                            'email' => $orderInfo['contact_email'],
                        ],
                    ];

                    $tickets = [];
                    if (isset($orderInfo['tickets']) && !empty($orderInfo['tickets'])) {
                        foreach ($orderInfo['tickets'] as $ticket) {
                            $info = json_decode($ticket['info'], true);
                            $tickets[] = [
                                'ticket_id' => $ticket['id'],
                                'ticket_code' => $ticket['code'],
                                'route' => $ticket['route'],
                                'departure_time' => $ticket['departure_time'],
                                'arrival_time' => $ticket['arrival_time'],
                                'from_location' => $ticket['from_location_info']['name_vi'] ?? '',
                                'to_location' => $ticket['to_location_info']['name_vi'] ?? '',
                                'passenger_name' => $ticket['passenger_first_name'] . ' ' . $ticket['passenger_last_name'],
                                'passenger_type' => $clientGroups[$ticket['age_group_type']] ?? 'Trống',
                                'passenger_cccd' => $info['list_segment'][0]['identify_number'] ?? 'Trống',
                                'passenger_birthday' => $ticket['passenger_birthday'] ?? null,
                                'seat_code' => $ticket['list_segment'][0]['seat_code'] ?? '',
                                'carriage_name' => $ticket['list_segment'][0]['carriage_name_app'] ?? '',
                                'status' => $ticket['status'],
                                'price' => $ticket['price'],
                            ];
                        }
                    }

                    $bookingData['tickets'] = $tickets;

                    return view('admin.booking.booking_train_detail', ['arrayData' => $bookingData]);
                } else {
                    return response()->json(['message' => 'Order not found.'], 404);
                }
            } catch (Exception $e) {
                return response()->json(['message' => 'Error occurred: ' . $e->getMessage()], 500);
            }
        }

        // Lấy dữ liệu từ cơ sở dữ liệu
        try {
            $booking = BookingTrain::where('booking_code', $id)->first();

            if (!$booking) {
                return view('admin.booking.booking_train_detail', [
                    'arrayData' => [
                        'status' => null,
                        'contact_info' => [
                            'first_name' => 'Không có',
                            'last_name' => '',
                            'phone' => 'Không có',
                            'email' => 'Không có',
                        ],
                        'tickets' => [],
                        'amount' => 0,
                    ]
                ]);
            }

            $passengers = json_decode($booking->passengers, true) ?? [];
            $processedTickets = [];

            foreach ($passengers as $passenger) {
                $trainTicket = $passenger['train_ticket'] ?? [];
                $processedTickets[] = [
                    'seat_code' => $passenger['seat'] ?? 'Không có',
                    'passenger_name' => $passenger['name'] ?? 'Không có',
                    'passenger_cccd' => $passenger['identification'] ?? 'Trống',
                    'passenger_birthday' => $passenger['age'] ?? null,
                    'ticket_details' => [
                        'from' => $trainTicket['from'] ?? 'Không có',
                        'to' => $trainTicket['to'] ?? 'Không có',
                        'type' => $trainTicket['type'] ?? 'Không có',
                        'fare_seat' => $trainTicket['fareSeat'] ?? 'Không có',
                        'seat_type' => $trainTicket['seatType'] ?? 'Không có',
                        'ticket_id' => $trainTicket['ticketId'] ?? 'Không có',
                        'custommer_type' => $clientGroups[$trainTicket['custommerType']] ?? 'Không có',
                        'carriage_number' => $trainTicket['carriageNumber'] ?? 'Không có',
                    ],
                ];
            }

            return view('admin.booking.booking_train_detail', [
                'arrayData' => [
                    'status' => $booking->status,
                    'contact_info' => [
                        'first_name' => $booking->customer_name,
                        'last_name' => '',
                        'phone' => $booking->customer_phone,
                        'email' => $booking->customer_email,
                    ],
                    'tickets' => $processedTickets,
                    'amount' => $booking->price,
                    'drop_off_info' => $booking->drop_off_info,
                    'trip_details' => [
                        'trip_code' => $booking->trip_code,
                        'order_code' => $booking->order_code,
                        'booking_code' => $booking->booking_code,
                    ],
                    'route_info' => [
                        'route_name' => $booking->route_name,
                    ],
                    'created_at' => $booking->created_at,
                    'updated_at' => $booking->updated_at,
                ]
            ]);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Error occurred: ' . $th->getMessage()], 500);
        }
    }

    function showSunworldIndex()
    {
        $sunworldSearchController = new SunworldSearchController();
        $balance = $sunworldSearchController->getBalanceAccount();
        // Create QR Code
        // Trả về view `payments.payment`
        $response = Http::post('https://api.vietqr.io/v2/generate', [
            'accountNo' => "100012987913",
            'accountName' => 'CÔNG TY TNHH TẬP ĐOÀN SUN WORLD',
            'acqId' => 970419,
            'amount' => 0,
            'addInfo' => 'SBAY TRAVEL - 80056744 - DEPOSIT',
            'format' => 'text',
            'template' => 'compact'
        ]);
        $qr_code = "";
        if ($response->successful()) {
            $qr_code = $response['data']['qrDataURL'];
        } else {
            $qr_code = "https://img.vietqr.io/image/VCB-0021000337309-compact.png?amount=" . session('train_booking')['order_price'] . "&addInfo=" . session('train_booking')['order_code'];
        }

        // Nếu có dữ liệu và là mảng, kiểm tra xem có giống nhau không
        if (
            isset($balance['success']) && $balance['success'] &&
            isset($balance['result']) && is_array($balance['result']) && count($balance['result']) > 1
        ) {
            $isAllSame = $this->isBalanceDataSame($balance['result']);

            if ($isAllSame) {
                $firstItem = $balance['result'][0];

                // Thay thế mảng result bằng một đối tượng duy nhất với siteCode là "ALL"
                $firstItem['siteCode'] = "ALL";
                $balance['result'] = $firstItem;
            }
        }

        return view('admin.booking.booking_sunworld', [
            'balance' => $balance['result'],
            'qr_code' => $qr_code
        ]);
    }

    private function isBalanceDataSame(array $balanceData)
    {
        if (empty($balanceData) || count($balanceData) <= 1) {
            return true;
        }

        $firstItem = $balanceData[0];

        // Duyệt qua từng phần tử trong mảng và so sánh với phần tử đầu tiên
        foreach ($balanceData as $item) {
            // So sánh tất cả các trường trừ siteCode
            foreach ($item as $key => $value) {
                if ($key !== 'siteCode' && $key !== 'siteName' && isset($firstItem[$key]) && $firstItem[$key] !== $value) {
                    return false; // Có ít nhất một trường khác nhau
                }
            }
        }

        return true; // Tất cả các trường đều giống nhau
    }

    function showDataSunworldTable()
    {
        $bookings = BookingSunworld::get();
        return response()->json(['data' => $bookings]);
    }

    function showSunworldDetailByCode(Request $request, $id)
    {
        $bookingId = $request->query('booking_id');
        if ($bookingId == null) {
            return response()->json(['message' => 'Booking id is required.', 'data' => null], 400);
        }
        $booking = BookingSunworld::where([
            ['third_party_number', $id],
            ['id', $bookingId]
        ])->first();
        if (!$booking) {
            return response()->json(['message' => 'Booking not found.', 'data' => null], 404);
        }
        return response()->json(['message' => 'success', 'data' => $booking]);
    }

    public function exportTicket(Request $request, $code)
    {
        $booking = BookingSunworld::where('third_party_number', $code)->first();
        return response()->json(['message' => 'success', 'data' => $booking]);
    }

    function exportTicketSunworld(Request $request, $code)
    {
        try {
            // Validate booking_id
            $bookingId = $request->query('booking_id');
            if (empty($bookingId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Yêu cầu có mã đơn hàng',
                ], 400);
            }

            // Tìm đơn đặt vé
            $booking = BookingSunworld::where([
                ['third_party_number', $code],
                ['id', $bookingId]
            ])->first();

            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy đơn đặt vé',
                ], 404);
            }

            // Kiểm tra xem đơn hàng đã được xuất vé chưa
            if ($booking->booking_status === config('apps.common.sunworld_booking_status.paid')) {
                $orderSunworld = OrderSunworld::where('booking_id', $booking->id)->first();
                return response()->json([
                    'success' => true,
                    'message' => 'Vé đã được xuất trước đó',
                    'data' => [
                        'order_code' => $orderSunworld ? $orderSunworld->order_code : null,
                        'booking_id' => $booking->id,
                        'order_status' => $orderSunworld ? $orderSunworld->order_status : null,
                        'order_date' => $orderSunworld ? $orderSunworld->order_date : null,
                        'booking' => [
                            'third_party_number' => $booking->third_party_number,
                            'email' => $booking->email,
                            'mobile' => $booking->mobile,
                            'fullname' => $booking->fullname,
                        ]
                    ]
                ]);
            }

            // Kiểm tra dữ liệu products
            if (!isset($booking->products) || !is_array($booking->products) || empty($booking->products)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dữ liệu sản phẩm không hợp lệ',
                ], 400);
            }

            // Chuẩn bị dữ liệu sản phẩm
            $productData = [
                'productCode' => $booking->products[0]['productCode'] ?? '',
                'siteCode' => $booking->products[0]['siteCode'] ?? '',
                'quantity' => $booking->products[0]['quantity'] ?? 1,
                'usageDate' => $booking->products[0]['usageDate'] ?? date('Y-m-d'),
                'usageDateTo' => $booking->products[0]['usageDateTo'] ?? null,
                'performanceId' => $booking->products[0]['performanceId'] ?? null,
            ];

            // Kiểm tra các trường bắt buộc
            if (empty($productData['productCode']) || empty($productData['siteCode']) || empty($productData['usageDate'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dữ liệu sản phẩm thiếu thông tin cần thiết',
                ], 400);
            }

            // Gọi API xuất vé
            $sunworldSearchController = new SunworldSearchController();
            $response = $sunworldSearchController->createOrderSunworld([
                'products' => [$productData],
                'thirdPartyNumber' => $booking->third_party_number,
                'email' => $booking->email,
                'mobile' => $booking->mobile,
                'fullname' => $booking->fullname,
            ]);

            // Kiểm tra kết quả API
            if (!isset($response['success']) || $response['success'] !== true) {
                Log::warning('Lỗi khi xuất vé Sunworld từ API', [
                    'booking_id' => $booking->id,
                    'code' => $code,
                    'response' => $response
                ]);

                $errorMessage = isset($response['messages']) && is_array($response['messages']) && !empty($response['messages'])
                    ? $response['messages'][0]
                    : 'Có lỗi xảy ra khi xuất vé từ hệ thống Sunworld';

                return response()->json([
                    'success' => false,
                    'message' => $errorMessage,
                    'errors' => $response['errors'] ?? null
                ], 500);
            }

            // Kiểm tra orderCode có tồn tại không
            if (!isset($response['result']) || !isset($response['result']['orderCode'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không nhận được mã đơn hàng từ hệ thống Sunworld',
                ], 500);
            }

            // Cập nhật trạng thái đã xuất vé
            $booking->booking_status = config('apps.common.sunworld_booking_status.paid');
            $booking->updated_at = now();
            $booking->save();

            // Tạo order sunworld
            $orderSunworld = new OrderSunworld();
            $orderSunworld->user_id = Auth::user()->id;
            $orderSunworld->booking_id = $booking->id;
            $orderSunworld->order_code = $response['result']['orderCode'];
            $orderSunworld->order_status = config('apps.common.sunworld_booking_status.paid');
            $orderSunworld->order_date = now();
            $orderSunworld->save();

            return response()->json([
                'success' => true,
                'message' => 'Xuất vé thành công!',
                'data' => [
                    'order_code' => $orderSunworld->order_code,
                    'booking_id' => $orderSunworld->booking_id,
                    'order_status' => $orderSunworld->order_status,
                    'order_date' => $orderSunworld->order_date,
                    'booking' => [
                        'third_party_number' => $booking->third_party_number,
                        'email' => $booking->email,
                        'mobile' => $booking->mobile,
                        'fullname' => $booking->fullname,
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            // Ghi log lỗi
            Log::error('Lỗi khi xuất vé Sunworld', [
                'code' => $code,
                'booking_id' => $request->query('booking_id'),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi xuất vé: ' . $e->getMessage(),
            ], 500);
        }
    }

    function downloadPdfSunworld(Request $request, $code)
    {
        try {
            // Validate booking_id
            $bookingId = $request->query('booking_id');
            if (empty($bookingId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Yêu cầu có mã đơn hàng',
                ], 400);
            }

            // Tìm đơn đặt vé
            $booking = BookingSunworld::where([
                ['third_party_number', $code],
                ['id', $bookingId]
            ])->first();

            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy đơn đặt vé',
                ], 404);
            }

            // Tìm order sunworld
            $orderSunworld = OrderSunworld::where('booking_id', $booking->id)->first();
            if (!$orderSunworld) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy thông tin xuất vé',
                ], 404);
            }

            // Gọi API để lấy thông tin chi tiết từ Sunworld
            $sunworldSearchController = new SunworldSearchController();
            $orderDetails = $sunworldSearchController->getDetailOrder($orderSunworld->order_code);

            if (!isset($orderDetails['success']) || !$orderDetails['success']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể lấy thông tin chi tiết từ Sunworld',
                    'errors' => $orderDetails['errors'] ?? null
                ], 500);
            }

            $orderData = $orderDetails['result'];

            // Tạo mảng chứa tất cả các ticket từ tất cả các sản phẩm
            $allTickets = [];

            foreach ($orderData['items'] as $item) {
                if (isset($item['tickets']) && is_array($item['tickets'])) {
                    $totalTicket = count($item['tickets']);
                    foreach ($item['tickets'] as $i => $ticket) {
                        // Chỉ xử lý ticket có mã vé
                        if (!empty($ticket['ticketNumber'])) {
                            $ticket['booking_code'] = $booking->third_party_number;
                            // Thêm thông tin sản phẩm vào mỗi ticket
                            $ticket['productName'] = $item['productName'];
                            $ticket['ticketNo'] = (int) $i + 1;
                            $ticket['totalTicket'] = $totalTicket;
                            $ticket['productCode'] = $item['productCode'];
                            $ticket['unitPrice'] = $item['unitPrice'];
                            $ticket['siteCode'] = $this->getSunworldSiteCode($item['siteCode']);
                            $ticket['usageDate'] = $item['usageDate'];
                            $ticket['usageTime'] = $item['usageTime'] ?? '';
                            $ticket['productGroup'] = $item['productGroup'] ?? '';
                            $ticket['isFaceIdRequired'] = $item['isFaceIdRequired'] ?? '';

                            // Xử lý thông tin isFaceIdRequired
                            $faceIdValue = $item['isFaceIdRequired'] ?? '';
                            $ticket['faceIdInfo'] = $this->getFaceIdRequiredInfo($faceIdValue, $item['productGroup'] ?? '');

                            // Xác định loại vé (người lớn/trẻ em) dựa trên thông tin sản phẩm
                            if (
                                strpos(strtolower($item['productName']), 'trẻ em') !== false ||
                                strpos(strtolower($item['productName']), 'child') !== false ||
                                strpos(strtoupper($item['productName']), 'TRẺ EM') !== false ||
                                strpos(strtoupper($item['productName']), 'TE') !== false
                            ) {
                                $ticket['ticketType'] = 'Trẻ em';
                            } else {
                                $ticket['ticketType'] = 'Người lớn';
                            }

                            // Xác định loại package/dịch vụ dựa trên product group (giữ nguyên tên tiếng Anh)
                            $productGroup = $item['productGroup'] ?? '';
                            if ($productGroup == '30999005') {
                                $ticket['packageType'] = 'Combo';
                            } elseif ($productGroup == '30999006') {
                                $ticket['packageType'] = 'Buffet Ticket';
                            } elseif ($productGroup == '30999002') {
                                $ticket['packageType'] = 'Park Ticket';
                            } elseif ($productGroup == '30999001') {
                                $ticket['packageType'] = 'Show Ticket';
                            } elseif ($productGroup == '30999003') {
                                $ticket['packageType'] = 'E-voucher';
                            } elseif ($productGroup == '30999004') {
                                $ticket['packageType'] = 'Paper Voucher';
                            } elseif ($productGroup == '30999007') {
                                $ticket['packageType'] = 'FoC Ticket';
                            } elseif ($productGroup == '30999008') {
                                $ticket['packageType'] = 'Bus Ticket';
                            } elseif ($productGroup == '30999009') {
                                $ticket['packageType'] = 'Monthly/Yearly Ticket';
                            } elseif ($productGroup == '30999010') {
                                $ticket['packageType'] = 'Entrance Ticket without E-Invoice';
                            } else {
                                // Fallback dựa trên tên sản phẩm nếu không có product group
                                if (strpos(strtolower($item['productName']), 'combo') !== false) {
                                    $ticket['packageType'] = 'Combo';
                                } elseif (strpos(strtolower($item['productName']), 'buffet') !== false) {
                                    $ticket['packageType'] = 'Buffet Ticket';
                                } else {
                                    $ticket['packageType'] = 'Cable Car Ticket';
                                }
                            }

                            // Tạo mã QR code base64 cho từng vé
                            try {
                                // Tạo QR code lớn hơn cho PDF (500px) với viền rộng hơn để dễ quét
                                $qrCode = $this->generateQRCode(
                                    $ticket['ticketNumber'],
                                    500, // kích thước lớn hơn
                                    4,   // margin lớn hơn
                                    '000000', // màu đen
                                    'ffffff'  // màu trắng
                                );
                                $ticket['qrCode'] = $qrCode;
                            } catch (\Exception $e) {
                                Log::error('Lỗi khi tạo QR code cho vé: ' . $ticket['ticketNumber'], [
                                    'error' => $e->getMessage()
                                ]);
                                $ticket['qrCode'] = '';
                            }

                            $allTickets[] = $ticket;
                        }
                    }
                }
            }

            // Nếu không có ticket nào có mã, trả về lỗi
            if (empty($allTickets)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy thông tin vé hợp lệ',
                ], 404);
            }

            // Tạo PDF với mỗi ticket một trang
            $pdf = Pdf::loadView('pdf.sunworld_ticket', [
                'booking' => $booking,
                'order' => $orderData,
                'tickets' => $allTickets
            ]);

            // Trả về PDF để tải xuống
            return $pdf->download('ve-sunworld-' . $orderData['orderCode'] . '.pdf');
            // return $pdf->stream('ve-sunworld-' . $orderData['orderCode'] . '.pdf');
        } catch (\Exception $e) {
            // Ghi log lỗi
            Log::error('Lỗi khi tạo PDF vé Sunworld', [
                'code' => $code,
                'booking_id' => $request->query('booking_id'),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi tạo PDF: ' . $e->getMessage(),
            ], 500);
        }
    }


    private function getFaceIdRequiredInfo($faceIdValue, $productGroup)
    {
        if ($faceIdValue === '2') {
            return 'Không được phép vào cổng trực tiếp. Vui lòng đến quầy vé để chụp ảnh khuôn mặt và xuất trình giấy tờ tùy thân';
        } elseif ($faceIdValue === '1') {
            return 'Được phép vào cổng nhưng bắt buộc phải chụp ảnh khuôn mặt';
        } elseif ($faceIdValue === '0') {
            return ''; // Không hiển thị gì khi giá trị bằng 0
        } elseif ($faceIdValue === '' || $faceIdValue === null) {
            // Kiểm tra nếu là vé combo
            if ($productGroup === '30999005') {
                return 'Hỏi khách có muốn chụp ảnh khuôn mặt không';
            } else {
                return 'Cho phép vào cổng mà không cần chụp ảnh khuôn mặt';
            }
        } else {
            return 'Thông tin không xác định: ' . $faceIdValue;
        }
    }

    private function generateQRCode($text, $size = 400, $margin = 4, $dark = '000000', $light = 'ffffff')
    {
        try {
            // Tạo URL với các tham số tùy chỉnh
            $queryParams = [
                'text' => $text,
                'size' => $size,
                'margin' => $margin,
                'dark' => $dark,
                'light' => $light,
                'ecLevel' => 'M' // M là mức độ sửa lỗi trung bình, phù hợp cho hầu hết trường hợp
            ];

            $queryString = http_build_query($queryParams);
            $qrURL = "https://quickchart.io/qr?" . $queryString;

            // Lấy dữ liệu hình ảnh từ URL
            $qrCode = @file_get_contents($qrURL);

            if ($qrCode === false) {
                Log::warning('Không thể tạo QR code từ QuickChart API cho mã: ' . $text);
                return '';
            }

            // Chuyển đổi thành base64
            $base64 = base64_encode($qrCode);

            return $base64;
        } catch (\Exception $e) {
            Log::error('Lỗi khi tạo QR code: ' . $e->getMessage());
            return '';
        }
    }

    /**
     * Gửi email vé Sunworld
     */
    function sendEmailSunworld(Request $request, $code)
    {
        try {
            // Validate booking_id
            $bookingId = $request->query('booking_id');
            if (empty($bookingId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Yêu cầu có mã đơn hàng',
                ], 400);
            }

            // Tìm đơn đặt vé
            $booking = BookingSunworld::where([
                ['third_party_number', $code],
                ['id', $bookingId]
            ])->first();

            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy đơn đặt vé',
                ], 404);
            }

            // Tìm order sunworld
            $orderSunworld = OrderSunworld::where([
                ['booking_id', $booking->id],
                ['is_send_email', false]
            ])->first();
            if (!$orderSunworld) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy thông tin xuất vé hoặc đã gửi email',
                ], 404);
            }

            // Kiểm tra email khách hàng
            if (empty($booking->email)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Khách hàng không có địa chỉ email',
                ], 400);
            }

            // Gọi API để lấy thông tin chi tiết từ Sunworld
            $sunworldSearchController = new SunworldSearchController();
            $orderDetails = $sunworldSearchController->getDetailOrder($orderSunworld->order_code);

            if (!isset($orderDetails['success']) || !$orderDetails['success']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể lấy thông tin chi tiết từ Sunworld',
                    'errors' => $orderDetails['errors'] ?? null
                ], 500);
            }

            $orderData = $orderDetails['result'];

            // Tạo mảng chứa tất cả các ticket từ tất cả các sản phẩm
            $allTickets = [];

            foreach ($orderData['items'] as $item) {
                if (isset($item['tickets']) && is_array($item['tickets'])) {
                    $totalTicket = count($item['tickets']);
                    foreach ($item['tickets'] as $i => $ticket) {
                        if (!empty($ticket['ticketNumber'])) {
                            // Thêm thông tin sản phẩm vào mỗi ticket
                            $ticket['booking_code'] = $booking->third_party_number;
                            $ticket['productName'] = $item['productName'];
                            $ticket['ticketNo'] = (int) $i + 1;
                            $ticket['totalTicket'] = $totalTicket;
                            $ticket['productCode'] = $item['productCode'];
                            $ticket['unitPrice'] = $item['unitPrice'];
                            $ticket['siteCode'] = $this->getSunworldSiteCode($item['siteCode']);
                            $ticket['usageDate'] = $item['usageDate'];
                            $ticket['usageTime'] = $item['usageTime'] ?? '';
                            $ticket['productGroup'] = $item['productGroup'] ?? '';
                            $ticket['isFaceIdRequired'] = $item['isFaceIdRequired'] ?? '';

                            // Xử lý thông tin isFaceIdRequired
                            $faceIdValue = $item['isFaceIdRequired'] ?? '';
                            $ticket['faceIdInfo'] = $this->getFaceIdRequiredInfo($faceIdValue, $item['productGroup'] ?? '');

                            // Xác định loại vé (người lớn/trẻ em) dựa trên thông tin sản phẩm
                            if (
                                strpos(strtolower($item['productName']), 'trẻ em') !== false ||
                                strpos(strtolower($item['productName']), 'child') !== false
                            ) {
                                $ticket['ticketType'] = 'Trẻ em';
                            } else {
                                $ticket['ticketType'] = 'Người lớn';
                            }

                            // Xác định loại package/dịch vụ dựa trên product group (giữ nguyên tên tiếng Anh)
                            $productGroup = $item['productGroup'] ?? '';
                            if ($productGroup == '30999005') {
                                $ticket['packageType'] = 'Combo';
                            } elseif ($productGroup == '30999006') {
                                $ticket['packageType'] = 'Buffet Ticket';
                            } elseif ($productGroup == '30999002') {
                                $ticket['packageType'] = 'Park Ticket';
                            } elseif ($productGroup == '30999001') {
                                $ticket['packageType'] = 'Show Ticket';
                            } elseif ($productGroup == '30999003') {
                                $ticket['packageType'] = 'E-voucher';
                            } elseif ($productGroup == '30999004') {
                                $ticket['packageType'] = 'Paper Voucher';
                            } elseif ($productGroup == '30999007') {
                                $ticket['packageType'] = 'FoC Ticket';
                            } elseif ($productGroup == '30999008') {
                                $ticket['packageType'] = 'Bus Ticket';
                            } elseif ($productGroup == '30999009') {
                                $ticket['packageType'] = 'Monthly/Yearly Ticket';
                            } elseif ($productGroup == '30999010') {
                                $ticket['packageType'] = 'Entrance Ticket without E-Invoice';
                            } else {
                                // Fallback dựa trên tên sản phẩm nếu không có product group
                                if (strpos(strtolower($item['productName']), 'combo') !== false) {
                                    $ticket['packageType'] = 'Combo';
                                } elseif (strpos(strtolower($item['productName']), 'buffet') !== false) {
                                    $ticket['packageType'] = 'Buffet Ticket';
                                } else {
                                    $ticket['packageType'] = 'Cable Car Ticket';
                                }
                            }

                            // Tạo mã QR code base64 cho từng vé
                            try {
                                // Tạo QR code lớn hơn cho email (500px) với viền rộng hơn để dễ quét
                                $qrCode = $this->generateQRCode(
                                    $ticket['ticketNumber'],
                                    500, // kích thước lớn hơn
                                    6,   // margin lớn hơn
                                    '000000', // màu đen
                                    'ffffff'  // màu trắng
                                );
                                $ticket['qrCode'] = $qrCode;
                            } catch (\Exception $e) {
                                Log::error('Lỗi khi tạo QR code cho vé: ' . $ticket['ticketNumber'], [
                                    'error' => $e->getMessage()
                                ]);
                                $ticket['qrCode'] = '';
                            }

                            $allTickets[] = $ticket;
                        }
                    }
                }
            }

            // Nếu không có ticket nào có mã, trả về lỗi
            if (empty($allTickets)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy thông tin vé hợp lệ',
                ], 404);
            }

            // Tạo PDF đính kèm
            $pdf = Pdf::loadView('pdf.sunworld_ticket', [
                'booking' => $booking,
                'order' => $orderData,
                'tickets' => $allTickets
            ]);

            // Gửi email với tệp đính kèm
            Mail::send('emails.sunworld_ticket', [
                'booking' => $booking,
                'order' => $orderData,
                'tickets' => $allTickets
            ], function ($message) use ($booking, $pdf, $orderData) {
                $message->to($booking->email, $booking->fullname)
                    ->subject('[SBayTravel] Vé tham quan Sunworld của bạn #' . $orderData['orderCode'])
                    ->attachData($pdf->output(), 've-sunworld-' . $orderData['orderCode'] . '.pdf');
            });

            // Đánh dấu đã gửi email
            $orderSunworld->is_send_email = true;
            $orderSunworld->save();

            // Ghi log thành công
            Log::info('Gửi email vé Sunworld thành công', [
                'booking_id' => $booking->id,
                'order_code' => $orderData['orderCode'],
                'email' => $booking->email
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Gửi email thành công đến ' . $booking->email,
            ]);
        } catch (\Exception $e) {
            // Ghi log lỗi
            Log::error('Lỗi khi gửi email vé Sunworld', [
                'code' => $code,
                'booking_id' => $request->query('booking_id'),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi gửi email: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getSunworldSiteCode($siteCode)
    {
        $siteCodes = config('apps.common.sunworld_site_code');
        return $siteCodes[$siteCode] ?? "Sun World";
    }

    /**
     * Xóa booking Sunworld
     */
    public function deleteBookingSunworld(Request $request, $code)
    {
        try {
            // Tìm đơn đặt vé
            $booking = BookingSunworld::where('third_party_number', $code)->first();

            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy đơn đặt vé',
                ], 404);
            }

            // Kiểm tra trạng thái booking
            if ($booking->booking_status == config('apps.common.sunworld_booking_status.paid')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể xóa đơn hàng đã xuất vé',
                ], 400);
            }

            // Xóa booking
            $booking->delete();

            // Ghi log
            Log::info('Xóa booking Sunworld thành công', [
                'booking_id' => $booking->id,
                'third_party_number' => $code,
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Xóa đơn hàng thành công',
            ]);
        } catch (\Exception $e) {
            // Ghi log lỗi
            Log::error('Lỗi khi xóa booking Sunworld', [
                'code' => $code,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi xóa đơn hàng: ' . $e->getMessage(),
            ], 500);
        }
    }
    public function getBookingQuantity()
    {
        try {
            $data = DB::table('booking_sunworld')
                ->selectRaw("DATE(JSON_UNQUOTE(JSON_EXTRACT(products, '$[0].usageDate'))) as date, COUNT(*) as quantity")
                ->whereRaw("JSON_EXTRACT(products, '$[0].usageDate') IS NOT NULL")
                ->groupBy('date')
                ->orderBy('date')
                ->get();
    
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function salesByCategory()
{
    try {
        $bookings = DB::table('booking_sunworld')->select('products')->get();
        $categoryCounts = [];

        foreach ($bookings as $booking) {
            $products = json_decode($booking->products, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($products)) {
                foreach ($products as $product) {
                    $category = $product['personType'] ?? 'Unknown';
                    $quantity = isset($product['quantity']) ? (int) $product['quantity'] : 1;

                    $categoryCounts[$category] = ($categoryCounts[$category] ?? 0) + $quantity;
                }
            }
        }

        $result = [];
        foreach ($categoryCounts as $category => $quantity) {
            $result[] = [
                'category' => $category,
                'quantity' => $quantity
            ];
        }

        return response()->json($result);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}




    public function getBusSalesSummary(Request $request)
    {
        // Lấy ngày từ query param hoặc mặc định hôm nay
        $date = $request->query('date', date('Y-m-d'));

        // Lấy token từ .env
        $token = env('BUS_API_TOKEN');

        // Gọi API bên thứ 3
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->get('https://uat-vroute.vexere.net/v2/route', [
                    'filter[from]' => 15,
                    'filter[to]' => 24,
                    'filter[date]' => $date,
                    'filter[limousine]' => 0,
                    'filter[seat_type][0]' => 2,
                    'page' => 1,
                    'pagesize' => 20,
                ]);

        if ($response->failed()) {
            return response()->json(['error' => 'Failed to fetch API'], 500);
        }

        $routes = $response->json('data'); // giả sử API trả về key data chứa danh sách tuyến

        // Xử lý dữ liệu: nhóm tổng vé theo ngày (ở đây giả sử mỗi tuyến có tổng vé là 'available_seat_info')
        $summaryByDate = [];

        foreach ($routes as $route) {
            $dateKey = $date; // hoặc lấy ngày chính xác từ dữ liệu nếu có

            $routeName = $route['route']['name'] ?? 'Unknown route';

            // Giả sử lấy tổng số vé còn trống từ available_seat_info
            $availableSeats = 0;
            if (isset($route['available_seat_info']['seat_type'])) {
                foreach ($route['available_seat_info']['seat_type'] as $seatType => $info) {
                    $availableSeats += $info['total_available_seat'] ?? 0;
                }
            }

            // Tổng vé theo ngày (giả sử cộng dồn)
            if (!isset($summaryByDate[$dateKey])) {
                $summaryByDate[$dateKey] = [
                    'totalTickets' => 0,
                    'routes' => [],
                ];
            }

            $summaryByDate[$dateKey]['totalTickets'] += $availableSeats;
            $summaryByDate[$dateKey]['routes'][$routeName] = ($summaryByDate[$dateKey]['routes'][$routeName] ?? 0) + $availableSeats;
        }

        // Chuyển mảng thành dạng list để frontend dễ dùng
        $result = [];
        foreach ($summaryByDate as $dateKey => $info) {
            $result[] = [
                'date' => $dateKey,
                'totalTickets' => $info['totalTickets'],
                'routes' => $info['routes'],
            ];
        }

        return response()->json($result);
    }


    public function bookingOverview(Request $request)
    {

        $filter = $request->query('filter', 'day'); 
        $now = Carbon::now(); 

        switch ($filter) {
            case 'month':
                $start = $now->copy()->startOfMonth();
                $end = $now->copy()->endOfMonth();
                break;
            case 'year':
                $start = $now->copy()->startOfYear();
                $end = $now->copy()->endOfYear();
                break;
            default:
                $start = $now->copy()->startOfDay();
                $end = $now->copy()->endOfDay();
                break;
        }

        // ==== BUS STATS ====
        $busType = config('apps.common.type_booking.bus');
        $paidStatus = config('apps.common.status_booking.paid');
        $unpaidStatus = config('apps.common.status_booking.pending');
        $refundStatus = config('apps.common.status_booking.refund');
        $cancelStatus = config('apps.common.status_booking.cancel');
        $expiredStatus = config('apps.common.status_booking.expired');

        // Lấy thống kê vé bus đã thanh toán
        $busStats = [
            'total' => Booking::where('type', $busType)->count(),
            'paid' => Booking::where('type', $busType)->where('status', $paidStatus)->count(),
            'unpaid' => Booking::where('type', $busType)->where('status', $unpaidStatus)->count(),
            'refund' => Booking::where('type', $busType)->where('status', $refundStatus)->count(),
            'canceled' => Booking::where('type', $busType)->where('status', $cancelStatus)->count(),
            'expired' => Booking::where('type', $busType)->where('status', $expiredStatus)->count(),
            'revenue' => (int) Booking::where('type', $busType)
                ->where('status', $paidStatus)
                ->whereBetween('created_at', [$start, $end])
                ->sum('price'),
        ];

        // ==== BUS DATA BY DAY ====
        $busData = Booking::where('type', $busType)
            ->where('status', $paidStatus)
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('DATE(created_at) as day, count(*) as total')
            ->groupBy('day')
            ->orderBy('day')
            ->get(); 

        // ==== TOP BUS ROUTES ====
        $topBusRoutes = Booking::where('type', $busType)
            ->where('status', $paidStatus)
            ->whereBetween('created_at', [$start, $end])
            ->pluck('tickets')
            ->flatMap(function ($ticketJson) {
                $decoded = is_string($ticketJson) ? json_decode($ticketJson, true) : [];
                return is_array($decoded) ? collect($decoded)->pluck('route_name') : [];
            })
            ->countBy()
            ->sortDesc()
            ->take(5);

        // ==== SUNWORLD ====
        $siteNames = [
            'SBD' => 'Sun World Bà Đen Mountain',
            'BNH' => 'Sun World Bà Nà Hills',
            'HT' => 'Sun World Hòn Thơm',
            'HLL' => 'Sun World Hạ Long',
            'SS' => 'Sun World Sầm Sơn',
            'CB' => 'Sun World Cát Bà',
        ];
        $totalBusTicketsPerDay = Booking::where('type', $busType)
            ->where('status', $paidStatus)
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('DATE(created_at) as day, count(*) as total')
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        // Thống kê vé bus theo tháng
        $totalBusTicketsPerMonth = Booking::where('type', $busType)
            ->where('status', $paidStatus)
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, count(*) as total')
            ->groupBy('month', 'year')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get();

        // Thống kê vé bus theo năm
        $totalBusTicketsPerYear = Booking::where('type', $busType)
            ->where('status', $paidStatus)
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('YEAR(created_at) as year, count(*) as total')
            ->groupBy('year')
            ->orderBy('year')
            ->get();

        $totalSunworldTicketsPerDay = BookingSunworld::where('booking_status', config('apps.common.sunworld_booking_status.paid'))
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('DATE(created_at) as day, count(*) as total')
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        // Tổng vé Sunworld theo tháng
        $totalSunworldTicketsPerMonth = BookingSunworld::where('booking_status', config('apps.common.sunworld_booking_status.paid'))
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, count(*) as total')
            ->groupBy('month', 'year')
            ->orderBy('year')
            ->get();

        // Tổng vé Sunworld theo năm
        $totalSunworldTicketsPerYear = BookingSunworld::where('booking_status', config('apps.common.sunworld_booking_status.paid'))
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('YEAR(created_at) as year, count(*) as total')
            ->groupBy('year')
            ->get();

        // Thống kê vé Sunworld
        $sunStats = [
            'total' => BookingSunworld::count(),
            'paid' => BookingSunworld::where('booking_status', config('apps.common.sunworld_booking_status.paid'))->count(),
            'unpaid' => BookingSunworld::where('booking_status', config('apps.common.sunworld_booking_status.pending'))->count(),
            'refund' => BookingSunworld::where('booking_status', config('apps.common.sunworld_booking_status.refund'))->count(),
            'canceled' => BookingSunworld::where('booking_status', config('apps.common.sunworld_booking_status.cancel'))->count(),
        ];

        $siteStats = [];
        $paidBookings = BookingSunworld::where('booking_status', config('apps.common.sunworld_booking_status.paid'))
            ->whereBetween('created_at', [$start, $end])
            ->get();

        foreach ($paidBookings as $booking) {
            $products = $booking->products;
            if (!is_array($products)) {
                $products = json_decode($products, true); 
            }
            if (!is_array($products))
                continue; 

            foreach ($products as $item) {
                $siteCode = $item['siteCode'] ?? 'unknown'; 
                $siteName = $siteNames[$siteCode] ?? $siteCode; 
                $quantity = (int) ($item['quantity'] ?? 1); 

                $siteStats[$siteName] = ($siteStats[$siteName] ?? 0) + $quantity;
            }
        }
        // Sắp xếp theo số lượng vé và lấy top 5
        arsort($siteStats);
        $topSunworldTickets = collect($siteStats)->take(5);

        $newUsers = User::whereBetween('created_at', [$start, $end])->count(); 
        $totalUsers = User::count(); 

        $percentageNewUsers = isset($newUsers, $totalUsers) && $totalUsers > 0
            ? ($newUsers / $totalUsers) * 100
            : 0;

        $bookings = Booking::where('status', 4) 
            ->where('type', 0) 
            ->whereBetween('created_at', [$start, $end])
            ->get(); 
        $totalBusTickets = Booking::where('type', $busType)
            ->where('status', $paidStatus)
            ->whereBetween('created_at', [$start, $end])
            ->count();

        // Tổng vé Sunworld đã thanh toán
        $totalSunworldTickets = BookingSunworld::where('booking_status', config('apps.common.sunworld_booking_status.paid'))
            ->whereBetween('created_at', [$start, $end])
            ->count();

        // Tính tổng số vé
        $totalTickets = $totalBusTickets + $totalSunworldTickets;
        $totalTickets = $totalTickets ?? 0;
        $totalBusTickets = $totalBusTickets ?? 0;
        $totalSunworldTickets = $totalSunworldTickets ?? 0;
        // Tính tỷ lệ phần trăm
        $percentageBus = $totalTickets > 0
        ? round(($totalBusTickets / $totalTickets) * 100, 2)
        : 0;
    
    $percentageSunworld = $totalTickets > 0
        ? round(($totalSunworldTickets / $totalTickets) * 100, 2)
        : 0;


        return view('admin.dashboard', [
            'filter' => $filter,
            'bookings' => $bookings,
            'busStats' => $busStats,
            'topBusRoutes' => $topBusRoutes,
            'sunStats' => $sunStats,
            'topSunworldTickets' => $topSunworldTickets,
            'percentageNewUsers' => $percentageNewUsers ?? 0,
            'totalBusTicketsPerDay' => $totalBusTicketsPerDay,
            'totalBusTicketsPerMonth' => $totalBusTicketsPerMonth,
            'totalBusTicketsPerYear' => $totalBusTicketsPerYear,
            'totalSunworldTicketsPerDay' => $totalSunworldTicketsPerDay,
            'totalSunworldTicketsPerMonth' => $totalSunworldTicketsPerMonth,
            'totalSunworldTicketsPerYear' => $totalSunworldTicketsPerYear,
            'percentageBus' => $percentageBus ?? 0,
            'percentageSunworld' => $percentageSunworld ?? 0,
        ]);
    }




}