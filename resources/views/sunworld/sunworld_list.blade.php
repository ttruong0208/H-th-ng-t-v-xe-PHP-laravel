@extends('layouts.app')
@section('title', 'Danh sách vé sunworld')
@section('styles')
    <link href="{{ asset_ver('css/styles-sunworld.css') }}" rel="stylesheet">
    <link href="{{ asset_ver('css/mobile-sunworld.css') }}" rel="stylesheet">
@endsection

@section('content')

    {{-- Test xem adult child đã được lưu hay chưa ? --}}
    @if (session('adult') && session('child'))
        <p>Adult quantity: {{ session('adult') }}</p>
        <p>Child quantity: {{ session('child') }}</p>
    @else
        <p>No quanity of adult or child in session !</p>
    @endif

    {{-- Gọi performance Result --}}
    @if (!empty($performanceResult))
        <pre>{{ json_encode($performanceResult, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
    @else
        <p>Hãy chọn ngày khác hoặc địa điểm khác</p>
    @endif

    <div class="container-sunworld">
        @if (!empty($product))
            <div class="div-wrap-sunworld">
                @foreach ($product as $item)
                    <div class="wrap-sunworld">
                        <div class="img-sunworld">
                            <a href="">
                                <img src="{{ asset('images/img-sunworld.webp') }}" alt="name">
                            </a>
                        </div>
                        <div class="name-sunworld">
                            <a href="">
                                {{ $item['name'] }}
                            </a>
                        </div>
                        <div class="sold-sunworld">
                            Đã bán: 100 vé
                        </div>
                        <div class="price-sunworld">
                            <div class="promotional-original">
                                {{ formatCurrency($item['unitPrice']) }}
                            </div>
                            {{-- Xử lý ẩn public Price nếu nó bằng 0 --}}
                            @if ($item['publicPrice'] === 0)
                                <div class="price-original" style="display: none">
                                    {{ $item['publicPrice'] }}
                                </div>
                            @else
                                <div class="price-original">
                                    {{ formatCurrency($item['publicPrice']) }}
                                </div>
                            @endif
                        </div>

                        <div class="mt-3 button-book-sunworld">
                            <button type="button" class="choose-performance" data-performances="{{ json_encode($item['performances']) }}" data-product-id="{{ $item['code'] }}" data-product-name="{{ $item['name'] }}" data-unit-price="{{ $item['unitPrice'] }}" data-public-price="{{ $item['publicPrice'] }}" data-person-type="{{ $item['personType'] }}">
                                Đặt vé
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
        @endif
    </div>

    <!-- Booking Modal -->
    <div class="modal fade" id="bookingModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="bookingModalLabel">Đặt vé</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Step Indicator -->
                    <div class="booking-steps mb-4">
                        <div class="step-container">
                            <div class="step-item active" id="step1">
                                <div class="step-number">1</div>
                                <div class="step-title">Chọn vé</div>
                            </div>
                            <div class="step-arrow">
                                <i class="fas fa-chevron-right"></i>
                            </div>
                            <div class="step-item" id="step2">
                                <div class="step-number">2</div>
                                <div class="step-title">Nhập thông tin</div>
                            </div>
                        </div>
                    </div>

                    <form id="ticketBookingForm" action="{{ route('sunworld.order.create') }}" method="POST">
                        @csrf
                        <input type="hidden" id="selectedProductId" name="productId">
                        <input type="hidden" id="selectedPerformanceId" name="performanceId">

                        <!-- Step 1: Ticket Selection -->
                        <div id="ticketSelectionStep">
                            <!-- Performance Selection -->
                            <div class="mb-4">
                                <h2 class="fs-5 text-dark mb-3">Chọn ngày sử dụng</h2>
                                <div class="performance-dates overflow-auto pb-2">
                                    <div class="d-flex gap-2" id="performanceList">
                                        <!-- Performance dates will be populated here -->
                                    </div>
                                </div>
                            </div>

                            <!-- Ticket Info -->
                            <div class="ticket-info p-3 rounded bg-light mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h3 class="fs-5 mb-0" id="ticketName">Tên vé</h3>
                                    <span class="badge bg-info" id="personType">Loại</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Giá vé:</span>
                                    <div>
                                        <span class="text-decoration-line-through text-muted me-2" id="originalPrice">₫0</span>
                                        <span class="fw-bold text-primary" id="salePrice">₫0</span>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Địa điểm:</span>
                                    <span id="siteName">Sun World</span>
                                </div>
                            </div>

                            <!-- Quantity Selection -->
                            <div class="d-flex align-items-center justify-content-between p-3 rounded bg-light mb-4">
                                <div>
                                    <h4 class="fs-6 mb-1">Số lượng vé</h4>
                                    <small class="text-muted" id="validText">Mỗi giao dịch tối đa 10 vé</small>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" class="btn btn-outline-primary rounded-circle" id="decreaseBtn" style="width:38px;height:38px">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="text" class="form-control text-center" id="ticketQuantity" name="quantity" value="1" readonly style="width: 60px">
                                    <button type="button" class="btn btn-outline-primary rounded-circle" id="increaseBtn" style="width:38px;height:38px">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Total -->
                            <div class="d-flex justify-content-between p-3 bg-light rounded mb-4">
                                <h4 class="fs-5 mb-0">Tổng tiền:</h4>
                                <span class="fs-5 fw-bold text-primary" id="totalAmount">₫0</span>
                            </div>

                            <div class="text-center">
                                <button type="button" id="nextStepBtn" class="btn btn-primary px-5 py-2 rounded-pill">
                                    Tiếp tục
                                </button>
                            </div>
                        </div>

                        <!-- Step 2: Customer Information -->
                        <div id="customerInfoStep" class="d-none">
                            <div class="mb-4">
                                <h2 class="fs-5 text-dark mb-3">Thông tin người đặt vé</h2>
                            </div>

                            <div class="ticket-summary p-3 rounded bg-light mb-4">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Tên vé:</span>
                                    <span id="summaryTicketName" class="fw-bold"></span>
                                </div>
                                <div class="d-flex justify-content-between mt-2">
                                    <span class="text-muted">Ngày sử dụng:</span>
                                    <span id="summaryUsageDate"></span>
                                </div>
                                <div class="d-flex justify-content-between mt-2">
                                    <span class="text-muted">Số lượng:</span>
                                    <span id="summaryQuantity"></span>
                                </div>
                                <div class="d-flex justify-content-between mt-2">
                                    <span class="text-muted">Tổng tiền:</span>
                                    <span id="summaryTotal" class="fw-bold text-primary"></span>
                                </div>
                            </div>

                            <!-- Form validation error message -->
                            <div class="alert alert-danger d-none" id="bookingErrorMessage">
                                Vui lòng điền đầy đủ thông tin.
                            </div>

                            <div class="mb-3">
                                <label for="customerName" class="form-label">Họ và tên <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="customerName" name="customerName" required>
                            </div>

                            <div class="mb-3">
                                <label for="customerEmail" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="customerEmail" name="customerEmail" required>
                            </div>

                            <div class="mb-3">
                                <label for="customerPhone" class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" id="customerPhone" name="customerPhone" required>
                            </div>

                            <div class="mb-3">
                                <label for="specialRequest" class="form-label">Yêu cầu đặc biệt</label>
                                <textarea class="form-control" id="specialRequest" name="specialRequest" rows="3"></textarea>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" id="backStepBtn" class="btn btn-outline-secondary px-4 py-2 rounded-pill">
                                    Quay lại
                                </button>
                                <button type="button" id="submitBookingBtn" class="btn btn-primary px-5 py-2 rounded-pill">
                                    Đặt vé
                                </button>
                            </div>
                        </div>

                        <!-- Loading overlay for form submission -->
                        <div id="loadingOverlay" class="d-none">
                            <div class="d-flex justify-content-center align-items-center h-100">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Đang xử lý...</span>
                                </div>
                                <span class="ms-2">Đang xử lý đơn hàng của bạn...</span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('page-scripts')
    <script>
        $(document).ready(function() {
            // Global variables
            let currentProductData = {};

            // Handle booking button click
            $('.choose-performance').click(function() {
                // Extract product data
                currentProductData = {
                    id: $(this).data('product-id'),
                    name: $(this).data('product-name'),
                    unitPrice: $(this).data('unit-price'),
                    publicPrice: $(this).data('public-price'),
                    performances: $(this).data('performances'),
                    personType: $(this).data('person-type') || 'ALL',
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
                $('#ticketName').text(data.name);
                $('#personType').text(data.personType);
                $('#originalPrice').text('₫' + parseFloat(data.unitPrice).toLocaleString('vi-VN'));
                $('#salePrice').text('₫' + parseFloat(data.publicPrice).toLocaleString('vi-VN'));
                $('#siteName').text("Sun World");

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
            $('#nextStepBtn').click(function() {
                if (!validateStep1()) return;

                // Update summary
                updateSummary();
                showStep(2);
            });

            $('#backStepBtn').click(function() {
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
                            class="btn rounded-pill px-3 py-2 performance-date ${index === 0 ? 'active' : ''}"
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
                    $('.performance-date').click(function() {
                        $('.performance-date').removeClass('active');
                        $(this).addClass('active');
                        $('#selectedPerformanceId').val($(this).data('performance-id'));
                    });
                } else {
                    performanceList.html('<div class="alert alert-warning">Không có lịch trình phù hợp</div>');
                }
            }

            // Quantity handlers
            $('#decreaseBtn').click(function() {
                const currentVal = parseInt($('#ticketQuantity').val());
                if (currentVal > 1) {
                    $('#ticketQuantity').val(currentVal - 1);
                    updateTotal();
                }
            });

            $('#increaseBtn').click(function() {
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
            $('#submitBookingBtn').click(function() {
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
                    productName: $('#ticketName').text(),
                    unitPrice: cleanPrice($('#originalPrice').text()),
                    publicPrice: cleanPrice($('#salePrice').text()),
                    totalAmount: cleanPrice($('#totalAmount').text()),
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

                if (response.code === 200) {
                    if (response.data) {
                        window.location.href = "/sunworld/result-order/" + response.data.orderCode;
                    } else {
                        alert(response.success || 'Đặt vé thành công!');
                        $('#bookingModal').modal('hide');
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
@endpush
