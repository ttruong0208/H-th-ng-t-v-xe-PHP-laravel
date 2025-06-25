<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; font-size: 14px; line-height: 1.6; color: #333333; background-color: #f0f0f0;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%"
        style="max-width: 600px; margin: 20px auto; background-color: #ffffff; border-radius: 10px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); overflow: hidden;">
        <!-- Header -->
        <tr>
            <td
                style="padding: 20px; background-color: {{ $data['description'] == 'CANCELED' ? '#898989' : '#FFCC00' }}; text-align: center; color: #ffffff;">
                <h1 style="margin: 0; font-size: 28px; font-weight: bold;">SBAY</h1>
                <p style="margin: 5px 0 0; font-size: 18px;">THÔNG TIN ĐẶT VÉ</p>
            </td>
        </tr>
        <!-- Body -->
        <tr>
            <td style="padding: 20px;">
                <p style="text-align: center; font-size: 16px; margin-bottom: 20px;">Cảm ơn bạn đã đặt vé qua dịch vụ của chúng tôi.<br>Chúc bạn có
                    chuyến đi vui vẻ!</p>

                <!-- Thông tin khách hàng -->
                <table border="0" cellpadding="10" cellspacing="0" width="100%"
                    style="margin-bottom: 20px; background-color: #f9f9f9; border-radius: 5px;">
                    <tr>
                        <td colspan="2" style="font-size: 18px; font-weight: bold; color: #4a90e2;">🚌 THÔNG TIN NGƯỜI ĐẶT</td>
                    </tr>
                    <tr>
                        <td style="width: 40%; font-weight: bold;">Họ và tên:</td>
                        <td>{{ $data['name'] }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Email:</td>
                        <td>{{ $data['email'] }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">SĐT:</td>
                        <td>{{ $data['phone'] }}</td>
                    </tr>
                </table>
                <!-- Thông tin chuyến tàu -->
                <table border="0" cellpadding="10" cellspacing="0" width="100%"
                    style="margin-bottom: 20px; background-color: #f9f9f9; border-radius: 5px;">
                    <tr>
                        <td colspan="2" style="font-size: 18px; font-weight: bold; color: #4a90e2;">🚌 THÔNG TIN CHUYẾN {{ $data['status_type'] }}
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Thời gian đón:</td>
                        <td>{{ formatDateTime($data['pickup_time']) }}</td>
                    </tr>
                    <tr>
                        <td style="width: 40%; font-weight: bold;">Mã đặt chỗ:</td>
                        <td>{{ $data['booking_id'] }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Trạng thái:</td>
                        <td>{{ $data['description'] }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Điểm khởi hành:</td>
                        <td>{{ $data['to'] }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Điểm đến:</td>
                        <td>{{ $data['from'] }}</td>
                    </tr>
                    @if (isset($data['ticket_code']))
                        <tr>
                            <td style="font-weight: bold;">Mã vé:</td>
                            {
                            <td>{{ $data['ticket_code'] }}</td>
                            }
                        </tr>
                    @endif
                </table>

                <!-- Thông tin vé -->
                <table border="0" cellpadding="10" cellspacing="0" width="100%"
                    style="margin-bottom: 20px; background-color: #f9f9f9; border-radius: 5px;">
                    <tr>
                        <td colspan="2" style="font-size: 18px; font-weight: bold; color: #4a90e2;">🎫 THÔNG TIN VÉ</td>
                    </tr>
                    <tr>
                        <td style="width: 40%; font-weight: bold;">Số ghế:</td>
                        <td>{{ $data['seats'] }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Giá vé:</td>
                        <td>
                            @foreach ($data['fare'] as $fare)
                                {{ formatCurrency($fare + getCommission('bus')) }} x1 vé<br>
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Tổng giá:</td>
                        <td>{{ formatCurrency($data['amount_booking'] + (getCommission('bus') * count($data['fare']))) }}</td>
                    </tr>
                </table>

            </td>
        </tr>
        <!-- Footer -->
        <tr>
            <td style="padding: 20px; text-align: center; background-color: #f0f0f0; font-size: 14px; color: #555555;">
                Cảm ơn bạn đã sử dụng dịch vụ của chúng tôi. Nếu bạn có bất kỳ câu hỏi nào, vui lòng liên hệ với chúng tôi qua email hoặc số điện
                thoại hỗ trợ.
            </td>
        </tr>
    </table>
</body>
