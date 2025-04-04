@extends('layouts.app')

@section('styles')
    <link href="{{ asset_ver('css/payment-result.css') }}" rel="stylesheet">
@endsection

@section('content')
    <div class="container my-5 custom-container">
        <div class="mb-4">
            <a class="text-decoration-none" href="{{ route('route.search.bus') }}">
                <div class="chevron_left">
                    <img alt="" src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/chevron_left_gray.svg">
                    <p>Về Trang chủ</p>
                </div>
            </a>
        </div>
        <div class="row">
            <div class="col-md-8">
                <!-- Đặt chỗ thành công -->
                @if ($infoBooking[0]['status'] == config('apps.common.status_booking.cancel'))
                    <div class="card p-0 mb-4 custom-card">
                        <div class="card-body text-center bg-secondary" style="z-index: 10">
                            <div class="mb-3">
                                <i class="fas fa-circle-xmark" style="font-size: 50px"></i>
                            </div>
                            <img alt="" class="confetti-background"
                                src="https://229a2c9fe669f7b.cmccloud.com.vn/images/confetti_desktop.png">
                            <h4 class="font-weight-bold">Vé đã bị hủy
                                {{ !isset($infoBooking[0]['type']) ? 'trên hệ thống' : '' }}</h4>
                            @if (!isset($infoBooking[0]['type']))
                                <p class="mb-0 position-relative">Vé tàu <b>chưa hỗ trợ huỷ vé trực tuyến.</b> Quý khách vui
                                    lòng huỷ vé tại ga tàu.</p>
                            @else
                                @php
                                    $countPaid = count(
                                        array_filter($infoBooking->toArray(), function ($booking) {
                                            return $booking['status'] == config('apps.common.status_booking.paid');
                                        }),
                                    );
                                @endphp
                                @if ($countPaid > 0)
                                    <p class="mb-0 position-relative">Số vé còn lại vì chưa hỗ trợ huỷ: {{ $countPaid }}
                                    </p>
                                @endif
                                <p class="mb-0 position-relative">Thông tin chuyến đi đã huỷ được gửi đến <a
                                        class="text-white" href="https://mail.google.com/"
                                        target="_blank"><strong>{{ $infoBooking[0]['customer_email'] }}</strong></a>, bạn
                                    hãy kiểm tra nhé!</p>
                            @endif
                        </div>
                    </div>
                @elseif($infoBooking[0]['status'] == config('apps.common.status_booking.pending'))
                    <div class="card p-0 mb-4 custom-card">
                        <div class="card-body text-center" style="background-color: #bc7436b8;">
                            <div class="mb-3">
                                <i class="fa-solid fa-circle-exclamation" style="font-size: 50px"></i>
                            </div>
                            <img alt="" class="confetti-background"
                                src="https://229a2c9fe669f7b.cmccloud.com.vn/images/confetti_desktop.png">
                            <h4 class="font-weight-bold">Vé của bạn đang chờ thanh toán</h4>
                            <p class="mb-0 position-relative">Thông tin chuyến đi đã được gửi đến
                                <a class="text-white" href="https://mail.google.com/" target="_blank">
                                    <strong>{{ $infoBooking[0]['customer_email'] }}</strong></a>, bạn hãy kiểm tra nhé!
                            </p>
                            <p class="mb-0 position-relative">Nếu bạn chưa nhận được thông tin vé vui lòng liên hệ <b>0967 041
                                900</b> để được hỗ trợ kịp thời!</p>
                        </div>
                    </div>
                @else
                    <div class="card p-0 mb-4 custom-card">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <img alt="" class="confetti-background"
                                src="https://229a2c9fe669f7b.cmccloud.com.vn/images/confetti_desktop.png">
                            <h4 class="font-weight-bold">Đặt chỗ thành công</h4>
                            <p class="mb-0 position-relative">Thông tin chuyến đi đã được gửi đến <a class="text-white"
                                    href="https://mail.google.com/"
                                    target="_blank"><strong>{{ $infoBooking[0]['customer_email'] }}</strong></a>, bạn hãy
                                kiểm tra nhé!</p>
                        </div>
                    </div>
                @endif
                @if ($infoBooking[0]['status'] == config('apps.common.status_booking.pending'))
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="qr-details" id="qr-details">
                                <h5 class="w-full text-center">Chuyển khoản bằng mã QR, tự động điền thông tin</h5>
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <div class="d-flex justify-content-between">
                                            <div class="text-center">
                                                <i class="fa-solid fa-phone"></i>
                                                <p>Mở ứng dụng ngân hàng hoặc Ví điện tử</p>
                                            </div>
                                            <div class="text-center">
                                                <i class="fas fa-qrcode"></i>
                                                <p>Dùng tính năng Mã QR quét hình bên</p>
                                            </div>
                                            <div class="text-center">
                                                <i class="fa-solid fa-check-circle"></i>
                                                <p>Hoàn tất thanh toán, chờ Sbay xác nhận</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <p>Quét mã bên dưới</p>
                                        <img alt="QR Code" class="w-75 h-75" src="{{ session('qr_code') }}">
                                        <p class="mt-2">VIETQR | NAPAS</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Thông tin thanh toán</h5>
                        <div class="d-flex justify-content-between align-items-center mb-2 custom-pay">
                            <span>Trạng thái</span>
                            @if ($infoBooking[0]['status'] == config('apps.common.status_booking.paid'))
                                <span class="text-primary fw-bold">Đã thanh toán</span>
                            @elseif ($infoBooking[0]['status'] == config('apps.common.status_booking.cancel'))
                                <span class="text-danger fw-bold">Đã huỷ</span>
                            @else
                                <span class="text-danger fw-bold">Chưa thanh toán</span>
                            @endif
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2 custom-pay">
                            <span>Phương thức thanh toán</span>
                            <span class="text-muted custom-text">Quét mã QR</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center custom-pay">
                            <span>Tổng tiền</span>
                            <span class="toggle-details" id="toggle-details">
                                {{ formatCurrency((int) $infoBooking[0]['price'] + (int) ($infoBooking[1]['price'] ?? 0)) }}
                                <img alt="Toggle Icon" class="arrow-icon" id="arrow-icon"
                                    src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/expand_more.svg">
                            </span>
                        </div>

                        <div class="payment-details" id="payment-details">
                            <hr>
                            <div class="d-flex justify-content-between align-items-center">
                                <p class="mb-1">Giá vé: </p>
                                <span class="toggle-details" id="toggle-details">
                                    {{ formatCurrency((int) $infoBooking[0]['price'] + (int) ($infoBooking[1]['price'] ?? 0)) }}
                                </span>
                            </div>
                            @if (isset($infoBooking[0]['type']) &&
                                    ($infoBooking[0]['surcharge_pickup'] != 0 || $infoBooking[0]['surcharge_dropoff'] != 0))
                                <div class="d-flex justify-content-between align-items-center">
                                    <p class="mb-1">Phụ thu điểm đón: </p>
                                    <span class="toggle-details" id="toggle-details">
                                        {{ formatCurrency((int) ($infoBooking[0]['surcharge_pickup'] ?? 0)) }}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <p class="mb-1">Phụ thu điểm trả: </p>
                                    <span class="toggle-details" id="toggle-details">
                                        {{ formatCurrency((int) ($infoBooking[0]['surcharge_dropoff'] ?? 0)) }}
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">
                            {{ $infoBooking[0]['status'] !== config('apps.common.status_booking.cancel') ? 'Quản lý đơn hàng' : 'Hỗ trợ' }}
                        </h5>
                        <ul class="list-group">
                            <li class="list-group-item d-flex justify-content-between align-items-center custom-help">
                                <button class="btn d-flex align-items-center w-100 text-start p-0 custom-button"
                                    data-bs-target="#supportOffcanvas" data-bs-toggle="offcanvas">
                                    <span class="d-flex align-items-center bcCBBz">
                                        <i class="fas fa-question-circle text-primary me-2"></i>
                                        Trung tâm Hỗ trợ
                                    </span>
                                    <span class="ms-auto">
                                        <i class="fas fa-chevron-right"></i>
                                    </span>
                                </button>
                            </li>

                            <div aria-labelledby="supportOffcanvasLabel" class="offcanvas offcanvas-end"
                                id="supportOffcanvas" tabindex="-1">
                                <div class="offcanvas-header">
                                    <button aria-label="Close" class="btn btn-link text-white p-0"
                                        data-bs-dismiss="offcanvas" type="button">
                                        <i class="fas fa-arrow-left"></i>
                                    </button>
                                    <h5 class="offcanvas-title ms-3" id="supportOffcanvasLabel">Liên hệ</h5>
                                </div>
                                <div class="offcanvas-body">
                                    <div class="contact-info card">
                                        <div class="card-body">
                                            <p class="mb-2"><strong>Liên hệ qua email</strong></p>
                                            <a class="btn btn-outline-secondary d-inline-flex align-items-center"
                                                href="mailto:cs@vexere.com">
                                                <i class="fas fa-envelope me-2"></i> hanhchinhsbay@gmail.com
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if (session('order_status') == config('apps.common.status_booking.paid'))
                                <li
                                    class="list-group-item d-flex justify-content-between align-items-center custom-cancel">
                                    <button class="btn d-flex align-items-center w-100 text-start p-0 custom-cancel-button"
                                        onclick="showModalCancel('{{ session('order_code') }}')">
                                        <span class="d-flex align-items-center bcCBBz">
                                            <i class="fas fa-times-circle text-danger me-2"></i>
                                            Hủy đơn hàng
                                        </span>
                                        <span class="ms-auto">
                                            <i class="fas fa-chevron-right"></i>
                                        </span>
                                    </button>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>

                <div aria-labelledby="cancelOrderOffcanvasLabel" class="offcanvas offcanvas-end"
                    id="cancelOrderOffcanvas" tabindex="-1">
                    <div class="offcanvas-header">
                        <button aria-label="Close" class="btn btn-link text-white p-0" data-bs-dismiss="offcanvas"
                            type="button">
                            <i class="fas fa-arrow-left"></i>
                        </button>
                        <h5 class="offcanvas-title ms-3" id="cancelOrderOffcanvasLabel">Chọn vé cần hủy</h5>
                    </div>
                    <div class="offcanvas-body">
                        <div
                            class="form-check d-flex flex-column align-items-start justify-content-between border-bottom py-2 mb-2 refund-ticket">
                            <div class="d-flex align-items-start">
                                <input checked class="form-check-input mt-1 me-2" id="ticket1" type="checkbox">
                                <div>
                                    <label class="form-check-label fw-bold" for="ticket1">
                                        Đà Nẵng → Hà Nội
                                    </label>
                                    <div class="text-muted small text-decoration-none">20:00 • T7, 24/08/2024</div>
                                </div>
                            </div>
                            <div class="text-end custom-text">
                                <span class="text-muted">Phí hủy</span> <span class="text-danger fw-bold">0đ</span>
                            </div>
                        </div>

                        <div class="alert alert-info custom-alert" role="alert">
                            <i class="fa-sharp fa-solid fa-circle-exclamation"></i> <span class="refund-note">Phí hủy được
                                tính trên giá gốc và không
                                vượt quá số tiền bạn đã thanh toán (giá gốc không bao gồm mã giảm giá).</span>
                        </div>
                    </div>

                    <div class="offcanvas-footer p-3">
                        <div class="d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2 fare">
                                <span class="refund-label">Tổng tiền vé</span>
                                <span class="refund-amount">0đ</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2 fare">
                                <span class="refund-label">Phí Huỷ <small class="refund-percent">0</small>%</span>
                                <span class="refund-cancel-fee">0đ</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between align-items-center mb-2 fare">
                                <span class="refund-label">Số tiền hoàn</span>
                                <span class="refund-fee">0đ</span>
                            </div>
                        </div>
                        <button class="btn btn-primary w-100 mt-2 btn-refund-check" data-bs-target="#reasonOffcanvas"
                            data-bs-toggle="offcanvas" disabled>Tiếp tục</button>
                    </div>
                </div>

                <div aria-labelledby="reasonOffcanvasLabel" class="offcanvas offcanvas-end" id="reasonOffcanvas"
                    tabindex="-1">
                    <div class="offcanvas-header bg-primary text-white">
                        <button aria-label="Close" class="btn btn-link text-white p-0" data-bs-dismiss="offcanvas"
                            type="button">
                            <i class="fas fa-arrow-left"></i>
                        </button>
                        <h5 class="offcanvas-title ms-3" id="reasonOffcanvasLabel">Lí do hủy</h5>
                    </div>
                    <div class="offcanvas-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <input class="form-check-input me-2" id="reason1" name="reason" type="radio"
                                    checked>
                                <label class="form-check-label" for="reason1">Tôi bận nên không đi nữa</label>
                            </li>
                            <li class="list-group-item">
                                <input class="form-check-input me-2" id="reason2" name="reason" type="radio">
                                <label class="form-check-label" for="reason2">Tôi đặt nhầm giờ/ngày</label>
                            </li>
                            <li class="list-group-item">
                                <input class="form-check-input me-2" id="reason3" name="reason" type="radio">
                                <label class="form-check-label" for="reason3">Tôi đặt nhầm tuyến đường</label>
                            </li>
                            <li class="list-group-item">
                                <input class="form-check-input me-2" id="reason4" name="reason" type="radio">
                                <label class="form-check-label" for="reason4">Hãng xe không có tiện ích cần thiết</label>
                            </li>
                            <li class="list-group-item">
                                <input class="form-check-input me-2" id="reason5" name="reason" type="radio">
                                <label class="form-check-label" for="reason5">Tôi muốn đón dọc đường/trung chuyển nhưng
                                    nhà
                                    xe không đón</label>
                            </li>
                            <li class="list-group-item">
                                <input class="form-check-input me-2" id="reason6" name="reason" type="radio">
                                <label class="form-check-label" for="reason6">Bất khả kháng về sức khỏe</label>
                            </li>
                            <li class="list-group-item">
                                <input class="form-check-input me-2" id="reason7" name="reason" type="radio">
                                <label class="form-check-label" for="reason7">*** Lý do khác (dùng ghi chú hủy vé)
                                    ***</label>
                            </li>
                        </ul>
                    </div>

                    <div class="offcanvas-footer p-3">
                        <button class="btn btn-primary w-100 mt-2" data-bs-target="#confirmCancelModal"
                            data-bs-toggle="modal">Xong</button>
                    </div>
                </div>

                <div aria-hidden="true" aria-labelledby="confirmCancelModalLabel" class="modal fade"
                    id="confirmCancelModal" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content text-center p-4">
                            <div class="modal-icon mb-3">
                                <img alt="Question Icon" class="img-fluid modal-icon-image"
                                    src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/popup_icon_question_rounded.svg">
                            </div>
                            <h5 class="modal-title mb-2" id="confirmCancelModalLabel">Xác nhận hủy vé</h5>
                            <div class="modal-body">
                                Chúng tôi sẽ không giữ chỗ bạn đã chọn nữa.
                            </div>

                            {{-- <div>
                                <input class="form-control border border-primary rounded" type="text"
                                    name="ticket_code">
                            </div> --}}

                            <div class="modal-footer border-0 justify-content-center">
                                <button class="btn btn-outline-secondary me-1" data-bs-dismiss="modal"
                                    type="button">Quay
                                    lại</button>
                                <button class="btn btn-danger" type="button"
                                    onclick="handleCancelTicket('{{ session('order_code') }}')">Hủy
                                    đơn hàng</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div aria-hidden="true" aria-labelledby="cancelSuccessModalLabel" class="modal fade"
                    id="cancelSuccessModal" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content text-center p-4">
                            <!-- Success icon at the top -->
                            <div class="modal-icon mb-3">
                                <img alt="Success Icon" class="img-fluid success-icon-image"
                                    src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/check-circle-shadow.svg">
                            </div>
                            <h5 class="modal-title mb-2" id="cancelSuccessModalLabel">Hủy đơn hàng thành công</h5>
                            <div class="modal-body">
                                Bạn có thể đặt lại vé khác bất kỳ lúc nào.
                            </div>
                            <div class="modal-footer border-0 justify-content-center">
                                <button class="btn btn-dark full-width-button" data-bs-dismiss="modal"
                                    type="button">Đóng</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="img mb-5">
                    <div class="img-body">
                        <a href="#">
                            <img alt=""
                                src="//static.vexere.com/production/banners/1085/__banner-mobile_960x-(2).jpg">
                        </a>
                    </div>
                </div>

                @if (isset($otherMethod))
                    <div class="other-services">
                        <h5 class="font-weight-bold custom-services">Dịch vụ khác dành cho bạn</h5>
                        <a href="#">
                            <div class="service-card red-card">
                                <div class="service-content">
                                    <h6 class="service-title">Thuê xe máy đời mới, giao tận khách sạn</h6>
                                    <p class="service-description">Đà Lạt, Vũng Tàu, Sa Pa, Hà Giang</p>
                                </div>
                                <img alt="Motorbike" class="service-image"
                                    src="https://229a2c9fe669f7b.cmccloud.com.vn/images/motobiker-rental.png">
                            </div>
                        </a>
                        <a href="#">
                            <div class="service-card green-card">
                                <div class="service-content">
                                    <h6 class="service-title">Thuê xe du lịch giá rẻ</h6>
                                    <p class="service-description">Trên toàn quốc, đa dạng loại xe</p>
                                </div>
                                <img alt="Tourist Car" class="service-image"
                                    src="https://229a2c9fe669f7b.cmccloud.com.vn/images/bus-hide.png">
                            </div>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Modal show chính sách huỷ vé --}}
    <div aria-hidden="true" aria-labelledby="refund-mechanism" class="modal fade" id="mechanismModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="refund-mechanism">Thông báo</h1>
                    <button aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"></button>
                </div>
                <div class="modal-body">
                    <p class="note">Vé không hỗ trợ huỷ. Vui lòng liên hệ hỗ trợ để được hỗ trợ.</p>
                    <button class="btn btn-secondary w-100" data-bs-dismiss="modal" type="button">Đóng</button>
                </div>
            </div>
        </div>
    </div>

    <div class="float-btn mt-4 mb-5 d-flex justify-content-center custom-btn">
        @guest
            <button class="btn btn-outline-primary my-ticket-btn" data-bs-target="#authModal" data-bs-toggle="modal">Vé của
                tôi</button>
        @endguest
        @auth
            <a class="btn btn-outline-primary my-ticket-btn" href="{{ route('auth.ticket') }}">Vé của tôi</a>
        @endauth
        <a class="btn btn-warning text-dark book-ticket-btn" href="/">Đặt vé khác</a>
    </div>
