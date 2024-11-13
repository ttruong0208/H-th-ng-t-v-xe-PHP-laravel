@extends('layouts.app')
@section('title', 'Xác nhận thông tin đặt vé')
@section('styles')
    <link rel="stylesheet" href="{{ asset('css/trip-info.css') }}">
@endsection
@section('content')
    <div class="content">
        <div class="container  mx-auto flex-column flex gap-3" style="padding: 20px 0px;">
            <!-- Back button and image -->
            <div class="d-flex align-items-center mb-3">
                <img src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/chevron_left_gray.svg" alt="">
                <a href="{{ URL::previous() }}" class="fw-medium mb-0 text-decoration-none  " style="font-size: 14px;">Quay
                    lại</a>
            </div>
            <div class="main-content d-flex gap-3">
                <!-- Left section -->
                <div class="d-flex flex-column p-4 left-top border bg-white card-border-radius">
                    <div class="left-section">
                        <form action="{{ route('booking.train.store') }}" method="POST" accept-charset="UTF-8"
                            id="bookingForm">
                            <!-- Đăng nhập -->
                            <h1 class="fw-bold fs-5 mb-3">Thông tin người đi</h1>
                            <ul class="list-group" id="list-user-form">
                                @php
                                    $i = 0;
                                    $custommerType=[];
                                @endphp

                                @foreach ($seatList as $seatId => $seat)
                                   @if($seat['custommerType'] == "CHD")
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-3 py-2 border-0 rounded-3 shadow-sm mb-2"
                                            style="cursor: pointer;" onclick="toggleCollapse(this, '#collapseItem-{{$seatId}}')">
                                            <span class="fw-bold">{{ nameTrainSeat($seat['type']) }}</span>
                                            <i class="fa-solid fa-chevron-up"></i>
                                        </li>
                                        <div class="collapse show" id="collapseItem-{{$seatId}}" data-fullCode="{{ $seat['fullCode'] }}">
                                            <div class="card card-body border-0 p-3 my-3 shadow-sm">
                                                <div class="form-input mb-3">
                                                    <label for="name-{{ $seatId }}" class="form-label">Tên người đi <span class="text-danger">*</span></label>
                                                    <input class="form-control" type="text" id="name-{{ $seatId }}"
                                                        name="passengers[{{ $i }}][name]" placeholder="Nhập tên người đi" required>
                                                        <div class="error-message text-danger"></div>
                                                </div>
                                                <div class="form-input mb-3">
                                                    <label for="identification-{{ $seatId }}" class="form-label">Nhập tuổi<span class="text-danger">*</span></label>
                                                    <input class="form-control" type="date" id="identification-{{ $seatId }}"
                                                        name="passengers[{{ $i }}][age]" placeholder="Nhập Tuổi" required>
                                                        <div class="error-message text-danger"></div>
                                                </div>
                                                <div class="form-input mb-3">
                                                    <label for="seat-{{ $seatId }}" class="form-label">Vị trí ghế ngồi <span class="text-danger">*</span></label>
                                                    <select class="form-select" id="seat-{{ $seatId }}" name="passengers[{{ $i }}][seat]">
                                                        @foreach ($seatList as $key => $seatOption)
                                                        <option value="{{ $key }}"
                                                                {{ $key == $seatId ? 'selected' : '' }}>
                                                                (Ghế {{ $key }} - Toa {{ $seatOption['carriageNumber'] }})
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                    <div class="error-message text-danger"></div>
                                                </div>
                                            </div>
                                        </div>
                                        @php
                                            $custommerType[] = 'CHD';
                                        @endphp
                                        @elseif($seat['custommerType'] =='ADT')
                                        <li class="list-group-item d-flex justify-content-between align-items-center px-3 py-2 border-0 rounded-3 shadow-sm mb-2"
                                        style="cursor: pointer;" onclick="toggleCollapse(this, '#collapseItem-{{$seatId}}')">
                                        <span class="fw-bold">{{ nameTrainSeat($seat['type']) }}</span>
                                        <i class="fa-solid fa-chevron-up"></i>
                                    </li>
                                    <div class="collapse show" id="collapseItem-{{$seatId}}" data-fullCode="{{ $seat['fullCode'] }}">
                                        <div class="card card-body border-0 p-3 my-3 shadow-sm">
                                            <div class="form-input mb-3">
                                                <label for="name-{{ $seatId }}" class="form-label">Tên người đi <span class="text-danger">*</span></label>
                                                <input class="form-control" type="text" id="name-{{ $seatId }}"
                                                       name="passengers[{{ $i }}][name]" placeholder="Nhập tên người đi" required>
                                                       <div class="error-message text-danger"></div>
                                            </div>
                                            <div class="form-input mb-3">
                                                <label for="identification-{{ $seatId }}" class="form-label">CMND/CCCD <span class="text-danger">*</span></label>
                                                <input class="form-control" type="text" id="identification-{{ $seatId }}"
                                                       name="passengers[{{ $i }}][identification]" placeholder="Nhập CMND/CCCD" required>
                                                       <div class="error-message text-danger"></div>
                                            </div>
                                            <div class="form-input mb-3">
                                                <label for="seat-{{ $seatId }}" class="form-label">Vị trí ghế ngồi <span class="text-danger">*</span></label>
                                                <select class="form-select" id="seat-{{ $seatId }}" name="passengers[{{ $i }}][seat]">
                                                    @foreach ($seatList as $key => $seatOption)
                                                        <option value="{{ $key }}"
                                                            {{ $key == $seatId ? 'selected' : '' }}>
                                                            (Ghế {{ $key }} - Toa {{ $seatOption['carriageNumber'] }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <div class="error-message text-danger"></div>
                                            </div>
                                        </div>
                                    </div>
                                    @php
                                    $custommerType[] = 'ADT';
                                    @endphp
                                   @endif
                                    @php
                                        $i++;
                                    @endphp
                                    <hr>
                                @endforeach
                            </ul>
                            <h1 class="fw-bold fs-5 mt-4">Thông tin liên hệ</h1>
                            <input name="_token" type="hidden" value="{{ csrf_token() }}" />
                            <!-- Data form booking -->
                            <input type="hidden" name="trip_code" value="{{ $tripCode }}">
                            <input type="hidden" name="seats" value={{ json_encode($seatList) }}>
                            <input type="hidden" name="booking_code" value={{ reset($seatList)['bookingCode'] }}>
                            <input type="hidden" name="price"
                                value="{{ array_sum(array_column($seatList, 'fareSeat')) }}">
                            <input type="hidden" name="physical_train_id" value="{{ $physical_train_id }}">
                            <input type="hidden" name="train_id" value="{{ $train_id }}">
                            <input type="hidden" name="pickup_date" value="{{ $pickup_date }}">
                            <input type="hidden" name="name" value="{{ $name }}">
                            <input type="hidden" name="data" value="{{ json_encode(['seatMaps' => $seatMaps, 'carriages' => $carriages, 'segments' => $segments]) }}">
                            <!-- end set data booking for form -->

                            <div class="form-input mb-3">
                                <label for="name">Tên người đặt <span class="text-danger">*</span></label>
                                <input class="form-control" type="text" id="name" name="customer_name"
                                    placeholder="Nhập tên người đặt" required>
                                <div class="error-message text-danger"></div>
                            </div>

                            <div class="form-input mb-3">
                                <label for="phone">Số điện thoại <span class="text-danger">*</span></label>
                                <input class="form-control" type="text" id="phone" name="customer_phone"
                                    placeholder="Nhập số điện thoại" required>
                                <div class="error-message text-danger"></div>
                            </div>

                            <div class="form-input mb-3">
                                <label for="email">Email để nhận thông tin đặt chỗ <span
                                        class="text-danger">*</span></label>
                                <input class="form-control" type="email" id="email" name="customer_email"
                                    placeholder="Nhập email để nhận thông tin" required>
                                <div class="error-message text-danger"></div>
                            </div>

                            <div class="d-flex align-items-center p-2 rounded-2"
                                style="border-radius: 5px; border: 1px solid #28a745; background-color: #e9f7ec;">
                                <i class="fa-solid fa-user-shield text-success m-2 p-1"></i>
                                <p class="mb-0">Bạn cần nhập số điện thoại và email chính xác để gửi thông tin đơn hàng
                                    và liên hệ khi cần thiết.</p>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- Right section -->
                <div class="right-section d-flex flex-column p-0 card-border-radius">
                    {{-- <!-- Dữ liệu mẫu cho phần @include --> --}}
                    @include('payment._trip_info_train')
                </div>
            </div>

            <div class="border-top bg-white position-fixed bottom-0 start-50 translate-middle-x w-100"
                style="z-index: 999;">
                <div class="container note d-flex py-4 mx-auto">
                    <div class="d-flex flex-column gap-3 w-100">
                        <div class="note d-flex gap-3 w-100 text-center justify-content-center">
                            <button type="submit" id="submitButton" class="btn fw-bold rounded-3 w-100"
                                style="color: rgb(44, 44, 44); background: rgb(255, 211, 51); border-color: rgb(255, 211, 51); height: 48px; line-height: 24px; white-space: nowrap;">
                                (<span class="text-danger" id="time_train_left">10:00</span>)
                                <span>Thanh toán</span>
                            </button>
                        </div>

                        <div class="flex-fill text-dark lh-base text-center">
                            Bằng việc tiếp tục, bạn đồng ý với
                            <a href="#" class="fw-bold mb-0 text-decoration-underline lh-sm text-primary"
                                target="_blank">
                                Chính sách bảo mật thanh toán
                            </a>
                            và
                            <a href="#" class="fw-bold mb-0 text-decoration-underline lh-sm text-primary"
                                target="_blank">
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
    <script>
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

            const setupOffcanvasOrModal = (triggerId, targetId, isModal = false) => {
                document.querySelectorAll(`#${triggerId}`).forEach(element => {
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

            $.validator.addMethod("validateBirthYear", function(value) {
                let currentYear = new Date().getFullYear();
                let birthYear = parseInt(value.trim(), 10);

                if (isNaN(birthYear) || birthYear >= currentYear || birthYear <= 1900) {
                    return false;
                }
                return true;
            }, "Năm sinh không hợp lệ. Vui lòng nhập năm quá khứ và không phải là năm hiện tại hoặc tương lai.");

            var passengerCount = {!!json_encode($custommerType)!!};
            var mess = {};
            var messages = {};

            passengerCount.forEach(function (custommerType, i) {
                mess['passengers[' + i + '][seat]'] = { required: true };
                if (custommerType == "CHD") {
                    mess['passengers[' + i + '][name]'] = { required: true, validateWords: true };
                    mess['passengers[' + i + '][age]'] = { required: true, validateBirthYear: true };
                } else if (custommerType == "ADT") {
                    mess['passengers[' + i + '][name]'] = { required: true, validateWords: true };
                    mess['passengers[' + i + '][identification]'] = { required: true, digits: true, minlength: 9, maxlength: 12 };
                }
            });

            passengerCount.forEach(function (custommerType, i) {
                messages['passengers[' + i + '][seat]'] = { required: "Vui lòng chọn vị trí ghế ngồi." };
                if (custommerType == "CHD") {
                    messages['passengers[' + i + '][name]'] = {
                        required: "Vui lòng nhập tên người đi.",
                        minlength: "Tên người đi phải có ít nhất 2 ký tự.",
                        validateWords: "Tên phải có ít nhất 2 từ.",
                    };
                    messages['passengers[' + i + '][identification]'] = { required: "Không cần nhập CMND/CCCD cho trẻ em." };
                    messages['passengers[' + i + '][age]'] = {
                        required: "Vui lòng nhập ngày sinh.",
                        validateBirthYear: "Năm sinh không hợp lệ. Vui lòng nhập năm quá khứ và không phải là năm hiện tại hoặc tương lai."
                    };
                } else if (custommerType == "ADT") {
                    messages['passengers[' + i + '][name]'] = {
                        required: "Vui lòng nhập tên người đi.",
                        validateWords: "Tên phải có ít nhất 2 từ.",
                        minlength: "Tên người đi phải có ít nhất 2 ký tự.",
                    };
                    messages['passengers[' + i + '][identification]'] = {
                        required: "Vui lòng nhập CMND/CCCD.",
                        digits: "CMND/CCCD chỉ được chứa các chữ số.",
                        minlength: "CMND/CCCD phải có ít nhất 9 chữ số.",
                        maxlength: "CMND/CCCD không được vượt quá 12 chữ số."
                    };
                    messages['passengers[' + i + '][seat]'] = { required: "Vui lòng chọn ghế" };
                }
            });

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
                    customer_email: {
                        required: "Vui lòng nhập email.",
                        email: "Vui lòng nhập một địa chỉ email hợp lệ."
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
                                let passengerIndex = field.name.match(/\d+/)[
                                    0]; // Lấy index của hành khách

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
            $('#submitButton').on('click', function() {
                if ($('#bookingForm').valid()) {
                    $('#bookingForm').submit();
                } else {
                    console.log("Form không hợp lệ"); // Ghi thông báo ra console nếu không hợp lệ
                }
            });

            // count down
            const countdownDuration = 10 * 60 * 1000; // 10 phút (tính bằng milliseconds)
            let endTime = localStorage.getItem("countdownEndTimeTrain") || (Date.now() + countdownDuration);
            localStorage.setItem("countdownEndTimeTrain", endTime);

            function updateCountdown() {
                let timeLeft = endTime - Date.now();
                if (timeLeft <= 0) {
                    $('#time_train_left').text("Đã hết thời gian!");
                    localStorage.removeItem("countdownEndTimeTrain");
                    clearInterval(interval);
                    window.location.href = "/";
                } else {
                    let minutes = Math.floor(timeLeft / 60000);
                    let seconds = Math.floor((timeLeft % 60000) / 1000);
                    seconds = seconds < 10 ? '0' + seconds : seconds;
                    $('#time_train_left').text(`${minutes}:${seconds}`);
                }
            }

            var interval = setInterval(updateCountdown, 1000);
            updateCountdown();
        });
    </script>
@endpush
