<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\helpers;
use App\Mail\ExampleMail;
use App\Mail\ExampleMailTrain;
use App\Models\Booking;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

use function PHPUnit\Framework\isEmpty;

class BookingController extends Controller
{
    private $main_url;
    private $route_url;
    private $client_id;
    private $client_secret;
    private $gom_url;

    public function __construct()
    {
        $this->main_url = env('VXR_ACOUNT_SERVICE_URL_TEST');
        $this->route_url = env('VXR_ROUTE_URL_TEST');
        $this->gom_url = env('VXR_GOM_URL_TEST');
        $this->client_id = env('VEXERE_CLIENT_ID');
        $this->client_secret = env('VEXERE_CLIENT_SECRET');
    }

    function getSelectedPointById(&$points, $id, $name = "")
    {
        foreach ($points as &$point) {
            if ($point['point_id'] ?? null == $id) {
                if (!empty($name)) {
                    $point['address'] = $name;
                    $point['areaDetail']['address'] = $name;
                }
                return $point;
            }
        }
        return null;
    }


    public function index(Request $request)
    {
        $seatInfo = $request->all();
        // dd($seatInfo);
        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
        $tripCode = $seatInfo['trip_code'];
        if (!$token) {
            return response()->json([
                'error' => 'Failed to retrieve token',
            ], 500);
        }

        $urlSeatMap = $this->main_url . "/v3/trip/seat_map?trip_code=" . $tripCode;
        $seatMap = Helpers::getDataApi($token, $urlSeatMap);
        $pickup_points = $seatMap['pickup_points'];
        $transfer_points = $seatMap['transfer_points'];
        $drop_points = $seatMap['drop_off_points_at_arrive'];
        $transfer_arrive_points = $seatMap['transfer_points_at_arrive'];


        $selectedPickupPoint = [];
        $selectedDropPoint = [];
        $selectedTranferPoint = [];
        $selectedTranferArrivePoint = [];

        if (isset($seatInfo['pickup_id'])) {
            $selectedPickupPoint = $this->getSelectedPointById($pickup_points, $seatInfo['pickup_id']);
        } else {
            $selectedTranferPoint = $this->getSelectedPointById($transfer_points, $seatInfo['transfer_id'], $seatInfo['transfer']);
        }

        // Lọc điểm drop hoặc transfer-arrive
        if (isset($seatInfo['drop_off_point_id'])) {
            $selectedDropPoint = $this->getSelectedPointById($drop_points, $seatInfo['drop_off_point_id']);
        } else {
            $selectedTranferArrivePoint = $this->getSelectedPointById($transfer_arrive_points, $seatInfo['arrive_transfer_id'], $seatInfo['drop_off_transfer_info']);
        }

        // dd($transfer_points, $selectedPickupPoint);
        $seatData = json_decode($request->input('seatData'), true);

        $data = [
            "seatInfo" => $seatInfo,
            "seatTicket" => $seatData,
            "seatMap" => $seatMap,
            'pickup_points' => $pickup_points,
            'transfer_points' => $transfer_points,
            'drop_points' => $drop_points,
            'transfer_points_at_arrive' => $transfer_arrive_points,
            'selectedPickupPoint' => $selectedPickupPoint,
            'selectedTranferPoint' => $selectedTranferPoint,
            'selectedDropPoint' => $selectedDropPoint,
            'selectedTranferArrivePoint' => $selectedTranferArrivePoint,
            'seatTemplateMap' => $seatMap['coach_seat_template'] ?? [],
        ];
        // dd($data);
        return view('payment.bookingconfirmation', [
            "seatInfo" => $seatInfo,
            "seatTicket" => $seatData,
            "seatMap" => $seatMap,
            'pickup_points' => $pickup_points,
            'transfer_points' => $transfer_points,
            'drop_points' => $drop_points,
            'transfer_points_at_arrive' => $transfer_arrive_points,
            'selectedPickupPoint' => $selectedPickupPoint,
            'selectedTranferPoint' => $selectedTranferPoint,
            'selectedDropPoint' => $selectedDropPoint,
            'selectedTranferArrivePoint' => $selectedTranferArrivePoint,
            'seatTemplateMap' => $seatMap['coach_seat_template'] ?? [],
            'data' => json_encode($data),
        ]);
    }

