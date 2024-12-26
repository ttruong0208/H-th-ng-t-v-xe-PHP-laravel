@extends('layouts.app')
@section('title', 'Xác nhận thông tin đặt vé')
@section('styles')
    <link href="{{ asset_ver('css/trip-info.css') }}" rel="stylesheet">
    <link href="{{ asset_ver('template/admin/assets/css/flatpickr.min.css') }}" rel="stylesheet">

@endsection
@section('content')
    <div class="content">
        <div class="container  mx-auto flex-column flex gap-3" style="padding: 20px 0px;">
            <!-- Back button and image -->
            <div class="d-flex align-items-center mb-3">
                <img alt="" src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/chevron_left_gray.svg">
                <a class="fw-medium mb-0 text-decoration-none  " id="btn_back" style="font-size: 14px;">Quay lại</a>
            </div>
            <div class="main-content d-flex gap-3 main-content-thanhtoan">
                <!-- Left section -->
                <div class="d-flex flex-column p-4 left-top border bg-white card-border-radius">
                    <div class="left-section">
                        <input name="pickup_year" type="hidden" value="{{ formatDateTime($segments['pickup_date'], 'Y/m/d') }}">
                        <form accept-charset="UTF-8" action="{{ route('booking.train.store') }}" id="bookingForm" method="POST">
                            <!-- Thông tin người đi -->
                            <h1 class="fw-bold fs-5 mb-3">Thông tin người đi</h1>
                            <ul class="list-group" id="list-user-form">
                                @php
                                    $i = 0;
                                    $custommerType = [];
                                @endphp

                                @foreach ($seatList as $seatId => $seat)
                                    @php
                                        $type = $seat['type']; // Get seat type passenger
                                        $typeParts = explode('-', $type);
                                        $lastPart = end($typeParts);
                                    @endphp
                                    <!-- Ghế khách -->
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-3 py-2 border-0 rounded-3 shadow-sm mb-2"
                                        onclick="toggleCollapse(this, '#collapseItem-{{ $seatId }}')" style="cursor: pointer;">

                                        <span class="fw-bold"> {{ getTypePassengerStr($seat['custommerType'], $custommerType) }} ({{ $lastPart }})</span>
                                        <i class="fa-solid fa-chevron-up"></i>
                                    </li>

                                    <div class="collapse show" data-fullCode="{{ $seat['fullCode'] }}" id="collapseItem-{{ $seatId }}">
                                        <div class="card card-body border-0 p-3 my-3 shadow-sm">
                                            <!-- Type person -->
                                            <input name="passengers[{{ $i }}][person_type]" type="hidden" value="{{ $typeParts[0] }}">
                                            <!-- Tên người đi -->
                                            <div class="row g-3 mb-3">
                                                <div class="form-input col-md-8">
                                                    <label class="form-label" for="name-{{ $seatId }}">Tên người đi <span class="text-danger">*</span></label>
                                                    <input class="form-control" id="name-{{ $seatId }}" name="passengers[{{ $i }}][name]"
                                                        placeholder="Nhập tên người đi" type="text">
                                                    <div class="error-message text-danger"></div>
                                                </div>
                                                <div class="form-input col-md-4">
                                                    <label class="form-label" for="gender-{{ $seatId }}">Giới tính <span class="text-danger">*</span></label>
                                                    <select class="form-select" id="gender-{{ $seatId }}" name="passengers[{{ $i }}][gender]">
                                                        <option selected value="0">Nam</option>
                                                        <option value="1">Nữ</option>
                                                        <option value="2">Khác</option>
                                                    </select>
                                                    <div class="error-message text-danger"></div>
                                                </div>
                                            </div>
                                            {{-- Birth day  --}}
                                            <div class="form-input mb-3">
                                                <label class="form-label" for="birthday-{{ $seatId }}">Ngày sinh <span class="text-danger">*</span></label>
                                                <input class="form-control date-input" id="birthday-{{ $seatId }}" name="passengers[{{ $i }}][birthday]"
                                                    placeholder="Nhập ngày sinh" required type="text" value="">
                                                <div class="error-message text-danger"></div>
                                            </div>
                                            {{-- CCCD/CMND --}}
                                            <div class="form-input mb-3">
                                                <label class="form-label" for="identification-{{ $seatId }}">CMND/CCCD <span
                                                        class="text-danger">{{ $seat['custommerType'] != 'CHD' ? '*' : '' }}</span></label>
                                                <input {{ $seat['custommerType'] != 'CHD' ? 'required' : '' }} class="form-control" id="identification-{{ $seatId }}"
                                                    name="passengers[{{ $i }}][identification]" placeholder="Nhập CMND/CCCD" value="" type="text">
                                                <div class="error-message text-danger"></div>
                                            </div>
                                            <!-- Vị trí ghế ngồi -->
                                            <div class="form-input mb-3">
                                                <label class="form-label" for="seat-{{ $seatId }}">Vị trí ghế ngồi
                                                    <span class="text-danger">*</span></label>
                                                <select class="form-select seat-select" id="seat-{{ $seatId }}" name="passengers[{{ $i }}][seat]">
                                                    @foreach ($seatList as $key => $seatOption)
                                                        <option {{ $key == $seatId ? 'selected' : '' }} value="{{ $key }}">
                                                            (Ghế {{ $seatOption['seatCode'] }} - Toa {{ $seatOption['carriageNumber'] }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <div class="error-message text-danger"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    @php
                                        $i++;
                                    @endphp
                                @endforeach
                            </ul>

                            <!-- Thông tin liên hệ -->
                            <h1 class="fw-bold fs-5 mt-4">Thông tin liên hệ</h1>
                            <input name="_token" type="hidden" value="{{ csrf_token() }}" />
                            <input name="trip_code" type="hidden" value="{{ $tripCode }}">
                            <input name="seats" type="hidden" value="{{ json_encode($seatList) }}">
                            <input name="booking_code" type="hidden" value="{{ reset($seatList)['bookingCode'] }}">
                            <input name="price" type="hidden" value="{{ array_sum(array_column($seatList, 'discountFare')) }}">
                            <input name="physical_train_id" type="hidden" value="{{ $physical_train_id }}">
                            <input name="train_id" type="hidden" value="{{ $train_id }}">
                            <input name="pickup_date" type="hidden" value="{{ $pickup_date }}">
                            <input name="name" type="hidden" value="{{ $name }}">
                            <input name="ticket_ids" type="hidden" value="{{ $ticketIds }}">
                            <input name="data" type="hidden" value="{{ json_encode(['seatMaps' => $seatMaps, 'carriages' => $carriages, 'segments' => $segments]) }}">

                            <!-- Tên người đặt & giới tính -->
                            <div class="row g-3 mb-3">
                                <div class="form-input col-md-8">
                                    <label class="form-label" for="name">Tên người đặt <span class="text-danger">*</span></label>
                                    <input class="form-control" id="name" name="customer_name" placeholder="Nhập tên người đặt" required type="text">
                                    <div class="error-message text-danger"></div>
                                </div>
                                <div class="form-input col-md-4">
                                    <label class="form-label" for="passengers_gender">Giới tính <span class="text-danger">*</span></label>
                                    <select class="form-select" id="passengers_gender" name="passengers_gender">
                                        <option selected value="0">Nam</option>
                                        <option value="1">Nữ</option>
                                        <option value="2">Khác</option>
                                    </select>
                                    <div class="error-message text-danger"></div>
                                </div>
                            </div>
                            {{-- CCCD/CMND --}}
                            <div class="form-input mb-3">
                                <label class="form-label" for="identification">CMND/CCCD <span class="text-danger">*</span></label>
                                <input class="form-control" id="identification" name="customer_identification" placeholder="Nhập CMND/CCCD" required type="text">
                                <div class="error-message text-danger"></div>
                            </div>

                            <!-- Số điện thoại -->
                            <div class="form-input mb-3">
                                <label for="phone">Số điện thoại <span class="text-danger">*</span></label>
                                <input class="form-control" id="phone" name="customer_phone" placeholder="Nhập số điện thoại" required required type="text">
                                <div class="error-message text-danger"></div>
                            </div>

                            <!-- Email -->
                            <div class="form-input mb-3">
                                <label for="email">Email để nhận thông tin đặt chỗ <span class="text-danger">*</span></label>
                                <input class="form-control" id="email" name="customer_email" placeholder="Nhập email để nhận thông tin" required required type="email">
                                <div class="error-message text-danger"></div>
                            </div>

                            <!-- Lưu ý thông tin liên hệ -->
                            <div class="d-flex align-items-center p-2 rounded-2" style="border-radius: 5px; border: 1px solid #28a745; background-color: #e9f7ec;">
                                <i class="fa-solid fa-user-shield text-success m-2 p-1"></i>
                                <p class="mb-0">Bạn cần nhập số điện thoại và email chính xác để gửi thông tin đơn hàng
                                    và liên hệ khi cần thiết.</p>
                            </div>
                        </form>

                    </div>
                </div>
                <!-- Right section -->
                <div class="right-section d-flex flex-column p-0 card-border-radius right-section-thanhtoan-tau">
                    {{-- <!-- Dữ liệu mẫu cho phần @include --> --}}
                    @include('payment._trip_info_train')
                </div>
            </div>

            <div class="border-top bg-white position-fixed bottom-0 start-50 translate-middle-x w-100" style="z-index: 999;">
                <div class="container note d-flex py-4 mx-auto">
                    <div class="d-flex flex-column gap-3 w-100">
                        <div class="note d-flex gap-3 w-100 text-center justify-content-center">
                            <button class="btn fw-bold rounded-3 w-100" id="submitButton"
                                style="color: #fff; background: #f37539; border-color: #f37539; height: 48px; line-height: 24px; white-space: nowrap;" type="submit">
                                (<span class="text-danger" id="time_train_left">10:00</span>)
                                <span>Thanh toán</span>
                            </button>
                        </div>

                        <div class="flex-fill text-dark lh-base text-center">
                            Bằng việc tiếp tục, bạn đồng ý với
                            <a class="fw-bold mb-0 text-decoration-underline lh-sm text-primary" href="#" target="_blank">
                                Chính sách bảo mật thanh toán
                            </a>
                            và
                            <a class="fw-bold mb-0 text-decoration-underline lh-sm text-primary" href="#" target="_blank">
                                Quy chế
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            @include('payment._trip_info_train_draw')
        </div>
    </div>
@endsection
@push('page-scripts')
    <script src="{{ asset('template/admin/assets/js/flatpickr.js') }}"></script>

    <script>
        flatpickr(".date-input", {
            dateFormat: "d/m/Y",
        });

        function toggleCollapse(element, targetId) {
            const target = document.querySelector(targetId);
            const icon = element.querySelector('i');

            if (target.classList.contains('show')) {
                target.classList.remove('show');
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
            } else {
                target.classList.add('show');
                icon.classList.remove('fa-chevron-down');
                icon.classList.add('fa-chevron-up');
            }
        }

        $('#totalAmount').on('click', function(e) {
            e.preventDefault();
            console.log(e);
            $('#showTotalAmount').toggleClass('d-none');
        });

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
            toggleVisibility('totalAmountModal', 'showTotalAmountModal');

            const setupOffcanvasOrModal = (triggerId, targetId, isModal = false) => {
                document.querySelectorAll(`#${triggerId}`).forEach(element => {
                    element.addEventListener('click', event => {
                        event.preventDefault();

                        if (isModal) {
                            const modal = new bootstrap.Modal(document.getElementById(targetId));
                            modal.show();
                        } else {
                            const offcanvas = new bootstrap.Offcanvas(document.getElementById(targetId));
                            offcanvas.show();
                        }

                        const changeRight = document.getElementById('changeRight');
                        if (changeRight) {
                            changeRight.classList.add('show');
                            changeRight.style.visibility = 'visible';
                        }
                    });
                });
            };

            setupOffcanvasOrModal('sortedBy', 'sortedByShow');
            setupOffcanvasOrModal('changeLocation', 'changeLocationShow');
            setupOffcanvasOrModal('reportUs', 'reportUsShow');
            setupOffcanvasOrModal('viewLocation', 'viewLocationShow', true);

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

        $(document).ready(function() {
            $.validator.addMethod("validateWords", function(value) {
                return value.trim().split(/\s+/).length >= 2;
            }, "Tên phải có ít nhất 2 từ.");

            // Kiểm tra năm sinh chung
            $.validator.addMethod("validateBirthYear", function(value) {
                const currentDate = $('input[name=pickup_year]').val() ?? new Date();
                const parts = value.split('/');
                if (parts.length !== 3) return false; // Không đúng định dạng
                const birthDate = new Date(parts[2], parts[1] - 1, parts[0]); // Tạo đối tượng Date từ input
                if (isNaN(birthDate) || birthDate >= currentDate || birthDate.getFullYear() <= 1900) {
                    return false;
                }
                return true;
            }, "Năm sinh không hợp lệ. Vui lòng nhập đúng năm.");


            // Kiểm tra năm sinh trẻ em (< 10 tuổi)
            $.validator.addMethod("validateBirthYearChildren", function(value) {
                const currentDate = $('input[name=pickup_year]').val() ?? new Date();
                const parts = value.split('/');
                if (parts.length !== 3) return false; // Không đúng định dạng
                const birthDate = new Date(parts[2], parts[1] - 1, parts[0]); // Tạo đối tượng Date từ input
                const age = Math.floor((currentDate - birthDate) / (365.25 * 24 * 60 * 60 * 1000)); // Tính tuổi chính xác
                if (isNaN(birthDate) || age >= 10 || birthDate >= currentDate) {
                    return false;
                }
                return true;
            }, "Năm sinh không hợp lệ. Trẻ em phải nhỏ hơn 10 tuổi.");

            // Kiểm tra năm sinh người lớn (10 - 59 tuổi)
            $.validator.addMethod("validateBirthYearAdult", function(value) {
                const currentDate = new Date($('input[name=pickup_year]').val()) ?? new Date();
                const parts = value.split('/');
                if (parts.length !== 3) return false; // Không đúng định dạng
                const birthDate = new Date(parts[2], parts[1] - 1, parts[0]); // Tạo đối tượng Date từ input
                const age = Math.floor((currentDate - birthDate) / (365.25 * 24 * 60 * 60 * 1000)); // Tính tuổi chính xác
                if (isNaN(birthDate) || age < 10 || age > 59) {
                    return false;
                }
                return true;
            }, "Năm sinh không hợp lệ. Người lớn phải từ 10 đến 59 tuổi.");

            // Kiểm tra năm sinh người già (>= 60 tuổi)
            $.validator.addMethod("validateBirthYearSenior", function(value) {
                const currentDate = $('input[name=pickup_year]').val() ?? new Date();
                const parts = value.split('/');
                if (parts.length !== 3) return false; // Không đúng định dạng
                const birthDate = new Date(parts[2], parts[1] - 1, parts[0]); // Tạo đối tượng Date từ input
                const age = Math.floor((currentDate - birthDate) / (365.25 * 24 * 60 * 60 * 1000)); // Tính tuổi chính xác
                if (isNaN(birthDate) || age < 60 || birthDate >= currentDate) {
                    return false;
                }
                return true;
            }, "Năm sinh không hợp lệ. Người già phải từ 60 tuổi trở lên.");

            var passengerCount = {!! json_encode($custommerType) !!};
            var mess = {};
            var messages = {};

            passengerCount.forEach(function(custommerType, i) {
                mess['passengers[' + i + '][seat]'] = {
                    required: true
                };
                mess['passengers[' + i + '][gender]'] = {
                    required: true
                };
                mess['passengers[' + i + '][name]'] = {
                    required: true,
                    validateWords: true
                };
                if (custommerType == "CHD") {
                    mess['passengers[' + i + '][birthday]'] = {
                        required: true,
                        validateBirthYearChildren: true,
                    };
                } else if (custommerType == "ELD") {
                    mess['passengers[' + i + '][birthday]'] = {
                        required: true,
                        validateBirthYearSenior: true,
                    };
                    mess['passengers[' + i + '][identification]'] = {
                        required: true,
                        digits: true,
                        minlength: 9,
                        maxlength: 12
                    };
                } else if (custommerType == "ADT") {
                    mess['passengers[' + i + '][birthday]'] = {
                        required: true,
                        validateBirthYearAdult: true,
                    };
                    mess['passengers[' + i + '][identification]'] = {
                        required: true,
                        digits: true,
                        minlength: 9,
                        maxlength: 12
                    };

                } else {
                    mess['passengers[' + i + '][birthday]'] = {
                        required: true,
                        validateBirthYear: true
                    };
                    mess['passengers[' + i + '][identification]'] = {
                        required: true,
                        digits: true,
                        minlength: 9,
                        maxlength: 12
                    };
                }
            });

            passengerCount.forEach(function(custommerType, i) {
                messages['passengers[' + i + '][seat]'] = {
                    required: "Vui lòng chọn vị trí ghế ngồi."
                };
                messages['passengers[' + i + '][name]'] = {
                    required: "Vui lòng nhập tên người đi.",
                    minlength: "Tên người đi phải có ít nhất 2 ký tự.",
                    validateWords: "Tên phải có ít nhất 2 từ.",
                };
                messages['passengers[' + i + '][identification]'] = {
                    required: "Vui lòng nhập CMND/CCCD.",
                    digits: "CMND/CCCD chỉ được chứa các chữ số.",
                    minlength: "CMND/CCCD phải có ít nhất 9 chữ số.",
                    maxlength: "CMND/CCCD không được vượt quá 12 chữ số."
                };
                messages['passengers[' + i + '][birthday]'] = {
                    required: "Vui lòng nhập ngày sinh.",
                    validateBirthYear: "Năm sinh không hợp lệ. Vui lòng nhập lại đúng năm."
                };
            });

            $('#bookingForm').validate({
                rules: {
                    customer_name: {
                        validateWords: true,
                        required: true,
                        minlength: 2
                    },
                    customer_gender: {
                        required: true,
                    },
                    customer_phone: {
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 15
                    },
                    customer_identification: {
                        required: true,
                        digits: true,
                        minlength: 9,
                        maxlength: 12
                    },
                    customer_email: {
                        required: true,
                        email: true
                    },
                    ...mess
                },
                messages: {
                    customer_name: {
                        validateWords: "Tên phải có ít nhất 2 từ.",
                        required: "Vui lòng nhập tên người đi.",
                        minlength: "Tên phải có ít nhất 2 ký tự."
                    },
                    customer_phone: {
                        required: "Vui lòng nhập số điện thoại.",
                        digits: "Số điện thoại chỉ được chứa các chữ số.",
                        minlength: "Số điện thoại phải có ít nhất 10 ký tự.",
                        maxlength: "Số điện thoại không được vượt quá 15 ký tự."
                    },
                    customer_identification: {
                        required: "Vui lòng nhập CMND/CCCD.",
                        digits: "CMND/CCCD chỉ được chứa các chữ số.",
                        minlength: "CMND/CCCD phải có ít nhất 9 chữ số.",
                        maxlength: "CMND/CCCD không được vượt quá 12 chữ số."
                    },
                    customer_email: {
                        required: "Vui lòng nhập email.",
                        email: "Vui lòng nhập một địa chỉ email hợp lệ."
                    },
                    customer_CCCD: {
                        required: "Vui lòng nhập CMND/CCCD.",
                        digits: "CMND/CCCD chỉ được chứa các chữ số.",
                        minlength: "CMND/CCCD phải có ít nhất 9 chữ số.",
                        maxlength: "CMND/CCCD không được vượt quá 12 chữ số."
                    },
                    ...messages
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
                    let formData = $(form).serializeArray();
                    let seatsData = JSON.parse($('input[name="seats"]').val());
                    formData.forEach((field) => {
                        // Kiểm tra các trường 'passengers[i][seat]'
                        if (field.name.match(/^passengers\[\d+\]\[seat\]$/)) {
                            let seatKey = field.value; // Lấy giá trị ghế (key trong seatsData)

                            // Kiểm tra nếu seatKey tồn tại trong seatsData
                            if (seatsData.hasOwnProperty(seatKey)) {
                                let passengerIndex = field.name.match(/\d+/)[0]; // Lấy index của hành khách
                                // Thêm dữ liệu ghế vào formData cho hành khách này
                                $('<input>')
                                    .attr({
                                        type: 'hidden',
                                        name: `passengers[${passengerIndex}][train_ticket]`,
                                        value: JSON.stringify(seatsData[seatKey])
                                    })
                                    .appendTo(form);
                            }
                        }
                    });
                    form.submit();
                    // console.log(formData);
                }
            });

            $('#btn_back').on('click', function() {
                localStorage.removeItem("listSeatChoosed");
                window.history.back();
            })

            $('#submitButton').on('click', function() {
                if ($('#bookingForm').valid()) {
                    localStorage.removeItem("t_b_train");
                    $('#bookingForm').submit();
                } else {
                    console.log("Form không hợp lệ");
                }
            });
        });

        $(document).ready(function() {
            $('.seat-select').each(function() {
                $(this).data('previous', $(this).val());
            });

            $('.seat-select').on('change', function() {
                const $currentSelect = $(this); // Dropdown hiện tại
                const newSeatValue = $currentSelect.val(); // Ghế mới được chọn
                const previousSeatValue = $currentSelect.data('previous'); // Ghế trước đó của dropdown hiện tại

                // Cập nhật lại giá trị ghế trước đó cho dropdown hiện tại
                $currentSelect.data('previous', newSeatValue);

                // Lặp qua tất cả các dropdown khác
                $('.seat-select').not($currentSelect).each(function() {
                    const $otherSelect = $(this);

                    // Nếu dropdown khác đang có giá trị bằng newSeatValue
                    if ($otherSelect.val() === newSeatValue) {
                        $otherSelect.val(previousSeatValue);
                        $otherSelect.data('previous', previousSeatValue);
                    }
                });
            });
        });
    </script>
@endpush
