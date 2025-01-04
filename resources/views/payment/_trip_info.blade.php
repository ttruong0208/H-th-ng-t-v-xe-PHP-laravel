@php
    $totalSurPickup = session('outbound')['seatTicket']['totalSurPickup'] ?? 0;
    $totalSurDrop = session('outbound')['seatTicket']['totalSurDrop'] ?? 0;
    $surchargeTypePickup = session('outbound')['seatTicket']['surchargeTypePickup'] ?? 0;
    $surchargeTypeDrop = session('outbound')['seatTicket']['surchargeTypeDrop'] ?? 0;

    $returnTotalSurPickup = session('return')['seatTicket']['totalSurPickup'] ?? 0;
    $returnTotalSurDrop = session('return')['seatTicket']['totalSurDrop'] ?? 0;
    $returnSurchargeTypePickup = session('return')['seatTicket']['surchargeTypePickup'] ?? 0;
    $returnSurchargeTypeDrop = session('return')['seatTicket']['surchargeTypeDrop'] ?? 0;

    $totalFare = session()->has('return') ? (session('return')['seatTicket']['totalFare'] ?? 0) + (session('outbound')['seatTicket']['totalFare'] ?? 0) : session('outbound')['seatTicket']['totalFare'] ?? 0;
@endphp
<!--Right top -->
<div class="d-flex justify-content-between bg-white border border-light-subtle rounded-2 w-100 p-3 card-border-radius mb-2">
    <div class="d-flex flex-column gap-3 w-100">
        <div class="d-flex justify-content-between w-100 pointer">
            <div class="fw-bold fs-5 mb-0 text-black">Tạm tính</div>
            <div class="d-flex align-items-center gap-1">
                <p @if (session()->has('return')) data-total-fare-return="{{ session('return')['seatTicket']['totalFare'] ?? 0 }}" 
                        data-return-surcharge-pickup={{ $returnTotalSurPickup }} data-return-surcharge-dropoff={{ $returnTotalSurDrop }}
                        data-return-surcharge-pickup-type={{ $returnSurchargeTypePickup }} data-return-surcharge-dropoff-type={{ $returnSurchargeTypeDrop }}
                        data-ticket-fare-return="{{ array_sum(array_column(session('return')['seatTicket']['seatList'], 'fareSeat')) }}" @endif
                    class="fw-bold fs-5 mb-0" data-ticket-fare-outbound="{{ array_sum(array_column(session('outbound')['seatTicket']['seatList'], 'fareSeat')) }}" data-total-fare-outbound="{{ session('outbound')['seatTicket']['totalFare'] }}" data-surcharge-pickup={{ $totalSurPickup }} data-surcharge-dropoff={{ $totalSurDrop }} data-surcharge-pickup-type={{ $surchargeTypePickup }}
                    data-surcharge-dropoff-type={{ $surchargeTypeDrop }} id="totalFateAll">
                    {{ number_format($totalFare, 0, ',', '.') }} đ
                </p>
                <i class="fa-solid fa-angle-down p-1" id="totalAmount"></i>
            </div>
        </div>

        <div class="d-flex flex-column gap-2 d-none" id="showTotalAmount">
            <div class="d-flex justify-content-between">
                <div class="label color--darkness text-giave-tt">Giá vé</div>
                <div class="">
                    {{-- Giá tiền chuyến đi --}}
                    <div class="label color--darkness text-giave-tt">Chi tiết giá vé chuyến đi</div>
                    @foreach (session('outbound')['seatTicket']['seatList'] as $key => $val)
                        <p class="mb-0 "><span class="badge text-bg-primary">Chuyến đi</span> {{ formatCurrency($val['fareSeat']) }} x 1 vé</p>
                    @endforeach
                    {{-- Hiển thị giá tiền phụ thu chuyến đi --}}
                    <p class="mb-0 surcharge {{ isset($totalSurPickup) && $totalSurPickup > 0 ? '' : 'd-none' }}">
                        <span class="badge text-bg-warning">Phụ thu điểm đón</span>
                        <span id="totalSurPickupOutBound">{{ formatCurrency($totalSurPickup) }}</span>
                    </p>
                    <p class="mb-0 surcharge {{ isset($totalSurDrop) && $totalSurDrop > 0 ? '' : 'd-none' }}">
                        <span class="badge text-bg-warning">Phụ thu điểm trả</span>
                        <span id="totalSurDropOutBound">{{ formatCurrency($totalSurDrop) }}</span>
                    </p>
                    {{-- Giá tiền chuyến về --}}
                    @if (!empty(session('return')))
                        <div class="label color--darkness text-giave-tt mt-3">Chi tiết giá vé chuyến về</div>
                        @foreach (session('return')['seatTicket']['seatList'] as $key => $val)
                            <p class="mb-0 "><span class="badge text-bg-info">Chuyến về</span> {{ formatCurrency($val['fareSeat']) }} x 1 vé</p>
                        @endforeach
                    @endif
                    {{-- Hiển thị giá tiền phụ thụ chuyến về  --}}
                    <p class="mb-0 return-surcharge {{ isset($returnTotalSurPickup) && $returnTotalSurPickup ? '' : 'd-none' }}">
                        <span class="badge text-bg-warning">Phụ thu điểm đón</span>
                        <span id="totalSurPickupReturn">{{ formatCurrency($returnTotalSurPickup) }}</span>
                    </p>
                    <p class="mb-0 return-surcharge {{ isset($returnTotalSurDrop) && $returnTotalSurDrop ? '' : 'd-none' }}">
                        <span class="badge text-bg-warning"> Phụ thu điểm trả</span>
                        <span id="totalSurDropReturn">{{ formatCurrency($returnTotalSurDrop) }}</span>
                    </p>
                </div>
            </div>
            <div class="surcharge-type-pick fst-italic {{ isset($surchargeTypePickup) && $totalSurPickup > 0 && $surchargeTypePickup == 1 ? '' : 'd-none' }}" style="font-size: 13px">
                • Số tiền <b>phụ thu điểm đón của chuyến đi</b> sẽ được Nhà xe phụ thu khi lên xe.
            </div>
            <div class="surcharge-type-drop fst-italic {{ isset($surchargeTypeDrop) && $totalSurDrop > 0 && $surchargeTypeDrop == 1 ? '' : 'd-none' }}" style="font-size: 13px">
                • Số tiền <b>phụ thu điểm trả của chuyến đi</b> sẽ được Nhà xe phụ thu khi lên xe.
            </div>
            <div class="return-surcharge-type-pick fst-italic {{ isset($returnSurchargeTypePickup) && $returnTotalSurPickup > 0 && $returnSurchargeTypePickup == 1 ? '' : 'd-none' }}" style="font-size: 13px">
                • Số tiền <b>phụ thu điểm đón của chuyến về</b> sẽ được Nhà xe phụ thu khi lên xe.
            </div>
            <div class="return-surcharge-type-drop fst-italic {{ isset($returnSurchargeTypeDrop) && $returnTotalSurDrop > 0 && $returnSurchargeTypeDrop == 1 ? '' : 'd-none' }}" style="font-size: 13px">
                • Số tiền <b>phụ thu điểm trả của chuyến về</b> sẽ được Nhà xe phụ thu khi lên xe.
            </div>
        </div>
    </div>
