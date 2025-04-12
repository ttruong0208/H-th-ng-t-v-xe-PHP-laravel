<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\BookingSunworld;
use App\Repositories\Interface\UserRepositoryInterface;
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
use function Ramsey\Uuid\v1;
use Illuminate\Support\Facades\Artisan;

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

        $booking->customer_name     = $request->name;
        $booking->customer_email    = $request->email;
        $booking->customer_phone    = $request->phone;
        $booking->seats             = $request->seats;
        $booking->code              = $request->code;
        $booking->booking_code      = $request->booking_code;
        $booking->tickets           = $request->ticket;
        $booking->price             = $request->price;
        $booking->pickup_id         = $request->pickup_id;
        $booking->drop_off_info     = $request->droff_off_info;
        $booking->drop_off_id       = $request->droff_off_id;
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

    public function configSettings(Request $request)
    {

        return view('admin.setting.index');
    }

    public function saveConfigSettings(Request $request)
    {
        $commission = $request->commission;

        if ($commission) {
            try {
                // Lấy cấu hình hiện tại
                $config = config('apps.common.commission');
                $config['bus'] = $commission;
                config(['apps.common.commission' => $config]);

                // Lưu cấu hình vào file config/apps/common.php
                $this->updateConfigFile('commission.bus', (int) $commission);

                // Redirect về trang setting với thông báo thành công
                return redirect()->route('admin.settings.index')
                    ->with('success', 'Cập nhật chênh giá thành công');
            } catch (\Exception $e) {
                // Xử lý lỗi nếu có
                return redirect()->route('admin.settings.index')
                    ->with('error', 'Đã xảy ra lỗi: ' . $e->getMessage());
            }
        }

        // Trường hợp không có giá trị commission
        return redirect()->route('admin.settings.index')
            ->with('error', 'Không có giá trị chênh giá được cung cấp');
    }

    private function updateConfigFile($key, $value)
    {
        $configPath = config_path('apps/common.php');
        $config = include($configPath);

        // Phân tích khóa thành mảng (ví dụ: 'commission.bus' => ['commission', 'bus'])
        $keys = explode('.', $key);

        // Cập nhật giá trị trong mảng cấu hình
        $temp = &$config;
        foreach ($keys as $i => $k) {
            if ($i < count($keys) - 1) {
                $temp = &$temp[$k];
            } else {
                $temp[$k] = (int) $value;
            }
        }

        $content = "<?php\n\nreturn " . $this->varExport($config) . ";\n";

        // Ghi nội dung mới vào file
        file_put_contents($configPath, $content);
        Artisan::call('config:clear');
    }

    private function varExport($var, $indent = "")
    {
        switch (gettype($var)) {
            case 'string':
                return '\'' . addcslashes($var, "\\\$\'\r\n\t\v\f") . '\'';
            case 'array':
                $indexed = array_keys($var) === range(0, count($var) - 1);
                $r = [];
                foreach ($var as $key => $value) {
                    $r[] = "$indent    "
                        . ($indexed ? "" : $this->varExport($key) . " => ")
                        . $this->varExport($value, "$indent    ");
                }
                return "[\n" . implode(",\n", $r) . "\n" . $indent . "]";
            case 'boolean':
                return $var ? 'true' : 'false';
            case 'NULL':
                return 'null';
            case 'integer':
            case 'double':
            default:
                return (string) $var;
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

        $booking->customer_name     = $request->name;
        $booking->customer_email    = $request->email;
        $booking->customer_phone    = $request->phone;
        $booking->seats             = $request->seats;
        $booking->code              = $request->code;
        $booking->booking_code      = $request->booking_code;
        $booking->tickets           = $request->ticket;
        $booking->price             = $request->price;
        $booking->pickup_date       = $request->pickup_date;
        $booking->save();

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật thông tin đặt chỗ thành công.'
        ]);
    }


    public function showTrainDetail(Request $request, $id)
    {
        $clientGroups  = [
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
        return view('admin.booking.booking_sunworld');
    }

    function showDataSunworldTable()
    {
        $bookings = BookingSunworld::get();
        return response()->json(['data' => $bookings]);
    }
}
