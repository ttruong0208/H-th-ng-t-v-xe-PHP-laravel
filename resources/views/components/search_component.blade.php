<ul class="nav nav-pills nav-airline" id="pills-tab" role="tablist">

    {{-- tab vé máy bay --}}
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ $key == 2 ? 'active' : '' }}" id="pills-plane-tab" data-bs-toggle="pill" data-bs-target="#pills-plane" type="button"
            role="tab" aria-controls="pills-plane" aria-selected="{{ $key == 2 ? 'true' : 'false' }}"><i class="fa fa-plane"
                aria-hidden="true"></i> <span>Máy
                bay</span></button>
    </li>

    {{-- tab vé xe khách --}}
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ $key == 1 ? 'active' : '' }}" id="pills-bus-tab" data-bs-toggle="pill" data-bs-target="#pills-bus" type="button"
            role="tab" aria-controls="pills-bus" aria-selected="{{ $key == 1 ? 'true' : 'false' }}"><i class="fa-solid fa-bus-simple"></i>
            <span>Xe
                khách</span></button>
    </li>

    {{-- tab vé tàu --}}
    {{-- <li class="nav-item" role="presentation">
        <button class="nav-link {{ $key == 3 ? 'active' : '' }}" id="pills-train-tab" data-bs-toggle="pill"
            data-bs-target="#pills-train" type="button" role="tab" aria-controls="pills-train" aria-selected="{{ $key == 3 ? 'true' : 'false' }}"><i
                class="fa fa-train" aria-hidden="true"></i> <span>Tàu hỏa</span></button>
    </li> --}}

    {{-- tab vé sunworld --}}
    <li class="nav-item" role="presentation">
        <button disabled class="nav-link {{ $key == 4 ? 'active' : '' }} position-relative" id="pills-sunworld-tab" data-bs-target="#pills-sunworld" type="button"
            role="tab" aria-controls="pills-sunworld" aria-selected="{{ $key == 4 ? 'true' : 'false' }}">
            <i class="fa-solid fa-mountain-sun"></i> <span>Sun World</span>
            <span class="badge text-bg-warning position-absolute top-0 start-100 translate-middle">Sắp mở bán</span>
        </button>
    </li>

