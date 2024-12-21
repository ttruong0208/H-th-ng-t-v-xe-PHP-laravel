<ul class="nav nav-pills nav-airline" id="pills-tab" role="tablist">
    <li class="nav-item" role="presentation">
        <button aria-controls="pills-plane" aria-selected="{{ $key == 2 ? 'true' : 'false' }}" class="nav-link {{ $key == 2 ? 'active' : '' }}" data-bs-target="#pills-plane"
            data-bs-toggle="pill" id="pills-plane-tab" role="tab" type="button"><i aria-hidden="true" class="fa fa-plane"></i> <span>Máy bay</span></button>
    </li>
    @if (Route::currentRouteName() != 'home.index')
        <li class="nav-item" role="presentation">
            <button aria-controls="pills-bus" aria-selected="{{ $key == 1 ? 'true' : 'false' }}" class="nav-link {{ $key == 1 ? 'active' : '' }}" data-bs-target="#pills-bus"
                data-bs-toggle="pill" id="pills-bus-tab" role="tab" type="button"><i class="fa-solid fa-bus-simple"></i> <span>Xe khách</span></button>
        </li>
        <li class="nav-item" role="presentation">
            <button aria-controls="pills-train" aria-selected="{{ $key == 3 ? 'true' : 'false' }}" class="nav-link {{ $key == 3 ? 'active' : '' }}" data-bs-target="#pills-train"
                data-bs-toggle="pill" id="pills-train-tab" role="tab" type="button"><i aria-hidden="true" class="fa fa-train"></i> <span>Tàu hỏa</span></button>
        </li>
    @else
        <li class="nav-item" role="presentation">
            <a aria-controls="pills-bus" class="nav-link" href="/route-search/xe-khach" id="pills-bus-tab" role="tab">
                <i class="fa-solid fa-bus-simple"></i> <span>Xe khách</span>
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a aria-controls="pills-train" class="nav-link" href="/route-search/tau-hoa" id="pills-train-tab" role="tab">
                <i aria-hidden="true" class="fa fa-train"></i> <span>Tàu hỏa</span>
            </a>
        </li>
    @endif
