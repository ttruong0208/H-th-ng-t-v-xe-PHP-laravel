@extends('layouts.app')
@section('title', 'Danh sách vé sunworld')
@section('styles')
    <link href="{{ asset_ver('css/styles-sunworld.css') }}" rel="stylesheet">
    <link href="{{ asset_ver('css/mobile-sunworld.css') }}" rel="stylesheet">
    <style>
        .success-icon-circle {
            width: 90px;
            height: 90px;
            border-radius: 50%;
        }

        .success-icon-circle i {
            font-size: 40px;
        }

        .process-timeline {
            position: relative;
        }

        .process-timeline::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 20px;
            right: 20px;
            border-top: 2px dashed #dee2e6;
            z-index: 0;
        }

        .process-step {
            flex: 1;
            text-align: center;
            position: relative;
            z-index: 1;
            padding: 0 10px;
        }

        .step-icon-wrapper {
            margin-bottom: 10px;
        }

        .step-icon {
            width: 40px;
            height: 40px;
            background-color: #f8f9fa;
            border: 2px solid #dee2e6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            color: #6c757d;
        }

        .process-step.active .step-icon {
            background-color: #d1e7dd;
            border-color: #198754;
            color: #198754;
        }

        .step-text {
            font-size: 12px;
            color: #6c757d;
        }

        .process-step.active .step-text {
            color: #198754;
            font-weight: bold;
        }

        #bookingCodeSuccess {
            font-family: monospace;
            letter-spacing: 1px;
            font-size: 28px;
        }

        .order-code-box {
            box-shadow: 0 0 15px rgba(25, 135, 84, 0.1);
        }

        .ticket-number {
            margin-left: 5px;
        }

        .modal-top {
            margin-top: -320px;
        }
    </style>
@endsection

