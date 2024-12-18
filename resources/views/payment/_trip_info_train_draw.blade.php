<!---------------------------------- Drawer ---------------------------------->
<!-- Chi tiết chuyến đi-->
<div class="offcanvas offcanvas-end" tabindex="-1" id="tripDetailsRight" aria-labelledby="tripDetailsRightLabel"
    style="width: 100%; max-width: 500px;">
    <div class="d-flex flex-row align-items-center" style="min-height: 70px; padding: 16px; background-color: #f37539;">
        <div class="pointer text-white" style="width: 24px; height: 24px;" data-bs-dismiss="offcanvas" aria-label="Close">
            <i class="fa-solid fa-angle-left p-1"></i>
        </div>
        <div class="d-flex ms-3" style="flex: 1 1 0%;">
            <div class="d-flex flex-column w-100 justify-content-start mb-1 pt-1">
                <div class="d-flex flex-row">
                    <p class="mb-0 text-white fw-bold" style="line-height: 24px; letter-spacing: 0px;">
                        Chuyến tàu {{ $segments['train_number'] }}
                    </p>
                </div>
                <div class="d-flex align-items-center">
                    <p class="fw-normal text-nowrap text-white mb-0"
                        style="font-size: 14px; line-height: 20px; letter-spacing: 0px;">
                        <span class="fw-medium">{{$segments['pickup_time']}} • {{formatDateTime($segments['departure_time'], "D, d/m/Y", 0, 0, 'vi')}}</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
    <!-- end header -->
    <div class="d-flex flex-column h-100 overflow-auto" style="z-index: 2000; scrollbar-width: none;">
        <div class="align-items-center bg-white pointer w-100">
            <div class="d-grid gap-3 p-4">
                <div class="d-grid gap-2">
                    <div class="d-flex justify-content-between gap-5">
                        <p class="fw-normal text-nowrap mb-0" style="line-height: 20px; letter-spacing: 0px;">
                            Tuyến</p>
                        <span class="fw-medium text-end mb-0 " style="font-size: 14px; line-height: 20px;">
                            {{ $name }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between gap-5">
                        <p class="fw-normal text-nowrap mb-0" style="line-height: 20px; letter-spacing: 0px;">
                            Đơn vị
                        </p>
                        <span class="fw-medium text-end mb-0" style="font-size: 14px; line-height: 20px;">
                            {{ $segments['operating'] == ' VNR' ? "Đường sắt Việt Nam" : "Dịch vụ tàu khác" }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between gap-5">
                        <p class="fw-normal text-nowrap mb-0" style="line-height: 20px; letter-spacing: 0px;">
                            Thời gian
                        </p>
                        <span class="fw-medium text-end mb-0" style="font-size: 14px; line-height: 20px;">
                            {{$segments['pickup_time']}} • {{formatDateTime($segments['departure_time'], "D, d/m/Y", 0, 0, 'vi')}}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between gap-5">
                        <p class="fw-normal text-nowrap mb-0" style="line-height: 20px; letter-spacing: 0px;">
                            Chuyến tàu
                        </p>
                        <span class="fw-medium text-end mb-0" style="font-size: 14px; line-height: 20px;">
                            Chuyến {{$segments['train_number']}}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between gap-5">
                        <p class="fw-normal text-nowrap mb-0" style="line-height: 20px; letter-spacing: 0px;">
                            Toa tàu
                        </p>
                        <span class="fw-medium text-end mb-0" style="font-size: 14px; line-height: 20px;">
                            @php
                                // Nhóm các ghế theo carriageNumber
                                $groupedSeats = [];
                                foreach ($seatList as $id => $ticket) {
                                    $groupedSeats[$ticket['carriageNumber']][] = $ticket['seatCode'];
                                }
                            @endphp

                            @foreach ($groupedSeats as $carriageNumber => $seats)
                                <span>Toa {{ $carriageNumber }}:</span>
                                @foreach ($seats as $seatId)
                                    <span>Ghế {{ $seatId }}</span>@if(!$loop->last), @endif
                                @endforeach
                                <br>
                            @endforeach
                        </span>
                    </div>
                    <div class="d-flex justify-content-between gap-5">
                        <p class="fw-normal text-nowrap mb-0" style="line-height: 20px; letter-spacing: 0px;">
                            Số lượng
                        </p>
                        <span class="fw-medium text-end mb-0" style="font-size: 14px; line-height: 20px;">
                            {{ count($seatList) }} vé
                        </span>
                    </div>
                    <div class="w-100">
                        <div class="d-flex justify-content-between w-100 pointer">
                            <p class="fw-normal text-nowrap mb-0" style="line-height: 20px; letter-spacing: 0px;">
                                Mã vé
                            </p>
                            <div class="d-flex align-items-center gap-sm-1 pointer">
                                <p class="fw-bold mb-0" style="font-size: 14px; line-height: 20px; letter-spacing: 0px">
                                <div class="fw-bold">{{ implode(', ', array_keys($seatList)) }}</div>
                                </p>
                                {{-- <img class="icon-expand-less"
                                    src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/expand_less.svg"
                                    alt="icon-expand-less" width="20" height="20"> --}}
                            </div>
                        </div>
                        {{-- <div class="d-flex flex-column gap-2 mt-2 overflow-auto">
                            <div class="d-flex justify-content-end">
                                @foreach ($seatList as $id => $ticket)
                                    <p class="fw-normal mb-0"
                                        style="line-height: 20px; letter-spacing: 0px;font-size: 14px;">
                                        Toa {{ $ticket['carriageNumber'] }}: Ghế {{ $ticket['seatCode'] }},
                                    </p>
                                @endforeach
                            </div>
                        </div> --}}
                        <div class="coupon-container-train pt-2 pb-2 mb-2 nav nav-pills khoangtau-none"
                            style="width: 100%; max-width: 500px;">
                            <div class="locomotive">
                                <div class="boxTrain"> </div>
                                <div class="textTrain">{{$segments['train_number']}}</div>
                            </div>
                            {{-- Khoang tau  --}}
                            @foreach ($carriages as $i => $carriage)
                                <div class="wrap-coupon-train nav-item" id="template-seat-train-{{ $i }}"
                                    data-id="{{ $carriage['carriage_number'] }}"
                                    data-physical-train-id="{{ $i }}"
                                    data-physical-carriage-id="{{ $carriage['physical_carriage_id'] }}">
                                    <button id="button-step-custom-1-{{ $i }}"
                                        class="navigation-button-custom nav-link @if($loop->first) active @endif" data-key="{{ $i }}" data-step="1"
                                        data-bs-toggle="tab" data-bs-target="#carriage-{{ $carriage['physical_carriage_id'] }}"
                                        aria-selected="{{ $i== 0 ? "true" : "false"}}">
                                        <div class="carriage-train">
                                            <div class="border-coupon-train ">
                                                <div class="flex-coupon-train">
                                                    <div class="count text-center div-trip-wrap">
                                                        <div class="">{{ $carriage['carriage_number'] }}</div>
                                                    </div>
                                                    <div class="text-coupon-train">
                                                        <div class="coupon-exp-train">
                                                            {{ $carriage['carriage_description'] }}
                                                        </div>
                                                        <p class="text-coupon-train">
                                                            {{ $carriage['total_carriage_seats'] }} chỗ -
                                                            Từ {{ formatCurrency($carriage['min_price']) }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                        <div class="tab-content" id="nav-carriage">
                            @foreach ($seatMaps as $trainId => $seatMap)
                                <div class="tab-pane fade @if($loop->first) show active @endif" id="carriage-{{$trainId}}" role="tabpanel" aria-labelledby="carriage-{{$trainId}}" tabindex="0">
                                    @if (!empty($seatMap['data']) && isset($seatMap['data']['coach_seat_template']))
                                        <div class="wrap-steps-train">
                                            {{-- List template seat  --}}
                                            <div class="right-steps-train">
                                                <div class="border border-1 rounded-3 p-2">
                                                    <div class="wrap-coach-train wrap-coach-train-toatau">
                                                        @if (count($seatMap['data']['coach_seat_template']) > 0)
                                                            @foreach ($seatMap['data']['coach_seat_template'] as $i => $val)
                                                                <div class="coach-train">
                                                                    <table>
                                                                        <tbody>
                                                                            <tr class="coach-row-train">
                                                                                {{ $val['coach_name'] }}
                                                                            </tr>
                                                                            @for ($row = 1; $row <= $val['row_num']; $row++)
                                                                                <tr class="coach-row-train">
                                                                                    @for ($col = 1; $col <= $val['col_num']; $col++)
                                                                                        @php
                                                                                            // Tìm ghế tại vị trí hàng và cột tương ứng'
                                                                                            $seat = collect($val['seats'])->firstWhere(function ($s) use (
                                                                                                $row,
                                                                                                $col,
                                                                                            ) {
                                                                                                return $s['row_num'] == $row && $s['col_num'] == $col;
                                                                                            });
                                                                                        @endphp
                                                                                        @if (isset($seat['is_available']) && $seat['is_available'] == false && $seat['seat_code'] !== 'HL' && !isset($seat['train_data']))
                                                                                            <td class="seat">
                                                                                                <div class="seat-choose-item seat-container seat-unavailable"
                                                                                                    data-disabled="{{ $seat['is_available'] ? 'false' : 'true' }}">
                                                                                                    {{-- {!! renderSeat('', 'unselected') !!} --}}
                                                                                                    <td class="train-hl"></td>
                                                                                                </div>
                                                                                            </td>
                                                                                        @elseif ($seat['is_available'] == false && $seat['seat_code'] == 'HL')
                                                                                            <td class="train-hl"></td>
                                                                                        @elseif($seat)
                                                                                            @if (in_array($seat['train_data']['ticket_id'], array_keys($seatList)))
                                                                                                <td class="seat">
                                                                                                    <div class="seat-choose-item seat-container seat-selected"
                                                                                                        data-disabled="{{ $seat['is_available'] ? 'false' : 'true' }}">
                                                                                                        {!! renderSeat(1, $seat['seat_code']) !!}
                                                                                                    </div>
                                                                                                </td>
                                                                                            @else
                                                                                                <td class="seat">
                                                                                                    <div class="seat-choose-item seat-container"
                                                                                                        data-disabled="{{ $seat['is_available'] ? 'false' : 'true' }}">
                                                                                                        {!! renderSeat('', $seat['seat_code']) !!}
                                                                                                    </div>
                                                                                                </td>
                                                                                            @endif
                                                                                        @else
                                                                                            <td class="seat">
                                                                                                <div class="seat-choose-item  seat-none"
                                                                                                    data-disabled="true"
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
                                                            @endforeach
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @elseif (count($seatMap['data']) > 1 && !isset($seatMap['data']['coach_seat_template']))
                                        <div class="wrap-steps-train">
                                            {{-- List template seat  --}}
                                            <div class="right-steps-train scroll-carriage">
                                                <div class="wrap-shipSeat">
                                                    @foreach ($seatMap['data'] as $i => $carriage)
                                                        <div class="shipSeat gap-3 mb-3 border border-1 rounded-3 p-2">
                                                            <div class="d-flex align-self-center fw-bold">Khoang
                                                                {{ $i + 1 }}</div>
                                                            <div class="bg-secondary-subtle p-4 align-self-center rounded">
                                                                @foreach ($carriage as $y => $seats)
                                                                    <div class=" d-flex gap-5 align-items-center">
                                                                        @foreach ($seats as $seat)
                                                                            @if (isset($seat['is_available']) && $seat['is_available'] == false)
                                                                                <td class="seat">
                                                                                    <div class="seat-choose-item seat-container"
                                                                                        data-disabled="{{ $seat['is_available'] ? 'false' : 'true' }}">
                                                                                        {!! renderSeat(3, 'unselected') !!}
                                                                                    </div>
                                                                                </td>
                                                                            @elseif($seat)
                                                                                @if (in_array($seat['train_data']['ticket_id'], array_keys($seatList)))
                                                                                    <td class="seat">
                                                                                        <div class="seat-choose-item seat-container seat-selected"
                                                                                            data-disabled="{{ $seat['is_available'] ? 'false' : 'true' }}"
                                                                                            data-full-code="{{ $seat['full_code'] }}"
                                                                                            data-seat-code="{{ $seat['seat_code'] }}">
                                                                                            {!! renderSeat(3, $seat['seat_code']) !!}
                                                                                        </div>
                                                                                    </td>
                                                                                @else
                                                                                    <td class="seat">
                                                                                        <div class="seat-choose-item seat-container"
                                                                                            data-disabled="{{ $seat['is_available'] ? 'false' : 'true' }}"
                                                                                            data-full-code="{{ $seat['full_code'] }}"
                                                                                            data-seat-code="{{ $seat['seat_code'] }}"
                                                                                            {{-- data-fare-seat="{{ $seat['train_data']['train_original_fare'] ?? $seat['train_data']['train_fare'] }}" --}}>
                                                                                            {!! renderSeat(3, $seat['seat_code']) !!}
                                                                                        </div>
                                                                                    </td>
                                                                                @endif
                                                                            @else
                                                                                <td class="seat">
                                                                                    <div class="seat-choose-item  seat-none"
                                                                                        data-disabled="true"
                                                                                        style="background-color: transparent;">
                                                                                        <!-- Trường hợp không có ghế -->
                                                                                    </div>
                                                                                </td>
                                                                            @endif
                                                                        @endforeach
                                                                        <p>Tầng {{ $y + 1 }}</p>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="fw-bold">Chưa có dữ liệu</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="w-100">
                        <div class="d-flex justify-content-between w-100 pointer" id="totalAmountModal">
                            <p class="fw-normal text-nowrap mb-0" style="line-height: 20px; letter-spacing: 0px;">
                                Tạm tính
                            </p>
                            <div class="d-flex align-items-center gap-sm-1">
                                <p class="fw-bold mb-0"
                                    style="font-size: 14px; line-height: 20px; letter-spacing: 0px">
                                    {{ formatCurrency((int)array_sum(array_column($seatList, 'discountFare')) * 1000) }}
                                </p>
                                <img src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/expand_less.svg"
                                    alt="icon-expand-less" width="20" height="20">
                            </div>
                        </div>
                        <div class="pt-2 d-none" id="showTotalAmountModal">
                            @foreach ($seatList as $id => $ticket)
                                <div class="d-flex justify-content-between">
                                    <p class="label color--darkness">Giá vé</p>
                                    <div class="d-flex flex-column">
                                        <div class="text-end">
                                            <p class="mb-0 fw-medium">{{ formatCurrency((int) ($ticket['fareSeat'] * 1000)) }} x 1</p>
                                            <p class="mb-0"
                                                style="font-size: 12px;color: rgb(133, 133, 133) !important;">(Toa
                                                {{ $ticket['carriageNumber'] }} - Ghế {{ $id }})</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="d-flex flex-column gap-2" data-bs-toggle="offcanvas" data-bs-target="#changeRight"
                        aria-controls="changeRight">
                        <div class="d-flex justify-content-between">
                            <div class="d-flex gap-1 align-items-center">
                                <img src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/pickup_vex_blue_24dp.svg"
                                    alt="pickup-icon" width="16" height="16">
                                <p class="mb-0 fw-bold" style="line-height: 20px; letter-spacing: 0px;">Điểm đón</p>
                            </div>
                        </div>
                        <div class="gap-1 d-flex flex-column mb-0">
                            <p class="mb-0 fw-normal" style="line-height: 20px; letter-spacing: 0px;">Ga {{ $departure_place }}</p>
                            {{-- <p class="mb-0 fw-normal mb-0 text-secondary"
                                style="line-height: 20px; letter-spacing: 0px;">
                                123 Đường ABC, Quận XYZ
                            </p> --}}
                            <span class="fw-medium mb-0" style="font-size: 14px; line-height: 20px;">
                                Dự kiến đón lúc: {{$segments['pickup_time']}} • {{formatDateTime($segments['departure_time'], "D, d/m/Y", 0, 0, 'vi')}}
                            </span>
                        </div>
                    </div>
                    <div class="d-flex flex-column gap-2" data-bs-toggle="offcanvas" data-bs-target="#changeLeft"
                        aria-controls="changeLeft">
                        <div class="d-flex justify-content-between">
                            <div class="d-flex gap-1 align-items-center">
                                <img src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/dropoff_semantic_negative_12dp.svg"
                                    alt="dropoff-icon" width="16" height="16">
                                <p class="mb-0 fw-bold" style="line-height: 20px; letter-spacing: 0px;">Điểm trả</p>
                            </div>
                        </div>
                        <div class="gap-1 d-flex flex-column mb-0">
                            <p class="mb-0 fw-normal" style="line-height: 20px; letter-spacing: 0px;">Ga {{ $arrival_place }}</p>
                            {{-- <p class="mb-0 fw-normal mb-0 text-secondary"
                                style="line-height: 20px; letter-spacing: 0px;">
                                456 Đường DEF, Quận UVW
                            </p> --}}
                            <span class="fw-medium mb-0" style="font-size: 14px; line-height: 20px;">
                                Dự kiến trả lúc: {{$segments['dropoff_time']}} • {{formatDateTime($segments['arrival_time'], "D, d/m/Y", 0, 0, 'vi')}}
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
        <button type="button" data-bs-dismiss="offcanvas" aria-label="Close"
            class="btn fw-bold d-flex align-items-center justify-content-center w-100 gap-1 pb-2"
            style="height: 48px; line-height: 24px; padding: 12px 0; border-radius: 8px; color: white; background-color: #f37539; border-color: f37539;">
            <span>Đóng</span>
        </button>
    </div>
</div>
<!---------------------------------- End Drawer ---------------------------------->
