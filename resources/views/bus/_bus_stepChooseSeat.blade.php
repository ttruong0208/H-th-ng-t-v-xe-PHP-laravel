@if ($config != 'CALLING')
    <div class="card card-body card-body-new">
        <div class="wizard-step active step-bus1" id="step1-{{ $keyId }}">
            <div class="wrap-card-body">
                <div class="steps-container">
                    <div class="step step-active">
                        <div class="step-icon">1</div>
                        <div class="step-content step-content1">
                            <div class="step-title">Chỗ mong muốn</div>
                        </div>
                        <div class="step-tail"></div>
                    </div>
                    <div class="step step-inactive">
                        <div class="step-icon step-icon-2 step-content2">2</div>
                        <div class="step-content">
                            <div class="step-title step-title2">Điểm đón trả</div>
                        </div>
                        <div class="step-tail"></div>
                    </div>
                </div>
            </div>
            <div class="trust-message">
                <p class="trust-message-text"><i class="fas fa-shield-alt"></i> Sbay cam kết giữ đúng chỗ của bạn.</p>
            </div>
            <div class="container-steps-content">
                <div class="wrap-steps-content">
                    <div class="left-steps-content left-step-bus1">
                        @if (count($seatTemplateMap) > 0 && isset($seatMap['vehicle']['seat_type']) && $unchoosable != 1)
                            <div class="seat-groups">
                                <div class="note">Chú thích</div>
                                <div class="seat-info">
                                    {!! renderSeat($seatMap['vehicle']['seat_type'], 'unselected') !!}
                                    <span class="seat-name">Đã bán</span>
                                </div>
                                <div class="seat-info">
                                    {!! renderSeat($seatMap['vehicle']['seat_type'], 'selected') !!}
                                    <span class="seat-name">Đang chọn</span>
                                </div>
                                @if (count($seatGroupFare) > 0)
                                    @foreach ($seatGroupFare as $seatFare)
                                        <div class="seat-info">
                                            {!! renderSeat($seatMap['vehicle']['seat_type'], 0, 0, $seatFare['seat_color'] ?? 0) !!}
                                            <span class="seat-name">
                                                @if (isset($seatFare['seat_groups']) && count($seatFare['seat_groups']) > 0)
                                                    @foreach ($seatFare['seat_groups'] as $seat)
                                                        <div class="seat-name">{{ $seat['seat_group'] }}</div>
                                                        <div class="seat-original">
                                                            @if ($seat['fares']['operator_discount'] != null && $seat['fares']['operator_discount'] != 0)
                                                                <strong>{{ formatCurrency($seat['fare']) }}</strong>
                                                                <span class="seat-fare-original">{{ formatCurrency($seat['fares']['original']) }}</span>
                                                            @else
                                                                <strong>{{ formatCurrency($seat['fare']) }}</strong>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <div class="seat-name">{{ $seatFare['seat_group'] }}</div>
                                                    <div class="seat-original">
                                                        @if ($seatFare['fares']['operator_discount'] != null && $seatFare['fares']['operator_discount'] != 0)
                                                            <strong>{{ formatCurrency($seatFare['fare']) }}</strong>
                                                            <span class="seat-fare-original">{{ formatCurrency($seatFare['fares']['original']) }}</span>
                                                        @else
                                                            <strong>{{ formatCurrency($seatFare['fare']) }}</strong>
                                                        @endif
                                                    </div>
                                                @endif
                                            </span>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        @else
                            <div class="seat-note">
                                <div class="label">Lưu ý</div>
                                <div>Chuyến này không hỗ trợ chọn chỗ trước</div>
                            </div>
                        @endif
                    </div>
                    <div class="right-steps-content right-step-bus1">
                        @if (count($seatTemplateMap) > 0 && $unchoosable != 1)
                            @foreach ($seatTemplateMap as $i => $coach)
                                <div class="wrap-coach">
                                    <div class="mb-2 mt-2">
                                        <span>{{ $coach['coach_name'] }}</span>
                                    </div>
                                    <div class="coach">
                                        <table>
                                            <tbody>
                                                <tr class="coach-row">
                                                    @if ($i == 0)
                                                        <div class="seat-thumbnail-helm">
                                                            {!! renderSeat(0) !!}
                                                        </div>
                                                    @endif
                                                </tr>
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
                                                                    <div class="seat-choose-item seat-container" data-disabled="{{ $seat['is_available'] ? 'false' : 'true' }}">
                                                                        {!! renderSeat($seatMap['vehicle']['seat_type'], 'unselected', '') !!}
                                                                    </div>
                                                                </td>
                                                            @elseif (isset($seat['is_available']) && $seat['is_available'] == true && $seat && $seat['seat_code'] != 'nhà vs')
                                                                <td @if (isset($seat['seat_groups']) && is_array($seat['seat_groups'])) data-bs-toggle="tooltip" data-bs-title="Ghế {{ $seat['seat_code'] }}" @endif
                                                                    class="seat">
                                                                    <div @if (isset($seat['seat_groups']) && is_array($seat['seat_groups'])) data-bs-target="#seat-group-{{ $seat['seat_code'] }}" data-bs-toggle="modal"
                                                                        @else data-bs-toggle="tooltip" data-bs-title="Ghế {{ $seat['seat_code'] }} - {{ formatCurrency($seat['fare'] ?? (int) $seat['fares']['original'] - (int) $seat['fares']['operator_discount']) }}" @endif
                                                                        class="seat-choose-item seat-container" data-disabled="{{ $seat['is_available'] ? 'false' : 'true' }}"
                                                                        data-fare-seat="{{ $seat['fare'] ?? (int) $seat['fares']['original'] - (int) $seat['fares']['operator_discount'] }}"
                                                                        data-full-code="{{ $seat['full_code'] }}" data-seat-code="{{ $seat['seat_code'] }}"
                                                                        data-seat-groups='@json($seat['seat_groups'] ?? [])'>
                                                                        {!! renderSeat($seatMap['vehicle']['seat_type'], $seat['seat_code'], 'default', $seat['seat_color'] ?? '') !!}
                                                                    </div>
                                                                    @if (isset($seat['seat_groups']) && is_array($seat['seat_groups']))
                                                                        <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false"
                                                                            id="seat-group-{{ $seat['seat_code'] }}">
                                                                            <div class="modal-dialog modal-dialog-new modal-dialog-centered">
                                                                                <div class="modal-content">
                                                                                    <div class="wrap-content">
                                                                                        <h6 class="modal-title fs-5">Mã giường: {{ $seat['seat_code'] }}</h6>
                                                                                        <button aria-label="close" class="btn-close btn-modal-content btn-close-group"
                                                                                            data-bs-dismiss="modal" type="button"></button>
                                                                                    </div>
                                                                                    <div class="text-modal text-left">
                                                                                        <p class="text-start">Đây là giường có thể nằm tối đa 2 khách.<br>
                                                                                            Giá vé sẽ tương ứng với số lượng khách.</p>
                                                                                    </div>
                                                                                    <div class="group-chosen mb-2">
                                                                                        <ul class="list-group list-group-horizontal border-0 w-100">
                                                                                            @foreach ($seat['seat_groups'] as $i => $val)
                                                                                                <li class="list-group-item right-group-chosen p-4 {{ $i == 0 ? 'active' : '' }}"
                                                                                                    data-code="{{ $val['seat_group_id'] }}"
                                                                                                    data-fare="{{ $val['fare'] ?? (int) $val['fares']['original'] - (int) $val['fares']['operator_discount'] }}">
                                                                                                    <p class="text-chosen-t">{{ $val['seat_group'] }}</p>
                                                                                                    <p class="text-chosen-b">{{ formatCurrency($val['fare']) }}</p>
                                                                                                </li>
                                                                                            @endforeach
                                                                                        </ul>
                                                                                    </div>
                                                                                    <button class="btn btn-primary btn-confirm-seat" type="button"><span>Xác nhận</span></button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    @endif
                                                                </td>
                                                            @else
                                                                <td class="seat">
                                                                    <div class="seat-choose-item  seat-none" data-disabled="true" style="background-color: transparent;">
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
                        @else
                            @if (isset($seatMap['vehicle']))
                                <div class="online-note-selection">
                                    <div class="title">
                                        <div class="d-flex flex-row justify-content-between">
                                            <p class="p-0 m-0">Số lượng khách</p>
                                            <div class="content">{{ $seatMap['vehicle']['seat_type'] !== 1 ? 'Giường' : 'Ghế' }} còn trống:
                                                {{ $seatMap ? $seatMap['total_available_seats'] : 'Không' }} </div>
                                        </div>
                                    </div>
                                    <div class="seat-group-selection" data-fares="{{ implode(',', array_keys($allSeatData)) }}">
                                        @foreach ($allSeatData as $fare => $seats)
                                            <div class="d-flex w-100 justify-content-between pt-1 pb-1">
                                                <div class="d-flex flex-row align-items-center">
                                                    {!! renderSeat($seats[0]['seat_type'], '', '', $seats[0]['seat_color']) !!}
                                                    <div style="color: rgb(184, 184, 184);"> · {{ formatCurrency($fare) }}</div>
                                                </div>
                                                <div class="seat-quantity-input" data-fare="{{ $fare }}" data-key="{{ $keyId }}"
                                                    data-seats="{{ json_encode($seats) }}" data-unchoosable="{{ $unchoosable }}">
                                                    <i class="fas fa-minus-circle qty-sub-icon"></i>
                                                    <span class="qty-value" data-max-value={{ count($seats) }}>0</span>
                                                    <i class="fas fa-plus-circle qty-plus-icon"></i>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="wizard-step step-bus2" id="step2-{{ $keyId }}">
            <div class="wrap-card-body">
                <div class="steps-container">
                    <div class="step step-active">
                        <div class="step-icon step-icon-step2"><i class="far fa-check-circle"></i></div>
                        <div class="step-content step-content1">
                            <div class="step-title step-title-step2">Chỗ mong muốn</div>
                        </div>
                        <div class="step-tail"></div>
                    </div>
                    <div class="step step-inactive">
                        <div class="step-icon  step-content2">2</div>
                        <div class="step-content">
                            <div class="step-title ">Điểm đón trả</div>
                        </div>
                        <div class="step-tail"></div>
                    </div>
                </div>
            </div>
            <div class="trust-message">
                <p class="trust-message-text"><i class="fas fa-shield-alt"></i> An tâm được đón đúng
                    nơi, trả đúng chỗ đã chọn và dễ dàng thay đổi khi cần.</p>
            </div>
            <div class="container-steps-content">
                <div class="wrap-steps-content">
                    <div class="left-steps-content left-step-bus2">
                        <div class="wrap-pick-up-point pickup-point">
                            <div class="container-wrap-pick-up-point">
                                <p class="text-pick-up-point">Điểm đón</p>
                                <div class="div-sapxep-diemon">
                                    <div class="label-container">
                                        <p class="text-pick-up-point-arrange">
                                            Sắp xếp theo
                                        </p>
                                    </div>
                                    <div class="value-container">
                                        <select class="form-select filter-drop-pickup" id="select_pickup" name="select_pickup">
                                            <option selected value="1">Sớm nhất</option>
                                            <option value="2">Trễ nhất</option>
                                            <option value="3">Gần nhất</option>
                                        </select>
                                        <button class="custom-address-button">
                                            <span class="change-link text-pick-up-point-maps" id="changeLink" style="display: none;">Thay đổi</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="container-group-items-pick-up-point d-flex flex-column" id="items-pick-up-point">
                                @foreach ($pickupPoints as $index => $point)
                                    @if (isset($point['areaDetail']))
                                        <div class="form-check item point_id-1 item-pick-up" data-id="{{ $point['id'] }}" data-point-id="{{ $point['point_id'] }}"
                                            data-time="{{ $point['real_time'] }}" style="height: 200px; display: inline-table;">
                                            <input {{ $index == 0 ? 'checked' : '' }} class="form-check-input radio-point"
                                                data-min-custommer="{{ $point['min_customer'] ?? 0 }}" data-name="{{ $point['name'] }}"
                                                id="rdioCheckPickup-{{ $index }}" name="rdioPickupPoint-{{ $keyId }}" type="radio" 
                                                @if ($point['surcharge'] > 0) data-surcharge-tiers="{{ $point['surcharge_tiers'] }}" @endif
                                                data-surcharge-type="{{ $point['surcharge_type'] }}" data-surcharge="{{ $point['surcharge'] }}"
                                                value="{{ $point['id'] }}">
                                            <label class="form-check-label-title" for="rdioCheckPickup-{{ $index }}">
                                                <div class="fw-bold">
                                                    {{ formatDateTime($point['real_time'], 'H:i • (d/m)') }}
                                                </div>
                                                <div>{{ $point['name'] }}, {{ $point['areaDetail']['city_name'] }}</div>
                                            </label>
                                            <!-- Note -->
                                            <p class="text-form-check-label-t">
                                                {{ $point['note'] ?? '' }}
                                            </p>
                                            <!-- Modal Trigger -->
                                            <p class="text-form-check-label-t">
                                                {{ $point['surcharge'] > 0 ? ($point['surcharge_type'] == 1 ? 'Nhà xe phụ thu' : 'VXR phụ thu') : '' }}
                                            </p>
                                            <div class="form-check-label-map">
                                                <i class="fa-solid fa-location-dot me-1"></i>{{ $point['address'] }}
                                                <a data-bs-target="#mapModal{{ $index }}" data-bs-toggle="modal" href="#"
                                                    onclick="loadMap('{{ $index }}', '{{ $point['areaDetail']['latitude'] ?? 0 }}', '{{ $point['areaDetail']['longitude'] ?? 0 }}')">
                                                    Bản đồ</a>
                                            </div> 
                                            @if ($point['unfixed_point'] == 1)
                                                <p class="text-form-check-label-t">Vui lòng nhập địa chỉ cụ thể muốn được đón</p>
                                                <textarea class="ant-input transfer-address p-1" id="rdioPickupPointAddress-{{ $keyId }}" name="pickupNonFixed" placeholder="Nhập địa chỉ của điểm đón" required
                                                    style="width: 90%; border: 1px solid rgb(192, 192, 192)"></textarea>
                                            @endif
                                            <!-- Modal Structure -->
                                            <div aria-labelledby="mapModalLabel{{ $index }}" class="modal fade" id="mapModal{{ $index }}" tabindex="-1">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title-map text-center" id="mapModalLabel{{ $index }}">
                                                                {{ $point['name'] }},
                                                                {{ $point['areaDetail']['city_name'] }}
                                                            </h5>
                                                            <button aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <!-- Map Container -->
                                                            <div class="mapouter" id="mapContainer{{ $index }}">
                                                                <div class="d-flex h-100 w-100 align-items-center justify-content-center">
                                                                    <div class="spinner-border" role="status">
                                                                        <span class="visually-hidden">Loading...</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div>{{ $point['note'] }}</div>
                                    @endif
                                @endforeach
                                {{-- {{ dd($transferPoints) }} --}}
                                @foreach ($transferPoints as $index => $point)
                                    @if (isset($point['areaDetail']))
                                        <div class="form-check item point_id-1 item-pick-up" data-id="{{ $point['id'] }}" data-point-id="{{ $point['point_id'] }}"
                                            data-time="{{ $point['real_time'] }}" style="height: 200px; display: inline-table;">
                                            <input class="form-check-input radio-point" data-min-custommer="{{ $point['min_customer'] ?? 0 }}" data-name="{{ $point['name'] }}"
                                                id="rdioCheckTransfer-{{ $index }}" name="rdioPickupPoint-{{ $keyId }}" type="radio"
                                                @if ($point['surcharge'] > 0) data-surcharge-tiers="{{ $point['surcharge_tiers'] }}" @endif
                                                data-surcharge-type="{{ $point['surcharge_type'] }}" data-surcharge="{{ $point['surcharge'] }}"
                                                value="{{ $point['id'] }}">
                                            <label class="form-check-label-title" for="rdioCheckTransfer-{{ $index }}">
                                                <div class="fw-bold">
                                                    {{ formatDateTime($point['real_time'], 'H:i • (d/m)') }} <span class="badge text-bg-success">Trung chuyển</span>
                                                </div>
                                                <div>{{ $point['name'] }}</div>
                                            </label>
                                            <!-- Note -->
                                            <p class="text-form-check-label-t">
                                                {{ $point['note'] ?? '' }}
                                            </p>
                                            <p class="text-form-check-label-t">
                                                {{ $point['surcharge'] > 0 ? ($point['surcharge_type'] == 1 ? 'Nhà xe phụ thu' : 'VXR phụ thu') : 'Miễn phí' }}.
                                                {{ $point['unfixed_point'] == 1 ? 'Vui lòng nhập địa chỉ cụ thể muốn được trung chuyển' : '' }}
                                            </p>
                                            <p class="text-form-check-label-b">Đón tận nơi trong {{ $point['areaDetail']['city_name'] }},
                                                {{ $point['areaDetail']['state_name'] }}</p>
                                            <b><i class="fa-solid fa-location-dot"></i>{{ $point['areaDetail']['city_name'] }}, {{ $point['areaDetail']['state_name'] }}</b>
                                            @if ($point['unfixed_point'] == 1)
                                                <textarea class="ant-input transfer-address p-1" id="transferAddress-{{ $keyId }}" name="transferNonFixed" placeholder="Nhập địa chỉ trung chuyển điểm đón" required
                                                    style="width: 90%; border: 1px solid rgb(192, 192, 192)"></textarea>
                                            @endif
                                        </div>
                                    @else
                                        <div>{{ $point['note'] }}</div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="right-steps-content right-step-bus2">
                        <div class="wrap-pick-up-point">
                            <div class="container-wrap-pick-up-point">
                                <p class="text-pick-up-point">Điểm trả</p>
                                <div class="div-sapxep-diemon">
                                    <div class="label-container">
                                        <p class="text-pick-up-point-arrange">
                                            Sắp xếp theo
                                        </p>
                                    </div>
                                    <div class="value-container">
                                        <select class="form-select filter-drop-pickup" id="dropoff_point" name="dropoff_point">
                                            <option selected value="1">Sớm nhất</option>
                                            <option value="2">Trễ nhất</option>
                                            <option value="3">Gần nhất</option>
                                        </select>
                                        <button class="custom-dropoff-button" style=" justify-content: flex-end;">
                                            <span class="change-link text-drop-off-point-maps" id="changeDropoffLink" style="display: none;margin-left: 10px;">Thay đổi</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="container-group-items-pick-up-point d-flex flex-column" id="items-dropoff-point">
                                @foreach ($dropOffPoints as $index => $point)
                                    @if (isset($point['areaDetail']))
                                        <div class="form-check item point_id-1 item-dropoff" data-id="{{ $point['id'] }}" data-point-id="{{ $point['point_id'] }}"
                                            data-time="{{ $point['real_time'] }}" style="height: 200px; display: inline-table;">
                                            <input {{ $index == 0 ? 'checked' : '' }} class="form-check-input radio-point"
                                                data-min-custommer="{{ $point['min_customer'] ?? 0 }}" data-name="{{ $point['name'] }}"
                                                id="rdioCheckDropoff-{{ $index }}" name="rdioDropoff-{{ $keyId }}" type="radio"
                                                @if ($point['surcharge'] > 0) data-surcharge-tiers="{{ $point['surcharge_tiers'] }}" @endif
                                                data-surcharge-type="{{ $point['surcharge_type'] }}" data-surcharge="{{ $point['surcharge'] }}"
                                                value="{{ $point['id'] }}">
                                            <label class="form-check-label-title" for="rdioCheckDropoff-{{ $index }}">
                                                <div class="fw-bold">
                                                    {{ formatDateTime($point['real_time'], 'H:i • (d/m)') }}
                                                </div>
                                                <div>{{ $point['name'] }}, {{ $point['areaDetail']['city_name'] }}</div>
                                            </label>
                                            <!-- Note -->
                                            <p class="text-form-check-label-t">
                                                {{ $point['note'] ?? '' }}
                                            </p>
                                            <!-- Modal Trigger -->
                                            <p class="text-form-check-label-t">
                                                {{ $point['surcharge'] > 0 ? ($point['surcharge_type'] == 1 ? 'Nhà xe phụ thu' : 'VXR phụ thu') : '' }}
                                            </p>
                                            <div class="form-check-label-map">
                                                <i class="fa-solid fa-location-dot me-1"></i>{{ $point['address'] }}
                                                <a data-bs-target="#mapModalDrop{{ $index }}" data-bs-toggle="modal" href="#"
                                                    onclick="loadMap('{{ $index }}', '{{ $point['areaDetail']['latitude'] }}', '{{ $point['areaDetail']['longitude'] }}', 'mapContainerDrop')">
                                                    Bản đồ</a>
                                            </div>
                                            @if ($point['unfixed_point'] == 1)
                                                <p class="text-form-check-label-t">Vui lòng nhập địa chỉ cụ thể muốn được trả</p>
                                                <textarea class="ant-input transfer-address p-1" id="rdioDropoffPointAddress-{{ $keyId }}" name="dropoffNonFixed" placeholder="Nhập địa chỉ của điểm trả" required
                                                    style="width: 90%; border: 1px solid rgb(192, 192, 192)"></textarea>
                                            @endif
                                            <!-- Modal Structure -->
                                            <div aria-labelledby="mapModalLabelDrop{{ $index }}" class="modal fade" id="mapModalDrop{{ $index }}"
                                                tabindex="-1">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title-map text-center" id="mapModalLabelDrop{{ $index }}">
                                                                {{ $point['name'] }},
                                                                {{ $point['areaDetail']['city_name'] }}
                                                            </h5>
                                                            <button aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <!-- Map Container -->
                                                            <div class="mapouter" id="mapContainerDrop{{ $index }}">
                                                                <div class="d-flex h-100 w-100 align-items-center justify-content-center">
                                                                    <div class="spinner-border" role="status">
                                                                        <span class="visually-hidden">Loading...</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div>{{ $point['note'] }}</div>
                                    @endif
                                @endforeach
                                {{-- {{ dd($dropOffPoints) }} --}}
                                @foreach ($transferArrivePoints as $index => $point)
                                    @if (isset($point['areaDetail']))
                                        <div class="form-check item point_id-1 item-dropoff" data-id="{{ $point['id'] }}" data-point-id="{{ $point['point_id'] }}"
                                            data-time="{{ $point['real_time'] }}" style="height: 200px; display: inline-table;">
                                            <input class="form-check-input radio-point" data-min-custommer="{{ $point['min_customer'] ?? 0 }}"
                                                data-name="{{ $point['name'] }}" id="rdioCheckTransferArrive-{{ $index }}" name="rdioDropoff-{{ $keyId }}"
                                                @if ($point['surcharge'] > 0) data-surcharge-tiers="{{ $point['surcharge_tiers'] }}" @endif
                                                data-surcharge-type="{{ $point['surcharge_type'] }}" data-surcharge="{{ $point['surcharge'] }}"
                                                type="radio" value="{{ $point['id'] }}">
                                            <label class="form-check-label-title" for="rdioCheckTransferArrive-{{ $index }}">
                                                <div class="fw-bold">
                                                    {{ formatDateTime($point['real_time'], 'H:i • (d/m)') }} <span class="badge text-bg-success">Trung chuyển</span>
                                                </div>
                                                <div>{{ $point['name'] }}</div>
                                            </label>
                                            <!-- Note -->
                                            <p class="text-form-check-label-t">
                                                {{ $point['note'] ?? '' }}
                                            </p>
                                            <p class="text-form-check-label-t">
                                                {{ $point['surcharge'] > 0 ? ($point['surcharge_type'] == 1 ? 'Nhà xe phụ thu' : 'VXR phụ thu') : 'Miễn phí' }}.
                                                {{ $point['unfixed_point'] == 1 ? 'Vui lòng nhập địa chỉ cụ thể muốn được trung chuyển' : '' }}
                                            </p>
                                            <p class="text-form-check-label-b">Đón tận nơi trong {{ $point['areaDetail']['city_name'] }},
                                                {{ $point['areaDetail']['state_name'] }}
                                            </p>
                                            <b><i class="fa-solid fa-location-dot"></i>{{ $point['areaDetail']['city_name'] }}, {{ $point['areaDetail']['state_name'] }}</b>
                                            @if ($point['unfixed_point'] == 1)
                                                <textarea class="ant-input transfer-address p-1" id="transferArriveAddress-{{ $keyId }}" name="transferArriveNonFixed" placeholder="Nhập địa chỉ trung chuyển điểm trả"
                                                    required style="width: 90%; border: 1px solid rgb(192, 192, 192)"></textarea>
                                            @endif
                                        </div>
                                    @else
                                        <div>{{ $point['note'] }}</div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="total-amount">
            <div class="left-total-amount d-flex align-items-center">
                <button class="ant-btn-primary back-step me-1" type="button"><span><i class="fa-solid fa-arrow-left"></i> Quay lại</span></button>
                {{-- load list seat choosed --}}
                <div class="left-total code-seat-choosed"></div>
            </div>
            <div class="right-total-amount d-flex align-items-center">
                {{-- Load fate total seatchoosed --}}
                <div class="fare-total"></div>
                <button class="ant-btn-primary next-step" type="button"><span>Tiếp tục <i class="fa-solid fa-arrow-right"></i></span></button>
                <button class="ant-btn-success confirm-step" type="button"><span>Xác nhận <i class="fa-regular fa-circle-check"></i></span></button>
            </div>
        </div>

        {{-- Modal search Address --}}
        <!-- Button trigger modal -->
        <button class="hidden" data-bs-target="#modalSearchAddress" data-bs-toggle="modal" id="btn_show_modal_search_address" type="button">
            Launch demo modal
        </button>

        <!-- Modal -->
        <div aria-labelledby="exampleModalLabel" class="modal fade" id="modalSearchAddress" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Tìm kiếm địa chỉ</h5>
                        <button aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"></button>
                    </div>
                    <div class="modal-body">
                        <div>
                            <small class="text-primary">*Nhập địa chỉ điểm đến của bạn để sử dụng tiêu chí sắp xếp
                                này</small>
                            <input class="form-control mt-2 mb-2" id="address_input" placeholder="03 Đinh Thị Hòa, An Hải Bắc, Sơn Trà, Đà Nẵng" type="text">
                            <div>
                                <p class="text-decoration-underline text-primary">Dùng vị trí hiện tại của bạn</p>
                            </div>
                            <hr class="mt-2 mb-2">
                            <div style="min-height: 200px">
                                {{-- content Demo --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- end modal --}}
    </div>
@else
    <!-- Content not found -->
    <div class="card card-body card-body-new">
        <div class="card card-body card-body-new">
            <div class="wizard-step active step-bus1" id="step1-{{ $keyId }}">
                <div class="trust-message">
                    <p class="trust-message-text"><i class="fa-solid fa-headset"></i> Gọi điện thoại tổng đài nhà xe để đặt vé</p>
                </div>
                <div class="wrap-card-body w-100">
                    <div class="seat-groups">
                        <div class="note">Thông tin liên hệ</div>
                        <div class="row w-100">
                            <div class="col-6">
                                <div class="fw-bold">{{ $companyData['name'] }}</div>
                            </div>
                            <div class="col-6">
                                <div class="list-group list-group-flush">
                                    @foreach ($hotline as $val)
                                        <a class="list-group-item list-group-item-action"><i class="fa-solid fa-phone me-1"></i>{{ $val }}</a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
@endif
