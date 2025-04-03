<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sbaygroup | @yield('title', 'Trang chủ')</title>
    <link href="{{ asset('images/1.png') }}" rel="shortcut icon" type="image/x-icon">
    <!-- Meta tag cho SEO -->
    <meta content="Sbay-Travel đưa bạn đi khắp mọi nơi" name="title">
    <meta content="Chúng tôi cam kết luôn cung cấp dịch vụ chăm sóc khách hàng tận tâm và chuyên nghiệp, sẵn sàng hỗ trợ bạn mọi lúc, mọi nơi, từ lúc bạn đặt vé cho đến khi chuyến đi kết thúc, đảm bảo bạn có một trải nghiệm tuyệt vời cùng Sbay-Travel." name="description">
    <meta content="sbaygroup, vexere, vietjetair, vietnam airline, bamboo airways , vé máy bay giá rẻ, vé xe giá rẻ, vé tàu giá rẻ, ve xe gia re, ve may bay gia re, ve tau gia re, sbaytravel , công ty sbay đà nẵng, công ty sbay, cong ty sbay " name="keywords">

    <!-- Meta tag cho chia sẻ mạng xã hội -->
    <meta content="Sbay-Travel đưa bạn đi khắp mọi nơi" property="og:title">
    <meta content="Chúng tôi cam kết luôn cung cấp dịch vụ chăm sóc khách hàng tận tâm và chuyên nghiệp, sẵn sàng hỗ trợ bạn mọi lúc, mọi nơi, từ lúc bạn đặt vé cho đến khi chuyến đi kết thúc, đảm bảo bạn có một trải nghiệm tuyệt vời cùng Sbay-Travel." property="og:description">
    <meta content="sbaygroup, vexere, vietjetair, vietnam airline, bamboo airways , vé máy bay giá rẻ, vé xe giá rẻ, vé tàu giá rẻ, ve xe gia re, ve may bay gia re, ve tau gia re, sbaytravel, công ty sbay đà nẵng, công ty sbay, cong ty sbay " property="og:keywords">
    <meta content="https://sbaygroup.com/" property="og:url">
    <meta content="https://sbaygroup.com/images/logosbaytravel.png" property="og:image">
    <meta content="website" property="og:type">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.css" />
    <link href="https://sbaygroup.com/" rel="canonical" />
    <link href="{{ asset_ver('css/styles.css') }}" rel="stylesheet">
    <link href="{{ asset_ver('css/stylesmobile.css') }}" rel="stylesheet">
    <link href="{{ asset_ver('css/lightbox.min.css') }}" rel="stylesheet">
    <link crossorigin="anonymous" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" rel="stylesheet">
    <link crossorigin="anonymous" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet" />
    {{-- <link content="{{ csrf_token() }}" name="csrf-token"> --}}
    <!-- Meta tag cho chia sẻ mạng xã hội twitter -->
    <meta content="https://sbaygroup.com/images/logosbaytravel.png" name="twitter:card">
    <meta content="Chúng tôi cam kết luôn cung cấp dịch vụ chăm sóc khách hàng tận tâm và chuyên nghiệp, sẵn sàng hỗ trợ bạn mọi lúc, mọi nơi, từ lúc bạn đặt vé cho đến khi chuyến đi kết thúc, đảm bảo bạn có một trải nghiệm tuyệt vời cùng Sbay-Travel." name="twitter:site">
    <meta content="Sbay-Travel đưa bạn đi khắp mọi nơi" name="twitter:title">
    <meta content="Chúng tôi cam kết luôn cung cấp dịch vụ chăm sóc khách hàng tận tâm và chuyên nghiệp, sẵn sàng hỗ trợ bạn mọi lúc, mọi nơi, từ lúc bạn đặt vé cho đến khi chuyến đi kết thúc, đảm bảo bạn có một trải nghiệm tuyệt vời cùng Sbay-Travel." name="twitter:description">
    <meta content="https://sbaygroup.com/images/logosbaytravel.png" name="twitter:image">
    {{-- icon --}}
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
    {{-- slim select --}}
    <script src="https://unpkg.com/slim-select@latest/dist/slimselect.min.js"></script>
    <link href="https://unpkg.com/slim-select@latest/dist/slimselect.css" rel="stylesheet">
    @if (Request::is('/'))
        <style>
            #plane_template {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
            }
        </style>
    @endif
    </link>
    @yield('styles')
</head>

