@extends('layouts.app')
@section('title', 'Trạng thái đơn hàng sunworld')
@section('styles')
    <link href="{{ asset_ver('css/styles-sunworld.css') }}" rel="stylesheet">
    <link href="{{ asset_ver('css/mobile-sunworld.css') }}" rel="stylesheet">
@endsection

@section('content')
    <div class="container my-5">
        <div class="card shadow">
            @if (!isset($error))
                <!-- PHẦN HIỂN THỊ KHI ĐẶT VÉ THÀNH CÔNG -->
                <div class="card-header bg-orange text-white">
                    <h4 class="mb-0">Đặt vé thành công</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-12 mb-3">
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i> Đơn hàng của bạn đã được xác nhận thành công!
                            </div>
                        </div>
                        <div class="col-12">
                            <h5 class="fw-bold">Thông tin đơn hàng</h5>
                            <table class="table table-striped">
                                <tr>
                                    <td>Mã đơn hàng:</td>
                                    <td class="fw-bold">{{ $result['orderCode'] }}</td>
                                </tr>
                                <tr>
                                    <td>Trạng thái:</td>
                                    <td>
                                        <span class="badge bg-success">{{ $order->order_status == 1 ? 'Đã xuất vé' : "Đã đặt" }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Ngày đặt:</td>
                                    <td>{{ $result['orderDate'] }}</td>
                                </tr>
                                <tr>
                                    <td>Mã PNR:</td>
                                    <td>{{ $result['pnr'] }}</td>
                                </tr>
                                <tr>
                                    <td>Tổng tiền:</td>
                                    <td class="fw-bold">{{ number_format($result['totalOrderPrice'], 0, ',', '.') }}đ</td>
                                </tr>
                                <tr>
                                    <td>Tổng số vé:</td>
                                    <td>{{ $result['totalTicket'] }}</td>
                                </tr>
                                @if($order->order_status == 1 && $order->is_send_email == 1)
                                    <tr>
                                        <td>Thông tin vé đã được gửi đến email:</td>
                                        <td>{{ $order->booking->email }}</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <h5 class="fw-bold mb-3">Chi tiết vé</h5>

                            @foreach ($result['items'] as $item)
                                <div class="card mb-4">
                                    <div class="card-header bg-orange text-white">
                                        <h5 class="mb-0">{{ $item['productName'] }}</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <p><strong>Mã sản phẩm:</strong> {{ $item['productCode'] }}</p>
                                                <p><strong>Số lượng:</strong> {{ $item['quantity'] }}</p>
                                                <p><strong>Mã khu vực:</strong> {{ config('apps.common.sunworld_site_code.' . $item['siteCode']) }}</p>
                                            </div>
                                            <div class="col-md-6">
                                                <p><strong>Giá đơn vị:</strong> {{ number_format($item['unitPrice'], 0, ',', '.') }}đ</p>
                                                <p><strong>Tổng tiền:</strong> {{ number_format($item['totalPrice'], 0, ',', '.') }}đ</p>
                                                <p><strong>Ngày sử dụng:</strong> {{ formatDateTime($item['usageDate'], "d-m-Y") }}</p>
                                            </div>
                                            <div class="col-md-12">
                                                <strong>Lưu ý khi kiểm vé:</strong> {{ tranferIsFaceIdRequired($item['isFaceIdRequired']) }}
                                            </div>
                                        </div>

                                        <h6 class="fw-bold mb-3">Thông tin vé</h6>
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered">
                                                <thead class="table-orange">
                                                    <tr>
                                                        <th>STT</th>
                                                        <th>Mã vé</th>
                                                        <th>Hiệu lực từ</th>
                                                        <th>Hiệu lực đến</th>
                                                        <th>Trạng thái</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($item['tickets'] as $index => $ticket)
                                                        <tr>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td class="fw-bold">{{ $ticket['ticketNumber'] }}</td>
                                                            <td>{{ $ticket['validDateFrom'] }}</td>
                                                            <td>{{ $ticket['validDateTo'] }}</td>
                                                            <td>
                                                                @if ($ticket['status'] == 'Active')
                                                                    <span class="badge bg-success">Hoạt động</span>
                                                                @else
                                                                    <span class="badge bg-secondary">{{ $ticket['status'] }}</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="alert alert-warning">
                                <i class="fas fa-info-circle me-2"></i> <strong>Lưu ý:</strong>
                                <ul class="mb-0 mt-2">
                                    <li>Vui lòng lưu lại thông tin vé để sử dụng khi check-in.</li>
                                    <li>Hãy kiểm tra thông tin vé kỹ trước khi rời khỏi trang này.</li>
                                    <li>Vé sau khi đặt không được hoàn trả.</li>
                                    <li>Khách hàng vui lòng đến trước giờ khởi hành 30 phút.</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="alert alert-info">
                                <i class="fas fa-headset me-2"></i> <strong>Hỗ trợ:</strong> Nếu bạn muốn hủy vé hoặc có bất kỳ thắc mắc nào, vui lòng liên hệ bộ phận hỗ trợ khách hàng qua số hotline <strong>0967041900</strong> hoặc email <strong>support@sbay.com.vn</strong>
                            </div>
                        </div>
                        <div class="col-12 text-center mt-4">
                            <a href="{{ route('sunworld.index') }}" class="btn btn-orange me-2">
                                <i class="fas fa-ticket-alt me-2"></i>Đặt vé khác
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <!-- PHẦN HIỂN THỊ KHI ĐẶT VÉ THẤT BẠI -->
                <div class="card-header bg-danger text-white">
                    <h4 class="mb-0">Đặt vé thất bại</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-12 mb-3">
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i> Không thể hoàn tất đơn hàng của bạn!
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="text-center mb-4">
                                <i class="fas fa-times-circle text-danger" style="font-size: 80px;"></i>
                            </div>

                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">Thông tin lỗi</h5>
                                </div>
                                <div class="card-body">
                                    <p class="mb-2"><strong>Lỗi:</strong> {{ $errorMessage ?? 'Có lỗi xảy ra trong quá trình xử lý đơn hàng của bạn.' }}</p>

                                    @if (isset($errorCode))
                                        <p class="mb-2"><strong>Mã lỗi:</strong> {{ $errorCode }}</p>
                                    @endif

                                    @if (isset($orderData))
                                        <div class="mt-3">
                                            <h6 class="fw-bold">Chi tiết đơn hàng</h6>
                                            <table class="table table-bordered">
                                                <tr>
                                                    <td>Sản phẩm:</td>
                                                    <td>{{ $orderData['productName'] ?? 'Không có thông tin' }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Mã sản phẩm:</td>
                                                    <td>{{ $orderData['productCode'] ?? 'Không có thông tin' }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Ngày sử dụng:</td>
                                                    <td>{{ $orderData['usageDate'] ?? 'Không có thông tin' }}</td>
                                                </tr>
                                            </table>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="alert alert-warning">
                                <i class="fas fa-info-circle me-2"></i> <strong>Nguyên nhân có thể:</strong>
                                <ul class="mb-0 mt-2">
                                    <li>Hệ thống đang bảo trì</li>
                                    <li>Vé bạn chọn đã hết</li>
                                    <li>Thông tin thanh toán không hợp lệ</li>
                                    <li>Lỗi kết nối với nhà cung cấp dịch vụ</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="alert alert-info">
                                <i class="fas fa-headset me-2"></i> <strong>Hỗ trợ:</strong> Nếu bạn cần trợ giúp, vui lòng liên hệ bộ phận hỗ trợ khách hàng qua số hotline <strong>0967041900</strong> hoặc email <strong>support@sbay.com.vn</strong>
                            </div>
                        </div>
                        <div class="col-12 text-center mt-4">
                            <a href="{{ route('sunworld.index') }}" class="btn btn-orange me-2">
                                <i class="fas fa-home me-2"></i>Quay lại trang chủ
                            </a>
                            <a href="javascript:history.back()" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Quay lại
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
