@extends('layouts.app')
@section('title', 'Tìm kiếm chuyến tàu')
@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/air-datepicker@3.5.3/air-datepicker.min.css" rel="stylesheet">
    <link href="{{ asset('css/air-datepicker.css') }}" rel="stylesheet">
    <link href="{{ asset('css/search-styles.css') }}?v=1.0.1" rel="stylesheet">
    <link href="{{ asset('css/train_styles.css') }}?v=1.0.1" rel="stylesheet">
    <link href="{{ asset('css/train_mobile.css') }}?v=1.0.1" rel="stylesheet">
    <link crossorigin="anonymous" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.2.0/magnific-popup.min.css"
        integrity="sha512-lvaVbvmbHhG8cmfivxLRhemYlTT60Ly9Cc35USrpi8/m+Lf/f/T8x9kEIQq47cRj1VQIFuxTxxCcvqiQeQSHjQ==" referrerpolicy="no-referrer" rel="stylesheet" />
    <!-- lightgallery plugins -->
    <link href="https://cdn.jsdelivr.net/npm/lightgallery@2.7/css/lightgallery.min.css" rel="stylesheet">
    <link crossorigin="anonymous" href="https://cdn.jsdelivr.net/npm/lightgallery@2.7.2/css/lightgallery-bundle.min.css" integrity="sha256-Eg8Gfr1vMiM54szM1+h+M018fqWyvVU/Ml8q48Oub+g="
        rel="stylesheet">
@endsection

