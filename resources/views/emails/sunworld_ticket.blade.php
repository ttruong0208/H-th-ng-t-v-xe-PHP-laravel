<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Vé tham quan Sunworld của bạn</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            line-height: 1.5;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            color: #d90000;
            margin: 0 0 5px 0;
        }
        .ticket-container {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        .info-group {
            margin-bottom: 15px;
        }
        .info-label {
            font-weight: bold;
            margin-bottom: 3px;
        }
        .info-value {
            margin: 0 0 5px 0;
        }
        .instruction {
            background-color: #f8f8f8;
            padding: 10px 15px;
            margin-bottom: 20px;
            border-left: 3px solid #f85a0c;
            font-size: 12px;
        }
        .instruction h3 {
            margin-top: 0;
            color: #d90000;
            font-size: 14px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 11px;
            color: #666;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 class="title">VÉ THAM QUAN SUNWORLD</h1>
        </div>

        <p>Kính gửi <strong>{{ $booking->fullname }}</strong>,</p>

        <p>Chúng tôi xin gửi thông tin vé tham quan Sunworld của bạn đã đặt tại Sbay. <strong>Vui lòng xem file PDF đính kèm</strong> để lấy vé với mã QR code dùng khi vào cổng.</p>

        <div class="info-group">
            <div class="info-label">Thông tin đơn hàng:</div>
            <div class="info-value">Mã đơn: <strong>{{ $order['orderCode'] }}</strong></div>
            <div class="info-value">Ngày đặt: {{ \Carbon\Carbon::parse($order['orderDate'])->format('d/m/Y H:i') }}</div>
            <div class="info-value">Trạng thái: <strong style="color: green;">{{ $order['orderStatus'] == 'success' ? 'Đã thanh toán' : $order['orderStatus'] }}</strong></div>
            <div class="info-value">Tổng tiền: <strong>{{ number_format($order['totalOrderPrice'], 0, ',', '.') }} VNĐ</strong></div>
        </div>

        <div class="info-group">
            <div class="info-label">Thông tin khách hàng:</div>
            <div class="info-value">Họ tên: {{ $booking->fullname }}</div>
            <div class="info-value">SĐT: {{ $booking->mobile }}</div>
            <div class="info-value">Email: {{ $booking->email }}</div>
        </div>

        <div class="info-label">Thông tin vé đã đặt:</div>

        @foreach($tickets as $ticket)
        <div class="ticket-container">
            <div class="info-value"><strong>{{ $ticket['productName'] }}</strong> ({{ $ticket['ticketType'] }})</div>
            <div class="info-value">Loại vé: {{ $ticket['packageType'] }}</div>
            <div class="info-value">Mã vé: {{ $ticket['ticketNumber'] }}</div>
            <div class="info-value">Ngày sử dụng: {{ \Carbon\Carbon::parse($ticket['usageDate'])->format('d/m/Y') }}</div>
            <div class="info-value">Hết hạn: {{ \Carbon\Carbon::parse($ticket['validDateTo'])->format('d/m/Y') }}</div>
            <div class="info-value">Vé số: {{ $ticket['ticketNo'] }}/{{ $ticket['totalTicket'] }}</div>
            @if(!empty($ticket['faceIdInfo']))
            <div class="info-value" style="color: #d90000;">{{ $ticket['faceIdInfo'] }}</div>
            @endif
        </div>
        @endforeach

        <div class="instruction">
            <h3>Lưu ý quan trọng:</h3>
            <ul>
                <li>Giờ vận hành Cáp treo: Thứ 2-6: 6h00-20h00, Thứ 7-CN: 5h30-21h00</li>
                <li>Đối với vé Combo: Đã bao gồm bữa trưa tại nhà hàng</li>
                <li>Vé chỉ có giá trị sử dụng 1 lần trong thời gian hiệu lực</li>
                <li>Vé đã mua không hoàn, không đổi</li>
            </ul>
        </div>

        <p><strong>QUAN TRỌNG:</strong> Vui lòng xuất trình vé với mã QR code từ file PDF đính kèm khi đến tham quan. Mang theo CMND/CCCD nếu cần thiết.</p>
        <p>Đây là email tự động, vui lòng không trả lời.</p>
        <div class="footer">
            <div style="font-weight: bold;">CÔNG TY CỔ PHẦN SBAY TRAVEL</div>
            <div>Hotline: 0967.041.900 | Website: sbaygroup.com</div>
        </div>
    </div>
</body>
</html>
