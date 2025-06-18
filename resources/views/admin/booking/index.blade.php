@extends('admin.layouts.app')

@section('title', 'Quản lý đặt vé')
@section('contents')
    <!-- breadcrumb -->
    <div class="mb-5">
        <ul class="flex space-x-2 rtl:space-x-reverse">
            <li>
                <a href="#" class="text-primary hover:underline">Dashboard</a>
            </li>
            <li class="before:content-['/'] ltr:before:mr-1 rtl:before:ml-1">
                <span>Quản lý đặt vé</span>
            </li>
        </ul>
    </div>

    <!-- page header -->
    <div class="panel mb-2">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-white-dark">{{ $title }}</h2>
                <p class="text-white-dark text-sm mt-1">Quản lý và theo dõi các đơn đặt vé</p>
            </div>
            <button type="button" class="btn btn-primary restart_table">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12ZM5.46056 11.0833C5.83331 7.79988 8.62404 5.25 12.0096 5.25C14.148 5.25 16.0489 6.26793 17.2521 7.84246C17.5036 8.17158 17.4406 8.64227 17.1115 8.89376C16.7824 9.14526 16.3117 9.08233 16.0602 8.7532C15.1289 7.53445 13.6613 6.75 12.0096 6.75C9.45213 6.75 7.33639 8.63219 6.9733 11.0833H7.33652C7.63996 11.0833 7.9135 11.2662 8.02953 11.5466C8.14556 11.8269 8.0812 12.1496 7.86649 12.364L6.69823 13.5307C6.40542 13.8231 5.9311 13.8231 5.63829 13.5307L4.47003 12.364C4.25532 12.1496 4.19097 11.8269 4.30699 11.5466C4.42302 11.2662 4.69656 11.0833 5 11.0833H5.46056ZM18.3617 10.4693C18.0689 10.1769 17.5946 10.1769 17.3018 10.4693L16.1335 11.636C15.9188 11.8504 15.8545 12.1731 15.9705 12.4534C16.0865 12.7338 16.3601 12.9167 16.6635 12.9167H17.0267C16.6636 15.3678 14.5479 17.25 11.9905 17.25C10.3464 17.25 8.88484 16.4729 7.9529 15.2638C7.70002 14.9358 7.22908 14.8748 6.90101 15.1277C6.57295 15.3806 6.512 15.8515 6.76487 16.1796C7.96886 17.7416 9.86205 18.75 11.9905 18.75C15.376 18.75 18.1667 16.2001 18.5395 12.9167H19C19.3035 12.9167 19.577 12.7338 19.693 12.4534C19.8091 12.1731 19.7447 11.8504 19.53 11.636L18.3617 10.4693Z" fill="currentColor"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- Main booking table panel -->
    <div class="panel">
        <div class="mb-5">
            <div class="flex items-center py-2 text-[#e0e6ed] before:w-1 before:h-5 before:bg-primary before:inline-block before:relative before:opacity-[0.15] before:rounded before:ltr:mr-2 before:rtl:ml-2">
                <span class="text-black dark:text-[#506690] dark:text-white-dark font-semibold text-md">DANH SÁCH ĐẶT VÉ</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table-striped table-hover" id="dataTables-example">
                <thead>
                    <tr>
                        <th>Mã đơn hàng</th>
                        <th>Mã đặt chỗ</th>
                        <th>Tên khách hàng</th>
                        <th>Email</th>
                        <th>Số điện thoại</th>
                        <th>Giá tiền</th>
                        <th>Trạng thái</th>
                        <th>Ngày tạo</th>
                        <th>Hết hạn lúc</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Render data in here --}}
                </tbody>
            </table>
        </div>
    </div>

    <!-- Transaction table panel -->
    <div class="panel mt-5">
        <div class="mb-5">
            <div class="flex items-center py-2 text-[#e0e6ed] before:w-1 before:h-5 before:bg-success before:inline-block before:relative before:opacity-[0.15] before:rounded before:ltr:mr-2 before:rtl:ml-2">
                <span class="text-black dark:text-[#506690] dark:text-white-dark font-semibold text-md">GIAO DỊCH GẦN ĐÂY</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table-striped table-hover" id="table_transaction">
                <thead>
                    <tr>
                        <th>Mã đơn hàng</th>
                        <th>Số tiền</th>
                        <th>Ngày tạo</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Render data in here --}}
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal thêm người dùng --}}
    <div class="fixed inset-0 z-50 hidden bg-black/60 overflow-y-auto" id="addUserModal">
        <div class="flex items-center justify-center min-h-screen px-4" onclick="closeModalAdd(event)">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative">
                <!-- Modal Header -->
                <h3 class="text-lg font-medium text-center mb-4">Thêm người dùng</h3>
                <button type="button" class="absolute top-4 right-4 text-gray-600 hover:text-black" onclick="closeModalAdd()">
                    <img src="{{ asset('/template/admin/assets/images/icons/ic_close.svg') }} " alt="Icon">
                </button>
                <!-- Modal Add -->
                <div>
                    <form id="userForm_add">
                        @csrf
                        <div class="mb-5">
                            <label for="name">Customer Name</label>
                            <input id="name" type="text" placeholder="Nhập tên" class="form-input">
                        </div>
                        <div class="mb-5 grid grid-cols-2 gap-4">
                            <div>
                                <label for="email">Customer Email</label>
                                <input id="email" type="text" placeholder="Nhập địa chỉ email" class="form-input">
                            </div>
                            <div>
                                <label for="phone">Customer Phone</label>
                                <input id="phone" type="text" placeholder="Nhập số điện thoại" class="form-input">
                            </div>
                        </div>
                        <div class="mb-5">
                            <label for="seats">Seats</label>
                            <input id="seats" type="text" placeholder="Nhập Seat" class="form-input">
                        </div>
                        <div class="mb-5">
                            <label for="code">Code</label>
                            <input id="code" type="text" placeholder="Nhập code" class="form-input">
                        </div>
                        <div class="mb-5">
                            <label for="booking_code">Booking Code</label>
                            <input id="booking_code" type="text" placeholder="Nhập code" class="form-input">
                        </div>
                        <div class="mb-5">
                            <label for="ticket">Ticket</label>
                            <input id="ticket" type="text" placeholder="Nhập code" class="form-input">
                        </div>
                        <div class="mb-5">
                            <label for="price">Price</label>
                            <input id="price" type="text" placeholder="Nhập code" class="form-input">
                        </div>
                        <div class="mb-5">
                            <label for="pickup_id">Pickup Id</label>
                            <input id="pickup_id" type="text" placeholder="Nhập code" class="form-input">
                        </div>
                        <div class="mb-5">
                            <label for="droff_off_info">Drop Off Info</label>
                            <input id="droff_off_info" type="text" placeholder="Nhập code" class="form-input">
                        </div>
                        <div class="mb-5">
                            <label for="droff_off_point_id">Drop Off Point </label>
                            <input id="droff_off_point_id" type="text" placeholder="Nhập code" class="form-input">
                        </div>
                        <div class="mb-5">
                            <label for="status">Status </label>
                            <input id="status" type="text" placeholder="Nhập code" class="form-input">
                        </div>


                        <!-- Action Buttons -->
                        <div class="mt-8 flex items-center justify-end">
                            <button type="button" class="btn btn-outline-danger" onclick="closeModalAdd()">Hủy
                            </button>
                            <button type="submit" class="btn btn-primary ltr:ml-4 rtl:mr-4">Thêm</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal chỉnh sửa người dùng -->
    <div class="fixed inset-0 z-50 hidden bg-black/60 overflow-y-auto" id="editUserModal" onclick="closeModalEdit(event)">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative" onclick="event.stopPropagation()">
                <!-- Modal Header -->
                <h3 class="text-lg font-medium text-center mb-4">Chỉnh sửa Booking người dùng
                </h3>
                <button type="button" class="absolute top-4 right-4 text-gray-600 hover:text-black" onclick="closeModalEdit()">
                    <img src="{{ asset('/template/admin/assets/images/icons/ic_close.svg') }} " alt="Icon">
                </button>
                <!-- Modal Form -->
                <div>
                    <form id="userForm_edit">
                        @csrf
                        <input type="hidden" id="userId_edit">
                        <input id="price_e" type="hidden" class="form-input">
                        <input id="pickup_id_e" type="hidden" class="form-input">
                        <input id="droff_off_point_id_e" type="hidden" class="form-input">
                        <div class="mb-5">
                            <label for="name_e">Customer Name</label>
                            <input id="name_e" type="text" placeholder="Nhập tên" class="form-input">
                        </div>
                        <div class="mb-5 grid grid-cols-2 gap-4">
                            <div>
                                <label for="email_e">Customer Email</label>
                                <input id="email_e" type="text" placeholder="Nhập địa chỉ email" class="form-input">
                            </div>
                            <div>
                                <label for="phone_e">Customer Phone</label>
                                <input id="phone_e" type="text" placeholder="Nhập số điện thoại" class="form-input">
                            </div>
                        </div>
                        <div class="mb-5">
                            <label for="seats_e">Seats</label>
                            <input id="seats_e" type="text" placeholder="Nhập Seat" class="form-input" readonly>
                        </div>
                        <div class="mb-5">
                            <label for="code_e">Code</label>
                            <input id="code_e" type="text" placeholder="Nhập code" class="form-input" readonly>
                        </div>
                        <div class="mb-5">
                            <label for="booking_code_e">Booking Code</label>
                            <input id="booking_code_e" type="text" placeholder="Nhập booking code" class="form-input" readonly>
                        </div>
                        <div class="mb-5">
                            <label for="ticket_e">Ticket</label>
                            <input id="ticket_e" type="text" placeholder="Nhập ticket" class="form-input" readonly>
                        </div>
                        <div class="mb-5">
                            <label for="droff_off_info_e">Drop Off Info</label>
                            <input id="droff_off_info_e" type="text" placeholder="Nhập drop off info" class="form-input" readonly>
                        </div>
                        <div class="mb-5">
                            <label for="status_e">Status </label>
                            <select name="status_e" id="status_e" class="form-input">
                                <option value="1">Chưa chuyển</option>
                                <option value="2">Đợi thanh toán</option>
                                <option value="3">Hoàn vé</option>
                                <option value="4">Hoàn thành</option>
                                <option value="5">Đã hủy</option>
                                <option value="6">Hết hạn</option>
                            </select>
                        </div>

                        <!-- Action Buttons -->
                        <div class="mt-8 flex items-center justify-end">
                            <button type="button" class="btn btn-outline-danger" onclick="closeModalEdit()">Hủy</button>
                            <button type="submit" class="btn btn-primary ltr:ml-4 rtl:mr-4">Cập nhật</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css">
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>

    <style>
        /* Loading overlay với style admin template */
        #ajax-loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(30, 41, 59, 0.8);
            backdrop-filter: blur(4px);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .loading-content {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            max-width: 280px;
            text-align: center;
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 4px solid #e5e7eb;
            border-top: 4px solid #4361ee;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 1rem;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .loading-text {
            color: #374151;
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 0.5rem;
        }

        .loading-subtext {
            color: #6b7280;
            font-size: 0.875rem;
        }



        /* Badge styles */
        .badge {
            display: inline-flex;
            align-items: center;
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            white-space: nowrap;
        }

        .bg-info { background-color: #06b6d4; color: white; }
        .bg-warning { background-color: #f59e0b; color: white; }
        .bg-secondary { background-color: #6b7280; color: white; }
        .bg-success { background-color: #10b981; color: white; }
        .bg-dark { background-color: #374151; color: white; }
        .bg-light { background-color: #f3f4f6; color: #374151; }

        /* Table action buttons */
        .table-actions {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            align-items: center;
        }

        .table-actions .btn {
            min-width: 80px;
            font-size: 0.75rem;
            padding: 0.25rem 0.75rem;
        }

        /* DataTables styling */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0.5rem 0.75rem;
            margin: 0 0.125rem;
            border-radius: 0.375rem;
            border: 1px solid #e5e7eb;
            background: white;
            color: #374151;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #4361ee;
            color: white;
            border-color: #4361ee;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #4361ee;
            color: white;
            border-color: #4361ee;
        }
    </style>

    <script>
        // Đếm số lượng yêu cầu Ajax đang chạy
        var ajaxCount = 0;
        var loadingTimeout;

        // Thêm loading overlay với style admin template
        $('body').append(`
        <div id="ajax-loading-overlay" style="display:none;">
            <div class="loading-content">
                <div class="loading-spinner"></div>
                <div class="loading-text">Đang xử lý</div>
                <div class="loading-subtext">Vui lòng chờ trong giây lát...</div>
            </div>
        </div>
        `);

        // Hàm hiển thị và ẩn loading
        function showLoading() {
            ajaxCount++;
            clearTimeout(loadingTimeout);
            $('#ajax-loading-overlay').fadeIn(300);
        }

        function hideLoading() {
            ajaxCount--;
            if (ajaxCount <= 0) {
                ajaxCount = 0;
                $('#ajax-loading-overlay').fadeOut(300);
            }
        }

        // Đăng ký sự kiện Ajax
        $(document)
            .ajaxSend(function() {
                showLoading();
                // Set timeout 15 giây để tránh treo
                loadingTimeout = setTimeout(function() {
                    if ($('#ajax-loading-overlay').is(':visible')) {
                        console.log('Force hide loading overlay after timeout');
                        ajaxCount = 0;
                        $('#ajax-loading-overlay').fadeOut(300);
                    }
                }, 15000);
            })
            .ajaxComplete(hideLoading)
            .ajaxError(hideLoading);

        // Đảm bảo ẩn loading khi tải trang xong
        $(window).on('load', function() {
            setTimeout(function() {
                if ($('#ajax-loading-overlay').is(':visible')) {
                    ajaxCount = 0;
                    $('#ajax-loading-overlay').fadeOut(300);
                }
            }, 1000);
        });
    </script>

    <script>
        var resultData;
        const pathname = window.location.pathname;
        const segments = pathname.split('/');
        const lastSegment = segments.pop();
        const dataTables = $('#dataTables-example').DataTable({
            ajax: {
                url: `/admin/booking/get-data-table/${lastSegment}`, // Thêm pathSegment vào URL
                type: 'GET',
            },
            columns: [{
                    data: 'order_code'
                },
                {
                    data: 'booking_code'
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
                    data: 'price',
                    render: function(data, type) {
                        if (type === 'display' || type === 'filter') {
                            return formatCurrency(data); // Hiển thị giá theo định dạng VND
                        } else {
                            return data; // Sắp xếp theo giá trị gốc
                        }
                    }
                },
                {
                    data: 'status',
                    render: function(data) {
                        switch (data) {
                            case 1:
                                return '<span class="badge bg-info">Chưa chuyển</span>';
                            case 2:
                                return '<span class="badge bg-warning">Đợi thanh toán</span>';
                            case 3:
                                return '<span class="badge bg-secondary">Hoàn vé</span>';
                            case 4:
                                return '<span class="badge bg-success">Hoàn thành</span>';
                            case 5:
                                return '<span class="badge bg-dark">Đã hủy</span>';
                            case 6:
                                return '<span class="badge bg-secondary">Hết hạn</span>';
                            default:
                                return '<span class="badge bg-light">Unknown</span>';
                        }
                    }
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
                {
                    data: 'expires_at',
                    render: function(data, type) {
                        if (type === 'display' || type === 'filter') {
                            return formatDate(data);
                        } else {
                            return new Date(data).getTime();
                        }
                    }
                },
                {
                    data: null,
                    orderable: false,
                    render: function(data, type, row) {
                        return `<div class="table-actions">
                            <button class="btn btn-outline-primary btn-sm" onclick="window.location.href='/admin/booking/${lastSegment}/${row.booking_code}/?q=${row.status}'"
                                data-id="${data.id}">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="ltr:mr-1 rtl:ml-1">
                                    <path d="M15 12C15 13.6569 13.6569 15 12 15C10.3431 15 9 13.6569 9 12C9 10.3431 10.3431 9 12 9C13.6569 9 15 10.3431 15 12Z" stroke="currentColor" stroke-width="1.5"/>
                                    <path d="M12.0012 3.5C7.52282 3.5 3.73089 6.94288 2.45793 11.5C3.73089 16.0571 7.52282 19.5 12.0012 19.5C16.4795 19.5 20.2715 16.0571 21.5444 11.5C20.2715 6.94288 16.4795 3.5 12.0012 3.5Z" stroke="currentColor" stroke-width="1.5"/>
                                </svg>
                                Chi tiết
                            </button>
                            ${data.status !== 5 && data.status !== 4 && data.status !== 6 ?
                                `<button class="btn btn-outline-danger btn-sm cancelBooking"
                                        data-order-code="${data.order_code}" data-booking-code="${data.booking_code}">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="ltr:mr-1 rtl:ml-1">
                                        <path d="M9.17065 4C9.58249 2.83481 10.6937 2 11.9999 2C13.3062 2 14.4174 2.83481 14.8292 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                        <path d="M20.5001 6H3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                        <path d="M18.8334 8.5L18.3735 15.3991C18.1965 18.054 18.108 19.3815 17.243 20.1907C16.378 21 15.0476 21 12.3868 21H11.6134C8.9526 21 7.6222 21 6.75719 20.1907C5.89218 19.3815 5.80368 18.054 5.62669 15.3991L5.16675 8.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                    </svg>
                                    Hủy đơn
                                </button>
                                <button class="btn btn-outline-success btn-sm editUser"
                                   data-id="${data.id}">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="ltr:mr-1 rtl:ml-1">
                                        <path d="M15.2869 3.15178C14.3601 2.22497 12.8206 2.22497 11.8938 3.15178L4.83852 10.2071C4.56196 10.4836 4.40036 10.8421 4.3792 11.2238L4.06296 15.6608C4.03127 16.304 4.60771 16.8804 5.25085 16.8487L9.68781 16.5325C10.0695 16.5113 10.428 16.3497 10.7046 16.0732L17.7598 9.01787C18.6866 8.09106 18.6866 6.55159 17.7598 5.62478L15.2869 3.15178Z" stroke="currentColor" stroke-width="1.5"/>
                                        <path opacity="0.5" d="M11.8938 3.15178L14.3668 5.62478L17.7598 9.01787L20.2328 11.4909" stroke="currentColor" stroke-width="1.5"/>
                                        <path opacity="0.5" d="M20 15V22H3V15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    Sửa
                                </button>` :
                                ''}
                            </div>`;
                    }
    // Kiểm tra xem người dùng có phải là kế toán không (role == 4)
    let isAccountant = {{ auth()->user()->role == 4 ? 'true' : 'false' }};
    
    // Tạo các nút hành động cơ bản
    let actions = `
        <div class="table-actions">
            <button class="btn btn-outline-primary btn-sm" onclick="window.location.href='/admin/booking/${lastSegment}/${row.booking_code}/?q=${row.status}'" data-id="${data.id}">
                Chi tiết
            </button>
    `;
    
    // Nếu người dùng không phải là kế toán (role khác 4), cho phép sửa và hủy
    if (!isAccountant) {
        actions += `
            <button class="btn btn-outline-danger btn-sm cancelBooking" data-order-code="${data.order_code}" data-booking-code="${data.booking_code}">
                Hủy đơn
            </button>
            <button class="btn btn-outline-success btn-sm editUser" data-id="${data.id}">
                Sửa
            </button>
        `;
    } else {
        // Nếu là kế toán, vô hiệu hóa nút "Sửa" và "Hủy đơn"
        actions += `
            <button class="btn btn-outline-danger btn-sm cancelBooking" disabled>
                Hủy đơn 
            </button>
            <button class="btn btn-outline-success btn-sm editUser" disabled>
                Sửa 
            </button>
        `;
    }

    actions += `</div>`;
    return actions;
}
    // Kiểm tra xem người dùng có phải là kế toán không (role == 4)
    let isAccountant = {{ auth()->user()->role == 4 ? 'true' : 'false' }};
    
    // Tạo các nút hành động cơ bản
    let actions = `
        <div class="table-actions">
            <button class="btn btn-outline-primary btn-sm" onclick="window.location.href='/admin/booking/${lastSegment}/${row.booking_code}/?q=${row.status}'" data-id="${data.id}">
                Chi tiết
            </button>
    `;
    
    // Nếu người dùng không phải là kế toán (role khác 4), cho phép sửa và hủy
    if (!isAccountant) {
        actions += `
            <button class="btn btn-outline-danger btn-sm cancelBooking" data-order-code="${data.order_code}" data-booking-code="${data.booking_code}">
                Hủy đơn
            </button>
            <button class="btn btn-outline-success btn-sm editUser" data-id="${data.id}">
                Sửa
            </button>
        `;
    } else {
        // Nếu là kế toán, vô hiệu hóa nút "Sửa" và "Hủy đơn"
        actions += `
            <button class="btn btn-outline-danger btn-sm cancelBooking" disabled>
                Hủy đơn 
            </button>
            <button class="btn btn-outline-success btn-sm editUser" disabled>
                Sửa 
            </button>
        `;
    }

    actions += `</div>`;
    return actions;
            ],
            order: [
                [7, 'desc']
            ],
            language: {
                "lengthMenu": "Hiển thị _MENU_ mục",
                "zeroRecords": "Không tìm thấy dữ liệu",
                "info": "Hiển thị _START_ đến _END_ của _TOTAL_ mục",
                "infoEmpty": "Hiển thị 0 đến 0 của 0 mục",
                "infoFiltered": "(lọc từ _MAX_ tổng số mục)",
                "search": "Tìm kiếm:",
                "paginate": {
                    "first": "Đầu",
                    "last": "Cuối",
                    "next": "Tiếp",
                    "previous": "Trước"
                }
            }
        });

        function formatDate(input) {
            const date = new Date(input);
            return `${String(date.getHours()).padStart(2, '0')}:${String(date.getMinutes()).padStart(2, '0')} - ${String(date.getDate()).padStart(2, '0')}/${String(date.getMonth() + 1).padStart(2, '0')}/${date.getFullYear()}`;
        }

        function formatCurrency(amount) {
            return new Intl.NumberFormat('vi-VN', {
                style: 'currency',
                currency: 'VND'
            }).format(amount);
        }

        // -------------------
        const dataTransactionTables = $('#table_transaction').DataTable({
            ajax: ({
                url: "{{ route('admin.booking.dataTransactionTable') }}",
                type: 'GET',
            }),
            columns: [{
                    data: 'memo'
                },
                {
                    data: 'money'
                },
                {
                    data: 'date'
                },
            ],
            ordering: false, // Tắt chức năng sắp xếp mặc định
            language: {
                "lengthMenu": "Hiển thị _MENU_ mục",
                "zeroRecords": "Không có giao dịch nào",
                "info": "Hiển thị _START_ đến _END_ của _TOTAL_ mục",
                "infoEmpty": "Hiển thị 0 đến 0 của 0 mục",
                "infoFiltered": "(lọc từ _MAX_ tổng số mục)",
                "search": "Tìm kiếm:",
                "paginate": {
                    "first": "Đầu",
                    "last": "Cuối",
                    "next": "Tiếp",
                    "previous": "Trước"
                }
            }
        });

        $('.restart_table').on('click', function() {
            dataTables.ajax.reload(() => {
                dataTables.draw();
            });

            dataTransactionTables.ajax.reload(() => {
                dataTransactionTables.draw();
            });
        })
    </script>
    <script src="{{ asset_ver('/template/admin/ajax/bookingManagement.js') }}"></script>
@endsection
