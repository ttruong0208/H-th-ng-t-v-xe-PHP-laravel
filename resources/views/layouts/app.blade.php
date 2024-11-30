<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>SbayVeXe | @yield('title', 'Trang chủ')</title>

    <meta content="tieu de" name="title" />
    <meta content="mo ta" name="description" />
    <meta content="tu khoa tim kiem 1, tu khoa tim kiem 2,... " name="keywords" />

    <meta content="tieu de" property="og:title">
    <meta content="mo ta" property="og:description" />
    <meta content="tu khoa tim kiem 1, tu khoa tim kiem 2,... " property="og:keywords">
    <meta content="url san pham" property="og:url">
    <meta content="hinh anh" property="og:image">
    <meta content="website" property="og:type" />
    <meta content="{{ csrf_token() }}" name="csrf-token">

    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">
    <link href="{{ asset('css/stylesmobile.css') }}" rel="stylesheet">
    <link href="{{ asset('css/lightbox.min.css') }}" rel="stylesheet">
    <link crossorigin="anonymous" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" rel="stylesheet">
    <link crossorigin="anonymous" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet" />

    {{-- icon --}}
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
    {{-- slim select --}}
    <script src="https://unpkg.com/slim-select@latest/dist/slimselect.min.js"></script>
    <link href="https://unpkg.com/slim-select@latest/dist/slimselect.css" rel="stylesheet">
    </link>
    @yield('styles')
</head>

<body>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <script src="{{ asset('js/lightbox.min.js') }}"></script>
    @stack('page-scripts')
    {{-- user account --}}
    <script src="{{ asset('js/frontend/user.js') }}"></script>
    <script>
        function releaseSeat(el) {
            var originalButtonText = $(el).html();
            $(el).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Đang xử lý...');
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
                        localStorage.removeItem("countdownEndTimeTrain");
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
        $(document).ready(function() {
            // Lấy endTime từ localStorage
            let endTime = localStorage.getItem("countdownEndTimeTrain");
            // Hàm cập nhật thời gian đếm ngược
            function updateCountdown() {
                const timeLeft = endTime - Date.now();
                console.log("timeLeft:", timeLeft);
                console.log("Date.now():", Date.now());

                if (timeLeft <= 0) {
                    $('#time_train_left').text("Đã hết thời gian!");
                    localStorage.removeItem("countdownEndTimeTrain");
                    localStorage.removeItem("listSeatChoosed");
                    clearInterval(window.interval);
                    // window.location.href = '{{ route('home') }}'; // Nếu cần chuyển trang sau khi hết thời gian
                } else {
                    const minutes = Math.floor(timeLeft / 60000);
                    const seconds = String(Math.floor((timeLeft % 60000) / 1000)).padStart(2, '0');
                    $('#time_train_left').text(`${minutes}:${seconds}`);
                }
            }

            // Kiểm tra nếu trang hiện tại là trang booking
            const isBooking = window.location.href === '{{ route('booking.train') }}';
            console.log("Is Booking Page:", isBooking);

            if (isBooking) {
                // Nếu là trang booking và chưa có endTime trong localStorage, tạo mới
                if (endTime === null) {
                    const countdownDuration = 10 * 60 * 1000;
                    endTime = Date.now() + countdownDuration;
                    localStorage.setItem("countdownEndTimeTrain", endTime);
                    console.log("New endTime created:", endTime);
                }

                window.interval = setInterval(updateCountdown, 1000);
                updateCountdown();
            } else if (endTime) {
                // Nếu không phải trang booking và có endTime trong localStorage, tiếp tục đếm ngược
                if (!window.interval) {
                    window.interval = setInterval(updateCountdown, 1000);
                    updateCountdown();
                }
            }
        });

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
    </script>
</body>

</html>
