<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Vé tham quan Sunworld</title>
    <style>
        @page {
            size: landscape;
            margin: 4mm;
            background-color: #f9f9f9;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            color: #333;
            line-height: 1.3;
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
        }

        .container {
            width: 100%;
            padding: 0;
            margin: 0px;
        }

        .ticket-card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
            background-color: #fff;
            position: relative;
            padding: 15px;
        }

        table.main-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .header-row {
            border-bottom: 2px solid #f85a0c;
            background: linear-gradient(to right, #fff, #fffbf5, #fff);
        }

        .header-row td {
            padding-top: 8px;
            padding-bottom: 16px;
        }

        .logo-cell {
            width: 20%;
            text-align: center;
            padding: 0 18px;
        }

        .title-cell {
            text-align: center;
            border-left: 1px dotted #eee;
            border-right: 1px dotted #eee;
        }

        .logo {
            max-height: 60px;
            max-width: 100%;
        }

        .title {
            text-transform: uppercase;
            font-size: 18px;
            color: #666;
            margin: 0;
            background-color: rgba(248, 90, 12, 0.05);
            padding: 4px 12px;
            border-radius: 12px;
            display: inline-block;
        }

        .content-row {
            margin-top: 8px;
        }

        .content-row td {
            vertical-align: top;
            padding: 0;
        }

        .left-column {
            width: 70%;
            padding: 12px 18px 12px 12px;
            border-right: 1px dashed #d90000;
            background: linear-gradient(to bottom right, #fcfcfc, #fff);
            border-radius: 8px 0 0 8px;
        }

        .right-column {
            width: 30%;
            padding: 12px;
            text-align: center;
            background: linear-gradient(to bottom, #fff, #fafafa);
            position: relative;
            border-radius: 0 8px 8px 0;
        }

        .right-content {
            position: relative;
            top: 30%;
            transform: translateY(-40%);
            padding-top: 20px;
        }

        .ticket-title {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 2px;
            color: #d90000;
            text-shadow: 0px 0px 1px rgba(0, 0, 0, 0.1);
        }

        .ticket-subtitle {
            font-size: 12px;
            color: #888;
            margin-bottom: 4px;
        }

        .ticket-label {
            font-size: 12px;
            font-weight: bold;
            color: #555;
            text-transform: uppercase;
            margin-top: 8px;
            margin-bottom: 2px;
            background-color: rgba(0, 0, 0, 0.03);
            padding: 2px 6px;
            border-radius: 3px;
            display: inline-block;
        }

        .ticket-value {
            font-size: 13px;
            font-weight: bold;
            color: #000;
            padding-top: 2px;
            padding-left: 8px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        .info-table td {
            vertical-align: top;
            padding-bottom: 4px;
            width: 50%;
        }

        .qr-code {
            margin: 16px auto;
            text-align: center;
            background-color: white;
            padding: 8px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(248, 90, 12, 0.2);
            width: 280px;
            display: inline-block;
            border: 1px solid rgba(248, 90, 12, 0.2);
        }

        .qr-code img {
            max-width: 280px;
            height: auto;
            display: block;
            margin: 0 auto;
        }

        .ticket-type-tag {
            font-size: 13px;
            font-weight: bold;
            color: white;
            text-align: center;
            margin-bottom: 25px;
            text-transform: uppercase;
            background-color: #d70000;
            padding: 6px 18px;
            border-radius: 20px;
            display: inline-block;
            box-shadow: 0 2px 4px rgba(215, 0, 0, 0.2);
        }

        .instruction-title {
            font-size: 13px;
            font-weight: bold;
            color: rgb(0 0 0);
            margin-bottom: 2px;
            margin-top: 2px;
            border-bottom: 1px solid #f0f0f0;
            padding-bottom: 2px;
        }

        .instruction-list {
            padding-left: 15px;
            margin: 3px 0;
            list-style-type: disc;
        }

        .instruction-list li {
            font-size: 13px;
            margin-bottom: 0px;
        }

        .ticket-number-text {
            font-size: 13px;
            font-weight: bold;
            text-align: center;
            margin-top: 10px;
            color: #d90000;
            background: rgba(248, 90, 12, 0.05);
            padding: 3px 0;
            border-radius: 3px;
        }

        .qr-caption {
            width: 300px;
            font-size: 13px;
            text-align: center;
            margin-top: 5px;
            margin-right: 10px;
            margin-left: 10px;
            font-style: italic;
            color: #555;
            background: #f9f9f9;
            padding: 3px 5px;
            border-radius: 3px;
            display: inline-block;
        }

        .company {
            text-align: center;
            color: black;
            padding: 4px 0;
            font-size: 12px;
            font-weight: bold;
            margin-top: 70px;
            display: inline-block;
            width: 100%;
        }

        .hotline {
            text-align: center;
            color: black;
            font-size: 10px;
            display: inline-block;
            width: 100%;
        }

        .notice-area {
            margin-top: 10px;
            font-size: 10px;
            color: rgb(0 0 0);
            border-top: 1px solid #eee;
            padding-top: 8px;
            background-color: rgba(0, 0, 0, 0.02);
            border-radius: 5px;
            padding: 8px;
        }

        .information-block {
            background: linear-gradient(to bottom, #fff, #fdfdfd);
            border-radius: 6px;
            padding: 6px;
            margin-bottom: 12px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            border: 1px solid #f0f0f0;
        }

        .special-note {
            font-weight: bold;
            color: #008000;
            background-color: rgba(0, 128, 0, 0.05);
            padding: 5px;
            border-radius: 3px;
            font-size: 10px;
            margin-top: 5px;
            border-left: 2px solid #008000;
        }
    </style>
</head>

<body>
    @foreach ($tickets as $index => $ticket)
        <div class="container">
            <div class="ticket-card">
                <table class="main-table">
                    <tr class="header-row">
                        <td class="logo-cell">
                            <img src="{{ public_path('images/logosbaytravel.png') }}" alt="Sbay" class="logo">
                        </td>
                        <td class="title-cell">
                            <div class="title">Vé điện tử / E-Ticket / Voucher</div>
                        </td>
                        <td class="logo-cell">
                            <img src="{{ public_path('images/logo-sunworld.png') }}" alt="Sunworld" class="logo">
                        </td>
                    </tr>
                    <tr style="height: 16px">
                        <td colspan="3"></td>
                    </tr>
                    <tr class="content-row">
                        <td class="left-column" colspan="2">
                            <div class="information-block">
                                <div class="ticket-title">{{ $ticket['productName'] }}</div>
                                <div class="ticket-subtitle">{{ $ticket['siteCode'] }}</div>

                                <table class="info-table">
                                    <tr>
                                        <td>
                                            <div class="ticket-label">Loại vé/ Ticket Type</div>
                                            <div class="ticket-value">{{ $ticket['packageType'] }} - {{ $ticket['ticketType'] }}</div>
                                        </td>
                                        <td>
                                            <div class="ticket-label">STT/ No</div>
                                            <div class="ticket-value">{{ $ticket['ticketNo'] }} / {{ $ticket['totalTicket'] }}</div>
                                        </td>
                                    </tr>
                                </table>



                                @if (!empty($ticket['faceIdInfo']))
                                    <div style="font-size: 11px; color: #666;">{{ $ticket['faceIdInfo'] }}</div>
                                @endif

                                <table class="info-table">
                                    <tr>
                                        <td>
                                            <div class="ticket-label">Ngày/ Date</div>
                                            <div class="ticket-value">{{ \Carbon\Carbon::parse($ticket['usageDate'])->format('d/m/Y') }}</div>

                                        </td>
                                        <td>
                                            <div class="ticket-label">Ngày hết hạn/ Expired Date</div>
                                            <div class="ticket-value">{{ \Carbon\Carbon::parse($ticket['usageDate'])->format('d/m/Y') }}</div>
                                        </td>
                                    </tr>
                                </table>

                                <div class="ticket-label">Thông tin khách đặt dịch vụ/ Customer Information</div>
                                <div class="ticket-value">{{ $booking->fullname }}</div>

                                <table class="info-table">
                                    <tr>
                                        <td>
                                            <div class="ticket-label" style="font-size: 11px; margin-top: 3px;">Mã đơn hàng/ Booking Code</div>
                                            <div class="ticket-value">{{ $ticket['booking_code'] }}</div>
                                        </td>
                                        <td>
                                            <div class="ticket-label" style="font-size: 11px; margin-top: 3px;">Mã đặt chỗ/ Order Code</div>
                                            <div class="ticket-value">{{ $order['orderCode'] }}</div>
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            <div class="notice-area">
                                <div class="instruction-title">
                                    Cách thức sử dụng/ Usage:
                                    <span style="font-weight: bold; color: #d90000; font-size: 12px;">Trình mã QR để vào cổng</span>
                                </div>
                                <div class="instruction-title">Thông tin vé/ Guide</div>
                                <ul class="instruction-list">
                                    <li>Vé đã mua không hoàn trả hay /Purchased ticket(s) is non-refundable</li>
                                    <li>Vé là bản mật, vui lòng không cung cấp cho người khác /Please keep your QRcode confidential</li>
                                    <li>Vé chỉ có giá trị sử dụng 1 lần /Tickets can only be used once without prior notice</li>
                                    <li>Tuân thủ nội quy của Khu Du Lịch: Không mang đồ ăn, đồ uống vào Công Viên / Please comply with Park: Do not bring food or drinks into the Park</li>
                                    <li>Một số khu vực sẽ đóng cửa do thời tiết hoặc sự kiện đặc biệt mà không cần thông báo trước / Some areas will be closed due to weather or special events without prior notice</li>
                                </ul>

                                <div style="margin-top: 5px; font-size: 12px;">Giờ vận hành Cáp treo / Cable car operating hours:</div>
                                <div style="font-size: 12px;">Thứ 2 đến Thứ 6: 6h00-20h00 / From Monday to Friday: 6 a.m-8 p.m</div>
                                <div style="font-size: 12px;">Thứ 7, CN: 5h30-21h00 / Weekend: 5:30 a.m-9 p.m</div>

                                {{-- @if (strpos(strtolower($ticket['packageType'] ?? ''), 'buffet') !== false)
                                    <div class="special-note">
                                        Đối với gói Combo: Bữa trưa từ nhà phục vụ tại nhà hàng /For Combo package: Lunch from the restaurant staff
                                    </div>
                                @endif --}}
                            </div>
                        </td>
                        <td class="right-column">
                            <div class="right-content">
                                <div class="qr-code">
                                    @if (!empty($ticket['qrCode']))
                                        <img src="data:image/png;base64, {!! $ticket['qrCode'] !!} " alt="QR Code">
                                    @else
                                        <div style="border: 2px dashed #ccc; padding: 10px; width: 100px; height: 100px; margin: 0 auto; display: flex; align-items: center; justify-content: center;">
                                            <span style="font-size: 13px; text-align: center;">{{ $ticket['ticketNumber'] }}</span>
                                        </div>
                                    @endif
                                    <div class="ticket-number-text">{{ $ticket['ticketNumber'] }}</div>
                                </div>

                                <div class="qr-caption">
                                    Trình mã QR để vào cổng<br>
                                    (Scan QR code for entry)
                                </div>
                                {{-- <div class="company">
                                    CÔNG TY CỔ PHẦN SBAY TRAVEL
                                </div> --}}
                                <div class="hotline">
                                    {{-- Vé tham quan Sunworld Bà Nà Hills uy tín, chất lượng <br> --}}
                                    Đặt ngay tại: sbaygroup.com | Hotline: 0968.141.400
                                </div>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    @endforeach
</body>

</html>
