<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\helpers;
use App\Mail\ExampleMail;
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
    private $use_profile_url;

    public function __construct()
    {
        $this->main_url = env('VXR_ACOUNT_SERVICE_URL_TEST');
        $this->route_url = env('VXR_ROUTE_URL_TEST');
        $this->use_profile_url = env('VXR_USER_PROFILE_URL_TEST');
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
        $seatMap = Helpers::cacheData("seat-map-bus-" . $tripCode, $token, $urlSeatMap, 60 * 10);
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
            $response = $client->post( $this->main_url.'/v3/booking/refund', [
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

            return $this->updateSessionAndRespond($statusConfig['cancel'], 'Success', '/payment-result');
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

            return $this->updateSessionAndRespond($statusConfig['pending'], 'Success', '/payment-result');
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

                        return $this->updateSessionAndRespond($statusConfig['paid'], 'Success', '/payment-result');
                    } else {
                        return $this->updateSessionAndRespond($statusConfig['reserve'], 'Success', '/payment-result');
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
        $response = $client->request('GET', 'https://uat-api.vexere.net/v3/booking', [
            'query' => ['code' => $booking_code],
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => "Bearer $token",
            ]
        ]);

        $data = json_decode($response->getBody(), true);
        return $data['data'];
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
                cm
            ], 500);
        }
        $seatMaps = [];
        // Toa tàu
        $seatInfo['carriages'] = json_decode($seatInfo['carriages'], true);
        // Vị trí đón trả, thời gian
        $seatInfo['segments'] = json_decode($seatInfo['segments'], true);
        // List ghế
        $seatInfo['seatList'] = json_decode($seatInfo['seatList'], true);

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
        // $data = array_merge(
        //     [
        //         'seatMaps' => $seatMaps,
        //     ],
        //     $seatInfo
        // );

        // dd($data);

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
        try {
            $data_booking = $request->all();
            dd($data_booking);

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
}
