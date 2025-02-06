<!---------------------------------- Drawer ---------------------------------->
@if (session()->has('outbound'))
    <!-- Chi tiết chuyến đi-->
    <div aria-labelledby="tripDetailsRightLabel" class="offcanvas offcanvas-end outbound" id="tripDetailsRight" style="width: 560px;" tabindex="-1">
        <div class="d-flex flex-row align-items-center" style="min-height: 70px; padding: 16px; background-color: #f37539;">
            <div aria-label="Close" class="pointer text-white" data-bs-dismiss="offcanvas" style="width: 24px; height: 24px;">
                <i class="fa-solid fa-angle-left p-1"></i>
            </div>
            <div class="d-flex ms-3" style="flex: 1 1 0%;">
                <div class="d-flex flex-column w-100 justify-content-start mb-1 pt-1">
                    <div class="d-flex flex-row">
                        <p class="  mb-0 text-white fw-bold" style="line-height: 24px; letter-spacing: 0px;">
                            {{ $seatMap['company_name'] }}
                        </p>
                    </div>
                    <div class="d-flex align-items-center">
                        <p class="fw-normal text-nowrap text-white mb-0" style="font-size: 14px; line-height: 20px; letter-spacing: 0px;">
                            <span class="fw-medium">{{ formatDateTime($seatMap['departure_time'], 'H:i • D, d/m/Y', 0, 0, 'vi') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <!-- end headrer -->
        <div class="d-flex flex-column h-100 overflow-auto" style="z-index: 2000; scrollbar-width: none;">
            <div class="align-items-center bg-white pointer w-100">
                <div class="d-grid gap-3 p-4">
                    <div class="d-grid gap-2">
                        <div class="d-flex justify-content-between gap-5">
                            <p class="fw-normal text-nowrap mb-0" style="line-height: 20px; letter-spacing: 0px;">
                                Tuyến</p>
                            <span class="fw-medium text-end mb-0 " style="font-size: 14px;
                                line-height: 20px;">
                                {{ $seatInfo['bus_from_place'] }} - {{ $seatInfo['bus_to_place'] }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between gap-5">
                            <p class="fw-normal text-nowrap mb-0" style="line-height: 20px; letter-spacing: 0px;">
                                Nhà xe
                            </p>
                            <span class="fw-medium text-end mb-0" style="font-size: 14px; line-height: 20px;">
                                {{ $seatMap['company_name'] }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between gap-5">
                            <p class="fw-normal text-nowrap mb-0" style="line-height: 20px; letter-spacing: 0px;">
                                Chuyến
                            </p>
                            <span class="fw-medium text-end mb-0" style="font-size: 14px; line-height: 20px;">
                                {{ formatDateTime($seatMap['departure_time'], 'H:i • D, d/m/Y', 0, 0, 'vi') }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between gap-5">
                            <p class="fw-normal text-nowrap mb-0" style="line-height: 20px; letter-spacing: 0px;">
                                Loại xe
                            </p>
                            <span class="fw-medium text-end mb-0" style="font-size: 14px; line-height: 20px;">
                                {{ $seatMap['name'] }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between gap-5">
                            <p class="fw-normal text-nowrap mb-0" style="line-height: 20px; letter-spacing: 0px;">
                                Số lượng
                            </p>
                            <span class="fw-medium text-end mb-0" data-seat-count="{{ count($seatTicket['seatList']) }}" id="seat-count-outbound"
                                style="font-size: 14px; line-height: 20px;">
                                {{ count($seatTicket['seatList']) }} vé
                            </span>
                        </div>
                        @if ($seatInfo['unchoosable'] != 1)
                            <div class="w-100">
                                <div class="d-flex justify-content-between w-100 pointer">
                                    <p class="fw-normal text-nowrap mb-0" style="line-height: 20px; letter-spacing: 0px;">
                                        Mã ghế/ giường
                                    </p>
                                    {{-- <img alt="icon-expand-less" class="icon-expand-less ls-is-cached lazyloaded"
                                        data-src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/expand_less.svg" height="20"
                                        src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/expand_less.svg" width="20"> --}}
                                    <div class="d-flex align-items-center gap-sm-1 pointer">
                                        <p class="fw-bold mb-0" style="font-size: 14px;  line-height: 20px; letter-spacing: 0px">
                                        <div class="fw-bold">{{ implode(', ', array_keys($seatTicket['seatList'])) }}</div>
                                        </p>
                                        <img alt="icon-expand-less" class="icon-expand-less ls-is-cached lazyloaded"
                                            data-src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/expand_less.svg" height="20"
                                            src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/expand_less.svg" width="20">
                                    </div>
                                </div>
                                <div class="d-flex flex-column gap-2 mt-2 overflow-auto">
                                    <div class="d-flex justify-content-end">
                                        <p class="fw-normal mb-0" style="line-height: 20px; letter-spacing: 0px;font-size: 14px;">
                                            {{ $seatMap['vehicle']['seat_type'] !== 1 ? 'Giường' : 'Ghế' }}:
                                            <span>{{ implode(', ', array_keys($seatTicket['seatList'])) }}</span>
                                        </p>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-evenly overflow-auto text-center py-1">
                                    @if (count($seatTemplateMap) > 0)
                                        @foreach ($seatTemplateMap as $i => $coach)
                                            <div class="wrap-coach">
                                                <div class="mb-2 mt-2">
                                                    <span>{{ $coach['coach_name'] }}</span>
                                                </div>
                                                <div class="coach">
                                                    <table>
                                                        <tbody>
                                                            @for ($row = 1; $row <= $coach['num_rows']; $row++)
                                                                <tr class="coach-row">
                                                                    @for ($col = 1; $col <= $coach['num_cols']; $col++)
                                                                        @php
                                                                            // Tìm ghế tại vị trí hàng và cột tương ứng
                                                                            $seat = collect($coach['seats'])->firstWhere(function ($s) use ($row, $col) {
                                                                                return $s['row_num'] == $row && $s['col_num'] == $col;
                                                                            });
                                                                        @endphp
                                                                        @if (isset($seat['is_available']) && $seat['is_available'] == false)
                                                                            <td class="seat">
                                                                                <div class="seat-choose-item seat-container"
                                                                                    data-disabled="{{ $seat['is_available'] ? 'false' : 'true' }}">
                                                                                    {!! renderSeat($seatMap['vehicle']['seat_type'], 'unselected') !!}
                                                                                </div>
                                                                            </td>
                                                                        @elseif ($seat)
                                                                            @if (in_array($seat['seat_code'], array_keys($seatTicket['seatList'])))
                                                                                <td class="seat">
                                                                                    <div class="seat-choose-item seat-container seat-selected"
                                                                                        data-disabled="{{ $seat['is_available'] ? 'false' : 'true' }}">
                                                                                        {!! renderSeat($seatMap['vehicle']['seat_type'], $seat['seat_code']) !!}
                                                                                    </div>
                                                                                </td>
                                                                            @else
                                                                                <td class="seat">
                                                                                    <div class="seat-choose-item seat-container"
                                                                                        data-disabled="{{ $seat['is_available'] ? 'false' : 'true' }}">
                                                                                        {!! renderSeat($seatMap['vehicle']['seat_type'], $seat['seat_code']) !!}
                                                                                    </div>
                                                                                </td>
                                                                            @endif
                                                                        @else
                                                                            <td class="seat">
                                                                                <div class="seat-choose-item  seat-none" data-disabled="true"
                                                                                    style="background-color: transparent;">
                                                                                    <!-- Trường hợp không có ghế -->
                                                                                </div>
                                                                            </td>
                                                                        @endif
                                                                    @endfor
                                                                </tr>
                                                            @endfor
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        @endif
                        <div class="w-100">
                            <div class="d-flex justify-content-between w-100 pointer" id="totalAmountModal">
                                <p class="fw-normal text-nowrap mb-0" style="line-height: 20px; letter-spacing: 0px;">
                                    Tạm tính
                                </p>
                                <div class="d-flex align-items-center gap-sm-1">
                                    <p class="fw-bold mb-0" id="totalFateAllOutbound" style="font-size: 14px;  line-height: 20px; letter-spacing: 0px">
                                        {{ number_format($seatTicket['totalFare'], 0, ',', '.') }} đ
                                    </p>
                                    {{-- <img alt="icon-expand-less" height="20" src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/expand_less.svg" width="20"> --}}
                                </div>
                            </div>

                            <div class="pt-2 d-none" id="showTotalAmountModal">
                                <div class="d-flex justify-content-between">
                                    <p class="label color--darkness">Giá vé</p>
                                    <div class="d-flex flex-column">
                                        @foreach ($seatTicket['seatList'] as $seat)
                                            <div class="text-end">
                                                <p class="mb-0 fw-medium">{{ $seat['fareSeat'] }}đ x 1</p>
                                                <p class="mb-0" style="font-size: 12px;color: rgb(133, 133, 133) !important;">Mã
                                                    ghế/giường: {{ $seat['seatCode'] }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                {{-- <div class="d-flex justify-content-between mt-1">
                                    <p class="label color--darkness">Bảo hiểm chuyến đi</p>
                                    <div class="text-end">
                                        <p class="mb-0">60.000đ đ</p>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                        <div aria-controls="changeRight" class="d-flex flex-column gap-2" data-bs-target="#changeRight" data-bs-toggle="offcanvas">
                            <div class="d-flex justify-content-between">
                                <div class="d-flex gap-1 align-items-center">
                                    <img alt="pickup-icon" data-src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/pickup_vex_blue_24dp.svg" height="16"
                                        src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/pickup_vex_blue_24dp.svg" width="16">
                                    <p class="mb-0 fw-bold" style="line-height: 20px; letter-spacing: 0px;">
                                        Điểm đón
                                    </p>
                                </div>
                                @if (!isset($isPayment))
                                    <p class="fw-bold mb-0 text-decoration-underline lh-sm text-primary pointer">
                                        Thay đổi
                                    </p>
                                @endif
                            </div>
                            @php
                                $pickupState = $selectedPickupPoint['areaDetail']['state_name'] ?? $selectedTranferPoint['areaDetail']['state_name'];
                                $pickupName = $selectedPickupPoint['name'] ?? $selectedTranferPoint['name'];
                                $pickupAddress = $selectedPickupPoint['areaDetail']['address'] ?? $selectedTranferPoint['areaDetail']['address'];
                                $pickupCity = $selectedPickupPoint['areaDetail']['city_name'] ?? $selectedTranferPoint['areaDetail']['city_name'];
                                $pickupNote = $selectedPickupPoint['note'] ?? $selectedTranferPoint['note'];

                                $pickupSurchargeText = '';
                                if (isset($selectedPickupPoint['surcharge']) && $selectedPickupPoint['surcharge'] > 0) {
                                    $pickupSurchargeText = $selectedPickupPoint['surcharge_type'] == 1 ? 'Nhà xe phụ thu' : 'VXR phụ thu';
                                } elseif (isset($selectedTranferPoint['surcharge']) && $selectedTranferPoint['surcharge'] > 0) {
                                    $pickupSurchargeText = $selectedTranferPoint['surcharge_type'] == 1 ? 'Nhà xe phụ thu' : 'VXR phụ thu';
                                }

                                $pickupSurchargeClass =
                                    (isset($selectedPickupPoint['surcharge']) && $selectedPickupPoint['surcharge'] > 0) ||
                                    (isset($selectedTranferPoint['surcharge']) && $selectedTranferPoint['surcharge'] > 0)
                                        ? 'd-block'
                                        : 'd-none';
                                $pickupTime = formatDateTime($selectedPickupPoint['real_time'] ?? $selectedTranferPoint['real_time'], 'H:i d/m/Y');
                            @endphp
                            <div class="gap-1 d-flex flex-column mb-0 outbound">
                                <p class="mb-0 fw-normal" style="line-height: 20px; letter-spacing: 0px;">
                                    {{ $pickupState }}
                                </p>
                                <p class="mb-0 fw-normal name-pickup" style="line-height: 20px; letter-spacing: 0px;">
                                    {{ $pickupName }}
                                </p>
                                <p class="mb-0 fw-normal mb-0 text-secondary address-pickup" style="line-height: 20px; letter-spacing: 0px;">
                                    {{ $pickupAddress }}, {{ $pickupCity }}
                                </p>
                                <p class="mb-0 fw-normal mb-0 text-secondary note-pickup" style="line-height: 20px; letter-spacing: 0px;">
                                    {{ $pickupNote }}
                                </p>
                                <span class="badge text-bg-warning surcharge-pickup {{ $pickupSurchargeClass }}" style="width: min-content;">
                                    {{ $pickupSurchargeText }}
                                </span>
                                <span class="fw-medium mb-0" style="font-size: 14px; line-height: 20px;">
                                    Dự kiến đón lúc:
                                    <span class="time-pickup">{{ $pickupTime }}</span>
                                </span>
                            </div>
                        </div>
                        <div aria-controls="changeLeft" class="d-flex flex-column gap-2" data-bs-target="#changeLeft" data-bs-toggle="offcanvas">
                            <div class="d-flex justify-content-between">
                                <div class="d-flex gap-1 align-items-center">
                                    <img alt="dropoff-icon" data-src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/dropoff_semantic_negative_12dp.svg" height="16"
                                        src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/dropoff_semantic_negative_12dp.svg" width="16">
                                    <p class="mb-0   fw-bold" style="line-height: 20px; letter-spacing: 0px;">
                                        Điểm trả
                                    </p>
                                </div>
                                @if (!isset($isPayment))
                                    <p class="fw-bold mb-0 text-decoration-underline lh-sm text-primary pointer">
                                        Thay đổi
                                    </p>
                                @endif
                            </div>
                            @php
                                $dropState = $selectedDropPoint['areaDetail']['state_name'] ?? $selectedTranferArrivePoint['areaDetail']['state_name'];
                                $dropName = $selectedDropPoint['name'] ?? $selectedTranferArrivePoint['name'];
                                $dropAddress = $selectedDropPoint['areaDetail']['address'] ?? $selectedTranferArrivePoint['areaDetail']['address'];
                                $dropCity = $selectedDropPoint['areaDetail']['city_name'] ?? $selectedTranferArrivePoint['areaDetail']['city_name'];
                                $dropNote = $selectedDropPoint['note'] ?? $selectedTranferArrivePoint['note'];

                                $dropSurchargeText = '';
                                if (isset($selectedDropPoint['surcharge']) && $selectedDropPoint['surcharge'] > 0) {
                                    $dropSurchargeText = $selectedDropPoint['surcharge_type'] == 1 ? 'Nhà xe phụ thu' : 'VXR phụ thu';
                                } elseif (isset($selectedTranferArrivePoint['surcharge']) && $selectedTranferArrivePoint['surcharge'] > 0) {
                                    $dropSurchargeText = $selectedTranferArrivePoint['surcharge_type'] == 1 ? 'Nhà xe phụ thu' : 'VXR phụ thu';
                                }

                                $dropSurchargeClass =
                                    (isset($selectedDropPoint['surcharge']) && $selectedDropPoint['surcharge'] > 0) ||
                                    (isset($selectedTranferArrivePoint['surcharge']) && $selectedTranferArrivePoint['surcharge'] > 0)
                                        ? 'd-block'
                                        : 'd-none';

                                $dropTime = formatDateTime($selectedDropPoint['real_time'] ?? $selectedTranferArrivePoint['real_time'], 'H:i d/m/Y');
                            @endphp

                            <div class="gap-1 d-flex flex-column mb-0 outbound">
                                <p class="mb-0 fw-normal" style="line-height: 20px; letter-spacing: 0px;">
                                    {{ $dropState }}
                                </p>
                                <p class="mb-0 fw-normal name-drop" style="line-height: 20px; letter-spacing: 0px;">
                                    {{ $dropName }}
                                </p>
                                <p class="mb-0 fw-normal mb-0 text-secondary address-drop" style="line-height: 20px; letter-spacing: 0px;">
                                    {{ $dropAddress }}, {{ $dropCity }}
                                </p>
                                <p class="mb-0 fw-normal mb-0 text-secondary note-drop" style="line-height: 20px; letter-spacing: 0px;">
                                    {{ $dropNote }}
                                </p>
                                <span class="badge text-bg-warning surcharge-drop {{ $dropSurchargeClass }}" style="width: min-content;">
                                    {{ $dropSurchargeText }}
                                </span>
                                <span class="fw-medium mb-0" style="font-size: 14px; line-height: 20px;">
                                    Dự kiến trả lúc:
                                    <span class="time-drop">{{ $dropTime }}</span>
                                </span>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--  end content  -->
        <!-- Close button -->
        <div class="d-flex gap-3 p-3 border-top border-secondary bottom-0 bg-white" style="border-color: #e0e0e0">
            <button aria-label="Close" class="btn   fw-bold d-flex align-items-center justify-content-center w-100 gap-1 pb-2" data-bs-dismiss="offcanvas"
                style="height: 48px; line-height: 24px; padding: 12px 0; border-radius: 8px; color: white; background-color: #f37539; border-color: #f37539;" type="button">
                <span>Đóng</span>
            </button>
        </div>
    </div>
    <!-- Thay đổi điểm đón chiều đi -->
    <div aria-labelledby="changeRightLabel" class="offcanvas offcanvas-end outbound" id="changeRight" style="width: 560px;" tabindex="-1">
        <div class="d-flex flex-row align-items-center" style="min-height: 70px; padding: 16px; background-color: #f37539; ">
            <div aria-label="Close" class="pointer text-white" data-bs-dismiss="offcanvas" style="width: 24px; height: 24px;">
                <i class="fa-solid fa-angle-left p-1"></i>
            </div>
            <div class="d-flex ms-3" style="flex: 1 1 0%;">
                <p class="  mb-0 text-white fw-bold" style="line-height: 24px; letter-spacing: 0px;">
                    Thay đổi điểm đón chiều đi
                </p>
            </div>
        </div>
        <!-- end headrer -->
        <!-- header 2 -->
        <div class="position-sticky d-flex flex-column w-100" style="background-color: rgb(247, 247, 247) !important; padding: 12px 20px; z-index: 5;">
            <div class="d-flex flex-row  justify-content-between">
                <p class="fw-normal mb-0" style="font-size: 12px; line-height: 16px; ">Sắp xếp theo</p>
                <p class="fw-normal mb-0" style="font-size: 12px; line-height: 16px;">Khoảng cách từ điểm đón đến
                </p>
            </div>

            <div class="d-flex flex-row justify-content-between mt-1">
                <button class="d-flex align-items-center p-0 border-0 m-0" id="sortedBy" style="background-color: unset;" type="button">
                    <p class="fw-bold mb-0" style="font-size: 12px; line-height: 16px;">
                        Sớm nhất
                    </p>
                    <i class="material-icons-outlined" style="font-size: 16px; line-height: 16px; margin-left: 4px;">arrow_drop_down</i>
                </button>

                <button class="d-flex flex-row p-0 border-0 m-0" id="changeLocation" style="background-color: unset;" type="button">
                    <p class="fw-bold mb-0" style="font-size: 12px; line-height: 16px;">
                        Vị trí của bạn
                    </p>
                    <p class="fw-bold mb-0" style="font-size: 12px; line-height: 16px; margin-left: 4px; text-decoration: underline; color: rgb(36, 116, 229) !important;">
                        Thay đổi
                    </p>
                </button>
            </div>
        </div>
        <!--content -->
        <div class="d-flex flex-column bg-white" style="overflow-x: hidden !important;">
            <div class="d-flex flex-column address-points pickup-points">
                @foreach ($pickup_points as $key => $point)
                    <label
                        class="d-flex align-items-start mb-0 point-item {{ isset($selectedPickupPoint['id']) && $selectedPickupPoint['id'] == $point['id'] ? 'active' : '' }}"
                        data-id="{{ $key }}">
                        <input {{ isset($selectedPickupPoint['id']) && $selectedPickupPoint['id'] == $point['id'] ? 'checked' : '' }}
                            @if ($point['surcharge'] > 0) data-surcharge-tiers="{{ $point['surcharge_tiers'] }}" @endif class="form-check-input"
                            data-address="{{ $point['areaDetail']['address'] ?? $point['name'] }}, {{ $point['areaDetail']['city_name'] ?? '' }}, {{ $point['areaDetail']['state_name'] ?? '' }}"
                            data-name="{{ $point['name'] }}" data-real-time="{{ formatDateTime($point['real_time'], 'H:i (d/m)') }}"
                            data-surcharge-type="{{ $point['surcharge_type'] }}" data-surcharge="{{ $point['surcharge'] }}" id="rdPickupPoint-{{ $key }}"
                            name="rdPickupPoint" type="radio" value="{{ $point['id'] }}" />
                        <div style="flex: 1 1 0%; padding: 0px; margin-left: 12px;">
                            <div class="d-flex flex-column " style="padding: 0px 20px 16px 32px; border-bottom: 0.5px solid rgb(224, 224, 224); margin-left: -32px;">
                                <div class="d-flex flex-row" style="flex: 1 1 0%;">
                                    <div class="d-flex flex-column justify-content-center position-relative w-75" data-drop-id="{{ $point['id'] }}">
                                        <div class="d-flex flex-row align-items-start align-items-center">
                                            <p class="fw-bold ms-1 mb-1">
                                                {{ formatDateTime($point['real_time'], 'H:i') }}
                                            </p>
                                        </div>
                                        <div class="d-flex flex-column align-items-start">
                                            <p class="fw-medium mb-1" style="line-height: 20px; letter-spacing: 0px;">
                                                {{ $point['name'] }}
                                            </p>
                                        </div>
                                        <div class="d-flex flex-column align-items-start text-danger">
                                            <p class="fw-normal mb-1" style="line-height: 16px; font-size: 12px;">
                                                {{ $point['note'] ?? '' }}
                                            </p>
                                            <p class="fw-normal mb-1" style="line-height: 16px; font-size: 12px;">
                                                {{ $point['surcharge'] > 0 ? (formatCurrency($point['surcharge']) . $point['surcharge_type'] == 1 ? 'Nhà xe phụ thu' : 'VXR phụ thu') : '' }}
                                            </p>
                                        </div>
                                        <div class="d-flex flex-column align-items-start ">
                                            <p class="fw-normal mb-1 text-secondary" style="line-height: 16px; font-size: 12px;">
                                                {{ $point['areaDetail']['address'] ?? $point['name'] }}, {{ $point['areaDetail']['city_name'] ?? '' }},
                                                {{ $point['areaDetail']['state_name'] ?? '' }}
                                            </p>
                                        </div>
                                        @if ($point['unfixed_point'] == 1)
                                            <p class="fw-bold mb-0 btn-change-address" href="#changeAddressPPoint-{{ $key }}">
                                                Chỉnh sửa
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @if ($point['unfixed_point'] == 1)
                                <!-- Thay đổi vị trí điểm đón -->
                                <div aria-labelledby="offcanvasBottomLabel" class="offcanvas offcanvas-bottom" id="changeAddressPPoint-{{ $key }}"
                                    style="border-radius: 16px 16px 0 0;height: 280px; width: 560px; right: 0; left: auto;" tabindex="-1">
                                    <div class="offcanvas-header d-flex w-100 justify-content-center">
                                        <h5 class="offcanvas-title mb-0">Thay đổi địa chỉ điểm đón</h5>
                                    </div>
                                    <div class="d-flex flex-column h-100 overflow-auto" style="z-index: 2000; scrollbar-width: none;">
                                        <div class="p-3">
                                            <div class="mb-3">
                                                <textarea class="ant-input transfer-address w-100" id="transferAddressP-{{ $key }}" maxlength="255" minlength="10" name="pickupNonFixed"
                                                    placeholder="Nhập địa chỉ điểm đón" required style="border: 1px solid rgb(192, 192, 192); height: 80px;"></textarea>
                                                <div class="text-danger mt-2"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-3 p-3 border-top border-secondary bottom-0 bg-white" style="border-color: #e0e0e0">
                                        <button aria-label="Close" class="btn text-dark fw-bold d-flex align-items-center justify-content-center w-100 gap-1 pb-2"
                                            data-bs-dismiss="offcanvas"
                                            style="height: 48px; line-height: 24px; padding: 12px 0; border-radius: 8px; background: white; border-color: rgb(13, 46, 89);"
                                            type="button">
                                            <span>Đóng</span>
                                        </button>
                                        <button aria-label="Close" class="btn fw-bold d-flex align-items-center justify-content-center w-100 gap-1 pb-2 submit-change-address"
                                            data-key="{{ $key }}" data-target="rdPickupPoint-{{ $key }}"
                                            style="height: 48px; line-height: 24px; padding: 12px 0; border-radius: 8px; color: white; background: rgb(13, 46, 89); border-color: rgb(13, 46, 89);"
                                            type="button">
                                            <span>Cập nhập</span>
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </label>
                @endforeach
                {{-- {{ dd($transfer_points)}} --}}
                @foreach ($transfer_points as $key => $point)
                    <div class="d-flex align-items-start mb-0 point-item {{ isset($selectedTranferPoint['id']) && $selectedTranferPoint['id'] == $point['id'] ? 'active' : '' }}"
                        data-id="{{ $key }}">
                        <input {{ isset($selectedTranferPoint['id']) && $selectedTranferPoint['id'] == $point['id'] ? 'checked' : '' }}
                            @if ($point['surcharge'] > 0) data-surcharge-tiers="{{ $point['surcharge_tiers'] }}" @endif class="form-check-input"
                            data-address="{{ $point['areaDetail']['address'] ?? $point['name'] }}, {{ $point['areaDetail']['city_name'] ?? '' }}, {{ $point['areaDetail']['state_name'] ?? '' }}"
                            data-name="{{ $point['name'] }}" data-real-time="{{ formatDateTime($point['real_time'], 'H:i (d/m)') }}"
                            data-surcharge-type="{{ $point['surcharge_type'] }}" data-surcharge="{{ $point['surcharge'] }}" id="rdTranfPoint-{{ $key }}"
                            name="rdPickupPoint" type="radio" value="{{ $point['id'] }}" />
                        <div style="flex: 1 1 0%; padding: 0px; margin-left: 12px;">
                            <div class="d-flex flex-column " style="padding: 0px 20px 16px 32px; border-bottom: 0.5px solid rgb(224, 224, 224); margin-left: -32px;">
                                <div class="d-flex flex-row" style="flex: 1 1 0%;">
                                    <div class="d-flex flex-column justify-content-center position-relative w-75" data-drop-id="{{ $point['id'] }}">
                                        <div class="d-flex flex-row align-items-start align-items-center">
                                            <p class="fw-bold ms-1 mb-1">
                                                {{ formatDateTime($point['real_time'], 'H:i') }} <span class="badge text-bg-success">Trung chuyển</span>
                                            </p>
                                        </div>
                                        <div class="d-flex flex-column align-items-start">
                                            <p class="fw-medium mb-1" style="line-height: 20px; letter-spacing: 0px;">
                                                {{ $point['name'] }}
                                            </p>
                                        </div>
                                        <div class="d-flex flex-column align-items-start text-danger">
                                            <p class="fw-normal mb-1" style="line-height: 16px; font-size: 12px;">
                                                {{ $point['note'] ?? '' }}
                                            </p>
                                            <p class="fw-normal mb-1" style="line-height: 16px; font-size: 12px;">
                                                {{ $point['surcharge'] > 0 ? (formatCurrency($point['surcharge']) . $point['surcharge_type'] == 1 ? 'Nhà xe phụ thu' : 'VXR phụ thu') : '' }}
                                            </p>
                                        </div>
                                        <div class="d-flex flex-column align-items-start ">
                                            <p class="fw-normal mb-1 text-secondary" style="line-height: 16px; font-size: 12px;">
                                                Đón tận nơi tại {{ $point['areaDetail']['state_name'] ?? '' }}, {{ $point['areaDetail']['city_name'] ?? '' }}
                                            </p>
                                            <p class="fw-normal mb-1 text-secondary" id="textAddressTrain-{{ $key }}" style="line-height: 16px; font-size: 12px;">
                                                {{ $point['areaDetail']['address'] ?? $point['name'] }}
                                            </p>
                                            @if ($point['unfixed_point'] == 1)
                                                <p class="fw-bold mb-0 btn-change-address" href="#changeAddressPoint-{{ $key }}">
                                                    Chỉnh sửa
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if ($point['unfixed_point'] == 1)
                            <!-- Thay đổi vị trí trung chuyển -->
                            <div aria-labelledby="offcanvasBottomLabel" class="offcanvas offcanvas-bottom" id="changeAddressPoint-{{ $key }}"
                                style="border-radius: 16px 16px 0 0;height: 280px; width: 560px; right: 0; left: auto;" tabindex="-1">
                                <div class="offcanvas-header d-flex w-100 justify-content-center">
                                    <h5 class="offcanvas-title mb-0">Thay đổi địa chỉ trung chuyển</h5>
                                </div>
                                <div class="d-flex flex-column h-100 overflow-auto" style="z-index: 2000; scrollbar-width: none;">
                                    <div class="p-3">
                                        <div class="mb-3">
                                            <textarea class="ant-input transfer-address w-100" id="transferAddress-{{ $key }}" maxlength="255" minlength="10" name="transferNonFixed"
                                                placeholder="Nhập địa chỉ trung chuyển" required style="border: 1px solid rgb(192, 192, 192); height: 80px;"></textarea>
                                            <div class="text-danger mt-2"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex gap-3 p-3 border-top border-secondary bottom-0 bg-white" style="border-color: #e0e0e0">
                                    <button aria-label="Close" class="btn text-dark fw-bold d-flex align-items-center justify-content-center w-100 gap-1 pb-2"
                                        data-bs-dismiss="offcanvas"
                                        style="height: 48px; line-height: 24px; padding: 12px 0; border-radius: 8px; background: white; border-color: rgb(13, 46, 89);"
                                        type="button">
                                        <span>Đóng</span>
                                    </button>
                                    <button aria-label="Close" class="btn fw-bold d-flex align-items-center justify-content-center w-100 gap-1 pb-2 submit-change-address"
                                        data-key="{{ $key }}" data-target="rdTranfPoint-{{ $key }}"
                                        style="height: 48px; line-height: 24px; padding: 12px 0; border-radius: 8px; color: white; background: rgb(13, 46, 89); border-color: rgb(13, 46, 89);"
                                        type="button">
                                        <span>Cập nhập</span>
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
        <!--end content -->
        <!--footer -->
        <div class="border-top border-secondary bg-white position-absolute start-0 bottom-0 w-100 p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>Sai hoặc thiếu thông tin?</div>
                <p class="text-primary fw-bold text-decoration-underline cursor-pointer" id="reportUs">
                    Báo cáo với chúng tôi
                </p>
            </div>
            <button aria-label="Close" class="btn text-black fw-bold d-flex align-items-center justify-content-center w-100 rounded-pill py-2" data-bs-dismiss="offcanvas"
                id="btn-update-pickup" style="background-color: #f37539; color: #fff !important;" type="button">
                <span>Cập nhật</span>
            </button>
        </div>
    </div>

    <!-- Thay điểm trả chiều đi -->
    <div aria-labelledby="changeLeftLabel" class="offcanvas offcanvas-end outbound" id="changeLeft" style="width: 560px;" tabindex="-1">
        <div class="d-flex flex-row align-items-center" style="min-height: 70px; padding: 16px; background-color: #f37539; ">
            <div aria-label="Close" class="pointer text-white" data-bs-dismiss="offcanvas" style="width: 24px; height: 24px;">
                <i class="fa-solid fa-angle-left p-1"></i>
            </div>
            <div class="d-flex ms-3" style="flex: 1 1 0%;">
                <p class="  mb-0 text-white fw-bold" style="line-height: 24px; letter-spacing: 0px;">
                    Thay đổi điểm trả chiều đi
                </p>
            </div>
        </div>
        <!-- end headrer -->
        <!-- header 2 -->
        <div class="position-sticky d-flex flex-column w-100" style="background-color: rgb(247, 247, 247) !important; padding: 12px 20px; z-index: 5;">
            <div class="d-flex flex-row  justify-content-between">
                <p class="fw-normal mb-0" style="font-size: 12px; line-height: 16px; ">Sắp xếp theo</p>
                <p class="fw-normal mb-0" style="font-size: 12px; line-height: 16px;">Khoảng cách từ điểm đón đến
                </p>
            </div>

            <div class="d-flex flex-row justify-content-between mt-1">
                <button class="d-flex align-items-center p-0 border-0 m-0" id="sortedBy" style="background-color: unset;" type="button">
                    <p class="fw-bold mb-0" style="font-size: 12px; line-height: 16px;">
                        Sớm nhất
                    </p>
                    <i class="material-icons-outlined" style="font-size: 16px; line-height: 16px; margin-left: 4px;">arrow_drop_down</i>
                </button>

                <button class="d-flex flex-row p-0 border-0 m-0" id="changeLocation" style="background-color: unset;" type="button">
                    <p class="fw-bold mb-0" style="font-size: 12px; line-height: 16px;">
                        Vị trí của bạn
                    </p>
                    <p class="fw-bold mb-0" style="font-size: 12px; line-height: 16px; margin-left: 4px; text-decoration: underline; color: rgb(36, 116, 229) !important;">
                        Thay đổi
                    </p>
                </button>
            </div>
        </div>
        <div class="d-flex flex-column bg-white" style="overflow-x: hidden !important;">
            <div class="d-flex flex-column address-points dropoff-points">
                @foreach ($drop_points as $key => $point)
                    <label
                        class="d-flex align-items-start mb-0 point-item {{ isset($selectedDropPoint['id']) && $selectedDropPoint['id'] == $point['id'] ? 'active' : '' }}"
                        data-id="{{ $key }}">
                        <input {{ isset($selectedDropPoint['id']) && $selectedDropPoint['id'] == $point['id'] ? 'checked' : '' }}
                            @if ($point['surcharge'] > 0) data-surcharge-tiers='{{ $point['surcharge_tiers'] }}' @endif class="form-check-input"
                            data-address="{{ $point['areaDetail']['address'] ?? $point['name'] }}, {{ $point['areaDetail']['city_name'] ?? '' }}, {{ $point['areaDetail']['state_name'] ?? '' }}"
                            data-name="{{ $point['name'] }}" data-real-time="{{ formatDateTime($point['real_time'], 'H:i (d/m)') }}"
                            data-surcharge-type="{{ $point['surcharge_type'] }}" data-surcharge="{{ $point['surcharge'] }}" id="rdDropPoint-{{ $key }}"
                            name="rdDropPoint" type="radio" value="{{ $point['id'] }}" />
                        <div style="flex: 1 1 0%; padding: 0px; margin-left: 12px;">
                            <div class="d-flex flex-column " style="padding: 0px 20px 16px 32px; border-bottom: 0.5px solid rgb(224, 224, 224); margin-left: -32px;">
                                <div class="d-flex flex-row" style="flex: 1 1 0%;">
                                    <div class="d-flex flex-column justify-content-center position-relative w-75">
                                        <div class="d-flex flex-row align-items-start align-items-center">
                                            <p class="fw-bold ms-1 mb-1">
                                                {{ formatDateTime($point['real_time'], 'H:i') }}
                                            </p>
                                        </div>
                                        <div class="d-flex flex-column align-items-start">
                                            <p class="fw-medium mb-1" style="line-height: 20px; letter-spacing: 0px;">
                                                {{ $point['name'] }}
                                            </p>
                                        </div>
                                        <div class="d-flex flex-column align-items-start text-danger">
                                            <p class="fw-normal mb-1" style="line-height: 16px; font-size: 12px;">
                                                {{ $point['note'] ?? '' }}
                                            </p>
                                            <p class="fw-normal mb-1" style="line-height: 16px; font-size: 12px;">
                                                {{ $point['surcharge'] > 0 ? (formatCurrency($point['surcharge']) . $point['surcharge_type'] == 1 ? 'Nhà xe phụ thu' : 'VXR phụ thu') : '' }}
                                            </p>
                                        </div>
                                        <div class="d-flex flex-column align-items-start ">
                                            <p class="fw-normal mb-1 text-secondary" style="line-height: 16px; font-size: 12px;">
                                                {{ $point['areaDetail']['address'] ?? $point['name'] }}, {{ $point['areaDetail']['city_name'] }},
                                                {{ $point['areaDetail']['state_name'] ?? '' }}
                                            </p>
                                        </div>
                                        @if ($point['unfixed_point'] == 1)
                                            <p class="fw-bold mb-0 btn-change-address" href="#changeAddressArriveDPoint-{{ $key }}">
                                                Chỉnh sửa
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @if ($point['unfixed_point'] == 1)
                                <!-- Thay đổi vị trí điểm trả -->
                                <div aria-labelledby="offcanvasBottomLabel" class="offcanvas offcanvas-bottom" id="changeAddressArriveDPoint-{{ $key }}"
                                    style="border-radius: 16px 16px 0 0;height: 280px; width: 560px; right: 0; left: auto;" tabindex="-1">
                                    <div class="offcanvas-header d-flex w-100 justify-content-center">
                                        <h5 class="offcanvas-title mb-0">Thay đổi địa chỉ điểm trả</h5>
                                    </div>
                                    <div class="d-flex flex-column h-100 overflow-auto" style="z-index: 2000; scrollbar-width: none;">
                                        <div class="p-3">
                                            <div class="mb-3">
                                                <textarea class="ant-input transfer-address w-100" id="transferArriveAddressD-{{ $key }}" maxlength="255" minlength="10" name="dropoffNonFixed"
                                                    placeholder="Nhập địa chỉ điểm trả" required style="border: 1px solid rgb(192, 192, 192); height: 80px;"></textarea>
                                                <div class="text-danger mt-2"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-3 p-3 border-top border-secondary bottom-0 bg-white" style="border-color: #e0e0e0">
                                        <button aria-label="Close" class="btn text-dark fw-bold d-flex align-items-center justify-content-center w-100 gap-1 pb-2"
                                            data-bs-dismiss="offcanvas"
                                            style="height: 48px; line-height: 24px; padding: 12px 0; border-radius: 8px; background: white; border-color: rgb(13, 46, 89);"
                                            type="button">
                                            <span>Đóng</span>
                                        </button>
                                        <button aria-label="Close" class="btn fw-bold d-flex align-items-center justify-content-center w-100 gap-1 pb-2 submit-change-address"
                                            data-key="{{ $key }}" data-target="rdDropPoint-{{ $key }}"
                                            style="height: 48px; line-height: 24px; padding: 12px 0; border-radius: 8px; color: white; background: rgb(13, 46, 89); border-color: rgb(13, 46, 89);"
                                            type="button">
                                            <span>Cập nhập</span>
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </label>
                @endforeach
                {{-- {{ dd($transfer_points_at_arrive) }} --}}
                @foreach ($transfer_points_at_arrive as $key => $point)
                    <div class="d-flex align-items-start mb-0 point-item {{ isset($selectedTranferArrivePoint['id']) && $selectedTranferArrivePoint['id'] == $point['id'] ? 'active' : '' }}"
                        data-id="{{ $key }}">
                        <input {{ isset($selectedTranferArrivePoint['id']) && $selectedTranferArrivePoint['id'] == $point['id'] ? 'checked' : '' }}
                            @if ($point['surcharge'] > 0) data-surcharge-tiers="{{ $point['surcharge_tiers'] }}" @endif class="form-check-input"
                            data-address="{{ $point['areaDetail']['address'] ?? $point['name'] }}, {{ $point['areaDetail']['city_name'] ?? '' }}, {{ $point['areaDetail']['state_name'] ?? '' }}"
                            data-name="{{ $point['name'] }}" data-real-time="{{ formatDateTime($point['real_time'], 'H:i (d/m)') }}"
                            data-surcharge-type="{{ $point['surcharge_type'] }}" data-surcharge="{{ $point['surcharge'] }}" id="rdTranferArrivePoint-{{ $key }}"
                            name="rdDropPoint" type="radio" value="{{ $point['id'] }}" />
                        <div style="flex: 1 1 0%; padding: 0px; margin-left: 12px;">
                            <div class="d-flex flex-column " style="padding: 0px 20px 16px 32px; border-bottom: 0.5px solid rgb(224, 224, 224); margin-left: -32px;">
                                <div class="d-flex flex-row" style="flex: 1 1 0%;">
                                    <div class="d-flex flex-column justify-content-center position-relative w-75" data-drop-id="{{ $point['id'] }}">
                                        <div class="d-flex flex-row align-items-start align-items-center">
                                            <p class="fw-bold ms-1 mb-1">
                                                {{ formatDateTime($point['real_time'], 'H:i') }} <span class="badge text-bg-success">Trung chuyển</span>
                                            </p>
                                        </div>
                                        <div class="d-flex flex-column align-items-start">
                                            <p class="fw-medium mb-1" style="line-height: 20px; letter-spacing: 0px;">
                                                {{ $point['name'] }}
                                            </p>
                                        </div>
                                        <div class="d-flex flex-column align-items-start text-danger">
                                            <p class="fw-normal mb-1" style="line-height: 16px; font-size: 12px;">
                                                {{ $point['note'] ?? '' }}
                                            </p>
                                            <p class="fw-normal mb-1" style="line-height: 16px; font-size: 12px;">
                                                {{ $point['surcharge'] > 0 ? (formatCurrency($point['surcharge']) . $point['surcharge_type'] == 1 ? 'Nhà xe phụ thu' : 'VXR phụ thu') : '' }}
                                            </p>
                                        </div>
                                        <div class="d-flex flex-column align-items-start ">
                                            <p class="fw-normal mb-1 text-secondary" style="line-height: 16px; font-size: 12px;">
                                                Đón tận nơi tại {{ $point['areaDetail']['state_name'] ?? '' }}, {{ $point['areaDetail']['city_name'] ?? '' }}
                                            </p>
                                            <p class="fw-normal mb-1 text-secondary address-text" id="textAddressArriveTrain-{{ $key }}"
                                                style="line-height: 16px; font-size: 12px;">
                                                {{ $point['areaDetail']['address'] ?? $point['name'] }}
                                            </p>
                                            @if ($point['unfixed_point'] == 1)
                                                <p class="fw-bold mb-0 btn-change-address" href="#changeAddressArrivePoint-{{ $key }}">
                                                    Chỉnh sửa
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if ($point['unfixed_point'] == 1)
                            <!-- Thay đổi vị trí trung chuyển -->
                            <div aria-labelledby="offcanvasBottomLabel" class="offcanvas offcanvas-bottom" id="changeAddressArrivePoint-{{ $key }}"
                                style="border-radius: 16px 16px 0 0;height: 280px; width: 560px; right: 0; left: auto;" tabindex="-1">
                                <div class="offcanvas-header d-flex w-100 justify-content-center">
                                    <h5 class="offcanvas-title mb-0">Thay đổi địa chỉ trung chuyển</h5>
                                </div>
                                <div class="d-flex flex-column h-100 overflow-auto" style="z-index: 2000; scrollbar-width: none;">
                                    <div class="p-3">
                                        <div class="mb-3">
                                            <textarea class="ant-input transfer-address w-100" id="transferArriveAddress-{{ $key }}" maxlength="255" minlength="10" name="transferArriveNonFixed"
                                                placeholder="Nhập địa chỉ trung chuyển" required style="border: 1px solid rgb(192, 192, 192); height: 80px;"></textarea>
                                            <div class="text-danger mt-2"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex gap-3 p-3 border-top border-secondary bottom-0 bg-white" style="border-color: #e0e0e0">
                                    <button aria-label="Close" class="btn text-dark fw-bold d-flex align-items-center justify-content-center w-100 gap-1 pb-2"
                                        data-bs-dismiss="offcanvas"
                                        style="height: 48px; line-height: 24px; padding: 12px 0; border-radius: 8px; background: white; border-color: rgb(13, 46, 89);"
                                        type="button">
                                        <span>Đóng</span>
                                    </button>
                                    <button aria-label="Close" class="btn fw-bold d-flex align-items-center justify-content-center w-100 gap-1 pb-2 submit-change-address"
                                        data-key="{{ $key }}" data-target="rdTranferArrivePoint-{{ $key }}"
                                        style="height: 48px; line-height: 24px; padding: 12px 0; border-radius: 8px; color: white; background: rgb(13, 46, 89); border-color: rgb(13, 46, 89);"
                                        type="button">
                                        <span>Cập nhập</span>
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
        <!--end content -->
        <!--footer -->
        <div class="border-top border-secondary bg-white position-absolute start-0 bottom-0 w-100 p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>Sai hoặc thiếu thông tin?</div>
                <p class="text-primary fw-bold text-decoration-underline cursor-pointer" id="reportUs">
                    Báo cáo với chúng tôi
                </p>
            </div>
            <button aria-label="Close" class="btn text-black fw-bold d-flex align-items-center justify-content-center w-100 rounded-pill py-2" id="btn-update-dropoff"
                style="background-color: #f37539; color: #fff !important;" type="button">
                <span>Cập nhật</span>
            </button>
        </div>
    </div>
@endif

@if (session()->has('return'))
    <!-- Chi tiết chuyến về -->
    <div aria-labelledby="tripDetailsRightLabel" class="offcanvas offcanvas-end return" id="tripDetailsRightReturn" style="width: 560px;" tabindex="-1">
        <div class="d-flex flex-row align-items-center" style="min-height: 70px; padding: 16px; background-color: #f37539;">
            <div aria-label="Close" class="pointer text-white" data-bs-dismiss="offcanvas" style="width: 24px; height: 24px;">
                <i class="fa-solid fa-angle-left p-1"></i>
            </div>
            <div class="d-flex ms-3" style="flex: 1 1 0%;">
                <div class="d-flex flex-column w-100 justify-content-start mb-1 pt-1">
                    <div class="d-flex flex-row">
                        <p class="  mb-0 text-white fw-bold" style="line-height: 24px; letter-spacing: 0px;">
                            {{ session('return')['seatMap']['company_name'] }}
                        </p>
                    </div>
                    <div class="d-flex align-items-center">
                        <p class="fw-normal text-nowrap text-white mb-0" style="font-size: 14px; line-height: 20px; letter-spacing: 0px;">
                            <span class="fw-medium">{{ formatDateTime(session('return')['seatMap']['departure_time'], 'H:i • D, d/m/Y', 0, 0, 'vi') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <!-- end headrer -->
        <div class="d-flex flex-column h-100 overflow-auto" style="z-index: 2000; scrollbar-width: none;">
            <div class="align-items-center bg-white pointer w-100">
                <div class="d-grid gap-3 p-4">
                    <div class="d-grid gap-2">
                        <div class="d-flex justify-content-between gap-5">
                            <p class="fw-normal text-nowrap mb-0" style="line-height: 20px; letter-spacing: 0px;">
                                Tuyến</p>
                            <span class="fw-medium text-end mb-0 " style="font-size: 14px;
                                line-height: 20px;">
                                {{ session('return')['seatInfo']['bus_from_place'] }} - {{ session('return')['seatInfo']['bus_to_place'] }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between gap-5">
                            <p class="fw-normal text-nowrap mb-0" style="line-height: 20px; letter-spacing: 0px;">
                                Nhà xe
                            </p>
                            <span class="fw-medium text-end mb-0" style="font-size: 14px; line-height: 20px;">
                                {{ session('return')['seatMap']['company_name'] }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between gap-5">
                            <p class="fw-normal text-nowrap mb-0" style="line-height: 20px; letter-spacing: 0px;">
                                Chuyến
                            </p>
                            <span class="fw-medium text-end mb-0" style="font-size: 14px; line-height: 20px;">
                                {{ formatDateTime(session('return')['seatMap']['departure_time'], 'H:i • D, d/m/Y', 0, 0, 'vi') }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between gap-5">
                            <p class="fw-normal text-nowrap mb-0" style="line-height: 20px; letter-spacing: 0px;">
                                Loại xe
                            </p>
                            <span class="fw-medium text-end mb-0" style="font-size: 14px; line-height: 20px;">
                                {{ session('return')['seatMap']['name'] }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between gap-5">
                            <p class="fw-normal text-nowrap mb-0" style="line-height: 20px; letter-spacing: 0px;">
                                Số lượng
                            </p>
                            <span class="fw-medium text-end mb-0" data-seat-count="{{ count(session('return')['seatTicket']['seatList']) }}" id="seat-count-return"
                                style="font-size: 14px; line-height: 20px;">
                                {{ count(session('return')['seatTicket']['seatList']) }} vé
                            </span>
                        </div>
                        @if (session('return')['seatInfo']['unchoosable'] != 1)
                            <div class="w-100">
                                <div class="d-flex justify-content-between w-100 pointer">
                                    <p class="fw-normal text-nowrap mb-0" style="line-height: 20px; letter-spacing: 0px;">
                                        Mã ghế/ giường
                                    </p>
                                    <div class="d-flex align-items-center gap-sm-1 pointer">
                                        <p class="fw-bold mb-0" style="font-size: 14px;  line-height: 20px; letter-spacing: 0px">
                                        <div class="fw-bold">{{ implode(', ', array_keys(session('return')['seatTicket']['seatList'])) }}</div>
                                        </p>
                                        <img alt="icon-expand-less" class="icon-expand-less ls-is-cached lazyloaded"
                                            data-src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/expand_less.svg" height="20"
                                            src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/expand_less.svg" width="20">
                                    </div>
                                </div>
                                <div class="d-flex flex-column gap-2 mt-2 overflow-auto">
                                    <div class="d-flex justify-content-end">
                                        <p class="fw-normal mb-0" style="line-height: 20px; letter-spacing: 0px;font-size: 14px;">
                                            {{ session('return')['seatMap']['vehicle']['seat_type'] !== 1 ? 'Giường' : 'Ghế' }}:
                                            <span>{{ implode(', ', array_keys(session('return')['seatTicket']['seatList'])) }}</span>
                                        </p>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-evenly overflow-auto text-center py-1">
                                    @if (count(session('return')['seatTemplateMap']) > 0)
                                        @foreach (session('return')['seatTemplateMap'] as $i => $coach)
                                            <div class="wrap-coach">
                                                <div class="mb-2 mt-2">
                                                    <span>{{ $coach['coach_name'] }}</span>
                                                </div>
                                                <div class="coach">
                                                    <table>
                                                        <tbody>
                                                            @for ($row = 1; $row <= $coach['num_rows']; $row++)
                                                                <tr class="coach-row">
                                                                    @for ($col = 1; $col <= $coach['num_cols']; $col++)
                                                                        @php
                                                                            // Tìm ghế tại vị trí hàng và cột tương ứng
                                                                            $seat = collect($coach['seats'])->firstWhere(function ($s) use ($row, $col) {
                                                                                return $s['row_num'] == $row && $s['col_num'] == $col;
                                                                            });
                                                                        @endphp
                                                                        @if (isset($seat['is_available']) && $seat['is_available'] == false)
                                                                            <td class="seat">
                                                                                <div class="seat-choose-item seat-container"
                                                                                    data-disabled="{{ $seat['is_available'] ? 'false' : 'true' }}">
                                                                                    {!! renderSeat(session('return')['seatMap']['vehicle']['seat_type'], 'unselected') !!}
                                                                                </div>
                                                                            </td>
                                                                        @elseif ($seat)
                                                                            @if (in_array($seat['seat_code'], array_keys(session('return')['seatTicket']['seatList'])))
                                                                                <td class="seat">
                                                                                    <div class="seat-choose-item seat-container seat-selected"
                                                                                        data-disabled="{{ $seat['is_available'] ? 'false' : 'true' }}">
                                                                                        {!! renderSeat(session('return')['seatMap']['vehicle']['seat_type'], $seat['seat_code']) !!}
                                                                                    </div>
                                                                                </td>
                                                                            @else
                                                                                <td class="seat">
                                                                                    <div class="seat-choose-item seat-container"
                                                                                        data-disabled="{{ $seat['is_available'] ? 'false' : 'true' }}">
                                                                                        {!! renderSeat(session('return')['seatMap']['vehicle']['seat_type'], $seat['seat_code']) !!}
                                                                                    </div>
                                                                                </td>
                                                                            @endif
                                                                        @else
                                                                            <td class="seat">
                                                                                <div class="seat-choose-item  seat-none" data-disabled="true"
                                                                                    style="background-color: transparent;">
                                                                                    <!-- Trường hợp không có ghế -->
                                                                                </div>
                                                                            </td>
                                                                        @endif
                                                                    @endfor
                                                                </tr>
                                                            @endfor
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        @endif
                        <div class="w-100">
                            <div class="d-flex justify-content-between w-100 pointer" id="totalAmountModalReturn">
                                <p class="fw-normal text-nowrap mb-0" style="line-height: 20px; letter-spacing: 0px;">
                                    Tạm tính
                                </p>
                                <div class="d-flex align-items-center gap-sm-1">
                                    <p class="fw-bold mb-0" id="totalFateAllReturn" style="font-size: 14px;  line-height: 20px; letter-spacing: 0px">
                                        {{ number_format(session('return')['seatTicket']['totalFare'], 0, ',', '.') }} đ
                                    </p>
                                    <img alt="icon-expand-less" height="20" src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/expand_less.svg" width="20">
                                </div>
                            </div>

                            <div class="pt-2 d-none" id="showTotalAmountModalReturn">
                                <div class="d-flex justify-content-between">
                                    <p class="label color--darkness">Giá vé</p>
                                    <div class="d-flex flex-column">
                                        @foreach (session('return')['seatTicket']['seatList'] as $seat)
                                            <div class="text-end">
                                                <p class="mb-0 fw-medium">{{ $seat['fareSeat'] }}đ x 1</p>
                                                <p class="mb-0" style="font-size: 12px;color: rgb(133, 133, 133) !important;">Mã
                                                    ghế/giường: {{ $seat['seatCode'] }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                {{-- <div class="d-flex justify-content-between mt-1">
                                    <p class="label color--darkness">Bảo hiểm chuyến đi</p>
                                    <div class="text-end">
                                        <p class="mb-0">60.000đ đ</p>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                        <div aria-controls="changeRightReturn" class="d-flex flex-column gap-2" data-bs-target="#changeRightReturn" data-bs-toggle="offcanvas">
                            <div class="d-flex justify-content-between">
                                <div class="d-flex gap-1 align-items-center">
                                    <img alt="pickup-icon" data-src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/pickup_vex_blue_24dp.svg" height="16"
                                        src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/pickup_vex_blue_24dp.svg" width="16">
                                    <p class="mb-0 fw-bold" style="line-height: 20px; letter-spacing: 0px;">
                                        Điểm đón
                                    </p>
                                </div>
                                @if (!isset($isPayment))
                                    <p class="fw-bold mb-0 text-decoration-underline lh-sm text-primary pointer">
                                        Thay đổi
                                    </p>
                                @endif
                            </div>
                            @php
                                $returnPickupState =
                                    session('return')['selectedPickupPoint']['areaDetail']['state_name'] ?? session('return')['selectedTranferPoint']['areaDetail']['state_name'];
                                $returnPickupName = session('return')['selectedPickupPoint']['name'] ?? session('return')['selectedTranferPoint']['name'];
                                $returnPickupAddress =
                                    session('return')['selectedPickupPoint']['areaDetail']['address'] ?? session('return')['selectedTranferPoint']['areaDetail']['address'];
                                $returnPickupCity =
                                    session('return')['selectedPickupPoint']['areaDetail']['city_name'] ?? session('return')['selectedTranferPoint']['areaDetail']['city_name'];
                                $returnPickupNote = session('return')['selectedPickupPoint']['note'] ?? session('return')['selectedTranferPoint']['note'];

                                $returnSurchargeText = '';
                                if (isset(session('return')['selectedPickupPoint']['surcharge']) && session('return')['selectedPickupPoint']['surcharge'] > 0) {
                                    $returnSurchargeText = session('return')['selectedPickupPoint']['surcharge_type'] == 1 ? 'Nhà xe phụ thu' : 'VXR phụ thu';
                                } elseif (isset(session('return')['selectedTranferPoint']['surcharge']) && session('return')['selectedTranferPoint']['surcharge'] > 0) {
                                    $returnSurchargeText = session('return')['selectedTranferPoint']['surcharge_type'] == 1 ? 'Nhà xe phụ thu' : 'VXR phụ thu';
                                }

                                $returnSurchargeClass =
                                    (session('return')['selectedPickupPoint']['surcharge'] ?? 0) > 0 || (session('return')['selectedTranferPoint']['surcharge'] ?? 0) > 0
                                        ? 'd-block'
                                        : 'd-none';

                                $returnPickupTime = formatDateTime(
                                    session('return')['selectedPickupPoint']['real_time'] ?? session('return')['selectedTranferPoint']['real_time'],
                                    'H:i d/m/Y',
                                );
                            @endphp

                            <div class="gap-1 d-flex flex-column mb-0 return">
                                <p class="mb-0 fw-normal" style="line-height: 20px; letter-spacing: 0px;">
                                    {{ $returnPickupState }}
                                </p>
                                <p class="mb-0 fw-normal name-pickup" style="line-height: 20px; letter-spacing: 0px;">
                                    {{ $returnPickupName }}
                                </p>
                                <p class="mb-0 fw-normal mb-0 text-secondary address-pickup" style="line-height: 20px; letter-spacing: 0px;">
                                    {{ $returnPickupAddress }}, {{ $returnPickupCity }}
                                </p>
                                <p class="mb-0 fw-normal mb-0 text-secondary note-pickup" style="line-height: 20px; letter-spacing: 0px;">
                                    {{ $returnPickupNote }}
                                </p>
                                <span class="badge text-bg-warning surcharge-pickup {{ $returnSurchargeClass }}" style="width: min-content;">
                                    {{ $returnSurchargeText }}
                                </span>
                                <span class="fw-medium mb-0" style="font-size: 14px; line-height: 20px;">
                                    Dự kiến đón lúc:
                                    <span class="time-pickup">{{ $returnPickupTime }}</span>
                                </span>
                            </div>

                        </div>
                        {{-- row --}}
                        <div aria-controls="changeLeftReturn" class="d-flex flex-column gap-2" data-bs-target="#changeLeftReturn" data-bs-toggle="offcanvas">
                            <div class="d-flex justify-content-between">
                                <div class="d-flex gap-1 align-items-center">
                                    <img alt="dropoff-icon" data-src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/dropoff_semantic_negative_12dp.svg" height="16"
                                        src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/dropoff_semantic_negative_12dp.svg" width="16">
                                    <p class="mb-0   fw-bold" style="line-height: 20px; letter-spacing: 0px;">
                                        Điểm trả
                                    </p>
                                </div>
                                @if (!isset($isPayment))
                                    <p class="fw-bold mb-0 text-decoration-underline lh-sm text-primary pointer">
                                        Thay đổi
                                    </p>
                                @endif
                            </div>
                            @php
                                $dropState =
                                    session('return')['selectedDropPoint']['areaDetail']['state_name'] ??
                                    session('return')['selectedTranferArrivePoint']['areaDetail']['state_name'];
                                $dropName = session('return')['selectedDropPoint']['name'] ?? session('return')['selectedTranferArrivePoint']['name'];
                                $dropAddress =
                                    session('return')['selectedDropPoint']['areaDetail']['address'] ?? session('return')['selectedTranferArrivePoint']['areaDetail']['address'];
                                $dropCity =
                                    session('return')['selectedDropPoint']['areaDetail']['city_name'] ?? session('return')['selectedTranferArrivePoint']['areaDetail']['city_name'];
                                $dropNote = session('return')['selectedDropPoint']['note'] ?? session('return')['selectedTranferArrivePoint']['note'];

                                $dropSurchargeText = '';
                                if (isset(session('return')['selectedDropPoint']['surcharge']) && session('return')['selectedDropPoint']['surcharge'] > 0) {
                                    $dropSurchargeText = session('return')['selectedDropPoint']['surcharge_type'] == 1 ? 'Nhà xe phụ thu' : 'VXR phụ thu';
                                } elseif (isset(session('return')['selectedTranferArrivePoint']['surcharge']) && session('return')['selectedTranferArrivePoint']['surcharge'] > 0) {
                                    $dropSurchargeText = session('return')['selectedTranferArrivePoint']['surcharge_type'] == 1 ? 'Nhà xe phụ thu' : 'VXR phụ thu';
                                }

                                $dropSurchargeClass =
                                    (isset(session('return')['selectedDropPoint']['surcharge']) && session('return')['selectedDropPoint']['surcharge'] > 0) ||
                                    (isset(session('return')['selectedTranferArrivePoint']['surcharge']) && session('return')['selectedTranferArrivePoint']['surcharge'] > 0)
                                        ? 'd-block'
                                        : 'd-none';

                                $dropTime = formatDateTime(
                                    session('return')['selectedDropPoint']['real_time'] ?? session('return')['selectedTranferArrivePoint']['real_time'],
                                    'H:i d/m/Y',
                                );
                            @endphp

                            <div class="gap-1 d-flex flex-column mb-0 return">
                                <p class="mb-0 fw-normal" style="line-height: 20px; letter-spacing: 0px;">
                                    {{ $dropState }}
                                </p>
                                <p class="mb-0 fw-normal name-drop" style="line-height: 20px; letter-spacing: 0px;">
                                    {{ $dropName }}
                                </p>
                                <p class="mb-0 fw-normal mb-0 text-secondary address-drop" style="line-height: 20px; letter-spacing: 0px;">
                                    {{ $dropAddress }}, {{ $dropCity }}
                                </p>
                                <p class="mb-0 fw-normal mb-0 text-secondary note-drop" style="line-height: 20px; letter-spacing: 0px;">
                                    {{ $dropNote }}
                                </p>
                                <span class="badge text-bg-warning surcharge-drop {{ $dropSurchargeClass }}" style="width: min-content;">
                                    {{ $dropSurchargeText }}
                                </span>
                                <span class="fw-medium mb-0" style="font-size: 14px; line-height: 20px;">
                                    Dự kiến trả lúc:
                                    <span class="time-drop">{{ $dropTime }}</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--  end content  -->
        <!-- Close button -->
        <div class="d-flex gap-3 p-3 border-top border-secondary bottom-0 bg-white" style="border-color: #e0e0e0">
            <button aria-label="Close" class="btn   fw-bold d-flex align-items-center justify-content-center w-100 gap-1 pb-2" data-bs-dismiss="offcanvas"
                style="height: 48px; line-height: 24px; padding: 12px 0; border-radius: 8px; color: white; background: rgb(13, 46, 89); border-color: rgb(13, 46, 89);"
                type="button">
                <span>Đóng</span>
            </button>
        </div>
    </div>
    <!-- Thay đổi điểm đón chiều về -->
    <div aria-labelledby="changeRightLabelReturn" class="offcanvas offcanvas-end return" id="changeRightReturn" style="width: 560px;" tabindex="-1">
        <div class="d-flex flex-row align-items-center" style="min-height: 72px; padding: 16px; background-color: #f37539;">
            <div aria-label="Close" class="pointer text-white" data-bs-dismiss="offcanvas" style="width: 24px; height: 24px;">
                <i class="fa-solid fa-angle-left p-1"></i>
            </div>
            <div class="d-flex ms-3" style="flex: 1 1 0%;">
                <p class="  mb-0 text-white fw-bold" style="line-height: 24px; letter-spacing: 0px;">
                    Thay đổi điểm đón chiều về
                </p>
            </div>
        </div>
        <!-- end headrer -->
        <!-- header 2 -->
        <div class="position-sticky d-flex flex-column w-100" style="background-color: rgb(247, 247, 247) !important; padding: 12px 20px; z-index: 5;">
            <div class="d-flex flex-row  justify-content-between">
                <p class="fw-normal mb-0" style="font-size: 12px; line-height: 16px; ">Sắp xếp theo</p>
                <p class="fw-normal mb-0" style="font-size: 12px; line-height: 16px;">Khoảng cách từ điểm đón đến
                </p>
            </div>

            <div class="d-flex flex-row justify-content-between mt-1">
                <button class="d-flex align-items-center p-0 border-0 m-0" id="sortedByReturn" style="background-color: unset;" type="button">
                    <p class="fw-bold mb-0" style="font-size: 12px; line-height: 16px;">
                        Sớm nhất
                    </p>
                    <i class="material-icons-outlined" style="font-size: 16px; line-height: 16px; margin-left: 4px;">arrow_drop_down</i>
                </button>

                <button class="d-flex flex-row p-0 border-0 m-0" id="changeLocationReturn" style="background-color: unset;" type="button">
                    <p class="fw-bold mb-0" style="font-size: 12px; line-height: 16px;">
                        Vị trí của bạn
                    </p>
                    <p class="fw-bold mb-0" style="font-size: 12px; line-height: 16px; margin-left: 4px; text-decoration: underline; color: rgb(36, 116, 229) !important;">
                        Thay đổi
                    </p>
                </button>
            </div>
        </div>
        <!--content -->
        <div class="d-flex flex-column bg-white" style="overflow-x: hidden !important;">
            <div class="d-flex flex-column address-points pickup-points">
                @foreach (session('return')['pickup_points'] as $key => $point)
                    <label
                        class="d-flex align-items-start mb-0 point-item {{ isset(session('return')['selectedPickupPoint']['id']) && session('return')['selectedPickupPoint']['id'] == $point['id'] ? 'active' : '' }}"
                        data-id="{{ $key }}">
                        <input
                            {{ isset(session('return')['selectedPickupPoint']['id']) && session('return')['selectedPickupPoint']['id'] == $point['id'] ? 'checked' : '' }}
                            @if ($point['surcharge'] > 0) data-surcharge-tiers="{{ $point['surcharge_tiers'] }}" @endif class="form-check-input"
                            data-address="{{ $point['areaDetail']['address'] ?? $point['name'] }}, {{ $point['areaDetail']['city_name'] ?? '' }}, {{ $point['areaDetail']['state_name'] ?? '' }}"
                            data-name="{{ $point['name'] }}" data-real-time="{{ formatDateTime($point['real_time'], 'H:i (d/m)') }}"
                            data-surcharge-type="{{ $point['surcharge_type'] }}" data-surcharge="{{ $point['surcharge'] }}" id="rdPickupPointReturn-{{ $key }}"
                            name="rdPickupPointReturn" type="radio" value="{{ $point['id'] }}" />
                        <div style="flex: 1 1 0%; padding: 0px; margin-left: 12px;">
                            <div class="d-flex flex-column " style="padding: 0px 20px 16px 32px; border-bottom: 0.5px solid rgb(224, 224, 224); margin-left: -32px;">
                                <div class="d-flex flex-row" style="flex: 1 1 0%;">
                                    <div class="d-flex flex-column justify-content-center position-relative w-75" data-drop-id="{{ $point['id'] }}">
                                        <div class="d-flex flex-row align-items-start align-items-center">
                                            <p class="fw-bold ms-1 mb-1">
                                                {{ formatDateTime($point['real_time'], 'H:i') }}
                                            </p>
                                        </div>
                                        <div class="d-flex flex-column align-items-start">
                                            <p class="fw-medium mb-1" style="line-height: 20px; letter-spacing: 0px;">
                                                {{ $point['name'] }}
                                            </p>
                                        </div>
                                        <div class="d-flex flex-column align-items-start text-danger">
                                            <p class="fw-normal mb-1" style="line-height: 16px; font-size: 12px;">
                                                {{ $point['note'] ?? '' }}
                                            </p>
                                            <p class="fw-normal mb-1" style="line-height: 16px; font-size: 12px;">
                                                {{ $point['surcharge'] > 0 ? (formatCurrency($point['surcharge']) . $point['surcharge_type'] == 1 ? 'Nhà xe phụ thu' : 'VXR phụ thu') : '' }}
                                            </p>
                                        </div>
                                        <div class="d-flex flex-column align-items-start ">
                                            <p class="fw-normal mb-1 text-secondary" style="line-height: 16px; font-size: 12px;">
                                                {{ $point['areaDetail']['address'] ?? $point['name'] }}, {{ $point['areaDetail']['city_name'] ?? '' }},
                                                {{ $point['areaDetail']['state_name'] ?? '' }}
                                            </p>
                                        </div>
                                        @if ($point['unfixed_point'] == 1)
                                            <p class="fw-bold mb-0 btn-change-address" href="#changeAddressPPointReturn-{{ $key }}">
                                                Chỉnh sửa
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @if ($point['unfixed_point'] == 1)
                                <!-- Thay đổi vị trí điểm đón -->
                                <div aria-labelledby="offcanvasBottomLabel" class="offcanvas offcanvas-bottom" id="changeAddressPPointReturn-{{ $key }}"
                                    style="border-radius: 16px 16px 0 0;height: 280px; width: 560px; right: 0; left: auto;" tabindex="-1">
                                    <div class="offcanvas-header d-flex w-100 justify-content-center">
                                        <h5 class="offcanvas-title mb-0">Thay đổi địa chỉ điểm đón</h5>
                                    </div>
                                    <div class="d-flex flex-column h-100 overflow-auto" style="z-index: 2000; scrollbar-width: none;">
                                        <div class="p-3">
                                            <div class="mb-3">
                                                <textarea class="ant-input transfer-address w-100" id="transferAddressPReturn-{{ $key }}" maxlength="255" minlength="10" name="pickupFixedReturn"
                                                    placeholder="Nhập địa chỉ điểm đón" required style="border: 1px solid rgb(192, 192, 192); height: 80px;"></textarea>
                                                <div class="text-danger mt-2"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-3 p-3 border-top border-secondary bottom-0 bg-white" style="border-color: #e0e0e0">
                                        <button aria-label="Close" class="btn text-dark fw-bold d-flex align-items-center justify-content-center w-100 gap-1 pb-2"
                                            data-bs-dismiss="offcanvas"
                                            style="height: 48px; line-height: 24px; padding: 12px 0; border-radius: 8px; background: white; border-color: rgb(13, 46, 89);"
                                            type="button">
                                            <span>Đóng</span>
                                        </button>
                                        <button aria-label="Close" class="btn fw-bold d-flex align-items-center justify-content-center w-100 gap-1 pb-2 submit-change-address"
                                            data-key="{{ $key }}" data-target="rdPickupPointReturn-{{ $key }}"
                                            style="height: 48px; line-height: 24px; padding: 12px 0; border-radius: 8px; color: white; background: rgb(13, 46, 89); border-color: rgb(13, 46, 89);"
                                            type="button">
                                            <span>Cập nhập</span>
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </label>
                @endforeach
                {{-- {{ dd($transfer_points)}} --}}
                @foreach (session('return')['transfer_points'] as $key => $point)
                    <div class="d-flex align-items-start mb-0 point-item {{ isset(session('return')['selectedTranferPoint']['id']) && session('return')['selectedTranferPoint']['id'] == $point['id'] ? 'active' : '' }}"
                        data-id="{{ $key }}">
                        <input
                            {{ isset(session('return')['selectedTranferPoint']['id']) && session('return')['selectedTranferPoint']['id'] == $point['id'] ? 'checked' : '' }}
                            @if ($point['surcharge'] > 0) data-surcharge-tiers="{{ $point['surcharge_tiers'] }}" @endif class="form-check-input"
                            data-address="{{ $point['areaDetail']['address'] ?? $point['name'] }}, {{ $point['areaDetail']['city_name'] ?? '' }}, {{ $point['areaDetail']['state_name'] ?? '' }}"
                            data-name="{{ $point['name'] }}" data-real-time="{{ formatDateTime($point['real_time'], 'H:i (d/m)') }}"
                            data-surcharge-type="{{ $point['surcharge_type'] }}" data-surcharge="{{ $point['surcharge'] }}" id="rdTranfPointReturn-{{ $key }}"
                            name="rdPickupPointReturn" type="radio" value="{{ $point['id'] }}" />
                        <div style="flex: 1 1 0%; padding: 0px; margin-left: 12px;">
                            <div class="d-flex flex-column " style="padding: 0px 20px 16px 32px; border-bottom: 0.5px solid rgb(224, 224, 224); margin-left: -32px;">
                                <div class="d-flex flex-row" style="flex: 1 1 0%;">
                                    <div class="d-flex flex-column justify-content-center position-relative w-75" data-drop-id="{{ $point['id'] }}">
                                        <div class="d-flex flex-row align-items-start align-items-center">
                                            <p class="fw-bold ms-1 mb-1">
                                                {{ formatDateTime($point['real_time'], 'H:i') }} <span class="badge text-bg-success">Trung chuyển</span>
                                            </p>
                                        </div>
                                        <div class="d-flex flex-column align-items-start">
                                            <p class="fw-medium mb-1" style="line-height: 20px; letter-spacing: 0px;">
                                                {{ $point['name'] }}
                                            </p>
                                        </div>
                                        <div class="d-flex flex-column align-items-start text-danger">
                                            <p class="fw-normal mb-1" style="line-height: 16px; font-size: 12px;">
                                                {{ $point['note'] ?? '' }}
                                            </p>
                                            <p class="fw-normal mb-1" style="line-height: 16px; font-size: 12px;">
                                                {{ $point['surcharge'] > 0 ? (formatCurrency($point['surcharge']) . $point['surcharge_type'] == 1 ? 'Nhà xe phụ thu' : 'VXR phụ thu') : 'Miễn phí' }}
                                            </p>
                                        </div>
                                        <div class="d-flex flex-column align-items-start ">
                                            <p class="fw-normal mb-1 text-secondary" style="line-height: 16px; font-size: 12px;">
                                                Đón tận nơi tại {{ $point['areaDetail']['state_name'] ?? '' }}, {{ $point['areaDetail']['city_name'] ?? '' }}
                                            </p>
                                            <p class="fw-normal mb-1 text-secondary" id="textAddressTrain-{{ $key }}" style="line-height: 16px; font-size: 12px;">
                                                {{ $point['areaDetail']['address'] ?? $point['name'] }}
                                            </p>
                                            @if ($point['unfixed_point'] == 1)
                                                <p class="fw-bold mb-0 btn-change-address" href="#changeAddressPointReturn-{{ $key }}">
                                                    Chỉnh sửa
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if ($point['unfixed_point'] == 1)
                            <!-- Thay đổi vị trí trung chuyển -->
                            <div aria-labelledby="offcanvasBottomLabel" class="offcanvas offcanvas-bottom" id="changeAddressPointReturn-{{ $key }}"
                                style="border-radius: 16px 16px 0 0;height: 280px; width: 560px; right: 0; left: auto;" tabindex="-1">
                                <div class="offcanvas-header d-flex w-100 justify-content-center">
                                    <h5 class="offcanvas-title mb-0">Thay đổi địa chỉ trung chuyển</h5>
                                </div>
                                <div class="d-flex flex-column h-100 overflow-auto" style="z-index: 2000; scrollbar-width: none;">
                                    <div class="p-3">
                                        <div class="mb-3">
                                            <textarea class="ant-input transfer-address w-100" id="transferAddressReturn-{{ $key }}" maxlength="255" minlength="10" name="transferNonFixedReturn"
                                                placeholder="Nhập địa chỉ trung chuyển" required style="border: 1px solid rgb(192, 192, 192); height: 80px;"></textarea>
                                            <div class="text-danger mt-2"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex gap-3 p-3 border-top border-secondary bottom-0 bg-white" style="border-color: #e0e0e0">
                                    <button aria-label="Close" class="btn text-dark fw-bold d-flex align-items-center justify-content-center w-100 gap-1 pb-2"
                                        data-bs-dismiss="offcanvas"
                                        style="height: 48px; line-height: 24px; padding: 12px 0; border-radius: 8px; background: white; border-color: rgb(13, 46, 89);"
                                        type="button">
                                        <span>Đóng</span>
                                    </button>
                                    <button aria-label="Close" class="btn fw-bold d-flex align-items-center justify-content-center w-100 gap-1 pb-2 submit-change-address"
                                        data-key="{{ $key }}" data-target="rdTranfPointReturn-{{ $key }}"
                                        style="height: 48px; line-height: 24px; padding: 12px 0; border-radius: 8px; color: white; background: rgb(13, 46, 89); border-color: rgb(13, 46, 89);"
                                        type="button">
                                        <span>Cập nhập</span>
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
        <!--end content -->
        <!--footer -->
        <div class="border-top border-secondary bg-white position-absolute start-0 bottom-0 w-100 p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>Sai hoặc thiếu thông tin?</div>
                <p class="text-primary fw-bold text-decoration-underline cursor-pointer" id="reportUsReturn">
                    Báo cáo với chúng tôi
                </p>
            </div>
            <button aria-label="Close" class="btn text-black fw-bold d-flex align-items-center justify-content-center w-100 rounded-pill py-2" id="btn-update-pickup-return"
                style="background-color: #f37539; color: #fff !important;" type="button">
                <span>Cập nhật</span>
            </button>
        </div>
    </div>

    <!-- Thay điểm trả chiều về -->
    <div aria-labelledby="changeLeftLabelReturn" class="offcanvas offcanvas-end return" id="changeLeftReturn" style="width: 560px;" tabindex="-1">
        <div class="d-flex flex-row align-items-center" style="min-height: 72px; padding: 16px; background-color: #f37539;">
            <div aria-label="Close" class="pointer text-white" data-bs-dismiss="offcanvas" style="width: 24px; height: 24px;">
                <i class="fa-solid fa-angle-left p-1"></i>
            </div>
            <div class="d-flex ms-3" style="flex: 1 1 0%;">
                <p class="  mb-0 text-white fw-bold" style="line-height: 24px; letter-spacing: 0px;">
                    Thay đổi điểm trả chiều về
                </p>
            </div>
        </div>
        <!-- end headrer -->
        <!-- header 2 -->
        <div class="position-sticky d-flex flex-column w-100" style="background-color: rgb(247, 247, 247) !important; padding: 12px 20px; z-index: 5;">
            <div class="d-flex flex-row  justify-content-between">
                <p class="fw-normal mb-0" style="font-size: 12px; line-height: 16px; ">Sắp xếp theo</p>
                <p class="fw-normal mb-0" style="font-size: 12px; line-height: 16px;">Khoảng cách từ điểm đón đến
                </p>
            </div>

            <div class="d-flex flex-row justify-content-between mt-1">
                <button class="d-flex align-items-center p-0 border-0 m-0" id="sortedByReturn" style="background-color: unset;" type="button">
                    <p class="fw-bold mb-0" style="font-size: 12px; line-height: 16px;">
                        Sớm nhất
                    </p>
                    <i class="material-icons-outlined" style="font-size: 16px; line-height: 16px; margin-left: 4px;">arrow_drop_down</i>
                </button>

                <button class="d-flex flex-row p-0 border-0 m-0" id="changeLocationReturn" style="background-color: unset;" type="button">
                    <p class="fw-bold mb-0" style="font-size: 12px; line-height: 16px;">
                        Vị trí của bạn
                    </p>
                    <p class="fw-bold mb-0" style="font-size: 12px; line-height: 16px; margin-left: 4px; text-decoration: underline; color: rgb(36, 116, 229) !important;">
                        Thay đổi
                    </p>
                </button>
            </div>
        </div>
        <div class="d-flex flex-column bg-white" style="overflow-x: hidden !important;">
            <div class="d-flex flex-column address-points dropoff-points">
                @foreach (session('return')['drop_points'] as $key => $point)
                    <label
                        class="d-flex align-items-start mb-0 point-item {{ isset(session('return')['selectedDropPoint']['id']) && session('return')['selectedDropPoint']['id'] == $point['id'] ? 'active' : '' }}"
                        data-id="{{ $key }}">
                        <input
                            {{ isset(session('return')['selectedDropPoint']['id']) && session('return')['selectedDropPoint']['id'] == $point['id'] ? 'checked' : '' }}
                            @if ($point['surcharge'] > 0) data-surcharge-tiers="{{ $point['surcharge_tiers'] }}" @endif class="form-check-input"
                            data-address="{{ $point['areaDetail']['address'] ?? $point['name'] }}, {{ $point['areaDetail']['city_name'] ?? '' }}, {{ $point['areaDetail']['state_name'] ?? '' }}"
                            data-name="{{ $point['name'] }}" data-real-time="{{ formatDateTime($point['real_time'], 'H:i (d/m)') }}"
                            data-surcharge-type="{{ $point['surcharge_type'] }}" data-surcharge="{{ $point['surcharge'] }}" id="rdDropPointReturn-{{ $key }}"
                            name="rdDropPointReturn" type="radio" value="{{ $point['id'] }}" />
                        <div style="flex: 1 1 0%; padding: 0px; margin-left: 12px;">
                            <div class="d-flex flex-column " style="padding: 0px 20px 16px 32px; border-bottom: 0.5px solid rgb(224, 224, 224); margin-left: -32px;">
                                <div class="d-flex flex-row" style="flex: 1 1 0%;">
                                    <div class="d-flex flex-column justify-content-center position-relative w-75">
                                        <div class="d-flex flex-row align-items-start align-items-center">
                                            <p class="fw-bold ms-1 mb-1">
                                                {{ formatDateTime($point['real_time'], 'H:i') }}
                                            </p>
                                        </div>
                                        <div class="d-flex flex-column align-items-start">
                                            <p class="fw-medium mb-1" style="line-height: 20px; letter-spacing: 0px;">
                                                {{ $point['name'] }}
                                            </p>
                                        </div>
                                        <div class="d-flex flex-column align-items-start text-danger">
                                            <p class="fw-normal mb-1" style="line-height: 16px; font-size: 12px;">
                                                {{ $point['note'] ?? '' }}
                                            </p>
                                            <p class="fw-normal mb-1" style="line-height: 16px; font-size: 12px;">
                                                {{ $point['surcharge'] > 0 ? (formatCurrency($point['surcharge']) . $point['surcharge_type'] == 1 ? 'Nhà xe phụ thu' : 'VXR phụ thu') : '' }}
                                            </p>
                                        </div>
                                        <div class="d-flex flex-column align-items-start ">
                                            <p class="fw-normal mb-1 text-secondary" style="line-height: 16px; font-size: 12px;">
                                                {{ $point['areaDetail']['address'] ?? $point['name'] }}, {{ $point['areaDetail']['city_name'] }},
                                                {{ $point['areaDetail']['state_name'] ?? '' }}
                                            </p>
                                        </div>
                                        @if ($point['unfixed_point'] == 1)
                                            <p class="fw-bold mb-0 btn-change-address" href="#changeAddressArriveDPointReturn-{{ $key }}">
                                                Chỉnh sửa
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @if ($point['unfixed_point'] == 1)
                                <!-- Thay đổi vị trí điểm trả -->
                                <div aria-labelledby="offcanvasBottomLabelReturn" class="offcanvas offcanvas-bottom" id="changeAddressArriveDPointReturn-{{ $key }}"
                                    style="border-radius: 16px 16px 0 0;height: 280px; width: 560px; right: 0; left: auto;" tabindex="-1">
                                    <div class="offcanvas-header d-flex w-100 justify-content-center">
                                        <h5 class="offcanvas-title mb-0">Thay đổi địa chỉ điểm trả</h5>
                                    </div>
                                    <div class="d-flex flex-column h-100 overflow-auto" style="z-index: 2000; scrollbar-width: none;">
                                        <div class="p-3">
                                            <div class="mb-3">
                                                <textarea class="ant-input transfer-address w-100" id="transferArriveAddressDReturn-{{ $key }}" maxlength="255" minlength="10" name="transferArriveNonFixed"
                                                    placeholder="Nhập địa chỉ điểm trả" required style="border: 1px solid rgb(192, 192, 192); height: 80px;"></textarea>
                                                <div class="text-danger mt-2"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-3 p-3 border-top border-secondary bottom-0 bg-white" style="border-color: #e0e0e0">
                                        <button aria-label="Close" class="btn text-dark fw-bold d-flex align-items-center justify-content-center w-100 gap-1 pb-2"
                                            data-bs-dismiss="offcanvas"
                                            style="height: 48px; line-height: 24px; padding: 12px 0; border-radius: 8px; background: white; border-color: rgb(13, 46, 89);"
                                            type="button">
                                            <span>Đóng</span>
                                        </button>
                                        <button aria-label="Close" class="btn fw-bold d-flex align-items-center justify-content-center w-100 gap-1 pb-2 submit-change-address"
                                            data-key="{{ $key }}" data-target="rdDropPointReturn-{{ $key }}"
                                            style="height: 48px; line-height: 24px; padding: 12px 0; border-radius: 8px; color: white; background: rgb(13, 46, 89); border-color: rgb(13, 46, 89);"
                                            type="button">
                                            <span>Cập nhập</span>
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </label>
                @endforeach
                {{-- {{ dd($transfer_points_at_arrive) }} --}}
                @foreach (session('return')['transfer_points_at_arrive'] as $key => $point)
                    <div class="d-flex align-items-start mb-0 point-item {{ isset(session('return')['selectedTranferArrivePoint']['id']) && session('return')['selectedTranferArrivePoint']['id'] == $point['id'] ? 'active' : '' }}"
                        data-id="{{ $key }}">
                        <input
                            {{ isset(session('return')['selectedTranferArrivePoint']['id']) && session('return')['selectedTranferArrivePoint']['id'] == $point['id'] ? 'checked' : '' }}
                            @if ($point['surcharge'] > 0) data-surcharge-tiers="{{ $point['surcharge_tiers'] }}" @endif class="form-check-input"
                            data-address="{{ $point['areaDetail']['address'] ?? $point['name'] }}, {{ $point['areaDetail']['city_name'] ?? '' }}, {{ $point['areaDetail']['state_name'] ?? '' }}"
                            data-name="{{ $point['name'] }}" data-real-time="{{ formatDateTime($point['real_time'], 'H:i (d/m)') }}"
                            data-surcharge-type="{{ $point['surcharge_type'] }}" data-surcharge="{{ $point['surcharge'] }}"
                            id="rdTranferArrivePointReturn-{{ $key }}" name="rdDropPointReturn" type="radio" value="{{ $point['id'] }}" />
                        <div style="flex: 1 1 0%; padding: 0px; margin-left: 12px;">
                            <div class="d-flex flex-column " style="padding: 0px 20px 16px 32px; border-bottom: 0.5px solid rgb(224, 224, 224); margin-left: -32px;">
                                <div class="d-flex flex-row" style="flex: 1 1 0%;">
                                    <div class="d-flex flex-column justify-content-center position-relative w-75" data-drop-id="{{ $point['id'] }}">
                                        <div class="d-flex flex-row align-items-start align-items-center">
                                            <p class="fw-bold ms-1 mb-1">
                                                {{ formatDateTime($point['real_time'], 'H:i') }} <span class="badge text-bg-success">Trung chuyển</span>
                                            </p>
                                        </div>
                                        <div class="d-flex flex-column align-items-start">
                                            <p class="fw-medium mb-1" style="line-height: 20px; letter-spacing: 0px;">
                                                {{ $point['name'] }}
                                            </p>
                                        </div>
                                        <div class="d-flex flex-column align-items-start text-danger">
                                            <p class="fw-normal mb-1" style="line-height: 16px; font-size: 12px;">
                                                {{ $point['note'] ?? '' }}
                                            </p>
                                            <p class="fw-normal mb-1" style="line-height: 16px; font-size: 12px;">
                                                {{ $point['surcharge'] > 0 ? (formatCurrency($point['surcharge']) . $point['surcharge_type'] == 1 ? 'Nhà xe phụ thu' : 'VXR phụ thu') : 'Miễn phí' }}
                                            </p>
                                        </div>
                                        <div class="d-flex flex-column align-items-start ">
                                            <p class="fw-normal mb-1 text-secondary" style="line-height: 16px; font-size: 12px;">
                                                Đón tận nơi tại {{ $point['areaDetail']['state_name'] ?? '' }}, {{ $point['areaDetail']['city_name'] ?? '' }}
                                            </p>
                                            <p class="fw-normal mb-1 text-secondary address-text" id="textAddressArriveTrainReturn-{{ $key }}"
                                                style="line-height: 16px; font-size: 12px;">
                                                {{ $point['areaDetail']['address'] ?? $point['name'] }}
                                            </p>
                                            @if ($point['unfixed_point'] == 1)
                                                <p class="fw-bold mb-0 btn-change-address" href="#changeAddressArrivePointReturn-{{ $key }}">
                                                    Chỉnh sửa
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if ($point['unfixed_point'] == 1)
                            <!-- Thay đổi vị trí trung chuyển -->
                            <div aria-labelledby="offcanvasBottomLabelReturn" class="offcanvas offcanvas-bottom" id="changeAddressArrivePointReturn-{{ $key }}"
                                style="border-radius: 16px 16px 0 0;height: 280px; width: 560px; right: 0; left: auto;" tabindex="-1">
                                <div class="offcanvas-header d-flex w-100 justify-content-center">
                                    <h5 class="offcanvas-title mb-0">Thay đổi địa chỉ trung chuyển</h5>
                                </div>
                                <div class="d-flex flex-column h-100 overflow-auto" style="z-index: 2000; scrollbar-width: none;">
                                    <div class="p-3">
                                        <div class="mb-3">
                                            <textarea class="ant-input transfer-address w-100" id="transferArriveAddressReturn-{{ $key }}" maxlength="255" minlength="10" name="transferArriveNonFixed"
                                                placeholder="Nhập địa chỉ trung chuyển" required style="border: 1px solid rgb(192, 192, 192); height: 80px;"></textarea>
                                            <div class="text-danger mt-2"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex gap-3 p-3 border-top border-secondary bottom-0 bg-white" style="border-color: #e0e0e0">
                                    <button aria-label="Close" class="btn text-dark fw-bold d-flex align-items-center justify-content-center w-100 gap-1 pb-2"
                                        data-bs-dismiss="offcanvas"
                                        style="height: 48px; line-height: 24px; padding: 12px 0; border-radius: 8px; background: white; border-color: rgb(13, 46, 89);"
                                        type="button">
                                        <span>Đóng</span>
                                    </button>
                                    <button aria-label="Close" class="btn fw-bold d-flex align-items-center justify-content-center w-100 gap-1 pb-2 submit-change-address"
                                        data-key="{{ $key }}" data-target="rdTranferArrivePointReturn-{{ $key }}"
                                        style="height: 48px; line-height: 24px; padding: 12px 0; border-radius: 8px; color: white; background: rgb(13, 46, 89); border-color: rgb(13, 46, 89);"
                                        type="button">
                                        <span>Cập nhập</span>
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
        <!--end content -->
        <!--footer -->
        <div class="border-top border-secondary bg-white position-absolute start-0 bottom-0 w-100 p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>Sai hoặc thiếu thông tin?</div>
                <p class="text-primary fw-bold text-decoration-underline cursor-pointer" id="reportUsReturn">
                    Báo cáo với chúng tôi
                </p>
            </div>
            <button aria-label="Close" class="btn text-black fw-bold d-flex align-items-center justify-content-center w-100 rounded-pill py-2" id="btn-update-dropoff-return"
                style="background-color: #f37539; color: #fff !important;" type="button">
                <span>Cập nhật</span>
            </button>
        </div>
    </div>
@endif

<!-- Sắp xếp theo -->
<div aria-labelledby="offcanvasBottomLabel" class="offcanvas offcanvas-bottom" id="sortedByShow"
    style="border-radius: 16px 16px 0 0;height: auto; width: 560px; right: 0; left: auto;" tabindex="-1">
    <div class="offcanvas-header d-flex w-100 justify-content-center">
        <h5 class="offcanvas-title mb-0" id="offcanvasBottomLabel">Sắp xếp theo</h5>
    </div>
    <!-- end header-->
    <!-- content-->
    <div class="offcanvas-body">
        <div class="p-0" style="min-width: 232px;">
            <div aria-label="Vertical radio toggle button group" class="btn-group-vertical w-100" role="group">
                <input aria-label="Close" checked class="btn-check" data-bs-dismiss="offcanvas" id="radio1" name="radio-options" type="radio" value="time#asc">
                <label class="btn btn-outline-dark" for="radio1">Sớm nhất</label>

                <input aria-label="Close" class="btn-check" data-bs-dismiss="offcanvas" id="radio2" name="radio-options" type="radio" value="time#desc">
                <label class="btn btn-outline-dark" for="radio2">Muộn nhất</label>

                <input aria-label="Close" class="btn-check" data-bs-dismiss="offcanvas" id="radio3" name="radio-options" type="radio" value="distance#asc">
                <label class="btn btn-outline-dark" for="radio3">Gần nhất</label>
            </div>

        </div>
    </div>
    <!--Close button -->
    <div class="d-flex gap-3 p-3 border-top border-secondary bottom-0 bg-white" style="border-color: #e0e0e0">
        <button aria-label="Close" class="btn   fw-bold d-flex align-items-center justify-content-center w-100 gap-1 pb-2" data-bs-dismiss="offcanvas"
            style="height: 48px; line-height: 24px; padding: 12px 0; border-radius: 8px; color: white; background: rgb(13, 46, 89); border-color: rgb(13, 46, 89);"
            type="button">
            <span>Đóng</span>
        </button>
    </div>
</div>
<!-- Thay đổi Vị trí của bạn -->
<div aria-labelledby="offcanvasBottomLabel" class="offcanvas offcanvas-bottom" id="changeLocationShow"
    style="border-radius: 16px 16px 0 0;height: 560px; width: 560px; right: 0; left: auto;" tabindex="-1">
    <div class="offcanvas-header d-flex w-100 justify-content-center">
        <h5 class="offcanvas-title mb-0" id="offcanvasBottomLabel">Thay đổi vị trí</h5>
    </div>
    <!-- end header-->
    <!--end headrer -->
    <div class="p-3 bg-white border-bottom w-100" style="border-bottom-color: rgb(224, 224, 224);">
        <div class="input-group position-relative">
            <input class="form-control border rounded-pill ps-5 search-input" placeholder="222 Điện Biên Phủ, Quận 3..." type="search">
            <span class="position-absolute top-50 translate-middle-y ms-3 search-icon">
                <i class="fa fa-search"></i>
            </span>
        </div>
        <div class="justify-content-sm-start mt-1">
            <button class="text-primary" style="border: none; background: none; " type="button">
                <img alt="current-location-icon" data-src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/current-location.svg" height="16"
                    src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/current-location.svg" style="margin-right: 5px;" width="16">
                <span class="ms-1 text-primary">Dùng vị trí hiện tại của bạn</span>
            </button>
        </div>
    </div>
    <!--end search box -->
    <div class="d-flex flex-column h-100 overflow-auto" style="z-index: 2000; scrollbar-width: none;">
        <div class="d-flex align-items-center bg-white p-2 ps-4 pointer">
            <div class="d-flex" style="width: 24px; height: 24px; color: rgb(133, 133, 133) !important;">
                <i class="material-icons-outlined ">place</i>
            </div>
            <div class="d-flex flex-column flex-grow-1 flex-shrink-1 flex-basis-0 ps-0 pe-3 ms-3" style="border-bottom: 0.5px solid rgb(224, 224, 224);">
                <p class="  mb-0" style="font-weight: 400; letter-spacing: 0;">
                    222 Đường Điện Biên Phủ, Phường 17, Quận Bình Thạnh, Hồ Chí Minh, Việt Nam
                </p>
                <p class="mt-1 text-secondary" style="font-size: 12px; ">
                    222 Đường Điện Biên Phủ, Phường 17, Quận Bình Thạnh, Hồ Chí Minh, Việt Nam
                </p>
            </div>
        </div>
        <!--end row -->
        <div class="d-flex align-items-center bg-white p-2 ps-4 pointer">
            <div class="d-flex" style="width: 24px; height: 24px; color: rgb(133, 133, 133) !important;">
                <i class="material-icons-outlined ">place</i>
            </div>
            <div class="d-flex flex-column flex-grow-1 flex-shrink-1 flex-basis-0 ps-0 pe-3 ms-3" style="border-bottom: 0.5px solid rgb(224, 224, 224);">
                <p class="  mb-0" style="font-weight: 400; letter-spacing: 0;">
                    222 Đường Điện Biên Phủ, Phường 17, Quận Bình Thạnh, Hồ Chí Minh, Việt Nam
                </p>
                <p class="mt-1 text-secondary" style="font-size: 12px; ">
                    222 Đường Điện Biên Phủ, Phường 17, Quận Bình Thạnh, Hồ Chí Minh, Việt Nam
                </p>
            </div>
        </div>
        <!--end row -->
        <div class="d-flex align-items-center bg-white p-2 ps-4 pointer">
            <div class="d-flex" style="width: 24px; height: 24px; color: rgb(133, 133, 133) !important;">
                <i class="material-icons-outlined ">place</i>
            </div>
            <div class="d-flex flex-column flex-grow-1 flex-shrink-1 flex-basis-0 ps-0 pe-3 ms-3" style="border-bottom: 0.5px solid rgb(224, 224, 224);">
                <p class="  mb-0" style="font-weight: 400; letter-spacing: 0;">
                    222 Đường Điện Biên Phủ, Phường 17, Quận Bình Thạnh, Hồ Chí Minh, Việt Nam
                </p>
                <p class="mt-1 text-secondary" style="font-size: 12px; ">
                    222 Đường Điện Biên Phủ, Phường 17, Quận Bình Thạnh, Hồ Chí Minh, Việt Nam
                </p>
            </div>
        </div>
        <!--end row -->
        <!-- Không có địa điểm cần tìm -->
        <div class="text-center py-4 p-3">
            <div class="d-flex flex-column align-items-center">
                <img class="mb-3" height="104" src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/no-result-icon.svg">
                <p class="fs-4 fw-bold text-dark mb-2">Không có địa điểm cần tìm</p>
                <p class="  text-muted mb-2">
                    Bạn lưu ý nhập địa chỉ cụ thể khi tìm kiếm
                </p>
                <p class="  text-muted">
                    Hãy thử nhập một địa chỉ đầy đủ Ví dụ: 222 Điện Biên Phủ, Phường 7, Quận 3, Hồ Chí Minh
                </p>
            </div>
        </div>
    </div>
    <!--end content -->
    <!--Close button -->
    <div class="d-flex gap-3 p-3 border-top border-secondary bottom-0 bg-white" style="border-color: #e0e0e0">
        <button aria-label="Close" class="btn   fw-bold d-flex align-items-center justify-content-center w-100 gap-1 pb-2" data-bs-dismiss="offcanvas"
            style="height: 48px; line-height: 24px; padding: 12px 0; border-radius: 8px; color: white; background: rgb(13, 46, 89); border-color: rgb(13, 46, 89);"
            type="button">
            <span>Đóng</span>
        </button>
    </div>
</div>
<!-- Báo cáo với chúng tôi -->
<div aria-labelledby="offcanvasBottomLabel" class="offcanvas offcanvas-bottom" id="reportUsShow"
    style="border-radius: 16px 16px 0 0;height: 560px; width: 560px; right: 0; left: auto;" tabindex="-1">
    <div class="offcanvas-header d-flex w-100 justify-content-center">
        <h5 class="offcanvas-title mb-0" id="offcanvasBottomLabel">Báo cáo với chúng tôi </h5>
    </div>
    <!-- end header-->
    <div class="d-flex flex-column h-100 overflow-auto" style="z-index: 2000; scrollbar-width: none;">
        <div class="p-3">
            <div>
                <div class="mb-3">Chọn loại vấn đề bạn đang gặp phải</div>
                <div class="mb-3">
                    <div class="custom-checkbox-container">
                        <label class="custom-checkbox me-3">
                            <input autocomplete="off" type="checkbox">
                            <span class="checkmark"></span>
                            Thiếu thông tin
                        </label>
                        <label class="custom-checkbox">
                            <input autocomplete="off" type="checkbox">
                            <span class="checkmark"></span>
                            Thông tin sai
                        </label>
                    </div>

                </div>
                <div class="text-danger mt-2"></div>
            </div>
            <div class="mb-3">
                <textarea class="form-control" id="note" placeholder="Vui lòng mô tả chi tiết" spellcheck="false" style="height: 94px;"></textarea>
                <div class="text-danger mt-2"></div>
            </div>
            <div class="alert alert-info d-flex align-items-center p-3 mt-3 mb-3" role="alert">
                <div class="me-2">
                    <i class="material-icons-round text-primary">info</i>
                </div>
                <p class="mb-0 text-dark">
                    Địa điểm đón/trả đề xuất nên là địa điểm dễ nhận biết như: Ngã 4, Vòng xoay, Siêu thị,… Bạn vui
                    lòng không nhập địa chỉ nhà riêng.
                </p>
            </div>

            <div class="mt-2">
                <input class="form-control" id="phone" placeholder="Số điện thoại để liên hệ với bạn" style="height: 52px;"></input>
                <div class="text-danger mt-2"></div>
            </div>
        </div>
    </div>
    <!--end content -->
    <!--Button -->
    <div class="d-flex gap-3 p-3 border-top border-secondary bottom-0 bg-white" style="border-color: #e0e0e0">
        <button aria-label="Close" class="btn text-dark fw-bold d-flex align-items-center justify-content-center w-100 gap-1 pb-2" data-bs-dismiss="offcanvas"
            style="height: 48px; line-height: 24px; padding: 12px 0; border-radius: 8px; background: white; border-color: rgb(13, 46, 89);" type="button">
            <span>Đóng</span>
        </button>
        <button aria-label="Close" class="btn   fw-bold d-flex align-items-center justify-content-center w-100 gap-1 pb-2" data-bs-dismiss="offcanvas"
            style="height: 48px; line-height: 24px; padding: 12px 0; border-radius: 8px; color: white; background: rgb(13, 46, 89); border-color: rgb(13, 46, 89);"
            type="button">
            <span>Gửi</span>
        </button>
    </div>
</div>
<!---------------------------------- End Drawer ---------------------------------->
