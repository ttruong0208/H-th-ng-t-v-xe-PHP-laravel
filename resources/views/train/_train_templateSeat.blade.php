@if (!empty($seatMap['data']) && isset($seatMap['data']['coach_seat_template']))
    <div class="wrap-steps-train" data-booking-code="{{ $seatMap['booking_code'] }}">
        <div class="left-steps-train">
            <div class="seat-groups-train">
                <div class="wrap-seat-groups">
                    <div class="note-train">Chú thích</div>
                    {{-- List type seat train --}}
                    <div class="seat-info-train">
                        {!! renderSeat(1, 'unselected') !!}
                        <span class="seat-name">Ghế không bán</span>
                    </div>
                    <div class="seat-info-train">
                        {!! renderSeat(1, 'selected') !!}
                        <span class="seat-name">Đang chọn</span>
                    </div>
                    <div class="seat-info-train">
                        {!! renderSeat(1) !!}
                        <span class="seat-name">
                            <div class="seat-name-group">Ghế trống</div>
                        </span>
                    </div>
                </div>
                <div class="type-seat flex mt-3 div-type-flex">
                    <h5>Hành khách: </h5>
                    {{-- Render items in here --}}
                </div>
            </div>
        </div>
        {{-- List template seat  --}}
        <div class="right-steps-train">
            <div class="mt-3 border border-1 rounded-3 p-2">
                <div class="wrap-coach-train">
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
                                                        // Tìm ghế tại vị trí hàng và cột tương ứng
                                                        $seat = collect($val['seats'])->firstWhere(function ($s) use ($row, $col) {
                                                            return $s['row_num'] == $row && $s['col_num'] == $col;
                                                        });
                                                    @endphp
                                                    @if (isset($seat['is_available']) && $seat['is_available'] == false && $seat['seat_code'] !== 'HL' && !isset($seat['train_data']))
                                                        <td class="seat">
                                                            <div class="seat-choose-item seat-container seat-unavailable"
                                                                data-disabled="{{ $seat['is_available'] ? 'false' : 'true' }}">
                                                                {{-- {!! renderSeat('', 'unselected') !!} --}}
                                                            </div>
                                                        </td>
                                                    @elseif ($seat['is_available'] == false && $seat['seat_code'] == 'HL')
                                                        <td class="train-hl"></td>
                                                    @elseif($seat && isset($seat['train_data']))
                                                        <td class="seat">
                                                            <div class="seat-choose-item seat-container" data-carriage-name-app="{{ $carriageNameApp ?? 0 }}"
                                                                data-carriage-number="{{ $carriageNumber ?? 0 }}" data-carriage-type-app="{{ $carriageTypeApp ?? 0 }}"
                                                                data-disabled="{{ $seat['is_available'] ? 'false' : 'true' }}"
                                                                data-fare-seat="{{ $seat['train_data']['train_original_fare'] ?? $seat['train_data']['train_fare'] }}"
                                                                data-full-code="{{ $seat['full_code'] }}"
                                                                data-physical-carriage-id="{{ $seat['train_data']['physical_carriage_id'] ?? '' }}"
                                                                data-physical-seat-id="{{ $seat['train_data']['physical_seat_id'] ?? '' }}"
                                                                data-seat-code="{{ $seat['seat_code'] }}" data-seat-type-id="{{ $seat['train_data']['seat_type_id'] ?? '' }}"
                                                                data-seat-type="{{ $seat['train_data']['seat_type'] ?? '' }}"
                                                                data-status="{{ $seat['train_data']['status']['status'] ?? '' }}"
                                                                data-ticket-id="{{ $seat['train_data']['ticket_id'] ?? '' }}">
                                                                {!! renderSeat('', $seat['seat_code']) !!}
                                                            </div>
                                                        </td>
                                                    @else
                                                        <td class="seat">
                                                            <div class="seat-choose-item  seat-none" data-disabled="true" style="background-color: transparent;">
                                                                <!-- Trường hợp không có ghế -->
                                                            </div>
                                                        </td>
                                                    @endif
                                                @endfor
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
    <div class="wrap-steps-train" data-booking-code="{{ $seatMap['booking_code'] }}">
        <div class="left-steps-train">
            <div class="seat-groups-train">
                <div class="wrap-seat-groups">
                    <div class="note-train">Chú thích</div>
                    {{-- List type seat train --}}
                    <div class="seat-info-train">
                        {!! renderSeat(3, 'unselected') !!}
                        <span class="seat-name">Ghế không bán</span>
                    </div>
                    <div class="seat-info-train">
                        {!! renderSeat(3, 'selected') !!}
                        <span class="seat-name">Đang chọn</span>
                    </div>
                    <div class="seat-info-train">
                        {!! renderSeat(3) !!}
                        <span class="seat-name">
                            <div class="seat-name-group">Ghế trống</div>
                        </span>
                    </div>
                </div>
                <div class="type-seat flex mt-3 div-type-flex">
                    <h5>Hành khách: </h5>
                    {{-- Render items in here --}}
                </div>
            </div>
        </div>
        {{-- List template seat  --}}
        <div class="right-steps-train scroll-carriage">
            <div class="mt-3">
                <div class="wrap-shipSeat">
                    @foreach ($seatMap['data'] as $i => $carriage)
                        <div class="shipSeat gap-3 mb-3 border border-1 rounded-3 p-2">
                            <div class="d-flex align-self-center fw-bold">Khoang {{ $carriageNumber }}</div>
                            <div class="bg-secondary-subtle p-4 align-self-center rounded">
                                @foreach ($carriage as $y => $seats)
                                    <div class=" d-flex gap-5 align-items-center">
                                        @foreach ($seats as $seat)
                                            @if (isset($seat['is_available']) && $seat['is_available'] == false)
                                                <td class="seat">
                                                    <div class="seat-choose-item seat-container" data-disabled="{{ $seat['is_available'] ? 'false' : 'true' }}">
                                                        {!! renderSeat(3, 'unselected') !!}

                                                    </div>
                                                </td>
                                            @elseif($seat && isset($seat['train_data']))
                                                <td class="seat">
                                                    <div class="seat-choose-item seat-container" data-carriage-number="{{ $carriageNumber ?? 0 }}"
                                                        data-disabled="{{ $seat['is_available'] ? 'false' : 'true' }}"
                                                        data-fare-seat="{{ $seat['train_data']['train_original_fare'] ?? $seat['train_data']['train_fare'] }}"
                                                        data-full-code="{{ $seat['full_code'] }}"
                                                        data-physical-carriage-id="{{ $seat['train_data']['physical_carriage_id'] ?? '' }}"
                                                        data-physical-seat-id="{{ $seat['train_data']['physical_seat_id'] ?? '' }}" data-seat-code="{{ $seat['seat_code'] }}"
                                                        data-seat-type-id="{{ $seat['train_data']['seat_type_id'] ?? '' }}"
                                                        data-seat-type="{{ $seat['train_data']['seat_type'] ?? '' }}" data-status="{{ $seat['train_data']['status']['status'] }}"
                                                        data-ticket-id="{{ $seat['train_data']['ticket_id'] ?? '' }}">
                                                        {!! renderSeat(3, $seat['seat_code']) !!}
                                                    </div>
                                                </td>
                                            @else
                                                <td class="seat">
                                                    <div class="seat-choose-item  seat-none" data-disabled="true" style="background-color: transparent;">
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
    </div>
