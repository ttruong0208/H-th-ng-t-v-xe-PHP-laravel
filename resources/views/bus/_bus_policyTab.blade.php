<div class="d-flex flex-column m-2">
    <div class="d-flex flex-column policy-content-f">
        <h6>Chính sách hoàn huỷ vé</h6>
        @if ($refundable == 1)
            <div class="timeline-policy position-relative">
                @php
                    $isTodayDisplayed = false;
                    $details = array_reverse($cancelPolicy['detail'] ?? []);
                    $today = \Carbon\Carbon::now()->format('Y-m-d');

                    // Get first and last policy dates
                    $firstPolicyDate = !empty($details) ? formatDateTime($cancelPolicy['trip_date'], 'Y-m-d', (int) $details[0]['number_of_hour_from'] ?? 0, 0, 'vi', 'UTC') : null;
                    $lastPolicyDate = !empty($details) ? formatDateTime($cancelPolicy['trip_date'], 'Y-m-d', (int) end($details)['number_of_hour_from'] ?? 0, 0, 'vi', 'UTC') : null;
                @endphp

                @if (count($details) > 0)
                    {{-- Timeline dates --}}
                    @foreach ($details as $key => $policy)
                        @continue($loop->last)
                        <div class="text-center time-sa" style="left: calc({{ (int) ($key + 1) * (100 / count($details)) }}% - 20px)">
                            <div class="fw-bold">
                                {{ formatDateTime($cancelPolicy['trip_date'], 'H:i', (int) $policy['number_of_hour_from'] ?? 0, 0, 'vi', 'UTC') }}
                            </div>
                            <div>{{ formatDateTime($cancelPolicy['trip_date'], 'd/m/Y', (int) $policy['number_of_hour_from'] ?? 0, 0, 'vi', 'UTC') }}</div>
                        </div>
                    @endforeach
                @endif
            </div>

            <div class="w-100 d-flex flex-row position-relative">
                @if (count($details) > 0)
                    {{-- Policy periods --}}
                    @foreach ($details as $key => $policy)
                        @php
                            $policyDate = formatDateTime($cancelPolicy['trip_date'], 'Y-m-d', (int) $policy['number_of_hour_from'] ?? 0, 0, 'vi', 'UTC');
                            $isToday = !$isTodayDisplayed && $today === $policyDate;
                        @endphp
                        <div class="cancellation-policy-period w-100">
                            <div class="cancellation-line w-100" style="background: {{ $policy['fee'] == 0 ? 'rgb(0, 173, 66)' : ($policy['fee'] == 100 ? 'rgb(241, 0, 0)' : ($policy['fee'] >= 50 ? 'rgb(255, 151, 0)' : 'rgb(255, 199, 0)')) }};">
                            </div>
                            <p class="text-center">
                                {{ $policy['fee'] == 0 ? 'Không mất phí' : 'Phí huỷ ' . (int) $policy['fee'] . '%' }}
                            </p>
                        </div>

                        {{-- Show today marker if exact match --}}
                        @if ($isToday)
                            <div class="check-point" style="left: calc({{ $loop->last ? (int) (75) : (int) ($key + 1) * (100 / count($details)) }}% + 45px)">
                                <div class="tag-dot">Hôm nay</div>
                                <div class="dot"></div>
                            </div>
                            @php $isTodayDisplayed = true; @endphp
                        @endif
                    @endforeach

                    {{-- Show today marker at start/end if no exact match --}}
                    @if (!$isTodayDisplayed)
                        @if ($today < $firstPolicyDate)
                            <div class="check-point" style="left: calc(5% + 15px)">
                                <div class="tag-dot">Hôm nay</div>
                                <div class="dot"></div>
                            </div>
                        @elseif ($today > $lastPolicyDate)
                            <div class="check-point" style="left: calc(75% + 15px)">
                                <div class="tag-dot">Hôm nay</div>
                                <div class="dot"></div>
                            </div>
                        @endif
                    @endif

                    <div class="check-point-end">
                        <div class="tag-dot">Khởi hành</div>
                        <div class="dot"></div>
                    </div>
                @endif
            </div>
        @else
            <p>Chuyến xe không hỗ trợ hoàn huỷ vé</p>
        @endif
    </div>
    <p><b>Ghi Chú: </b> {{ $cancelPolicy['note'] ?? 'Không có.' }}</p>
    <hr />
    <div class="d-flex flex-column policy-content-b">
        <h5 class="mb-2">Chính sách nhà xe</h5>
        <p>Vexere xin trân trọng cảm ơn quý khách đã tin tưởng và đặt vé tại
            đây. Chính sách đặt vé của Vexere như sau:</p>
        <div class="d-flex flex-column ms-2">
            @if (count($operatorPolicy) > 0)
                @foreach ($operatorPolicy as $policy)
                    <div class="policy-content-l">
                        <h6>{{ $policy['name'] }}</h6>
                        <ul>
                            @foreach ($policy['details'] as $detail)
                                <li data-id="{{ $detail['id'] }}">
                                    {{ $detail['title'] }}
                                    @php
                                        $content = str_replace('<table', '<table class="table table-striped border fs-6"', $detail['content'] ?? '');
                                    @endphp
                                    {!! $content !!}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            @else
                <div class="policy-content-l">
                    <h6>Yêu cầu khi lên xe</h6>
                    <ul>
                        <li>Có mặt tại văn phòng/quầy vé/bến xe trước 20 phút để làm thủ tục lên xe
                        </li>
                        <li>Xuất trình SMS/Email đặt vé trước khi lên xe</li>
                        <li>Không mang đồ ăn, thức ăn có mùi lên xe </li>
                        <li>Không hút thuốc, uống rượu, sử dụng chất kích thích trên xe</li>
                        <li>Không mang các vật dễ cháy nổ lên xe</li>
                        <li>Không vứt rác trên xe</li>
                        <li>Không làm ồn, gây mất trật tự trên xe</li>
                    </ul>
                </div>
                <div class="policy-content-l">
                    <h6>Hành lý xách tay</h6>
                    <ul>
                        <li>Tổng trọng lượng hành lý không vượt quá 3 kg</li>
                    </ul>
                </div>
                <div class="policy-content-l">
                    <h6>Trẻ em và phụ nữ có thai</h6>
                    <ul>
                        <li>Trẻ em dưới 3 tuổi hoặc dưới 110 cm được miễn phí vé nếu ngồi cùng
                            ghế/giường với bố mẹ</li>
                        <li>Trẻ em từ 3 tuổi hoặc cao từ 110 cm trở lên mua vé như người lớn</li>
                    </ul>
                </div>
                <div class="policy-content-l">
                    <h6>Động vật cảnh/Thú cưng</h6>
                    <ul>
                        <li>Hãng xe chỉ chấp nhận vận chuyển động vật như là một hành lý ký gửi;
                            không cho phép mang lên xe cùng hành khách</li>
                    </ul>
                </div>
                <div class="policy-content-l">
                    <h6>Xuất hóa đơn GTGT</h6>
                    <ul>
                        <li>Nhà xe từ chối xuất lại hóa đơn nếu hành khách cung cấp sai thông tin
                        </li>
                    </ul>
                </div>
            @endif
        </div>
    </div>
</div>
