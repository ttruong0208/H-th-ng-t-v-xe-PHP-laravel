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
        <button class="nav-link {{ $key == 4 ? 'active' : '' }} position-relative" id="pills-sunworld-tab" data-bs-target="#pills-sunworld" type="button"
            role="tab" aria-controls="pills-sunworld" aria-selected="{{ $key == 4 ? 'true' : 'false' }}" disabled>
            <i class="fa-solid fa-mountain-sun"></i> <span>Sun World</span>
            <span class="badge text-bg-warning position-absolute top-0 start-100 translate-middle">Bảo trì</span>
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
        <div class="container search-widget-inner-content mb-5">
            <div class="card shadow-orange border-0 rounded-4 overflow-hidden">
                <!-- Tab điều hướng -->
                <div class="card-header bg-orange p-0">
                    <ul class="nav nav-pills nav-fill" id="sunworld-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link text-white active py-3" id="search-ticket-tab" data-bs-toggle="pill"
                                data-bs-target="#search-ticket" type="button" role="tab">
                                <i class="fa-solid fa-ticket-alt me-2"></i>Tìm kiếm vé
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link text-white py-3" id="search-order-tab" data-bs-toggle="pill"
                                data-bs-target="#search-order" type="button" role="tab">
                                <i class="fa-solid fa-magnifying-glass me-2"></i>Tra cứu đơn hàng
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="card-body p-4">
                    <div class="tab-content" id="sunworld-tabContent">
                        <!-- Tab tìm kiếm vé -->
                        <div class="tab-pane fade show active" id="search-ticket" role="tabpanel">
                            <div class="row g-4">
                                <!-- Địa điểm -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label fw-semibold mb-2 fs-6">
                                            <i class="fa-solid fa-map-marker-alt text-orange me-2"></i>Địa điểm
                                        </label>
                                        <select class="form-select border-orange shadow-sm" id="sw_location">
                                            @if (!empty($result))
                                                @foreach ($result as $item)
                                                    <option value="{{ $item['code'] }}">{{ $item['name'] }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>

                                <!-- Ngày đi -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label fw-semibold mb-2 fs-6">
                                            <i class="fa-solid fa-calendar-alt text-orange me-2"></i>Ngày đi
                                        </label>
                                        <input type="text" class="form-control date-input sw-data-input border-orange shadow-sm"
                                            id="sw_date" placeholder="Chọn ngày đi" autocomplete="off">
                                    </div>
                                </div>

                                <!-- Số lượng khách -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label fw-semibold mb-2 fs-6">
                                            <i class="fa-solid fa-users text-orange me-2"></i>Số lượng khách
                                        </label>
                                        <div class="p-2">
                                            <div class="row g-0">
                                                <!-- Người lớn -->
                                                <div class="col-md-4 mb-2 mb-md-0 pe-md-2">
                                                    <div class="d-flex align-items-center border rounded-3 py-2 px-3 bg-white">
                                                        <div class="me-2">
                                                            <i class="fa-solid fa-user text-orange"></i>
                                                        </div>
                                                        <div class="fw-semibold me-auto">Người lớn</div>
                                                        <div class="d-flex align-items-center">
                                                            <button class="btn btn-outline-orange btn-sm rounded-circle sw-btn-minus small-btn" data-target="adult">
                                                                <i class="fa-solid fa-minus"></i>
                                                            </button>
                                                            <span class="mx-2 fw-bold" id="adult-count">1</span>
                                                            <input type="hidden" id="adult" value="1">
                                                            <button class="btn btn-orange btn-sm rounded-circle sw-btn-plus small-btn" data-target="adult">
                                                                <i class="fa-solid fa-plus"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Trẻ em -->
                                                <div class="col-md-4 ps-md-2">
                                                    <div class="d-flex align-items-center border rounded-3 py-2 px-3 bg-white">
                                                        <div class="me-2">
                                                            <i class="fa-solid fa-child text-orange"></i>
                                                        </div>
                                                        <div class="fw-semibold me-auto">Trẻ em</div>
                                                        <div class="d-flex align-items-center">
                                                            <button class="btn btn-outline-orange btn-sm rounded-circle sw-btn-minus small-btn" data-target="child">
                                                                <i class="fa-solid fa-minus"></i>
                                                            </button>
                                                            <span class="mx-2 fw-bold" id="child-count">0</span>
                                                            <input type="hidden" id="child" value="0">
                                                            <button class="btn btn-orange btn-sm rounded-circle sw-btn-plus small-btn" data-target="child">
                                                                <i class="fa-solid fa-plus"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Nút tìm kiếm -->
                                <div class="col-12">
                                    <button type="submit" id="sw_search" class="btn btn-orange btn-lg fw-bold w-100 py-3 shadow-sm fs-6">
                                        <i class="fa-solid fa-search me-2"></i>Tìm kiếm vé
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Tab tra cứu đơn hàng -->
                        <div class="tab-pane fade" id="search-order" role="tabpanel">
                            <form action="{{ route('sunworld.index') }}" method="GET">
                                <div class="row g-4">
                                    <div class="col-12 text-center mb-2">
                                        <h5 class="fw-bold text-orange">
                                            <i class="fa-solid fa-ticket-alt me-2"></i>Tra cứu thông tin đơn hàng
                                        </h5>
                                        <p class="text-muted">Nhập mã đơn hàng và email để kiểm tra thông tin vé đã đặt</p>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control border-orange shadow-sm" id="order_code" name="order_code" required>
                                            <label for="order_code">Mã đơn hàng <span class="text-danger">*</span></label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="email" class="form-control border-orange shadow-sm" id="customerEmail" name="customer_email" required>
                                            <label for="customerEmail">Email <span class="text-danger">*</span></label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-orange btn-lg fw-bold w-100 py-3 shadow-sm fs-6">
                                            <i class="fa-solid fa-search me-2"></i>Tìm kiếm đơn hàng
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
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

<style>
    @keyframes blinkVisible {
        0%, 100% { opacity: 1; visibility: visible; }
        50% { opacity: 0; visibility: hidden; }
    }

    .blink-badge {
        animation: blinkVisible 0.6s step-end infinite;
        font-weight: bold;
    }
</style>
