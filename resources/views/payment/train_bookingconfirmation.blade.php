@extends('layouts.app')
@section('title', 'Xác nhận thông tin đặt vé')
@section('styles')
    <link rel="stylesheet" href="{{ asset('css/trip-info.css') }}">
    <style>
        .navigation-button-custom {
            border: 0;
            border-radius: 5px;
            background-color: #f9f9f9;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .navigation-button-custom-active {
            color: #fff;
        }

        .coupon-container-train {
            display: flex;
            scroll-behavior: smooth;
            overflow: auto;
            padding-bottom: 10px;

        }

        .coupon-container-train .locomotive {
            width: 90px;
            height: 92px;
            min-width: 94px;
            background-color: #c8c8c9;
            padding: 10px;
            border-radius: 50px 0px 5px 0px;
            margin-right: 5px;
        }

        .locomotive .boxTrain {
            width: 50px;
            height: 40px;
            background-color: white;
            border-radius: 50px 0px 5px 0px;
        }

        .locomotive .textTrain {
            color: white;
        }

        .coupon-container-train .wrap-coupon-train input {
            display: none;
        }

        .wrap-coupon-train.active {
            border: 2px solid #0056b3;
            border-radius: 8px;
        }

        .wrap-coupon-train .carriage-train {
            -webkit-box-align: stretch;
            align-items: stretch;
            border: 1px solid rgb(224, 224, 224);
            border-radius: 8px;
            background-color: white;
            position: relative;
            width: 272px;
            cursor: pointer;
        }

        .wrap-coupon-train .border-coupon-train {
            height: 92px;
            width: 100%;
            display: flex;
            flex-direction: row;
            -webkit-box-align: center;
            align-items: center;
            gap: 4px;
        }

        .border-coupon-train .flex-coupon-train {
            display: flex;
            gap: 12px;
            width: 100%;
            min-width: 0px;
        }

        .flex-coupon-train .count {
            width: 80px;
            height: 92px;
            position: relative;
            background-color: #c8c8c9;
            align-content: center;
            color: white;
            border-radius: 5px;

        }

        .flex-coupon-train .text-coupon-train {
            display: flex;
            justify-content: center;
            flex-direction: column;
            align-items: center;
        }

        .text-coupon-train .coupon-exp-train {
            font-weight: 700;
            font-size: 12px;
            line-height: 12px;
            margin-bottom: 0px;
            color: rgb(47, 128, 237);
            text-transform: uppercase;
        }

        .text-coupon-train .text-coupon-train {
            font-size: 12px;
            line-height: 20px;
            letter-spacing: 0px;
            margin-bottom: 0px;
            color: rgb(20, 20, 20) !important;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 1;
            line-clamp: 1;
            font-size: 12px;
            line-height: 20px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .wrap-coach-train span {
            font-size: 16px;
        }

        .wrap-coach-train {
            padding: 20px;
            gap: 20px;
            display: flex;
            text-align: center;
            overflow: auto;
            width: 500px;
        }

        .wrap-coach-train .coach-train {
            padding: 20px 8px 12px;
            background: rgb(242, 242, 242);
            border-radius: 25px 25px 5px 5px;
        }

        .wrap-coach-train .train-hl {
            height: 32px;
            width: 40px;
        }
    </style>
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
                            <div class="d-flex justify-content-between align-items-center border border-secondary rounded mb-3"
                                style="padding: 12px 12px 12px 16px">
                                <p class="fw-medium mb-0 text-dark">Đăng nhập để tự điền thông tin và nhận điểm khi đặt vé
                                </p>
                                <button class="btn btn-dark" type="button" style="width: 120px" data-bs-toggle="modal"
                                    data-bs-target="#authModal">Đăng nhập</button>
                            </div>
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
                                                            <option value="{{ $key }}" {{ $key == $seatId ? 'selected' : '' }}>
                                                                {{ $key }}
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
                                                        <option value="{{ $key }}" {{ $key == $seatId ? 'selected' : '' }}>
                                                            {{ $key }}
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
                            <input type="hidden" name="price"
                                value="{{ array_sum(array_column($seatList, 'fareSeat')) }}">
                            <input type="hidden" name="physical_train_id" value="{{ $physical_train_id }}">
                            <input type="hidden" name="train_id" value="{{ $train_id }}">
                            <input type="hidden" name="name" value="{{ $name }}">
                            <input type="hidden" name="data"
                                value="{{ json_encode(array_merge($seatMaps, $carriages, $segments)) }}">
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
                    form.submit();
                }
            });
            $('#submitButton').on('click', function() {
                if ($('#bookingForm').valid()) {
                    $('#bookingForm').submit();
                } else {
                    console.log("Form không hợp lệ"); // Ghi thông báo ra console nếu không hợp lệ
                }
            });
        });
    </script>
@endpush
