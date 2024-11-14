    <div id="item-train-{{ $key }}" data-pickup-date="{{ $route['pickup_date'] }}"
        data-trip-id="{{ $route['trip_id'] }}" data-train-id="{{ $route['train_id'] }}"
        data-physical-train-id="{{ $route['physical_train_id'] }}" data-segments="{{ json_encode($route['segments']) }}"
        data-carriages="{{ json_encode($route['carriage_list']) }}"
        data-train-name="{{ $route['departure_place'] . ' - ' . $route['arrival_place'] }}">
        <div class="container-l">
            <div class="ticket-container-l">
                <div class="ticket-body-l">
                    <div class="ticket-image-l">
                        <div
                            class="d-flex align-items-center justify-content-center border border-light rounded-circle">
                            <img src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/logo_dsvn.svg"
                                alt="logo_dsvn.svg">
                        </div>
                        <div class="ticket-confirm-l">
                            <i class="fa-solid fa-ticket"></i>Xác nhận tức thì
                        </div>
                    </div>
                    <div class="ticket-info-l">
                        <div class="ticket-bus-info-l">
                            <div class="train-name-l">{{ $route['company']['name'] }}
                                <div class="action-l">
                                    <button type="button" class="ant-btn btn-detail-l ant-btn-link-l"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#ticket-detail-collapse-{{ $key }}" role="button"
                                        aria-expanded="false"
                                        aria-controls="ticket-detail-collapse-{{ $key }}">
                                    </button>

                                </div>
                            </div>
                            <div class="fare-info-l-train">
                                <div class="fare-l">{{ formatCurrency($route['min_price']) }} -
                                    {{ formatCurrency($route['max_price']) }}</div>

                            </div>
                        </div>
                        <div class="from-to-l">
                            <svg class="location-route-svg-l" xmlns="http://www.w3.org/2000/svg" width="14"
                                height="74" viewBox="0 0 14 74">
                                <path fill="none" stroke="#787878" stroke-linecap="round" stroke-width="2"
                                    stroke-dasharray="0 7" d="M7 13.5v46"></path>
                                <g fill="none" stroke="#484848" stroke-width="3">
                                    <circle cx="7" cy="7" r="7" stroke="none"></circle>
                                    <circle cx="7" cy="7" r="5.5"></circle>
                                </g>
                                <path
                                    d="M7 58a5.953 5.953 0 0 0-6 5.891 5.657 5.657 0 0 0 .525 2.4 37.124 37.124 0 0 0 5.222 7.591.338.338 0 0 0 .506 0 37.142 37.142 0 0 0 5.222-7.582A5.655 5.655 0 0 0 13 63.9 5.953 5.953 0 0 0 7 58zm0 8.95a3.092 3.092 0 0 1-3.117-3.06 3.117 3.117 0 0 1 6.234 0A3.092 3.092 0 0 1 7 66.95z"
                                    fill="#787878"></path>
                            </svg>
                            <div class="from-to-content-l">
                                <div class="content-l from-l">
                                    <div class="hour-l">{{ $route['time'] }}</div>
                                    <div class="place-l">Ga {{ $route['departure_place'] }}</div>
                                </div>
                                <div>
                                    <div class="svg-location">
                                        <svg class="location-route-svg-l2" xmlns="http://www.w3.org/2000/svg"
                                            width="100" height="50" viewBox="0 0 90 54">

                                            <path fill="none" stroke="#787878" stroke-linecap="round"
                                                stroke-width="3" stroke-dasharray="0 6" d="M8 37h80"></path>

                                            <g fill="none" stroke="#484848" stroke-width="3">
                                                <circle cx="3" cy="37" r="7" stroke="none"></circle>
                                                <circle cx="3" cy="37" r="5.5"></circle>
                                            </g>
                                            <path
                                                d="M90 30a5.953 5.953 0 0 0-6 5.891 5.657 5.657 0 0 0 .525 2.4 37.124 37.124 0 0 0 5.222 7.591.338.338 0 0 0 .506 0 37.142 37.142 0 0 0 5.222-7.582A5.655 5.655 0 0 0 96 35.9a5.953 5.953 0 0 0-6-5.891zm0 8.95a3.092 3.092 0 0 1-3.117-3.06 3.117 3.117 0 0 1 6.234 0A3.092 3.092 0 0 1 90 39.95z"
                                                fill="#787878"></path>
                                        </svg>
                                        </svg>
                                    </div>
                                    <div class="duration-l">

                                        <?php
                                        $hours = floor($route['duration'] / 60); // Tính số giờ
                                        $minutes = $route['duration'] % 60; // Tính số phút
                                        ?>
                                        {{ $hours }}h{{ $minutes }}m
                                    </div>
                                </div>
                                <div class="content-l to-l">
                                    <div class="content-to-info-l">
                                        <div class="hour-l">{{ $route['arrival_time'] }} </div>
                                        <div class="place-l">Ga {{ $route['arrival_place'] }}</div>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="container-action">
                            <div class="action-train">
                                <div class="action-l" class="button-infor-train">
                                    <button type="button"
                                        style=" color: rgb(20, 138, 27);margin-top:10px;border: none; background-color: white;"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#ticket-detail-collapse-{{ $key }}"
                                        aria-expanded="false"
                                        aria-controls="ticket-detail-collapse-{{ $key }}"
                                        onclick="toggleCollapse(this)">
                                        <span>Thông tin chi tiết </span>
                                        <i aria-label="icon: caret-down" class="anticon anticon-caret-down">
                                            <svg viewBox="0 0 1024 1024" focusable="false" data-icon="caret-down"
                                                width="1em" height="1em" fill="currentColor" aria-hidden="true">
                                                <path
                                                    d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z">
                                                </path>
                                            </svg>
                                        </i>
                                    </button>
                                    <button data-tracking-event="selected_route" type="button"
                                        class="ant-btn btn-booking-l" data-bs-toggle="collapse"
                                        data-bs-target="#ticket-step-collapse-{{ $key }}" role="button"
                                        aria-expanded="false"
                                        aria-controls="ticket-step-collapse-{{ $key }}" onclick="toggleCollapse(this)">
                                        <span class="text-chooseeTrip">Chọn chuyến</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="trip-train-reponesive pt-2">

                <p>Vé chặng thuộc chuyến {{ $route['time'] }} - {{ $route['arrival_time'] }} ngày
                    {{ $route['date'] }}
                    Ga {{ $route['departure_place'] }} - Ga {{ $route['arrival_place'] }}
                </p>
            </div>
            <div class="notify-trip-l">
                <div class="full-trip-l pt-2">

                    <p>Vé chặng thuộc chuyến {{ $route['time'] }} - {{ $route['arrival_time'] }} ngày
                        {{ $route['date'] }}
                        Ga {{ $route['departure_place'] }} - Ga {{ $route['arrival_place'] }}</p>
                </div>
                <div class="content-has-cop">
                    <div class="nonePay">Không cần thanh toán trước</div>
                </div>
            </div>
            <div class="container-textSeat">
                <div class="TrainGroupClass__Container-sc-1go2gxb-0 cavity">
                    <div class="top-group" id="carriageContainer">
                        <!-- Lặp qua danh sách khoang tàu -->
                        @foreach ($route['carriage_list'] as $carriage)
                            <div class="item-container carriage-item">
                                <div class="TrainGroupClassItem__Container-sc-1ucei7x-0 compartments">
                                    <div class="inner-container">
                                        <div>
                                            <div
                                                class="base__Caption02Highlight-sc-1tvbuqk-12 Numberofcompartments color--darkness">
                                                Số khoang: {{ $carriage['carriage_number'] }}
                                            </div>
                                            <div class="carriage-description">
                                                {{ $carriage['carriage_description'] }}
                                            </div>
                                        </div>
                                        <div class="bottom-container">
                                            <div class="Hstack">
                                                <div
                                                    class="base__Caption02-sc-1tvbuqk-33 priceToTrain color--vex-blue">
                                                    {{ $carriage['min_price'] }}K
                                                </div>
                                            </div>
                                            <div class="chip-text bg--lighter-border">
                                                <div class="base__Caption02-sc-1tvbuqk-33 priceToTrain color--dark">
                                                    Còn {{ $carriage['available_carriage_seats'] }} chỗ
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="bottom-group"></div>
                </div>
            </div>

            <div class="collapse ticket-step-collapse" id="ticket-step-collapse-{{ $key }}"
                data-bs-parent="#item-bus-{{ $key }}">
                @include('train._train_stepChooseSeat', [
                    $key,
                    'segments' => $route['segments'][0],
                    'carriage_list' => $route['carriage_list'] ?? [],
                ])
            </div>

            <div class="collapse ticket-detail-collapse" id="ticket-detail-collapse-{{ $key }}"
                data-bs-parent="#item-bus-{{ $key }}">
                <hr>
                <div class="container ticket-detail-container ps-3 pe-3">
                    <ul class="nav-items nav nav-pills mb-1 pills-ticket-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="coupon-tab-{{ $key }}" data-bs-toggle="pill"
                                data-bs-target="#coupon-{{ $key }}" type="button" role="tab"
                                aria-controls="coupon-{{ $key }}" aria-selected="true">
                                Các loại ghế ({{ $list_routes_train[$key]['total_carriage'] }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pickup-tab-{{ $key }}" data-bs-toggle="pill"
                                data-bs-target="#pickup-{{ $key }}" type="button" role="tab"
                                aria-controls="pickup-{{ $key }}" aria-selected="false">Tiện ích (6)
                            </button>
                        </li>
                        {{-- <li class="nav-item" role="presentation">
                            <button class="nav-link" id="thumb-tab-{{ $key }}" data-bs-toggle="pill"
                                data-bs-target="#image-{{ $key }}" type="button" role="tab"
                                aria-controls="image-{{ $key }}" aria-selected="false">Hình
                                ảnh</button>
                        </li> --}}

                    </ul>
                    <div class="tab-content ticket-detail-contentTab">
                        <div class="tab-pane fade show active active-train coupon-tab" id="coupon-{{ $key }}"
                            role="tabpanel" aria-labelledby="coupon-tab" tabindex="0">
                            <div class=" d-flex gap-2 ">
                                <div class="container-select-train">
                                    @foreach ($list_routes_train[$key]['carriage_list'] as $carriage)
                                        <div class="wrap-couponTrain">
                                            <button class="wrap-coupon btn border py-2 "
                                                data-btn-id="{{ $carriage['carriage_number'] }}"
                                                onclick="highlightNumbers([{{ $carriage['carriage_name_app'] }}], '{{ $carriage['carriage_number'] }}')">
                                                <p class="mb-0">{{ $carriage['carriage_description'] }}
                                                    ({{ $carriage['available_carriage_seats'] }})
                                                </p>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <!-- ---------- -->
                            <div class="content-train pt-4" id="pills-tabContent-{{ $key }}">
                                <h4 class="location_trainCar fw-bold">Vị trí toa
                                    ({{ $carriage['carriage_number'] }}/{{ $list_routes_train[$key]['total_carriage'] }})
                                </h4>
                                <div class="d-flex align-items-center gap-2 pt-4">

                                    <div class="locomotive2">
                                        <div class="box"> </div>
                                        <div class="text">{{ $route['segments'][0]['train_number'] }}</div>
                                    </div>
                                    <div class="train-items">
                                        @foreach ($route['carriage_list'] as $carriage)
                                            <div class="carriage-item">
                                                <p class="mb-0 number">{{ $carriage['carriage_number'] }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade pickup-tab" id="pickup-{{ $key }}" role="tabpanel"
                            aria-labelledby="pickup-tab" tabindex="1">
                            <div class="pt-2">
                                <div class="row-utility">
                                    <div class="icon-text">
                                        <i class="fa-regular fa-snowflake"></i>
                                        <span>Điều hòa</span>
                                    </div>
                                    <div class="icon-text">
                                        <i class="fa-solid fa-wifi"></i>
                                        <span>Free wifi</span>
                                    </div>
                                    <div class="icon-text">
                                        <i class="fa fa-couch" aria-hidden="true"></i>
                                        <span>Điều chỉnh ghế ngồi</span>
                                    </div>
                                    <div class="icon-text">
                                        <i class="fa-solid fa-plug"></i>
                                        <span>Ổ cắm điện</span>
                                    </div>
                                    <div class="icon-text">
                                        <i class="fa-solid fa-restroom"></i>
                                        <span>Nhà vệ sinh</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- <div class="tab-pane fade image-tab" id="image-{{ $key }}" role="tabpanel"
                            aria-labelledby="image-tab" tabindex="3">
                            <div class="d-flex flex-column w-100 h-100 m-2">
                                <div class="row" id="slider">
                                    <div class="col-md-12">
                                        <div id="myCarousel" class="carousel slide">
                                            <div class="carousel-inner">

                                            </div>

                                            <!-- Controls-->
                                            <a class="left carousel-control" href="#myCarousel" role="button"
                                                data-slide="prev">
                                                <span class="glyphicon glyphicon-chevron-left"
                                                    aria-hidden="true"></span>
                                                <span class="sr-only">Previous</span>
                                            </a>
                                            <a class="right carousel-control" href="#myCarousel" role="button"
                                                data-slide="next">
                                                <span class="glyphicon glyphicon-chevron-right"
                                                    aria-hidden="true"></span>
                                                <span class="sr-only">Next</span>
                                            </a>

                                        </div>
                                    </div>
                                </div>

                                <div class="row slide-trains">
                                    <div class="col-md-12" id="slider-thumbs">
                                        <ul class="list-inline listImg-train">
                                            <li>
                                                <a id="carousel-thumb-0" class="selected img-train">
                                                    <img
                                                        src="https://i.ytimg.com/vi/59QlUqt2c_Y/maxresdefault.jpg;text=1">
                                                </a>
                                            </li>
                                            <li>
                                                <a id="carousel-thumb-1" class="img-train">
                                                    <img
                                                        src="https://i.ytimg.com/vi/ZuTXtYiNmBE/maxresdefault.jpg;text=2">
                                                </a>
                                            </li>
                                            <li>
                                                <a id="carousel-thumb-2" class="selected img-train">
                                                    <img
                                                        src="https://i.ytimg.com/vi/rCtX_s1odhw/maxresdefault.jpg;text=3">
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <button class="carousel-control-prev" type="button"
                                    data-bs-target="#carouselTrainAutoplaying-{{ $key }}"
                                    data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button"
                                    data-bs-target="#carouselTrainAutoplaying-{{ $key }}"
                                    data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>

                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
