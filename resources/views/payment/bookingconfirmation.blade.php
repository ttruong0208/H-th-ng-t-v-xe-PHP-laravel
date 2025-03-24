@extends('layouts.app')
@section('title', 'Booking Confirmation')
@section('styles')
    <link href="{{ asset_ver('css/trip-info.css') }}" rel="stylesheet">
@endsection

@section('content')
    <div class="content">
        <div class="container  mx-auto flex-column flex gap-3" style="padding: 20px 0px;">
            <!-- Back button and image -->
            <div class="d-flex align-items-center mb-3">
                <img alt="" src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/chevron_left_gray.svg">
                <a class="fw-medium mb-0 text-decoration-none  " href="{{ URL::previous() }}" style="font-size: 14px;">Quay
                    lại</a>
            </div>
            <!-- Main content layout -->
            <div class="main-content d-flex gap-3 ">
                <!-- Left section -->
                <div class="d-flex flex-column p-4 left-top border bg-white card-border-radius">
                    <div class="left-section">

                        <!-- Modal xác nhận -->
                        <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-md modal-dialog-scrollable"> <!-- Giữ modal vừa và căn giữa -->
                                <div class="modal-content">
                                    <div class="modal-header d-flex justify-content-center">
                                        <h5 class="modal-title text-center w-100" id="confirmModalLabel">Xác nhận</h5>
                                        <button type="button" class="btn-close position-absolute end-0 me-3"
                                            data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body text-center">
                                        <p class="fw-bold">Bạn có chắc chắn muốn quay về?</p>
                                        <p class="text-primary">Thông tin thanh toán sẽ bị mất!</p>
                                    </div>
                                    <div class="modal-footer justify-content-center">
                                        <button type="button" class="btn btn-warning text-dark"
                                            data-bs-dismiss="modal">Hủy</button>
                                        <form action="{{ route('clear.session.back') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-danger">Có, quay về</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h1 class="fw-bold fs-5">Thông tin liên hệ</h1>
                        <form accept-charset="UTF-8" action="{{ route('booking.store') }}" id="bookingForm" method="POST">
                            <input name="_token" type="hidden" value="{{ csrf_token() }}" />
                            {{-- Data form booking --}}
                            <input name="trip_code" type="hidden" value="{{ $seatInfo['trip_code'] }}">
                            <input name="seats" type="hidden" value="{{ $seatInfo['seat'] }}">
                            <input name="price" type="hidden" value="{{ $seatTicket['totalFare'] }}">
                            <input name="surcharge_pickup" type="hidden" value="{{ $seatTicket['totalSurPickup'] ?? 0 }}">
                            <input name="surcharge_type_pickup" type="hidden"
                                value="{{ $seatTicket['surchargeTypePickup'] ?? 0 }}">
                            <input name="surcharge_drop" type="hidden" value="{{ $seatTicket['totalSurDrop'] ?? 0 }}">
                            <input name="surcharge_type_drop" type="hidden"
                                value="{{ $seatTicket['surchargeTypeDrop'] ?? 0 }}">
                            @if (isset($seatInfo['pickup_id']))
                                <input name="pickup" type="hidden" value="{{ $seatInfo['pickup'] }}">
                                <input name="pickup_id" type="hidden" value="{{ $seatInfo['pickup_id'] }}">
                            @else
                                <input name="transfer" type="hidden" value="{{ $seatInfo['transfer'] }}">
                                <input name="transfer_id" type="hidden" value="{{ $seatInfo['transfer_id'] }}">
                            @endif
                            @if (isset($seatInfo['drop_off_point_id']))
                                <input name="drop_off_info" type="hidden" value="{{ $seatInfo['drop_off_info'] }}">
                                <input name="drop_off_point_id" type="hidden"
                                    value="{{ $seatInfo['drop_off_point_id'] }}">
                            @else
                                <input name="drop_off_transfer_info" type="hidden"
                                    value="{{ $seatInfo['drop_off_transfer_info'] }}">
                                <input name="arrive_transfer_id" type="hidden"
                                    value="{{ $seatInfo['arrive_transfer_id'] }}">
                            @endif
                            @if (session()->has('return'))
                                <input name="return_price" type="hidden"
                                    value="{{ session('return')['seatTicket']['totalFare'] }}">
                                <input name="return_surcharge_pickup" type="hidden"
                                    value="{{ session('return')['seatTicket']['totalSurPickup'] ?? 0 }}">
                                <input name="return_surcharge_type_pickup" type="hidden"
                                    value="{{ session('return')['seatTicket']['surchargeTypePickup'] ?? 0 }}">
                                <input name="return_surcharge_drop" type="hidden"
                                    value="{{ session('return')['seatTicket']['totalSurDrop'] ?? 0 }}">
                                <input name="return_surcharge_type_drop" type="hidden"
                                    value="{{ session('return')['seatTicket']['surchargeTypeDrop'] ?? 0 }}">
                                @if (isset(session('return')['seatInfo']['pickup_id']))
                                    <input name="return_pickup" type="hidden"
                                        value="{{ session('return')['seatInfo']['pickup'] }}">
                                    <input name="return_pickup_id" type="hidden"
                                        value="{{ session('return')['seatInfo']['pickup_id'] }}">
                                @else
                                    <input name="return_transfer" type="hidden"
                                        value="{{ session('return')['seatInfo']['transfer'] }}">
                                    <input name="return_transfer_id" type="hidden"
                                        value="{{ session('return')['seatInfo']['transfer_id'] }}">
                                @endif
                                @if (isset(session('return')['seatInfo']['drop_off_point_id']))
                                    <input name="return_drop_off_info" type="hidden"
                                        value="{{ session('return')['seatInfo']['drop_off_info'] }}">
                                    <input name="return_drop_off_point_id" type="hidden"
                                        value="{{ session('return')['seatInfo']['drop_off_point_id'] }}">
                                @else
                                    <input name="return_drop_off_transfer_info" type="hidden"
                                        value="{{ session('return')['seatInfo']['drop_off_transfer_info'] }}">
                                    <input name="return_arrive_transfer_id" type="hidden"
                                        value="{{ session('return')['seatInfo']['arrive_transfer_id'] }}">
                                @endif
                            @endif

                            <div class="form-input mb-3">
                                <label for="name">Tên người đi <span class="text-danger">*</span></label>
                                <input class="form-control" id="name" name="customer_name"
                                    placeholder="Nhập tên người đi" required type="text"
                                    value="{{ Auth::user()->name ?? null }}">
                                <div class="error-message text-danger"></div>
                            </div>

                            <div class="form-input mb-3">
                                <label for="phone">Số điện thoại <span class="text-danger">*</span></label>
                                <input class="form-control" id="phone" name="customer_phone"
                                    placeholder="Nhập số điện thoại" required type="text"
                                    value="{{ Auth::user()->phone ?? null }}">
                                <div class="error-message text-danger"></div>
                            </div>

                            <div class="form-input mb-3">
                                <label for="email">Email để nhận thông tin đặt chỗ <span
                                        class="text-danger">*</span></label>
                                <input class="form-control" id="email" name="customer_email"
                                    placeholder="Nhập email để nhận thông tin" required type="email"
                                    value="{{ Auth::user()->email ?? null }}">
                                <div class="error-message text-danger"></div>
                            </div>

                            <div class="d-flex align-items-center p-2 rounded-2"
                                style="border-radius: 5px; border: 1px solid #28a745; background-color: #e9f7ec;">
                                <i class="fa-solid fa-user-shield text-success m-2 p-1"></i>
                                <p class="mb-0">Bạn cần nhập số điện thoại và email chính xác để gửi thông tin đơn hàng
                                    và
                                    liên hệ khi cần thiết.</p>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- Right section -->
                <div class="right-section d-flex flex-column p-0 card-border-radius">
                    @include('payment._trip_info')
                </div>
            </div>
            <div class="border-top bg-white position-fixed bottom-0 start-50 translate-middle-x w-100"
                style="z-index: 999;">

                <div class="container note d-flex py-4 mx-auto">
                    <div class="d-flex flex-column gap-3 w-100">
                        <div class="note d-flex gap-3 w-100 text-center justify-content-center">
                            <button type="button" class="btn bg-primary fw-bold rounded-3 w-25 justìy-content-center"
                                style="color: #fff; border-color: #f37539; height: 48px; line-height: 24px; white-space: nowrap"
                                data-bs-toggle="modal" data-bs-target="#confirmModal">
                                <span>Quay về</span>
                            </button>
                            <button class="btn fw-bold rounded-3 w-75" id="submitButton"
                                style="color: #fff;background: #f37539; border-color: #f37539; height: 48px; line-height: 24px; white-space: nowrap;"
                                type="submit">
                                <span>Thanh toán</span>
                            </button>
                        </div>

                        <div class="flex-fill text-dark lh-base text-center">
                            Bằng việc tiếp tục, bạn đồng ý với
                            <a class="fw-bold mb-0 text-decoration-underline lh-sm text-primary" href="#"
                                target="_blank">
                                Chính sách bảo mật thanh toán
                            </a>
                            và <a class="fw-bold mb-0 text-decoration-underline lh-sm text-primary" href="#"
                                target="_blank">
                                Quy chế
                            </a>
                        </div>
                    </div>
                    @if (isset($isBookingTwo))
                        <div style="width: 375px; min-width: 375px;">
                            <div class="d-flex flex-column gap-3">
                                <div class="d-flex flex-column">
                                    <p class="fs-6 fw-bold mb-0 text-success">
                                        Đặt thêm chiều về, giảm ngay 20k!
                                    </p>
                                    <p class="fw-normal mb-0 lh-sm" style="letter-spacing: 0px;">
                                        Áp dụng khi đặt cùng nhà xe Hải Phòng Travel (Đất Cảng) (dùng mã giảm giá khứ hồi ở
                                        bước thanh toán).
                                    <p class="fw-bold mb-0 text-decoration-underline lh-sm text-primary pointer mt-1"
                                        data-bs-content="
                                        <div class='popup-info-section terms-and-conditions border-bottom pb-2'>
                                            <div class='popup-info-row d-flex align-items-center mb-1'>
                                                <i class='material-icons-round text-muted me-2'>alt_route</i>
                                                <p class='mb-0 text-dark'>
                                                    <strong>Tuyến đường</strong>: Tất cả tuyến đường
                                                </p>
                                            </div>
                                            <div class='popup-info-row d-flex align-items-center mb-1'>
                                                <i class='material-icons-round text-muted me-2'>directions_bus</i>
                                                <p class='mb-0 text-dark'><strong>Nhà xe</strong>: Hải Phòng Travel</p>
                                            </div>
                                            <div class='popup-info-row d-flex align-items-center mb-1'>
                                                <i class='material-icons-round text-muted me-2'>timer</i>
                                                <p class='mb-0 text-dark'>
                                                    <strong>Ngày khởi hành</strong>: T6, 14/06 00:00 - T4, 31/12/2025 00:00 (trừ 30/08 - 04/09; 30/12 - 02/01/2025)
                                                </p>
                                            </div>
                                        </div>
                                        <div class='popup-info-row d-flex pt-3'>
                                            <p class='mb-0'>
                                                Giảm 20k khi đơn hàng mua từ 1 vé trở lên.<br>
                                                - Lưu ý: Các điều kiện và số tiền giảm giá khứ hồi sẽ được xét và giảm trừ trên chiều về.<br>
                                                - Chiều đi và chiều về phải cùng một nhà xe và số lượng vé phải bằng nhau.<br>
                                                - Vé chiều đi và chiều về phải khởi hành trong cùng ngày.<br>
                                                - Mã giảm giá khứ hồi sẽ không còn được áp dụng nếu đơn hàng bị huỷ 1 chiều hoặc cả 2 chiều.<br>
                                                - Vé có sử dụng mã giảm giá thuộc chương trình KHÔNG được hoàn/hủy/đổi/trả.<br>
                                                - Ưu đãi chỉ áp dụng cho KH đặt vé tại Website/App và tổng đài đặt vé VeXeRe. Không áp dụng hình thức thanh toán tại Nhà xe.<br>
                                                - Có thể áp dụng đồng thời với các chương trình khuyến mãi từ đối tác thanh toán.<br>
                                                - Số lượng mã giảm giá có giới hạn, chương trình có thể kết thúc sớm hơn so với dự kiến.
                                            </p>
                                        </div>
                                    "
                                        data-bs-html="true" data-bs-placement="top" data-bs-toggle="popover"
                                        data-bs-trigger="manual" id="detailsButton"
                                        title="<div class='text-center'>Phạm vi áp dụng</div>">
                                        Chi tiết
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            @include('payment._trip_info_draw')
        </div>
    </div>
