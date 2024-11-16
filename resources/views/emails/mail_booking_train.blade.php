<body
    style="margin: 0; padding: 0; font-family: Arial, sans-serif; font-size: 14px; line-height: 1.4; color: #333333; background-color: #f0f0f0;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%"
        style="max-width: 600px; margin: 0 auto; background-color: #ffffff;">
        <tr>
            <td style="padding: 10px 15px; background-color: {{ $data['status'] == config('apps.common.status_booking.cancel') ? '#898989' : '#FFCC00' }} ; text-align: center;">
                <table border="0" cellpadding="0" cellspacing="0" width="100%">
                    <tr>
                        <td style="font-size: 24px; font-weight: bold; color: #ffffff; padding: 10px 15px;">SBAY</td>
                    </tr>
                    <tr>
                        <td style="font-size: 18px; color: #ffffff; padding: 10px 15px;">THÔNG TIN ĐẶT VÉ</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="padding: 10px 15px;">
                <table border="0" cellpadding="0" cellspacing="0" width="100%">
                    <tr>
                        <td style="text-align: center; padding: 10px 15px;">
                            <p style="margin: 0;">Cảm ơn bạn đã đặt vé tàu qua dịch vụ của chúng tôi.<br>Chúc bạn có
                                chuyến đi vui vẻ!</p>
                        </td>
                    </tr>
                    <!-- Thông tin chuyến tàu -->
                    <tr>
                        <td>
                            <table border="0" cellpadding="0" cellspacing="0" width="100%"
                                style="background-color: #f9f9f9; margin-bottom: 8px;">
                                <tr>
                                    <td colspan="2" style="font-weight: bold; color: #4a90e2; padding: 10px 15px;">🚂
                                        THÔNG TIN CHUYẾN TÀU</td>
                                </tr>
                                <tr>
                                    <td width="50%" style="font-weight: bold; padding: 10px 15px;">Mã đặt chỗ:</td>
                                    <td width="50%" style="padding: 10px 15px;">{{ $data['code'] }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold; padding: 10px 15px;">Trạng thái:</td>
                                    <td style="padding: 10px 15px;">
                                        @switch($data['status'])
                                            @case(1)
                                                <span class="badge bg-info">Chưa chuyển</span>
                                            @break

                                            @case(2)
                                                <span class="badge bg-warning">Đợi thanh toán</span>
                                            @break

                                            @case(3)
                                                <span class="badge bg-secondary">Hoàn vé</span>
                                            @break

                                            @case(4)
                                                <span class="badge bg-success">Hoàn thành</span>
                                            @break

                                            @case(5)
                                                <span class="badge bg-dark">Đã hủy</span>
                                            @break

                                            @default
                                                <span class="badge bg-secondary">Unknown</span>
                                        @endswitch
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <!-- Các bảng thông tin khác -->
                    <tr>
                        <td>
                            <table border="0" cellpadding="0" cellspacing="0" width="100%"
                                style="background-color: #f9f9f9; margin-bottom: 8px;">
                                <tr>
                                    <td colspan="2" style="font-weight: bold; color: #4a90e2; padding: 10px 15px;">🕒
                                        KHỞI HÀNH</td>
                                </tr>
                                <tr>
                                    <td width="50%" style="font-weight: bold; padding: 10px 15px;">Ga đi:</td>
                                    <td width="50%" style="padding: 10px 15px;">
                                        {{ $data['from_location_info']['name_vi'] }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold; padding: 10px 15px;">Thành phố:</td>
                                    <td style="padding: 10px 15px;">{{ $data['from_location_info']['city_name_vi'] }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold; padding: 10px 15px;">Thời gian:</td>
                                    <td style="padding: 10px 15px;">
                                        {{ \Carbon\Carbon::parse($data['tickets'][0]['departure_time'])->format('d/m/Y H:i') }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <!-- Nội dung thông tin vé -->
                    <tr>
                        <td>
                            <table border="0" cellpadding="0" cellspacing="0" width="100%"
                                style="background-color: #f9f9f9; margin-bottom: 8px;">
                                <tr>
                                    <td colspan="2" style="font-weight: bold; color: #4a90e2; padding: 10px 15px;">🎫
                                        THÔNG TIN VÉ</td>
                                </tr>
                                @foreach ($dataArray['list_passenger'] as $passenger)
                                    <tr>
                                        <td>
                                            <table border="0" cellpadding="0" cellspacing="0" width="100%"
                                                style="border: 1px solid #ddd; border-radius: 5px; margin-bottom: 8px; background-color: #ffffff;">
                                                <tr>
                                                    <td
                                                        style="font-weight: bold; background-color: #f5f5f5; padding: 10px 15px;">
                                                        Ghế: {{ $passenger['list_train_ticket'][0]['seat_code'] }}
                                                        (@switch($passenger['type'])
                                                            @case(config('apps.common.customer_type2.Adult'))
                                                                Người lớn
                                                            @break

                                                            @case(config('apps.common.customer_type2.Children'))
                                                                Trẻ em
                                                            @break

                                                            @case(config('apps.common.customer_type2.Student'))
                                                                Sinh viên
                                                            @break

                                                            @case(config('apps.common.customer_type2.Seniors'))
                                                                Người già
                                                            @break

                                                            @case(config('apps.common.customer_type2.Union_member'))
                                                                Thành viên công đoàn
                                                            @break

                                                            @default
                                                                Không xác định
                                                        @endswitch)
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="padding: 10px 15px;">
                                                        <strong>Họ tên:</strong> {{ $passenger['first_name'] }}
                                                        {{ $passenger['last_name'] }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="padding: 10px 15px;">
                                                        <strong>CCCD/CMND:</strong> {{ $passenger['id_card'] }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="padding: 10px 15px;">
                                                        <strong>Ngày sinh:</strong> {{ $passenger['birthday'] }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="padding: 10px 15px;">
                                                        <strong>Toa:</strong>
                                                        {{ $passenger['list_train_ticket'][0]['carriage_name_app'] }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="padding: 10px 15px;">
                                                        <strong>Mã đặt chỗ:</strong>
                                                        {{ $passenger['list_train_ticket'][0]['booking_code'] }}
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                @endforeach
                            </table>
                        </td>
                    </tr>
                    <!-- Chi tiết thanh toán -->
                    <tr>
                        <td>
                            <table border="0" cellpadding="8" cellspacing="0" width="100%"
                                style="background-color: #f9f9f9; margin-bottom: 8px;">
                                <tr>
                                    <td style="font-weight: bold;">Số lượng vé:</td>
                                    <td>{{ count($data['tickets']) }} vé</td>
                                </tr>
                                <tr>
                                    <td width="50%" style="font-weight: bold;">Giá vé:</td>
                                    <td width="50%">
                                        @foreach ($data['tickets'] as $ticket)
                                            {{ number_format($ticket['price'], 0, ',', '.') }} VND<br>
                                        @endforeach
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold;">TỔNG CỘNG:</td>
                                    <td style="font-weight: bold;">
                                        {{ number_format(
                                            array_reduce(
                                                $data['tickets'],
                                                function ($carry, $ticket) {
                                                    return $carry + $ticket['price'];
                                                },
                                                0,
                                            ),
                                            0,
                                            ',',
                                            '.',
                                        ) }}
                                        VND
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
