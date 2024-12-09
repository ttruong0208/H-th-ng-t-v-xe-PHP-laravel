@if (!empty($seatMap['data']) && isset($seatMap['data']['coach_seat_template']))
    <div class="wrap-steps-train" data-booking-code="{{ $seatMap['booking_code'] }}" data-carriage-number="{{ $carriageNumber }}">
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
                                                    @if (isset($seat['is_available']) && $seat['is_available'] == true && isset($seat['train_data']) && $seat['train_data']['status']['status'] != 3)
                                                        <td class="seat">
                                                            <div class="seat-choose-item seat-container seat-unavailable"
                                                                data-disabled="{{ $seat['is_available'] ? 'false' : 'true' }}">
                                                                {!! renderSeat('', 'unselected') !!}
                                                            </div>
                                                        </td>
                                                    @elseif ($seat['is_available'] == false && $seat['seat_code'] === 'HL' && !isset($seat['train_data']))
                                                        <td class="train-hl"></td>
                                                    @elseif(isset($seat['is_available']) && $seat['is_available'] == true && isset($seat['train_data']) && $seat['train_data']['status']['status'] == 3)
                                                        <td class="seat" data-bs-title="Ghế {{ $seat['seat_code'] }}" data-bs-toggle="tooltip"
                                                            data-ticket-id="{{ $seat['train_data']['ticket_id'] }}">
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
    <div class="wrap-steps-train" data-booking-code="{{ $seatMap['booking_code'] }}" data-carriage-number="{{ $carriageNumber }}">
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
            </div>
        </div>
        {{-- List template seat  --}}
        <div class="right-steps-train scroll-carriage">
            <div class="mt-3">
                <div class="wrap-shipSeat">
                    @foreach ($seatMap['data'] as $i => $carriage)
                        <div class="shipSeat gap-3 mb-3 border border-1 rounded-3 p-2">
                            <div class="d-flex align-self-center fw-bold">Khoang {{ ($i+1) }}</div>
                            <div class="bg-secondary-subtle p-4 align-self-center rounded">
                                @foreach ($carriage as $y => $seats)
                                    <div class=" d-flex gap-5 align-items-center">
                                        @foreach ($seats as $seat)
                                            @if (isset($seat['is_available']) && $seat['is_available'] == false)
                                                <div class="seat mt-2">
                                                    <div class="seat-choose-item seat-container p-1" data-disabled="{{ $seat['is_available'] ? 'false' : 'true' }}">
                                                        {!! renderSeat(3, 'unselected') !!}
                                                    </div>
                                                </div>
                                            @elseif($seat && isset($seat['train_data']) && $seat['train_data']['status']['status'] == 3)
                                                <div class="seat mt-2" data-bs-title="Ghế {{ $seat['seat_code'] }}" data-bs-toggle="tooltip"  data-ticket-id="{{ $seat['train_data']['ticket_id'] }}">
                                                    <div class="seat-choose-item seat-container p-1" data-carriage-name-app="{{ $carriageNameApp ?? 0 }}"
                                                        data-carriage-number="{{ $carriageNumber ?? 0 }}" data-carriage-type-app="{{ $carriageTypeApp ?? 0 }}"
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
                                                </div>
                                            @else
                                            <div class="seat mt-2 p-1" data-bs-title="Ghế {{ $seat['seat_code'] }}" data-bs-toggle="tooltip" data-ticket-id="{{ $seat['train_data']['ticket_id'] }}">
                                                    <!-- Trường hợp không có ghế -->
                                                    {!! renderSeat(3, 'unselected') !!}
                                                </div>
                                            @endif
                                        @endforeach
                                        <p class="mt-2">Tầng {{ $y + 1 }}</p>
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
