<div class="trip-Results">
    <div class="wrap-route-return">
        @if (!empty(session('dataSeat')))
            <div class="padding-thongtinchuyendi">
                <div class="card">
                    <div class="card-header bg-orange text-white title-thongtinchuyendi">
                        <h5 class="mb-0">Thông tin vé đi</h5>
                        <div class="gap-2 div-wrap-chon-huy-chuyenve">
                            <button class="btn btn-outline-danger" onclick="cancelReturnRoute()" type="button">Huỷ chuyến về</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="div-thongtinchuyendi">
                            <div class="div-wrap-thongtinchuyendi mb-3">
                                <h6>Thời gian:</h6>
                                <p>{{ formatDateTime(session('dataSeat')['date_to'], 'D, d/m/y', 0, 0, 'vi') }} -
                                    {{ formatDateTime(session('dataSeat')['date_from'], 'D, d/m/y', 0, 0, 'vi') }}</p>
                            </div>
                            <span>-</span>
                            <div class="div-wrap-thongtinchuyendi mb-3">
                                <h6>Chuyến từ:</h6>
                                <p class="text-primary">{{ session('dataSeat')['bus_from_place'] }} - {{ session('dataSeat')['bus_to_place'] }}</p>
                            </div>
                        </div>
                        <div class="div-thongtinchuyendi">
                            <div class="div-wrap-thongtinchuyendi mb-3">
                                <h6>Mã ghế:</h6>
                                <p class="fw-bold text-primary">{{ implode(', ', array_keys(session('dataSeat')['seatData']['seatList'])) }}</p>
                            </div>
                            <span>-</span>
                            <div class="div-wrap-thongtinchuyendi mb-3">
                                <h6>Giá vé:</h6>
                                <p class="fw-bold text-primary">{{ formatCurrency(session('dataSeat')['seatData']['totalFare']) }}</p>
                            </div>
                            <span>-</span>
                            <div class="div-wrap-thongtinchuyendi mb-3">
                                <h6>Số lượng hành khách:</h6>
                                <p>{{ count(session('dataSeat')['seatData']['seatList']) }} người</p>
                            </div>
                        </div>
                        <div class="div-thongtinchuyendi">
                            <div class="div-wrap-thongtinchuyendi">
                                <h6>Điểm đón:</h6>
                                <p class="text-primary">{{ session('dataSeat')['pickup'] ?? session('dataSeat')['transfer'] }}</p>
                            </div>
                            <span>-</span>
                            <div class="div-wrap-thongtinchuyendi">
                                <h6>Điểm trả:</h6>
                                <p class="text-primary">{{ session('dataSeat')['drop_off_info'] ?? session('dataSeat')['drop_off_transfer_info'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
    <div class="result-trips-container">
        <p class="trip-Results-br color--darkness">
            @if(!empty(session('dataSeat')))
            <h4>Chọn chuyến về có {{ $total }} chuyến</h4>
            @else
            <h4>Chọn chuyến đi</h4>
            @endif
        </p>
    </div>
</div>

<div id="routes-container">
    @foreach ($list_routes as $key => $route)
    @php
        $hasDiscount = $route['route']['schedules'][0]['fare']['original'] !== $route['route']['schedules'][0]['fare']['max'];
    @endphp

    <div class="route-item" data-discount="{{ $hasDiscount ? 'true' : 'false' }}">
        @include('bus._bus_item', [
            'route' => $route,
            'dataRoute' => $route['route'],
            'pickupData' => $route['route']['pickup_points'],
            'dropoffData' => $route['route']['dropoff_points'],
            'key' => (string) $key,
        ])
    </div>
    @if ($key == 0)
    <div id="carousel-ads" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
        <div class="carousel-inner mb-3">
            @foreach($sliders as $key => $banner)
            <a href="#" class="carousel-item {{ $key == 0 ? 'active' : ''}}">
                <picture>
                    <source media="(max-width: 600px)"
                        srcset="{{asset('storage/images/slider/'. optional($banner)->slide_path)}}"
                    >
                    <img src="{{asset('storage/images/slider/'. optional($banner)->slide_path)}}">
                </picture>
            </a>
            @endforeach
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carousel-ads"
            data-bs-slide="prev">
            <span aria-hidden="true"><i class="fa-solid fa-chevron-left"></i></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carousel-ads"
            data-bs-slide="next">
            <span aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></span>
        </button>
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carousel-ads" data-bs-slide-to="0" class="active"
                aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carousel-ads" data-bs-slide-to="1"
                aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carousel-ads" data-bs-slide-to="2"
                aria-label="Slide 3"></button>
            <button type="button" data-bs-target="#carousel-ads" data-bs-slide-to="3"
                aria-label="Slide 4"></button>
            <button type="button" data-bs-target="#carousel-ads" data-bs-slide-to="4"
                aria-label="Slide 5"></button>
        </div>
    </div>
    @endif
    @endforeach
</div>
@if ($totalPages > 1)
    <nav class="d-flex justify-content-center">
        <ul class="pagination">
            {{-- Nút Previous --}}
            @if ($currentPage > 1)
                <li class="page-item">
                    <a class="page-link"
                       href="javascript:void(0);"
                       onclick="loadDataSearchBus({{ $currentPage - 1 }}, true)"
                       rel="prev">
                       <i class="fa-solid fa-chevron-left"></i>
                    </a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link"><i class="fa-solid fa-chevron-left"></i></span>
                </li>
            @endif

            @php
                $maxPagesToShow = 3;
                $half = floor($maxPagesToShow / 2);
                $start = $currentPage - $half;
                $end = $currentPage + $half;
                if ($start < 1) {
                    $start = 1;
                    $end = min($maxPagesToShow, $totalPages);
                }

                if ($end > $totalPages) {
                    $end = $totalPages;
                    $start = max($totalPages - $maxPagesToShow + 1, 1);
                }
            @endphp
            @if ($start > 1)
                <li class="page-item">
                    <a class="page-link" href="javascript:void(0);" onclick="loadDataSearchBus(1, true)">1</a>
                </li>
                <li class="page-item disabled">
                    <span class="page-link">...</span>
                </li>
            @endif
            @for ($i = $start; $i <= $end; $i++)
                <li class="page-item {{ $i == $currentPage ? 'active' : '' }}">
                    <a class="page-link"
                       href="javascript:void(0);"
                       onclick="loadDataSearchBus({{ $i }}, true)">{{ $i }}</a>
                </li>
            @endfor
            @if ($end < $totalPages)
                <li class="page-item disabled">
                    <span class="page-link">...</span>
                </li>
                <li class="page-item">
                    <a class="page-link"
                       href="javascript:void(0);"
                       onclick="loadDataSearchBus({{ $totalPages }}, true)">{{ $totalPages }}</a>
                </li>
            @endif
            @if ($currentPage < $totalPages)
                <li class="page-item">
                    <a class="page-link"
                       href="javascript:void(0);"
                       onclick="loadDataSearchBus({{ $currentPage + 1 }}, true)"
                       rel="next">
                       <i class="fa-solid fa-chevron-right"></i>
                    </a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link"><i class="fa-solid fa-chevron-right"></i></span>
                </li>
            @endif
        </ul>
    </nav>
@endif


<script>
    function handleUtilitiesTab(id, seat_template_id) {
        $.ajax({
            method: 'POST',
            url: '{{ route('route.utilities') }}',
            data: {
                id: id,
                seat_template_id: seat_template_id
            },
        }).done((res) => {
            if (Array.isArray(res.data)) {
                res.data.map((el) => {
                    $('#utilities_' + id).empty().append(
                        `<div class="facility-description">
                            <div class="img-name">
                                <img src="//${el.icon_url}"/>
                                <div class="name">${el.name}</div>
                            </div>
                            <div class="description">${el.description}</div>
                        </div>
                        <div class="line-utilities mb-4"></div>`
                    );
                });
            } else {
                console.error("Dữ liệu không hợp lệ:", res);
            }
        });
    }

    function filterDiscountedItems() {
        const routeItems = document.querySelectorAll('.route-item');

        routeItems.forEach(item => {
            const hasDiscount = item.getAttribute('data-discount') === 'true';
            item.style.display = hasDiscount ? 'block' : 'none';
        });
    }

    document.querySelectorAll('.dynamic-filter-container[data-filter="discount"]').forEach(container => {
        container.addEventListener('click', function() {

            filterDiscountedItems();


            document.querySelectorAll('.selection-text').forEach(text => {
                text.style.display = 'none';
            });
            const selectionText = this.querySelector('.selection-text');
            selectionText.style.display = 'inline';


            document.querySelectorAll('.dynamic-filter-Coupon').forEach(label => {
                label.classList.remove('selected');
            });
            this.querySelector('.dynamic-filter-Coupon').classList.add('selected');
        });
    });


    document.querySelectorAll('.dynamic-filter-container[data-filter="no-discount"]').forEach(container => {
        container.addEventListener('click', function() {

        });
    });

    $('.ant-btn-bus').click(function () {
        const id_button = $(this).attr('data-id');
        $('#ticket-button-collapse-'+ id_button).click();
        $('#rating-tab-'+id_button).click();
    })
</script>
