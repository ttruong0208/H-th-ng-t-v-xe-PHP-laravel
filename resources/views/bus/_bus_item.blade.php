<div id="item-bus-{{ $key }}">
    <div class="container-l">
        <div class="ticket-container-l">
            <div class="ticket-body-l">
                <div class="ticket-image-l">
                    <img alt="Đình Nhân" class="operator-l" src="{{ $route['company']['images'][0]['files']['1000x600'] ?? '' }}">
                    <div class="ticket-confirm-l">
                        <i class="fa-solid fa-ticket"></i>Xác nhận tức thì
                    </div>
                </div>
                <div class="ticket-info-l">
                    <div class="ticket-bus-info-l">
                        <div class="bus-name-l">{{ $route['company']['name'] }}
                            <button class="ant-btn ant-btn-bus bus-rating-button-l" data-id="{{ $key }}" type="button">
                                <div class="bus-rating-l">
                                    <i class="fa-solid fa-star"></i>
                                    <span>{{ $route['company']['ratings']['overall'] }}
                                        ({{ $route['company']['ratings']['comments'] }})</span>
                                </div>
                            </button>
                        </div>
                    </div>
                    <div class="seat-type-l">{{ $dataRoute['schedules'][0]['vehicle_type'] }}</div>
                    <div class="from-to-l">
                        <svg class="location-route-svg-l" height="74" viewBox="0 0 14 74" width="14" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7 13.5v46" fill="none" stroke-dasharray="0 7" stroke-linecap="round" stroke-width="2" stroke="#787878"></path>
                            <g fill="none" stroke-width="3" stroke="#484848">
                                <circle cx="7" cy="7" r="7" stroke="none"></circle>
                                <circle cx="7" cy="7" r="5.5"></circle>
                            </g>
                            <path
                                d="M7 58a5.953 5.953 0 0 0-6 5.891 5.657 5.657 0 0 0 .525 2.4 37.124 37.124 0 0 0 5.222 7.591.338.338 0 0 0 .506 0 37.142 37.142 0 0 0 5.222-7.582A5.655 5.655 0 0 0 13 63.9 5.953 5.953 0 0 0 7 58zm0 8.95a3.092 3.092 0 0 1-3.117-3.06 3.117 3.117 0 0 1 6.234 0A3.092 3.092 0 0 1 7 66.95z"
                                fill="#787878"></path>
                        </svg>
                        <div class="from-to-content-l">
                            <div class="content-l from-l">
                                <div class="hour-l">
                                    {{ formatDateTime($dataRoute['schedules'][0]['pickup_date'], 'H:i') }}</div>
                                <div class="place-l">• {{ $dataRoute['from']['name'] }}</div>
                            </div>
                            <div class="duration-l">{{ getDuration($dataRoute['duration']) }}</div>
                            <div class="content-l to-l">
                                <div class="content-to-info-l">
                                    <div class="hour-l">
                                        {{ formatDateTime($dataRoute['schedules'][0]['arrival_time'], 'H:i') }}</div>
                                    <div class="place-l">• {{ $dataRoute['to']['name'] }}</div>
                                </div>
                            </div>
                            <div class="text-date-arrival-time-l-r">
                                <span class="text-date-arrival-time-l">({{ formatDateTime($dataRoute['schedules'][0]['arrival_time'], 'd-m') }})</span>
                            </div>
                        </div>
                    </div>
                    <!--  -->
                    <!-- Show thông tin trên giao diện mobile -->
                    <div class="custom-from-to-content">
                        <div class="custom-content-from">
                            <div class="custom-hour">
                                {{ formatDateTime($dataRoute['schedules'][0]['pickup_date'], 'H:i') }}<span class="custom-status-dot custom-green-dot ms-1"></span>
                            </div>
                            <div class="custom-place">{{ $dataRoute['from']['name'] }}</div>
                        </div>
                        <div class="custom-timeline">
                            <div class="line"></div>
                            <div class="custom-duration">{{ getDuration($dataRoute['duration']) }}</div>
                        </div>
                        <div class="custom-content-to">
                            <div class="custom-arrival-date">({{ formatDateTime($dataRoute['schedules'][0]['arrival_time'], 'd-m') }})</div>
                            <div class="custom-hour">
                                <span class="custom-status-dot custom-red-dot"></span> {{ formatDateTime($dataRoute['schedules'][0]['arrival_time'], 'H:i') }}
                            </div>
                            <div class="custom-place">{{ $dataRoute['to']['name'] }}</div>
                        </div>
                    </div>
                    {{-- <div class="social-proof-l">7 người đặt trong 6 tiếng gần đây</div> --}}
                    <div class="action-p">
                        <div class="seat-available">
                            {{ $dataRoute['schedules'] ? 'Còn ' . $dataRoute['schedules'][0]['total_available_seats'] . ' chỗ trống' : [] }}
                        </div>
                        <div class="action-l">
                            <button aria-controls="ticket-detail-collapse-{{ $key }}" aria-expanded="false" class="ant-btn btn-detail-l ant-btn-link-l"
                                data-bs-target="#ticket-detail-collapse-{{ $key }}" data-bs-toggle="collapse" id="ticket-button-collapse-{{ $key }}"
                                role="button" type="button">
                                <span>Thông tin chi tiết</span>
                                <i aria-label="icon: caret-down" class="anticon anticon-caret-down">
                                    <svg aria-hidden="true" class="" data-icon="caret-down" fill="currentColor" focusable="false" height="1em" viewBox="0 0 1024 1024"
                                        width="1em">
                                        <path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z">
                                        </path>
                                    </svg>
                                </i>
                                <i aria-label="icon: caret-up" class="anticon anticon-caret-up"><svg aria-hidden="true" class="" data-icon="caret-up" fill="currentColor"
                                        focusable="false" height="1em" viewBox="0 0 1024 1024" width="1em">
                                        <path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z">
                                        </path>
                                    </svg></i>
                            </button>
                            <button aria-controls="ticket-step-collapse-{{ $key }}" aria-expanded="false" class="ant-btn btn-booking-l ticket-step"
                                data-bs-target="#ticket-step-collapse-{{ $key }}" data-company-id="{{ $route['company']['id'] }}"
                                data-config="{{ $dataRoute['schedules'][0]['config'] }}" data-key="{{ $key }}" data-tracking-event="selected_route"
                                data-trip-code="{{ $dataRoute['schedules'][0]['trip_code'] }}" data-unchoosable="{{ $dataRoute['schedules'][0]['unchoosable'] }}"
                                role="button" type="button">
                                <span>{{ $dataRoute['schedules'][0]['config'] != 'CALLING' ? 'Chọn chuyến' : 'Gọi điện' }}</span>
                            </button>
                        </div>
                    </div>
                    <div class="fare-info-l">
                        <div class="fare-l">
                            {{ isset($route['available_seat_info']) && count($route['available_seat_info']['seat_group']) > 1 ? 'Từ ' : '' }}
                            {{ $dataRoute['schedules'][0]['fare']['discount'] != -1 ? formatCurrency($dataRoute['schedules'][0]['fare']['discount'] + config('apps.common.commission.bus')) : formatCurrency($dataRoute['schedules'][0]['fare']['original'] + config('apps.common.commission.bus')) }}
                        </div>
                        @if ($route['discount_score'] > 0)
                            <div class="fareSmall">
                                <div class="small">
                                    {{ formatCurrency($dataRoute['schedules'][0]['fare']['original'] + config('apps.common.commission.bus')) }}
                                </div>
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>
        <div class="notify-trip-l">
            <div class="full-trip-l">
                <span>*</span> Vé chặng thuộc chuyến {{ $dataRoute['departure_time'] }}
                {{ formatDateTime($dataRoute['departure_date'], 'd-m-Y') }}
                {{ $dataRoute['name'] }}
            </div>
            <div class="content-has-cop">
                <div>
                    @if ($route['allow_payment'] != 1)
                        Không cần thanh toán trước
                    @endif
                </div>
            </div>
        </div>
        <div class="collapse ticket-step-collapse" data-bs-parent="#item-bus-{{ $key }}" id="ticket-step-collapse-{{ $key }}" data-key="{{ $key }}">
            {{-- Load tab step  --}}
            <div class="loading-wrap">
                @include('components._loading');
            </div>
        </div>
        <div class="collapse ticket-detail-collapse" data-bs-parent="#item-bus-{{ $key }}" id="ticket-detail-collapse-{{ $key }}" data-key="{{ $key }}">
            <hr>
            <div class="container ticket-detail-container ps-3 pe-3">
                <ul class="nav nav-pills mb-1 pills-ticket-tab custom-nav" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button aria-controls="pickup-{{ $key }}" aria-selected="false" class="nav-link active" data-bs-target="#pickup-{{ $key }}"
                            data-bs-toggle="pill" id="pickup-tab-{{ $key }}" role="tab" type="button">Điểm đón,
                            trả</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button aria-controls="rating-{{ $key }}" aria-selected="false" class="nav-link rating-tab" data-bs-target="#rating-{{ $key }}"
                            data-bs-toggle="pill" data-company-id="{{ $route['company']['id'] }}" data-key="{{ $key }}" id="rating-tab-{{ $key }}"
                            role="tab" type="button">Đánh
                            giá</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button aria-controls="image-{{ $key }}" aria-selected="false" class="nav-link image-tab" data-bs-target="#image-{{ $key }}"
                            data-bs-toggle="pill" data-company-id="{{ $route['company']['id'] }}" data-key="{{ $key }}" id="thumb-tab-{{ $key }}"
                            role="tab" type="button">Hình ảnh</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button aria-controls="policy-{{ $key }}" aria-selected="false" class="nav-link policy-tab" data-bs-target="#policy-{{ $key }}"
                            data-bs-toggle="pill" data-seat-template-id="{{ $dataRoute['schedules'][0]['seat_template_id'] }}"
                            data-trip-code="{{ $dataRoute['schedules'][0]['trip_code'] }}" id="policy-tab-{{ $key }}"
                            data-refundable="{{$dataRoute['schedules'][0]['refundable']}}" role="tab" type="button">
                            Chính sách</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button aria-controls="tilities-{{ $key }}" aria-selected="false" class="nav-link" data-bs-target="#utilities-{{ $key }}"
                            data-bs-toggle="pill" id="utilities-tab-{{ $key }}"
                            onclick="handleUtilitiesTab({{ $route['company']['id'] }}, {{ $dataRoute['schedules'][0]['seat_template_id'] }})" role="tab"
                            type="button">Tiện
                            ích
                        </button>
                    </li>
                </ul>
                <div class="tab-content ticket-detail-contentTab">
                    <div aria-labelledby="pickup-tab" class="tab-pane fade show active pickup-tab" id="pickup-{{ $key }}" role="tabpanel" tabindex="1">
                        <div class="d-flex flex-column">
                            <div class="fw-bold">Lưu ý</div>
                            <div class="content-note-ticket">Các mốc thời gian đón, trả bên dưới là thời gian dự kiến.
                                Lịch này có thể thay đổi tùy tình hình thưc tế.
                            </div>
                        </div>
                        <div class="d-flex row mt-2">
                            <div class="col-6 d-flex flex-column wrap-point">
                                <div class="fw-bold">Điểm đón</div>
                                <div class="list-group">
                                    @foreach ($pickupData as $i => $pickup)
                                        <div class="list-group-item list-group-item-action list-distance-item" data-key="{{ $i }}"
                                            data-map-lat="{{ $pickup['location']['lat'] ?? '' }}" data-map-lon="{{ $pickup['location']['lon'] ?? '' }}">
                                            <div class="d-flex w-100 justify-content-between">
                                                <h6 class="mb-1">
                                                    @if ($pickup['duration'] != 0)
                                                        {{ getTimeDistance($dataRoute['departure_time'], $pickup['duration']) }}
                                                    @else
                                                        {{ $dataRoute['departure_time'] }}
                                                    @endif
                                                    {{-- <span class="badge text-bg-success">Có trung chuyển</span> --}}
                                                </h6>
                                                <small class="text-muted">
                                                    @if ($pickup['duration'] != 0)
                                                        {{ abs($pickup['duration']) }}'
                                                    @endif
                                                </small>
                                            </div>
                                            <p class="mb-1 custom-width">{{ $pickup['name'] }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-6 d-flex flex-column wrap-point">
                                <div class="fw-bold">Điểm trả</div>
                                <div class="list-group">
                                    @foreach ($dropoffData as $i => $dropoff)
                                        <div class="list-group-item list-group-item-action list-distance-item" data-key="{{ $i }}"
                                            data-map-lat="{{ $dropoff['location']['lat'] ?? '' }}" data-map-lon="{{ $dropoff['location']['lon'] ?? '' }}">
                                            <div class="d-flex w-100 justify-content-between">
                                                <h6 class="mb-1">
                                                    @if ($dropoff['duration'] != 0)
                                                        {{ getTimeDistance($dataRoute['departure_time'], $dropoff['duration']) }}
                                                    @else
                                                        {{ $dataRoute['departure_time'] }}
                                                    @endif
                                                </h6>
                                                <small class="text-muted">
                                                </small>
                                            </div>
                                            <p class="mb-1 custom-width">{{ $dropoff['name'] }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <div aria-labelledby="rating-tab" class="tab-pane fade rating-tab" id="rating-{{ $key }}" role="tabpanel" tabindex="2">
                        {{-- Loading rating tab --}}
                        <div class="d-flex justify-content-center mt-4">
                            <div class="loading-wrap">
                                @include('components._loading');
                            </div>
                        </div>
                    </div>


                    <div aria-labelledby="image-tab" class="tab-pane fade image-tab" id="image-{{ $key }}" role="tabpanel" tabindex="3">
                        <div class="d-flex justify-content-center mt-4">
                            <div class="loading-wrap">
                                @include('components._loading');
                            </div>
                        </div>
                    </div>

                    <div aria-labelledby="policy" class="tab-pane fade policy-tab" id="policy-{{ $key }}" role="tabpanel" tabindex="4">
                        {{-- Loading tab policy --}}
                        <div class="d-flex justify-content-center mt-4">
                            <div class="loading-wrap">
                                @include('components._loading');
                            </div>
                        </div>
                    </div>
                    <div aria-labelledby="utilities-tab" class="tab-pane fade utilities-tab" id="utilities-{{ $key }}" role="tabpanel" tabindex="3">
                        <div class="d-flex flex-column w-100 h-100" id="utilities_{{ $route['company']['id'] }}">

                        </div>
                        <div class="utilities-default d-flex">
                            <div class="icon-text">
                                <i class="fa-regular fa-snowflake"></i>
                                <span>Điều hòa</span>
                            </div>
                            <div class="icon-text">
                                <i class="fa-solid fa-wifi"></i>
                                <span>Free wifi</span>
                            </div>
                            <div class="icon-text">
                                <i aria-hidden="true" class="fa fa-couch"></i>
                                <span>Điều chỉnh ghế ngồi</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if (isset($route['notification']) && count($route['notification']) > 0)
        {{-- modal show notifications by route company --}}
        <div aria-hidden="true" aria-labelledby="modals-noti-route" class="modal fade" id="modals-noti-route" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="d-flex flex-column position-relative">
                        <button aria-label="Close" class="btn-close position-absolute top-0 end-0" data-bs-dismiss="modal" type="button"></button>
                        <div class="conent-warning fw-bold">{{ $route['notification']['label'] }}</div>
                        <div class="conent-warning mt-2 mb-2 p-2">{!! $route['notification']['content'] !!}</div>
                        <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Đã hiểu</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
    @if (isset($route['important_notification']) && count($route['important_notification']) > 0)
        {{-- modal show notifications by route company --}}
        <div aria-hidden="true" aria-labelledby="modals-impotant-noti-route" class="modal fade" id="modals-impotant-noti-route" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="d-flex flex-column position-relative">
                        <button aria-label="Close" class="btn-close position-absolute top-0 end-0" data-bs-dismiss="modal" type="button"></button>
                        <div class="conent-warning fw-bold">{{ $route['important_notification']['label'] }}</div>
                        <div class="conent-warning mt-2 mb-2 p-2">{!! $route['important_notification']['content'] !!}</div>
                        <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Đã hiểu</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
