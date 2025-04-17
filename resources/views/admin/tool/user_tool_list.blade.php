@extends('admin.layouts.app')

@section('title', 'Quản lý người dùng tool Zalo')

@section('contents')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ $title }}</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-primary" onclick="openAddModal()">
                                <i class="fas fa-plus"></i> Thêm người dùng
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <table id="usersTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Họ tên</th>
                                    <th>Email</th>
                                    <th>Số điện thoại</th>
                                    <th>Địa chỉ</th>
                                    <th>Gói</th>
                                    <th>Trạng thái</th>
                                    <th>Ngày hết hạn</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Render data in here --}}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="panel mt-5 overflow-hidden border-0 p-4">
        <div class="w-full text-center">
            <h2 class="fw-bold text-xl">Bảng giao dịch gần đây</h2>
        </div>
        <div class="table-responsive mt-2">
            <table class="table-striped table-hover" id="table_transaction">
                <thead>
                    <tr>
                        <th>Order_Code</th>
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

    <!-- Modal thêm người dùng -->
    <div class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm overflow-y-auto" id="addUserModal" onclick="closeModalAdd(event)">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl w-full max-w-lg p-6 relative transform transition-all duration-300" onclick="event.stopPropagation()">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Thêm người dùng mới</h3>
                    <button type="button" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors" onclick="closeModalAdd()">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form id="addUserForm" class="space-y-4">
                    @csrf
                    <input type="hidden" name="app_id" value="1">
                    <div class="space-y-2">
                        <label for="fullname" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Họ tên</label>
                        <input type="text" class="form-input w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-primary focus:ring focus:ring-primary/20" id="fullname" name="fullname" placeholder="Nhập họ tên" required>
                    </div>
                    <div class="space-y-2">
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                        <input type="email" class="form-input w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-primary focus:ring focus:ring-primary/20" id="email" name="email" placeholder="Nhập email" required>
                    </div>
                    <div class="space-y-2">
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Mật khẩu</label>
                        <input type="password" class="form-input w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-primary focus:ring focus:ring-primary/20" id="password" name="password" placeholder="Nhập mật khẩu" required>
                    </div>
                    <div class="space-y-2">
                        <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Số điện thoại</label>
                        <input type="text" class="form-input w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-primary focus:ring focus:ring-primary/20" id="phone" name="phone" placeholder="Nhập số điện thoại" required>
                    </div>
                    <div class="space-y-2">
                        <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Địa chỉ</label>
                        <input type="text" class="form-input w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-primary focus:ring focus:ring-primary/20" id="address" name="address" placeholder="Nhập địa chỉ" required>
                    </div>
                    <div class="space-y-2">
                        <label for="plan" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Gói</label>
                        <select class="form-select w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-primary focus:ring focus:ring-primary/20" id="plan" name="plan" required>
                            @foreach (config('apps.common.zalo_mkt_plan_name') as $key => $value)
                                <option value="{{ $key }}">{{ $value['name'] }} ({{ $value['duration'] }} ngày)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-center justify-end space-x-3 pt-4">
                        <button type="button" class="btn btn-outline-danger px-4 py-2 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors" onclick="closeModalAdd()">Hủy</button>
                        <button type="submit" class="btn btn-primary px-4 py-2 rounded-lg hover:bg-primary/90 transition-colors">Thêm</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal sửa người dùng -->
    <div class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm overflow-y-auto" id="editUserModal" onclick="closeModalEdit(event)">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl w-full max-w-lg p-6 relative transform transition-all duration-300" onclick="event.stopPropagation()">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Chỉnh sửa người dùng</h3>
                    <button type="button" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors" onclick="closeModalEdit()">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form id="editUserForm" class="space-y-4">
                    @csrf
                    <input type="hidden" id="edit_user_id" name="id">
                    <input type="hidden" id="edit_app_id" name="app_id" value="1">
                    <div class="space-y-2">
                        <label for="edit_fullname" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Họ tên</label>
                        <input type="text" class="form-input w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-primary focus:ring focus:ring-primary/20" id="edit_fullname" name="fullname" placeholder="Nhập họ tên" required>
                    </div>
                    <div class="space-y-2">
                        <label for="edit_email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                        <input type="email" class="form-input w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-primary focus:ring focus:ring-primary/20" id="edit_email" name="email" placeholder="Nhập email" required>
                    </div>
                    <div class="space-y-2">
                        <label for="edit_phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Số điện thoại</label>
                        <input type="text" class="form-input w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-primary focus:ring focus:ring-primary/20" id="edit_phone" name="phone" placeholder="Nhập số điện thoại" required>
                    </div>
                    <div class="space-y-2">
                        <label for="edit_address" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Địa chỉ</label>
                        <input type="text" class="form-input w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-primary focus:ring focus:ring-primary/20" id="edit_address" name="address" placeholder="Nhập địa chỉ" required>
                    </div>
                    <div class="space-y-2">
                        <label for="edit_plan" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Gói</label>
                        <select class="form-select w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-primary focus:ring focus:ring-primary/20" id="edit_plan" name="plan" required>
                            @foreach (config('apps.common.zalo_mkt_plan_name') as $key => $value)
                                <option value="{{ $key }}">{{ $value['name'] }} ({{ $value['duration'] }} ngày)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label for="edit_is_active" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Trạng thái</label>
                        <select class="form-select w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-primary focus:ring focus:ring-primary/20" id="edit_is_active" name="is_active" required>
                            <option value="1">Hoạt động</option>
                            <option value="0">Không hoạt động</option>
                        </select>
                    </div>
                    <div class="flex items-center justify-end space-x-3 pt-4">
                        <button type="button" class="btn btn-outline-danger px-4 py-2 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors" onclick="closeModalEdit()">Hủy</button>
                        <button type="submit" class="btn btn-primary px-4 py-2 rounded-lg hover:bg-primary/90 transition-colors">Cập nhật</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal xóa người dùng -->
    <div class="fixed inset-0 z-[999] hidden overflow-y-auto bg-[black]/60 px-4" id="deleteUserModal" onclick="closeDeleteModal(event)">
        <div class="flex min-h-screen items-center justify-center">
            <div class="panel my-8 w-[90%] max-w-lg overflow-hidden rounded-lg border-0 p-0 md:w-full" onclick="event.stopPropagation()">
                <button type="button" class="absolute top-4 text-white-dark hover:text-dark ltr:right-4 rtl:left-4" onclick="closeDeleteModal()">
                    <img src="{{ asset('/template/admin/assets/images/icons/ic_close.svg') }}" alt="Icon">
                </button>
                <div class="bg-[#fbfbfb] py-3 text-lg font-medium ltr:pl-5 ltr:pr-[50px] rtl:pr-5 rtl:pl-[50px] dark:bg-[#121c2c]">
                    Xoá người dùng
                </div>
                <div class="p-5 text-center">
                    <div class="mx-auto w-fit rounded-full bg-danger p-4 text-white ring-4 ring-danger/30">
                        <img src="{{ asset('/template/admin/assets/images/icons/ic_delete.svg') }}" alt="Icon">
                    </div>
                    <div class="mx-auto mt-5 sm:w-3/4">Bạn có chắc chắn muốn xóa người dùng này không?</div>
                    <div class="mt-8 flex items-center justify-center">
                        <button type="button" class="btn btn-outline-danger" onclick="closeDeleteModal()">Huỷ</button>
                        <button type="button" class="btn btn-primary ltr:ml-4 rtl:mr-4" onclick="deleteUser()">Xoá</button>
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
        // Loading overlay
        const loadingOverlay = `
            <div id="ajax-loading-overlay" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[9999] hidden">
                <div class="flex items-center justify-center h-full">
                    <div class="bg-white/90 dark:bg-gray-800/90 p-6 rounded-xl shadow-2xl transform transition-all duration-300">
                        <div class="flex flex-col items-center space-y-4">
                            <div class="relative">
                                <div class="w-12 h-12 border-4 border-primary/30 border-t-primary rounded-full animate-spin"></div>
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-primary animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="text-gray-700 dark:text-gray-300 font-medium">Đang xử lý...</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">Vui lòng đợi trong giây lát</div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        $('body').append(loadingOverlay);

        // Loading functions
        const loading = {
            show: () => $('#ajax-loading-overlay').removeClass('hidden'),
            hide: () => $('#ajax-loading-overlay').addClass('hidden')
        };

        // Modal functions
        const modal = {
            add: {
                open: () => $('#addUserModal').removeClass('hidden'),
                close: () => $('#addUserModal').addClass('hidden')
            },
            edit: {
                open: () => $('#editUserModal').removeClass('hidden'),
                close: () => $('#editUserModal').addClass('hidden')
            },
            delete: {
                open: () => $('#deleteUserModal').removeClass('hidden'),
                close: () => $('#deleteUserModal').addClass('hidden')
            }
        };

        // Event handlers
        const handlers = {
            closeModalAdd: (event) => {
                if (!event || event.target === event.currentTarget) {
                    modal.add.close();
                }
            },
            closeModalEdit: (event) => {
                if (!event || event.target === event.currentTarget) {
                    modal.edit.close();
                }
            },
            closeDeleteModal: (event) => {
                if (!event || event.target === event.currentTarget) {
                    modal.delete.close();
                }
            },
            openAddModal: () => modal.add.open(),
            openEditModal: (userId) => {
                loading.show();
                $.ajax({
                    url: '{{ route('admin.user.tool.edit', ':id') }}'.replace(':id', userId),
                    type: 'GET',
                    success: (response) => {
                        if (response.success) {
                            const user = response.user;
                            $('#edit_user_id').val(user.id);
                            $('#edit_fullname').val(user.fullname);
                            $('#edit_email').val(user.email);
                            $('#edit_phone').val(user.phone);
                            $('#edit_address').val(user.address);
                            $('#edit_plan').val(user.plan);
                            $('#edit_is_active').val(user.is_active);
                            modal.edit.open();
                        }
                    },
                    complete: () => loading.hide()
                });
            },
            openDeleteModal: (userId) => {
                $('#deleteUserModal').data('userId', userId);
                modal.delete.open();
            },
            deleteUser: () => {
                const userId = $('#deleteUserModal').data('userId');
                loading.show();
                $.ajax({
                    url: '{{ route('admin.user.tool.delete', ':id') }}'.replace(':id', userId),
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: (response) => {
                        if (response.success) {
                            toastr.success(response.message);
                            modal.delete.close();
                            table.ajax.reload();
                        } else {
                            toastr.error(response.error);
                        }
                    },
                    complete: () => loading.hide()
                });
            }
        };

        // Initialize DataTable
        const table = $('#usersTable').DataTable({
            order: [
                [0, 'desc']
            ],
            processing: true,
            serverSide: true,
            pageLength: 10,
            lengthMenu: [
                [10, 25, 50, 100],
                [10, 25, 50, 100]
            ],
            language: {
                zeroRecords: 'Không tìm thấy dữ liệu',
                infoEmpty: 'Không có dữ liệu',
                search: 'Tìm kiếm:'
            },
            ajax: {
                url: '{{ route('admin.user.tool') }}',
                type: 'GET'
            },
            columns: [{
                    data: 'id'
                },
                {
                    data: 'fullname'
                },
                {
                    data: 'email'
                },
                {
                    data: 'phone'
                },
                {
                    data: 'address'
                },
                {
                    data: 'plan'
                },
                {
                    data: 'is_active',
                    render: (data) => data ?
                        '<span class="badge bg-success text-white rounded-full px-2 py-1">Hoạt động</span>' : '<span class="badge bg-danger text-white rounded-full px-2 py-1">Không hoạt động</span>'
                },
                {
                    data: 'subscription_end_date'
                },
                {
                    data: 'id',
                    render: (data) => `
                        <button class="btn btn-sm btn-info edit-user" data-id="${data}">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger delete-user" data-id="${data}">
                            <i class="fas fa-trash"></i>
                        </button>
                    `
                }
            ]
        });

        // Form submissions
        $('#addUserForm').on('submit', function(e) {
            e.preventDefault();
            loading.show();
            $.ajax({
                url: '{{ route('admin.user.tool.store') }}',
                type: 'POST',
                data: $(this).serialize(),
                success: (response) => {
                    if (response.success) {
                        toastr.success(response.message);
                        modal.add.close();
                        table.ajax.reload();
                    } else {
                        toastr.error(response.error);
                    }
                },
                error: (xhr) => {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        Object.values(errors).forEach(error => toastr.error(error[0]));
                    }
                },
                complete: () => loading.hide()
            });
        });

        $('#editUserForm').on('submit', function(e) {
            e.preventDefault();
            const userId = $('#edit_user_id').val();
            loading.show();
            $.ajax({
                url: '{{ route('admin.user.tool.update', ':id') }}'.replace(':id', userId),
                type: 'PUT',
                data: $(this).serialize(),
                success: (response) => {
                    if (response.success) {
                        toastr.success(response.message);
                        modal.edit.close();
                        table.ajax.reload();
                    } else {
                        toastr.error(response.error);
                    }
                },
                error: (xhr) => {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        Object.values(errors).forEach(error => toastr.error(error[0]));
                    }
                },
                complete: () => loading.hide()
            });
        });

        const dataTransactionTables = $('#table_transaction').DataTable({
            ajax: ({
                url: "{{ route('admin.user.tool.dataTransactionTable') }}",
                type: 'GET',
            }),
            columns: [{
                    data: 'order_code'
                },
                {
                    data: 'money'
                },
                {
                    data: 'date'
                },
            ],
            ordering: false // Tắt chức năng sắp xếp mặc định
        });

        // Event listeners
        $(document).on('click', '.edit-user', function() {
            handlers.openEditModal($(this).data('id'));
        });

        $(document).on('click', '.delete-user', function() {
            handlers.openDeleteModal($(this).data('id'));
        });

        // Global event handlers
        window.closeModalAdd = handlers.closeModalAdd;
        window.closeModalEdit = handlers.closeModalEdit;
        window.closeDeleteModal = handlers.closeDeleteModal;
        window.openAddModal = handlers.openAddModal;
        window.deleteUser = handlers.deleteUser;
    </script>
@endsection
