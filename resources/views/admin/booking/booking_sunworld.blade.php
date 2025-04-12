@extends('admin.layouts.app')

@section('title', ' Booking Sunworld')
@section('contents')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Danh sách đặt vé Sunworld</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                <thead>
                                    <tr>
                                        <th>Mã đơn hàng</th>
                                        <th>Trạng thái</th>
                                        <th>Tên khách hàng</th>
                                        <th>Email</th>
                                        <th>Số điện thoại</th>
                                        <th>Ngày tạo</th>
                                        {{-- <th>Thao tác</th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css">
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
    <script>
        function formatCurrency(amount) {
            return new Intl.NumberFormat('vi-VN', {
                style: 'currency',
                currency: 'VND'
            }).format(amount);
        }

        function formatDate(dateString) {
            if (!dateString) return 'N/A';
            const date = new Date(dateString);
            return date.toLocaleDateString('vi-VN', {
                year: 'numeric',
                month: '2-digit',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        const dataTables = $('#dataTables-example').DataTable({
            ajax: {
                url: `/admin/booking/get-data-sunworld-table`,
                type: 'GET',
            },
            columns: [{
                    data: 'order_code'
                },
                {
                    data: 'order_status',
                    render: function(data) {
                        switch (data) {
                            case "success":
                                return '<span class="badge bg-success">Đã thanh toán</span>';
                            case "pending":
                                return '<span class="badge bg-warning">Đợi thanh toán</span>';
                            case "refunded":
                                return '<span class="badge bg-secondary">Hoàn vé</span>';
                            default:
                                return '<span class="badge bg-light text-secondary">Không xác định</span>';
                        }
                    }
                },
                {
                    data: 'customer_name'
                },
                {
                    data: 'customer_email'
                },
                {
                    data: 'customer_phone'
                },
                {
                    data: 'created_at',
                    render: function(data, type) {
                        if (type === 'display' || type === 'filter') {
                            return formatDate(data);
                        } else {
                            return new Date(data).getTime();
                        }
                    }
                },
                // {
                //     data: null,
                //     orderable: false,
                //     render: function(data, type, row) {
                //         return `<div class="flex items-center justify-center gap-2">
                //                 <button class="btn btn-sm btn-outline-primary text-nowrap editSunworld"
                //                     data-id="${data.id}">Chỉnh Sửa</button>
                //                 <button class="btn btn-sm btn-outline-success text-nowrap" onclick="window.location.href='/admin/booking/sunworld-detail/${row.order_code}'"
                //                     data-id="${data.id}">Chi tiết</button>
                //             </div>`;
                //     }
                // },
            ],
            order: [
                [5, 'desc']
            ],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.10.25/i18n/Vietnamese.json'
            }
        });
    </script>
@endsection
