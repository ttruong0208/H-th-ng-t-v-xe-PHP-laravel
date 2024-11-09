<div class="steps-container-train">
    <div id="step-{{ $key }}" class="step-train step-active navigation-step navigation-step-active">
        <div class="step-icon-train step-icon-n step-content2">1</div>
        Chỗ mong muốn
    </div>
</div>

<div id="content-step-{{ $key }}" class="step-content" style="display: block;">
    <div class="card-body-train">
        <div id="step-{{ $key }}" class="wizard-step-train active-train">
            <div class="trust-message-train">
                <p class="trust-message-text-train"><i class="fas fa-shield-alt mx-2"></i> Vexere cam kết giữ đúng chỗ
                    bạn đã chọn.</p>
            </div>

            <div class="coupon-container-train pt-2 pb-2">
                <div class="locomotive">
                    <div class="boxTrain"> </div>
                    <div class="textTrain">SE6</div>
                </div>
                {{-- Khoang tau  --}}
                @foreach ($carriage_list as $i => $carriage)
                    <div class="wrap-coupon-train" id="template-seat-train-{{ $i }}"
                        data-id="{{ $carriage['carriage_number'] }}" data-train-id="{{ $route['train_id'] }}" data-start-point="{{ $route['start_point'] }}" data-end-point="{{ $route['end_point']}}"
                        data-physical-carriage-id="{{ $carriage['physical_carriage_id'] }}" data-carriage-number="{{ $carriage['carriage_number'] }}">
                        <button id="button-step-custom-1-{{ $key }}" class="navigation-button-custom"
                            data-key="{{ $key }}" data-step="1">
                            <div class="carriage-train">
                                <div class="border-coupon-train ">
                                    <div class="flex-coupon-train">
                                        <div class="count text-center">
                                            <div class="">{{ $carriage['carriage_number'] }}</div>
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
        <div class="container-steps-train" id="template-seat-{{ $route['train_id'] }}">
            {{-- Load template here  --}}
            <p class="fw-bold">Vui lòng chọn khoang tàu</p>
        </div>
    </div>
</div>

<div class="total-amount-train">
    <div class="left-total-amount-train">
        <button onclick="navigateStep('previous', '{{ $key }}')"><i class="fa-solid fa-arrow-left"></i> Quay lại</button>
        <div>
            <button onclick="navigateStep('next', '{{ $key }}')">Tiếp tục <i class="fa-solid fa-arrow-right"></i></button>
        </div>
    </div>  
    <div class="right-total-amount-train ">
        <span class="selected-seats"> Ghế: <span class="left-seat-train"></span></span>
        <div class="text-total-amout"> <span> Tổng cộng: </span><span class="right-total-train">0đ</span>
        </div>
    </div>
</div>

