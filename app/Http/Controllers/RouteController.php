<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use App\Helpers\helpers;
use App\Models\Banner;
use Carbon\Carbon;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\BlogPostModel;
use App\Models\Slider;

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

    public function busRouteSearch(Request $request)
    {
        $busTo = $request->query('bus_to') ? (int)($request->query('bus_to')) : "";
        $busFrom = $request->query('bus_from') ? (int)$request->query('bus_from') : "";
        $dateTo = $request->query('date_to') ? formatDate($request->query('date_to')) : "";
        $dateFrom = $request->query('date_from') ? formatDate($request->query('date_from')) : "";
        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);

        if (!$token) {
            return response()->json([
                'error' => 'Failed to retrieve token',
            ], 500);
        }
        // if ($busTo === null || $busFrom === null || $dateTo === null) {
        //     return response()->json(['error' => 'Missing required parameters.'], 400);
        // }
        $all_area = $this->getAllRoute($token);
        $urlRoute = $this->route_url . '/v2/route?filter[from]=' . $busFrom . '&filter[to]=' . $busTo . '&filter[date]=' . $dateTo;

        $queryParams = [
            'page' => $request->query('page', 1), // Phân trang (mặc định là trang 1)
            'pagesize' => $request->query('pagesize', 8), // Số phần tử mỗi trang (mặc định là 20)
        ];

        // Thêm các tham số vào URL
        foreach ($queryParams as $key => $value) {
            if ($value !== null) {
                $urlRoute .= '&' . $key . '=' . $value;
            }
        }

        // Lấy thông tin từ params
        $params = (object)([
            'busFrom' => (object)$all_area['bus']->where('id', (int)$busFrom)->first(),
            'busTo' => (object)$all_area['bus']->where('id', (int)$busTo)->first(),
            'dateTo' => $dateTo,
            'dateFrom' => $dateFrom,
        ]);

        // Thông tim tuyến đường
        $cacheKeyRoute = 'route_' . $busFrom . '_' . $busTo . '_' . $dateTo;
        // $list_routes = Helpers::cacheData($cacheKeyRoute, $token, $urlRoute, 60 * 20);\
        $res_routes = Helpers::getDataApi($token, $urlRoute, true);
        $list_routes = $res_routes['data'];

        //dữ liệu trong fillter
        $dp_points = collect($list_routes)
            ->flatMap(function ($route) {
                return isset($route['route']['pickup_points'])
                    ? collect($route['route']['pickup_points'])->map(function ($point) {
                        return [
                            'district' => $point['district'],
                            'name' => $point['name'] ?? null, // Lấy cột name nếu tồn tại
                        ];
                    })
                    : collect([]);
            })
            ->groupBy('district')
            ->map(function ($group) {
                return [
                    'count' => $group->count(),
                    'names' => $group->pluck('name')->filter()->countBy()
                ];
            });
        $dd_points = collect($list_routes)
            ->flatMap(function ($route) {
                return isset($route['route']['dropoff_points'])
                    ? collect($route['route']['dropoff_points'])->map(function ($point) {
                        return [
                            'district' => $point['district'],
                            'name' => $point['name'] ?? null,
                        ];
                    })
                    : collect([]);
            })
            ->groupBy('district')
            ->map(function ($group) {
                return [
                    'count' => $group->count(),
                    'names' => $group->pluck('name')->filter()->countBy()
                ];
            });
        $companyCounts = collect($list_routes)
            ->groupBy('company.id')
            ->map(function ($group) {
                return [
                    'id' => $group->first()['company']['id'],
                    'name' => $group->first()['company']['name'],
                    'count' => $group->count()
                ];
            });
        $company_name = $companyCounts->sortBy('name');
        $vehicle_type = collect($list_routes)
            ->flatMap(function ($route) {
                return isset($route['route']['schedules'])
                    ? collect($route['route']['schedules'])->pluck('vehicle_type')
                    : collect([]);
            })->countBy();
        $seatTypes = collect($list_routes)
            ->pluck('available_seat_info') // Lấy mảng available_seat_info
            ->map(function ($seatInfo) {
                return [
                    // Kiểm tra nếu 'seat_type' có tồn tại
                    'seat_type' => isset($seatInfo['seat_type']) ? collect($seatInfo['seat_type'])->keys()->first() : null,
                    // Kiểm tra nếu 'seat_group' có tồn tại
                    'seat_group' => isset($seatInfo['seat_group']) ? collect($seatInfo['seat_group'])->keys()->first() : null,
                ];
            })
            // Loại bỏ các phần tử có seat_group hoặc seat_type là null
            ->filter(function ($seatInfo) {
                return !is_null($seatInfo['seat_group']) && !is_null($seatInfo['seat_type']);
            })
            ->groupBy('seat_group') // Nhóm dữ liệu theo seat_group
            ->map(function ($group) {
                return [
                    'count' => $group->count(),
                    'seat_types' => $group->pluck('seat_type')->unique()->values() // Lấy các seat_type
                ];
            });

        return view("bus.bus_search", [
            "fromtoPlace" => $request->query('q', null),
            "list_routes" => $list_routes,
            "list_areas" => $all_area['bus'],
            "list_areas_train" => $all_area['train']['train_stations_list'] ?? [],
            "person_type_list" => $all_area['train']['person_type_list'] ?? [],
            "params" => $params,
            'currentPage' => $res_routes['page'],
            'pageSize' => $res_routes['page_size'],
            'total' => $res_routes['total'],
            'totalPages' => $res_routes['total_pages'],
            "list_areass" => $all_area['bus'],
            'list_pp_districts' => $dp_points,
            'list_dp_districts' => $dd_points,
            'list_company_count' => $company_name,
            'list_vehicle_type' => $vehicle_type,
            'list_seat_type' => $seatTypes,
        ]);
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

        $cancelPolicy = Helpers::cacheData($cancelCacheKey, $token, $urlCancel, [], 60 * 60 * 24 * 60, false, true); // Cache 60 Ngày
        $operatorPolicy = Helpers::cacheData($operatorCacheKey, $token, $urlPolicy, [], 60 * 60 * 24 * 60, false, true); // Cache 60 Ngày

        return response()->json([
            "message" => "success",
            'tripCode' => $tripCode,
            'dataHTML' => view('bus._bus_policyTab', compact('tripCode', 'cancelPolicy', 'operatorPolicy'))->render(),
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
        // dd($config);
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
            $hotline = explode(",", $companyData['hotline_info']);
            // dd($companyData['name']);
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

        $json = '{
            "message": "Success",
            "data": {
                "departure_time": "07:00 26-09-2019",
                "name": "Limousine 21 Cabin VIP",
                "max_total_seats": 6,
                "is_hide_pickup_version_english": 1,
                "type": 1,
                "fare": 400000,
                "eating_fare": 0,
                "is_eat_commission": 0,
                "eating_note": "",
                "total_seats": "27",
                "total_available_seats": 20,
                "num_coaches": 2,
                "from_area": "1780|16|7PVD|VP 7 Phạm Văn Đồng",
                "to_area": "70718|16|SPA|VP Sapa",
                "company_id": "80",
                "total_stage": 3,
                "pickup_at_departure": 1,
                "pickup_points": [
                    {
                        "id": 0,
                        "point_id": 1780,
                        "name": "VP 7 Phạm Văn Đồng",
                        "english_name": "7 Pham Van Dong Office",
                        "english_address": "7 Pham Van Dong Street",
                        "address": "Số 7 Phạm Văn Đồng",
                        "index": 0,
                        "near_by": "",
                        "is_vxr_display": true,
                        "time": 0,
                        "real_time": "07:00 26-09-2019",
                        "note": "",
                        "surcharge": 0,
                        "surcharge_description": "Operator",
                        "surcharge_type": 1,
                        "english_note": null,
                        "unfixed_point": 0,
                        "min_customer": null
                    }
                ],
                "pickup_enable": 0,
                "pickup_min_customers": 0,
                "pickup_list_detail": {
                    "is_hide_version_english": true
                },
                "transfer_enable": 1,
                "transfer_points": [],
                "transfer_min_customers": 0,
                "transfer_list_detail": {},
                "drop_off_at_arrive_enable": 1,
                "drop_off_points_at_arrive": [
                    {
                        "id": 0,
                        "point_id": 70718,
                        "name": "VP Sapa",
                        "english_name": "Sapa Office",
                        "english_address": "No 571 Dien Bien Phu Street",
                        "address": "Số 571 Điện Biên Phủ",
                        "index": 0,
                        "near_by": "",
                        "is_vxr_display": true,
                        "time": 370,
                        "real_time": "13:10 26-09-2019",
                        "note": "",
                        "surcharge": 0,
                        "surcharge_description": "Operator",
                        "surcharge_type": 1,
                        "english_note": null,
                        "unfixed_point": 0,
                        "min_customer": null
                    }
                ],
                "drop_off_at_arrive_list_detail": {
                    "is_hide_version_english": true
                },
                "transfer_at_arrive_enable": 1,
                "transfer_points_at_arrive": [
                    {
                        "id": 26879,
                        "point_id": 148519,
                        "name": "Thị trấn Sapa",
                        "english_name": "Sapa Town",
                        "english_address": "Sapa Town",
                        "address": "Thị trấn Sapa",
                        "index": 0,
                        "near_by": "",
                        "is_vxr_display": true,
                        "time": 370,
                        "real_time": "13:10 26-09-2019",
                        "note": "",
                        "surcharge": 0,
                        "surcharge_description": "Operator",
                        "surcharge_type": 1,
                        "english_note": "",
                        "unfixed_point": 1,
                        "min_customer": 0
                    }
                ],
                "transfer_at_arrive_note": "Trả quanh thị trấn Sapa",
                "transfer_at_arrive_required": 0,
                "transfer_at_arrive_min_customers": 0,
                "transfer_at_arrive_list_detail": {
                    "transfer_required": false,
                    "note": "Trả quanh thị trấn Sapa",
                    "type": 2,
                    "min_customer": 0,
                    "name": "trung chuyển trả tại sapa",
                    "hidden": 0,
                    "hidden_bms": 0,
                    "status": 1,
                    "pickup_time_for_print": 0,
                    "transfer_time_for_print": 0,
                    "phone_numbers": ""
                },
                "search_from": 24,
                "search_to": 38,
                "deposit_selling": 0,
                "coach_seat_template": [
                    {
                        "coach_num": 1,
                        "coach_name": "Tầng 1",
                        "num_rows": 6,
                        "num_cols": 2,
                        "seats": [
                            {
                                "seat_type": 2,
                                "seat_code": "A1",
                                "row_num": 2,
                                "col_num": 1,
                                "full_code": "A1|1|2|1",
                                "row_span": 1,
                                "col_span": 1,
                                "seat_group": "CABIN ĐÔI",
                                "seat_group_english": "DOUBLE",
                                "is_available": true,
                                "is_locked_seat": false,
                                "fare": 650000,
                                "seat_color": "#0E7F3D",
                                "fares": {
                                    "original": 700000,
                                    "operator_discount": 50000,
                                    "vexere_discount": 0
                                }
                            },
                            {
                                "seat_type": 2,
                                "seat_code": "A1",
                                "row_num": 2,
                                "col_num": 1,
                                "full_code": "A1|1|2|1",
                                "row_span": 1,
                                "col_span": 1,
                                "seat_group": "CABIN ĐÔI",
                                "seat_group_english": "DOUBLE",
                                "is_available": true,
                                "is_locked_seat": false,
                                "fare": 650000,
                                "seat_color": "#0E7F3D",
                                "fares": {
                                    "original": 700000,
                                    "operator_discount": 50000,
                                    "vexere_discount": 0
                                },
                                "seat_groups": [
                                    {
                                        "seat_group_code": "DOI",
                                        "seat_group_id": 1234,
                                        "seat_group": "Giường đôi",
                                        "seat_group_english": "Double bed",
                                        "fare": 600000,
                                        "seat_color": "#FF0000",
                                        "fares": {
                                            "original": 700000,
                                            "operator_discount": 100000,
                                            "vexere_discount": 0
                                        }
                                    },
                                    {
                                        "seat_group_code": "DON",
                                        "seat_group_id": 5678,
                                        "seat_group": "Giường đơn",
                                        "seat_group_english": "Single bed",
                                        "fare": 300000,
                                        "seat_color": "#00FF00",
                                        "fares": {
                                            "original": 350000,
                                            "operator_discount": 50000,
                                            "vexere_discount": 0
                                        }
                                    }
                                ]
                            },
                        ]
                    },
                ],
                "vehicle": {
                    "seat_type": 2,
                    "quality": 2,
                    "number": "",
                    "phone": "",
                    "driver": "",
                    "assistant": ""
                },
                "trip_note": "",
                "trip_note_modified": "",
                "trip_description": "6:00TND-6:10TKC-6:30GP",
                "trip_drivers": {},
                "config_note": "",
                "receive_ticket_time": null,
                "using_eticket": true,
                "is_full_trip": true,
                "must_call_before_booking": 0,
                "is_cooperate": 1,
                "is_difficult": 0,
                "discount_info": {
                    "id": "27046",
                    "name": "Tri ân khách hàng",
                    "apply": "operator"
                }
            }
        }';


        // Chuyển đổi JSON thành PHP Array
        $data = json_decode($json, true);
        dd($data);




        $allSeatData = [];
        if ($unchoosable == 1 && isset($seatMap['coach_seat_template']) > 0) {
            foreach ($seatMap['coach_seat_template'] as $template) {
                foreach ($template['seats'] as $seat) {
                    $allSeatData[] = [
                        'seatCode' => $seat['seat_code'],
                        'fareSeat' => $seatMap['fare'],
                        'fullCode' => $seat['full_code'],
                    ];
                }
            }
        }

        // Get chu thich
        if (isset($seatMap['stage_fares'])) {
            $idFrom = explode('|', $seatMap['from_area'])[0];
            $seatGroupFare = collect($seatMap['stage_fares'])->firstWhere('from', $idFrom);
        }

        return response()->json([
            "message" => "success",
            'tripCode' => $tripCode,
            'dataHTML' => view('bus._bus_stepChooseSeat', [
                'config' => $config,
                'unchoosable' => (int)$unchoosable,
                'tripCode' => $tripCode,
                'allSeatData' => json_encode($allSeatData),
                'seatTemplateMap' => $seatMap['coach_seat_template'] ?? [],
                "pickupPoints" => $seatMap['pickup_points'] ?? [],
                "transferPoints" => $seatMap['transfer_points_at_arrive'] ?? [],
                "dropOffPoints" => $seatMap['drop_off_points_at_arrive'] ?? [],
                "seatMap" => $seatMap,
                "seatGroupFare" => $seatGroupFare,
                "keyId" => $keyId,
            ])->render(),
        ]);
    }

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
        $queryParams = [];
        //---Lọc--
        $queryParams = [
            'filter[time][min]' => $request->query('time_min') ?? null, // Lọc theo thời gian bắt đầu HH:mm
            'filter[time][max]' => $request->query('time_max') ?? null, // Lọc theo thời gian kết thúc HH:mm
            'filter[fare][min]' => $request->query('fare_min') ?? null, // Lọc theo giá vé tối thiểu
            'filter[fare][max]' => $request->query('fare_max') ?? null, // Lọc theo giá vé tối đa
            'filter[rating][min]' => $request->query('rating_min') ?? null, // Lọc theo rating tối thiểu
            'filter[available_seat][min]' =>  $request->query('available_seat_min') ?? null, // Lọc theo số lượng ghế trống tối thiểu
            'filter[rating][max]' => 5, // Lọc theo rating tối đa
            'sort' => $request->query('sort') ?? "time:asc", // Sort theo giờ (time:asc/time:desc), rating (rating:asc), giá (fare:asc),
        ];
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

        // Lấy dữ liệu chuyến đi
        // $list_areas = $this->getAllRoute($token, "bus");
        // Thông tim tuyến đường
        $res_routes = Helpers::getDataApi($token, $urlRoute, true);
        $list_routes = $res_routes['data'];

        // Tính tổng số chuyến đi cho tất cả trang
        $totalAll = $res_routes['total']; // Lấy tổng từ phản hồi
        // get slider
        $sliders = Slider::take(5)->get();

        return response()->json([
            "message" => "success",
            'total' => $totalAll, // Tổng số chuyến đi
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
                'total' => $totalAll, // Cập nhật tổng số chuyến
                'totalPages' => $res_routes['total_pages'],
                'sliders' => $sliders,
            ])->render(),
        ], 200);
    }


    // TRAIN
    public function trainRouteSearch(Request $request)
    {
        $trainTo = $request->query('train_to', '');
        $trainFrom = $request->query('train_from', '');
        $dateTo = $request->query('date_to') ? formatDate($request->query('date_to')) : '';
        $dateFrom = $request->query('date_from') ? formatDate($request->query('date_from')) : '';
        $quantity = $request->quantity;
        $token = Helpers::getToken($this->main_url, $this->client_id, $this->client_secret);

        if (!$token) {
            return response()->json(['error' => 'Failed to retrieve token.'], 500);
        }
        $all_area = $this->getAllRoute($token);
        $urlRoute = $this->route_url . '/v2/agent/train/route?from=' . $trainFrom . '&to=' . $trainTo . '&time=' . $dateTo . '&quantity=' . $quantity;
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

        $train_stations_list = collect($all_area['train']->get('train_stations_list'));
        // Lấy thông tin điểm đón và điểm xả
        $params = (object)([
            'trainFrom' => (object)$train_stations_list->where('station_code', $trainFrom)->first(),
            'trainTo' => (object)$train_stations_list->where('station_code', $trainTo)->first(),
            'dateToTrain' => $dateTo,
            'dateFromTrain' => $dateFrom,
        ]);

        $list_routes = Helpers::getDataApi($token, $urlRoute);
        // dd($list_routes);
        return view("train.train_search", [
            "list_areas" => $all_area['bus'],
            "person_type_list" => $all_area['train']['person_type_list'] ?? [],
            'list_routes_train' => $list_routes,
            'list_areas_train' => $train_stations_list,
            'params' => $params,
        ]);
    }

    // TRAIN
    public function planeRouteSearch()
    {
        return view("plane.plane_template", [
            "list_areas" => [],
            "person_type_list" =>  [],
            'list_routes_train' => [],
            'list_areas_train' => [],
            'params' => (object)([]),
        ]);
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
        $list_routes_train = $request->list_train;
        $html_result = '';
        if ($list_routes_train != null) {
            // Kiểm tra và xử lý dữ liệu nếu cần thiết
            foreach ($list_routes_train as $key => $route) {
                $data = $this->returnViewItemTrain($route, $key, $list_routes_train);
                $html_result .= $data;
            }
        } else {
            $html_result .= '<p class="text-center">Không có sẵn dữ liệu!</p>';
        }

        return response()->json([
            "message" => "info",
            'data'    => $html_result
        ]);
    }

    public function returnViewItemTrain($route, $key, $list_routes_train)
    {
        return view('train._train_item', [
            'route' => $route,
            'key' => (string) $key,
            'list_routes_train' => $list_routes_train,
        ]);
    }
}
