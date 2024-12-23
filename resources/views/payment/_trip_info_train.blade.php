<style>
    .flex-column-wrap {
        margin: auto;
    }

    .flex-column-wrap p {
        margin-bottom: 0px !important;
    }
</style>

<!-- Right top -->
<div class="d-flex justify-content-between bg-white border border-light-subtle rounded-2 w-100 p-3 card-border-radius mb-2">
    <div class="d-flex flex-column gap-3 w-100">
        <div class="d-flex justify-content-between w-100 pointer">
            <div class="fw-bold fs-5 mb-0 text-black">Tạm tính</div>
            <div class="d-flex align-items-center gap-1">
                <p class="fw-bold fs-5 mb-0">
                    {{ formatCurrency((float) array_sum(array_column($seatList, 'discountFare')) * 1000) }}</p>
                <i class="fa-solid fa-angle-down p-1" id="totalAmount"></i>
            </div>
        </div>
        <div class="d-flex flex-column gap-2 d-none" id="showTotalAmount">
            @foreach ($seatList as $id => $ticket)
                <div class="card p-1">
                    @if ($ticket['discount_pt'] > 0)
                        <div class="d-flex justify-content-between">
                            <div class="label color--darkness">Giảm giá {{ getTypePassengerStr($ticket['custommerType'], $custommerType) }}
                                <span class="badge bg-primary rounded-pill">{{ $ticket['proportion'] != '100' ? 100 - (int) $ticket['proportion'] . '%' : '' }}</span>
                            </div>
                            <div class="text-end">
                                <p class="mb-0">{{ formatCurrency((float) ($ticket['discount_pt'] * 1000)) }}</p>
                            </div>
                        </div>
                    @endif
                    @if ($ticket['discount_tg'] > 0)
                        <div class="d-flex justify-content-between">
                            <div class="label color--darkness">{{ $ticket['discount_name'] }}
                            </div>
                            <div class="text-end">
                                <p class="mb-0">{{ formatCurrency((float) ($ticket['discount_tg'] * 1000)) }}</p>
                            </div>
                        </div>
                    @endif
                    <div class="d-flex justify-content-between">
                        <div class="label color--darkness">{{ nameTrainSeat($ticket['type']) }} (Toa {{ $ticket['carriageNumber'] }} - Ghế {{ $ticket['seatCode'] }})
                            {{-- <span class="badge bg-primary rounded-pill">{{ $ticket['proportion'] != "100" ? (100 - (int)$ticket['proportion']). "%" : "" }}</span> --}}
                        </div>
                        <div class="text-end">
                            <p class="mb-0 fw-bold">{{ formatCurrency((float) ($ticket['discountFare'] * 1000)) }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Right bottom -->
<div class="d-flex justify-content-between bg-white border border-light-subtle rounded-2 w-100 p-3 card-border-radius mt-2">
    <div class="d-flex flex-column gap-3 w-100">
        <div class="fw-bold fs-5 mb-0 text-black">Thông tin chuyến đi</div>
        <div class="d-flex flex-column gap-3">
            <div class="d-flex flex-column align-items-center bg-white border border-light-subtle rounded-2 w-100">
                <div aria-controls="tripDetailsRight" class="d-flex w-100 p-2 gap-3 border-bottom align-items-center justify-content-between pointer"
                    data-bs-target="#tripDetailsRight" data-bs-toggle="offcanvas">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-train p-i text-primary"></i>
                        <p class="fw-bold mb-0" style="font-size: 14px;">{{ $segments['pickup_time'] }},
                            {{ formatDateTime($segments['pickup_date'], 'd/m/Y') }}</p>
                        <div class="d-flex align-items-center">
                            <img alt="people_alt_black_icon" height="16" src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/people_alt_black_24dp.svg" width="16">
                            <p class="fw-normal mb-0 ms-1 ml-2" style="font-size: 14px;">{{ count($seatList) }}</p>
                        </div>
                    </div>
                    <div>
                        <p class="fw-bold mb-0 text-decoration-underline text-primary" style="font-size: 14px; line-height: 16px; letter-spacing: 0;">Chi tiết</p>
                    </div>
                </div>
                <div class="d-flex flex-column w-100 gap-3" style="padding: 0px 12px 12px;">
                    <div class="d-flex align-items-center w-100 gap-3 border-bottom pointer" style="padding: 10px 0px;">
                        <div>
                            <img alt="avatar" src="https://cafebiz.cafebizcdn.vn/162123310254002176/2024/3/27/1-doan-tau-xuat-phat-9414-1711503459444-1711503460027813290144.jpg"
                                style="width: 65px;height: 45px; border-radius: 4px;">
                        </div>
                        <div class="d-grid align-items-center p-0 flex-grow-1 row-gap-1">
                            <p class="mb-0 fw-semibold" style="font-size: 15px;">Chuyến Tàu {{ $segments['train_number'] }}</p>
                            <p class="mb-0" style="font-size: 14px; line-height: 12px;">{{ $segments['operating'] == 'VNR' ? 'Đường sắt Việt Nam' : 'Dịch vụ tàu khác' }}</p>
                            <p class="mb-0" style="font-size: 14px; line-height: 12px;">
                                @php
                                    // Nhóm các ghế theo carriageNumber
                                    $groupedSeats = [];
                                    // dd($seatList);
                                    foreach ($seatList as $id => $ticket) {
                                        $groupedSeats[$ticket['carriageNumber']][] = $ticket['seatCode'];
                                    }
                                @endphp

                                @foreach ($groupedSeats as $carriageNumber => $seats)
                                    <span>Toa {{ $carriageNumber }}:</span>
                                    @foreach ($seats as $seatId)
                                        <span>Ghế {{ $seatId }}</span>
                                        @if (!$loop->last)
                                            ,
                                        @endif
                                    @endforeach
                                    <br>
                                @endforeach
                        </div>
                    </div>

                    <div class="div-pointer-new">
                        <div class="left-pointer-new">
                            <p class="fw-bold mb-0">{{ $segments['pickup_time'] }} {{ formatDateTime($segments['pickup_date'], '(d/m)') }}</p>
                        </div>
                        <div class="center-pointer-new">
                            <img alt="pickup-icon" height="12" src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/pickup_vex_blue_24dp.svg" width="12">
                        </div>
                        <div class="right-pointer-new">
                            <p class="fw-bold mb-1 lh-1" style="font-size: 14px;">Ga {{ $departure_place }}</p>
                        </div>
                    </div>
                    <div class="div-pointer-new">
                        <div class="left-pointer-new">
                            <p class="fw-bold mb-0">{{ $segments['dropoff_time'] }} {{ formatDateTime($segments['dropoff_date'], '(d/m)') }}</p>
                        </div>
                        <div class="center-pointer-new">
                            <img alt="dropoff-icon" height="12" src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/dropoff_semantic_negative_12dp.svg" width="12">
                        </div>
                        <div class="right-pointer-new">
                            <p class="fw-bold mb-1 lh-1" style="font-size: 14px;">Ga {{ $arrival_place }}</p>
                        </div>
                    </div>
                    <!-- end row -->
                </div>
            </div>
        </div>
    </div>
</div>
