@extends('layouts.app')
@section('title', 'Booking Confirmation')
@section('styles')
    <link href="{{ asset('css/trip-info.css') }}" rel="stylesheet">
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
                        <h1 class="fw-bold fs-5">Thông tin liên hệ</h1>
                        <form accept-charset="UTF-8" action="{{ route('booking.store') }}" id="bookingForm" method="POST">
                            <input name="_token" type="hidden" value="{{ csrf_token() }}" />
                            {{-- Data form booking --}}
                            <input name="trip_code" type="hidden" value="{{ $seatInfo['trip_code'] }}">
                            <input name="seats" type="hidden" value="{{ $seatInfo['seat'] }}">
                            <input name="price" type="hidden" value="{{ $seatTicket['totalFare'] }}">
                            <input name="surcharge_pickup" type="hidden" value="{{ $seatTicket['totalSurPickup'] ?? 0 }}">
                            <input name="surcharge_type_pickup" type="hidden" value="{{ $seatTicket['surchargeTypePickup'] ?? 0 }}">
                            <input name="surcharge_drop" type="hidden" value="{{ $seatTicket['totalSurDrop'] ?? 0 }}">
                            <input name="surcharge_type_drop" type="hidden" value="{{ $seatTicket['surchargeTypeDrop'] ?? 0 }}">

                            @if (isset($seatInfo['pickup_id']))
                                <input name="pickup" type="hidden" value="{{ $seatInfo['pickup'] }}">
                                <input name="pickup_id" type="hidden" value="{{ $seatInfo['pickup_id'] }}">
                            @else
                                <input name="transfer" type="hidden" value="{{ $seatInfo['transfer'] }}">
                                <input name="transfer_id" type="hidden" value="{{ $seatInfo['transfer_id'] }}">
                            @endif
                            @if (isset($seatInfo['drop_off_point_id']))
                                <input name="drop_off_info" type="hidden" value="{{ $seatInfo['drop_off_info'] }}">
                                <input name="drop_off_point_id" type="hidden" value="{{ $seatInfo['drop_off_point_id'] }}">
                            @else
                                <input name="drop_off_transfer_info" type="hidden" value="{{ $seatInfo['drop_off_transfer_info'] }}">
                                <input name="arrive_transfer_id" type="hidden" value="{{ $seatInfo['arrive_transfer_id'] }}">
                            @endif
                            @if (session()->has('return'))
                                <input name="return_price" type="hidden" value="{{ session('return')['seatTicket']['totalFare'] }}">
                                <input name="return_surcharge_pickup" type="hidden" value="{{ session('return')['seatTicket']['totalSurPickup'] ?? 0 }}">
                                <input name="return_surcharge_type_pickup" type="hidden" value="{{ session('return')['seatTicket']['surchargeTypePickup'] ?? 0 }}">
                                <input name="return_surcharge_drop" type="hidden" value="{{ session('return')['seatTicket']['totalSurDrop'] ?? 0 }}">
                                <input name="return_surcharge_type_drop" type="hidden" value="{{ session('return')['seatTicket']['surchargeTypeDrop'] ?? 0 }}">
                                @if (isset(session('return')['seatInfo']['pickup_id']))
                                    <input name="return_pickup" type="hidden" value="{{ session('return')['seatInfo']['pickup'] }}">
                                    <input name="return_pickup_id" type="hidden" value="{{ session('return')['seatInfo']['pickup_id'] }}">
                                @else
                                    <input name="return_transfer" type="hidden" value="{{ session('return')['seatInfo']['transfer'] }}">
                                    <input name="return_transfer_id" type="hidden" value="{{ session('return')['seatInfo']['transfer_id'] }}">
                                @endif
                                @if (isset(session('return')['seatInfo']['drop_off_point_id']))
                                    <input name="return_drop_off_info" type="hidden" value="{{ session('return')['seatInfo']['drop_off_info'] }}">
                                    <input name="return_drop_off_point_id" type="hidden" value="{{ session('return')['seatInfo']['drop_off_point_id'] }}">
                                @else
                                    <input name="return_drop_off_transfer_info" type="hidden" value="{{ session('return')['seatInfo']['drop_off_transfer_info'] }}">
                                    <input name="return_arrive_transfer_id" type="hidden" value="{{ session('return')['seatInfo']['arrive_transfer_id'] }}">
                                @endif
                            @endif
                            <input name="dataTo" type="hidden" value="{{ $dataTo }}">
                            <input name="dataFrom" type="hidden" value="{{ $dataFrom }}">
                            {{-- end set data booking for form --}}

                            <div class="form-input mb-3">
                                <label for="name">Tên người đi <span class="text-danger">*</span></label>
                                <input class="form-control" id="name" name="customer_name" placeholder="Nhập tên người đi" required type="text"
                                    value="{{ Auth::user()->name ?? null }}">
                                <div class="error-message text-danger"></div>
                            </div>

                            <div class="form-input mb-3">
                                <label for="phone">Số điện thoại <span class="text-danger">*</span></label>
                                <input class="form-control" id="phone" name="customer_phone" placeholder="Nhập số điện thoại" required type="text"
                                    value="{{ Auth::user()->phone ?? null }}">
                                <div class="error-message text-danger"></div>
                            </div>

                            <div class="form-input mb-3">
                                <label for="email">Email để nhận thông tin đặt chỗ <span class="text-danger">*</span></label>
                                <input class="form-control" id="email" name="customer_email" placeholder="Nhập email để nhận thông tin" required type="email"
                                    value="{{ Auth::user()->email ?? null }}">
                                <div class="error-message text-danger"></div>
                            </div>

                            <div class="d-flex align-items-center p-2 rounded-2" style="border-radius: 5px; border: 1px solid #28a745; background-color: #e9f7ec;">
                                <i class="fa-solid fa-user-shield text-success m-2 p-1"></i>
                                <p class="mb-0">Bạn cần nhập số điện thoại và email chính xác để gửi thông tin đơn hàng và
                                    liên hệ khi cần thiết.</p>
                            </div>
                        </form>
                    </div>
                    <!--bottom-left section -->
                    {{-- <div class="bottom-left d-flex flex-column gap-3 bg-white border border-light-subtle rounded-2 p-4 card-border-radius">
                    <div class="container">
                        <h1 class="fw-bold fs-5 text-black">Tiện ích</h1>
                        <div class="d-flex flex-column align-items-center">
                            <div class="pb-3 w-100 d-flex align-items-center justify-content-between">
                                <div class="d-flex flex-row align-items-center">
                                    <div class="ms-3">
                                        <div class="d-flex align-items-center flex-row">
                                            <div class="me-2 mb-3">
                                                <img style="width: auto;"
                                                    src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/icon_protect_trip.svg"
                                                    alt="icon_protect_trip">
                                            </div>
                                            <div class="d-flex fw-normal text-dark">
                                                <p class="fw-semibold d-inline">
                                                    Bảo hiểm chuyến đi
                                                </p>
                                                <p class="fw-normal   mb-0 ms-1 lh-sm" style="letter-spacing: 0;">
                                                    (+20.000đ/ghế)
                                                </p>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column align-items-center">
                                            <p class="text-muted fw-normal fs-7 mb-0"
                                                style="color: #858585 !important; line-height: 16px;">
                                                Được bồi thường lên đến 400.000.000đ/ghế.</p>
                                        </div>
                                        <div class="d-flex flex-row align-items-center">
                                            <p class="text-muted fw-normal   mb-0"
                                                style="line-height: 16px; margin-right: 3px; color: #858585 !important;">
                                                Cung cấp bởi
                                            </p>
                                            <div class="d-flex flex-row align-items-center">
                                                <img src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/baoviet.svg"
                                                    alt="baoviet">
                                                <img class="w-auto mx-1"
                                                    src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/close_gray.svg"
                                                    alt="close-gray">
                                            </div>
                                            <img class="w-auto"
                                                src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/icon_saladin.svg"
                                                alt="icon_saladin">
                                        </div>
                                    </div>
                                </div>
                                <label
                                    class="d-inline-block text-dark text-opacity-65 lh-sm mb-3 pointer custom-checkbox ">
                                    <input type="checkbox" value="">
                                    <span class="checkmark"></span>
                                </label>
                            </div>
                        </div>
                        <div class="pointer" style="border-radius: 8px; background-color: rgb(39, 174, 96);">
                            <div class="p-3 rounded-3"
                                style=" border: 1px solid rgb(39, 174, 96); color: rgb(20, 20, 20); background-color: rgb(255, 255, 255);">
                                <div class="d-flex flex-column" style="margin-bottom: 12px;">
                                    <p class="fw-bold mb-0 lh-sm" style="font-size: 14px; letter-spacing: 0px;">
                                        Bảo hiểm tai nạn
                                    </p>
                                    <p class="text-muted mb-0 fw-normal" style="font-size: 12px; line-height: 16px;">
                                        Quyền lợi bảo hiểm lên đến 400
                                        triệu đồng khi xảy ra tai nạn
                                    </p>
                                </div>
                                <div class="d-flex flex-column" style="margin-bottom: 12px;">
                                    <p class="fw-bold mb-0 lh-sm" style="font-size: 14px; letter-spacing: 0px;">
                                        Bảo hiểm hủy chuyến
                                    </p>
                                    <p class="text-muted mb-0 fw-normal" style="font-size: 12px; line-height: 16px;">
                                        Bồi thường 100% tiền vé nếu chuyến đi bị hủy bởi các lí do khách quan hoặc bất
                                        khả
                                        kháng về sức khỏe.
                                    </p>
                                </div>
                            </div>

                            <div class="d-flex flex-row justify-content-between"
                                style="padding: 8px 12px; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px; color: rgb(255, 255, 255);">
                                <p class="mb-0 fw-normal" style="font-size: 12px; line-height: 16px;">
                                    Bồi thường trực tuyến nhanh chóng, dễ dàng
                                </p>
                                <p class="fw-bold mb-0 text-decoration-underline text-underline-offset-1"
                                    style="font-size: 12px;" data-bs-toggle="modal"
                                    data-bs-target="#utilityDetailslModal">
                                    Chi tiết
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-column align-items-center g-3 border-top border-light-subtle pt-2">
                        <div class="d-flex align-items-center justify-content-between w-100 p-1">
                            <div class="d-flex align-items-center">
                                <img class="me-3" src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/rental.svg"
                                    alt="rental">
                                <div>
                                    <p class="fw-bold mb-0">Thuê xe máy tại Hải Phòng</p>
                                    <p class="text-muted mb-0" style="font-size: 12px;">Vexere sẽ liên hệ lại để xác
                                        nhận
                                        dịch vụ.</p>
                                </div>
                            </div>
                            <label class="d-inline-block text-dark text-opacity-65 lh-sm mb-3 pointer custom-checkbox ">
                                <input type="checkbox" value="">
                                <span class="checkmark"></span>
                            </label>
                        </div>
                        <div class="container mt-4">
                            <div class="d-flex overflow-auto">
                                <!-- Bike Item 1 -->
                                <div class="d-flex flex-column me-3 text-center" style="width: 128px;">
                                    <img class="img-fluid"
                                        src="https://229a2c9fe669f7b.cmccloud.com.vn/images/thuexe/Xe_so_110cc_-_Yamaha_Sirius.jpg"
                                        alt="bike-image">
                                    <p class="fw-medium mt-2 mb-1 text-dark">Xe số 110cc</p>
                                    <p class="text-muted mb-1">Dòng xe bất kỳ</p>
                                    <p class="text-danger mb-1 fw-bold">120.000đ/ngày</p>
                                    <div class="text-muted" style="font-size: 10px;">Giao xe tận nơi</div>
                                </div>
                                <!-- Bike Item 2 -->
                                <div class="d-flex flex-column me-3 text-center" style="width: 128px;">
                                    <img class="img-fluid"
                                        src="https://229a2c9fe669f7b.cmccloud.com.vn/images/thuexe/Xe_tay_ga_Honda_AirBlad_125cc_2018.jpg"
                                        alt="bike-image">
                                    <p class="fw-medium mt-2 mb-1 text-dark">Xe tay ga 125cc</p>
                                    <p class="text-muted mb-1">Dòng xe bất kỳ</p>
                                    <p class="text-danger mb-1 fw-bold">120.000đ/ngày</p>
                                    <div class="text-muted" style="font-size: 10px;">Giao xe tận nơi</div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center p-2 rounded-2 w-100 mt-3"
                            style="border-radius: 5px; border: 1px solid #28a745; background-color: #e9f7ec; ">
                            <i class="material-icons-round me-2 text-success">verified_user</i>
                            <p class="mb-0">Thuê càng lâu, giá càng rẻ!</p>
                        </div>
                    </div>
                </div> --}}
                </div>
                <!-- Right section -->
                <div class="right-section d-flex flex-column p-0 card-border-radius">
                    @include('payment._trip_info')
                </div>
            </div>
            <div class="border-top bg-white position-fixed bottom-0 start-50 translate-middle-x w-100" style="z-index: 999;">
                <div class="container note d-flex py-4 mx-auto">
                    <div class="d-flex flex-column gap-3 w-100">
                        <div class="note d-flex gap-3 w-100 text-center justify-content-center">
                            <button class="btn fw-bold rounded-3 w-100" id="submitButton"
                                style="color: #fff;background: #f37539; border-color: #f37539; height: 48px; line-height: 24px; white-space: nowrap;" type="submit">
                                <span>Thanh toán</span>
                            </button>
                        </div>

                        <div class="flex-fill text-dark lh-base text-center">
                            Bằng việc tiếp tục, bạn đồng ý với
                            <a class="fw-bold mb-0 text-decoration-underline lh-sm text-primary" href="#" target="_blank">
                                Chính sách bảo mật thanh toán
                            </a>
                            và <a class="fw-bold mb-0 text-decoration-underline lh-sm text-primary" href="#" target="_blank">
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
                                        Áp dụng khi đặt cùng nhà xe Hải Phòng Travel (Đất Cảng) (dùng mã giảm giá khứ hồi ở bước thanh toán).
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
                                        data-bs-html="true" data-bs-placement="top" data-bs-toggle="popover" data-bs-trigger="manual" id="detailsButton"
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
                    $(this).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Đang xử lý...')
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
                const transferArriveAddressTextArea = parentDiv.find(`#transferAddress-${parentDiv.data('id')}`);
                if (transferArriveAddressTextArea.length > 0 && transferArriveAddressTextArea.val() == "") {
                    $(`#changeAddressPoint-${parentDiv.data('id')}`).offcanvas('show');
                    return 0;
                }
                const selectedValue = pickupInput.val();
                const name = pickupInput.data('name');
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
                let totalFareReturn = parseInt($('#totalFateAll').data('total-fare-return') ?? 0);
                let ticketFareOutBound = parseInt($('#totalFateAll').data('ticket-fare-outbound'));
                $('#totalFateAll').attr('data-ticket-fare-outbound', (ticketFareOutBound + surchargeTotal));
                const totalFare = ticketFareOutBound + surchargeTotal + totalFareReturn;
                if (surchargeTotal > 0) {
                    $('#totalSurPickupOutBound').closest('.surcharge').removeClass('d-none');
                    $('#totalSurPickupOutBound').text(formatCurrency(surchargeTotal));
                } else {
                    $('#totalSurPickupOutBound').closest('.surcharge').addClass('d-none');
                }
                $('#totalFateAll').text(formatCurrency(totalFare));
                $('#totalFateAllOutbound').text(formatCurrency(totalFare));

                // Set giá tiền ở form post
                $('input[name="surcharge_pickup"]').val(surchargeTotal);
                $('input[name="surcharge_type_pickup"]').val(surchargeType);

                if ($('input[name="pickup_id"]').length > 0) {
                    $('input[name="pickup"]').val(name);
                    $('input[name="pickup_id"]').val(selectedValue);
                } else {
                    var addressParts = address.split(',');
                    $('input[name="transfer"]').val(addressParts[0]);
                    $('input[name="transfer_id"]').val(selectedValue);
                }

                $('.outbound .time-pickup').text(readTime);
                $('.outbound .note-pickup').hide();
                if(parseInt(surcharge) > 0) {
                    $('.outbound .surcharge-pickup').removeClass('d-none').addClass('d-block');
                    $('.outbound .surcharge-pickup').text(surchargeType == 1 ? 'Nhà xe phụ thu' : 'VXR phụ thu');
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
                const transferArriveAddressTextArea = parentDiv.find(`#transferArriveAddress-${parentDiv.data('id')}`);
                if (transferArriveAddressTextArea.length > 0 && transferArriveAddressTextArea.val() == "") {
                    $(`#changeAddressArrivePoint-${parentDiv.data('id')}`).offcanvas('show');
                    return 0;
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
                const totalFareReturn = parseInt($('#totalFateAll').data('total-fare-return') ?? 0);
                const ticketFareOutBound = parseInt($('#totalFateAll').data('ticket-fare-outbound'));
                $('#totalFateAll').attr('data-ticket-fare-outbound', (ticketFareOutBound + surchargeTotal));
                const totalFare = ticketFareOutBound + surchargeTotal + totalFareReturn;
                console.log(totalFare, surchargeTotal);

                if (surchargeTotal > 0) {
                    $('#totalSurDropOutBound').closest('.surcharge').removeClass('d-none');
                    $('#totalSurDropOutBound').text(formatCurrency(surchargeTotal));
                } else {
                    $('#totalSurDropOutBound').closest('.surcharge').addClass('d-none');
                }
                $('#totalFateAll').text(formatCurrency(totalFare));
                $('#totalFateAllOutbound').text(formatCurrency(totalFare));

                // Set giá tiền ở form post
                $('input[name="surcharge_drop"]').val(surchargeTotal);
                $('input[name="surcharge_type_drop"]').val(surchargeType);

                if ($('input[name="drop_off_info"]').length > 0) {
                    $('input[name="drop_off_info"]').val(selectedValue);
                    $('input[name="drop_off_point_id"]').val(name);
                } else {
                    var addressParts = address.split(',');
                    $('input[name="drop_off_transfer_info"]').val(addressParts[0]);
                    $('input[name="arrive_transfer_id"]').val(selectedValue);
                }

                $('.outbound .time-drop').text(readTime);
                $('.outbound .note-drop').hide();
                if(parseInt(surcharge) > 0) {
                    $('.outbound .surcharge-drop').removeClass('d-none').addClass('d-block');
                    $('.outbound .surcharge-drop').text(surchargeType == 1 ? 'Nhà xe phụ thu' : 'VXR phụ thu');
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
                $(this).closest('.address-points').find('input[name="rdPickupPoint"]').prop('checked', false)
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
                    addressInput.siblings('.text-danger').text("Vui lòng nhập địa chỉ trung chuyển.");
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
                    addressInput.siblings('.text-danger').text("Vui lòng nhập địa chỉ trung chuyển.");
                    return;
                }
            });

            // Return
            $('#btn-update-pickup-return').on('click', function(e) {
                e.preventDefault();
                const pickupInput = $('input[name="rdPickupPointReturn"]:checked');
                const parentDiv = pickupInput.closest('.point-item');
                const transferArriveAddressTextArea = parentDiv.find(`#transferAddressReturn-${parentDiv.data('id')}`);
                if (transferArriveAddressTextArea.length > 0 && transferArriveAddressTextArea.val() == "") {
                    $(`#changeAddressPointReturn-${parentDiv.data('id')}`).offcanvas('show');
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
                $('#totalFateAll').attr('data-ticket-fare-outbound', (ticketFareOutBound + surchargeTotal));
                const totalFare = ticketFareOutBound + surchargeTotal + totalFareReturn;
                if (surchargeTotal > 0) {
                    $('#totalSurPickupReturn').closest('.return-surcharge').removeClass('d-none');
                    $('#totalSurPickupReturn').text(formatCurrency(surchargeTotal));
                } else {
                    $('#totalSurPickupReturn').closest('.return-surcharge').addClass('d-none');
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
                if(parseInt(surcharge) > 0) {
                    $('.return .surcharge-pickup').removeClass('d-none').addClass('d-block');
                    $('.return .surcharge-pickup').text(surchargeType == 1 ? 'Nhà xe phụ thu' : 'VXR phụ thu');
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
                const transferArriveAddressTextArea = parentDiv.find(`#transferArriveAddressReturn-${parentDiv.data('id')}`);
                if (transferArriveAddressTextArea.length > 0 && transferArriveAddressTextArea.val() == "") {
                    $(`#changeAddressArrivePointReturn-${parentDiv.data('id')}`).offcanvas('show');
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
                const totalFareReturn = parseInt($('#totalFateAll').data('total-fare-return') ?? 0);
                const ticketFareOutBound = parseInt($('#totalFateAll').data('ticket-fare-outbound'));
                $('#totalFateAll').attr('data-ticket-fare-outbound', (ticketFareOutBound + surchargeTotal));
                const totalFare = ticketFareOutBound + surchargeTotal + totalFareReturn;
                console.log(totalFare, surchargeTotal);

                if (surchargeTotal > 0) {
                    $('#totalSurPickupReturn').closest('.return-surcharge').removeClass('d-none');
                    $('#totalSurPickupReturn').text(formatCurrency(surchargeTotal));
                } else {
                    $('#totalSurPickupReturn').closest('.return-surcharge').addClass('d-none');
                }
                $('#totalFateAll').text(formatCurrency(totalFare));
                $('#totalFateAllOutbound').text(formatCurrency(totalFare));

                // Set giá tiền ở form post
                $('input[name="return_surcharge_drop"]').val(surchargeTotal);
                $('input[name="return_surcharge_type_drop"]').val(surchargeType);

                if ($('input[name="return_drop_off_info"]').length > 0) {
                    $('input[name="return_drop_off_info"]').val(selectedValue);
                    $('input[name="return_drop_off_point_id"]').val(name);
                } else {
                    var addressParts = address.split(',');
                    $('input[name="return_drop_off_transfer_info"]').val(addressParts[0]);
                    $('input[name="return_arrive_transfer_id"]').val(selectedValue);
                }
                $('.return .time-drop').text(readTime);
                $('.return .note-drop').hide();
                if(parseInt(surcharge) > 0) {
                    $('.return .surcharge-drop').removeClass('d-none').addClass('d-block');
                    $('.return .surcharge-drop').text(surchargeType == 1 ? 'Nhà xe phụ thu' : 'VXR phụ thu');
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
                $(this).closest('.address-points').find('input[name="rdPickupPointReturn"]').prop('checked', false)
                $(this).find('input[name="rdPickupPointReturn"]').prop('checked', true);
                console.log("Address Return:", $(this));
            });

            $('.return .address-points.dropoff-points').on('click', '.point-item', function() {
                $(this).closest('.address-points').find('.point-item').removeClass('active');
                $(this).addClass('active');
                $(this).closest('.address-points').find('input[name="rdDropPointReturn"]').prop('checked', false)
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
                    addressInput.siblings('.text-danger').text("Vui lòng nhập địa chỉ trung chuyển.");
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
                    addressInput.siblings('.text-danger').text("Vui lòng nhập địa chỉ trung chuyển.");
                    return;
                }
            });
        });
    </script>
@endpush