    public function store(Request $request)
    {

        $data_booking = $request->all();
        // Update transfer address point
        $dataDecode = json_decode($data_booking['data'], true);
        if (!isset($data_booking['pickup']) && isset($data_booking['transfer'])) {
            $dataDecode['selectedTranferPoint']['address'] = $data_booking['transfer'];
            $dataDecode['selectedTranferPoint']['areaDetail']['address'] = $data_booking['transfer'];
            $dataDecode['seatInfo']['transfer'] = $data_booking['transfer'];
        }

        if (!isset($data_booking['drop_off_info']) && isset($data_booking['drop_off_transfer_info'])) {
            $dataDecode['selectedTranferArrivePoint']['address'] = $data_booking['drop_off_transfer_info'];
            $dataDecode['selectedTranferArrivePoint']['areaDetail']['address'] = $data_booking['drop_off_transfer_info'];
            $dataDecode['seatInfo']['drop_off_transfer_info'] = $data_booking['drop_off_transfer_info'];
        }
        $data_booking['data'] = json_encode($dataDecode);
        try {
            // Post api
            $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
            $uniqueToken = Str::uuid();
            $client = new Client();
            $dataReserve = [
                'trip_code' => $request->trip_code,
                'seats' => $request->seats,
                'customer_phone' => $request->customer_phone,
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
            ];

            if (isset($request->pickup)) {
                $dataReserve['pickup'] = $request->pickup;
                $dataReserve['pickup_id'] = $request->pickup_id;
            } else {
                $dataReserve['transfer'] = $request->transfer;
                $dataReserve['transfer_id'] = $request->transfer_id;
            }

            if (isset($request->drop_off_info)) {
                $dataReserve['drop_off_info'] = $request->drop_off_info;
                $dataReserve['drop_off_point_id'] = $request->drop_off_point_id;
            } else {
                $dataReserve['drop_off_transfer_info'] = $request->drop_off_transfer_info;
                $dataReserve['arrive_transfer_id'] = $request->arrive_transfer_id;
            }

            $response = $client->post($this->main_url . '/v3/booking/reserve', [
                'headers' => [
                    'Postman-Token' => (string) $uniqueToken,
                    'cache-control' => 'no-cache',
                    'Authorization' => 'Bearer ' .  $token,
                    'Content-Type' => 'application/x-www-form-urlencoded',
                ],
                'form_params' => $dataReserve,
            ]);
            $responseBody = json_decode($response->getBody(), true);

            $booking = Booking::create([
                'order_code'        => 'HD' . substr(time(), -4) . substr(str_shuffle('0123456789'), 0, 4),
                'trip_code'         => $request->trip_code,
                'user_id'           => Auth::user() ? Auth::id() : null,
                'customer_name'     => $request->customer_name,
                'customer_phone'    => $request->customer_phone,
                'customer_email'    => $request->customer_email,
                'seats'             => $request->seats,
                'code'              => $responseBody['data']['code'],
                'booking_code'      => $responseBody['data']['booking_code'],
                'tickets'           => implode(',', $responseBody['data']['tickets']),
                'price'             => (int) $request->price,
                'pickup_id'         => $request->pickup_id ?? $request->transfer_id, // Chung cho 2 trường hợp có trung chuyển điểm đón và k có
                'drop_off_info'     => $request->drop_off_info ?? $request->drop_off_transfer_info, // Chung cho 2 trường hợp có trung chuyển điểm trả và k có
                'drop_off_point_id' => $request->drop_off_point_id ?? $request->arrive_transfer_id,
                'status'            => config('apps.common.status_booking.reserve'),
            ]);

            $booking->save();
            $order_code = $booking->order_code;
            $order_price = $booking->price;

            // Save variables in the session
            session([
                'order_code' => $order_code,
                'order_price' => $order_price,
                'info_booking' => $data_booking,
                // 'data_booking' => $data_booking['data'],
            ]);

            return redirect()->route('payment');
        } catch (RequestException $e) {
            if ($e->hasResponse()) {
                $statusCode = $e->getResponse()->getStatusCode();
                $errorMessage = $e->getResponse()->getBody()->getContents();

                return response()->json([
                    'error' => 'Client error',
                    'status_code' => $statusCode,
                    'message' => $errorMessage
                ], $statusCode);
            } else {
                return response()->json(['error' => 'Request failed'], 500);
            }
        }
    }