@endsection
@push('page-scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggleVisibility = (iconId, contentId) => {
                const $toggleIcon = $(`#${iconId}`);
                const $additionalContent = $(`#${contentId}`);

                if ($toggleIcon.length && $additionalContent.length) {
                    $toggleIcon.on('click', () => {
                        const isHidden = $additionalContent.toggleClass('d-none').hasClass('d-none');
                        $toggleIcon
                            .toggleClass('fa-angle-down', isHidden) // Thêm fa-angle-down khi ẩn
                            .toggleClass('fa-angle-up', !isHidden); // Thêm fa-angle-up khi hiện
                    });
                }
            };

            // Khởi chạy hàm toggle cho các phần tử với ID phù hợp
            toggleVisibility('totalAmount', 'showTotalAmount');
            toggleVisibility('totalAmountModal', 'showTotalAmountModal');

            const setupOffcanvasOrModal = (triggerId, targetId, changeDraw = "changeRight", isModal = false) => {
                console.log(triggerId);

                document.querySelectorAll(`${triggerId}`).forEach(element => {
                    element.addEventListener('click', event => {
                        event.preventDefault();

                        if (isModal) {
                            const modal = new bootstrap.Modal(document.getElementById(
                                targetId));
                            modal.show();
                        } else {
                            const offcanvas = new bootstrap.Offcanvas(document.getElementById(
                                targetId));
                            offcanvas.show();
                        }

                        const changeRight = document.getElementById(changeDraw);
                        if (changeRight) {
                            changeRight.classList.add('show');
                            changeRight.style.visibility = 'visible';
                        }
                    });
                });
            };

            setupOffcanvasOrModal('#sortedBy', 'sortedByShow');
            setupOffcanvasOrModal('#changeLocation', 'changeLocationShow');
            setupOffcanvasOrModal('#reportUs', 'reportUsShow');

            setupOffcanvasOrModal('#sortedByReturn', 'sortedByShowReturn', "changeRightReturn");
            setupOffcanvasOrModal('#changeLocationReturn', 'changeLocationShowReturn', "changeRightReturn");
            setupOffcanvasOrModal('#reportUsReturn', 'reportUsShowReturn', "changeRightReturn");

            const popoverTriggerEl = $('#detailsButton');
            popoverTriggerEl.popover({
                trigger: 'manual'
            });

            popoverTriggerEl.on('click', function(e) {
                e.preventDefault();
                if (popoverTriggerEl.attr('aria-describedby')) {
                    popoverTriggerEl.popover('hide');
                } else {
                    popoverTriggerEl.popover('show');
                }
            });

            $(document).on('click', function(e) {
                if (!popoverTriggerEl.is(e.target) && popoverTriggerEl.has(e.target).length === 0 &&
                    $('.popover').has(e.target).length === 0) {
                    popoverTriggerEl.popover('hide');
                }

            });
        });

        function formatCurrency(number) {
            return number.toLocaleString('vi-VN', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).replace(/\s₫/, '') + 'đ';
        }


        $(document).ready(function() {
            // Xác thực form
            $.validator.addMethod("validateWords", function(value) {
                return value.trim().split(/\s+/).length >= 2;
            }, "Tên phải có ít nhất 2 từ.");

            $('#bookingForm').validate({
                rules: {
                    customer_name: {
                        validateWords: true,
                        required: true,
                        minlength: 2
                    },
                    customer_phone: {
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 15
                    },
                    customer_email: {
                        required: true,
                        email: true
                    }
                },
                messages: {
                    customer_name: {
                        validateWords: "Tên người đi phải có ít nhất 2 ký tự",
                        required: "Vui lòng nhập tên người đi.",
                        minlength: "Tên phải có ít nhất 2 ký tự."
                    },
                    customer_phone: {
                        required: "Vui lòng nhập số điện thoại.",
                        digits: "Số điện thoại chỉ được chứa các chữ số.",
                        minlength: "Số điện thoại phải có ít nhất 10 ký tự.",
                        maxlength: "Số điện thoại không được vượt quá 15 ký tự."
                    },
                    customer_email: {
                        required: "Vui lòng nhập email.",
                        email: "Vui lòng nhập một địa chỉ email hợp lệ."
                    }
                },
                errorPlacement: function(error, element) {
                    error.appendTo(element.closest('.form-input').find('.error-message'));
                    element.addClass('is-invalid');
                },
                success: function(label, element) {
                    $(element).removeClass('is-invalid').addClass('is-valid');
                    label.closest('.error-message').empty();
                },
                submitHandler: function(form) {
                    form.submit();
                }
            });

            // Sự kiện click cho nút thanh toán
            $('#submitButton').on('click', function() {
                if ($('#bookingForm').valid()) {
                    $(this).attr('disabled', true);
                    $(this).html(
                        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Đang xử lý...'
                    )
                    $('#bookingForm').submit();
                } else {
                    console.log("Form không hợp lệ"); // Ghi thông báo ra console nếu không hợp lệ
                }
            });

            // Outbound
            $('#btn-update-pickup').on('click', function(e) {
                e.preventDefault();
                const pickupInput = $('input[name="rdPickupPoint"]:checked');
                const parentDiv = pickupInput.closest('.point-item');
                const transferArriveAddressTextArea = parentDiv.find(
                    `#transferAddress-${parentDiv.data('id')}`);
                if (transferArriveAddressTextArea.length > 0 && transferArriveAddressTextArea.val() == "") {
                    $(`#changeAddressPoint-${parentDiv.data('id')}`).offcanvas('show').on(
                        'shown.bs.offcanvas',
                        function() {
                            $('#changeRight').offcanvas('show');
                        });
                    return false;
                }

                const pickupAddressTextArea = parentDiv.find(`#transferAddressP-${parentDiv.data('id')}`);
                if (pickupAddressTextArea.length > 0 && pickupAddressTextArea.val() == "") {
                    $(`#changeAddressPPoint-${parentDiv.data('id')}`).offcanvas('show').on(
                        'shown.bs.offcanvas',
                        function() {
                            $('#changeRight').offcanvas('show');
                        });
                    return false;
                }

                const selectedValue = pickupInput.val();
                const name = pickupInput.attr('data-name');
                const readTime = pickupInput.data('real-time');
                const address = pickupInput.attr('data-address');
                const seatCount = $('#seat-count-outbound').data('seat-count');
                const surcharge = pickupInput.data('surcharge');
                const surchargeType = pickupInput.data('surcharge-type');
                const surchargeTiers = pickupInput.data('surcharge-tiers') ?? [];
                let surchargeTotal = 0;

                // Tính toán surcharge dựa trên các tiers
                if (surchargeTiers.length > 0) {
                    surchargeTiers.forEach((tier) => {
                        const from = parseInt(tier.from) || 0;
                        const to = parseInt(tier.to) || null; // null nghĩa là không giới hạn trên
                        const surcharge = parseInt(tier.surcharge) || 0;
                        const unit = tier.unit || 'group';

                        if (seatCount > from && (to === null || to == "" || seatCount <= to)) {
                            if (unit === 'ticket') {
                                // Surcharge theo từng vé
                                surchargeTotal += surcharge * seatCount;
                            } else if (unit === 'group') {
                                // Surcharge cố định cho nhóm
                                surchargeTotal += surcharge;
                            }
                        }
                    });
                }
                // Set giá tiền ở giao diện
                let ticketFareOutBound = parseInt($('#totalFateAll').data('ticket-fare-outbound'));
                let totalFareReturn = parseInt($('#totalFateAll').data('total-fare-return') ?? 0);
                let surchargeDrop = parseInt($('#totalFateAll').data('surcharge-dropoff'));
                let surchargeDropType = parseInt($('#totalFateAll').data('surcharge-dropoff-type'));

                const totalFare = ticketFareOutBound + (surchargeType == 1 ? 0 : surchargeTotal) + (
                    surchargeDropType == 1 ? 0 : surchargeDrop) + totalFareReturn;
                $('#totalFateAll').attr('data-total-fare-outbound', totalFare);

                if (surchargeTotal > 0) {
                    // Set giá tiền phụ thu và type phụ thu điểm đón
                    $('#totalFateAll').attr('data-surcharge-pickup', surchargeTotal);
                    $('#totalFateAll').attr('data-surcharge-pickup-type', surchargeType);
                    $('#totalSurPickupOutBound').closest('.surcharge').removeClass('d-none');
                    $('#totalSurPickupOutBound').text(formatCurrency(surchargeTotal));
                } else {
                    $('#totalSurPickupOutBound').closest('.surcharge').addClass('d-none');
                }
                if (surchargeType == 1 && surchargeTotal > 0) {
                    $('.surcharge-type-pick').removeClass('d-none');
                } else {
                    $('.surcharge-type-pick').addClass('d-none');
                }
                $('#totalFateAll').text(formatCurrency(totalFare));
                $('#totalFateAllOutbound').text(formatCurrency(totalFare));

                // Set giá tiền ở form post
                $('input[name="surcharge_pickup"]').val(surchargeTotal);
                $('input[name="surcharge_type_pickup"]').val(surchargeType);

                var addressParts = address.split(',');
                if ($('input[name="pickup_id"]').length > 0) {
                    $('input[name="pickup"]').val(addressParts[0] + ", " + name);
                    $('input[name="pickup_id"]').val(selectedValue);
                } else {
                    $('input[name="transfer"]').val(addressParts[0] + ", " + name);
                    $('input[name="transfer_id"]').val(selectedValue);
                }

                $('.outbound .time-pickup').text(readTime);
                $('.outbound .note-pickup').hide();
                if (parseInt(surcharge) > 0) {
                    $('.outbound .surcharge-pickup').removeClass('d-none').addClass('d-block');
                    $('.outbound .surcharge-pickup').text(surchargeType == 1 ? 'Nhà xe phụ thu' :
                        'VXR phụ thu');
                } else {
                    $('.outbound .surcharge-pickup').removeClass('d-block').addClass('d-none');
                }
                $('.outbound .name-pickup').text(name);
                $('.outbound .address-pickup').text(address);
                $('#changeRight').offcanvas('hide');
            });

            $('#btn-update-dropoff').on('click', function(e) {
                e.preventDefault();
                const dropInput = $('input[name="rdDropPoint"]:checked');
                const parentDiv = dropInput.closest('.point-item');
                const transferArriveAddressTextArea = parentDiv.find(
                    `#transferArriveAddress-${parentDiv.data('id')}`);
                if (transferArriveAddressTextArea.length > 0 && transferArriveAddressTextArea.val() == "") {
                    $(`#changeAddressArrivePoint-${parentDiv.data('id')}`).offcanvas('show').offcanvas(
                        'show').on('shown.bs.offcanvas', function() {
                        $('#changeLeft').offcanvas('show');
                    });
                    return false;
                }

                const dropoffAddressTextArea = parentDiv.find(
                    `#transferArriveAddressD-${parentDiv.data('id')}`);
                if (dropoffAddressTextArea.length > 0 && dropoffAddressTextArea.val() == "") {
                    $(`#changeAddressArriveDPoint-${parentDiv.data('id')}`).offcanvas('show').offcanvas(
                        'show').on('shown.bs.offcanvas', function() {
                        $('#changeLeft').offcanvas('show');
                    });
                    return false;
                }

                const selectedValue = dropInput.val();
                const name = dropInput.data('name');
                const readTime = dropInput.data('real-time');
                const address = dropInput.attr('data-address');

                const seatCount = parseInt($('#seat-count-outbound').data('seat-count'));
                const surcharge = dropInput.data('surcharge');
                const surchargeType = dropInput.data('surcharge-type');
                const surchargeTiers = dropInput.data('surcharge-tiers') ?? [];
                let surchargeTotal = 0;

                // Tính toán surcharge dựa trên các tiers
                if (surchargeTiers.length > 0) {
                    surchargeTiers.forEach((tier) => {
                        const from = parseInt(tier.from) || 0;
                        const to = parseInt(tier.to) || null; // null nghĩa là không giới hạn trên
                        const surcharge = parseInt(tier.surcharge) || 0;
                        const unit = tier.unit || 'group';

                        if (seatCount >= from && (to === null || to == "" || seatCount <= to)) {
                            if (unit === 'ticket') {
                                // Surcharge theo từng vé
                                surchargeTotal += surcharge * seatCount;
                            } else if (unit === 'group') {
                                // Surcharge cố định cho nhóm
                                surchargeTotal += surcharge;
                            }
                        }
                    });
                }

                // Set lại giá cho giao diện
                let ticketFareOutBound = parseInt($('#totalFateAll').data('ticket-fare-outbound'));
                let totalFareReturn = parseInt($('#totalFateAll').data('total-fare-return') ?? 0);
                let surchargePickup = parseInt($('#totalFateAll').data('surcharge-pickup'));
                let surchargePickType = parseInt($('#totalFateAll').data('surcharge-pickup-type'));

                const totalFare = ticketFareOutBound + (surchargeType == 1 ? 0 : surchargeTotal) + (
                    surchargePickType == 1 ? 0 : surchargePickup) + totalFareReturn;
                $('#totalFateAll').attr('data-total-fare-outbound', totalFare);
                console.log(totalFare, surchargeTotal);

                if (surchargeTotal > 0) {
                    // Set giá tiền phụ thu và type phụ thu điểm trả
                    $('#totalFateAll').attr('data-surcharge-dropoff', surchargeTotal);
                    $('#totalFateAll').attr('data-surcharge-dropoff-type', surchargeType);
                    $('#totalSurDropOutBound').closest('.surcharge').removeClass('d-none');
                    $('#totalSurDropOutBound').text(formatCurrency(surchargeTotal));
                } else {
                    $('#totalSurDropOutBound').closest('.surcharge').addClass('d-none');
                }
                if (surchargeType == 1 && surchargeTotal > 0) {
                    $('.surcharge-type-drop').removeClass('d-none');
                } else {
                    $('.surcharge-type-drop').addClass('d-none');
                }
                $('#totalFateAll').text(formatCurrency(totalFare));
                $('#totalFateAllOutbound').text(formatCurrency(totalFare));

                // Set giá tiền ở form post
                $('input[name="surcharge_drop"]').val(surchargeTotal);
                $('input[name="surcharge_type_drop"]').val(surchargeType);

                var addressParts = address.split(',');
                if ($('input[name="drop_off_info"]').length > 0) {
                    $('input[name="drop_off_info"]').val(addressParts[0] + ", " + name);
                    $('input[name="drop_off_point_id"]').val(selectedValue);
                } else {
                    $('input[name="drop_off_transfer_info"]').val(addressParts[0] + ", " + name);
                    $('input[name="arrive_transfer_id"]').val(selectedValue);
                }

                $('.outbound .time-drop').text(readTime);
                $('.outbound .note-drop').hide();
                if (parseInt(surcharge) > 0) {
                    $('.outbound .surcharge-drop').removeClass('d-none').addClass('d-block');
                    $('.outbound .surcharge-drop').text(surchargeType == 1 ? 'Nhà xe phụ thu' :
                        'VXR phụ thu');
                } else {
                    $('.outbound .surcharge-drop').removeClass('d-block').addClass('d-none');
                }
                $('.outbound .name-drop').text(name);
                $('.outbound .address-drop').text(address);
                $('#changeLeft').offcanvas('hide');
            });
            // remove action in all items
            $('.outbound .address-points.pickup-points').on('click', '.point-item', function() {
                $(this).closest('.address-points').find('.point-item').removeClass('active');
                $(this).addClass('active');
                $(this).closest('.address-points').find('input[name="rdPickupPoint"]').prop('checked',
                    false)
                $(this).find('input[name="rdPickupPoint"]').prop('checked', true);
            });

            $('.outbound .address-points.dropoff-points').on('click', '.point-item', function() {
                $(this).closest('.address-points').find('.point-item').removeClass('active');
                $(this).addClass('active');
                $(this).closest('.address-points').find('input[name="rdDropPoint"]').prop('checked', false)
                $(this).find('input[name="rdDropPoint"]').prop('checked', true);
            });

            $('.outbound .address-points .btn-change-address').on('click', function(event) {
                event.stopPropagation();
                var targetId = $(this).attr('href');
                const bsOffcanvas = new bootstrap.Offcanvas(targetId);
                bsOffcanvas.show();
            });
            // Confirm change address
            $(".outbound .address-points .submit-change-address").on('click', function(event) {
                event.stopPropagation();
                var targetId = $(this).data('target');

                var key = $(this).data('key');
                var addressInput = $(this).closest('.offcanvas').find('.transfer-address');
                var address = addressInput.val().trim();

                if (address === "") {
                    addressInput.siblings('.text-danger').text("Vui lòng nhập địa chỉ.");
                    return;
                }

                var targetInput = $('#' + targetId);
                if (targetInput) {
                    var currentAddress = targetInput.data('address');
                    var addressParts = currentAddress.split(',');
                    addressParts[0] = address;
                    var updatedAddress = addressParts.join(',');
                    targetInput.attr('data-address', updatedAddress);
                    targetInput.closest('.point-item').find('.address-text').text(address);
                }

                // Đóng offcanvas
                var offcanvas = bootstrap.Offcanvas.getInstance($(this).closest('.offcanvas')[0]);
                offcanvas.hide();
            });
            // Validation input address transfer
            $(".outbound .address-points .transfer-address").on('input', function(event) {
                var addressInput = $(this);
                var address = addressInput.val().trim();
                addressInput.siblings('.text-danger').text("");
                if (address === "") {
                    addressInput.siblings('.text-danger').text("Vui lòng nhập địa chỉ.");
                    return;
                }
            });

            // Return
            $('#btn-update-pickup-return').on('click', function(e) {
                e.preventDefault();
                const pickupInput = $('input[name="rdPickupPointReturn"]:checked');
                const parentDiv = pickupInput.closest('.point-item');
                const transferArriveAddressTextArea = parentDiv.find(
                    `#transferAddressReturn-${parentDiv.data('id')}`);
                if (transferArriveAddressTextArea.length > 0 && transferArriveAddressTextArea.val() == "") {
                    $(`#changeAddressPointReturn-${parentDiv.data('id')}`).offcanvas('show').on(
                        'shown.bs.offcanvas',
                        function() {
                            $('#changeRightReturn').offcanvas('show');
                        });
                    return 0;
                }

                const pickupAddressTextArea = parentDiv.find(
                    `#transferAddressPReturn-${parentDiv.data('id')}`);
                if (pickupAddressTextArea.length > 0 && pickupAddressTextArea.val() == "") {
                    $(`#changeAddressPPointReturn-${parentDiv.data('id')}`).offcanvas('show').on(
                        'shown.bs.offcanvas',
                        function() {
                            $('#changeRightReturn').offcanvas('show');
                        });
                    return 0;
                }

                const selectedValue = pickupInput.val();
                const name = pickupInput.data('name');
                const readTime = pickupInput.data('real-time');
                const address = pickupInput.attr('data-address');
                const seatCount = $('#seat-count-return').data('seat-count');
                const surcharge = pickupInput.data('surcharge');
                const surchargeType = pickupInput.data('surcharge-type');
                const surchargeTiers = pickupInput.data('surcharge-tiers') ?? [];
                let surchargeTotal = 0;

                // Tính toán surcharge dựa trên các tiers
                if (surchargeTiers.length > 0) {
                    surchargeTiers.forEach((tier) => {
                        const from = parseInt(tier.from) || 0;
                        const to = parseInt(tier.to) || null; // null nghĩa là không giới hạn trên
                        const surcharge = parseInt(tier.surcharge) || 0;
                        const unit = tier.unit || 'group';

                        if (seatCount > from && (to === null || to == "" || seatCount <= to)) {
                            if (unit === 'ticket') {
                                // Surcharge theo từng vé
                                surchargeTotal += surcharge * seatCount;
                            } else if (unit === 'group') {
                                // Surcharge cố định cho nhóm
                                surchargeTotal += surcharge;
                            }
                        }
                    });
                }
                // Set giá tiền ở giao diện
                let totalFareReturn = parseInt($('#totalFateAll').data('total-fare-return') ?? 0);
                let ticketFareOutBound = parseInt($('#totalFateAll').data('ticket-fare-outbound'));
                let returnSurchargeDrop = parseInt($('#totalFateAll').data('return-surcharge-dropoff'));
                let returnSurchargeDropType = parseInt($('#totalFateAll').data(
                    'return-surcharge-dropoff-type'));

                const totalFare = totalFareReturn + (surchargeType == 1 ? 0 : surchargeTotal) + (
                    returnSurchargeDropType == 1 ? 0 : returnSurchargeDrop) + ticketFareOutBound;
                $('#totalFateAll').attr('data-total-fare-outbound', totalFare);

                if (surchargeTotal > 0) {
                    $('#totalFateAll').attr('data-return-surcharge-pickup', surchargeTotal);
                    $('#totalFateAll').attr('data-return-surcharge-pickup-type', surchargeType);
                    $('#totalSurPickupReturn').closest('.return-surcharge').removeClass('d-none');
                    $('#totalSurPickupReturn').text(formatCurrency(surchargeTotal));
                } else {
                    $('#totalSurPickupReturn').closest('.return-surcharge').addClass('d-none');
                }
                if (surchargeType == 1 && surchargeTotal > 0) {
                    $('.return-surcharge-type-pick').removeClass('d-none');
                } else {
                    $('.return-surcharge-type-pick').addClass('d-none');
                }
                $('#totalFateAll').text(formatCurrency(totalFare));
                $('#totalFateAllReturn').text(formatCurrency(totalFare));

                // Set giá tiền ở form post
                $('input[name="return_surcharge_pickup"]').val(surchargeTotal);
                $('input[name="return_surcharge_type_pickup"]').val(surchargeType);

                if ($('input[name="return_pickup_id"]').length > 0) {
                    $('input[name="return_pickup"]').val(name);
                    $('input[name="return_pickup_id"]').val(selectedValue);
                } else {
                    var addressParts = address.split(',');
                    $('input[name="return_transfer"]').val(addressParts[0]);
                    $('input[name="return_transfer_id"]').val(selectedValue);
                }

                $('.return .time-pickup').text(readTime);
                $('.return .note-pickup').hide();
                if (parseInt(surcharge) > 0) {
                    $('.return .surcharge-pickup').removeClass('d-none').addClass('d-block');
                    $('.return .surcharge-pickup').text(surchargeType == 1 ? 'Nhà xe phụ thu' :
                        'VXR phụ thu');
                } else {
                    $('.return .surcharge-pickup').removeClass('d-block').addClass('d-none');
                }
                $('.return .name-pickup').text(name);
                $('.return .address-pickup').text(address);
                $('#changeRightReturn').offcanvas('hide');

            });

            $('#btn-update-dropoff-return').on('click', function(e) {
                e.preventDefault();
                const dropInput = $('input[name="rdDropPointReturn"]:checked');
                const parentDiv = dropInput.closest('.point-item');
                const transferArriveAddressTextArea = parentDiv.find(
                    `#transferArriveAddressReturn-${parentDiv.data('id')}`);
                if (transferArriveAddressTextArea.length > 0 && transferArriveAddressTextArea.val() == "") {
                    $(`#changeAddressArrivePointReturn-${parentDiv.data('id')}`).offcanvas('show').on(
                        'shown.bs.offcanvas',
                        function() {
                            $('#changeLeftReturn').offcanvas('show');
                        });
                    return 0;
                }

                const dropoffAddressTextArea = parentDiv.find(
                    `#transferArriveAddressDReturn-${parentDiv.data('id')}`);
                if (dropoffAddressTextArea.length > 0 && dropoffAddressTextArea.val() == "") {
                    $(`#changeAddressArriveDPointReturn-${parentDiv.data('id')}`).offcanvas('show').on(
                        'shown.bs.offcanvas',
                        function() {
                            $('#changeLeftReturn').offcanvas('show');
                        });
                    return 0;
                }

                const selectedValue = dropInput.val();
                const name = dropInput.data('name');
                const readTime = dropInput.data('real-time');
                const address = dropInput.attr('data-address');

                const seatCount = parseInt($('#seat-count-return').data('seat-count'));
                const surcharge = dropInput.data('surcharge');
                const surchargeType = dropInput.data('surcharge-type');
                const surchargeTiers = dropInput.data('surcharge-tiers') ?? [];
                let surchargeTotal = 0;

                // Tính toán surcharge dựa trên các tiers
                if (surchargeTiers.length > 0) {
                    surchargeTiers.forEach((tier) => {
                        const from = parseInt(tier.from) || 0;
                        const to = parseInt(tier.to) || null; // null nghĩa là không giới hạn trên
                        const surcharge = parseInt(tier.surcharge) || 0;
                        const unit = tier.unit || 'group';

                        if (seatCount >= from && (to === null || to == "" || seatCount <= to)) {
                            if (unit === 'ticket') {
                                // Surcharge theo từng vé
                                surchargeTotal += surcharge * seatCount;
                            } else if (unit === 'group') {
                                // Surcharge cố định cho nhóm
                                surchargeTotal += surcharge;
                            }
                        }
                    });
                }

                // Set lại giá cho giao diện
                let totalFareReturn = parseInt($('#totalFateAll').data('total-fare-return') ?? 0);
                let ticketFareOutBound = parseInt($('#totalFateAll').data('ticket-fare-outbound'));
                let returnSurchargePickup = parseInt($('#totalFateAll').data('return-surcharge-pickup'));
                let returnSurchargePickType = parseInt($('#totalFateAll').data(
                    'return-surcharge-pickup-type'));

                const totalFare = totalFareReturn + (surchargeType == 1 ? 0 : surchargeTotal) + (
                    returnSurchargePickType == 1 ? 0 : returnSurchargePickup) + ticketFareOutBound;
                $('#totalFateAll').attr('data-total-fare-outbound', totalFare);
                console.log(totalFare, surchargeTotal);

                if (surchargeTotal > 0) {
                    $('#totalFateAll').attr('data-return-surcharge-dropoff', surchargeTotal);
                    $('#totalFateAll').attr('data-return-surcharge-dropoff-type', surchargeType);
                    $('#totalSurPickupReturn').closest('.return-surcharge').removeClass('d-none');
                    $('#totalSurPickupReturn').text(formatCurrency(surchargeTotal));
                } else {
                    $('#totalSurPickupReturn').closest('.return-surcharge').addClass('d-none');
                }
                if (surchargeType == 1 && surchargeTotal > 0) {
                    $('.return-surcharge-type-drop').removeClass('d-none');
                } else {
                    $('.return-surcharge-type-drop').addClass('d-none');
                }
                $('#totalFateAll').text(formatCurrency(totalFare));
                $('#totalFateAllOutbound').text(formatCurrency(totalFare));

                // Set giá tiền ở form post
                $('input[name="return_surcharge_drop"]').val(surchargeTotal);
                $('input[name="return_surcharge_type_drop"]').val(surchargeType);

                if ($('input[name="return_drop_off_info"]').length > 0) {
                    $('input[name="return_drop_off_info"]').val(name);
                    $('input[name="return_drop_off_point_id"]').val(selectedValue);
                } else {
                    var addressParts = address.split(',');
                    $('input[name="return_drop_off_transfer_info"]').val(addressParts[0]);
                    $('input[name="return_arrive_transfer_id"]').val(selectedValue);
                }
                $('.return .time-drop').text(readTime);
                $('.return .note-drop').hide();
                if (parseInt(surcharge) > 0) {
                    $('.return .surcharge-drop').removeClass('d-none').addClass('d-block');
                    $('.return .surcharge-drop').text(surchargeType == 1 ? 'Nhà xe phụ thu' :
                        'VXR phụ thu');
                } else {
                    $('.return .surcharge-drop').removeClass('d-block').addClass('d-none');
                }
                $('.return .name-drop').text(name);
                $('.return .address-drop').text(address);
                $('#changeLeftReturn').offcanvas('hide');
            });
            // remove action in all items
            $('.return .address-points.pickup-points').on('click', '.point-item', function() {
                $(this).closest('.address-points').find('.point-item').removeClass('active');
                $(this).addClass('active');
                $(this).closest('.address-points').find('input[name="rdPickupPointReturn"]').prop('checked',
                    false)
                $(this).find('input[name="rdPickupPointReturn"]').prop('checked', true);
                console.log("Address Return:", $(this));
            });

            $('.return .address-points.dropoff-points').on('click', '.point-item', function() {
                $(this).closest('.address-points').find('.point-item').removeClass('active');
                $(this).addClass('active');
                $(this).closest('.address-points').find('input[name="rdDropPointReturn"]').prop('checked',
                    false)
                $(this).find('input[name="rdDropPointReturn"]').prop('checked', true);
                console.log("Address Return:", $(this));
                // Add show canvas click btn
            });
            $('.return .address-points .btn-change-address').on('click', function(event) {
                event.stopPropagation();
                var targetId = $(this).attr('href');
                const bsOffcanvas = new bootstrap.Offcanvas(targetId);
                bsOffcanvas.show();
            });
            // Confirm change address
            $(".return .address-points .submit-change-address").on('click', function(event) {
                event.stopPropagation();
                var targetId = $(this).data('target');

                var key = $(this).data('key');
                var addressInput = $(this).closest('.offcanvas').find('.transfer-address');
                var address = addressInput.val().trim();

                if (address === "") {
                    addressInput.siblings('.text-danger').text("Vui lòng nhập địa chỉ.");
                    return;
                }

                var targetInput = $('#' + targetId);
                if (targetInput) {
                    var currentAddress = targetInput.data('address');
                    var addressParts = currentAddress.split(',');
                    addressParts[0] = address;
                    var updatedAddress = addressParts.join(',');
                    targetInput.attr('data-address', updatedAddress);
                    targetInput.closest('.point-item').find('.address-text').text(address);
                }

                // Đóng offcanvas
                var offcanvas = bootstrap.Offcanvas.getInstance($(this).closest('.offcanvas')[0]);
                offcanvas.hide();
            });
            // Validation input address transfer
            $(".return .address-points .transfer-address").on('input', function(event) {
                var addressInput = $(this);
                var address = addressInput.val().trim();
                addressInput.siblings('.text-danger').text("");
                if (address === "") {
                    addressInput.siblings('.text-danger').text("Vui lòng nhập địa chỉ.");
                    return;
                }
            });
        });

        document.addEventListener("DOMContentLoaded", function() {
            history.pushState(null, "", window.location.href); // Lưu trạng thái vào history

            let modalElement = document.getElementById("confirmModal");
            let modal = new bootstrap.Modal(modalElement);
            let isBackButton = false;

            // 📌 Khi nhấn nút Back
            window.addEventListener("popstate", function(event) {
                isBackButton = true;
                modal.show();
                history.pushState(null, "", window.location.href); // Ngăn back lần nữa
            });

            // 📌 Khi tải lại trang (Reload)
            window.addEventListener("beforeunload", function(event) {
                if (!isBackButton) {
                    sessionStorage.setItem("showReloadModal", "true"); // Lưu trạng thái reload
                }
            });

            // 📌 Kiểm tra nếu trang vừa được reload
            if (performance.navigation.type === 1 && sessionStorage.getItem("showReloadModal") === "true") {
                sessionStorage.removeItem("showReloadModal"); // Xóa trạng thái sau khi hiển thị
                modal.show(); // Hiển thị modal xác nhận
            }

            // 📌 Khi nhấn "Có, quay về"
            document.getElementById("confirmBtn").addEventListener("click", function() {
                fetch("{{ route('clear.session.back') }}", {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}",
                            "Content-Type": "application/json"
                        }
                    })
                    .then(response => {
                        console.log("Response:", response);
                        window.location.href = "/"; // Điều hướng sau khi xác nhận
                    })
                    .catch(error => console.error("Lỗi:", error));
            });
        });
        
    </script>
@endpush