@endsection

@push('page-scripts')
    <script>
        let selectedTicket = [];

        function formatCurrency(number) {
            if (typeof number !== 'number' || isNaN(number)) {
                return '0đ'; // Giá trị mặc định nếu number không hợp lệ
            }
            return number.toLocaleString('vi-VN', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }) + 'đ';
        }

        function handleCancelTicket(order_code, status) {
            const tickets = $('.ticket-checkbox:checked');
            let completedRequests = 0;
            let responses = [];

            if (tickets.length === 0) {
                return;
            }

            tickets.each(function() {
                const selectedTicket = $(this).data('ticket-code');

                $.ajax({
                    url: '/booking/refund-mechanism/' + order_code,
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    data: {
                        ticket_code: selectedTicket
                    },
                    success: function(response) {
                        completedRequests++;
                        if (response) {
                            responses.push(response);
                        }

                        // Check if all requests are complete
                        if (completedRequests === tickets.length) {
                            handleComplete();
                        }
                    },
                    error: function(error) {
                        completedRequests++;
                        console.error(error);
                        alert('Đã xảy ra lỗi khi lấy thông tin chính sách hoàn tiền.');

                        // Still check completion even on error
                        if (completedRequests === tickets.length) {
                            handleComplete();
                        }
                    }
                });
            });

            // handleChangeStatusBookingBus(order_code, status);
            function handleComplete() {
                if (responses.length > 0) {
                    if (responses[responses.length - 1].count == 0) {
                        handleChangeStatusBookingBus(order_code, status);
                    }

                    $('#cancelOrderOffcanvas').offcanvas('hide');
                    $('#confirmCancelModal').modal('hide');
                    $('#cancelSuccessModal').modal('show');
                    $('#reasonOffcanvas').offcanvas('hide');

                    // Use setTimeout to ensure modals have time to hide
                    setTimeout(() => {
                        window.location.reload();
                    }, 500);

                }
            }
        }
        // // call api refund
        function showModalCancel(order_code) {
            $.ajax({
                url: '/booking/refund-mechanism/' + order_code,
                method: 'GET',
                success: function(response) {
                    if (response) {
                        if (response.info && response.info.length > 0) {
                            // Xóa nội dung cũ nếu có
                            $('#cancelOrderOffcanvas .refund-ticket').empty();
                            // Duyệt qua từng phần tử trong responsep[i].info và tạo nội dung HTML
                            for (let i = 0; i < response.info.length; i++) {
                                const info = response.info[i];
                                if (info.pickup_info && info.drop_off_info) {
                                    const refundRoute = `
                                        <div class="d-flex justify-content-between">
                                            <div class="d-flex align-items-start">
                                                <input class="form-check-input mt-1 me-2 ticket-checkbox"
                                                       id="ticket-${i}"
                                                       type="checkbox"
                                                       data-ticket-code="${info.ticket_code}"
                                                       data-price="${info.price}"
                                                       data-policy='${JSON.stringify(response.policy[i])}'>
                                                <div>
                                                    <label class="form-check-label fw-bold" for="ticket-${i}">
                                                        ${info.pickup_info} → ${info.drop_off_info}
                                                    </label>
                                                    <div class="text-muted small text-decoration-none">
                                                        ${response.trip_date || '20:00 • T7, 24/08/2024'}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="text-end custom-text">
                                                <span class="text-muted">Giá tiền</span>
                                                <span class="text-danger fw-bold">${formatCurrency(parseInt(info.price))}</span>
                                            </div>
                                        </div>
                                    `;
                                    $('#cancelOrderOffcanvas .refund-ticket').append(refundRoute);
                                }
                            }

                            // Handle checkbox changes
                            $('.ticket-checkbox').on('change', function() {
                                let totalPrice = 0;
                                let totalCancelFee = 0;
                                let totalRefund = 0;

                                $('.ticket-checkbox:checked').each(function() {
                                    const price = parseInt($(this).data('price'));
                                    const policy = $(this).data('policy');

                                    totalPrice += price;

                                    if (policy) {
                                        totalCancelFee += parseInt(policy.cancel_fee) || 0;
                                        totalRefund += parseInt(policy.refund) || 0;

                                        // Update policy note and percent if available
                                        if (policy.note) {
                                            $('#cancelOrderOffcanvas .refund-note').html(policy
                                                .note);
                                        }
                                        if (policy.percent) {
                                            $('#cancelOrderOffcanvas .refund-percent').html(
                                                policy.percent);
                                        }
                                    }
                                });

                                // Update the display
                                $('#cancelOrderOffcanvas .refund-amount').html(formatCurrency(
                                    totalPrice));
                                $('#cancelOrderOffcanvas .refund-cancel-fee').html(formatCurrency(
                                    totalCancelFee));
                                $('#cancelOrderOffcanvas .refund-fee').html(formatCurrency(
                                    totalRefund));

                                // Disable/enable continue button based on selection
                                // Check cancellation policy first
                                let hasUncancelableTicket = false;
                                $('.ticket-checkbox:checked').each(function() {
                                    const policy = $(this).data('policy');
                                    if (policy && !policy.cancelable) {
                                        hasUncancelableTicket = true;
                                        return false; // break loop
                                    }
                                });

                                if (hasUncancelableTicket) {
                                    $('.ticket-checkbox:checked').prop('checked', false);
                                    $('#cancelOrderOffcanvas .btn-refund-check').text(
                                        'Vé không hỗ trợ huỷ');
                                    $('#cancelOrderOffcanvas .btn-refund-check').attr('disabled', true);
                                    $('#mechanismModal').modal('show');
                                } else if ($('.ticket-checkbox:checked').length > 0) {
                                    $('#cancelOrderOffcanvas .btn-refund-check').prop('disabled',
                                        false);
                                    $('#cancelOrderOffcanvas .btn-refund-check').text('Tiếp tục');
                                } else {
                                    $('#cancelOrderOffcanvas .btn-refund-check').prop('disabled', true);
                                    $('#cancelOrderOffcanvas .btn-refund-check').text('Tiếp tục');
                                }
                            });
                        } else {
                            console.warn('Không có thông tin refund trong response info.');
                        }

                        $('#cancelOrderOffcanvas').offcanvas('show');
                    } else {
                        $('#mechanismModal .note').html('Không thể lấy thông tin chính sách hoàn tiền.');
                        $('#mechanismModal').modal('show');
                    }

                },
                error: function(error) {
                    console.error(error);
                    alert('Đã xảy ra lỗi khi lấy thông tin chính sách hoàn tiền.');
                }
            });
        }
        document.getElementById('toggle-details').addEventListener('click', function() {
            var details = document.getElementById('payment-details');
            var arrowIcon = document.getElementById('arrow-icon');

            if (details.style.display === 'none') {
                details.style.display = 'block';
                arrowIcon.style.transform = 'rotate(180deg)';
            } else {
                details.style.display = 'none';
                arrowIcon.style.transform = 'rotate(0deg)';
            }
        });
    </script>
@endpush