    public function paymentBooking($bookingCode)
    {
        // Post api
        try {
            $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
            $uniqueToken = Str::uuid();
            $client = new Client();
            $response = $client->post($this->main_url . '/v3/booking/pay', [
                'headers' => [
                    'Postman-Token' => (string) $uniqueToken,
                    'cache-control' => 'no-cache',
                    'Authorization' => 'Bearer ' .  $token,
                    'Content-Type' => 'application/x-www-form-urlencoded',
                ],
                'form_params' => [
                    'code' => $bookingCode,
                ],
            ]);
            $responseBody = json_decode($response->getBody(), true);
            return $responseBody['data'];
        } catch (\Exception $e) {
            return null;
        }
    }

    public function cancelBooking($order_code)
    {
        try {
            $booking = Booking::where(['order_code' => $order_code])->first();
            $booking->status = config('apps.common.status_booking.cancel');
            $booking->save();

            $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
            $uniqueToken = Str::uuid();
            $client = new Client();
            $response = $client->post($this->main_url . '/v3/booking/refund', [
                'headers' => [
                    'Postman-Token' => (string) $uniqueToken,
                    'cache-control' => 'no-cache',
                    'Authorization' => 'Bearer ' .  $token,
                    'Content-Type' => 'application/x-www-form-urlencoded',
                ],
                'form_params' => [
                    'code' => $booking->code,
                ],
            ]);
            $responseBody = json_decode($response->getBody(), true);
            return $responseBody;
        } catch (\Throwable $th) {
            return null;
        }
    }

    public function updateBookingStatus(Request $request)
    {
        $check_memo = $request->order_code; // truyền vào order_code
        $check_type = "deposit";    // chỉ lấy giao dịch nhận
        $check_date = Carbon::now()->format('d/m/Y'); // Lấy giao dịch trong ngày hôm nay

        // Gọi api giao dịch
        $response = Http::get('https://sbaygroup.net/global-apis/bun-vcb.php', [
            'key' => env('PAYMENT_VCB_KEY', 'tin_sbay_key_vcb'),
            'gidzl' => env('PAYMENT_VCB_GIDZL')
        ]);

        $status = $request->status;
        $orderCode = $request->order_code;
        $statusConfig = config('apps.common.status_booking');

        // Xử lý trạng thái hủy
        if ($status == $statusConfig['cancel']) {
            $this->cancelBooking($orderCode);
            $booking = Booking::where('order_code', $orderCode)->first();

            if ($booking) {
                $data = $this->getInfoBookings($booking->booking_code);
                Mail::to($booking->customer_email)->send(new ExampleMail($data));
            }

            return $this->updateSessionAndRespond($statusConfig['cancel'], 'Success', '/payment-result/' . $booking->order_code);
        }
        // Xử lý trạng thái chờ
        else if ($status == $statusConfig['pending']) {
            $booking = Booking::where('order_code', $orderCode)->first();
            if ($booking) {
                $booking->status = $statusConfig['pending'];
                $booking->save();

                $data = $this->getInfoBookings($booking->booking_code);
                Mail::to($booking->customer_email)->send(new ExampleMail($data));
            }

            return $this->updateSessionAndRespond($statusConfig['pending'], 'Success', '/payment-result/' . $booking->order_code);
        }
        // Xử lý trạng thái giữ chỗ
        else if ($response->successful() && $status == $statusConfig['reserve']) {
            $result = array_reduce($response->json()['data'], function ($carry, $item) use ($check_memo, $check_type, $check_date) {
                return ($item['memo'] == $check_memo && $item['type'] == $check_type && $item['date'] == $check_date) ? $item : $carry;
            });

            if ($result != null) {
                $amount = intval(str_replace([',', '+'], '', $result['money']));
                $booking = Booking::where(['order_code' => $orderCode, 'price' => $amount])->first();

                if ($booking) {
                    $paymentBooking = $this->paymentBooking($booking->booking_code);
                    if ($paymentBooking != null) {
                        $booking->ticket_code = $paymentBooking['ticket_code'];
                        $booking->vxr_transaction_id = $paymentBooking['vxr_transaction_id'];
                        $booking->status = $statusConfig['paid'];
                        $booking->save();

                        $data = $this->getInfoBookings($booking->booking_code);
                        Mail::to($booking->customer_email)->send(new ExampleMail($data));

                        return $this->updateSessionAndRespond($statusConfig['paid'], 'Success', '/payment-result/' . $booking->order_code);
                    } else {
                        return $this->updateSessionAndRespond($statusConfig['reserve'], 'Success', '/payment-result/' . $booking->order_code);
                    }
                } else {
                    return $this->updateSessionAndRespond($statusConfig['reserve'], 'Không tìm thấy Booking', '', 400);
                }
            } else {
                return $this->jsonResponse(400, 'Không tìm thấy Booking trong api');
            }
        } else {
            return $this->jsonResponse(400, 'Api error');
        }
    }

