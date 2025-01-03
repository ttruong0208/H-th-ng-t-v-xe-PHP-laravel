<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Helpers\helpers;
use App\Models\Banner;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\BlogPostModel;
use App\Models\Slider;
use Carbon\Carbon;

class RouteController extends Controller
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

    public function index()
    {
        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);

        if (!$token) {
            return response()->json([
                'error' => 'Failed to retrieve token',
            ], 500);
        }

        if (session()->has('dataSeat')) {
            session()->forget('backUrl');
            session()->forget('dataSeat');
        };

        $all_area = $this->getAllRoute($token);

        $postTypes = BlogPostModel::distinct()->pluck('type');

        // Lấy tất cả các bài viết đã xuất bản và phân trang
        $allPosts = BlogPostModel::where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->where('type', '!=', 'relatedContent')
            ->paginate(10);

        $typeMapping = [
            'blog' => 'Thông tin mới',
            'news' => 'Tin tức',
            'incentives' => 'Ưu đãi nổi bật',
            'vexeretip' => 'Vexere Tip',
            'relatedContent' => 'Nội dung liên quan',
        ];

        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 10; // Số lượng mục mỗi trang
        $currentItems = $allPosts->forPage($currentPage, $perPage);
        $paginator = new LengthAwarePaginator($currentItems, $allPosts->total(), $perPage, $currentPage, [
            'path' => LengthAwarePaginator::resolveCurrentPath(),
        ]);

        $banner_current = Banner::where('slide_name', config('apps.common.type_image.banner'))->first();

        return view('index', [
            "list_areas" => $all_area['bus'],
            "list_areas_train" => $all_area['train']['train_stations_list'] ?? [],
            "person_type_list" => $all_area['train']['person_type_list'] ?? [],
            'allPosts' => $paginator,
            'typeMapping' => $typeMapping,
            'postTypes' => $postTypes,
            'banner_current' => $banner_current,
        ]);
    }

    private function getAllRoute($token, $key = "all", $time = 60 * 60 * 24 * 60)
    {
        $areas = [];
        switch ($key) {
            case 'bus':
                $cacheKeyBus = 'areas_bus';
                $areas = collect(Helpers::cacheData($cacheKeyBus, $token, $this->main_url . '/v3/area/city_district', [], $time, false, true));
                break;

            case 'train':
                $cacheKeyTrain = 'areas_train';
                $areas = collect(Helpers::cacheData($cacheKeyTrain, $token, $this->route_url . '/v2/agent/train/get_config', [], $time, false, true));
                break;

            case "all":
                $cacheKeyBus = 'areas_bus';
                $cacheKeyTrain = 'areas_train';
                $areasBus = collect(Helpers::cacheData($cacheKeyBus, $token, $this->main_url . '/v3/area/city_district', [], $time, false, true));
                $areasTrain = collect(Helpers::cacheData($cacheKeyTrain, $token, $this->route_url . '/v2/agent/train/get_config', [], $time, false, true));
                $areas = [
                    'bus' => $areasBus,
                    'train' => $areasTrain,
                ];
                break;
        }
        return $areas;
    }
    // Search default routes
    public function busRouteSearch(Request $request)
    {
        $busTo = $request->query('bus_to') ? (int)($request->query('bus_to')) : "29";
        $busFrom = $request->query('bus_from') ? (int)$request->query('bus_from') : "24 ";
        $dateTo = $request->query('date_to') ? formatDate($request->query('date_to')) : Carbon::today()->format('Y-m-d');
        $dateFrom = $request->query('date_from') ? formatDate($request->query('date_from')) : "";
        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);

        if (!$token) {
            return response()->json([
                'error' => 'Failed to retrieve token',
            ], 500);
        }

        $all_area = $this->getAllRoute($token);
        // Lấy thông tin từ params
        $params = (object)([
            'busFrom' => (object)$all_area['bus']->where('id', (int)$busFrom)->first(),
            'busTo' => (object)$all_area['bus']->where('id', (int)$busTo)->first(),
            'dateTo' => $dateTo,
            'dateFrom' => $dateFrom,
        ]);

        $this->checkSessionData();
        return view("bus.bus_search", [
            "fromtoPlace" => $request->query('q', null) ?? "",
            "list_routes" => $list_routes ?? [],
            "list_areas" => $all_area['bus'] ?? [],
            "list_areas_train" => $all_area['train']['train_stations_list'] ?? [],
            "person_type_list" => $all_area['train']['person_type_list'] ?? [],
            "params" => $params ?? [],
            'currentPage' => $res_routes['page'] ?? 1,
            'pageSize' => $res_routes['page_size'] ?? 0,
            'total' => $res_routes['total'] ?? 0,
            'totalPages' => $res_routes['total_pages'] ?? 0,
            "list_areass" => $all_area['bus'] ?? [],
        ]);
    }

    //  kiểm tra session hết hạn
    public function checkSessionData()
    {
        // dd(session()->all());
        $expiresAt = session('expires_at');
        if ($expiresAt && Carbon::parse($expiresAt)->lt(now())) {
            session()->forget(['info_booking', 'expires_at', 'order_code', 'order_price']);
            return response()->json(['message' => 'Phiên làm việc đã hết hạn']);
        }
        return response()->json(['data' => session('data')]);
    }


    public function busInfo($companyId, $type, Request $request)
    {
        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
        if ($companyId === null || $type === null) {
            return response()->json(['error' => 'Missing required parameters.'], 400);
        }

        if (!$token) {
            return response()->json([
                'error' => 'Failed to retrieve token',
            ], 500);
        }

        if ($type === "reviews") {
            $url = $this->use_profile_url . "/company/" . $companyId . '/reviews?';
            $urlRPoint = $this->use_profile_url . "/company/" . $companyId;
            $queryParams = [
                'per_page' => $request->query('per_page') ?? null,
                'page' => $request->query('page') ?? 1,
                'rating[min]' => $request->query('rating_min') ?? null,
                'rating[max]' => $request->query('rating_max') ?? null,
            ];

            // Thêm các tham số vào URL nếu chúng tồn tại
            foreach ($queryParams as $key => $value) {
                if ($value !== null) {
                    $url .= '&' . $key . '=' . $value;
                }
            }
            $reviewPoint = Helpers::getDataApi($token, $urlRPoint);
            $reviews = Helpers::getDataApi($token, $url);

            if (isset($reviews)) {
                $reviewByType = [
                    "1" => [],
                    "2" => [],
                    "3" => [],
                    "4" => [],
                    "5" => [],
                    "detail_review" => [],
                    "image_review_count" => []
                ];

                foreach ($reviews['items'] as $item) {
                    if (isset($item['rating']) && in_array($item['rating'], [1, 2, 3, 4, 5])) {
                        $reviewByType[(string)$item['rating']][] = $item;
                    }
                    if (isset($item['detail_review']) && $item['detail_review']) {
                        $reviewByType['detail_review'][] = $item;
                    }
                    if (isset($item['image_review_count']) && $item['image_review_count'] > 0) {
                        $reviewByType['image_review'][] = $item;
                    }
                }
            }

            return response()->json([
                "message" => "success",
                'type' => $type,
                'dataHTML' => view('bus._bus_reviewTab', compact('companyId', 'queryParams', 'reviews', 'reviewPoint', 'reviewByType'))->render(),
            ]);
        }

        return response()->json([
            "message" => "No type",
            'data' => "",
        ]);
    }

    function busCancellationPolicy($tripCode, $seatTemplateMap, Request $request)
    {
        // Lấy token
        $refundable = $request->query('refundable', 1);
        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
        if ($tripCode === null) {
            return response()->json(['error' => 'Missing required parameters.'], 400);
        }

        if (!$token) {
            return response()->json([
                'error' => 'Failed to retrieve token',
            ], 500);
        }

        $cancelCacheKey = "cancellation-policy-bus-" . $tripCode;
        $operatorCacheKey = "bus_operator_policy-bus-" . $tripCode . "-" . $seatTemplateMap;

        $urlCancel = $this->main_url . "/v3/cancellation/policy?trip_code=" . $tripCode;
        $urlPolicy = $this->main_url . "/v3/company_policy/config_detail?seat_template_id=" . $seatTemplateMap . "&trip_code=" . $tripCode;

        $cancelPolicy = Helpers::cacheData($cancelCacheKey, $token, $urlCancel, [], 259200, false, true); // Cache 3 Ngày
        $operatorPolicy = Helpers::cacheData($operatorCacheKey, $token, $urlPolicy, [], 259200, false, true); // Cache 3 Ngày

        return response()->json([
            "message" => "success",
            'tripCode' => $tripCode,
            'dataHTML' => view('bus._bus_policyTab', compact('tripCode', 'cancelPolicy', 'operatorPolicy', 'refundable'))->render(),
        ]);
    }

    function busImageCompany($companyId, Request $request)
    {
        // Lấy token
        $key = request('key', "");
        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
        if ($companyId === null) {
            return response()->json(['error' => 'Missing required parameters.'], 400);
        }

        if (!$token) {
            return response()->json([
                'error' => 'Failed to retrieve token',
            ], 500);
        }

        $cacheKey = "images-company-" . $companyId;
        $urlImg = $this->main_url . '/v3/company/' . $companyId . '/image';
        $imgCompany = Helpers::cacheData($cacheKey, $token, $urlImg, [], 60 * 60 * 24 * 60, false, true);
        return response()->json([
            "message" => "success",
            'companyId' => $companyId,
            'dataHTML' => view('bus._bus_imageTab', compact('companyId', 'imgCompany', 'key'))->render(),
        ]);
    }

    function busSeatMap($tripCode, $keyId, Request $request)
    {
        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
        $config = request('config', 'none');
        $companyId = request('companyId', "none");
        $unchoosable = (int) request('unchoosable', 0);

        if ($tripCode === null) {
            return response()->json(['error' => 'Missing required parameters.'], 400);
        }

        if (!$token) {
            return response()->json([
                'error' => 'Failed to retrieve token',
            ], 500);
        }

        if ($config == "CALLING" && $companyId != 'none') {
            $urlCpn =  $this->main_url . "/v3/company/" . $companyId . "/info_for_agent";
            $companyData = Helpers::getDataApi($token, $urlCpn);
            $hotline = array_values(array_filter(explode(",", $companyData['hotline_info'] ?? " Nhà xe chưa có số điện thoại"), fn($value) => !empty($value)));
            return response()->json([
                "message" => "success",
                'tripCode' => $tripCode,
                'dataHTML' => view('bus._bus_stepChooseSeat', [
                    'config' => $config,
                    'companyData' => $companyData,
                    'hotline' => $hotline,
                    'unchoosable' => (int)$unchoosable,
                    "pickupPoints" => $seatMap['pickup_points'] ?? [],
                    "transferPoints" => $seatMap['transfer_points_at_arrive'] ?? [],
                    "dropOffPoints" => $seatMap['drop_off_points_at_arrive'] ?? [],
                    "keyId" => $keyId,
                ])->render(),
            ]);
        }

        $urlSeatMap = $this->main_url . "/v3/trip/seat_map?trip_code=" . $tripCode;
        $seatMap = Helpers::getDataApi($token, $urlSeatMap);
        if (isset($seatMap['error'])) return response()->json($seatMap, 400);
        $allSeatData = [];
        if ($unchoosable == 1 && isset($seatMap['coach_seat_template']) > 0) {
            foreach ($seatMap['coach_seat_template'] as $template) {
                foreach ($template['seats'] as $seat) {
                    if ($seat['is_available'] == true) {
                        // Lấy thông tin ghế
                        $seatData = [
                            'seat_code' => $seat['seat_code'],
                            'full_code' => $seat['full_code'],
                            'seat_type' => $seat['seat_type'],
                            'fare_seat' => $seat['fare'],
                            'seat_color' => $seat['seat_color'] ?? "rgb(249 171 171)",
                            'fares' => $seat['fares'],
                        ];

                        $fare = $seat['fare'];
                        if (!isset($allSeatData[$fare])) {
                            $allSeatData[$fare] = [];
                        }
                        $allSeatData[$fare][] = $seatData;
                    }
                }
            }
        }
        // Get chú thích
        $groupFares = collect($seatMap['coach_seat_template'])
            ->pluck('seats')
            ->flatten(1)
            ->groupBy('fare')
            ->map->first();
        // dd($groupFares);
        return response()->json([
            "message" => "success",
            'tripCode' => $tripCode,
            'maxSeatChoosed' => $seatMap['max_total_seats'] ?? 3,
            'dataHTML' => view('bus._bus_stepChooseSeat', [
                'config' => $config,
                'unchoosable' => (int)$unchoosable,
                'tripCode' => $tripCode,
                'allSeatData' => $allSeatData,
                'seatTemplateMap' => $seatMap['coach_seat_template'] ?? [],
                "pickupPoints" => $seatMap['pickup_points'] ?? [],
                "transferPoints" => $seatMap['transfer_points'] ?? [],
                "dropOffPoints" => $seatMap['drop_off_points_at_arrive'] ?? [],
                "transferArrivePoints" => $seatMap['transfer_points_at_arrive'] ?? [],
                "seatMap" => $seatMap,
                "seatGroupFare" => $groupFares ?? [],
                "keyId" => $keyId,
            ])->render(),
        ]);
    }
    // Ajax call API search
    function busListRouteSearch(Request $request)
    {
        $busTo = $request->query('bus_to') ? (int)($request->query('bus_to')) : "";
        $busFrom = $request->query('bus_from') ? (int)$request->query('bus_from') : "";
        $dateTo = $request->query('date_to') ? formatDate($request->query('date_to')) : "";
        $dateFrom = $request->query('date_from') ? formatDate($request->query('date_from')) : "";
        $pickupPointsDistrict = $request->query('pp_district') ? explode(',', $request->query('pp_district')) : [];
        $dropOffPointsDistrict = $request->query('dp_district') ? explode(',', $request->query('dp_district')) : [];
        $dp_district_name = $request->query('dp_district_name') ? explode(',', $request->query('dp_district_name')) : [];
        $pp_district_name = $request->query('pp_district_name') ? explode(',', $request->query('pp_district_name')) : [];
        $companyId = $request->query('company_id') ? explode(',', $request->query('company_id')) : [];
        $seatType = $request->query('seat_type') ? explode(',', $request->query('seat_type')) : [];
        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);

        if ($busTo === null || $busFrom === null || $dateTo === null) {
            return response()->json(['error' => 'Missing required parameters.'], 400);
        }

        $urlRoute = $this->route_url . '/v2/route?filter[from]=' . $busFrom . '&filter[to]=' . $busTo . '&filter[date]=' . $dateTo;
        $urlFilter = $this->route_url . '/v2/route/filter_statistic?filter[from]=' . $busFrom . '&filter[to]=' . $busTo . '&filter[date]=' . $dateTo;
        $queryParams = [];
        //---Lọc--
        $queryParams = [
            'filter[time][min]' => $request->query('time_min') ?? null, // Lọc theo thời gian bắt đầu HH:mm
            'filter[time][max]' => $request->query('time_max') ?? null, // Lọc theo thời gian kết thúc HH:mm
            'filter[fare][min]' => $request->query('fare_min') ?? null, // Lọc theo giá vé tối thiểu
            'filter[fare][max]' => $request->query('fare_max') ?? null, // Lọc theo giá vé tối đa
            'filter[available_seat][min]' =>  $request->query('available_seat_min') ?? null, // Lọc theo số lượng ghế trống tối thiểu
            'filter[rating][min]' => $request->query('rating_min') ?? 1, // Lọc theo rating tối thiểu
            'filter[rating][max]' => 5, // Lọc theo rating tối đa
            'filter[online_ticket]' => 1, // Lọc chuyến xe hỗ trợ đặt vé online
            'page' => $request->query('page') ?? 1,
            'pagesize' => $request->query('pagesize') ?? 10,
            'sort' => $request->query('sort') ?? "time:asc", // Sort theo giờ (time:asc/time:desc), rating (rating:asc), giá (fare:asc),
        ];

        // Thêm các tham số vào URL Fillter
        foreach ($queryParams as $key => $value) {
            if ($value !== null) {;
                $urlFilter .= '&' . $key . '=' . $value;
            }
        }
        //Lọc tên địa điểm đón
        foreach ($pickupPointsDistrict as $key => $district) {
            $queryParams["filter[pickup_points][$key][district]"] = $district;
            // Kiểm tra xem tên điểm đến có tồn tại tại chỉ số $key không
            $name = isset($pp_district_name[$key]) ? $pp_district_name[$key] : null;
            $queryParams["filter[pickup_points][$key][name]"] = $name;
        }
        //Lọc tên địa điểm trả
        foreach ($dropOffPointsDistrict as $key => $district) {
            $queryParams["filter[dropoff_points][$key][district]"] = $district;

            // Kiểm tra xem tên điểm đến có tồn tại tại chỉ số $key không
            $name = isset($dp_district_name[$key]) ? $dp_district_name[$key] : null;
            $queryParams["filter[dropoff_points][$key][name]"] = $name;
        }
        //Lọc nhà xe
        foreach ($companyId as $key => $companyName) {
            $queryParams["filter[companies][$key]"] = $companyName;
        }
        //Lọc Loại ghế / giường
        foreach ($seatType as $key => $seat_name) {
            $queryParams["filter[seat_type][$key]"] = $seat_name;
        }
        // Lọc loại xe
        $queryParams["filter[limousine]"] = $request->query('limousine') ?? null;// Lọc theo loại xe;
        // Thêm các tham số vào URL
        foreach ($queryParams as $key => $value) {
            if ($value !== null) {
                $urlRoute .= '&' . $key . '=' . $value;
            }
        }

        if (!$token) {
            return response()->json([
                'error' => 'Failed to retrieve token',
            ], 500);
        }

        // Thông tin tuyến đường
        $res_routes = Helpers::getDataApi($token, $urlRoute, true);
        $res_filters = Helpers::getDataApi($token, $urlFilter);
        // dd($res_routes);
        $list_routes = $res_routes['data'] ?? [];

        return response()->json([
            "message" => "success",
            'filters' => [
                'pickup_points' => $res_filters['pickup_points'],
                'dropoff_points' =>  $res_filters['dropoff_points'],
                'companies' =>  $res_filters['companies']['data'],
                'vehicle_types' => $res_filters['vehicle_types'] ?? [],
                'template_seats' => $res_filters['template_seats'] ?? [],
            ],
            'total' => count($list_routes) > 0 ? $res_filters['total'] : count($list_routes),  // Tổng số chuyến đi
            'dataHTML' => view('bus._bus_listResult', [
                "list_routes" => $list_routes,
                "params" => (object)[
                    'busFrom' => (object)$busFrom,
                    'busTo' => (object)$busTo,
                    'dateTo' => $dateTo,
                    'dateFrom' => $dateFrom,
                ],
                'currentPage' => $res_routes['page'],
                'pageSize' => $res_routes['page_size'],
                'total' => $res_filters['total'], // Cập nhật tổng số chuyến
                'totalPages' => $res_routes['total_pages'],
            ])->render(),
        ], 200);
    }

    /* -----------------------  TRAIN FUNC  -------------------------------- */
    public function trainRouteSearch(Request $request)
    {
        $to = $request->query('to', 'HNO');
        $from = $request->query('from', 'SGO');
        $time = $request->query('time') ? formatDate($request->query('time')) : Carbon::today()->format('Y-m-d');
        $quantity = $request->quantity ?? 1;
        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);

        if (!$token) {
            return response()->json(['error' => 'Failed to retrieve token.'], 500);
        }
        $train_area = $this->getAllRoute($token, "train");
        $urlRoute = $this->route_url . '/v2/agent/train/route?from=' . $from . '&to=' . $to . '&time=' . $time . '&quantity=' . $quantity;
        // Apply filters
        $queryParams = [
            'page' => $request->query('page', 1),
            'pagesize' => $request->query('pagesize', 10),
        ];

        foreach ($queryParams as $key => $value) {
            if ($value !== null) {
                $urlRoute .= '&' . $key . '=' . $value;
            }
        }

        $train_stations_list = collect($train_area->get('train_stations_list'));
        // Lấy thông tin điểm đón và điểm xả
        $params = (object)([
            'trainFrom' => (object)$train_stations_list->where('station_code', $from)->first(),
            'trainTo' => (object)$train_stations_list->where('station_code', $to)->first(),
            'dateToTrain' => $time,
            // 'dateFromTrain' => $dateFrom,
        ]);

        $list_routes = Helpers::getDataApi($token, $urlRoute);
        // dd($list_routes);
        return view("train.train_search", [
            "list_areas" => [],
            "person_type_list" => $all_area['train']['person_type_list'] ?? [],
            'list_routes_train' => $list_routes,
            'list_areas_train' => $train_stations_list,
            'params' => $params,
        ]);
    }

    public function planeResultSearch()
    {
        $content = view("plane.plane_result")->render();

        return response($content)
            ->header('Access-Control-Allow-Origin', '*')
            ->header('Access-Control-Allow-Methods', 'GET, POST, OPTIONS')
            ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
    }

    // TRAIN
    public function planeRouteSearch()
    {
        $banner_current = Banner::where('slide_name', config('apps.common.type_image.banner'))->first();
        $content =  view("plane.plane_template", [
            "list_areas" => [],
            "person_type_list" =>  [],
            'list_routes_train' => [],
            'list_areas_train' => [],
            'params' => (object)([]),
            'banner_current' => $banner_current,
        ]);

        return response($content)
            ->header('Access-Control-Allow-Origin', '*')
            ->header('Access-Control-Allow-Methods', 'GET, POST, OPTIONS')
            ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
    }

    public function getSeatMap(Request $request)
    {
        $seatInfo = $request->all();
        $carriageNumber = request('carriage_number', 0);
        $carriageNameApp = request('carriage_name_app', 0);
        $carriageTypeApp = request('carriage_type_app', "ALT");
        $startPoint = request('from', "");
        $endPoint = request('to', "");

        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
        if (empty($seatInfo)) {
            return response()->json(['error' => 'Missing required parameters.'], 400);
        }

        if (!$token) {
            return response()->json([
                'error' => 'Failed to retrieve token',
            ], 500);
        }
        $urlSeatMap = $this->route_url . "/v2/agent/train/seat_map";
        $res = Http::withToken($token)->post($urlSeatMap, [
            'type' => "depart",
            'train_id' => $seatInfo['trainId'],
            'physical_carriage_id' => $seatInfo['carriageId'],
        ]);
        $seatMap = [];
        if ($res->successful()) {
            $seatMap = $res->json();
        }

        return response()->json([
            "message" => "success",
            "seatMap" => $seatMap,
            'dataHTML' => view('train._train_templateSeat', [
                'carriageNumber' => $carriageNumber,
                'carriageNameApp' => $carriageNameApp,
                'carriageTypeApp' => $carriageTypeApp,
                'startPoint' => $startPoint,
                'endPoint' => $endPoint,
                "seatMap" => $seatMap,
                "seatInfo" => $seatInfo,
            ])->render(),
        ]);
    }

    // Hiển thị tiện ích của Bus
    public function busUtilitiesSearch(Request $request)
    {
        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);
        if (!$token) {
            return response()->json(['error' => 'Failed to retrieve token.'], 500);
        }
        $urlRoute = $this->main_url . '/v3/company/' . $request->id . '/utility?seat_template_id=' . $request->seat_template_id;
        $list_routes = Helpers::cacheData('utility', $token, $urlRoute, [], 60 * 60 * 24 * 30, false, true); // Cache 1 tháng

        return response()->json([
            "message" => "success",
            'data'    => $list_routes
        ]);
    }

    // Hàm sắp xếp các chuyến tàu
    public function trainRouteSort(Request $request)
    {
        $urlRoute = $this->route_url . '/v2/agent/train/route?';
        // Apply filters
        $queryParams = [
            'from'                  => $request->query('from', 'SGO'),
            'to'                    => $request->query('to', 'HNO'), 
            'time'                  => $request->query('time') ? formatDate($request->query('time')) : Carbon::today()->format('Y-m-d'),
            'quantity'              => $request->quantity ?? 1,
            'page'                  => $request->query('page', 1),
            'pagesize'              => $request->query('pagesize', 10),
            'departure_time[min]'   => $request->query('departure_time_min') ?? null,
            'departure_time[max]'   => $request->query('departure_time_max') ?? null, 
            'arrival_time[min]'     => $request->query('arrival_time_min') ?? null,
            'arrival_time[max]'     => $request->query('arrival_time_max') ?? null,
            'seat_type[0]'          => $request->query('seat_type_0') ?? null,
            'seat_type[1]'          => $request->query('seat_type_1') ?? null,
            'seat_type[2]'          => $request->query('seat_type_2') ?? null,
            'sort'                  => $request->query('sort') ?? null,
        ];

        foreach ($queryParams as $key => $value) {
            if ($value !== null) {
                $urlRoute .= '&' . $key . '=' . $value;
            }
        }
        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);

        if (!$token) {
            return response()->json(['error' => 'Failed to retrieve token.'], 500);
        }
        $list_routes_train = Helpers::getDataApi($token, $urlRoute);
        $html_result = $this->returnViewItemTrain($list_routes_train);

        return response()->json([
            "message" => "info",
            'data'    => $html_result
        ]);
    }

    public function returnViewItemTrain($list_routes_train)
    {
        $html_result = '';
        if ($list_routes_train != null) {
            // Kiểm tra và xử lý dữ liệu nếu cần thiết
            foreach ($list_routes_train as $key => $route) {
                $html_result .= view('train._train_item', [
                    'route' => $route,
                    'key' => (string) $key,
                    'list_routes_train' => $list_routes_train,
                ])->render();
            }
        } else {
            $html_result .= '<p class="text-center">Không có sẵn dữ liệu!</p>';
        }
        return $html_result;
    }
}