</ul>
<div class="tab-content" id="pills-tabContent">
    <div aria-labelledby="pills-plane-tab" class="tab-pane fade {{ $key == 2 ? 'show active' : '' }}" id="pills-plane" role="tabpanel" tabindex="0">
        <div class="ant-row-flex search-widget-inner-content">
            <div class="sbay-widget-search"></div>
        </div>
    </div>
    @if (Route::currentRouteName() != 'home.index')
        <div aria-labelledby="pills-bus-tab" class="tab-pane fade {{ $key == 1 ? 'show active' : '' }}" id="pills-bus" role="tabpanel" tabindex="0">
            <div class="ant-row-flex search-widget-inner-content">
                <div class="left-ant-row-flex">
                    <div class="wrap-left-ant-row-flex" style="position: relative;">
                        <div class="departure-bus-flex flex-sum-left">
                            <div class="custom-input-col custom-bus-from-input-col w-100">
                                <div class="custom-select-wrapper custom-bus-from-select-wrapper">
                                    <div class="custom-select-container custom-bus-from-select w-100">
                                        <div class="custom-input-container select-slim select-from-input">
                                            <div class="custom-icon-container">
                                                <img alt="pickup-icon" class="custom-pickup-icon" height="24"
                                                    src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/pickup_vex_blue_24dp.svg" width="24">
                                            </div>
                                            <div class="custom-input-section">
                                                <input hidden id="bus_from" type="text" value="{!! $params->busFrom->id ?? '' !!}" />
                                                <select class="bus_from_input" id="bus_from_input">
                                                    <option data-placeholder="true"></option>
                                                    @foreach ($list_areas as $city)
                                                        <option data-name="{{ $city['name'] }}" value="{{ $city['id'] }}">{{ $city['name'] }}</option>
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
                                    <i aria-hidden="true" class="fa fa-exchange"></i>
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
                                                <input hidden id="bus_to" type="text" value="{!! $params->busTo->id ?? '' !!}" />
                                                <select class="bus_to_input" id="bus_to_input">
                                                    <option data-placeholder="true"></option>
                                                    @foreach ($list_areas as $city)
                                                        <option data-name="{{ $city['name'] }}" value="{{ $city['id'] }}">{{ $city['name'] }}</option>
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
                            <i aria-hidden="true" class="fa fa-calendar"></i> <input autocomplete="off" class="date-input date-default-input" id="bus_date_to"
                                placeholder="Chọn ngày bắt đầu" type="text">
                        </div>
                        <div class="departure-bus-date-right flex-sum-left">
                            <i aria-hidden="true" class="fa fa-plus"></i> <input autocomplete="off" class="date-input data-add-input" id="bus_date_from"
                                placeholder="Thêm ngày về" type="text">
                        </div>
                    </div>
                </div>
                <div class="right-search-widget-inner-content">
                    <button id="bus_search">Tìm kiếm</button>
                </div>
            </div>
        </div>
        <div aria-labelledby="pills-train-tab" class="tab-pane fade {{ $key == 3 ? 'show active' : '' }}" id="pills-train" role="tabpanel" tabindex="0">
            <div class="ant-row-flex search-widget-inner-content">
                <div class="left-ant-row-flex">
                    <div class="wrap-left-ant-row-flex" style="position: relative;">
                        <div class="departure-train-flex flex-sum-left">
                            <div class="custom-input-col custom-train-from-input-col w-100">
                                <div class="custom-select-wrapper custom-train-from-select-wrapper">
                                    <div class="custom-select-container custom-train-from-select">
                                        <div class="custom-input-container select-slim select-from-input">
                                            <div class="custom-icon-container">
                                                <img alt="pickup-icon" class="custom-pickup-icon" height="24"
                                                    src="https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/pickup_vex_blue_24dp.svg" width="24">
                                            </div>
                                            <div class="custom-input-section">
                                                <input hidden id="train_from" type="text" value="{!! $params->trainFrom->station_code ?? '' !!}" />
                                                <select class="train_from_input" id="train_from_input">
                                                    <option data-placeholder="true"></option>
                                                    @foreach ($list_areas_train as $station)
                                                        <option data-name="{{ $station['station_name'] }}" value="{{ $station['station_code'] }}">
                                                            {{ $station['station_code'] }} - {{ $station['station_name'] }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <ul class="custom-dropdown-menu train-dropdown-menu">
                                            <li class="custom-dropdown-item-group custom-dropdown-item-group-xe-tau">
                                                <ul class="custom-dropdown-item-list" id="dropdown_list_train_from"></ul>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="custom-swap-container" id="train_swap_button">
                                <div class="custom-switch-icon-container">
                                    <i aria-hidden="true" class="fa fa-exchange"></i>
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
                                                <input hidden id="train_to" type="text" value="{!! $params->trainTo->station_code ?? '' !!}" />
                                                <select class="train_to_input" id="train_to_input">
                                                    <option data-placeholder="true"></option>
                                                    @foreach ($list_areas_train as $station)
                                                        <option data-name="{{ $station['station_name'] }}" value="{{ $station['station_code'] }}">
                                                            {{ $station['station_code'] }} - {{ $station['station_name'] }}</option>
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
                            <i aria-hidden="true" class="fa fa-calendar"></i>
                            <input {{-- value="{!! $params->dateToTrain ?? '' !!}" --}} class="date-input date-default-train" id="train_date_to" placeholder="Chọn ngày bắt đầu" type="text">
                        </div>
                        <div class="departure-train-date-right flex-sum-left">
                            <i aria-hidden="true" class="fa fa-plus"></i>
                            <input class="date-input date-add-train" disabled id="train_date_from" placeholder="Thêm ngày về" type="text">
                        </div>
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
                            <img alt="passenger-icon" class="passenger-icon lazyloaded" data-src="https://storage.googleapis.com/goyolo-uat/images/SeoVexImprove/people.svg"
                                height="24" src="https://storage.googleapis.com/goyolo-uat/images/SeoVexImprove/people.svg" width="24">
                        </div>
                        <div class="block-user me-1 ms-2">
                            <div class="me-1" id="total-user">1</div> Hành khách
                        </div>
                        <div class="icon-arrow">
                            <img alt="Icon" src="{{ asset('/template/admin/assets/images/icons/ic_down_arrow.svg') }} ">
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
</div>
@push('page-scripts')
    <script src="{{ asset('js/search_train_user.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#pills-plane-tab').click((event) => {
                // Lấy path hiện tại
                event.preventDefault();
                var currentPath = window.location.pathname;

                // Kiểm tra xem path có phải là "/route-search/may-bay" hay không
                if (currentPath === '/index') {
                    return;
                } else {
                    window.location.href = '/index';
                }
            });

            //
            // $('#pills-train-tab').click((event) => {
            //     event.preventDefault();
            //     // Lấy path hiện tại
            //     var currentPath = window.location.pathname;

            //     // Kiểm tra xem path có phải là "/" hay không
            //     if (currentPath === '/index') {
            //         window.location.href = '/route-search/tau-hoa';
            //     }
            // });

            // //
            // $('#pills-bus-tab').click((event) => {
            //     event.preventDefault();
            //     // Lấy path hiện tại
            //     var currentPath = window.location.pathname;

            //     // Kiểm tra xem path có phải là "/" hay không
            //     if (currentPath === '/index') {
            //         window.location.href = '/route-search/xe-khach';
            //     }
            // });
        })
    </script>
@endpush
