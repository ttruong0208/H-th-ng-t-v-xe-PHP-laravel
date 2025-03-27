@extends('layouts.app')

@section('title', 'Đơn hàng của tôi')

@section('styles')
    <style>
        .nav-tabs .nav-link {
            color: #000;
            border: 1px solid transparent;
            border-radius: 0;
        }

        .nav-tabs .nav-link.active {
            color: #007bff;
            font-weight: 500;
            border-bottom: 2px solid #007bff;
        }

        .nav-tabs .nav-link:hover {
            color: #0056b3;
        }

        .nav-item.flex-fill {
            flex: 1 1 0%;
        }
    </style>
@endsection

@section('content')
    <div class="container my-4">
        <!-- Breadcrumb -->
        <div class="d-flex align-items-center mb-3">
            <a href="/" class="text-primary text-decoration-none">
                <p class="fw-medium mb-0">Trang chủ</p>
            </a>
            <span>
                <img src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/chevron_right_gray_20dp.svg" width="20"
                    height="20" alt="">
            </span>
            <p class="fw-medium mb-0">Đơn hàng của tôi</p>
        </div>
        <!-- Main Content -->
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                <div class="card">
                    <div class="list-group list-group-flush">
                        <a href="{{ route('auth.info') }}" class="list-group-item list-group-item-action">
                            <img src="https://229a2c9fe669f7b.cmccloud.com.vn/images/Auth/account-circle.svg" width="24"
                                height="16" alt="">
                            <span>Thông tin tài khoản</span>
                        </a>
                        <a href="{{ route('auth.ticket') }}" class="list-group-item list-group-item-action">
                            <img src="https://229a2c9fe669f7b.cmccloud.com.vn/images/ticket.svg" width="24"
                                height="16" alt="">
                            <span>Vé xe khách của tôi</span>
                        </a>
                        <a href="{{ route('auth.ticket.train') }}" class="list-group-item list-group-item-action">
                            <img src="https://229a2c9fe669f7b.cmccloud.com.vn/images/ticket.svg" width="24"
                                height="16" alt="">
                            <span>Vé tàu của tôi</span>
                        </a>
                        <a href="{{ route('auth.logout') }}" class="list-group-item list-group-item-action"
                            style="cursor: pointer;">
                            <img src="https://229a2c9fe669f7b.cmccloud.com.vn/images/Auth/logout.svg" width="24"
                                height="16" alt="">
                            <span>Đăng xuất</span>
                        </a>
                    </div>
                </div>
            </div>
            <!-- Form Content -->
            <div class="col-md-9">
                <div class="container">
                    <!-- Tab navigation -->
                    <ul class="nav nav-tabs mb-4 rounded" id="myTab" role="tablist">
                        <li class="nav-item flex-fill" role="presentation">
                            <a class="nav-link active text-center" id="current-tab" data-bs-toggle="tab" href="#current"
                                role="tab" aria-controls="current" aria-selected="true">Hiện tại</a>
                        </li>
                        <li class="nav-item flex-fill" role="presentation">
                            <a class="nav-link text-center" id="past-tab" data-bs-toggle="tab" href="#past"
                                role="tab" aria-controls="past" aria-selected="false">Đã đi</a>
                        </li>
                        <li class="nav-item flex-fill text-center" role="presentation">
                            <a class="nav-link" id="canceled-tab" data-bs-toggle="tab" href="#canceled" role="tab"
                                aria-controls="canceled" aria-selected="false">Đã hủy</a>
                        </li>
                    </ul>

                    <!-- Tab content -->
                    <div class="tab-content" id="myTabContent">
                        @if (isset($arrayData) && !empty($arrayData))
                            <div class="tab-pane fade show active" id="current" role="tabpanel"
                                aria-labelledby="current-tab">
                                @foreach ($arrayData as $result)
                                    @if (
                                        $result['status'] == config('apps.common.status_booking.pending') ||
                                            $result['status'] == config('apps.common.status_booking.reserve'))
                                        <div class="card shadow-sm w-100 mb-3">
                                            <div class="card-body position-relative p-3">
                                                <div class="position-absolute" style="top: 10px; right: 10px;">
                                                    <span class="badge bg-danger text-white">Chưa thanh toán</span>
                                                </div>
                                                <div class="text-muted mb-2" style="font-size: 0.9rem;">
                                                    {{ date('D, d/m/Y', strtotime($result['pickup_time'])) }} <!-- Ngày -->
                                                </div>
                                                <div class="text-muted mb-2" style="font-size: 0.9rem;">
                                                    Mã đặt chỗ: {{ $result['code'] }}
                                                </div>
                                                <div class="fw-bold text-dark mb-2" style="font-size: 1.5rem;">
                                                    {{ $result['pickup_date'] }}</div>
                                                <div class="text-muted mb-2" style="font-size: 0.9rem;">
                                                    {{ $result['trip_name'] }}</div>
                                                <div class="text-danger mb-4" style="font-size: 0.8rem;">Vui lòng thanh toán
                                                    trước {{ $result['expired_time'] }}</div>
                                                <hr>
                                                <div class="d-flex flex-column align-items-center text-primary">
                                                    <div><i
                                                            class="fas fa-phone-alt me-1"></i>{{ $result['bo_phone_info'] ?? '' }}
                                                    </div>
                                                    <h6 class="mt-1" style="font-size: 0.9rem;">Gọi điện</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                            <div class="tab-pane fade" id="past" role="tabpanel" aria-labelledby="past-tab">
                                @foreach ($arrayData as $result)
                                    @if ($result['status'] === config('apps.common.status_booking.paid'))
                                        <div class="card shadow-sm w-100 mb-3">
                                            <div class="card-body position-relative p-3">
                                                <div class="position-absolute" style="top: 10px; right: 10px;">
                                                    <span class="badge bg-success text-white">Đã thanh toán</span>
                                                </div>

                                                <div class="position-absolute mt-3" style="top: 30px; right: 10px">
                                                    <button onclick="showModalCancel('{{ session('order_code') }}')"
                                                        class="badge bg-primary text-white">Huỷ vé</button>
                                                </div>

                                                <div class="text-muted mb-2" style="font-size: 0.9rem;">
                                                    {{ date('D, d/m/Y', strtotime($result['pickup_time'])) }} <!-- Ngày -->
                                                </div>
                                                <div class="text-muted mb-2" style="font-size: 0.9rem;">
                                                    Mã đặt chỗ: {{ $result['code'] }}
                                                </div>
                                                <div class="fw-bold text-dark mb-2" style="font-size: 1.5rem;">
                                                    {{ date('H:i', strtotime($result['pickup_time'])) }}</div>
                                                <div class="text-muted mb-2" style="font-size: 0.9rem;">
                                                    {{ $result['trip_name'] }}</div>
                                                <hr>

                                                <div class="d-flex flex-column align-items-center text-primary">
                                                    <div><i
                                                            class="fas fa-phone-alt me-1"></i>{{ $result['bo_phone_info'] ?? '' }}
                                                    </div>
                                                    <h6 class="mt-1" style="font-size: 0.9rem;">Gọi điện</h6>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>

                            <div aria-labelledby="cancelOrderOffcanvasLabel" class="offcanvas offcanvas-end"
                                id="cancelOrderOffcanvas" tabindex="-1">
                                <div class="offcanvas-header">
                                    <button aria-label="Close" class="btn btn-link text-white p-0"
                                        data-bs-dismiss="offcanvas" type="button">
                                        <i class="fas fa-arrow-left"></i>
                                    </button>
                                    <h5 class="offcanvas-title ms-3" id="cancelOrderOffcanvasLabel">Chọn vé cần hủy</h5>
                                </div>
                                <div class="offcanvas-body">
                                    <div
                                        class="form-check d-flex flex-column align-items-start justify-content-between border-bottom py-2 mb-2 refund-ticket">
                                        <div class="d-flex align-items-start">
                                            <input checked class="form-check-input mt-1 me-2" id="ticket1"
                                                type="checkbox">
                                            <div>
                                                <label class="form-check-label fw-bold" for="ticket1">
                                                    Đà Nẵng → Hà Nội
                                                </label>
                                                <div class="text-muted small text-decoration-none">20:00 • T7, 24/08/2024
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-end custom-text">
                                            <span class="text-muted">Phí hủy</span> <span
                                                class="text-danger fw-bold">0đ</span>
                                        </div>
                                    </div>

                                    <div class="alert alert-info custom-alert" role="alert">
                                        <i class="fa-sharp fa-solid fa-circle-exclamation"></i> <span
                                            class="refund-note">Phí hủy được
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
                                            <span class="refund-label">Phí Huỷ <small
                                                    class="refund-percent">0</small>%</span>
                                            <span class="refund-cancel-fee">0đ</span>
                                        </div>
                                        <hr>
                                        <div class="d-flex justify-content-between align-items-center mb-2 fare">
                                            <span class="refund-label">Số tiền hoàn</span>
                                            <span class="refund-fee">0đ</span>
                                        </div>
                                    </div>
                                    <button class="btn btn-primary w-100 mt-2 btn-refund-check"
                                        data-bs-target="#reasonOffcanvas" data-bs-toggle="offcanvas" disabled>Tiếp
                                        tục</button>
                                </div>
                            </div>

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

                            <div aria-labelledby="reasonOffcanvasLabel" class="offcanvas offcanvas-end"
                                id="reasonOffcanvas" tabindex="-1">
                                <div class="offcanvas-header bg-primary text-white">
                                    <button aria-label="Close" class="btn btn-link text-white p-0"
                                        data-bs-dismiss="offcanvas" type="button">
                                        <i class="fas fa-arrow-left"></i>
                                    </button>
                                    <h5 class="offcanvas-title ms-3" id="reasonOffcanvasLabel">Lí do hủy</h5>
                                </div>
                                <div class="offcanvas-body">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <input class="form-check-input me-2" id="reason1" name="reason"
                                                type="radio" checked>
                                            <label class="form-check-label" for="reason1">Tôi bận nên không đi
                                                nữa</label>
                                        </li>
                                        <li class="list-group-item">
                                            <input class="form-check-input me-2" id="reason2" name="reason"
                                                type="radio">
                                            <label class="form-check-label" for="reason2">Tôi đặt nhầm giờ/ngày</label>
                                        </li>
                                        <li class="list-group-item">
                                            <input class="form-check-input me-2" id="reason3" name="reason"
                                                type="radio">
                                            <label class="form-check-label" for="reason3">Tôi đặt nhầm tuyến
                                                đường</label>
                                        </li>
                                        <li class="list-group-item">
                                            <input class="form-check-input me-2" id="reason4" name="reason"
                                                type="radio">
                                            <label class="form-check-label" for="reason4">Hãng xe không có tiện ích cần
                                                thiết</label>
                                        </li>
                                        <li class="list-group-item">
                                            <input class="form-check-input me-2" id="reason5" name="reason"
                                                type="radio">
                                            <label class="form-check-label" for="reason5">Tôi muốn đón dọc đường/trung
                                                chuyển nhưng
                                                nhà
                                                xe không đón</label>
                                        </li>
                                        <li class="list-group-item">
                                            <input class="form-check-input me-2" id="reason6" name="reason"
                                                type="radio">
                                            <label class="form-check-label" for="reason6">Bất khả kháng về sức
                                                khỏe</label>
                                        </li>
                                        <li class="list-group-item">
                                            <input class="form-check-input me-2" id="reason7" name="reason"
                                                type="radio">
                                            <label class="form-check-label" for="reason7">*** Lý do khác (dùng ghi chú
                                                hủy vé)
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
                                        <h5 class="modal-title" id="confirmCancelModalLabel">Xác nhận hủy vé</h5>
                                        <div class="modal-body">
                                            Chúng tôi sẽ không giữ chỗ bạn đã chọn nữa.
                                        </div>

                                        <div
                                            class="d-flex gap-2 flex-row flex-nowrap align-items-center justify-content-center">
                                            <label for="ticketCode" class="flex-shrink-0 fw-bold">Ticket Code</label>
                                            <input class="form-control border border-primary rounded w-75" type="text"
                                                name="ticket_code" id="ticketCode">
                                        </div>

                                        <div class="modal-footer border-0 justify-content-center gap-2">
                                            <button class="btn btn-outline-secondary me-1" data-bs-dismiss="modal"
                                                type="button">Quay
                                                lại</button>
                                            <button class="btn btn-danger" type="button"
                                                onclick="handleCancelWithTicketCode('{{ session('order_code') }}')">Hủy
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
                                        <h5 class="modal-title mb-2" id="cancelSuccessModalLabel">Hủy đơn hàng thành công
                                        </h5>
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

                            {{-- Modal show chính sách huỷ vé --}}
                            <div aria-hidden="true" aria-labelledby="refund-mechanism" class="modal fade"
                                id="mechanismModal" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="refund-mechanism">Thông báo</h1>
                                            <button aria-label="Close" class="btn-close" data-bs-dismiss="modal"
                                                type="button"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="note">Vé không hỗ trợ huỷ. Vui lòng liên hệ hỗ trợ để được hỗ trợ.
                                            </p>
                                            <button class="btn btn-secondary w-100" data-bs-dismiss="modal"
                                                type="button">Đóng</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Modal show mã vé (ticket code) không đúng --}}
                            <div class="modal fade " id="errorTicketCodeModal" tabindex="-1"
                                aria-labelledby="errorModalTicketCodeLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-body">
                                            <p id="errorMessage">Mã vé (Ticket Code) không đúng</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-primary"
                                                data-bs-dismiss="modal">Đóng</button>
                                        </div>
                                    </div>
                                </div>
                            </div>



                            <div class="tab-pane fade" id="canceled" role="tabpanel" aria-labelledby="canceled-tab">
                                @foreach ($arrayData as $result)
                                    @if ($result['status'] === config('apps.common.status_booking.cancel'))
                                        <div class="card shadow-sm w-100 mb-3">
                                            <div class="card-body position-relative p-3">
                                                <div class="position-absolute" style="top: 10px; right: 10px;">
                                                    <span class="badge bg-danger text-white">Đã hủy</span>
                                                </div>
                                                <div class="text-muted mb-2" style="font-size: 0.9rem;">
                                                    {{ date('D, d/m/Y', strtotime($result['pickup_time'])) }} <!-- Ngày -->
                                                </div>
                                                <div class="text-muted mb-2" style="font-size: 0.9rem;">
                                                    Mã đặt chỗ: {{ $result['code'] }}
                                                </div>
                                                <div class="fw-bold text-dark mb-2" style="font-size: 1.5rem;">
                                                    {{ date('H:i', strtotime($result['pickup_time'])) }}</div>
                                                <div class="text-muted mb-2" style="font-size: 0.9rem;">
                                                    {{ $result['trip_name'] }}</div>
                                                <hr>

                                                <div class="d-flex justify-content-center text-primary">
                                                    <span class="ms-2" style="font-size: 0.9rem;">Liên Hệ</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @else
                            <div class="text-center mt-4">
                                <p>Không có đơn hàng nào.</p>
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>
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

        // Cancel Ticket With Ticket Code
        function handleCancelWithTicketCode(order_code) {
            let ticket_code = document.querySelector('input[name="ticket_code"]').value;
            const tickets = $('.ticket-checkbox:checked');
            let completedRequests = 0;
            let responses = [];

            $.ajax({
                url: '/booking/refund-mechanism/' + order_code,
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                data: {
                    ticket_code: ticket_code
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
                error: function(error, xhr) {
                    completedRequests++;
                    $('#errorTicketCodeModal').modal('show'); // Hiển thị modal

                    // Still check completion even on error
                    if (completedRequests === tickets.length) {
                        handleComplete();
                    }
                }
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