</ul>
<div class="tab-content" id="pills-tabContent">

    {{-- tab vé máy bay --}}
    <div class="tab-pane fade {{ $key == 2 ? 'show active' : '' }}" id="pills-plane" role="tabpanel" aria-labelledby="pills-plane-tab" tabindex="0">
        <div class="ant-row-flex search-widget-inner-content">
            {{-- @include('plane.plane_template') --}}
        </div>
    </div>

    {{-- tab vé xe khách --}}
    @if (Route::currentRouteName() != 'home' && $key == 1)
        <div class="tab-pane fade p-3 {{ $key == 1 ? 'show active' : '' }}" id="pills-bus" role="tabpanel" aria-labelledby="pills-bus-tab"
            tabindex="0">
            <div class="ant-row-flex search-widget-inner-content">
                <div class="left-ant-row-flex">
                    <div class="wrap-left-ant-row-flex" style="position: relative;">
                        <div class="departure-bus-flex flex-sum-left">
                            <div class="custom-input-col custom-bus-from-input-col w-100">
                                <div class="custom-select-wrapper custom-bus-from-select-wrapper">
                                    <div class="custom-select-container custom-bus-from-select w-100">
                                        <div class="custom-input-container select-slim select-from-input">
                                            <div class="custom-icon-container">
                                                <img class="custom-pickup-icon"
                                                    src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/pickup_vex_blue_24dp.svg" alt="pickup-icon"
                                                    width="24" height="24">
                                            </div>
                                            <div class="custom-input-section">
                                                <input type="text" id="bus_from" hidden value="{!! $params->busFrom->id ?? '' !!}" />
                                                <select class="bus_from_input" id="bus_from_input">
                                                    <option data-placeholder="true"></option>
                                                    @foreach ($list_areas as $city)
                                                        <option value="{{ $city['id'] }}" data-name="{{ $city['name'] }}">{{ $city['name'] }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <ul class="custom-dropdown-menu bus-dropdown-menu">
                                            <li class="custom-dropdown-item-group custom-dropdown-item-group-xe-tau">
                                                <ul class="custom-dropdown-item-list" id="dropdown_list_bus_from">
                                                </ul>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="custom-swap-container" id="bus_swap_button">
                                <div class="custom-switch-icon-container">
                                    <i class="fa fa-exchange" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="destination-bus-flex flex-sum-left">
                            <div class="custom-input-col custom-bus-to-input-col w-100">
                                <div class="custom-select-wrapper custom-bus-to-select-wrapper">
                                    <div class="custom-select-container custom-bus-to-select w-100">
                                        <div class="custom-input-container select-slim select-to-input w-100">
                                            <div class="custom-icon-container">
                                                <i class="fa-solid fa-location-dot"></i>
                                            </div>
                                            <div class="custom-input-section">
                                                <input type="text" id="bus_to" hidden value="{!! $params->busTo->id ?? '' !!}" />
                                                <select class="bus_to_input" id="bus_to_input">
                                                    <option data-placeholder="true"></option>
                                                    @foreach ($list_areas as $city)
                                                        <option value="{{ $city['id'] }}" data-name="{{ $city['name'] }}">{{ $city['name'] }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <ul class="custom-dropdown-menu bus-dropdown-menu">
                                            <li class="custom-dropdown-item-group custom-dropdown-item-group-xe-tau">
                                                <ul class="custom-dropdown-item-list" id="dropdown_list_bus_to">
                                                </ul>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="departure-bus-date flex-sum-left">
                            <i class="fa fa-calendar" aria-hidden="true"></i> <input type="text" class="date-input date-default-input"
                                id="bus_date_to" placeholder="Chọn ngày bắt đầu" autocomplete="off">
                        </div>
                        <div class="departure-bus-date-right flex-sum-left">
                            <i class="fa fa-plus" aria-hidden="true"></i> <input type="text" class="date-input data-add-input"
                                id="bus_date_from" placeholder="Thêm ngày về" autocomplete="off">
                        </div>
                    </div>
                </div>
                <div class="right-search-widget-inner-content">
                    <button id="bus_search">Tìm kiếm</button>
                </div>
            </div>
        </div>
    @endif

    {{-- tab vé tàu --}}
    @if (Route::currentRouteName() != 'home' && $key == 3)
        <div class="tab-pane fade p-3 {{ $key == 3 ? 'show active' : '' }}" id="pills-train" role="tabpanel" aria-labelledby="pills-train-tab"
            tabindex="0">
            <div class="ant-row-flex search-widget-inner-content">
                <div class="left-ant-row-flex">
                    <div class="wrap-left-ant-row-flex" style="position: relative;">
                        <div class="departure-train-flex flex-sum-left">
                            <div class="custom-input-col custom-train-from-input-col w-100">
                                <div class="custom-select-wrapper custom-train-from-select-wrapper">
                                    <div class="custom-select-container custom-train-from-select">
                                        <div class="custom-input-container select-slim select-from-input">
                                            <div class="custom-icon-container">
                                                <img class="custom-pickup-icon"
                                                    src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/pickup_vex_blue_24dp.svg" alt="pickup-icon"
                                                    width="24" height="24">
                                            </div>
                                            <div class="custom-input-section">
                                                <input type="text" id="train_from" hidden value="{!! $params->trainFrom->station_code ?? '' !!}" />
                                                <select class="train_from_input" id="train_from_input">
                                                    <option data-placeholder="true"></option>
                                                    @foreach ($list_areas_train as $station)
                                                        <option value="{{ $station['station_code'] }}" data-name="{{ $station['station_name'] }}">
                                                            {{ $station['station_code'] }} -
                                                            {{ $station['station_name'] }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <ul class="custom-dropdown-menu train-dropdown-menu">
                                            <li class="custom-dropdown-item-group custom-dropdown-item-group-xe-tau">
                                                <ul class="custom-dropdown-item-list" id="dropdown_list_train_from">
                                                </ul>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="custom-swap-container" id="train_swap_button">
                                <div class="custom-switch-icon-container">
                                    <i class="fa fa-exchange" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="destination-train-flex flex-sum-left">
                            <div class="custom-input-col custom-train-to-input-col w-100">
                                <div class="custom-select-wrapper custom-train-to-select-wrapper">
                                    <div class="custom-select-container custom-train-to-select">
                                        <div class="custom-input-container select-slim select-to-input w-100">
                                            <div class="custom-icon-container">
                                                <i class="fa-solid fa-location-dot"></i>
                                            </div>
                                            <div class="custom-input-section">
                                                <input type="text" id="train_to" hidden value="{!! $params->trainTo->station_code ?? '' !!}" />
                                                <select class="train_to_input" id="train_to_input">
                                                    <option data-placeholder="true"></option>
                                                    @foreach ($list_areas_train as $station)
                                                        <option value="{{ $station['station_code'] }}" data-name="{{ $station['station_name'] }}">
                                                            {{ $station['station_code'] }} -
                                                            {{ $station['station_name'] }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <ul class="custom-dropdown-menu train-dropdown-menu">
                                            <li class="custom-dropdown-item-group custom-dropdown-item-group-xe-tau">
                                                <ul class="custom-dropdown-item-list" id="dropdown_list_train_to">
                                                </ul>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="departure-train-date flex-sum-left">
                            <i class="fa fa-calendar" aria-hidden="true"></i>
                            <input type="text" id="train_date_to" {{-- value="{!! $params->dateToTrain ?? '' !!}" --}} class="date-input date-default-train"
                                placeholder="Chọn ngày bắt đầu">
                        </div>
                        {{-- <div class="departure-train-date-right flex-sum-left">
                            <i class="fa fa-plus" aria-hidden="true"></i>
                            <input type="text" id="train_date_from" class="date-input date-add-train"
                                placeholder="Thêm ngày về" disabled>
                        </div> --}}
                    </div>
                </div>
                <div class="right-search-widget-inner-content">
                    <button id="train_search">Tìm kiếm</button>
                </div>
            </div>
            {{-- Block select User --}}
            <div class="block-search-user">
                <div class="user-component">
                    <div class="select-user">
                        <div class="icon-user-train">
                            <img class="passenger-icon lazyloaded"
                                data-src="https://storage.googleapis.com/goyolo-uat/images/SeoVexImprove/people.svg"
                                src="https://storage.googleapis.com/goyolo-uat/images/SeoVexImprove/people.svg" alt="passenger-icon" width="24"
                                height="24">
                        </div>
                        <div class="block-user me-1 ms-2">
                            <div id="total-user" class="me-1">1</div> Hành khách
                        </div>
                        <div class="icon-arrow">
                            <img src="{{ asset('/template/admin/assets/images/icons/ic_down_arrow.svg') }} " alt="Icon">
                        </div>
                    </div>
                    <div class="user-block-items pb-4">
                        <div class="mb-4 render_users">
                            {{-- Render data here --}}
                        </div>
                        {{-- close button --}}
                        <div class="icon-close">
                            <i class="fa-solid fa-circle-xmark"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- tab vé sunworld --}}
    <div class="banner-sunworld tab-pane fade p-3 {{ $key == 4 ? 'show active' : '' }}" id="pills-sunworld" role="tabpanel"
        aria-labelledby="pills-sunworld-tab" tabindex="0">
        <div class=" search-widget-inner-content">
            <div class="sw-search-box search-sunworld1 p-3 rounded-3 shadow-sm bg-white border">
                <div class="d-flex flex-wrap align-items-end gap-3 w-100 search-sunworld1-inner">
                    {{-- Địa điểm --}}
                    <div class="sw-form-group sw-lg sw-lg-tin">
                        <label class="form-label mb-1">Địa điểm</label>
                        <select class="form-select" id="sw_location">
                            {{-- Kiểm tra nếu result không rỗng thì tiến hành foreach render dữ liệu --}}
                            @if (!empty($result))
                                @foreach ($result as $item)
                                    <option value="{{ $item['code'] }}">{{ $item['name'] }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    {{-- Ngày đi --}}
                    <div class="sw-form-group sw-lg sw-lg-tin">
                        <label class="form-label mb-1">Ngày đi</label>
                        <input type="text" class="form-control date-input sw-data-input" id="sw_date" placeholder="Chọn ngày"
                            autocomplete="off">
                    </div>

                    <div class="div-nl-te">
                        {{-- Người lớn --}}
                        <div class="sw-form-group sw-sm div-nl">
                            <label class="form-label mb-1">Người lớn</label>
                            <div class="sw-input-group">
                                <button class="sw-btn-minus" data-target="adult">-</button>
                                <input type="text" class="sw-quantity" id="adult" value="1" readonly>
                                <button class="sw-btn-plus" data-target="adult">+</button>
                            </div>
                        </div>

                        {{-- Trẻ em --}}
                        <div class="sw-form-group sw-sm">
                            <label class="form-label mb-1">Trẻ em</label>
                            <div class="sw-input-group">
                                <button class="sw-btn-minus" data-target="child">-</button>
                                <input type="text" class="sw-quantity" id="child" value="0" readonly>
                                <button class="sw-btn-plus" data-target="child">+</button>
                            </div>
                        </div>
                    </div>

                    {{-- Nút tìm kiếm --}}
                    <div class="sw-form-group sw-btn">
                        <button type="submit" class="btn btn-primary fw-bold px-4" id="sw_search">Tìm kiếm</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-center">
            <div class="card shadow-lg p-2 w-100 w-lg-50">
                <div class="card-body">
                    <form action="{{ route('sunworld.index') }}" method="GET">
                        <div class="order-search-row row g-2">
                            <div class="col-12 col-lg-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control input-order" id="order_code" name="order_code" required>
                                    <label for="order_code">Nhập mã đơn hàng <span class="text-danger">*</span></label>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="customerEmail" name="customer_email" required>
                                    <label for="customerEmail">Nhập email <span class="text-danger">*</span></label>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end mt-1 mt-md-3">
                            <button type="submit" class="btn-search-order btn btn-primary fw-semibold w-100 w-lg-auto">Tìm kiếm đơn hàng</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    {{-- end tab vé sunworld --}}

</div>

@push('page-scripts')
    {{-- <script src="{{ asset('js/search_train_user.js') }}"></script> --}}
    <script>
        let apiUrl = "{{ route('sunworld.product.get') }}";
    </script>
    <script src="{{ asset('js/search_sunworld.js') }}"></script>
    <script>
        $(document).ready(function() {
            const tabRoutes = {
                'pills-plane-tab': '/',
                'pills-bus-tab': '/route-search/xe-khach',
                'pills-train-tab': '/route-search/tau-hoa',
                'pills-sunworld-tab': '/route-search/sunworld',
            };

            // Gắn 1 sự kiện duy nhất cho tất cả các nút tab
            $(document).on('click', 'button.nav-link', function(e) {
                const tabId = $(this).attr('id');
                const targetPath = tabRoutes[tabId];

                if (targetPath) {
                    e.preventDefault();

                    const currentPath = window.location.pathname;

                    // Nếu đường dẫn hiện tại khác thì chuyển hướng
                    if (currentPath !== targetPath) {
                        window.location.href = targetPath;
                    }
                }
            });
        });
    </script>
@endpush