@section('content')
    <!-- Chức năng sắp xếp và thông tin tìm kiếm -->
    <div class="container pt-4">
        <div class="sorting-container mb-4">
            <div class="card rounded-3 shadow-sm">
                <div class="card-header bg-orange text-white py-2">
                    <div class="d-flex align-items-center justify-content-between">
                        <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Kết quả tìm kiếm</h5>
                        <span class="badge bg-light text-orange rounded-pill px-3 py-1">
                            <i class="fas fa-ticket-alt me-1"></i> {{ $pagination['totalCount'] ?? '0' }} vé
                        </span>
                    </div>
                </div>
                <div class="card-body p-3">
                    <form id="sortForm" action="{{ route('sunworld.product.list') }}" method="GET">
                        <input type="hidden" name="q" value="{{ $site ?? 'Sun World' }}">
                        <input type="hidden" name="code" value="{{ $code }}">
                        <input type="hidden" name="date" value="{{ $date }}">
                        <input type="hidden" name="adult" value="{{ $adult }}">
                        <input type="hidden" name="child" value="{{ $child }}">
                        <input type="hidden" id="sortOrder" name="order" value="{{ $order ?? 'asc' }}">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="bg-light rounded-circle p-2">
                                            <i class="fas fa-map-marker-alt text-orange"></i>
                                        </div>
                                    </div>
                                    <div class="ms-3">
                                        <div class="small text-muted">Điểm đến</div>
                                        <div class="fw-bold">{{ $site }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="bg-light rounded-circle p-2">
                                            <i class="fas fa-calendar text-orange"></i>
                                        </div>
                                    </div>
                                    <div class="ms-3">
                                        <div class="small text-muted">Ngày du lịch</div>
                                        <div class="fw-bold">{{ formatDateTime($date, 'd/m/Y') }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="bg-light rounded-circle p-2">
                                            <i class="fas fa-users text-orange"></i>
                                        </div>
                                    </div>
                                    <div class="ms-3">
                                        <div class="small text-muted">Số lượng khách</div>
                                        <div class="fw-bold">
                                            <span class="me-2"><i class="fas fa-user text-primary"></i> {{ $adult }} người
                                                lớn</span>
                                            <span><i class="fas fa-child text-info"></i> {{ $child }} trẻ em</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-3">

                        <div class="d-flex flex-wrap justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <span class="me-2 text-nowrap"><i class="fas fa-sort-amount-down text-orange me-1"></i> Sắp
                                    xếp:</span>
                                <div class="btn-group btn-group-sm">
                                    <button type="button"
                                        class="btn {{ $order == 'asc' ? 'btn-orange' : 'btn-outline-secondary' }}"
                                        onclick="document.getElementById('sortOrder').value='asc';document.getElementById('sortForm').submit();">
                                        <i class="fas fa-sort-amount-up-alt me-1"></i> Thấp đến cao
                                    </button>
                                    <button type="button"
                                        class="btn {{ $order == 'desc' ? 'btn-orange' : 'btn-outline-secondary' }}"
                                        onclick="document.getElementById('sortOrder').value='desc';document.getElementById('sortForm').submit();">
                                        <i class="fas fa-sort-amount-down me-1"></i> Cao đến thấp
                                    </button>
                                </div>
                            </div>

                            <a href="{{ route('sunworld.index') }}" class="btn btn-outline-orange btn-sm mt-2 mt-md-0">
                                <i class="fas fa-search me-1"></i> Tìm kiếm mới
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Hiển thị sản phẩm -->
        <div class="product-container mb-5">
            @if (!empty($products))
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                    @foreach ($products as $item)
                        @php
                            $isCombo = isContainText($item['name'], ['combo', 'CB']);
                            $badgeClass = $isCombo ? 'text-bg-info' : 'text-bg-warning';
                            $iconClass = $isCombo ? 'fa-user-group' : 'fa-user-tag';
                            $badgeText = $isCombo ? 'Combo' : 'Vé lẻ';
                            $typeProductText = match ($item['productType']) {
                                'S1' => 'Nội tỉnh',
                                'S4' => 'MTTN',
                                default => 'Ngoại tỉnh',
                            };
                            $badgeClassProduct = match ($item['productType']) {
                                'S1' => 'text-bg-light',
                                'S4' => 'text-bg-success',
                                default => 'text-bg-dark',
                            };
                        @endphp
                        <div class="col">
                            <div class="card h-100 product-card border-0 shadow-sm hover-shadow">
                                <div class="position-relative">
                                    <img src="{{ getSunworldProductImage($item['site']['code'], $item['name']) }}"
                                        class="card-img-top" alt="{{ $item['name'] }}">
                                    <div class="position-absolute top-0 end-0 m-2">
                                        <span class="badge text-bg-danger">
                                            <i class="fas fa-star me-1"></i> Hot
                                        </span>
                                    </div>
                                    <div class="position-absolute top-0 start-0 m-2">
                                        <span class="badge {{ $badgeClass }}">
                                            <i class="fa-solid {{ $iconClass }} me-1"></i> {{ $badgeText }}
                                        </span>
                                        @if ($item['productType'] != 'S3')
                                            <span class="badge {{ $badgeClassProduct }}">
                                                <i class="fa-solid fa-ticket me-1"></i> {{ $typeProductText }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold">{{ $item['name'] }}</h5>
                                    <div class="d-flex text-muted small">
                                        <span class="me-3"><i class="fas fa-map-marker-alt me-1 text-danger"></i>
                                            {{ $item['site']['name'] ?? $site }}</span>
                                        <span><i class="fas fa-calendar-check me-1 text-primary"></i>
                                            {{ formatDateTime($date, 'd-m-Y') }}</span>
                                    </div>

                                    <div class="text-muted small">
                                        <i class="fas fa-shopping-cart me-1"></i> Đã bán: {{ rand(10, 20) }} vé
                                    </div>

                                    <div class="text-muted small">
                                        @php
                                            $hasRestaurantInfo = !empty($item['restaurantCode']) && !empty($item['restaurantName']);
                                            $showTime = $item['showTime'] ?? '';
                                            $restaurantName = $item['restaurantName'] ?? '';
                                        @endphp

                                        @if ($hasRestaurantInfo)
                                            <i class="fas fa-utensils me-1 text-warning"></i>
                                            <span class="me-2">{{ $showTime }}</span>
                                            <i class="fas fa-store me-1 text-info"></i>
                                            <span>{{ $restaurantName }}</span>
                                        @else
                                            <span class="invisible">placeholder</span>
                                        @endif
                                    </div>

                                    <div class="mt-auto">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <div class="fw-bold text-orange fs-5">
                                                    {{ formatCurrency($item['pricePolicy']['unitPrice']) }}</div>
                                                @if (isset($item['pricePolicy']['publicPrice']) && $item['pricePolicy']['publicPrice'] !== 0 && $item['pricePolicy']['publicPrice'] != $item['pricePolicy']['unitPrice'])
                                                    <div class="text-decoration-line-through text-muted small">
                                                        {{ formatCurrency($item['pricePolicy']['publicPrice']) }}
                                                    </div>
                                                @endif
                                            </div>
                                            <button type="button"
                                                class="btn btn-outline-orange rounded-pill px-5 py-2 choose-performance"
                                                data-performances="{{ json_encode($item['performances'] ?? []) }}"
                                                data-product-id="{{ $item['code'] }}" data-product-name="{{ $item['name'] }}"
                                                data-unit-price="{{ $item['pricePolicy']['unitPrice'] }}"
                                                data-public-price="{{ $item['pricePolicy']['publicPrice'] ?? $item['pricePolicy']['unitPrice'] }}"
                                                data-person-type="{{ $item['personType'] ?? 'ALL' }}"
                                                data-showtime="{{ $item['showTime'] ?? '' }}"
                                                data-restaurant-code="{{ $item['restaurantCode'] ?? '' }}"
                                                data-restaurant-name="{{ $item['restaurantName'] ?? '' }}">
                                                Đặt vé
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Phân trang -->
                <div class="pagination-wrapper my-4">
                    @if ($pagination['pageCount'] > 1)
                        <nav aria-label="Page navigation">
                            <ul class="pagination justify-content-center flex-wrap">
                                <!-- Nút previous -->
                                <li class="page-item {{ $pagination['current'] <= 1 ? 'disabled' : '' }}">
                                    <a class="page-link rounded-circle mx-1"
                                        href="{{ route('sunworld.product.list', array_merge(request()->query(), ['page' => $pagination['current'] - 1])) }}"
                                        aria-label="Previous">
                                        <i class="fas fa-chevron-left small"></i>
                                    </a>
                                </li>

                                <!-- Các nút trang -->
                                @php
                                    $startPage = max(1, min($pagination['current'] - 1, $pagination['pageCount'] - 3));
                                    $endPage = min($pagination['pageCount'], max($pagination['current'] + 1, 4));
                                    if ($endPage - $startPage < 2) {
                                        $endPage = min($pagination['pageCount'], $startPage + 2);
                                        $startPage = max(1, $endPage - 2);
                                    }
                                @endphp

                                <!-- Trang đầu tiên -->
                                @if ($startPage > 1)
                                    <li class="page-item">
                                        <a class="page-link rounded-circle mx-1"
                                            href="{{ route('sunworld.product.list', array_merge(request()->query(), ['page' => 1])) }}">1</a>
                                    </li>
                                    @if ($startPage > 2)
                                        <li class="page-item disabled">
                                            <span class="page-link border-0 bg-transparent">...</span>
                                        </li>
                                    @endif
                                @endif

                                <!-- Các trang giữa -->
                                @for ($i = $startPage; $i <= $endPage; $i++)
                                    <li class="page-item {{ $pagination['current'] == $i ? 'active' : '' }}">
                                        <a class="page-link rounded-circle mx-1 {{ $pagination['current'] == $i ? 'bg-orange border-orange' : '' }}"
                                            href="{{ route('sunworld.product.list', array_merge(request()->query(), ['page' => $i])) }}">{{ $i }}</a>
                                    </li>
                                @endfor

                                <!-- Trang cuối -->
                                @if ($endPage < $pagination['pageCount'])
                                    @if ($endPage < $pagination['pageCount'] - 1)
                                        <li class="page-item disabled">
                                            <span class="page-link border-0 bg-transparent">...</span>
                                        </li>
                                    @endif
                                    <li class="page-item">
                                        <a class="page-link rounded-circle mx-1"
                                            href="{{ route('sunworld.product.list', array_merge(request()->query(), ['page' => $pagination['pageCount']])) }}">{{ $pagination['pageCount'] }}</a>
                                    </li>
                                @endif

                                <!-- Nút next -->
                                <li class="page-item {{ $pagination['current'] >= $pagination['pageCount'] ? 'disabled' : '' }}">
                                    <a class="page-link rounded-circle mx-1"
                                        href="{{ route('sunworld.product.list', array_merge(request()->query(), ['page' => $pagination['current'] + 1])) }}"
                                        aria-label="Next">
                                        <i class="fas fa-chevron-right small"></i>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    @endif
                </div>
            @else
                <div class="alert alert-warning text-center my-5 shadow-sm rounded-3">
                    <div class="py-4">
                        <i class="fas fa-exclamation-circle fa-3x text-warning mb-3"></i>
                        <h5>Không tìm thấy sản phẩm nào phù hợp</h5>
                        <p class="mb-0">Vui lòng thử lại với tiêu chí tìm kiếm khác.</p>
                        <div class="mt-3">
                            <a href="{{ route('sunworld.index') }}" class="btn btn-outline-orange px-4 py-2">
                                <i class="fas fa-search me-2"></i>Tìm kiếm mới
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Booking Modal -->
    <div class="modal fade" id="bookingModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-orange text-white">
                    <h5 class="modal-title" id="bookingModalLabel"><i class="fas fa-ticket-alt me-2"></i>Đặt vé</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <!-- Step Indicator -->
                    <div class="booking-steps mb-4">
                        <div class="d-flex align-items-center justify-content-center position-relative">
                            <div class="step-item d-flex flex-column align-items-center active" id="step1">
                                <div class="step-number d-flex align-items-center justify-content-center">1</div>
                                <div class="step-title mt-2">Chọn vé</div>
                            </div>
                            <div class="step-line flex-grow-1 mx-2"></div>
                            <div class="step-item d-flex flex-column align-items-center" id="step2">
                                <div class="step-number d-flex align-items-center justify-content-center">2</div>
                                <div class="step-title mt-2">Nhập thông tin</div>
                            </div>
                        </div>
                    </div>

                    <form id="ticketBookingForm" action="{{ route('sunworld.booking.create') }}" method="POST">
                        @csrf
                        <input type="hidden" id="selectedProductId" name="productId">
                        <input type="hidden" id="selectedPerformanceId" name="performanceId">

                        <!-- Step 1: Ticket Selection -->
                        <div id="ticketSelectionStep">
                            <!-- Performance Selection -->
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark d-flex align-items-center">
                                    <i class="fas fa-calendar-day text-orange me-2"></i>Ngày mở bán
                                </label>
                                <div class="performance-dates overflow-auto pb-2 mt-3">
                                    <div class="d-flex flex-wrap gap-2" id="performanceList">
                                        <!-- Performance dates will be populated here -->
                                    </div>
                                </div>
                            </div>

                            <!-- Ticket Info -->
                            <div class="ticket-info p-3 rounded bg-light border mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                    <input type="hidden" id="showtime" name="showtime">
                                    <input type="hidden" id="restaurantCode" name="restaurantCode">
                                    <input type="hidden" id="restaurantName" name="restaurantName">
                                    <h3 class="fs-5 mb-0 fw-bold" id="ticketName">Tên vé</h3>
                                    <span class="badge bg-orange rounded-pill px-3 py-1" id="personType">Loại</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="d-flex align-items-start">
                                        <div class="ms-3">
                                            <small class="text-muted d-block"><i class="fas fa-tag text-orange"></i> Giá
                                                vé:</small>
                                            <div class="mt-1">
                                                <span class="text-decoration-line-through text-muted me-2"
                                                    id="originalPrice" hiden>₫0</span>
                                                <span class="fw-bold text-orange fs-5" id="salePrice">₫0</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-start">
                                        <div class="ms-3">
                                            <small class="text-muted d-block"><i
                                                    class="fas fa-map-marker-alt text-orange"></i> Địa điểm:</small>
                                            <div class="fw-bold mt-1" id="siteName">{{ $site }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Quantity Selection -->
                            <div class="quantity-section p-3 rounded bg-light border mb-4">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <label class="fw-bold d-flex align-items-center">
                                            <i class="fas fa-ticket-alt text-orange me-2"></i>Số lượng vé
                                        </label>
                                        <small class="text-muted d-block mt-1" id="validText">Mỗi giao dịch tối đa 10
                                            vé</small>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <button type="button" class="btn btn-outline-orange rounded-circle" id="decreaseBtn"
                                            style="width:40px;height:40px">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <input type="text" class="form-control text-center fw-bold" id="ticketQuantity"
                                            name="quantity" value="1" readonly style="width: 60px">
                                        <button type="button" class="btn btn-outline-orange rounded-circle" id="increaseBtn"
                                            style="width:40px;height:40px">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="quantity-section p-3 rounded bg-light border mb-4">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <label class="fw-bold d-flex align-items-center">
                                            <i class="fas fa-ticket-alt text-orange me-2 "></i>Số lượng vé còn lại: <small
                                                class="text-muted d-block ticket-number remaining-tickets"
                                                id="remaining-tickets">...</small>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Total -->
                            <div class="total-section p-3 rounded border border-orange mb-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h4 class="fs-5 mb-0 fw-bold">Tổng tiền:</h4>
                                    <span class="fs-4 fw-bold text-orange" id="totalAmount">₫0</span>
                                </div>
                            </div>

                            <div class="text-center">
                                <button type="button" id="nextStepBtn"
                                    class="btn btn-outline-orange btn-lg px-5 py-2 rounded-pill fs-6">
                                    <i class="fas fa-arrow-right me-2"></i>Tiếp tục
                                </button>
                                <p id="out-of-stock-msg" style="display: none; color: red;">Hết vé</p>
                            </div>
                        </div>

                        <!-- Step 2: Customer Information -->
                        <div id="customerInfoStep" class="d-none">
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark d-flex align-items-center">
                                    <i class="fas fa-user-edit text-orange me-2"></i>Thông tin người đặt vé
                                </label>
                            </div>

                            <!-- Ticket Summary -->
                            <div class="ticket-summary p-3 rounded bg-light border border-orange mb-4">
                                <h6 class="fw-bold mb-3 text-orange">Chi tiết đơn hàng</h6>
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-ticket-alt text-orange me-2"></i>
                                            <span class="text-muted">Tên vé:</span>
                                        </div>
                                        <div class="ps-4 fw-bold" id="summaryTicketName">-</div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-calendar-check text-orange me-2"></i>
                                            <span class="text-muted">Ngày sử dụng:</span>
                                        </div>
                                        <div class="ps-4" id="summaryUsageDate">-</div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-list-ol text-orange me-2"></i>
                                            <span class="text-muted">Số lượng:</span>
                                        </div>
                                        <div class="ps-4" id="summaryQuantity">-</div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-money-bill-wave text-orange me-2"></i>
                                            <span class="text-muted">Tổng tiền:</span>
                                        </div>
                                        <div class="ps-4 fw-bold text-orange fs-5" id="summaryTotal">-</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Form validation error message -->
                            <div class="alert alert-danger d-none" id="bookingErrorMessage">
                                <i class="fas fa-exclamation-triangle me-2"></i>Vui lòng điền đầy đủ thông tin.
                            </div>
                            @php
                                $user = auth()->user();
                                $isAdmin = $user && $user->role == 2;
                            @endphp

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" id="customerName" name="customerName"
                                            placeholder="Nhập họ tên" value="{{ $isAdmin ? $user->name : '' }}" {{ $isAdmin ? 'readonly' : 'required' }}>
                                        <label for="customerName">Họ và tên <span class="text-danger">*</span></label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="tel" class="form-control" id="customerPhone" name="customerPhone"
                                            placeholder="Nhập số điện thoại"
                                            value="{{ $isAdmin ? ($user->phone ?? '0123456789') : '' }}" {{ $isAdmin ? 'readonly' : 'required' }}>
                                        <label for="customerPhone">Số điện thoại <span class="text-danger">*</span></label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-floating mb-3">
                                        <input type="email" class="form-control" id="customerEmail" name="customerEmail"
                                            placeholder="Nhập email" value="{{ $isAdmin ? $user->email : '' }}" {{ $isAdmin ? 'readonly' : 'required' }}>
                                        <label for="customerEmail">Email <span class="text-danger">*</span></label>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" id="backStepBtn"
                                    class="btn btn-outline-secondary px-4 py-2 rounded-pill">
                                    <i class="fas fa-arrow-left me-2"></i>Quay lại
                                </button>
                                <button type="button" id="submitBookingBtn" class="btn btn-orange px-5 py-2 rounded-pill">
                                    <i class="fas fa-check-circle me-2"></i>Đặt vé
                                </button>
                            </div>
                        </div>

                        <!-- Loading overlay for form submission -->
                        <div id="loadingOverlay"
                            class="d-none position-absolute top-0 start-0 w-100 h-100 bg-white bg-opacity-75 d-flex align-items-center justify-content-center"
                            style="z-index: 1050;">
                            <div class="text-center">
                                <div class="spinner-border text-orange mb-2" style="width: 3rem; height: 3rem;"
                                    role="status">
                                    <span class="visually-hidden">Đang xử lý...</span>
                                </div>
                                <div class="fw-bold text-orange">Đang xử lý đơn hàng của bạn...</div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Thêm modal thông báo đặt vé thành công -->
    @php
        $user = auth()->user();
        $isAdmin = $user && $user->role == 2; // role admin = 2
    @endphp

    <!-- Modal thành công -->
    <div class="modal fade" id="successModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
        aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-success text-white py-3">
                    <h5 class="modal-title" id="successModalLabel">
                        <i class="fas fa-check-double me-2"></i>Đặt {{ $isAdmin ? 'chỗ' : 'hàng' }} thành công
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">
                    <div class="text-center mb-4">
                        <div
                            class="success-icon-circle mb-3 mx-auto bg-success-subtle d-flex align-items-center justify-content-center">
                            <i class="fas fa-check-circle text-success"></i>
                        </div>
                        <h4 class="fw-bold text-success mb-2">Cảm ơn {{ $isAdmin ? 'bạn' : 'quý khách' }}!</h4>
                        <p class="text-dark">
                            {{ $isAdmin ? 'Bạn đã đặt chỗ thành công' : 'Đơn hàng của quý khách đã được tiếp nhận thành công' }}
                        </p>
                    </div>

                    <div class="order-code-box bg-light rounded-3 p-3 text-center mb-4 border border-success">
                        <p class="mb-1 small text-muted">Mã đơn: </p>
                        <h3 id="bookingCodeSuccess" class="fw-bold text-success mb-0"></h3>
                    </div>

                    @if(!$isAdmin)
                        <div class="process-steps mb-4">
                            <h6 class="fw-bold mb-3"><i class="fas fa-tasks me-2 text-success"></i>Quy trình xử lý đơn hàng:
                            </h6>
                            <div class="d-flex process-timeline position-relative">
                                <div class="process-step active">
                                    <div class="step-icon-wrapper">
                                        <div class="step-icon">
                                            <i class="fas fa-file-invoice"></i>
                                        </div>
                                    </div>
                                    <div class="step-text">Tiếp nhận đơn hàng</div>
                                </div>
                                <div class="process-step">
                                    <div class="step-icon-wrapper">
                                        <div class="step-icon">
                                            <i class="fas fa-phone-alt"></i>
                                        </div>
                                    </div>
                                    <div class="step-text">Xác nhận & thanh toán</div>
                                </div>
                                <div class="process-step">
                                    <div class="step-icon-wrapper">
                                        <div class="step-icon">
                                            <i class="fas fa-ticket-alt"></i>
                                        </div>
                                    </div>
                                    <div class="step-text">Xuất vé</div>
                                </div>
                            </div>
                        </div>

                        <div class="customer-notice p-3 bg-light rounded border mb-0">
                            <h6 class="fw-bold text-dark mb-2"><i class="fas fa-info-circle me-2 text-info"></i>Lưu ý quan
                                trọng:</h6>
                            <ul class="list-unstyled mb-0 small text-secondary">
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Bộ phận CSKH sẽ liên hệ
                                    xác nhận đơn hàng.</li>
                                <li class="mb-0"><i class="fas fa-check-circle text-success me-2"></i>Vé sẽ gửi qua email sau
                                    khi thanh toán.</li>
                                <li class="mb-0"><i class="fas fa-check-circle text-success me-2"></i>Hotline: 0968.141.400</li>
                            </ul>
                        </div>
                    @endif
                </div>

                <div class="modal-footer bg-light py-3">
                    @if($isAdmin)
                        <a href="{{ route('admin.booking.sunworld') }}" class="btn btn-outline-primary">
                            <i class="fas fa-list me-1"></i>Xem đơn đã đặt
                        </a>
                    @else
                        <a href="{{ route('sunworld.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-search me-1"></i>Tìm kiếm vé khác
                        </a>
                    @endif

                    <button type="button" class="btn btn-success" data-bs-dismiss="modal">
                        <i class="fas fa-check me-1"></i>Đóng
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Hết Vé -->
    <div class="modal fade" id="outOfStockModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
        aria-labelledby="outOfStockModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow modal-top">
                <div class="modal-header bg-orange text-white py-3">
                    <h5 class="modal-title" id="outOfStockModalLabel">
                        <i class="fas fa-times-circle me-2"></i>Hết vé
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">
                    <div class="text-center mb-4">
                        <div
                            class="success-icon-circle mb-3 mx-auto bg-orange-subtle d-flex align-items-center justify-content-center">
                            <i class="fas fa-times-circle text-orange"></i>
                        </div>
                        <h4 class="fw-bold text-orange mb-2">Rất tiếc, vé đã hết</h4>
                        <p class="text-dark">Hiện tại không còn vé cho sự kiện này. Vui lòng thử lại sau.</p>
                    </div>
                </div>

                <div class="modal-footer bg-light py-3">
                    <button type="button" class="btn btn-orange" data-bs-dismiss="modal" aria-label="Close"
                        onclick="reloadPage()">
                        <i class="fas fa-check me-1"></i>Đóng
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('page-scripts')
    <script>
        $(document).ready(function () {
            // Global variables
            let currentProductData = {};

            // Handle booking button click
            $('.choose-performance').click(function () {
                // Extract product data
                currentProductData = {
                    id: $(this).data('product-id'),
                    name: $(this).data('product-name'),
                    unitPrice: $(this).data('unit-price'),
                    publicPrice: $(this).data('public-price'),
                    performances: $(this).data('performances'),
                    personType: $(this).data('person-type') || 'ALL',
                    showtime: $(this).data('showtime') || '',
                    restaurantCode: $(this).data('restaurant-code') || '',
                    restaurantName: $(this).data('restaurant-name') || '',
                };

                // Set form values and update UI
                initializeBookingModal(currentProductData);

                // Show modal
                $('#bookingModal').modal('show');
            });

            function initializeBookingModal(data) {
                console.log(data);

                // Set basic data
                const siteCode = data.performances?.length > 0 ? data.performances[0].siteCode || "SBD" : "SBD";

                // Set form values
                $('#selectedProductId').val(data.id);
                setSiteCode(siteCode);

                // Update display
                $('#showtime').val(data.showtime);
                $('#restaurantCode').val(data.restaurantCode);
                $('#restaurantName').val(data.restaurantName);
                $('#ticketName').text(data.name);
                $('#personType').text(data.personType);
                if (data.publicPrice != 0) {
                    $('#originalPrice').show();
                    $('#originalPrice').text('₫' + parseFloat(data.publicPrice).toLocaleString('vi-VN'));
                } else {
                    $('#originalPrice').hide();
                }
                $('#salePrice').text('₫' + parseFloat(data.unitPrice).toLocaleString('vi-VN'));

                // Reset UI
                $('#ticketQuantity').val(1);
                updateTotal();
                populatePerformanceDates(data.performances);
                showStep(1);
            }

            function setSiteCode(code) {
                if ($('#siteCode').length === 0) {
                    $('#ticketBookingForm').append(`<input type="hidden" id="siteCode" name="siteCode" value="${code}">`);
                } else {
                    $('#siteCode').val(code);
                }
            }

            // Handle step navigation
            $('#nextStepBtn').click(function () {
                if (!validateStep1()) return;

                // Update summary
                updateSummary();
                showStep(2);
            });

            $('#backStepBtn').click(function () {
                showStep(1);
            });

            function showStep(stepNumber) {
                // Update step indicators
                $('.step-item').removeClass('active');
                $(`#step${stepNumber}`).addClass('active');

                // Show/hide content
                if (stepNumber === 1) {
                    $('#ticketSelectionStep').removeClass('d-none');
                    $('#customerInfoStep').addClass('d-none');
                } else {
                    $('#ticketSelectionStep').addClass('d-none');
                    $('#customerInfoStep').removeClass('d-none');
                }
            }

            function validateStep1() {
                const activePerformance = $('.performance-date.active');
                if (activePerformance.length === 0) {
                    alert('Vui lòng chọn ngày sử dụng');
                    return false;
                }
                return true;
            }

            function updateSummary() {
                const activePerformance = $('.performance-date.active');
                const startDate = activePerformance.data('start-date');
                const endDate = activePerformance.data('end-date');

                // Format date range
                const formattedStartDate = new Date(startDate).toLocaleDateString('vi-VN');
                let dateDisplay = formattedStartDate;
                if (startDate !== endDate) {
                    dateDisplay += ' - ' + new Date(endDate).toLocaleDateString('vi-VN');
                }

                $('#summaryTicketName').text($('#ticketName').text());
                $('#summaryUsageDate').text(dateDisplay);
                $('#summaryQuantity').text($('#ticketQuantity').val());
                $('#summaryTotal').text($('#totalAmount').text());
            }

            // Performance date handling
            function populatePerformanceDates(performances) {
                const performanceList = $('#performanceList');
                performanceList.empty();

                if (performances?.length > 0) {
                    performances.forEach((perf, index) => {
                        const startDate = new Date(perf.startDate);
                        const formattedDate = startDate.toLocaleDateString('vi-VN', {
                            day: '2-digit',
                            month: '2-digit',
                            year: 'numeric'
                        });

                        const dateBtn = $(`
    <button type="button"
    class="btn rounded-pill px-3 py-2 performance-date ${(index === 0 && perf.status == "Active") ? 'active' : ''}"
    data-performance-id="${perf.performanceId}"
    data-start-date="${perf.startDate}"
    data-end-date="${perf.endDate}">
    ${formattedDate}
    </button>
    `);

                        if (index === 0) {
                            $('#selectedPerformanceId').val(perf.performanceId);
                        }

                        performanceList.append(dateBtn);
                    });

                    // Handle date selection
                    $('.performance-date').click(function () {
                        $('.performance-date').removeClass('active');
                        $(this).addClass('active');
                        $('#selectedPerformanceId').val($(this).data('performance-id'));
                    });
                } else {
                    performanceList.html('<div class="alert alert-warning">Không có lịch trình phù hợp</div>');
                }
            }

            // Quantity handlers
            $('#decreaseBtn').click(function () {
                const currentVal = parseInt($('#ticketQuantity').val());
                if (currentVal > 1) {
                    $('#ticketQuantity').val(currentVal - 1);
                    updateTotal();
                }
            });

            $('#increaseBtn').click(function () {
                const currentVal = parseInt($('#ticketQuantity').val());
                if (currentVal < 10) {
                    $('#ticketQuantity').val(currentVal + 1);
                    updateTotal();
                }
            });

            function updateTotal() {
                const quantity = parseInt($('#ticketQuantity').val());
                const priceText = $('#salePrice').text().trim().replace('₫', '').replace(/\./g, '').replace(',', '.');
                const total = parseFloat(priceText) * quantity;
                $('#totalAmount').text('₫' + total.toLocaleString('vi-VN'));
            }

            // Form submission
            $('#submitBookingBtn').click(function () {
                if (!validateForm()) return;
                submitBooking();
            });

            function validateForm() {
                const form = $('#ticketBookingForm');
                if (!form[0].checkValidity()) {
                    $('#bookingErrorMessage').removeClass('d-none');
                    form.find(':invalid').first().focus();
                    return false;
                }
                $('#bookingErrorMessage').addClass('d-none');
                return true;
            }

            function clearBookingForm() {
                // Xóa các thông tin người dùng đã nhập
                $('#customerName').val("");
                $('#customerEmail').val("");
                $('#customerPhone').val("");
                $('#specialRequest').val("");

                // Reset số lượng về 1
                $('#ticketQuantity').val("1");
                updateTotal();

                // Xóa thông báo lỗi nếu có
                $('#bookingErrorMessage').addClass('d-none');

                // Reset về bước 1 nếu có nhiều bước
                showStep(1);
            }

            function submitBooking() {
                // Get all required data
                const activePerformance = $('.performance-date.active');
                const formData = {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    productId: $('#selectedProductId').val(),
                    performanceId: activePerformance.data('performance-id'),
                    quantity: $('#ticketQuantity').val(),
                    siteCode: $('#siteCode').val(),
                    usageDate: formatDateForAPI(activePerformance.data('start-date')),
                    usageDateTo: formatDateForAPI(activePerformance.data('end-date')),
                    showtime: $('#showtime').val() ?? '',
                    restaurantCode: $('#restaurantCode').val() ?? '',
                    restaurantName: $('#restaurantName').val() ?? '',
                    productName: $('#ticketName').text(),
                    unitPrice: cleanPrice($('#originalPrice').text()),
                    publicPrice: cleanPrice($('#salePrice').text()),
                    totalAmount: cleanPrice($('#totalAmount').text()),
                    personType: $('#personType').text(),
                    customerName: $('#customerName').val(),
                    customerEmail: $('#customerEmail').val(),
                    customerPhone: $('#customerPhone').val(),
                    specialRequest: $('#specialRequest').val()
                };

                // Show loading and submit
                $('#loadingOverlay').removeClass('d-none');

                $.ajax({
                    url: $('#ticketBookingForm').attr('action'),
                    type: 'POST',
                    data: formData,
                    success: handleResponse,
                    error: handleError,
                    complete: () => $('#loadingOverlay').addClass('d-none')
                });
            }

            function handleResponse(response) {
                console.log(response);

                if (response.code === 200 || response.success === true) {
                    if (response.data) {
                        // Hiển thị mã đặt vé trong modal thành công
                        $('#bookingCodeSuccess').text(response.data.booking_code || response.data.order_id || '');

                        // Ẩn modal đặt vé
                        $('#bookingModal').modal('hide');

                        // Xóa thông tin đã nhập trong form
                        clearBookingForm();

                        // Hiển thị modal thông báo thành công
                        setTimeout(function () {
                            $('#successModal').modal('show');
                        }, 500);
                    } else {
                        // Trường hợp không có data nhưng vẫn thành công
                        $('#bookingModal').modal('hide');
                        clearBookingForm();
                        alert(response.message || 'Đặt vé thành công!');
                    }
                } else {
                    $('#bookingErrorMessage').text(response.message || 'Đã có lỗi xảy ra').removeClass('d-none');
                }
            }

            function handleError(xhr) {
                const errorMessage = xhr.responseJSON?.message || 'Đã có lỗi xảy ra. Vui lòng thử lại.';
                $('#customerName').val("");
                $('#customerEmail').val("");
                $('#customerPhone').val("");
                $('#specialRequest').val("");
                $('#bookingErrorMessage').text(errorMessage).removeClass('d-none');
            }

            // Utility functions
            function formatDateForAPI(dateString) {
                return dateString ? new Date(dateString).toISOString().split('T')[0] : '';
            }

            function cleanPrice(priceString) {
                return priceString.trim().replace('₫', '').replace(/\./g, '').replace(',', '.');
            }
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const isAdmin = {{ $isAdmin ? 'true' : 'false' }};
            if (isAdmin) {
                document.getElementById('customerPhone').value = '{{ $user->phone ?? '0123456789' }}';
            }
        });
        function showSuccessModal(bookingCode) {
            document.getElementById('bookingCodeSuccess').innerText = bookingCode;
            var successModal = new bootstrap.Modal(document.getElementById('successModal'));
            successModal.show();
        }

        function formatDate(date) {
            const year = date.getFullYear();
            const month = ("0" + (date.getMonth() + 1)).slice(-2);
            const day = ("0" + date.getDate()).slice(-2);
            return `${year}-${month}-${day}`;
        }

        const today = new Date();
        const todayFormatted = formatDate(today); const apiUrl = 'https://proxy-dev.its-solution.vn/swg/svcotasap/stg/ota/product/check-stock-available';
        const accessToken = "eyJhbGciOiJSUzI1NiIsImtpZCI6Ilg1ZVhrNHh5b2pORnVtMWtsMll0djhkbE5QNC1jNTdkTzZRR1RWQndhTmsiLCJ0eXAiOiJKV1QifQ.eyJhdWQiOiIwYTcwOTdjOS0xNThlLTQ1YjgtYjRkYi04ZGI0MGFhNmJkMzIiLCJpc3MiOiJodHRwczovL3N1bndvcmxkYjJjZGV2LmIyY2xvZ2luLmNvbS9jMDEzM2E3YS00Njk3LTRlN2MtOGYxYy1mNGU4MzIyYjA1NzUvdjIuMC8iLCJleHAiOjE3NTIwNTA0NzIsIm5iZiI6MTc1MjA0Njg3MiwidGZwIjoiQjJDXzFfcm9wYyIsImF6cGFjciI6IjEiLCJzdWIiOiIwYTlkNGJiNy1jMzFjLTQwNjEtOTNhNS1jOTg1MDUzZTEyY2QiLCJvaWQiOiIwYTlkNGJiNy1jMzFjLTQwNjEtOTNhNS1jOTg1MDUzZTEyY2QiLCJ0aWQiOiJjMDEzM2E3YS00Njk3LTRlN2MtOGYxYy1mNGU4MzIyYjA1NzUiLCJ2ZXIiOiIyLjAiLCJhenAiOiIyYTM1YzBiZC1hMGRkLTRiNGMtYWE0OC0zOTYyNGU5YWE4ZjkiLCJpYXQiOjE3NTIwNDY4NzJ9.G_yKdojwL8GJr_H3UcRVCnYyLQLZAJ1c9jgHlXva7b3jos9K6YTDnQB5DrAgABRd36pn3PYNfa0O76fmIkJPb5jkPhtraK-FwVtIsrz_rzX_LGGlRYUiVcbdtYMZUgvKigAnwcAfX-vbI3Rl9cV9_qL2b2fs6KaeewoMxEFL2zC-uE22O_UEP02HdLM-XGqjCiaQQlRCai7z8UOZMv7uumuFfXwzOUNp5ud9JsfuswuHOKuABu96IiCUJ0-xWLTlDvct7YXpB7yO1Is7RNAeVeKDWhkp2f1Y2hSyfAUdUWScjLo3-2pQA_lPJxvxxupIarZ0GsmvRBjZ214XDgwRww"; // Thay bằng token của bạn

        const requestData = (productCode, date) => ({
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': `Bearer ${accessToken}`,
                'swg-subscription-key': 'a2444ab319f24285b470ef4177a234f8',
            },
            body: JSON.stringify({
                "products": [
                    {
                        "productCode": productCode,
                        "date": date,
                        "quantity": 10
                    }
                ]
            })
        });

        function displayTickets(remainingTickets) {
            const ticketElement = document.getElementById('remaining-tickets');

            if (ticketElement) {
                ticketElement.textContent = remainingTickets;
                if (remainingTickets === 0) {
                    showOutOfStockModal();
                }
            } else {
                console.error('Phần tử #remaining-tickets không tồn tại trong DOM');
            }
        }

        function fetchTicketsForDate(productCode, date) {
            fetch(apiUrl, requestData(productCode, date))
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.result && data.result.length > 0) {
                        const remainingTickets = data.result[0].inStock;

                        displayTickets(remainingTickets);
                    } else {
                        displayTickets('Không có dữ liệu');
                    }
                })
                .catch(error => {
                    console.error('Error fetching data:', error);
                    displayTickets('Lỗi khi lấy dữ liệu');
                });
        }

        function reloadPage() {
            location.reload();
        }

        function showOutOfStockModal() {
            const outOfStockModal = new bootstrap.Modal(document.getElementById('outOfStockModal'));
            outOfStockModal.show();
            outOfStockModal._element.addEventListener('hidden.bs.modal', function () {
                reloadPage();
            });
        }

        const buttons = document.querySelectorAll('.choose-performance');
        buttons.forEach(button => {
            button.addEventListener('click', function () {
                const productCode = this.getAttribute('data-product-id');
                const today = new Date();
                const todayFormatted = today.toISOString().split('T')[0];
                fetchTicketsForDate(productCode, todayFormatted);
            });
        });

    </script>


@endpush