<body>
    {{-- @if (Request::is('/'))
        @include('layouts.popup')
    @endif --}}

    @if (Request::is('/'))
        @include('layouts.chatbot')
    @endif

    @include('layouts.header')

    <div class="content" id="main-content">
        @yield('content')
    </div>

    @include('layouts.footer')
    @if (!Request::is('/'))
        <div id="modal_loading">
            <svg class="spinner" height="65px" viewBox="0 0 66 66" width="65px" xmlns="http://www.w3.org/2000/svg">
                <circle class="path" cx="33" cy="33" fill="none" r="30" stroke-linecap="round" stroke-width="6"></circle>
            </svg>
        </div>
    @endif
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <script src="https://vinasoftware.com.vn/assets/js/jquery.pixelentity.shiner.min.js?v=YDIzBkdPtz"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="{{ asset('js/lightbox.min.js') }}"></script>
    {{-- user account --}}
    {{-- <script src="{{ asset_ver('js/frontend/user.js') }}"></script> --}}
    <script>
        // Config
        const vn = {
            days: ["Chủ Nhật", "Thứ Hai", "Thứ Ba", "Thứ Tư", "Thứ Năm", "Thứ Sáu", "Thứ Bảy"],
            daysShort: ["CN", "T2", "T3", "T4", "T5", "T6", "T7"],
            daysMin: ["CN", "T2", "T3", "T4", "T5", "T6", "T7"],
            months: ["Tháng Một", "Tháng Hai", "Tháng Ba", "Tháng Tư", "Tháng Năm", "Tháng Sáu", "Tháng Bảy", "Tháng Tám", "Tháng Chín", "Tháng Mười", "Tháng Mười Một", "Tháng Mười Hai"],
            monthsShort: ["Th1", "Th2", "Th3", "Th4", "Th5", "Th6", "Th7", "Th8", "Th9", "Th10", "Th11", "Th12"],
            today: "Hôm Nay",
            clear: "Bỏ chọn ngày về",
            dateFormat: "dd/mm/yyyy",
            timeFormat: "HH:ii",
            firstDay: 1,
        };

        function logout() {
            localStorage.removeItem('activeTab');
            localStorage.removeItem('assistantId');
            window.location.href = '{{ route('auth.logout') }}';
        }

        function convertToSlug(text) {
            return text
                ?.toLowerCase()
                .replace(/á|à|ả|ã|ạ|â|ấ|ầ|ẩ|ẫ|ậ|ă|ắ|ằ|ẳ|ẵ|ặ/g, "a")
                .replace(/é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ/g, "e")
                .replace(/i|í|ì|ỉ|ĩ|ị/g, "i")
                .replace(/ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ/g, "o")
                .replace(/ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự/g, "u")
                .replace(/ý|ỳ|ỷ|ỹ|ỵ/g, "y")
                .replace(/đ/g, "d")
                .replace(/[^a-z0-9\s]/g, "") // Loại bỏ các ký tự đặc biệt
                .replace(/\s+/g, "-") // Thay thế khoảng trắng bằng dấu gạch ngang
                .replace(/-+/g, "-"); // Loại bỏ các dấu gạch ngang thừa
        }

        // Func btn cancel
        function cancelProcess(el, type) {
            var originalButtonText = $(el).html();
            $(el).html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Đang xử lý...');
            if (type == 'booking') {
                releaseSeat(el);
            } else if (type == 'payment') {
                handleChangeStatusBooking('{{ session('train_booking')['order_code'] ?? '' }}', 5);
            }
        }
        // Payment
        function handleChangeStatusBooking(order_code, status) {
            fetch('{{ route('booking.train.update') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    body: JSON.stringify({
                        status: status,
                        order_code: order_code
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.code == 200) {
                        localStorage.removeItem("t_p_train");
                        window.location.href = data.url;
                        // console.log(data.url);
                    } else {
                        console.info(data.message);
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        function handleChangeStatusBookingBus(order_code, status) {
            if (status == '{{ config('apps.common.status_booking.pending') }}') {
                $('#btn_payment_pending').attr('disabled', true).html(`
                    <svg class="spinner" height="25px" viewBox="0 0 66 66" width="65px" xmlns="http://www.w3.org/2000/svg">
                    <circle class="path" cx="33" cy="33" fill="none" r="30" stroke-linecap="round" stroke-width="6"></circle>
                </svg>
                `);
                if (typeof intervalBookingBus !== 'undefined' && intervalBookingBus) {
                    clearInterval(intervalBookingBus);
                }
            } else if (status == '{{ config('apps.common.status_booking.cancel') }}') {
                $('#btn_payment_cancel').attr('disabled', true).html(`
                    <svg class="spinner" height="25px" viewBox="0 0 66 66" width="65px" xmlns="http://www.w3.org/2000/svg">
                    <circle class="path" cx="33" cy="33" fill="none" r="30" stroke-linecap="round" stroke-width="6"></circle>
                </svg>
                `);
                if (typeof intervalBookingBus !== 'undefined' && intervalBookingBus) {
                    clearInterval(intervalBookingBus);
                }
            }

            fetch('{{ route('booking.update') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        status: status,
                        order_code: order_code
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.code == 200) {
                        localStorage.removeItem("countdownEndTime");
                        if (typeof intervalBookingBus !== 'undefined' && intervalBookingBus) {
                            clearInterval(intervalBookingBus);
                        }
                        if (isPaymentInBus) {
                            window.location.href = data.url;
                            if (typeof intervalBookingBus !== 'undefined' && intervalBookingBus) {
                                clearInterval(intervalBookingBus);
                            }
                            $('#btn_payment_pending').attr('disabled', false).text('Đã thanh toán');
                            $('#btn_payment_cancel').attr('disabled', false).text('Hủy thanh toán');
                        } else {
                            location.reload();
                        }
                    } else {
                        console.info(data.message);
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        // Booking
        function releaseSeat(el) {
            $.ajax({
                url: '/train/release-seat',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    console.log(response);
                    if (response.data) {
                        console.log('Ghế đã được hủy thành công:', response);
                        localStorage.removeItem("listSeatChoosed");
                        localStorage.removeItem("t_b_train");
                        location.reload();
                    } else {
                        console.error('Lỗi khi hủy ghế:', response.error);
                    }
                },
                error: function(xhr, status, error) {
                    // Xử lý khi có lỗi xảy ra
                    console.error('Lỗi khi hủy ghế:', error);
                    alert('Không thể hủy ghế. Vui lòng thử lại.');
                },
                complete: function() {
                    $(el).html(originalButtonText);
                }
            });
        }
        // count down Train
        function initializeCountdown(storageKey, selectors, onCountdownEnd) {
            const countdownDuration = 10 * 60 * 1000;
            let endTime = localStorage.getItem(storageKey);

            // Nếu chưa có `endTime`, tạo mới và lưu vào localStorage
            if (!endTime) {
                endTime = Date.now() + countdownDuration;
                localStorage.setItem(storageKey, endTime);
            }

            // Hàm cập nhật thời gian đếm ngược
            function updateCountdown() {
                const timeLeft = endTime - Date.now();

                if (timeLeft <= 0) {
                    $(selectors).text("Đã hết thời gian!");
                    localStorage.removeItem(storageKey);
                    clearInterval(window[storageKey + "_interval"]); // Dừng bộ đếm
                    if (typeof onCountdownEnd === "function") {
                        onCountdownEnd(); // Gọi callback xử lý khi hết giờ
                    }
                } else {
                    const minutes = Math.floor(timeLeft / 60000);
                    const seconds = String(Math.floor((timeLeft % 60000) / 1000)).padStart(2, '0');
                    $(selectors).text(`${minutes}:${seconds}`);
                }
            }

            // Bắt đầu đếm ngược
            if (!window[storageKey + "_interval"]) {
                window[storageKey + "_interval"] = setInterval(updateCountdown, 1000);
                updateCountdown();
            }
        }

        const isBooking = window.location.href === '{{ route('booking.train') }}';
        const isPayment = window.location.href === '{{ route('payment.train') }}';
        const isPaymentInBus = window.location.href === '{{ route('payment') }}';

        if (isBooking) {
            initializeCountdown(
                "t_b_train",
                "#time_train_left",
                function() {
                    // Callback khi hết giờ trên trang Booking
                    releaseSeat();
                    window.location.href = '{{ route('home') }}';
                }
            );
        } else if (isPayment) {
            initializeCountdown(
                "t_p_train",
                "#timer",
                function() {
                    // Callback khi hết giờ trên trang Payment
                    handleChangeStatusBooking('{{ session('train_booking')['order_code'] ?? '' }}', 5);
                }
            );
        } else if (isPaymentInBus) {
            initializeCountdown(
                "countdownEndTime",
                "#timer",
                function() {
                    // Callback khi hết giờ trên trang Payment
                    handleChangeStatusBookingBus('{{ session('order_code') ?? '' }}', 5);
                }
            );
        } else if (localStorage.getItem("t_b_train")) {
            // Nếu không phải trang Booking nhưng có endTime trong localStorage
            initializeCountdown(
                "t_b_train",
                "#time_train_left",
                function() {
                    releaseSeat(); // Hủy ghế
                    window.location.href = '{{ route('home') }}';
                }
            );
        } else if (localStorage.getItem("t_p_train")) {
            // Nếu không phải trang Payment nhưng có endTime trong localStorage
            initializeCountdown(
                "t_p_train",
                "#timer",
                function() {
                    handleChangeStatusBooking('{{ session('train_booking')['order_code'] ?? '' }}', 5);
                }
            );
        } else if (localStorage.getItem("countdownEndTime")) {
            // Nếu không phải trang Payment nhưng có endTime trong localStorage
            initializeCountdown(
                "countdownEndTime",
                "#timer",
                function() {
                    handleChangeStatusBooking('{{ session('order_code') ?? '' }}', 5);
                }
            );
        }

        // Hàm mở/đóng menu
        function toggleMenuFilter() {
            const sidebar = document.getElementById("sidebar-filter");
            sidebar.classList.toggle("active-filter");
        }

        $(document).on({
            ajaxStart: function() {
                $('#modal_loading').css('display', 'flex').addClass('is-visible'); // Hiển thị và thêm class
            },
            ajaxStop: function() {
                $('#modal_loading').css('display', 'none').removeClass('is-visible'); // Ẩn và xóa class
            }
        });

        $(document).ready(function() {
            var api = $(".sss").peShiner({
                api: true,
                paused: true,
                reverse: true,
                repeat: 1,
                color: 'fireHL'
            }); //mã màu đặc biệt: monoHL, oceanHL, fireHL
            api.resume();
        });
    </script>
    @stack('page-scripts')
</body>

</html>