</div>
<!--Right bottom -->
@if (session()->has('outbound'))
    <!--Right bottom -->
    <div class="d-flex justify-content-between bg-white border border-light-subtle rounded-2 w-100 p-3 card-border-radius mb-2 mt-2 outbound">
        <div class="d-flex flex-column gap-3 w-100">
            <div class="fw-bold fs-5 mb-0 text-black">Thông tin chuyến đi</div>
            <div class="d-flex flex-column gap-3">
                <div class="d-flex flex-column align-items-center bg-white border border-light-subtle rounded-2 w-100">
                    <div aria-controls="tripDetailsRight" class="d-flex w-100 p-2 gap-3 border-bottom align-items-center justify-content-between pointer" data-bs-target="#tripDetailsRight" data-bs-toggle="offcanvas">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-bus-simple p-1"></i>
                            <p class="fw-bold mb-0" style="font-size: 12px;">
                                {{ formatDateTime(session('outbound')['seatMap']['departure_time'], 'D, d/m/Y', 0, 0, 'vi') }}
                            </p>
                            <div class="d-flex align-items-center">
                                <img alt="people_alt_black_icon" data-src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/people_alt_black_24dp.svg" height="16" src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/people_alt_black_24dp.svg" width="16">
                                <p class="fw-normal mb-0 ms-1 ml-2" style="font-size: 12px;">
                                    {{ count(session('outbound')['seatTicket']['seatList']) }}</p>
                            </div>
                        </div>
                        <div>
                            <p class="fw-bold mb-0 text-decoration-underline text-primary" style="font-size: 12px; line-height: 16px; letter-spacing: 0;">
                                Chi tiết
                            </p>
                        </div>
                    </div>
                    <div class="d-flex flex-column w-100  gap-3" style="padding: 0px 12px 12px;">
                        <div class="d-flex align-items-center w-100 gap-3 {{ !isset($isPayment) ? 'border-bottom' : '' }} pointer" style="padding: 10px 0px;">
                            <div>
                                <img alt="{{ session('outbound')['company'][0]['alt']['vi'] }}" title="{{ session('outbound')['company'][0]['title']['vi'] }}" src="{{ session('outbound')['company'][0]['files']['1000x600'] }}" style="width: 58px;height: 36px; border-radius: 4px;">
                            </div>
                            <div class="d-grid align-items-center p-0 flex-grow-1 row-gap-1">
                                <p class="mb-0 fw-semibold" style="font-size: 14px;">
                                    {{ session('outbound')['seatMap']['company_name'] }}
                                </p>
                                <p class="mb-0" style="font-size: 10px; line-height: 12px;">
                                    {{ session('outbound')['seatMap']['name'] }}
                                </p>
                            </div>
                        </div>
                        @if (!isset($isPayment))
                            <div class="d-flex position-relative w-100">
                                <div class="mx-auto d-grid w-100">
                                    <div aria-controls="changeRight" class="d-flex pointer d-flex-pointer" data-bs-target="#changeRight" data-bs-toggle="offcanvas">
                                        <div class="d-flex flex-column justify-content-between">
                                            <div class="text-nowrap mx-auto text-center">
                                                <p class="fw-bold mb-0 time-pickup">
                                                    {{ formatDateTime(session('outbound')['selectedPickupPoint']['real_time'] ?? session('outbound')['selectedTranferPoint']['real_time'], 'H:i (d/m)') }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column justify-content-between">
                                            <div class="d-flex flex-column justify-content-between mx-auto" style="padding: 0px 16px 4px; width: 44px;">
                                                <img alt="pickup-icon" data-src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/pickup_vex_blue_24dp.svg" height="12" src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/pickup_vex_blue_24dp.svg" width="12">
                                            </div>
                                            <div class="d-flex">
                                                <div class="border-end border-light" style="border-width: 1px;">
                                                </div>
                                                <div class="border-start border-light" style="border-width: 1px;">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex gap-2 mx-auto justify-content-between w-100">
                                            <div class="d-flex flex-column w-100  flex-column-wrap">
                                                <p class="fw-bold mb-1 lh-1 name-pickup" style="font-size: 12px;">
                                                    {{ session('outbound')['selectedPickupPoint']['name'] ?? session('outbound')['selectedTranferPoint']['name'] }}
                                                </p>
                                                <p class="text-muted mb-0 address-pickup" style="font-size: 10px; line-height: 12px;">
                                                    {{ session('outbound')['selectedPickupPoint']['areaDetail']['address'] ?? session('outbound')['selectedTranferPoint']['areaDetail']['address'] }},
                                                    {{ session('outbound')['selectedPickupPoint']['areaDetail']['city_name'] ?? session('outbound')['selectedTranferPoint']['areaDetail']['city_name'] }}
                                                </p>
                                            </div>
                                            <div class="d-flex justify-content-center text-nowrap">
                                                <p class="fw-bold text-primary mb-0" style="font-size: 12px;line-height: 16px; letter-spacing: 0; text-decoration: underline; text-underline-offset: 2px; word-break: normal;">
                                                    Thay đổi</p>
                                            </div>
                                        </div>
                                    </div>
                                    <!--end row -->
                                    <div aria-controls="changeRight" class="d-flex pointer d-flex-pointer mt-2" data-bs-target="#changeRight" data-bs-toggle="offcanvas">
                                        <div class="d-flex flex-column justify-content-between">
                                            <div class="text-nowrap mx-auto text-center">
                                                <p class="fw-bold mb-0 time-drop">
                                                    {{ formatDateTime(session('outbound')['selectedDropPoint']['real_time'] ?? session('outbound')['selectedTranferArrivePoint']['real_time'], 'H:i (d/m)') }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column justify-content-between">
                                            <div class="d-flex">
                                                <div class="border-end border-light" style="border-width: 1px;">
                                                </div>
                                                <div class="border-start border-light" style="border-width: 1px;">
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column justify-content-between mx-auto" style="padding: 4px 16px 16px;">
                                                <img alt="dropoff-icon" data-src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/dropoff_semantic_negative_12dp.svg" height="12" src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/dropoff_semantic_negative_12dp.svg" width="12">
                                            </div>
                                        </div>
                                        <div class="d-flex gap-2 mx-auto justify-content-between w-100">
                                            <div class="d-flex flex-column w-100 flex-column-wrap">
                                                <p class="fw-bold mb-1 lh-1 name-drop" style="font-size: 12px;">
                                                    {{ session('outbound')['selectedDropPoint']['name'] ?? session('outbound')['selectedTranferArrivePoint']['name'] }}
                                                </p>
                                                <p class="text-muted mb-0 address-drop" style="font-size: 10px; line-height: 12px;">
                                                    {{ session('outbound')['selectedDropPoint']['areaDetail']['address'] ?? session('outbound')['selectedTranferArrivePoint']['areaDetail']['address'] }},
                                                    {{ session('outbound')['selectedDropPoint']['areaDetail']['city_name'] ?? session('outbound')['selectedTranferArrivePoint']['areaDetail']['city_name'] }}
                                                </p>
                                            </div>
                                            <div class="d-flex justify-content-center text-nowrap">
                                                <p aria-controls="changeLeft" class="fw-bold text-primary mb-0" data-bs-target="#changeLeft" data-bs-toggle="offcanvas" style="font-size: 12px; line-height: 16px; letter-spacing: 0; text-decoration: underline; text-underline-offset: 2px; word-break: normal;">
                                                    Thay đổi</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
@if (session()->has('return'))
    <!--Right bottom -->
    <div class="d-flex justify-content-between bg-white border border-light-subtle rounded-2 w-100 p-3 card-border-radius mb-2 mt-2 return">
        <div class="d-flex flex-column gap-3 w-100">
            <div class="fw-bold fs-5 mb-0 text-black">Thông tin chuyến về</div>
            <div class="d-flex flex-column gap-3">
                <div class="d-flex flex-column align-items-center bg-white border border-light-subtle rounded-2 w-100">
                    <div aria-controls="tripDetailsRightReturn" class="d-flex w-100 p-2 gap-3 border-bottom align-items-center justify-content-between pointer" data-bs-target="#tripDetailsRightReturn" data-bs-toggle="offcanvas">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-bus-simple p-1"></i>
                            <p class="fw-bold mb-0" style="font-size: 12px;">
                                {{ formatDateTime(session('return')['seatMap']['departure_time'], 'D, d/m/Y', 0, 0, 'vi') }}
                            </p>
                            <div class="d-flex align-items-center">
                                <img alt="people_alt_black_icon" data-src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/people_alt_black_24dp.svg" height="16" src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/people_alt_black_24dp.svg" width="16">
                                <p class="fw-normal mb-0 ms-1 ml-2" style="font-size: 12px;">
                                    {{ count(session('return')['seatTicket']['seatList']) }}</p>
                            </div>
                        </div>
                        <div>
                            <p class="fw-bold mb-0 text-decoration-underline text-primary" style="font-size: 12px; line-height: 16px; letter-spacing: 0;">
                                Chi tiết
                            </p>
                        </div>
                    </div>
                    <div class="d-flex flex-column w-100  gap-3" style="padding: 0px 12px 12px;">
                        <div class="d-flex align-items-center w-100 gap-3 {{ !isset($isPayment) ? 'border-bottom' : '' }} pointer" style="padding: 10px 0px;">
                            <div>
                                <img alt="{{ session('return')['company'][0]['alt']['vi'] }}" title="{{ session('return')['company'][0]['title']['vi'] }}" src="{{ session('return')['company'][0]['files']['1000x600'] }}" style="width: 58px;height: 36px; border-radius: 4px;">
                            </div>
                            <div class="d-grid align-items-center p-0 flex-grow-1 row-gap-1">
                                <p class="mb-0 fw-semibold" style="font-size: 14px;">
                                    {{ session('return')['seatMap']['company_name'] }}
                                </p>
                                <p class="mb-0" style="font-size: 10px; line-height: 12px;">
                                    {{ session('return')['seatMap']['name'] }}
                                </p>
                            </div>
                        </div>
                        @if (!isset($isPayment))
                            <div class="d-flex position-relative w-100">
                                <div class="mx-auto d-grid w-100">
                                    <div aria-controls="changeRightReturn" class="d-flex pointer d-flex-pointer" data-bs-target="#changeRightReturn" data-bs-toggle="offcanvas">
                                        <div class="d-flex flex-column justify-content-between">
                                            <div class="text-nowrap mx-auto text-center">
                                                <p class="fw-bold mb-0 time-pickup">
                                                    {{ formatDateTime(session('return')['selectedPickupPoint']['real_time'] ?? session('return')['selectedTranferPoint']['real_time'], 'H:i (d/m)') }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column justify-content-between">
                                            <div class="d-flex flex-column justify-content-between mx-auto" style="padding: 0px 16px 4px; width: 44px;">
                                                <img alt="pickup-icon" data-src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/pickup_vex_blue_24dp.svg" height="12" src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/pickup_vex_blue_24dp.svg" width="12">
                                            </div>
                                            <div class="d-flex">
                                                <div class="border-end border-light" style="border-width: 1px;">
                                                </div>
                                                <div class="border-start border-light" style="border-width: 1px;">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex gap-2 mx-auto justify-content-between w-100">
                                            <div class="d-flex flex-column w-100  flex-column-wrap">
                                                <p class="fw-bold mb-1 lh-1 name-pickup" style="font-size: 12px;">
                                                    {{ session('return')['selectedPickupPoint']['name'] ?? session('return')['selectedTranferPoint']['name'] }}
                                                </p>
                                                <p class="text-muted mb-0 address-pickup" style="font-size: 10px; line-height: 12px;">
                                                    {{ session('return')['selectedPickupPoint']['areaDetail']['address'] ?? session('return')['selectedTranferPoint']['areaDetail']['address'] }},
                                                    {{ session('return')['selectedPickupPoint']['areaDetail']['city_name'] ?? session('return')['selectedTranferPoint']['areaDetail']['city_name'] }}
                                                </p>
                                            </div>
                                            <div class="d-flex justify-content-center text-nowrap">
                                                <p class="fw-bold text-primary mb-0" style="font-size: 12px;line-height: 16px; letter-spacing: 0; text-decoration: underline; text-underline-offset: 2px; word-break: normal;">
                                                    Thay đổi</p>
                                            </div>
                                        </div>
                                    </div>
                                    <!--end row -->
                                    <div aria-controls="changeRightReturn" class="d-flex pointer d-flex-pointer mt-2" data-bs-target="#changeRightReturn" data-bs-toggle="offcanvas">
                                        <div class="d-flex flex-column justify-content-between">
                                            <div class="text-nowrap mx-auto text-center">
                                                <p class="fw-bold mb-0 time-drop">
                                                    {{ formatDateTime(session('return')['selectedDropPoint']['real_time'] ?? session('return')['selectedTranferArrivePoint']['real_time'], 'H:i (d/m)') }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column justify-content-between">
                                            <div class="d-flex">
                                                <div class="border-end border-light" style="border-width: 1px;">
                                                </div>
                                                <div class="border-start border-light" style="border-width: 1px;">
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column justify-content-between mx-auto" style="padding: 4px 16px 16px;">
                                                <img alt="dropoff-icon" data-src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/dropoff_semantic_negative_12dp.svg" height="12" src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/dropoff_semantic_negative_12dp.svg" width="12">
                                            </div>
                                        </div>
                                        <div class="d-flex gap-2 mx-auto justify-content-between w-100">
                                            <div class="d-flex flex-column w-100 flex-column-wrap">
                                                <p class="fw-bold mb-1 lh-1 name-drop" style="font-size: 12px;">
                                                    {{ session('return')['selectedDropPoint']['name'] ?? session('return')['selectedTranferArrivePoint']['name'] }}
                                                </p>
                                                <p class="text-muted mb-0 address-drop" style="font-size: 10px; line-height: 12px;">
                                                    {{ session('return')['selectedDropPoint']['areaDetail']['address'] ?? session('return')['selectedTranferArrivePoint']['areaDetail']['address'] }},
                                                    {{ session('return')['selectedDropPoint']['areaDetail']['city_name'] ?? session('return')['selectedTranferArrivePoint']['areaDetail']['city_name'] }}
                                                </p>
                                            </div>
                                            <div class="d-flex justify-content-center text-nowrap">
                                                <p aria-controls="changeLeftReturn" class="fw-bold text-primary mb-0" data-bs-target="#changeLeftReturn" data-bs-toggle="offcanvas" style="font-size: 12px; line-height: 16px; letter-spacing: 0; text-decoration: underline; text-underline-offset: 2px; word-break: normal;">
                                                    Thay đổi</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
