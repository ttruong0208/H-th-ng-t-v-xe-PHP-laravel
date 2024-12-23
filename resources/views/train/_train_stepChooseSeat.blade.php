<div class="step-content" id="content-step-{{ $key }}" style="display: block;">
    <input name="discount_departure_station" type="hidden" value="{{ $route['discount_departure_station'] }}">
    <input name="discount_arrival_station" type="hidden" value="{{ $route['discount_arrival_station'] }}">
    <input name="train_number" type="hidden" value="{{ $route['train_number'] }}">
    <input name="pickup_time" type="hidden" value="{{ $route['time'] }}">
    <input name="pickup_date" type="hidden" value="{{ $route['date'] }}">
    <input name="pickup_date_code" type="hidden" value="{{ $route['pickup_date'] }}">
    <input name="departure_date" type="hidden" value="{{ $route['departure_date'] }}">
    <input name="train_id" type="hidden" value="{{ (int) $route['train_id'] }}">
    <input name="physical_train_id" type="hidden" value="{{ (int) $route['physical_train_id'] }}">

    <div class="card-body-train">
        <div class="wizard-step-train active-train" id="step-{{ $key }}">
            <div class="trust-message-train">
                <p class="trust-message-text-train"><i class="fas fa-shield-alt mx-2"></i> Sbayvexe cam kết giữ đúng chỗ bạn đã chọn.</p>
            </div>

            <div class="coupon-container-train pt-2 pb-2">
                <div class="locomotive">
                    <div class="boxTrain"> </div>
                    <div class="textTrain">{{ $segments['train_number'] }}</div>
                </div>
                {{-- Khoang tau  --}}
                @foreach ($carriage_list as $i => $carriage)
                    <div class="wrap-coupon-train" data-carriage-name-app="{{ $carriage['carriage_name_app'] }}" data-carriage-number="{{ $carriage['carriage_number'] }}"
                        data-carriage-type-app="{{ $carriage['carriage_type_app'] }}" data-end-point="{{ $route['end_point'] }}" data-id="{{ $carriage['carriage_number'] }}"
                        data-physical-carriage-id="{{ $carriage['physical_carriage_id'] }}" data-start-point="{{ $route['start_point'] }}"
                        data-train-id="{{ $route['train_id'] }}" id="template-seat-train-{{ $i }}">
                        <button class="navigation-button-custom" data-key="{{ $key }}" data-step="1" id="button-step-custom-1-{{ $key }}">
                            <div class="carriage-train">
                                <div class="border-coupon-train ">
                                    <div class="flex-coupon-train">
                                        <div class="count text-center">
                                            <div class="">{{ $carriage['carriage_name_app'] }}</div>
                                        </div>
                                        <div class="text-coupon-train">
                                            <div class="coupon-exp-train">
                                                {{ $carriage['carriage_description'] }}
                                            </div>
                                            <p class="text-coupon-train">{{ $carriage['total_carriage_seats'] }} chỗ -
                                                Từ {{ formatCurrency($carriage['min_price']) }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="row mt-2 mb-2 wrap-route-train">
            <div class="col-md-4 col-sm-12">
                <ol class="list-group list-group-numbered list-group-item-action container-list-user-chooose mt-4">
                    {{-- Load user type  --}}
                </ol>
            </div>
            <div class="col-md-8 col-sm-12 container-steps-train" id="template-seat-{{ $route['train_id'] }}">
                {{-- Load template here  --}}
                <p class="fw-bold">Vui lòng chọn khoang tàu</p>
            </div>
        </div>
    </div>
</div>

<div class="total-amount-train">
    <div class="left-total-amount-train">
        <div class="right-total-amount-train w-100 d-none">
            <div class="selected-seats"> Ghế: <span class="left-seat-train"></span></div>
            <div class="wrap-total-amount-train">
                <div class="text-total-discount d-none"> <span> Giảm giá: </span> <span class="ps-1 right-total-discount-train">-0đ</span></div>
                <div class="text-total-amount"> <span> Tổng cộng:</span> <span class="right-total-train">0đ</span></div>
            </div>
        </div>
        <div>
            <button onclick="navigateStep('next', '{{ $key }}')">Xác nhận <i class="fa-solid fa-arrow-right"></i></button>
        </div>
    </div>
</div>
