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
        $transfer_points = $seatMap['transfer_points_at_arrive'];
        $drop_points = $seatMap['drop_off_points_at_arrive'];

        $selectedPickupPoint = [];
        $selectedDropPoint = [];

        foreach ($pickup_points as $point) {
            if (isset($point['point_id']) && $point['point_id'] == $seatInfo['pickup_id']) {
                $selectedPickupPoint = $point;
            }
        }

        foreach ($drop_points as $point) {
            if (isset($point['point_id']) && $point['point_id'] == $seatInfo['drop_off_point_id']) {
                $selectedDropPoint = $point;
            }
        }
        // dd($selectedDropPoint, $selectedPickupPoint);
        $seatData = json_decode($request->input('seatData'), true);

        $data = [
            "seatInfo" => $seatInfo,
            "seatTicket" => $seatData,
            "seatMap" => $seatMap,
            'pickup_points' => $pickup_points,
            'transfer_points' => $transfer_points,
            'drop_points' => $drop_points,
            'selectedPickupPoint' => $selectedPickupPoint,
            'selectedDropPoint' => $selectedDropPoint,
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
            'selectedPickupPoint' => $selectedPickupPoint,
            'selectedDropPoint' => $selectedDropPoint,
            'seatTemplateMap' => $seatMap['coach_seat_template'] ?? [],
            'data' => json_encode($data),
        ]);
    }

    public function store(Request $request)
    {

        $data_booking = $request->all();
        try {
            // Post api
            $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
            $uniqueToken = Str::uuid();
            $client = new Client();
            $response = $client->post($this->main_url . '/v3/booking/reserve', [
                'headers' => [
                    'Postman-Token' => (string) $uniqueToken,
                    'cache-control' => 'no-cache',
                    'Authorization' => 'Bearer ' .  $token,
                    'Content-Type' => 'application/x-www-form-urlencoded',
                ],
                'form_params' => [
                    'trip_code' => $request->trip_code,
                    'seats' => $request->seats,
                    'customer_phone' => $request->customer_phone,
                    'customer_name' => $request->customer_name,
                    'customer_email' => $request->customer_email,
                    'pickup_id' =>  $request->pickup_id,
                    'drop_off_info' => $request->drop_off_info,
                    'drop_off_point_id' => $request->drop_off_point_id,
                ],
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
                'price'             => $request->price,
                'pickup_id'         => $request->pickup_id,
                'drop_off_info'     => $request->drop_off_info,
                'drop_off_point_id' => $request->drop_off_point_id,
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
                    'code' => $order_code,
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
        $response = $client->request('GET', $this->main_url.'/v3/booking', [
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
        $response = $client->request('GET', $this->gom_url . '/v1/ams/order/agent/'.$booking_code,
        [
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => "Bearer $token",
            ]
        ]);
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
        $seatInfo = $request->all();
        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);

        if (empty($seatInfo)) {
            return response()->json(['error' => 'Missing required parameters.'], 400);
        }

        if (!$token) {
            return response()->json([
                'error' => 'Failed to retrieve token',
            ], 500);
        }
        $seatMaps = [];
        // Toa tàu
        $seatInfo['carriages'] = json_decode($seatInfo['carriages'], true);
        // Vị trí đón trả, thời gian
        $seatInfo['segments'] = json_decode($seatInfo['segments'], true);
        // List ghế
        $seatInfo['seatList'] = $this->refactorSeats($seatInfo);
        // dd($seatInfo);
        $uniqueCarriageIds = array_unique(array_column($seatInfo['seatList'], 'physicalCarriageId'));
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
                'departure_place' => $departure_place,
                'arrival_place' => $arrival_place,
            ],
            $seatInfo
        ));
    }

    public function storeTrain(Request $request)
    {
        $data_booking = $request->all();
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

        // Post api
        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
        $uniqueToken = Str::uuid();
        $client = new Client();
        // dd($data_booking);

        $responses = [];
        foreach ($data_booking['seats'] as $seat) {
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
                        "ticket_id" => $seat['ticketId'],
                        "pickup_date" => $data_booking['pickup_date'],
                        "booking_code" => $data_booking['booking_code'],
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
                    'booking_code' => $data_booking['booking_code'],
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

        $ticketIds = array_map(function ($response) {
            return $response['response']['ticket_id'];
        }, $responses);

        $ticketIdString = implode(',', $ticketIds);

        $filteredPassengers = array_map(function ($passenger) {
            // dd($passenger);
            // unset($passenger['train_ticket']);
            return $passenger;
        }, $data_booking['passengers']);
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
            'tickets'           => $ticketIdString, // ticket_id đang booking
            'price'             => ((int)$request->price * 1000),
            'pickup_id'         => $request->pickup_date,
            'drop_off_info'     => $data_booking['name'],
            'drop_off_point_id' => $data_booking['passengers'][0]['train_ticket']['from'] ?? "",
            'passengers'        => json_encode($filteredPassengers),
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
                'booking_responses' => $responses,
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
            return $data_booking;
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

        $data = json_decode($response->getBody(), true);
        return $data['order_info'];
    }

    public function lockSeat(Request $request)
    {
        $seat = $request->input("seat");
        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
        $client = new Client();
        $uniqueToken = Str::uuid();
        try {
            // Gọi API cho từng ghế
            $response = $client->post("{$this->route_url}/v2/agent/train/lock_seat", [
                'headers' => [
                    'Authorization' => "Bearer $token",
                    'Content-Type' => 'application/x-www-form-urlencoded',
                    'cache-control' => 'no-cache',
                    'Postman-Token' => (string) $uniqueToken,
                ],
                'form_params' => [
                    'ticket_id' => (int) $seat['ticketId'],
                    'pickup_date' => (int) $seat['pickupDateCode'],
                    'booking_code' => $seat['bookingCode'],
                    'direction' => '0',
                    'train_id' => (int) $seat['trainId'],
                    'physical_train_id' => (int) $seat['physicalTrainId'],
                    'physical_carriage_id' => (int) $seat['physicalCarriageId'],
                    'physical_seat_id' => (int) $seat['physicalSeatId'],
                ],
            ]);

            $responseLock = json_decode($response->getBody(), true);
            if (!empty($responseLock['message']) && $responseLock['message'] === "success") {
                $discountSeat = $this->getDiscountSeat($seat);
                return (!empty($responseLock['message']) && !empty($discountSeat))
                    ? response()->json([
                        "lockSeat" => $responseLock['data'],
                        "discountSeat" => $discountSeat,
                    ])
                    : response()->json(['error' => $responseLock['message'] ?? 'Unknown error'], 400);
            }
            return response()->json(['error' => $responseLock['message'] ?? 'Unknown error'], 400);
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    public function releaseSeat(Request $request)
    {
        $seat = $request->input("seat");
        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
        $client = new Client();
        $uniqueToken = Str::uuid();
        try {
            // Gọi API cho từng ghế
            $response = $client->post("{$this->route_url}/v2/agent/train/release_seat", [
                'headers' => [
                    'Authorization' => "Bearer $token",
                    'Content-Type' => 'application/x-www-form-urlencoded',
                    'cache-control' => 'no-cache',
                    'Postman-Token' => (string) $uniqueToken,
                ],
                'form_params' => [
                    'ticket_id' => (int) $seat['ticketId'],
                    'booking_code' => $seat['bookingCode'],
                    'train_id' => (int) $seat['trainId'],
                    'physical_train_id' => (int) $seat['physicalTrainId'],
                    'physical_carriage_id' => (int) $seat['physicalCarriageId'],
                    'physical_seat_id' => (int) $seat['physicalSeatId'],
                ],
            ]);

            $responseBody = json_decode($response->getBody(), true);
            return !empty($responseBody['message']) && $responseBody['message'] === "success"
                ? response()->json($responseBody['data'])
                : response()->json(['error' => $responseBody['message'] ?? 'Unknown error'], 400);
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    public function getDiscountSeat(Request $request)
    {
        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
        $uniqueToken = Str::uuid()->toString();
        $seats = $request->input("seat");

        // Nếu không có dữ liệu đầu vào, trả về mảng rỗng
        if (!isset($seats)) return [];

        // Nếu $seats không phải là mảng (chỉ là một phần tử đơn lẻ), biến nó thành mảng
        if (isset($seats['fullCode'])) {
            $seats = [$seats];
        }

        $discountTicketDetailList = [];
        foreach ($seats as $seat) {
            $discountTicketDetailList[] = [
                "seat_code" => (int)$seat['fullCode'], // Mã ghế đầy đủ
                "discount_departure_station" => (int)$seat['discountDepartureStation'], // Điểm khởi hành giảm giá
                "discount_arrival_station" => (int)$seat['discountArrivalStation'], // Điểm đến giảm giá
                "train_original_fare" => (int)$seat['fareSeat'], // Giá vé gốc
                "pickup_time" => $seat['pickupTime'], // Thời gian đón
                "seat_type" => $seat['seatType'], // Loại ghế
                "departure_station_code" => $seat['from'], // Ga khởi hành
                "arrival_station_code" => $seat['to'], // Ga đến
                "person_type" => (int)explode("-", $seat['type'])[0], // Loại khách hàng
                "train_number" => $seat['trainNumber'], // Số tàu
                "pickup_date" => $seat['pickupDate'], // Ngày đón
                "departure_date" => $seat['departureDate'], // Ngày khởi hành
                "ticket_id" => (int)$seat['ticketId'], // Mã vé
                "carriage_type_app" => $seat['carriageTypeApp'], // Loại toa tàu
                "carriage_name_app" => (int)$seat['carriageNameApp'], // Tên toa tàu
                "return_ticket_id" => 0, // Giá trị mặc định
                "is_return" => false // Giá trị mặc định
            ];
        }

        // Tạo cấu trúc $result
        $result = [
            "discount_ticket_detail_list" => $discountTicketDetailList, // Đưa discount ticket detail vào dạng mảng
            "booking_code" => $seats[0]['bookingCode'], // Mã booking từ phần tử đầu tiên của seat data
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
            // dd($response);

            return $responseData;
        } catch (\Exception $e) {
            return [
                'error' => "Error: " . $e
            ];
        }
    }

    public function updateBookingTrainStatus(Request $request)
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

        // Xử lý trạng thái Bỏ khoá chỗ ngồi trước 10 - Tàu k hỗ trợ huỷ vé onl => đến ga để huỷ
        if ($status == $statusConfig['cancel']) {
            $this->releaseBooking($orderCode);
            $booking = Booking::where('order_code', $orderCode)->first();
            if ($booking) {
                $data = $this->getInfoBookingsTrain($booking->booking_code);
                Mail::to($booking->customer_email)->send(new ExampleMailTrain($data));
            }
            return $this->updateSessionAndRespond($statusConfig['cancel'], 'Success', '/payment-result/' . $booking->order_code);
        }
        // Xử lý trạng thái chờ
        else if ($status == $statusConfig['pending']) {

            $booking = Booking::where(['order_code' => $orderCode])->first();
            if ($booking) {
                $booking->status = $statusConfig['pending'];
                $booking->save();
                $data = $this->getInfoBookingsTrain($booking->booking_code);
                Mail::to($booking->customer_email)->send(new ExampleMailTrain($data));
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
                        $data = $this->getInfoTrainBookings($booking->booking_code);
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
