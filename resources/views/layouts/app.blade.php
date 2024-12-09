<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Sbaygroup | @yield('title', 'Trang chủ')</title>
    <link rel="shortcut icon" href="https://sbaygroup.com/images/logosbaytravel.png" type="image/x-icon">
    <!-- Meta tag cho SEO -->
    <meta name="title" content="Sbay-Travel đưa bạn đi khắp mọi nơi">
    <meta name="description" content="Chúng tôi cam kết luôn cung cấp dịch vụ chăm sóc khách hàng tận tâm và chuyên nghiệp, sẵn sàng hỗ trợ bạn mọi lúc, mọi nơi, từ lúc bạn đặt vé cho đến khi chuyến đi kết thúc, đảm bảo bạn có một trải nghiệm tuyệt vời cùng Sbay-Travel.">
    <meta name="keywords" content="sbaygroup, vexere, vietjetair, vietnam airline, bamboo airways , vé máy bay giá rẻ, vé xe giá rẻ, vé tàu giá rẻ, ve xe gia re, ve may bay gia re, ve tau gia re, sbaytravel , công ty sbay đà nẵng, công ty sbay, cong ty sbay ">

    <!-- Meta tag cho chia sẻ mạng xã hội -->
    <meta property="og:title" content="Sbay-Travel đưa bạn đi khắp mọi nơi">
    <meta property="og:description" content="Chúng tôi cam kết luôn cung cấp dịch vụ chăm sóc khách hàng tận tâm và chuyên nghiệp, sẵn sàng hỗ trợ bạn mọi lúc, mọi nơi, từ lúc bạn đặt vé cho đến khi chuyến đi kết thúc, đảm bảo bạn có một trải nghiệm tuyệt vời cùng Sbay-Travel.">
    <meta property="og:keywords" content="sbaygroup, vexere, vietjetair, vietnam airline, bamboo airways , vé máy bay giá rẻ, vé xe giá rẻ, vé tàu giá rẻ, ve xe gia re, ve may bay gia re, ve tau gia re, sbaytravel, công ty sbay đà nẵng, công ty sbay, cong ty sbay ">
    <meta property="og:url" content="https://sbaygroup.com/">
    <meta property="og:image" content="https://sbaygroup.com/images/logosbaytravel.png">
    <meta property="og:type" content="website">
    <link rel="canonical" href="https://sbaygroup.com/"/>
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">
    <link href="{{ asset('css/stylesmobile.css') }}" rel="stylesheet">
    <link href="{{ asset('css/lightbox.min.css') }}" rel="stylesheet">
    <link crossorigin="anonymous" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" rel="stylesheet">
    <link crossorigin="anonymous" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet" />
    <meta content="{{ csrf_token()}}" name="csrf-token">
    <!-- Meta tag cho chia sẻ mạng xã hội twitter -->
    <meta name="twitter:card" content="https://sbaygroup.com/images/logosbaytravel.png">
    <meta name="twitter:site" content="Chúng tôi cam kết luôn cung cấp dịch vụ chăm sóc khách hàng tận tâm và chuyên nghiệp, sẵn sàng hỗ trợ bạn mọi lúc, mọi nơi, từ lúc bạn đặt vé cho đến khi chuyến đi kết thúc, đảm bảo bạn có một trải nghiệm tuyệt vời cùng Sbay-Travel.">
    <meta name="twitter:title" content="Sbay-Travel đưa bạn đi khắp mọi nơi">
    <meta name="twitter:description" content="Chúng tôi cam kết luôn cung cấp dịch vụ chăm sóc khách hàng tận tâm và chuyên nghiệp, sẵn sàng hỗ trợ bạn mọi lúc, mọi nơi, từ lúc bạn đặt vé cho đến khi chuyến đi kết thúc, đảm bảo bạn có một trải nghiệm tuyệt vời cùng Sbay-Travel.">
    <meta name="twitter:image" content="https://sbaygroup.com/images/logosbaytravel.png">
    {{-- icon --}}
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
    {{-- slim select --}}
    <script src="https://unpkg.com/slim-select@latest/dist/slimselect.min.js"></script>
    <link href="https://unpkg.com/slim-select@latest/dist/slimselect.css" rel="stylesheet">
  
    </link>
    @yield('styles')
</head>

<body>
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
    <script src="https://vinasoftware.com.vn/assets/js/jquery.pixelentity.shiner.min.js?v=YDIzBkdPtz"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <script src="{{ asset('js/lightbox.min.js') }}"></script>
    @stack('page-scripts')
    {{-- user account --}}
    <script src="{{ asset('js/frontend/user.js') }}"></script>
    <script>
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
        $(document).ready(function () {
            var api = $(".sss").peShiner({ api: true, paused: true, reverse: true, repeat: 1, color: 'fireHL'}); //mã màu đặc biệt: monoHL, oceanHL, fireHL
            api.resume();
        });
    </script>
</body>

</html>