@section('content')
    <div id="airlinetickets">
        <div class="container-airlinetickets">
            @include('components.search_component', [
                'params' => $params,
                'key' => 3,
            ])
        </div>
        <div class="wrap-filter">
            <div class="sidebar-filter" id="sidebar-filter">
                <button class="close-button-filter" onclick="toggleMenuFilter()">✖</button>
                <div class="left-filter left-filter-mmenu">
                    <div class="wrap-arrange-top">
                        <div class="text-arrange">
                            <h3>Sắp xếp</h3>
                        </div>
                        <div class="radio-group sort-options">
                            <label class="radio-wrapper checked">
                                <span class="radio checked">
                                    <input class="radio-input" name="radio-date-time" type="radio" value="">
                                    <span class="radio-inner"></span>
                                </span>
                                <span>
                                    <p class="option-label">Mặc định</p>
                                </span>
                            </label>
                            <label class="radio-wrapper">
                                <span class="radio">
                                    <input class="radio-input" name="radio-date-time" type="radio" value="fare:asc">
                                    <span class="radio-inner"></span>
                                </span>
                                <span>
                                    <p class="option-label">Giá tăng dần</p>
                                </span>
                            </label>
                            <label class="radio-wrapper">
                                <span class="radio">
                                    <input class="radio-input" name="radio-date-time" type="radio" value="fare:desc">
                                    <span class="radio-inner"></span>
                                </span>
                                <span>
                                    <p class="option-label">Giá giảm dần</p>
                                </span>
                            </label>
                            <label class="radio-wrapper">
                                <span class="radio">
                                    <input class="radio-input" name="radio-date-time" type="radio" value="hourGo:asc">
                                    <span class="radio-inner"></span>
                                </span>
                                <span>
                                    <p class="option-label">Giờ đi sớm nhất</p>
                                </span>
                            </label>
                            <label class="radio-wrapper">
                                <span class="radio">
                                    <input class="radio-input" name="radio-date-time" type="radio" value="hourGo:desc">
                                    <span class="radio-inner"></span>
                                </span>
                                <span>
                                    <p class="option-label">Giờ đi muộn nhất</p>
                                </span>
                            </label>
                            <label class="radio-wrapper">
                                <span class="radio">
                                    <input class="radio-input" name="radio-date-time" type="radio" value="hourCome:asc">
                                    <span class="radio-inner"></span>
                                </span>
                                <span>
                                    <p class="option-label">Giờ đến sớm nhất</p>
                                </span>
                            </label>
                            <label class="radio-wrapper">
                                <span class="radio">
                                    <input class="radio-input" name="radio-date-time" type="radio" value="hourCome:desc">
                                    <span class="radio-inner"></span>
                                </span>
                                <span>
                                    <p class="option-label">Giờ đến muộn nhất</p>
                                </span>
                            </label>
                        </div>
                    </div>
                    <div class="wrap-arrange-bottom">
                        <div class="filters-wrapper">
                            <div class="filter-title">
                                <div class="filter-header">Lọc</div>
                                <p class="btn-clear">Xóa lọc</p>
                            </div>
                            {{-- Giờ đi --}}
                            <div class="filter-item">
                                <div class="filter-group filter-times">
                                    <div class="filter-header-container">
                                        <p class="filter-label">Giờ đi</p>
                                        <div class="expand-icon"><i aria-hidden="true" class="fa fa-angle-down"></i></div>
                                    </div>
                                    <div class="filter-content">
                                        <div class="d-flex filter-time">
                                            <div class="group-time" data-value="timeGo:6h">
                                                <b>Sáng sớm</b>
                                                <div>00:00 - 06:00</div>
                                            </div>
                                            <div class="group-time" data-value="timeGo:12h">
                                                <b>Buổi sáng</b>
                                                <div>06:01 - 12:00</div>
                                            </div>
                                            <div class="group-time" data-value="timeGo:18h">
                                                <b>Buổi chiều</b>
                                                <div>12:01 - 18:00</div>
                                            </div>
                                            <div class="group-time" data-value="timeGo:23h">
                                                <strong>Buổi tối</strong>
                                                <div>18:01 - 23:59</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- Giờ đến --}}
                            <div class="filter-item">
                                <div class="filter-group filter-times">
                                    <div class="filter-header-container">
                                        <p class="filter-label">Giờ đến</p>
                                        <div class="expand-icon"><i aria-hidden="true" class="fa fa-angle-down"></i></div>
                                    </div>
                                    <div class="filter-content">
                                        <div class="d-flex filter-time">
                                            <div class="group-time" data-value="timeCome:6h">
                                                <b>Sáng sớm</b>
                                                <div>00:00 - 06:00</div>
                                            </div>
                                            <div class="group-time" data-value="timeCome:12h">
                                                <b>Buổi sáng</b>
                                                <div>06:01 - 12:00</div>
                                            </div>
                                            <div class="group-time" data-value="timeCome:18h">
                                                <b>Buổi chiều</b>
                                                <div>12:01 - 18:00</div>
                                            </div>
                                            <div class="group-time" data-value="timeCome:23h">
                                                <strong>Buổi tối</strong>
                                                <div>18:01 - 23:59</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- Giá vé --}}
                            <div class="filter-group filter-price">
                                <div class="filter-header-container">
                                    <p class="filter-label">Giá vé</p>
                                    <div class="expand-icon"><i aria-hidden="true" class="fa fa-angle-down"></i></div>
                                </div>
                                <div class="filter-content">
                                    <div class="custom-group-info">
                                        <div class="custom-slider-container">
                                            <div class="custom-slider">
                                                <div class="custom-slider-rail"></div>
                                                <div class="custom-slider-track custom-slider-track-1" style="left: 0%; width: 100%;"></div>
                                                <div aria-valuemax="2000000" aria-valuemin="0" aria-valuenow="0" class="custom-slider-handle custom-slider-handle-1" role="slider"
                                                    style="left: 0%;" tabindex="0">
                                                </div>
                                                <div aria-valuemax="2000000" aria-valuemin="0" aria-valuenow="2000000" class="custom-slider-handle custom-slider-handle-2"
                                                    role="slider" style="left: 100%;" tabindex="0">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="custom-value-info custom-value-left">0 đ</div>
                                        <div class="custom-value-info custom-value-right">2,000,000 đ</div>
                                    </div>
                                </div>
                            </div>

                            {{-- Loại ghế/giường --}}
                            <div class="filter-group filter-seat-type">
                                <div class="filter-header-container">
                                    <p class="filter-label">Loại ghế / giường</p>
                                    <div class="expand-icon"><i aria-hidden="true" class="fa fa-angle-down"></i></div>
                                </div>
                                <div class="filter-content">
                                    <div class="group-items-b">
                                        <label class="Filter_ACSeater ant-checkbox-wrapper-b" style="margin: 10px; display:flex">
                                            <span class="ant-checkbox-b">
                                                <input class="ant-checkbox-input-b" id="allSeats" type="checkbox" value="">
                                                <span class="ant-checkbox-inner-b"></span>
                                            </span>
                                            <span>Tất cả</span>
                                        </label>
                                        <label class="checkBoxGroup-b Filter_ACSleeper ant-checkbox-wrapper-b">
                                            <span class="ant-checkbox-b">
                                                <input class="ant-checkbox-input-b" type="checkbox" value="NGC">
                                                <span class="ant-checkbox-inner-b"></span>
                                            </span>
                                            <span>Ngồi cứng</span>
                                        </label>
                                        <label class="checkBoxGroup-b Filter_ACSleeper ant-checkbox-wrapper-b">
                                            <span class="ant-checkbox-b">
                                                <input class="ant-checkbox-input-b" type="checkbox" value="NGM">
                                                <span class="ant-checkbox-inner-b"></span>
                                            </span>
                                            <span>Ngồi mềm</span>
                                        </label>
                                        <label class="checkBoxGroup-b Filter_ACSleeper ant-checkbox-wrapper-b">
                                            <span class="ant-checkbox-b">
                                                <input class="ant-checkbox-input-b" type="checkbox" value="NAC">
                                                <span class="ant-checkbox-inner-b"></span>
                                            </span>
                                            <span>Nằm khoang 4</span>
                                        </label>
                                        <label class="checkBoxGroup-b Filter_ACSleeper ant-checkbox-wrapper-b">
                                            <span class="ant-checkbox-b">
                                                <input class="ant-checkbox-input-b" type="checkbox" value="NAM">
                                                <span class="ant-checkbox-inner-b"></span>
                                            </span>
                                            <span>Nằm khoang 6</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="right-filter">
                {{-- Load item is here --}}
                @foreach ($list_routes_train as $key => $route)
                    @include('train._train_item', [
                        'route' => $route,
                        'key' => (string) $key,
                    ])
                @endforeach
            </div>
        </div>
    </div>

    @include('components._modal_warning')
    <!-- Modal cảnh báo -->
    <div aria-labelledby="modals-warningLabel" class="modal fade" id="modals-warning" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modals-warningLabel">Thông báo</h5>
                    <button aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"></button>
                </div>
                <div class="modal-body">
                    <p class="mt-2 mb-2">Bạn đã chọn tối đa hành khách, vui lòng chọn thêm hành khách.</p>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary w-100" data-bs-dismiss="modal" type="button">Đã hiểu</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal cảnh báo chọn người dùng khác  -->
    <div class="modal fade" id="modals-warning-choosed" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Thông báo</h5>
                    <button aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"></button>
                </div>
                <div class="modal-body">
                    <p class="mt-2 mb-2">Ghế đã được chọn rồi. Vui lòng huỷ ghế để chọn lại</p>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary w-100" data-bs-dismiss="modal" type="button">Đã hiểu</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal cảnh báo phải huỷ vé -->
    <div aria-labelledby="modals-duplicate" class="modal fade" id="modals-duplicate" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modals-duplicate">Thông báo</h5>
                    <button aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"></button>
                </div>
                <div class="modal-body">
                    <p class="mt-2 mb-2">Vui lòng huỷ ghế đã chọn trước khi chọn vị trí mới</p>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary w-100" data-bs-dismiss="modal" type="button">Đã hiểu</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal cảnh báo -->
    <div aria-labelledby="modals-warningLabel" class="modal fade" id="modals-warning-min" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modals-warningLabel">Thông báo</h5>
                    <button aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"></button>
                </div>
                <div class="modal-body">
                    <p class="mt-2 mb-2">Bạn phải chọn tối thiểu 1 ghế ngồi, vui lòng chọn thêm hành khách.</p>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary w-100" data-bs-dismiss="modal" type="button">Đã hiểu</button>
                </div>
            </div>
        </div>
    </div>
    @if (session('seat_info'))
        {{-- Popup show ticker --}}
        <div class="payment-info">
            <button class="close-btn border-0" data-bs-target="#modal-cancel-seats" data-bs-toggle="modal" id="btn_close_popup_ticker" type="button">
                <span>&times;</span>
            </button>

            <div class="p-3">
                <a href="{{ route('booking.train') }}">
                    <!-- Payment timer -->
                    <div class="popup_title d-flex align-items-center mb-2">
                        <div>
                            <div class="me-2">Thời gian thanh toán còn</div>
                            <div class="payment-time fw-bold" id="time_train_left">00:00</div>
                        </div>
                        <div class="amount">{{ formatCurrency((int) session('seat_info')['total_fare'] * 1000) }}</div>
                    </div>

                    <!-- Route info -->
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="route-icon me-3">
                                <i class="fa-solid fa-train"></i>
                            </div>
                            <div class="popup_body">
                                <div class="d-flex align-items-center">
                                    <span class="text-infomation-2 fw-bold me-2">{{ session('seat_info')['name'] }}</span>
                                </div>
                                <div class="text-muted">{{ session('seat_info')['segments']['pickup_time'] }} |
                                    {{ formatDateTime(session('seat_info')['segments']['pickup_date'], 'd-m-Y') }}</div>
                            </div>
                        </div>
                        <div><i class="fa fa-chevron-right transition-all"></i></div>
                    </div>
                </a>
            </div>
        </div>
    @endif
    {{-- {{ dd(session('train_booking'))}} --}}

    @if (session('train_booking'))
        {{-- Popup show ticker --}}
        <div class="payment-info">
            <button class="close-btn border-0" data-bs-target="#modal-cancel-seats" data-bs-toggle="modal" id="btn_close_popup_ticker" type="button">
                <span>&times;</span>
            </button>

            <div class="p-3">
                <a href="{{ route('payment.train') }}">
                    <!-- Payment timer -->
                    <div class="popup_title d-flex align-items-center mb-2">
                        <div>
                            <div class="me-2">Thời gian thanh toán còn</div>
                            <div class="payment-time fw-bold" id="timer">00:00</div>
                        </div>
                        <div class="amount">{{ formatCurrency((int) session('train_booking')['order_price']) }}</div>
                    </div>

                    <!-- Route info -->
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="route-icon me-3">
                                <i class="fa-solid fa-train"></i>
                            </div>
                            <div class="popup_body">
                                <div class="d-flex align-items-center">
                                    <span class="text-infomation-2 fw-bold me-2">{{ session('train_booking')['data_order']['name'] }}</span>
                                </div>
                                <div class="text-muted">{{ session('train_booking')['data_order']['data']['segments']['pickup_time'] }} |
                                    {{ formatDateTime(session('train_booking')['data_order']['data']['segments']['pickup_date'], 'd-m-Y') }}</div>
                            </div>
                        </div>
                        <div><i class="fa fa-chevron-right transition-all"></i></div>
                    </div>
                </a>
            </div>
        </div>
    @endif
    @if (session('seat_info') || session('train_booking'))
        {{-- Modal thông báo huỷ --}}
        <div aria-labelledby="modals-warningLabel" class="modal fade" id="modal-cancel-seats" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content p-2">
                    <div class="d-flex flex-column position-relative">
                        <button aria-label="Close" class="btn-close position-absolute top-0 end-0" data-bs-dismiss="modal" type="button"></button>
                        <div class="label-warning fw-bold">Cảnh báo</div>
                        <div class="conent-warning mt-2 mb-2 p-2">
                            Chúng tôi vẫn đang giữ vé cho bạn. Bạn muốn hủy vé đang giữ hay tiếp tục thanh toán để hoàn tất đặt vé.
                            {!! session('train_booking') ? '<br><b>(Vé tàu chưa hỗ trợ huỷ vé trực tuyến vui lòng huỷ vé tại ga tàu)</b>' : '' !!}
                        </div>
                        <div class="d-flex ">
                            <button class="btn btn-secondary w-100 mx-1" id="#btn-cancel-seats" onclick="cancelProcess(this, '{{ session('seat_info') ? 'booking' : 'payment' }}')"
                                type="button">Hủy đơn hàng</button>
                            <a class="w-100 mx-1" href="{{ session('seat_info') ? route('booking.train') : route('payment.train') }}">
                                <button class="btn btn-warning w-100" data-bs-dismiss="modal" type="button">Tiến hành thanh toán</button>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('page-scripts')
    <script src="https://cdn.jsdelivr.net/npm/air-datepicker@3.5.3/air-datepicker.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/moon-time@2.4.0/calculate.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.2.0/jquery.magnific-popup.min.js"
        integrity="sha512-fCRpXk4VumjVNtE0j+OyOqzPxF1eZwacU3kN3SsznRPWHgMTSSo7INc8aY03KQDBWztuMo5KjKzCFXI/a5rVYQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- lightgallery plugins -->
    <script src="https://cdn.jsdelivr.net/npm/lightgallery@2.7.2/lightgallery.min.js" integrity="sha256-feKFTnlUEF8rkf9Zg3ScTjx69R4FquJ5+KXWaZSoV3c=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/lightgallery@2.7.2/plugins/zoom/lg-zoom.min.js" integrity="sha256-ghoq24AFURwK2e9vOVwbdL6swtoZTNE6SsQ9NBJG4IU=" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/lightgallery@2.7.2/plugins/thumbnail/lg-thumbnail.min.js" integrity="sha256-T7w+wYeOkDSLcbNZTY7yfE8QoaTG1edJSNDuWQGP2Hw="
        crossorigin="anonymous"></script>

    <script>
        // data load search component
        // #bus
        const busCities = @json($list_areas ?? []);
        const dateTo = @json($params->dateTo ?? '');
        const dateFrom = @json($params->dateFrom ?? '');
        // #train
        const trainStations = @json($list_areas_train ?? []);
        const dateToTrain = @json($params->dateToTrain ?? '');
        const dateFromTrain = @json($params->dateFromTrain ?? '');
    </script>
    <script src="{{ asset('js/search_component.js') }}?v=1.0.1"></script>

    <script>
        localStorage.removeItem('listSeatChoosed');

        function resetSelectedSeatStore() {
            const userData = JSON.parse(localStorage.getItem('selectedUser'));

            if (userData) {
                Object.keys(userData).forEach(key => {
                    if (userData[key]?.selectedSeat !== undefined) {
                        userData[key].selectedSeat = Array.isArray(userData[key].selectedSeat) ? [] : {};
                    }
                });
                localStorage.setItem('selectedUser', JSON.stringify(userData));
            } else {
                console.log('Không tìm thấy dữ liệu trong localStorage.');
            }
        }

        // Bắt sự kiện reload trang
        window.addEventListener('beforeunload', (event) => {
            if (performance.navigation.type === performance.navigation.TYPE_RELOAD) {
                localStorage.removeItem('listSeatChoosed');
            }
            resetSelectedSeatStore();
        });

        // Bắt sự kiện back và forward
        window.addEventListener('popstate', resetSelectedSeatStore);

        $("#pills-train-tab").on("click", function(e) {
            let trainTo = localStorage.getItem("train_select_to");
            let trainFrom = localStorage.getItem("train_select_from");
            let dateTo = localStorage.getItem("train_date_to");
            let dateFrom = localStorage.getItem("train_date_from");
            let data = {
                train_from: trainFrom,
                train_to: trainTo,
                date_from: dateFrom,
                date_to: dateTo,
            };
            let url = "/route-search/tau-hoa?q=";
            let queryString = $.param(data);
            url += "&" + queryString;
            window.location.href = url;
        });

        $("#pills-bus-tab").on("click", function(e) {
            let busTo = localStorage.getItem("bus_select_to");
            let busFrom = localStorage.getItem("bus_select_from");
            let dateTo = localStorage.getItem("bus_date_to");
            let dateFrom = localStorage.getItem("bus_date_from");
            let data = {
                bus_from: busFrom,
                bus_to: busTo,
                date_from: dateFrom,
                date_to: dateTo,
            };
            let url = "/route-search/xe-khach?q=";
            let queryString = $.param(data);
            url += "&" + queryString;
            window.location.href = url;
        });
        //
        $(document).ready(function() {
            // Show/Hide collapse seats template
            $('.ticket-step-collapse').on('shown.bs.collapse', function() {
                let targetId = $(this).attr('id');
                $(this).find(".wrap-coupon-train").removeClass('active');
                let button = $('button[data-bs-target="#' + targetId + '"]')[0];
                button.innerHTML = `<span class="text-chooseeTrip">Đóng</span>`;
                handleRenderTypeUser($(this).find(".container-list-user-chooose"));
                resetSelectedSeatStore();
            });

            $('.ticket-step-collapse').on('hidden.bs.collapse', function() {
                let targetId = $(this).attr('id');
                let button = $('button[data-bs-target="#' + targetId + '"]')[0];
                $('.right-total-train').text("");
                $('.left-seat-train').text("");
                $('.right-total-amount-train').addClass('d-none');
                $(this).find(".container-list-user-chooose").empty(); // Xóa danh sách cũ

                let listSeatChoosed = {};
                localStorage.removeItem('listSeatChoosed');
                button.innerHTML = `<span class="text-chooseeTrip">Chọn chuyến</span>`;
            });
            // Sắp xếp
            const radioWrappers = $('.radio-wrapper');
            radioWrappers.on('click', function() {
                radioWrappers.removeClass('checked');
                $(this).addClass('checked');
                $(this).find('.radio-input').prop('checked', true);
            });

            // ------------- Filter -------------//
            // Lọc btn
            const filterHeaders = $('.filter-header-container');

            filterHeaders.on('click', function() {
                const filterContent = $(this).next();
                const expandIcon = $(this).find('.expand-icon i');

                if (filterContent.is(':visible')) {
                    filterContent.hide();
                    expandIcon.attr('class', 'fa fa-angle-down');
                } else {
                    filterContent.show();
                    expandIcon.attr('class', 'fa fa-angle-up');
                }
            });

            // Handle checkbox state
            $('.ant-checkbox-input-n').on('change', function() {
                $(this).siblings('.ant-checkbox-inner-n').toggleClass('checked-n', this.checked);
            });
            // Loại xe
            $('.ant-checkbox-input-n').on('change', function() {
                $(this).siblings('.ant-checkbox-inner-n').toggleClass('checked-n', this.checked);
            });
            // Loại ghế
            $('.ant-checkbox-input-b').on('change', function() {
                $(this).siblings('.ant-checkbox-inner-b').toggleClass('checked-b', this.checked);
            });
            // Quay lại - tiep tuc btn
            $('.modal-choose-chair').click(function() {
                $('#exampleModal').modal('show');
            });

            function toggleTextarea12() {
                if ($('#flexRadioDefault1').is(':checked')) {
                    $('#transferAddress').show();
                } else {
                    $('#transferAddress').hide();
                }
            }

            $('#flexRadioDefault1, #flexRadioDefault2').on('change', toggleTextarea12);
            toggleTextarea12();

            function toggleTextarea34() {
                if ($('#flexRadioDefault4').is(':checked')) {
                    $('#transferAddress1').show();
                } else {
                    $('#transferAddress1').hide();
                }
            }

            $('#flexRadioDefault3, #flexRadioDefault4').on('change', toggleTextarea34);
            toggleTextarea34();

            // action select train
            $(document).on('click', '.coupon-container-train .wrap-coupon-train', function() {
                let carriage = $(this);
                $(".wrap-coupon-train").removeClass('active');
                carriage.addClass('active');
                let trainId = carriage.data('train-id');
                let carriageNumber = carriage.data('carriage-number') ?? 0;
                let carriageName = carriage.data('carriage-name-app') ?? "ALT";
                let carriageType = carriage.data('carriage-type-app') ?? 0;

                let carriageId = carriage.data('physical-carriage-id');
                // console.log(trainId, carriageId);

                // Tìm phần tử không có `data-carriage-number` và đặt trạng thái active
                const itemNotData = $(`.item-user-choose:not([data-carriage-number])`).first();

                if (itemNotData.length > 0) {
                    $('.item-user-choose').removeClass('active');
                    itemNotData.addClass('active');
                } else {
                    // Nếu tất cả đều có `data-carriage-number`, xử lý phần tử đầu tiên với `data-carriage-number` khớp
                    const itemFirst = $(`.item-user-choose[data-carriage-number="${carriageNumber}"]`).first();

                    if (itemFirst.length > 0) {
                        $('.item-user-choose').removeClass('active');
                        itemFirst.addClass('active');
                        itemFirst.find('.seat-container').addClass('active');
                    }
                }

                loadSeatMap(trainId, carriageNumber, carriageType, carriageName, carriageId);
            });

            $('[id^="ticket-step-collapse-"]').on('hidden.bs.collapse', function() {
                const collapseElement = $(this);
                const loadSeatEl = collapseElement.find('.container-steps-train');
                collapseElement.find('.wrap-coupon-train.active').removeClass('active');
                loadSeatEl.html('<p class="fw-bold">Vui lòng chọn khoang tàu</p>');
            });
        });

        function loadSeatMap(trainId, carriageNumber, carriageType, carriageName, carriageId) {
            let cardBodyTrainEl = $(`.ticket-step-collapse.collapse.show`).find(`.card-body-train .container-steps-train`);
            cardBodyTrainEl.html("");
            // /api/info/tau-hoa/seat-map
            $.ajax({
                url: `/api/info/tau-hoa/seat-map?carriage_number=${carriageNumber}&carriage_type_app=${carriageType}&carriage_name_app=${carriageName}`,
                type: 'POST',
                data: {
                    trainId,
                    carriageId,
                    _token: $('link[name="csrf-token"]').attr('content')
                },
                beforeSend: function() {
                    cardBodyTrainEl.html(`
                        <div class="d-flex w-100 h-100 justify-content-center align-items-center">
                            <div class="spinner-grow" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    `);
                },
                success: function(response) {
                    cardBodyTrainEl.html(response.dataHTML);
                    // Add tooltips
                    $(`.card-body-train #template-seat-${trainId} [data-bs-toggle="tooltip"]`).each(function() {
                        new bootstrap.Tooltip(this);
                    });
                    // Load map seat active theo ul item active
                    const activeUserItems = $(`.item-user-choose[data-carriage-id=${carriageId}]`);
                    if (activeUserItems.length > 0) {
                        activeUserItems.each(function() {
                            let activeUserItem = $(this);
                            let seat = cardBodyTrainEl.find(`.seat[data-ticket-id=${activeUserItem.attr("data-ticket-id")}]`);
                            if (activeUserItem.hasClass('active')) {
                                seat.addClass('active');
                                scrollToElement(seat);
                            }
                            seat.find('.seat-container').addClass('seat-selected');
                        });

                    }
                },
                error: function(xhr, status, error) {
                    alert('Đã xảy ra lỗi: ' + error);
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Lấy tất cả các phần tử carousel
            document.querySelectorAll('.carousel').forEach(function(carouselEl) {
                // Khởi tạo Bootstrap Carousel cho mỗi phần tử
                const carousel = new bootstrap.Carousel(carouselEl, {
                    // interval: 2000,
                    wrap: true,
                });

                $('#myCarousel').carousel({
                    interval: 3500
                });

                // This event fires immediately when the slide instance method is invoked.
                $('#myCarousel').on('slide.bs.carousel', function(e) {
                    var id = $('.item.active').data('slide-number');

                    // Added a statement to make sure the carousel loops correct
                    if (e.direction == 'right') {
                        id = parseInt(id) - 1;
                        if (id == -1) id = 7;
                    } else {
                        id = parseInt(id) + 1;
                        if (id == $('[id^=carousel-thumb-]').length) id = 0;
                    }

                    $('[id^=carousel-thumb-]').removeClass('selected');
                    $('[id=carousel-thumb-' + id + ']').addClass('selected');
                });

                // Thumb control
                $('[id^=carousel-thumb-]').click(function() {
                    var id_selector = $(this).attr("id");
                    var id = id_selector.substr(id_selector.length - 1);
                    id = parseInt(id);
                    $('#myCarousel').carousel(id);
                    $('[id^=carousel-thumb-]').removeClass('selected');
                    $(this).addClass('selected');
                });
            });
        });

        // config variable
        var listRoutesTrain = @json($list_routes_train),
            route_update_train = '{{ route('route.sort.train') }}';

        function toggleCollapse(button) {
            let targetSelector = button.getAttribute('data-bs-target');
            $('.ticket-step-collapse.collapse.show').not($(targetSelector)).collapse('hide');
            $(targetSelector).collapse('toggle');
        }

        let dataSeat = {};
        let currentStep = 1;
        // Submit form data
        function navigateStep(direction, key) {
            let listSeatChoosed = JSON.parse(localStorage.getItem('listSeatChoosed')) || {};
            let countdownBookingTrain = JSON.parse(localStorage.getItem('t_b_train'));
            let countdownPaymentTrain = JSON.parse(localStorage.getItem('t_p_train'));
            let isBooking = {{ count(session('seat_info') ?? []) }};
            let isPayment = {{ count(session('train_booking') ?? []) }};
            const selectedSeats = Object.keys(listSeatChoosed);

            // Hiển thị cảnh báo nếu không có ghế nào được chọn
            if (selectedSeats.length < 1) {
                $('#modals-warning-min').modal('show');
                return; // Dừng nếu không có ghế nào được chọn
            }

            if ((countdownBookingTrain && isBooking > 0) || (countdownPaymentTrain && isPayment > 0)) {
                $('#modal-cancel-seats').modal('show');
                return;
            }

            let carriages = $(`#item-train-${key}`).data('carriages');
            let segments = $(`#item-train-${key}`).data('segments');
            let name = $(`#item-train-${key}`).data('train-name');

            let train_id = $(`#item-train-${key}`).data('train-id');
            let trip_id = $(`#item-train-${key}`).data('trip-id');
            let physical_train_id = $(`#item-train-${key}`).data('physical-train-id');
            let pickup_date = $(`#item-train-${key}`).data('pickup-date');

            dataSeat = {
                tripCode: trip_id,
                carriages: JSON.stringify(carriages),
                segments: JSON.stringify(segments[0]),
                name,
                train_id: train_id,
                physical_train_id: physical_train_id,
                pickup_date: pickup_date,
                seatList: JSON.stringify(listSeatChoosed)
            };

            const form = $('<form>', {
                method: 'POST',
                action: '/bookingconfirmation/ve-tau'
            });

            $.each(dataSeat, function(key, value) {
                form.append($('<input>', {
                    type: 'hidden',
                    name: key,
                    value: value
                }));
            });

            const csrfToken = $('link[name="csrf-token"]')
                .attr('content');
            form.append($('<input>', {
                type: 'hidden',
                name: '_token',
                value: csrfToken
            }));
            form.appendTo('body').submit();
        }

        function highlightNumbers(indices, selectedButtonId) {
            var numbers = document.querySelectorAll('.number');
            numbers.forEach(function(num) {
                num.classList.remove('activetrain');
            });

            indices.forEach(function(index) {
                if (index > 0 && index <= numbers.length) {
                    numbers[index - 1].classList.add('activetrain');
                }
            });

            var buttons = document.querySelectorAll('.btn');
            buttons.forEach(function(btn) {
                if (btn.getAttribute('data-btn-id') === selectedButtonId) {
                    btn.classList.add('button-active');
                    btn.classList.remove('button-default');
                } else {
                    btn.classList.add('button-default');
                    btn.classList.remove('button-active');
                }
            });
        }
        // Hàm định dạng tiền
        function formatCurrency(amount) {
            return amount.toLocaleString('vi-VN', {
                style: 'decimal',
                minimumFractionDigits: 3,
                maximumFractionDigits: 3
            }) + 'đ';
        }

        // Choose item location seat
        $('.container-steps-train').on('click', '.seat-container', function() {
            let listSeatChoosed = JSON.parse(localStorage.getItem('listSeatChoosed')) || {};
            const bookingCode = $('.wrap-steps-train').data('booking-code');
            let seatItem = $(this);
            if ($(this).data('disabled') === 'true') return;
            const seatCode = seatItem.data('seat-code');
            const seatFare = parseInt(seatItem.data('fare-seat'));
            const fullCode = seatItem.data('full-code');
            const seatType = seatItem.data('seat-type');
            const seatTypeId = seatItem.data('seat-type-id');
            const carriageNumber = seatItem.data('carriage-number');
            const carriageTypeApp = seatItem.data('carriage-type-app');
            const carriageNameApp = seatItem.data('carriage-name-app');
            const ticketId = seatItem.data('ticket-id');
            const physicalSeatId = seatItem.data('physical-seat-id');
            const physicalCarriageId = seatItem.data('physical-carriage-id');
            const discountDepartureStation = $('input[name="discount_departure_station"]').val();
            const discountArrivalStation = $('input[name="discount_arrival_station"]').val();
            const trainNumber = $('input[name="train_number"]').val();
            const pickupTime = $('input[name="pickup_time"]').val();
            const pickupDate = $('input[name="pickup_date"]').val();
            const departureDate = $('input[name="departure_date"]').val();
            const pickupDateCode = $('input[name="pickup_date_code"]').val();
            const trainId = $('input[name="train_id"]').val();
            const physicalTrainId = $('input[name="physical_train_id"]').val();

            const startPoint = localStorage.getItem("train_select_from");
            const endPoint = localStorage.getItem("train_select_to");

            const warpSeatItem = seatItem.closest(".seat");
            if (seatItem.hasClass('seat-selected')) {
                if (!warpSeatItem.hasClass('active')) {
                    $('#modals-warning-choosed').modal('show');
                    return;
                }
                delete listSeatChoosed[ticketId];
                seatItem.removeClass('seat-selected');
                localStorage.setItem('listSeatChoosed', JSON.stringify(listSeatChoosed));
                updateTotalAndSeats();

                const currentIndex = $('.item-user-choose.active').data('user-index');
                const currentUser = $('.item-user-choose.active').data('user-key');

                userPresent[currentUser].selectedSeat = userPresent[currentUser].selectedSeat.filter(
                    seat => seat.index !== currentIndex
                );

                const activeItem = $(`.item-user-choose[data-user-key="${currentUser}"][data-user-index="${currentIndex}"]`);
                activeItem.removeAttr('data-ticket-id');
                activeItem.removeAttr('data-train-id');
                activeItem.removeAttr('data-carriage-number');
                activeItem.removeAttr('data-carriage-type');
                activeItem.removeAttr('data-carriage-name');
                activeItem.removeAttr('data-carriage-id');

                activeItem.find('.seat-info-status').text(`Chưa chọn ghế`);
                activeItem.find('.carriage-info').hide();
                localStorage.setItem('selectedUser', JSON.stringify(userPresent));

            } else {
                if (Object.keys(listSeatChoosed).length < $('.item-user-choose').length) {
                    const activeUserItem = $('.item-user-choose.active');
                    const selectedKey = activeUserItem.attr('data-user-key');
                    const selectedTicketId = activeUserItem.attr('data-ticket-id');
                    const selectedType = activeUserItem.attr('data-number-type');

                    const seatData = {
                        from: startPoint,
                        seatCode,
                        to: endPoint,
                        fareSeat: seatFare,
                        fullCode: fullCode,
                        seatType: seatType,
                        seatTypeId: seatTypeId,
                        carriageNumber: carriageNumber,
                        type: selectedType,
                        custommerType: activeUserItem.data('customer-type'),
                        proportion: activeUserItem.data('proportion'),
                        ticketId: ticketId,
                        physicalSeatId: physicalSeatId,
                        physicalCarriageId: physicalCarriageId,
                        bookingCode: bookingCode,
                        carriageTypeApp,
                        carriageNameApp,
                        discountDepartureStation,
                        discountArrivalStation,
                        trainNumber,
                        pickupTime,
                        pickupDate,
                        departureDate,
                        pickupDateCode,
                        trainId,
                        physicalTrainId
                    };
                    // Check duplicate seat item selected
                    const existingSeat = Object.keys(listSeatChoosed).find(
                        key => key == selectedTicketId
                    );

                    if (existingSeat) {
                        $('#modals-duplicate').modal('show');
                        return 0;
                    } else {
                        listSeatChoosed[ticketId] = seatData;
                        $.ajax({
                            url: `/api/discount/tau-hoa`,
                            type: 'POST',
                            data: {
                                seat: seatData,
                                _token: $('link[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                if (response.error) {
                                    alert('Đã xảy ra lỗi: ' + response.error);
                                } else {
                                    console.log(response);
                                    // Get discount value & signature
                                    if (response && response.discount_calculation) {
                                        seatData.signature = response.discount_calculation.signature;
                                        seatData.discount_pt = response.discount_calculation.discount_pt;
                                        seatData.discount_tg = response.discount_calculation.discount_tg;
                                        seatData.discount_name = response.discount_name;
                                        seatData.discountFare = (response.discount_calculation.train_fare != seatData.fareSeat) ? response
                                            .discount_calculation.train_fare : seatData.fareSeat;
                                    }

                                    // Update UI
                                    seatItem.addClass('seat-selected');
                                    localStorage.setItem('listSeatChoosed', JSON.stringify(listSeatChoosed));
                                    updateTotalAndSeats();

                                    const currentIndex = $('.item-user-choose.active').data('user-index');
                                    const currentUser = $('.item-user-choose.active').data('user-key');

                                    if (userPresent[currentUser]) {
                                        const newSeat = {
                                            index: currentIndex,
                                            seatCode,
                                            carriage: seatData.carriageNumber,
                                            fare: seatData.discountFare,
                                            ticketId: seatData.ticketId,
                                        };
                                        userPresent[currentUser].selectedSeat.push(newSeat);
                                    }
                                    // Lưu ghế đã chọn vào `userPresent`
                                    const activeItem = $(`.item-user-choose[data-user-key="${currentUser}"][data-user-index="${currentIndex}"]`);
                                    // Set data reload page
                                    activeItem.attr('data-ticket-id', ticketId);
                                    activeItem.attr('data-train-id', trainId);
                                    activeItem.attr('data-carriage-number', carriageNumber);
                                    activeItem.attr('data-carriage-type', carriageTypeApp);
                                    activeItem.attr('data-carriage-name', carriageNameApp);
                                    activeItem.attr('data-carriage-id', physicalCarriageId);
                                    // Change text
                                    activeItem.find('.seat-info-status').text(`Ghế ${seatCode}`);
                                    activeItem.find('.carriage-info').show().text(`Toa ${carriageNumber}`);
                                    localStorage.setItem('selectedUser', JSON.stringify(userPresent));
                                    // Active class to item
                                    changeActiveSeat(activeItem);
                                    // // Xử lý chuyển sang người dùng tiếp theo
                                    const listIndex = $('.item-user-choose').index($('.item-user-choose.active'));
                                    const nextIndex = listIndex + 1;
                                    if (nextIndex < $('.item-user-choose').length) {
                                        // Nếu có người tiếp theo, chuyển active sang người đó
                                        $('.item-user-choose').removeClass('active');
                                        const nextActiveItem = $('.item-user-choose').eq(nextIndex);

                                        nextActiveItem.addClass('active');
                                        changeActiveSeat(nextActiveItem);
                                        // Load bảng ghế cho người dùng tiếp theo nếu người dùng đó đã chọn ghế
                                        if (nextActiveItem.attr("data-carriage-id") && nextActiveItem.attr("data-carriage-id") != physicalCarriageId) {
                                            $(".wrap-coupon-train").removeClass('active');
                                            $(`.wrap-coupon-train[data-carriage-number=${nextActiveItem.attr('data-carriage-number')}]`).addClass('active');
                                            loadSeatMap(nextActiveItem.attr('data-train-id'),
                                                nextActiveItem.attr('data-carriage-number'),
                                                nextActiveItem.attr('data-carriage-type'),
                                                nextActiveItem.attr('data-carriage-name'),
                                                nextActiveItem.attr('data-carriage-id'));
                                        }
                                    } else {
                                        // Trường hợp nhảy đến người cuối cùng (Optional)
                                    }
                                }
                            },
                            error: function(xhr, status, error) {
                                alert('Đã xảy ra lỗi: ' + error);
                            }
                        });
                    }
                } else {
                    $('#modals-warning').modal('show');
                }
            }
        });
        // Total fare
        function updateTotalAndSeats() {
            let total = 0;
            let listSeatChoosed = JSON.parse(localStorage.getItem('listSeatChoosed')) || {};
            const selectedSeats = Object.keys(listSeatChoosed);
            const seatValues = Object.values(listSeatChoosed);
            const seatNumbers = seatValues
                .map(seat => `${seat.seatCode}-Toa ${seat.carriageNumber}`)
                .join(', '); // Nối các ghế bằng dấu ','
            // Tính tổng giá
            total = seatValues.reduce((sum, seat) => sum + seat.discountFare, 0);
            totalDiscount = seatValues.reduce((sum, seat) => sum + seat.discount_tg + seat.discount_pt, 0);
            let totalStr = total.toLocaleString('vi-VN', {
                style: 'decimal',
                minimumFractionDigits: 3,
                maximumFractionDigits: 3
            }) + 'đ';

            let totalDiscountStr = totalDiscount.toLocaleString('vi-VN', {
                style: 'decimal',
                minimumFractionDigits: 3,
                maximumFractionDigits: 3
            }) + 'đ';

            if (selectedSeats.length > 0) {
                $('.right-total-amount-train').removeClass('d-none').addClass('d-flex');
                // Show discount
                if (totalDiscount > 0) {
                    $('.text-total-discount').removeClass('d-none').addClass('d-flex');
                    $('.right-total-discount-train').text(`-${totalDiscountStr}`);
                }
                $('.right-total-train').text(totalStr);
                $('.left-seat-train').text(seatNumbers);
            } else {
                $('.right-total-amount-train').addClass('d-none');
                $('.text-total-discount').addClass('d-none');
            }
        }

        function handleRenderTypeUser(selector) {
            let htmlText = "";
            selector.empty(); // Xóa danh sách cũ
            for (const key in userPresent) {
                if (!userPresent[key].selectedSeat) {
                    userPresent[key].selectedSeat = []; // Dữ liệu ghế ban đầu
                }

                const userType = userPresent[key];
                for (let index = 0; index < userType.valuePrefix; index++) {
                    let count = index + 1;
                    const dataHTML = `
                    <li class="list-group-item d-flex justify-content-between align-items-start item-user-choose"
                        data-user-index="${index}"
                        data-user-key="${key}"
                        data-number-type="${userType.numberType}-${count}"
                        data-proportion="${userType.proportion}"
                        data-customer-type="${userType.dataCustomerType}">
                        <div class="ms-2 me-auto">
                            <div class="fw-bold title-seat">${userType.label} ${count}</div>
                            <span class="seat-info-status">Chưa chọn ghế</span>
                        </div>
                        <span class="badge bg-primary rounded-pill carriage-info"></span>
                    </li>`;
                    htmlText += dataHTML;
                }
            }
            selector.prepend(htmlText);
            selector.find('.item-user-choose').first().addClass('active');
        }

        // onClick in item user type
        $('.container-list-user-chooose').on('click', '.item-user-choose', function() {
            // Cập nhật trạng thái active
            $('.item-user-choose').removeClass('active');
            $(this).addClass('active');
            let carriageNumber = $(this).attr('data-carriage-number');
            let trainId = $(this).attr('data-train-id');
            let carriageTypeApp = $(this).attr('data-carriage-type');
            let carriageNameApp = $(this).attr('data-carriage-name');
            let physicalCarriageId = $(this).attr('data-carriage-id');
            let wrapStepEl = $(this).closest('.row.wrap-route-train').find(".wrap-steps-train");
            let bodyTrainEl = wrapStepEl.closest('.card-body-train');

            if (carriageNumber && carriageTypeApp && carriageNameApp && physicalCarriageId) {
                if (wrapStepEl.attr('data-carriage-number') != carriageNumber) {
                    bodyTrainEl.find(`.wrap-coupon-train`).removeClass('active');
                    bodyTrainEl.find(`.wrap-coupon-train[data-carriage-number=${carriageNumber}]`).addClass('active');
                    loadSeatMap(trainId, carriageNumber, carriageTypeApp, carriageNameApp, physicalCarriageId);
                }
                // Cuộn đến element
                var activeElement = bodyTrainEl.find('.wrap-coupon-train.active')[0];
                scrollToElement(activeElement);
                changeActiveSeat($(this));
            }
        });
        // add class active seat
        function changeActiveSeat(element) {
            $(".wrap-steps-train .seat").removeClass('active');
            let ticketId = element.attr('data-ticket-id');
            let seat = $(".wrap-steps-train").find(`.seat[data-ticket-id="${ticketId}"]`);
            seat.addClass('active');
            seat.find('.seat-container').addClass('seat-selected');
            scrollToElement(seat);
        }
        // Scroll to element
        function scrollToElement(element, blockPosition = 'center') {
            if (element.length > 0) {
                element[0].scrollIntoView({
                    behavior: 'smooth',
                    block: blockPosition
                });
            }
        }
    </script>

    <script src="{{ asset('js/sort_train.js') }}"></script>
@endpush
