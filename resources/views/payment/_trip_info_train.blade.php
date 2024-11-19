<style>
.flex-column-wrap{
    margin: auto; 
}

.flex-column-wrap p{
   margin-bottom: 0px !important;
}
</style>

<!-- Right top -->
<div
    class="d-flex justify-content-between bg-white border border-light-subtle rounded-2 w-100 p-3 card-border-radius mb-2">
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
                <div class="d-flex justify-content-between">
                    <div class="label color--darkness">{{ nameTrainSeat($ticket['type']) }} (Toa
                        {{ $ticket['carriageNumber'] }} - Ghế {{ $id }})
                        {{-- <span class="badge bg-primary rounded-pill">{{ $ticket['proportion'] != "100" ? (100 - (int)$ticket['proportion']). "%" : "" }}</span> --}}
                    </div>
                    <div class="text-end">
                        <p class="mb-0">{{ formatCurrency((float) ($ticket['discountFare'] * 1000)) }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
<!-- Right bottom -->
<div
    class="d-flex justify-content-between bg-white border border-light-subtle rounded-2 w-100 p-3 card-border-radius mt-2">
    <div class="d-flex flex-column gap-3 w-100">
        <div class="fw-bold fs-5 mb-0 text-black">Thông tin chuyến đi</div>
        <div class="d-flex flex-column gap-3">
            <div class="d-flex flex-column align-items-center bg-white border border-light-subtle rounded-2 w-100">
                <div data-bs-toggle="offcanvas" data-bs-target="#tripDetailsRight" aria-controls="tripDetailsRight"
                    class="d-flex w-100 p-2 gap-3 border-bottom align-items-center justify-content-between pointer">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-train p-i text-primary"></i>
                        <p class="fw-bold mb-0" style="font-size: 14px;">{{ $segments['pickup_time'] }},
                            {{ formatDateTime($segments['pickup_date'], 'd/m/Y')}}</p>
                        <div class="d-flex align-items-center">
                            <img src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/people_alt_black_24dp.svg"
                                alt="people_alt_black_icon" width="16" height="16">
                            <p class="fw-normal mb-0 ms-1 ml-2" style="font-size: 14px;">{{ count($seatList) }}</p>
                        </div>
                    </div>
                    <div>
                        <p class="fw-bold mb-0 text-decoration-underline text-primary"
                            style="font-size: 14px; line-height: 16px; letter-spacing: 0;">Chi tiết</p>
                    </div>
                </div>
                <div class="d-flex flex-column w-100 gap-3" style="padding: 0px 12px 12px;">
                    <div class="d-flex align-items-center w-100 gap-3 border-bottom pointer" style="padding: 10px 0px;">
                        <div>
                            <img src="https://cafebiz.cafebizcdn.vn/162123310254002176/2024/3/27/1-doan-tau-xuat-phat-9414-1711503459444-1711503460027813290144.jpg"
                                alt="avatar" style="width: 65px;height: 45px; border-radius: 4px;">
                        </div>
                        <div class="d-grid align-items-center p-0 flex-grow-1 row-gap-1">
                            <p class="mb-0 fw-semibold" style="font-size: 15px;">Chuyến Tàu {{ $segments['train_number'] }}</p>
                            <p class="mb-0" style="font-size: 14px; line-height: 12px;">{{ $segments['operating'] == "VNR" ? 'Đường sắt Việt Nam' : 'Dịch vụ tàu khác'}}</p>
                            <p class="mb-0" style="font-size: 14px; line-height: 12px;">
                            @php
                                // Nhóm các ghế theo carriageNumber
                                $groupedSeats = [];
                                foreach ($seatList as $id => $ticket) {
                                    $groupedSeats[$ticket['carriageNumber']][] = $id;
                                }
                            @endphp

                            @foreach ($groupedSeats as $carriageNumber => $seats)
                                <span>Toa {{ $carriageNumber }}:</span>
                                @foreach ($seats as $seatId)
                                    <span>Ghế {{ $seatId }}</span>@if(!$loop->last), @endif
                                @endforeach
                                <br>
                            @endforeach
                        </div>
                    </div>
                    {{-- <div class="d-flex position-relative w-100">
                        <div class="mx-auto d-grid w-100">
                            <div class="d-flex pointer d-flex-pointer" data-bs-toggle="offcanvas" data-bs-target="#changeRight"
                                aria-controls="changeRight">
                                <div class="d-flex flex-column justify-content-between">
                                    <div class="text-nowrap mx-auto text-center" style="min-width: 100px;">
                                        <p class="fw-bold mb-0">{{ $segments['pickup_time'] }} {{formatDateTime($segments['pickup_date'], '(d/m)')}}</p>
                                    </div>
                                </div>
                                <div class="d-flex flex-column justify-content-between">
                                    <div class="d-flex flex-column justify-content-between mx-auto"
                                        style="padding: 0px 16px 4px; width: 44px;">
                                        <img src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/pickup_vex_blue_24dp.svg"
                                            alt="pickup-icon" width="12" height="12">
                                    </div>
                                </div>
                                <div class="d-flex gap-2 mx-auto justify-content-between w-100">
                                    <div class="d-flex flex-column w-100 flex-column-wrap">
                                        <p class="fw-bold mb-1 lh-1" style="font-size: 12px;">Ga {{ $departure_place }}</p>
                                    </div>
                                </div>
                            </div>
                            <!-- end row -->
                            <div class="d-flex pointer d-flex-pointer" data-bs-toggle="offcanvas" data-bs-target="#changeLeft"
                                aria-controls="changeLeft">
                                <div class="d-flex flex-column justify-content-between">
                                    <div class="text-nowrap mx-auto text-center" style="min-width: 100px;">
                                        <p class="fw-bold mb-0">{{ $segments['dropoff_time'] }} {{formatDateTime($segments['dropoff_date'], '(d/m)')}}</p>
                                    </div>
                                </div>
                                <div class="d-flex flex-column justify-content-between">
                                    <div class="d-flex" style="min-height: 24px;">
                                        <div class="d-flex flex-column justify-content-between mx-auto"
                                            style="padding: 4px 16px 16px;">
                                            <img src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/dropoff_semantic_negative_12dp.svg"
                                                alt="dropoff-icon" width="12" height="12">
                                        </div>
                                        <div class="border-end border-light" style="border-width: 1px;"></div>
                                        <div class="border-start border-light" style="border-width: 1px;"></div>
                                    </div>
                                </div>
                                <div class="d-flex gap-2 mx-auto justify-content-between w-100">
                                    <div class="d-flex flex-column w-100 flex-column-wrap">
                                        <p class="fw-bold mb-1 lh-1" style="font-size: 12px;">Ga {{ $arrival_place }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                    <div class="div-pointer-new">
                        <div class="left-pointer-new">
                            <p class="fw-bold mb-0">{{ $segments['pickup_time'] }} {{formatDateTime($segments['pickup_date'], '(d/m)')}}</p>
                        </div>
                        <div class="center-pointer-new">
                            <img src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/pickup_vex_blue_24dp.svg"
                            alt="pickup-icon" width="12" height="12">
                        </div>
                        <div class="right-pointer-new">
                            <p class="fw-bold mb-1 lh-1" style="font-size: 14px;">Ga {{ $departure_place }}</p>
                        </div>
                    </div>
                    <div class="div-pointer-new">
                        <div class="left-pointer-new">
                            <p class="fw-bold mb-0">{{ $segments['dropoff_time'] }} {{formatDateTime($segments['dropoff_date'], '(d/m)')}}</p>
                        </div>
                        <div class="center-pointer-new">
                            <img src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/dropoff_semantic_negative_12dp.svg"
                            alt="dropoff-icon" width="12" height="12">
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