    private function updateSessionAndRespond($status, $message, $url, $code = 200)
    {
        session()->forget('info_booking');  // Xóa session 'info_booking'
        session(['order_status' => $status]);
        return response()->json(['code' => $code, 'message' => $message, 'url' => $url]);
    }

    private function jsonResponse($code, $message, $url = '')
    {
        return response()->json(['code' => $code, 'message' => $message, 'url' => $url]);
    }


    public function getInfoBookings($booking_code)
    {
        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
        $client = new Client();
        $response = $client->request('GET', $this->main_url . '/v3/booking', [
            'query' => ['code' => $booking_code],
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => "Bearer $token",
            ]
        ]);

        $data = json_decode($response->getBody(), true);
        return $data['data'];
    }
    /* ------------------ TRAIN BOOKING FUNCTIONS ---------------- */
    public function getInfoBookingsTrain($booking_code)
    {
        // dd($booking_code);
        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
        $client = new Client();
        $response = $client->request(
            'GET',
            $this->gom_url . '/v1/ams/order/agent/' . $booking_code,
            [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => "Bearer $token",
                ]
            ]
        );
        $data = json_decode($response->getBody(), true);
        return $data;
    }

    public function refactorSeats($seatInfo)
    {
        $seats = json_decode($seatInfo['seatList'], true);
        foreach ($seats as &$seat) {
            $seat['person_type'] = (int) explode('-', $seat['type'])[0];
        }
        return $seats;
    }

    public function bookingConfirmationTrain(Request $request)
    {
        $seatInfo = null;
        $responsesLock = [];
        $seatMaps = [];
        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
        $uniqueToken = Str::uuid();
        $client = new Client();

        if (!$token) {
            return response()->json([
                'error' => 'Failed to retrieve token',
            ], 500);
        }

        if ($request->isMethod('post')) {
            $seatInfo = $request->all();

            if (empty($seatInfo)) {
                return response()->json(['error' => 'Missing required parameters.'], 400);
            }
            // Vị trí đón trả, thời gian
            $seatInfo['segments'] = json_decode($seatInfo['segments'], true);
            // List ghế
            $seatInfo['seatList'] = $this->refactorSeats($seatInfo);
            // dd($seatInfo);

            // Call api lock seat
            foreach ($seatInfo['seatList'] as $ticketId => $seat) {
                try {
                    // Gọi API cho từng ghế
                    $response = $client->post($this->route_url . '/v2/agent/train/lock_seat', [
                        'headers' => [
                            'Postman-Token' => (string) $uniqueToken,
                            'cache-control' => 'no-cache',
                            'Authorization' => 'Bearer ' . $token,
                            'Content-Type' => 'application/x-www-form-urlencoded',
                        ],
                        'form_params' => [
                            "ticket_id" => $ticketId,
                            "pickup_date" => $seat['pickupDateCode'],
                            "booking_code" => $seat['bookingCode'],
                            "direction" => "0",
                            "train_id" =>  $seat['trainId'],
                            "physical_train_id" => $seat['physicalTrainId'],
                            "physical_carriage_id" => $seat['physicalCarriageId'],
                            "physical_seat_id" => $seat['physicalSeatId'],
                        ],
                    ]);
                    $responseBody = json_decode($response->getBody(), true);
                    $responsesLock[] = [
                        'seat' => $seat['fullCode'],
                        'booking_code' => $seat['bookingCode'],
                        'response' => $responseBody['data'],
                    ];
                } catch (\Exception $e) {
                    $responsesLock[] = [
                        'seat' => $seat['fullCode'],
                        'error' => $e->getMessage(),
                    ];
                }
            }
            // Add list ticket string
            $ticketIds = array_map(function ($response) {
                return $response['response']['ticket_id'];
            }, $responsesLock);

            $seatInfo['ticketIds'] = implode(',', $ticketIds);
            $seatInfo['total_fare'] = array_sum(array_column($seatInfo['seatList'], 'discountFare'));

            session()->put("seat_info", $seatInfo);
        } elseif ($request->isMethod('get')) {
            if (!session()->has('seat_info')) {
                return redirect()->route('home');
            }

            $seatInfo = session()->get('seat_info');
        } else {
            return response()->json(['error' => 'Invalid request method.'], 405);
        }

        // Toa tàu
        $uniqueCarriageIds = array_unique(array_column($seatInfo['seatList'], 'physicalCarriageId'));
        $seatInfo['carriages'] = array_filter(json_decode($seatInfo['carriages'], true), function ($carriage) use ($uniqueCarriageIds) {
            return in_array($carriage['physical_carriage_id'], $uniqueCarriageIds);
        });
        $urlSeatMap = $this->route_url . "/v2/agent/train/seat_map";
        foreach ($uniqueCarriageIds as $carriageId) {
            $res = Http::withToken($token)->post($urlSeatMap, [
                'type' => "depart",
                'train_id' => $seatInfo['train_id'],
                'physical_carriage_id' => $carriageId,
            ]);

            if ($res->successful()) {
                $data = $res->json();
                $seatMaps[$carriageId] = $data;
            } else {
                $seatMaps[$carriageId] = null;
            }
        }

        [$departure_place, $arrival_place] = Str::of($seatInfo['name'])->explode(' - ');

        return view('payment.train_bookingconfirmation', array_merge(
            [
                'seatMaps' => $seatMaps,
                'departure_place' => $departure_place ?? [],
                'arrival_place' => $arrival_place ?? [],
                'seatLock' => $responsesLock,
            ],
            $seatInfo
        ));
    }

    public function storeTrain(Request $request)
    {
        $data_booking = $request->all();
        // dd($data_booking);
        //remove session booking information
        session()->forget("seat_info");
        if (empty($data_booking)) {
            return response()->json(['error' => 'Missing required parameters.'], 400);
        }
        // Format json data
        foreach ($data_booking['passengers'] as $index => $passenger) {
            if (isset($passenger['train_ticket'])) {
                // Decode train_ticket từ JSON thành mảng
                $data_booking['passengers'][$index]['train_ticket'] = json_decode($passenger['train_ticket'], true);
            }
        }
        $data_booking['seats'] = json_decode($data_booking['seats'], true);
        $data_booking['data'] = json_decode($data_booking['data'], true);

        $booking = Booking::create([
            'order_code'        => 'HD' . substr(time(), -4) . substr(str_shuffle('0123456789'), 0, 4),
            'trip_code'         => $data_booking['trip_code'],
            'type'              => config('apps.common.type_booking.train'),
            'user_id'           => Auth::user() ? Auth::id() : null,
            'customer_name'     => $request->customer_name,
            'customer_phone'    => $request->customer_phone,
            'customer_email'    => $request->customer_email,
            'seats'             => implode(',', array_column($data_booking['seats'], 'fullCode')),
            'code'              => null, // order_code tra ve khi payment hoàn tất
            'booking_code'      => $data_booking['booking_code'], // booking code
            'tickets'           => $request->ticket_ids ?? [], // ticket_id đang booking
            'price'             => ((int)$request->price * 1000),
            'pickup_id'         => $request->pickup_date,
            'drop_off_info'     => $data_booking['name'],
            'drop_off_point_id' => $data_booking['passengers'][0]['train_ticket']['from'] ?? "",
            'passengers'        => json_encode($data_booking['passengers']),
            'status'            => config('apps.common.status_booking.reserve'),
        ]);

        $booking->save();
        // dd($booking);
        $order_code = $booking->order_code;
        $order_price = $booking->price;

        // Save variables in the session
        session([
            'train_booking' => [
                'order_code' => $order_code,
                'order_price' => $order_price,
                'data_order' => $data_booking,
            ]
        ]);
        return redirect()->route('payment.train');
    }

    public function splitName($fullName)
    {
        $nameParts = explode(' ', $fullName);
        $firstName = array_pop($nameParts);
        $lastName = implode(' ', $nameParts);
        return [$lastName, $firstName];
    }

    public function releaseBooking($order_code)
    {
        try {
            $data_booking = session('train_booking')['data_order'];
            $booking = Booking::where(['order_code' => $order_code])->first();
            $booking->status = config('apps.common.status_booking.cancel');
            $booking->save();

            $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
            $uniqueToken = Str::uuid();
            $client = new Client();
            $responses = [];

            foreach ($data_booking['seats'] as $seat) {
                try {
                    // Gọi API cho từng ghế
                    $response = $client->post($this->route_url . '/v2/agent/train/release_seat', [
                        'headers' => [
                            'Postman-Token' => (string) $uniqueToken,
                            'cache-control' => 'no-cache',
                            'Authorization' => 'Bearer ' . $token,
                            'Content-Type' => 'application/x-www-form-urlencoded',
                        ],
                        'form_params' => [
                            "ticket_id" => $seat['ticketId'],
                            "pickup_date" => $data_booking['pickup_date'],
                            "booking_code" => $seat['bookingCode'],
                            "direction" => "0",
                            "train_id" => $data_booking['train_id'],  // Sửa lại nếu cần thiết
                            "physical_train_id" => $data_booking['physical_train_id'],  // Sửa lại nếu cần thiết
                            "physical_carriage_id" => $seat['physicalCarriageId'],
                            "physical_seat_id" => $seat['physicalSeatId'],
                        ],
                    ]);

                    // Giải mã phản hồi JSON
                    $responseBody = json_decode($response->getBody(), true);
                    // Lưu phản hồi vào mảng
                    $responses[] = [
                        'seat' => $seat['fullCode'],
                        'response' => $responseBody['data'],
                    ];
                } catch (\Exception $e) {
                    // Xử lý lỗi nếu có
                    $responses[] = [
                        'seat' => $seat['fullCode'],
                        'error' => $e->getMessage(),
                    ];
                }
            }

            return $responses;
        } catch (\Throwable $th) {
            return null;
        }
    }

    public function unlockSeat(Request $request)
    {
        $seatInfo = session('seat_info');
        if (empty($seatInfo)) {
            return response()->json(['error' => 'Missing required parameters.'], 400);
        }

        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
        $uniqueToken = Str::uuid();
        $client = new Client();
        $responses = [];

        foreach ($seatInfo['seatList'] as $ticketId => $seat) {
            try {
                // Gọi API cho từng ghế
                $response = $client->post($this->route_url . '/v2/agent/train/release_seat', [
                    'headers' => [
                        'Postman-Token' => (string) $uniqueToken,
                        'cache-control' => 'no-cache',
                        'Authorization' => 'Bearer ' . $token,
                        'Content-Type' => 'application/x-www-form-urlencoded',
                    ],
                    'form_params' => [
                        "ticket_id" => $ticketId,
                        "pickup_date" => $seat['pickupDateCode'],
                        "booking_code" => $seat['bookingCode'],
                        "direction" => "0",
                        "train_id" =>  $seat['trainId'],
                        "physical_train_id" => $seat['physicalTrainId'],
                        "physical_carriage_id" => $seat['physicalCarriageId'],
                        "physical_seat_id" => $seat['physicalSeatId'],
                    ],
                ]);
                $responseBody = json_decode($response->getBody(), true);
                $responses[] = [
                    'seat' => $seat['fullCode'],
                    'booking_code' => $seat['bookingCode'],
                    'response' => $responseBody['data'],
                ];
            } catch (\Exception $e) {
                $responses[] = [
                    'seat' => $seat['fullCode'],
                    'error' => $e->getMessage(),
                ];
            }
        }
        session()->forget("seat_info");
        return [
            'status' => 'success',
            'data' => $responses
        ];
    }

    public function getInfoTrainBookings($order_code)
    {
        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
        $client = new Client();
        $response = $client->request('GET', $this->gom_url . '/v1/ams/order/agent/' . $order_code, [
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => "Bearer $token",
            ]
        ]);
        return json_decode($response->getBody(), true);
    }

    public function getDiscountSeat(Request $request)
    {
        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
        $uniqueToken = Str::uuid()->toString();
        $seats = $request->input("seat");
        if (!isset($seats)) return [];

        // $seat to Array
        if (isset($seats['fullCode'])) {
            $seats = [$seats];
        }

        $discountTicketDetailList = [];
        foreach ($seats as $seat) {
            $discountTicketDetailList[] = [
                "seat_code" => (int)$seat['fullCode'],
                "discount_departure_station" => (int)$seat['discountDepartureStation'],
                "discount_arrival_station" => (int)$seat['discountArrivalStation'],
                "train_original_fare" => (int)$seat['fareSeat'],
                "pickup_time" => $seat['pickupTime'],
                "seat_type" => $seat['seatType'],
                "departure_station_code" => $seat['from'],
                "arrival_station_code" => $seat['to'],
                "person_type" => (int)explode("-", $seat['type'])[0],
                "train_number" => $seat['trainNumber'],
                "pickup_date" => $seat['pickupDate'],
                "departure_date" => $seat['departureDate'],
                "ticket_id" => (int)$seat['ticketId'],
                "carriage_type_app" => $seat['carriageTypeApp'],
                "carriage_name_app" => (int)$seat['carriageNameApp'],
                "return_ticket_id" => 0,
                "is_return" => false
            ];
        }

        $result = [
            "discount_ticket_detail_list" => $discountTicketDetailList,
            "booking_code" => $seats[0]['bookingCode'],
        ];

        $response = Http::withHeaders([
            'Postman-Token' => (string) $uniqueToken,
            'cache-control' => 'no-cache',
            'Authorization' => 'Bearer ' . $token,
            'Content-Type' => 'application/json',
        ])->post($this->route_url . '/v2/agent/train/discount_value', $result);

        if ($response->successful()) {
            $responseData = $response->json();
            return isset($responseData['data']) ? reset($responseData['data']['discount_list_calculation']) : [];
        }

        return [];
    }

    public function paymentTrainBooking($bookingCode)
    {
        try {
            $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
            $uniqueToken = Str::uuid()->toString();
            $data = session('train_booking');
            // dd($data)
            // Format data booking
            $formattedData = [
                "booking_code" => $bookingCode,
                "contact" => [
                    "customer_id_number" => $data['data_order']['customer_identification'] ?? $data['data_order']['passengers'][0]['identification'],
                    "email" => $data['data_order']['customer_email'],
                    "first_name" => $this->splitName($data['data_order']['customer_name'])[1],
                    "last_name" => $this->splitName($data['data_order']['customer_name'])[0],
                    "phone" => "84-" . ltrim($data['data_order']['customer_phone'], '0'),
                ],
                "list_passenger" => array_map(function ($passenger) use ($data) {
                    [$lastName, $firstName] = $this->splitName($passenger['name']);
                    return [
                        "customer_id_number" => $passenger['identification'] ?? "0000000012",
                        "first_name" => $firstName,
                        "last_name" => $lastName,
                        "type" => $passenger['train_ticket']['custommerType'] ?? "ADT",
                        "gender" => (int)$passenger['gender'] ?? 0,
                        "birthday" => $passenger['birthday'] ?? "25/12/1999",
                        "train_ticket" => [
                            "from" => $passenger['train_ticket']['from'],
                            "to" => $passenger['train_ticket']['to'],
                            "time" => $data['data_order']['data']['segments']['pickup_date'],
                            "train_id" => (int)$data['data_order']['train_id'], // Giả định lấy từ $data nếu có
                            "physical_carriage_id" => (int)$passenger['train_ticket']['physicalCarriageId'],
                            "physical_seat_id" => $passenger['train_ticket']['physicalSeatId'],
                            "seat_type_id" => (int)$passenger['train_ticket']['seatTypeId'],
                            "seat_type" => $passenger['train_ticket']['seatType'],
                            "ticket_id" => (int)$passenger['train_ticket']['ticketId'],
                            "person_type" => (int)$passenger['train_ticket']['person_type'], // get in config
                            "is_return" => false,
                            "signature" => $passenger['train_ticket']['signature'] ?? "",
                            "has_promotions" => ($passenger['train_ticket']['person_type'] != 1 && $passenger['train_ticket']['custommerType'] != "ADT") ? true : false,
                            "train_original_fare" => (int)$passenger['train_ticket']['fareSeat'],
                            "train_insurance_fee" => 1,
                        ]
                    ];
                }, $data['data_order']['passengers']),
                "product_type" => 2 // Mặc đinh là 2 với tàu
            ];

            foreach ($formattedData['list_passenger'] as &$passenger) {
                $ticketId = $passenger['train_ticket']['ticket_id'];
                if (isset($discounts[$ticketId])) {
                    $passenger['train_ticket']['signature'] = $discounts[$ticketId]['signature'];
                }
            }
            // dd($formattedData);

            $responseData = [];
            $response = Http::withHeaders([
                'Postman-Token' => (string) $uniqueToken,
                'cache-control' => 'no-cache',
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
            ])->post($this->gom_url . '/v1/ams/order/train/reserve', $formattedData);

            if ($response->successful()) {
                $responseData = $response->json();
                return $responseData;
            }

            return $responseData;
        } catch (\Exception $e) {
            return [
                'error' => "Error: " . $e
            ];
        }
    }

    public function updateBookingTrainStatus(Request $request)
    {
        $check_memo =  $request->order_code; // truyền vào order_code
        $check_type = "deposit";    // chỉ lấy giao dịch nhận
        $check_date = Carbon::now()->format('d/m/Y'); // Lấy giao dịch trong ngày hôm nay

        // Gọi api giao dịch
        $response = Http::get('https://sbaygroup.net/global-apis/bun-vcb.php', [
            'key' => env('PAYMENT_VCB_KEY', 'tin_sbay_key_vcb'),
            'gidzl' => env('PAYMENT_VCB_GIDZL')
        ]);

        $status = $request->status;
        $orderCode = $request->order_code;
        $statusConfig = config('apps.common.status_booking');

        // Xử lý trạng thái Bỏ khoá chỗ ngồi trước 10 - Tàu k hỗ trợ huỷ vé onl => đến ga để huỷ
        if ($status == $statusConfig['cancel']) {
            $this->releaseBooking($orderCode);
            $booking = Booking::where('order_code', $orderCode)->first();
            // if ($booking) {
            //     $data = $this->getInfoBookingsTrain($booking->booking_code);
            //     Mail::to($booking->customer_email)->send(new ExampleMailTrain($data));
            // }
            return $this->updateSessionAndRespond($statusConfig['cancel'], 'Success', '/payment-result/' . $booking->order_code);
        }
        // Xử lý trạng thái chờ
        else if ($status == $statusConfig['pending']) {

            $booking = Booking::where(['order_code' => $orderCode])->first();
            if ($booking) {
                $booking->status = $statusConfig['pending'];
                $booking->save();
                $data = $this->getInfoBookingsTrain($booking->booking_code);
                // Mail::to($booking->customer_email)->send(new ExampleMailTrain($data));
            }
            return $this->updateSessionAndRespond($statusConfig['pending'], 'Success', '/payment-result/' . $booking->order_code);
        }
        // Xử lý trạng thái giữ chỗ
        else if ($response->successful() && $status == $statusConfig['reserve']) {
            $result = array_reduce($response->json()['data'], function ($carry, $item) use ($check_memo, $check_type, $check_date) {
                return ($item['memo'] == $check_memo && $item['type'] == $check_type && $item['date'] == $check_date) ? $item : $carry;
            });

            if ($result != null) {
                $amount = intval(str_replace([',', '+'], '', $result['money']));
                $booking = Booking::where(['order_code' => $orderCode, 'price' => $amount])->first();
                if ($booking) {
                    $paymentBooking = $this->paymentTrainBooking($booking->booking_code);
                    // dd($paymentBooking);
                    if ($paymentBooking != null && isset($paymentBooking['orders'])) {
                        $booking->code = $paymentBooking['orders'][0]['code'];
                        $booking->status = $statusConfig['paid'];
                        $booking->save();
                        $data = $this->getInfoTrainBookings($booking->code);
                        Mail::to($booking->customer_email)->send(new ExampleMailTrain($data));

                        return $this->updateSessionAndRespond($statusConfig['paid'], 'Success', '/payment-result/' . $booking->order_code);
                    } else {
                        return $this->updateSessionAndRespond($statusConfig['reserve'], 'Success', '/payment-result/' . $booking->order_code);
                    }
                } else {
                    return $this->updateSessionAndRespond($statusConfig['reserve'], 'Không tìm thấy Booking', '', 400);
                }
            } else {
                return $this->jsonResponse(400, 'Không tìm thấy Booking trong api');
            }
        } else {
            return $this->jsonResponse(400, 'Api error');
        }
    }
}
