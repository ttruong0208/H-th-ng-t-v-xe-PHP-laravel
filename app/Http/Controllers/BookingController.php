<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\helpers;
use App\Mail\CancelMail;
use App\Mail\ExampleMail;
use App\Mail\ExampleMailTrain;
use App\Models\Booking;
use App\Models\BookingTrain;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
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
        $this->main_url = env('VXR_MAIN_URL_PRO');
        $this->route_url = env('VXR_ROUTE_URL_PRO');
        $this->gom_url = env('VXR_GOM_URL_PRO');
        $this->client_id = env('VEXERE_CLIENT_ID');
        $this->client_secret = env('VEXERE_CLIENT_SECRET');
    }

    public function parseDateFrom($dateFrom)
    {
        if (is_string($dateFrom)) {
            $parts = explode(',', $dateFrom);
            if (count($parts) > 1) {
                $datePart = trim($parts[1]);
                return $datePart;
            }
        }
        return $dateFrom;
    }

    public function setDataSeat(Request $request)
    {
        if ($request->has('isRemove')) {
            $backUrl = session('backUrl');
            // Remove session
            session()->forget('backUrl');
            session()->forget('dataSeat');
            return response()->json([
                'success' => 'Data saved successfully',
                'backUrl' => $backUrl
            ], 200);
        }

        $data = json_decode($request->input('dataSeat'), true);
        $dateFrom = $data['date_from'];
        $dateTo = $data['date_to'];

        $dateFromFormatted = $this->parseDateFrom($dateFrom);
        $dateToFormatted = $this->parseDateFrom($dateTo);

        $dateFromFormatted = Carbon::createFromFormat('d/m/Y', $dateFromFormatted)->format('Y-m-d');
        $dateToFormatted = Carbon::createFromFormat('d/m/Y', $dateToFormatted)->format('Y-m-d');

        session([
            'dataSeat' => [
                'trip_code' => $data['trip_code'],
                'unchoosable' => $data['unchoosable'],
                'seat' => $data['seat'],
                'seatData' => json_decode($data['seatData'], true),
                'pickup' => $data['pickup'],
                'pickup_id' => $data['pickup_id'],
                'drop_off_info' => $data['drop_off_info'] ?? null,
                'drop_off_transfer_info' => $data['drop_off_transfer_info'] ?? null,
                'drop_off_point_id' => $data['drop_off_point_id'] ?? null,
                'arrive_transfer_id' => $data['arrive_transfer_id'] ?? null,
                'date_from' => $dateFromFormatted,
                'date_to' => $dateToFormatted,
                'bus_from' => $data['bus_from'],
                'bus_to' => $data['bus_to'],
                'bus_from_place' => $data['bus_from_place'],
                'bus_to_place' => $data['bus_to_place'],
            ],
            'backUrl' => $request->input('backUrl') ?? '',
        ]);
        return response()->json(['success' => 'Data saved successfully'], 200);
    }

    function getSelectedPointById(&$points, $id, $name = "")
    {
        foreach ($points as &$point) {
            if ($id != null && $point['id'] == $id) {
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
        $tripCode = [];
        if (!empty(session('dataSeat'))) {
            $dataSeat = session('dataSeat');
            $tripCode[] = $dataSeat['trip_code'];
        }
        if (isset($seatInfo['trip_code'])) {
            $tripCode[] = $seatInfo['trip_code'];
        }

        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
        if (!$token) {
            return response()->json([
                'error' => 'Failed to retrieve token',
            ], 500);
        }
        $sessionData = [];
        foreach ($tripCode as $index => $code) {
            $urlSeatMap = "{$this->main_url}/v3/trip/seat_map?trip_code={$code}";
            $seatMap = Helpers::getDataApi($token, $urlSeatMap);
            if ($seatMap) $companyImg = Helpers::cacheData("company_{$seatMap['company_id']}", $token, "{$this->main_url}/v3/company/{$seatMap['company_id']}/image", [], 3600 * 24);
            // Dữ liệu các điểm từ seatMap
            $pickup_points = $seatMap['pickup_points'] ?? [];
            $drop_points = $seatMap['drop_off_points_at_arrive'] ?? [];
            $transfer_points = $seatMap['transfer_points'] ?? [];
            $transfer_arrive_points = $seatMap['transfer_points_at_arrive'] ?? [];

            // Chọn đúng seatInfo dựa trên tripCode
            $currentSeatInfo = ($seatInfo['trip_code'] ?? null) === $code ? $seatInfo : session('dataSeat', []);
            $seatData = ($seatInfo['trip_code'] ?? null) === $code
                ? json_decode($request->input('seatData'), true) // Lấy từ input - 1 way
                : $dataSeat['seatData']; // Lấy từ session - 2 way
            // Xử lý điểm được chọn
            $selectedPickupPoint = $this->getSelectedPointById($pickup_points, $currentSeatInfo['pickup_id'] ?? null, $currentSeatInfo['pickup'] ?? null);
            $selectedTranferPoint = $this->getSelectedPointById($transfer_points, $currentSeatInfo['transfer_id'] ?? null, $currentSeatInfo['transfer'] ?? null);
            $selectedDropPoint = $this->getSelectedPointById($drop_points, $currentSeatInfo['drop_off_point_id'] ?? null, $currentSeatInfo['drop_off_info'] ?? null);
            $selectedTranferArrivePoint = $this->getSelectedPointById($transfer_arrive_points, $currentSeatInfo['arrive_transfer_id'] ?? null, $currentSeatInfo['drop_off_transfer_info'] ?? null);

            // Tinh fare nếu có surchare điểm đón
            $selectedPick = $selectedPickupPoint ?? $selectedTranferPoint;
            if ($selectedPick && $selectedPick['surcharge'] > 0) {
                $seatCount = count($seatData['seatList']);
                $surchargeTotal = 0;
                $selectedPick['surcharge_tiers'] = json_decode($selectedPick['surcharge_tiers'] ?? [], true);
                if (!empty($selectedPick['surcharge_tiers'])) {
                    foreach ($selectedPick['surcharge_tiers'] as $tier) {
                        $from = $tier['from'] ?? 0;
                        $to = $tier['to'] ?? null; // null nghĩa là không giới hạn trên
                        $surcharge = $tier['surcharge'] ?? 0;
                        $unit = $tier['unit'] ?? 'group';

                        // Kiểm tra xem số ghế có nằm trong khoảng này không
                        if ($seatCount > $from && ($to === null || $to == "" || $seatCount <= $to)) {
                            if ($unit === 'ticket') {
                                // Surcharge theo từng vé
                                $surchargeTotal += $surcharge * $seatCount;
                            } elseif ($unit === 'group') {
                                // Surcharge cố định cho nhóm
                                $surchargeTotal += $surcharge;
                            }
                        }
                    }
                }
                $seatData['totalSurPickup'] = $surchargeTotal;
                $seatData['surchargeTypePickup'] = $selectedPick['surcharge_type'];
                if ($selectedPick['surcharge_type'] != 1) $seatData['totalFare'] += $surchargeTotal;
            }
            // Tinh fare nếu có surchare điểm trả
            $selectedDrop = $selectedDropPoint ?? $selectedTranferArrivePoint;
            if ($selectedDrop && $selectedDrop['surcharge'] > 0) {
                $seatCount = count($seatData['seatList']);
                $surchargeTotal = 0;
                $selectedDrop['surcharge_tiers'] = json_decode($selectedDrop['surcharge_tiers'] ?? [], true);
                if (!empty($selectedDrop['surcharge_tiers'])) {
                    foreach ($selectedDrop['surcharge_tiers'] as $tier) {
                        $from = $tier['from'] ?? 0;
                        $to = $tier['to'] ?? null;
                        $surcharge = $tier['surcharge'] ?? 0;
                        $unit = $tier['unit'] ?? 'group';
                        if ($seatCount >= $from && ($to === null || $to == "" || $seatCount <= $to)) {
                            if ($unit === 'ticket') {
                                $surchargeTotal += $surcharge * $seatCount;
                            } elseif ($unit === 'group') {
                                $surchargeTotal += $surcharge;
                            }
                        }
                    }
                }
                $seatData['totalSurDrop'] = $surchargeTotal;
                $seatData['surchargeTypeDrop'] = $selectedDrop['surcharge_type'];
                if ($selectedDrop['surcharge_type'] != 1) $seatData['totalFare'] += $surchargeTotal;
            }

            // Lưu dữ liệu theo chuyến đi hoặc chuyến về
            $sessionData[$index === 0 ? 'outbound' : 'return'] = [
                'seatInfo' => $currentSeatInfo,
                'company' => $companyImg ?? [],
                'seatTicket' => $seatData,
                'seatMap' => $seatMap,
                'pickup_points' => $pickup_points,
                'transfer_points' => $transfer_points,
                'drop_points' => $drop_points,
                'selectedPickupPoint' => $selectedPickupPoint,
                'selectedDropPoint' => $selectedDropPoint,
                'selectedTranferArrivePoint' => $selectedTranferArrivePoint,
                'transfer_points_at_arrive' => $transfer_arrive_points,
                'selectedTranferPoint' => $selectedTranferPoint,
                'seatTemplateMap' => $seatMap['coach_seat_template'] ?? [],
            ];
        }
        // Lưu dữ liệu vào session
        session([
            'outbound' => $sessionData['outbound'] ?? null,
            'return' => $sessionData['return'] ?? null,
        ]);

        return view('payment.bookingconfirmation', [
            "seatInfo" => session('outbound')['seatInfo'],
            "seatTicket" => session('outbound')['seatTicket'],
            "company" => session('outbound')['company'],
            "seatMap" => session('outbound')['seatMap'],
            'pickup_points' => session('outbound')['pickup_points'],
            'transfer_points' => session('outbound')['transfer_points'],
            'drop_points' => session('outbound')['drop_points'],
            'transfer_points_at_arrive' => session('outbound')['transfer_points_at_arrive'],
            'selectedPickupPoint' => session('outbound')['selectedPickupPoint'],
            'selectedTranferPoint' => session('outbound')['selectedTranferPoint'],
            'selectedDropPoint' => session('outbound')['selectedDropPoint'],
            'selectedTranferArrivePoint' => session('outbound')['selectedTranferArrivePoint'],
            'seatTemplateMap' => session('outbound')['seatTemplateMap'],
            // 'dataTo' => json_encode(session('outbound')),
            // 'dataFrom' => json_encode(session('return')),

        ]);
    }

    public function store(Request $request)
    {

        $data_booking = $request->all();
        $outbound = session('outbound') ?? [];
        $return = session('return') ?? [];
        // dd($data_booking, $outbound, $return);

        // chuyến đi
        if (!isset($data_booking['pickup']) && isset($data_booking['transfer'])) {
            $outbound['selectedTranferPoint']['address'] = $data_booking['transfer'];
            $outbound['selectedTranferPoint']['areaDetail']['address'] = $data_booking['transfer'];
            $outbound['seatInfo']['transfer'] = $data_booking['transfer'];
        } else {
            $outbound['selectedPickupPoint']['address'] = $data_booking['pickup'];
            $outbound['selectedPickupPoint']['areaDetail']['address'] = $data_booking['pickup'];
            $outbound['seatInfo']['pickup'] = $data_booking['pickup'];
        }

        if (!isset($data_booking['drop_off_info']) && isset($data_booking['drop_off_transfer_info'])) {
            $outbound['selectedTranferArrivePoint']['address'] = $data_booking['drop_off_transfer_info'];
            $outbound['selectedTranferArrivePoint']['areaDetail']['address'] = $data_booking['drop_off_transfer_info'];
            $outbound['seatInfo']['drop_off_transfer_info'] = $data_booking['drop_off_transfer_info'];
        } else {
            $outbound['selectedDropoffPoint']['address'] = $data_booking['drop_off_info'];
            $outbound['selectedDropoffPoint']['areaDetail']['address'] = $data_booking['drop_off_info'];
            $outbound['seatInfo']['drop_off_info'] = $data_booking['drop_off_info'];
        }
        // chuuyến về
        if (!isset($return)) {
            if (!isset($data_booking['return_pickup']) && isset($data_booking['return_transfer'])) {
                $return['selectedTranferPoint']['address'] = $data_booking['return_transfer'];
                $return['selectedTranferPoint']['areaDetail']['address'] = $data_booking['return_transfer'];
                $return['seatInfo']['transfer'] = $data_booking['return_transfer'];
            } else {
                $return['selectedPickupPoint']['address'] = $data_booking['return_pickup'];
                $return['selectedPickupPoint']['areaDetail']['address'] = $data_booking['return_pickup'];
                $return['seatInfo']['pickup'] = $data_booking['return_pickup'];
            }

            if (!isset($data_booking['return_drop_off_info']) && isset($data_booking['return_drop_off_transfer_info'])) {
                $return['selectedTranferArrivePoint']['address'] = $data_booking['return_drop_off_transfer_info'];
                $return['selectedTranferArrivePoint']['areaDetail']['address'] = $data_booking['return_drop_off_transfer_info'];
                $return['seatInfo']['drop_off_transfer_info'] = $data_booking['return_drop_off_transfer_info'];
            } else {
                $return['selectedDropoffPoint']['address'] = $data_booking['return_drop_off_info'];
                $return['selectedDropoffPoint']['areaDetail']['address'] = $data_booking['return_drop_off_info'];
                $return['seatInfo']['drop_off_info'] = $data_booking['return_drop_off_info'];
            }
        }

        $data_booking['dataTo'] = json_encode($outbound);
        $data_booking['dataFrom'] = json_encode($return);

        $order_code  = 'HD' . substr(time(), -4) . substr(str_shuffle('0123456789'), 0, 4);
        try {
            // Post api
            $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
            $uniqueToken = Str::uuid();
            $client = new Client();
            $order_price =  $outbound['seatTicket']['totalFare'];
            if (session()->has('dataSeat')) {
                $order_price += $return['seatTicket']['totalFare'];
                $apiData[] = array_merge(
                    [
                        "trip_code"         => $outbound['seatInfo']['trip_code'],
                        'customer_phone'    => $request->customer_phone,
                        'customer_name'     => $request->customer_name,
                        'customer_email'    => $request->customer_email,
                        "seats"             => $outbound['seatInfo']['seat']
                    ],
                    isset($outbound['seatInfo']['pickup'])
                        ? [
                            'pickup' => $outbound['seatInfo']['pickup'],
                            'pickup_id' => $outbound['seatInfo']['pickup_id']
                        ]
                        : [
                            'transfer' => $outbound['seatInfo']['transfer'],
                            'transfer_id' => $outbound['seatInfo']['transfer_id']
                        ],
                    isset($outbound['seatInfo']['drop_off_info'])
                        ? [
                            'drop_off_info' => $outbound['seatInfo']['drop_off_info'],
                            'drop_off_point_id' => $outbound['seatInfo']['drop_off_point_id']
                        ]
                        : [
                            'drop_off_transfer_info' => $outbound['seatInfo']['drop_off_transfer_info'],
                            'arrive_transfer_id' => $outbound['seatInfo']['arrive_transfer_id'] ?? null
                        ]
                );
                $apiData[] = array_merge(
                    [
                        "trip_code"         => $return['seatInfo']['trip_code'],
                        'customer_phone'    => $request->customer_phone,
                        'customer_name'     => $request->customer_name,
                        'customer_email'    => $request->customer_email,
                        "seats"             => $return['seatInfo']['seat']
                    ],
                    isset($return['seatInfo']['pickup'])
                        ? [
                            'pickup'        => $return['seatInfo']['pickup'],
                            'pickup_id'     => $return['seatInfo']['pickup_id']
                        ]
                        : [
                            'transfer'      => $return['seatInfo']['transfer'],
                            'transfer_id'   => $return['seatInfo']['transfer_id']
                        ],
                    isset($return['seatInfo']['drop_off_info'])
                        ? [
                            'drop_off_info'     => $return['seatInfo']['drop_off_info'],
                            'drop_off_point_id' => $return['seatInfo']['drop_off_point_id']
                        ]
                        : [
                            'drop_off_transfer_info' => $return['seatInfo']['drop_off_transfer_info'],
                            'arrive_transfer_id'     => $return['seatInfo']['arrive_transfer_id'] ?? null
                        ]
                );
            } else {
                $apiData[] = array_merge(
                    [
                        "trip_code"         => $outbound['seatInfo']['trip_code'],
                        'customer_phone'    => $request->customer_phone,
                        'customer_name'     => $request->customer_name,
                        'customer_email'    => $request->customer_email,
                        "seats"             => $outbound['seatInfo']['seat']
                    ],
                    isset($outbound['seatInfo']['pickup'])
                        ? [
                            'pickup'        => $outbound['seatInfo']['pickup'],
                            'pickup_id'     => $outbound['seatInfo']['pickup_id']
                        ]
                        : [
                            'transfer'      => $outbound['seatInfo']['transfer'],
                            'transfer_id'   => $outbound['seatInfo']['transfer_id']
                        ],
                    isset($outbound['seatInfo']['drop_off_info'])
                        ? [
                            'drop_off_info'     => $outbound['seatInfo']['drop_off_info'],
                            'drop_off_point_id' => $outbound['seatInfo']['drop_off_point_id']
                        ]
                        : [
                            'drop_off_transfer_info' => $outbound['seatInfo']['drop_off_transfer_info'],
                            'arrive_transfer_id'    => $outbound['seatInfo']['arrive_transfer_id'] ?? null
                        ]
                );
            }
            $response = $client->post($this->main_url . '/v3/booking/reserve', [
                'headers' => [
                    'Postman-Token' => (string) $uniqueToken,
                    'cache-control' => 'no-cache',
                    'Authorization' => 'Bearer ' .  $token,
                    'Content-Type' => 'application/json',
                ],
                'body' => json_encode($apiData),
            ]);
            $responseBody = json_decode($response->getBody(), true);
            // dd($responseBody);
            if (!empty(session('dataSeat'))) {
                $data = [
                    [
                        // lưu vé đi
                        'order_code'            => $order_code,
                        'trip_code'             => $outbound['seatInfo']['trip_code'],
                        'user_id'               => Auth::user() ? Auth::id() : null,
                        'customer_phone'        => $request->customer_phone,
                        'customer_name'         => $request->customer_name,
                        'customer_email'        => $request->customer_email,
                        'seats'                 => $outbound['seatInfo']['seat'],
                        'code'                  => $responseBody['data'][0]['code'] ?? '',
                        'booking_code'          => $responseBody['data'][0]['booking_code'] ?? '',
                        'tickets'               => implode(',', $responseBody['data'][0]['tickets'] ?? []),
                        'price'                 => $outbound['seatTicket']['totalFare'],
                        'surcharge_pickup'      => $outbound['seatTicket']['totalSurPickup'] ?? 0,
                        'surcharge_type_pickup' => $outbound['seatTicket']['surchargeTypePickup'] ?? 0,
                        'surcharge_drop'        => $outbound['seatTicket']['totalSurDrop'] ?? 0,
                        'surcharge_type_drop'   => $outbound['seatTicket']['surchargeTypeDrop'] ?? 0,
                        'pickup_id'             => $outbound['seatInfo']['pickup_id'] ?? $request->transfer_id,
                        'pickup_info'           => $outbound['seatInfo']['pickup'] ?? $request->transfer,
                        'drop_off_info'         => $outbound['seatInfo']['drop_off_info'] ??  $request->drop_off_transfer_info,
                        'drop_off_id'           => $outbound['seatInfo']['drop_off_point_id'] ?? $request->arrive_transfer_id,
                        'status'                => config('apps.common.status_booking.reserve'),
                        'type'                  => config('apps.common.type_booking.one_way'),
                        'expires_at'            => now()->addMinutes(10),
                    ],
                    [
                        // lưu vé về
                        'order_code'            => $order_code,
                        'trip_code'             => $return['seatInfo']['trip_code'],
                        'user_id'               => Auth::user() ? Auth::id() : null,
                        'customer_phone'        => $request->customer_phone,
                        'customer_name'         => $request->customer_name,
                        'customer_email'        => $request->customer_email,
                        'seats'                 => $return['seatInfo']['seat'],
                        'code'                  => $responseBody['data'][1]['code'],
                        'booking_code'          => $responseBody['data'][1]['booking_code'],
                        'tickets'               => implode(',', $responseBody['data'][1]['tickets']),
                        'price'                 => $return['seatTicket']['totalFare'],
                        'surcharge_pickup'      => $return['seatTicket']['totalSurPickup'] ?? 0,
                        'surcharge_type_pickup' => $return['seatTicket']['surchargeTypePickup'] ?? 0,
                        'surcharge_drop'        => $return['seatTicket']['totalSurDrop'] ?? 0,
                        'surcharge_type_drop'   => $return['seatTicket']['surchargeTypeDrop'] ?? 0,
                        'pickup_id'             => $return['seatInfo']['pickup_id'] ?? $request->return_transfer_id,
                        'pickup_info'           => $return['seatInfo']['pickup'] ?? $request->return_transfer,
                        'drop_off_info'         => $return['seatInfo']['drop_off_info'] ?? $request->return_drop_off_transfer_info,
                        'drop_off_id'           => $return['seatInfo']['drop_off_point_id'] ??  $request->return_arrive_transfer_id,
                        'status'                => config('apps.common.status_booking.reserve'),
                        'type'                  => config('apps.common.type_booking.two_way'),
                        'expires_at'            => now()->addMinutes(10),
                    ]
                ];
                Booking::createMany($data);
            } else {
                Booking::create(
                    [
                        // lưu một chiều
                        'order_code'            => $order_code,
                        'trip_code'             => $outbound['seatInfo']['trip_code'],
                        'user_id'               => Auth::user() ? Auth::id() : null,
                        'customer_phone'        => $request->customer_phone,
                        'customer_name'         => $request->customer_name,
                        'customer_email'        => $request->customer_email,
                        'seats'                 => $outbound['seatInfo']['seat'],
                        'code'                  => $responseBody['data']['code'] ?? '',
                        'booking_code'          => $responseBody['data']['booking_code'] ?? '',
                        'tickets'               => implode(',', $responseBody['data']['tickets'] ?? []),
                        'price'                 => $outbound['seatTicket']['totalFare'],
                        'surcharge_pickup'      => $outbound['seatTicket']['totalSurPickup'] ?? 0,
                        'surcharge_type_pickup' => $outbound['seatTicket']['surchargeTypePickup'] ?? 0,
                        'surcharge_drop'        => $outbound['seatTicket']['totalSurDrop'] ?? 0,
                        'surcharge_type_drop'   => $outbound['seatTicket']['surchargeTypeDrop'] ?? 0,
                        'pickup_id'             => $outbound['seatInfo']['pickup_id'] ?? $request->transfer_id,
                        'pickup_info'           => $outbound['seatInfo']['pickup'] ?? $request->transfer,
                        'drop_off_info'         => $outbound['seatInfo']['drop_off_info'] ??  $request->drop_off_transfer_info,
                        'drop_off_id'           => $outbound['seatInfo']['drop_off_point_id'] ?? $request->arrive_transfer_id,
                        'status'                => config('apps.common.status_booking.reserve'),
                        'type'                  => config('apps.common.type_booking.bus'),
                        'expires_at'            => now()->addMinutes(10),
                    ]
                );
            }

            // Đặt thời gian tồn tại của session là 10 phút
            $expirationTime = now()->addMinutes(10);
            session([
                'order_code' => $order_code,
                'order_price' => $order_price,
                'info_booking' => $data_booking,
                'expires_at' => $expirationTime,
                // 'data_booking' => $data_booking['data'],
            ]);

            //gửi tin nhắn zalo
            //             $arrayNumber = ['0795633204'];
            //             foreach ($arrayNumber as $phoneNumber) {
            //                 $this->sendMessageZalo($phoneNumber, 'Kính gửi Bộ phận Chăm sóc Khách hàng,
            // Chúng tôi xin thông báo vừa có một đơn đặt vé xe mới từ khách hàng. Dưới đây là thông tin chi tiết:

            // Họ và tên khách hàng: ' . $request->customer_name . '
            // Số điện thoại liên hệ: ' . $request->customer_phone . '
            // Email khách hàng: ' . $request->customer_email . '
            // Tuyến đường: [' . ($outbound['seatInfo']['pickup'] ?? $request->transfer) . '] → [' . ($outbound['seatInfo']['drop_off_info'] ??  $request->drop_off_transfer_info) . ']
            // Thời gian khởi hành: ' . ($outbound['selectedPickupPoint']['real_time'] ?? '') . '
            // Số tiền: ' . formatCurrency($outbound['seatTicket']['totalFare']) . '
            // Mã vé: ' . $order_code . '
            // Trạng thái đơn hàng: Chờ xác nhận
            // Yêu cầu thực hiện:

            // Kiểm tra và xác nhận thông tin đặt vé với khách hàng nếu cần.
            // Đảm bảo khách hàng được hỗ trợ đầy đủ trong trường hợp có yêu cầu.
            // Cập nhật trạng thái vé lên hệ thống sau khi hoàn tất xác nhận.
            // Nếu có bất kỳ vấn đề nào phát sinh, vui lòng báo cáo lại để xử lý kịp thời.

            // Trân trọng,');
            //             }
            return redirect()->route('payment');
        } catch (RequestException $e) {
            return redirect()->route('home')->with('error', 'Đã xảy ra lỗi, vui lòng thử lại sau.');
        }
    }

    public function sendMessageZalo($phoneNumber, $message)
    {
        // Dữ liệu cần gửi
        $data = [
            "api_key" => "14bab8d47-e92b-459e-86ff-35edadae1ebf",
            "phone" => $phoneNumber,
            "message" => $message,
        ];

        try {
            // Gửi yêu cầu POST tới API
            $response = Http::withHeaders([
                'X-CSRF-TOKEN' => csrf_token(), // Nếu cần CSRF token
            ])->post('https://auto.sanwp.com/public-api/zalo/ZaloSendMessageToPhone', $data);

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

    public function getMechanismRefund($order_code)
    {
        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
        $bookings = Booking::where('order_code', $order_code)->where('status', 4)->get();

        if (count($bookings) == 0) {
            return response()->json([
                'error' => 'No bookings found',
            ], 404);
        }

        if ($token == null) {
            return response()->json([
                'error' => 'Failed to retrieve token',
            ], 500);
        }

        try {
            $client = new Client();
            $responses = [];
            foreach ($bookings as $booking) {
                $response = $client->get($this->main_url . '/v3/booking/refund?code=' . $booking->booking_code, [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $token,
                    ],
                ]);
                $responseData = json_decode($response->getBody()->getContents(), true);
                $responses[] = $responseData['data'];
            }

            return response()->json([
                'policy' => $responses ?? 'Không có chính sách hoàn tiền nào được tìm thấy.',
                'info' => $bookings,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to fetch refund policy',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function postMechanismRefund($order_code, Request $request)
    {
        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
        $ticket_code = $request->ticket_code;
        $booking = Booking::where('order_code', $order_code)
            ->where('ticket_code', $ticket_code)
            ->first();

        if (!$booking) {
            return response()->json([
                'error' => 'No booking found',
            ], 404);
        }

        if ($token == null) {
            return response()->json([
                'error' => 'Failed to retrieve token',
            ], 500);
        }

        try {
            $client = new Client();
            $response = $client->post($this->main_url . '/v3/booking/refund', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Content-Type' => 'application/x-www-form-urlencoded'
                ],
                'form_params' => [
                    'code' => $ticket_code
                ]
            ]);

            $responseData = json_decode($response->getBody()->getContents(), true);

            if (isset($responseData['data'])) {
                $booking->update(['status' => config('apps.common.status_booking.cancel')]);
                Mail::to($booking->customer_email)->send(new CancelMail($booking));

                $totalBookings = Booking::where('order_code', $order_code)
                    ->where('status', 4)
                    ->count();

                $responseData = $responseData['data'];
                $result = [
                    'success' => true,
                    'count' => max(0, $totalBookings),
                    'data' => [
                        'booking_code' => $booking->ticket_code,
                        'cancel_fee' => $responseData['cancel_fee'],
                        'refund_amount' => $responseData['refund'],
                        'transaction_id' => $responseData['vxr_transaction_id']
                    ]
                ];

                if ($totalBookings == 1) {
                    $booking = Booking::where('order_code', $order_code)
                        ->where('status', 4)
                        ->first();

                    $refundResponse = $client->get("{$this->main_url}/v3/booking/refund", [
                        'query' => ['code' => $booking->booking_code],
                        'headers' => ['Authorization' => "Bearer {$token}"]
                    ]);

                    $refundData = json_decode($refundResponse->getBody(), true);
                    $result['count'] = $refundData['data']['cancelable'] ?? false ? 1 : 0;
                }

                return response()->json($result);
            }

            return response()->json([
                'error' => 'Invalid response data'
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to process refund request',
                'message' => $e->getMessage()
            ], 500);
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
            $bookings = Booking::where('order_code', $order_code)->get();
            if ($bookings->isEmpty()) return ['message' => 'No bookings found.'];

            $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
            $client = new Client();

            return $bookings->map(function ($booking) use ($token, $client) {
                $booking->update(['status' => config('apps.common.status_booking.cancel')]);

                $response = $client->post($this->main_url . '/v3/booking/refund', [
                    'headers' => [
                        'Postman-Token' => (string) Str::uuid(),
                        'cache-control' => 'no-cache',
                        'Authorization' => 'Bearer ' . $token,
                        'Content-Type' => 'application/x-www-form-urlencoded',
                    ],
                    'form_params' => ['code' => $booking->code],
                ]);

                return [
                    'booking_id' => $booking->id,
                    'response' => json_decode($response->getBody(), true),
                ];
            });
        } catch (\Throwable $th) {
            Log::error("Cancel booking failed: {$th->getMessage()}");
            return ['error' => 'An error occurred during cancellation.'];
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

            $bookings = Booking::where('order_code', $orderCode)->get();
            if ($bookings->isEmpty()) {
                return $this->updateSessionAndRespond($statusConfig['cancel'], 'No bookings found', '/payment-result');
            }

            foreach ($bookings as $kye => $booking) {
                $data = $this->getInfoBookings($booking->booking_code);
                $fare = array_map(fn($seat) => $seat['fare'], $data[0]['ticket']['detail_info']);
                $mailData = [
                    'booking_id'    => $data[0]['booking_id'],
                    'description'   => $data[0]['description'],
                    'from' => (!empty($data[0]['drop_off_info']) && $data[0]['drop_off_info'] !== "")
                        ? $data[0]['from']
                        : $data[0]['drop_off_transfer_info'],
                    'to'            => $data[0]['to'],
                    'seats'         => $data[0]['seats'],
                    'fare'          =>  $fare,
                    'amount_booking' => $data[0]['amount_booking'],
                    'pickup_time'   => $data[0]['pickup_time'],
                    'status'        => $data[0]['status'],
                    'status_type'   => ($kye == 0) ? 'ĐI' : 'VỀ',
                    'email'         => $data[0]['customer']['email'],
                    'name'          => $data[0]['customer']['name'],
                    'phone'         => $data[0]['customer']['phone'],
                ];
                //  dd($data ,$mailData);
                Mail::to($booking->customer_email)->send(new ExampleMail($mailData));
            }

            return $this->updateSessionAndRespond(
                $statusConfig['cancel'],
                'Success',
                '/payment-result/' . $orderCode
            );
        }

        // Xử lý trạng thái chờ
        else if ($status == $statusConfig['pending']) {
            $booking = Booking::where('order_code', $orderCode)->update([
                'status' => $statusConfig['pending']
            ]);

            $bookings = Booking::where('order_code', $orderCode)->get();
            if ($bookings->isEmpty()) {
                return $this->updateSessionAndRespond($statusConfig['cancel'], 'No bookings found', '/payment-result');
            }
            foreach ($bookings as $kye => $booking) {
                $data = $this->getInfoBookings($booking->booking_code);
                $fare = array_map(fn($seat) => $seat['fare'], $data[0]['ticket']['detail_info']);
                $mailData = [
                    'booking_id'     => $data[0]['booking_id'],
                    'description'    => $data[0]['description'],
                    'from'           => (!empty($data[0]['drop_off_info']) && $data[0]['drop_off_info'] !== "")
                        ? $data[0]['from']
                        : $data[0]['drop_off_transfer_info'],
                    'to'             => $data[0]['to'],
                    'seats'          => $data[0]['seats'],
                    'fare'           =>  $fare,
                    'amount_booking' => $data[0]['amount_booking'],
                    'pickup_time'    => $data[0]['pickup_time'],
                    'status'         => $data[0]['status'],
                    'status_type'    => ($kye == 0) ? 'ĐI' : 'VỀ',
                    'email'          => $data[0]['customer']['email'],
                    'name'           => $data[0]['customer']['name'],
                    'phone'          => $data[0]['customer']['phone'],
                ];
                //  dd($data ,$mailData);
                Mail::to($booking->customer_email)->send(new ExampleMail($mailData));
            }

            return $this->updateSessionAndRespond($statusConfig['pending'], 'Success', '/payment-result/' . $orderCode);
        }
        // Xử lý trạng thái giữ chỗ
        else if ($response->successful() && $status == $statusConfig['reserve']) {
            $result = array_reduce($response->json()['data'], function ($carry, $item) use ($check_memo, $check_type, $check_date) {
                return ($item['memo'] == $check_memo && $item['type'] == $check_type && $item['date'] == $check_date) ? $item : $carry;
            });

            if ($result != null) {
                $amount = intval(str_replace([',', '+'], '', $result['money']));
                $records = DB::table('booking')
                    ->where('order_code', $orderCode)
                    ->selectRaw('SUM(price) as total_price, GROUP_CONCAT(id) as ids, COUNT(id) as count_ids')
                    ->groupBy('order_code')
                    ->havingRaw('(CAST(total_price AS UNSIGNED) = ? AND count_ids > 1) OR (count_ids = 1 AND CAST(total_price AS UNSIGNED) = ?)', [$amount, $amount])
                    ->get();
                // Nếu tìm thấy các bản ghi thỏa mãn
                if ($records->isNotEmpty()) {
                    foreach ($records as $record) {
                        $ids = explode(',', $record->ids);
                        $bookings = Booking::whereIn('id', $ids)->get();
                        // Xử lý từng trường hợp
                        foreach ($bookings as $kye => $booking) {
                            // Gọi API, cập nhật trạng thái và gửi email
                            $paymentBooking = $this->paymentBooking($booking->booking_code);
                            $status = $paymentBooking ? $statusConfig['paid'] : $statusConfig['reserve'];

                            $booking->update([
                                'ticket_code' => $paymentBooking['ticket_code'],
                                'vxr_transaction_id' => $paymentBooking['vxr_transaction_id'],
                                'status' => $status,
                            ]);

                            if ($status === $statusConfig['paid']) {
                                $data = $this->getInfoBookings($booking->booking_code);
                                $fare = array_map(fn($seat) => $seat['fare'], $data[0]['ticket']['detail_info']);
                                $mailData = [
                                    'booking_id'     => $data[0]['booking_id'],
                                    'description'    => $data[0]['description'],
                                    'from'           => (!empty($data[0]['drop_off_info']) && $data[0]['drop_off_info'] !== "")
                                        ? $data[0]['from']
                                        : $data[0]['drop_off_transfer_info'],
                                    'to'             => $data[0]['to'],
                                    'seats'          => $data[0]['seats'],
                                    'fare'           =>  $fare,
                                    'amount_booking' => $data[0]['amount_booking'],
                                    'pickup_time'    => $data[0]['pickup_time'],
                                    'status'         => $data[0]['status'],
                                    'status_type'    => ($kye == 0) ? 'ĐI' : 'VỀ',
                                    'email'          => $data[0]['customer']['email'],
                                    'name'           => $data[0]['customer']['name'],
                                    'phone'          => $data[0]['customer']['phone'],
                                ];
                                //  dd($data ,$mailData);
                                Mail::to($booking->customer_email)->send(new ExampleMail($mailData));
                            }
                        }

                        return $this->updateSessionAndRespond($status, 'Success', '/payment-result/' . $orderCode);
                    }
                } else {
                    // Không tìm thấy bản ghi nào thỏa mãn
                    return $this->updateSessionAndRespond($statusConfig['reserve'], 'Không tìm thấy Booking', '', 400);
                }
            } else {
                return $this->jsonResponse(400, 'Không tìm thấy Booking trong api');
            }
        } 
        // Xử lý trạng thái đã thanh toán
        else if ($response->successful() && $status == $statusConfig['paid']) {
            $this->paymentBooking($orderCode);
            $booking = Booking::where('order_code', $orderCode)->update([
                'status' => $statusConfig['paid']
            ]);
            $bookings = Booking::where('order_code', $orderCode)->get();
            if ($bookings->isEmpty()) {
                return $this->updateSessionAndRespond($statusConfig['cancel'], 'No bookings found', '/payment-result');
            }
            foreach ($bookings as $kye => $booking) {
                $data = $this->getInfoBookings($booking->booking_code);
                $fare = array_map(fn($seat) => $seat['fare'], $data[0]['ticket']['detail_info']);
                $mailData = [
                    'booking_id'     => $data[0]['booking_id'],
                    'description'    => $data[0]['description'],
                    'from'           => (!empty($data[0]['drop_off_info']) && $data[0]['drop_off_info'] !== "")
                        ? $data[0]['from']
                        : $data[0]['drop_off_transfer_info'],
                    'to'             => $data[0]['to'],
                    'seats'          => $data[0]['seats'],
                    'fare'           =>  $fare,
                    'amount_booking' => $data[0]['amount_booking'],
                    'pickup_time'    => $data[0]['pickup_time'],
                    'status'         => $data[0]['status'],
                    'status_type'    => ($kye == 0) ? 'ĐI' : 'VỀ',
                    'email'          => $data[0]['customer']['email'],
                    'name'           => $data[0]['customer']['name'],
                    'phone'          => $data[0]['customer']['phone'],
                ];
                Mail::to($booking->customer_email)->send(new ExampleMail($mailData));
            }
            return $this->updateSessionAndRespond($statusConfig['paid'], 'Success', '/payment-result/' . $orderCode);
        } else {
            return $this->jsonResponse(400, 'Api error');
        }
    }

    private function updateSessionAndRespond($status, $message, $url, $code = 200)
    {
        session()->forget('dataSeat');
        session()->forget('return');
        session()->forget('outbound');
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
                return $response['response']['ticket_id'] ?? null;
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

        $booking = BookingTrain::create([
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
            'pickup_date'       => $request->pickup_date,
            'route_name'        => $data_booking['name'],
            'drop_off_id'       => $data_booking['passengers'][0]['train_ticket']['from'] ?? "",
            'passengers'        => json_encode($data_booking['passengers']),
            'status'            => config('apps.common.status_booking.reserve'),
            'expires_at'        => now()->addMinutes(10),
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
            $booking = BookingTrain::where(['order_code' => $order_code])->first();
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
            return isset($responseData['data']) ? reset($responseData['data']['discount_list_calculation']) : 0;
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
            $booking = BookingTrain::where('order_code', $orderCode)->first();
            // if ($booking) {
            //     $data = $this->getInfoBookingsTrain($booking->booking_code);
            //     Mail::to($booking->customer_email)->send(new ExampleMailTrain($data));
            // }
            return $this->updateSessionAndRespond($statusConfig['cancel'], 'Success', '/payment-result/' . $booking->order_code);
        }
        // Xử lý trạng thái chờ
        else if ($status == $statusConfig['pending']) {

            $booking = BookingTrain::where(['order_code' => $orderCode])->first();
            if ($booking) {
                $booking->status = $statusConfig['pending'];
                $booking->save();
                // $data = $this->getInfoBookingsTrain($booking->booking_code);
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
                $booking = BookingTrain::where(['order_code' => $orderCode, 'price' => $amount])->first();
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
