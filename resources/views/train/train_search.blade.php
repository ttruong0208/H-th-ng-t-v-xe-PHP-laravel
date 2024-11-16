@extends('layouts.app')
@section('title', 'Tìm kiếm chuyến tàu')
@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/air-datepicker@3.5.3/air-datepicker.min.css" rel="stylesheet">
    <link href="{{ asset('css/air-datepicker.css') }}" rel="stylesheet">
    <link href="{{ asset('css/search-styles.css') }}" rel="stylesheet">
    <link href="{{ asset('css/train_styles.css') }}" rel="stylesheet">
    <link href="{{ asset('css/train_mobile.css') }}" rel="stylesheet">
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
            <div class="left-filter">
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

    <!-- /////// lọc mobile///////// -->
    <div class="floating-container" id="floating">
        <button onclick="openFilterModal()">
            <span>&#9881;</span> Lọc
        </button>
        <button onclick="openSortModal()">
            <span>&#9650;</span> Sắp xếp
        </button>
    </div>

    {{--  --}}
    <div class="modal" id="filterModal">
        <div class="modal-content">
            <span class="close mb-4" onclick="closeFilterModal()">&times;</span>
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
                <div class="" style="display: none">
                    <div class="custom-group-info">
                        <div class="custom-slider-container">
                            <div class="custom-slider">
                                <div class="custom-slider-rail"></div>
                                <div class="custom-slider-track custom-slider-track-1" style="left: 0%; width: 100%;">
                                </div>
                                <div aria-valuemax="2000000" aria-valuemin="0" aria-valuenow="0" class="custom-slider-handle custom-slider-handle-1" role="slider"
                                    style="left: 0%;" tabindex="0">
                                </div>
                                <div aria-valuemax="2000000" aria-valuemin="0" aria-valuenow="2000000" class="custom-slider-handle custom-slider-handle-2" role="slider"
                                    style="left: 100%;" tabindex="0">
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

            <div>
                <button class="close-button" onclick="closeFilterModal()">Xem 36 chuyến</button>
                <button class="close-button" onclick="closeFilterModal()">Xóa Lọc</button>
            </div>
        </div>

    </div>
    <!-- ///////// sắp xếp/////////// -->
    <div class="modal" id="sortModal">
        <div class="modal-content-1">
            <span class="close" onclick="closeSortModal()">&times;</span>
            <h2>Sắp xếp</h2>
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
            <button class="close-button" onclick="closeSortModal()">Đóng</button>
        </div>
    </div>

    <!-- Modal cảnh báo -->
    <div aria-hidden="true" aria-labelledby="modals-warningLabel" class="modal fade" id="modals-warning" tabindex="-1">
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

    <!-- Modal cảnh báo -->
    <div aria-hidden="true" aria-labelledby="modals-warningLabel" class="modal fade" id="modals-warning-min" tabindex="-1">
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
    <script src="{{ asset('js/search_component.js') }}"></script>

    <script>
        // lọc//
        function openFilterModal() {
            document.getElementById("filterModal").style.display = "block";
        }

        function closeFilterModal() {
            document.getElementById("filterModal").style.display = "none";
        }

        function openSortModal() {
            document.getElementById("sortModal").style.display = "block";
        }

        function closeSortModal() {
            document.getElementById("sortModal").style.display = "none";
        }

        window.onclick = function(event) {
            if (event.target == document.getElementById("filterModal")) {
                closeFilterModal();
            } else if (event.target == document.getElementById("sortModal")) {
                closeSortModal();
            }
        }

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
                localStorage.removeItem('listSeatChoosed');
                let carriage = $(this);
                $(".wrap-coupon-train").removeClass('active');
                carriage.addClass('active');
                let trainId = carriage.data('train-id');
                let carriageNumber = carriage.data('carriage-number') ?? 0;
                let carriageName = carriage.data('carriage-name-app') ?? "ALT";
                let carriageType = carriage.data('carriage-type-app') ?? 0;

                let carriageId = carriage.data('physical-carriage-id');
                console.log(trainId, carriageId);
                $(`.card-body-train #template-seat-${trainId}`).html(`
                    <div class="d-flex w-100 h-100 justify-content-center align-items-center">
                        <div class="spinner-grow" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                `);
                // /api/info/tau-hoa/seat-map
                $.ajax({
                    url: `/api/info/tau-hoa/seat-map?carriage_number=${carriageNumber}&carriage_type_app=${carriageType}&carriage_name_app=${carriageName}`,
                    type: 'POST',
                    data: {
                        trainId,
                        carriageId,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        $(`.card-body-train #template-seat-${trainId}`).html(response.dataHTML);
                    },
                    error: function(xhr, status, error) {
                        alert('Đã xảy ra lỗi: ' + error);
                    }
                });

            });

            $('[id^="ticket-step-collapse-"]').on('hidden.bs.collapse', function() {
                const collapseElement = $(this);
                const loadSeatEl = collapseElement.find('.container-steps-train');
                collapseElement.find('.wrap-coupon-train.active').removeClass('active');
                loadSeatEl.html('<p class="fw-bold">Vui lòng chọn khoang tàu</p>');
            });
        });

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

        // Train item func
        function toggleCollapse(button) {
            let targetSelector = button.getAttribute('data-bs-target');
            let $currentCollapse = $(targetSelector);
            // Chon chuyen
            if (targetSelector.includes('ticket-step-collapse')) {
                $currentCollapse.on('shown.bs.collapse', function() {
                    button.innerHTML = `<span class="text-chooseeTrip">Đóng</span>`;
                });
                $currentCollapse.on('hidden.bs.collapse', function() {
                    button.innerHTML = `<span class="text-chooseeTrip">Chọn chuyến</span>`;
                });
            }

            $('.collapse.show').not($currentCollapse).collapse('hide');
            $currentCollapse.collapse('toggle');
        }

        let dataSeat = {};
        let currentStep = 1;
        // Submit form data
        function navigateStep(direction, key) {
            let listSeatChoosed = JSON.parse(localStorage.getItem('listSeatChoosed')) || {};
            const selectedSeats = Object.keys(listSeatChoosed);

            // Hiển thị cảnh báo nếu không có ghế nào được chọn
            if (selectedSeats.length < 1) {
                $('#modals-warning-min').modal('show');
                return; // Dừng nếu không có ghế nào được chọn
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

            const csrfToken = $('meta[name="csrf-token"]')
                .attr('content');
            form.append($('<input>', {
                type: 'hidden',
                name: '_token',
                value: csrfToken
            }));
            // console.log("tripCode: ", dataSeat);
            // localStorage.removeItem('listSeatChoosed');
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
            // Định dạng số với hai chữ số thập phân và dấu phẩy phân cách hàng nghìn
            return amount.toLocaleString('vi-VN', {
                style: 'decimal',
                minimumFractionDigits: 3,
                maximumFractionDigits: 3
            }) + 'đ';
        }
    </script>

    <script src="{{ asset('js/sort_train.js') }}"></script>
@endpush