@else
    <div class="fw-bold">Chưa có dữ liệu</div>
@endif
<script>
    $(document).ready(function() {
        const bookingCode = $('.wrap-steps-train').data('booking-code');
        let listSeatChoosed = JSON.parse(localStorage.getItem('listSeatChoosed')) || {};

        $('.seat-container').on('click', function() {
            const seatItem = $(this);
            if ($(this).data('disabled') === 'true') return;
            const seatCode = seatItem.data('seat-code');
            const seatFare = parseInt(seatItem.data('fare-seat'));
            const fullCode = seatItem.data('full-code');
            const seatType = seatItem.data('seat-type');
            const seatTypeId = seatItem.data('seat-type-id');
            const carriageNumber = seatItem.data('carriage-number');
            const carriageTypeApp = seatItem.data('carriage-type-app');
            const carriageNameApp = seatItem.data('carriage-name-app');
            const ticketId = seatItem.data('ticket-id');
            const physicalSeatId = seatItem.data('physical-seat-id');
            const physicalCarriageId = seatItem.data('physical-carriage-id');
            const discountDepartureStation = $('input[name="discount_departure_station"]').val();
            const discountArrivalStation = $('input[name="discount_arrival_station"]').val();
            const trainNumber = $('input[name="train_number"]').val();
            const pickupTime = $('input[name="pickup_time"]').val();
            const pickupDate = $('input[name="pickup_date"]').val();
            const departureDate = $('input[name="departure_date"]').val();
            const pickupDateCode = $('input[name="pickup_date_code"]').val();
            const trainId = $('input[name="train_id"]').val();
            const physicalTrainId = $('input[name="physical_train_id"]').val();

            const startPoint = localStorage.getItem("train_select_from");
            const endPoint = localStorage.getItem("train_select_to");

            if (seatItem.hasClass('seat-selected')) {
                delete listSeatChoosed[seatCode];
                seatItem.removeClass('seat-selected');
                localStorage.setItem('listSeatChoosed', JSON.stringify(listSeatChoosed));
                updateTotalAndSeats();
                // Cannot delete this func
                // const seatData = {
                //     ticketId: ticketId,
                //     bookingCode: bookingCode,
                //     trainId,
                //     physicalSeatId: physicalSeatId,
                //     physicalCarriageId: physicalCarriageId,
                //     physicalTrainId
                // };
                // $.ajax({
                //     url: `/api/booking/release-seat`,
                //     type: 'POST',
                //     data: {
                //         seat: seatData,
                //         _token: $('meta[name="csrf-token"]').attr('content')
                //     },
                //     success: function(response) {
                //         if (response.error) {
                //             alert('Đã xảy ra lỗi: ' + response.error);
                //         }
                //         if (response.lockSeat.status !== 1) {
                //             alert("Huỷ khoá ghế bị lỗi, Vui lòng liên hệ hỗ trợ");
                //         } else {
                //             console.log(response);
                //             delete listSeatChoosed[seatCode];
                //             seatItem.removeClass('seat-selected');
                //         }
                //     },
                //     error: function(xhr, status, error) {
                //         alert('Đã xảy ra lỗi: ' + error);
                //     }
                // });

            } else {
                if (Object.keys(listSeatChoosed).length < $('input[name="user_type"]').length) {
                    const radio = $('input[name="user_type"]:checked');
                    const selectedType = radio.val();
                    const seatData = {
                        from: startPoint,
                        to: endPoint,
                        fareSeat: seatFare,
                        fullCode: fullCode,
                        seatType: seatType,
                        seatTypeId: seatTypeId,
                        carriageNumber: carriageNumber,
                        type: selectedType,
                        custommerType: radio.attr('data-customer_type'),
                        proportion: radio.attr('data-proportion'),
                        ticketId: ticketId,
                        physicalSeatId: physicalSeatId,
                        physicalCarriageId: physicalCarriageId,
                        bookingCode: bookingCode,
                        carriageTypeApp,
                        carriageNameApp,
                        discountDepartureStation,
                        discountArrivalStation,
                        trainNumber,
                        pickupTime,
                        pickupDate,
                        departureDate,
                        pickupDateCode,
                        trainId,
                        physicalTrainId
                    };
                    // console.log(seatData);
                    // Kiểm tra xem có ghế cùng loại người dùng đã chọn chưa
                    const existingSeat = Object.keys(listSeatChoosed).find(
                        key => listSeatChoosed[key].type === selectedType
                    );

                    if (existingSeat) {
                        Object.assign(listSeatChoosed[existingSeat], seatData);
                    } else {
                        listSeatChoosed[seatCode] = seatData;
                        console.log(seatData);
                        $.ajax({
                            url: `/api/discount/tau-hoa`,
                            type: 'POST',
                            data: {
                                seat: seatData,
                                _token: $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                if (response.error) {
                                    alert('Đã xảy ra lỗi: ' + response.error);
                                } else {
                                    // Get discount value & signature
                                    if (response && response.discount_calculation) {
                                        seatData.signature = response.discount_calculation.signature;
                                        seatData.discountFare = (response.discount_calculation.train_fare != seatData.fareSeat) ? response
                                            .discount_calculation.train_fare : seatData.fareSeat;
                                    }
                                    // Update UI
                                    seatItem.addClass('seat-selected');
                                    localStorage.setItem('listSeatChoosed', JSON.stringify(listSeatChoosed));
                                    updateTotalAndSeats();
                                }
                            },
                            error: function(xhr, status, error) {
                                alert('Đã xảy ra lỗi: ' + error);
                            }
                        });
                    }
                    // console.log(listSeatChoosed);
                    // Tự động chọn radio tiếp theo
                    const radios = $('input[name="user_type"]');
                    const nextIndex = radios.index(radio) + 1;
                    if (nextIndex < radios.length) {
                        radios.eq(nextIndex).prop('checked', true);
                    } else {
                        radios.first().prop('checked', true);
                    }
                } else {
                    $('#modals-warning').modal('show');
                }
            }
        });

        function updateTotalAndSeats() {
            let total = 0;
            const selectedSeats = Object.keys(listSeatChoosed);
            const seatNumbers = selectedSeats.join(', ');

            // Tính tổng giá
            for (const seat of selectedSeats) {
                total += listSeatChoosed[seat].discountFare;
            }

            let totalStr = total.toLocaleString('vi-VN', {
                style: 'decimal',
                minimumFractionDigits: 3,
                maximumFractionDigits: 3
            }) + 'đ';

            if (selectedSeats.length > 0) {
                $('.right-total-amount-train').removeClass('d-none').addClass('d-flex');
                $('.right-total-train').text(totalStr);
                $('.left-seat-train').text(seatNumbers);
            } else {
                $('.right-total-amount-train').addClass('d-none');
            }
        }

        function handleRenderTypeUser() {
            for (const key in userPresent) {
                const userType = userPresent[key];
                for (let index = 0; index < userType.valuePrefix; index++) {
                    let count = index + 1;
                    const dataHtml = `
                            <div class="item-child">
                                <label for="${key}-${count}" class="child-type">
                                    <h6><b>${userType.label} ${count}</b></h6>
                                    <div>Bấm để chọn chỗ</div>
                                </label>
                                <input type="radio" value="${userType.numberType}-${count}" data-proportion=${userType.proportion} data-customer_type="${userType.dataCustomerType}" name="user_type" id="${key}-${count}"/>
                            </div>`;
                    $('.type-seat').append(dataHtml);
                }
            }

            $('input[name="user_type"]').first().prop('checked', true);
        }
        handleRenderTypeUser();
    });
</script>
