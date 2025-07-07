@extends('admin.layouts.app')
@section('title', 'Thông tin tài khoản')
@section('contents')
    <div class="mb-5">
        <ul class="flex space-x-2 rtl:space-x-reverse">
            <li>
                <a href="#" class="text-primary hover:underline">Dashboard</a>
            </li>
            <li class="before:content-['/'] ltr:before:mr-1 rtl:before:ml-1">
                <span>Thông tin tài khoản</span>
            </li>
        </ul>
    </div>

    <!-- Avatar Upload Panel -->
    <div class="panel mb-5">
        <div class="mb-5 rounded-md border border-[#ebedf2] bg-white p-4 dark:border-[#191e3a] dark:bg-[#0e1726]">
            <h6 class="mb-5 text-lg font-bold">Cập nhật Avatar</h6>

            <div class="flex flex-col items-center">
                <div class="relative mb-4">
                    <img id="avatar-preview" src="{{ $user->avatar ? Storage::url($user->avatar) :  asset('/template/admin/assets/images/user-profile.jpeg') }}" alt="Avatar"
                         class="h-32 w-32 rounded-full object-cover border-4 border-gray-200 dark:border-gray-600">

                    <div class="absolute bottom-0 right-0">
                        <label for="avatar-upload" class="cursor-pointer">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary text-white hover:bg-primary/80 transition-colors">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                        </label>
                        <input type="file" id="avatar-upload" accept="image/*" class="hidden">
                    </div>
                </div>

                <div id="avatar-message" class="hidden mt-2"></div>
            </div>
        </div>
    </div>

    <!-- Password Change Panel -->
    <div class="panel mb-5">
        <div class="mb-5 rounded-md border border-[#ebedf2] bg-white p-4 dark:border-[#191e3a] dark:bg-[#0e1726]">
            <h6 class="mb-5 text-lg font-bold">Đổi mật khẩu</h6>

            <form id="password-form" class="max-w-md">
                <div class="mb-4">
                    <label for="current_password" class="font-medium">Mật khẩu hiện tại</label>
                    <input id="current_password" name="current_password" type="password"
                           placeholder="Nhập mật khẩu hiện tại" class="form-input mt-1" required>
                </div>

                <div class="mb-4">
                    <label for="new_password" class="font-medium">Mật khẩu mới</label>
                    <input id="new_password" name="new_password" type="password"
                           placeholder="Nhập mật khẩu mới" class="form-input mt-1" required>
                </div>

                <div class="mb-6">
                    <label for="confirm_password" class="font-medium">Xác nhận mật khẩu</label>
                    <input id="confirm_password" name="confirm_password" type="password"
                           placeholder="Nhập lại mật khẩu mới" class="form-input mt-1" required>
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" id="reset-password-form" class="btn btn-outline-secondary">
                        Hủy bỏ
                    </button>
                    <button type="submit" id="change-password-btn" class="btn btn-primary">
                        <span class="btn-text">Đổi mật khẩu</span>
                        <span class="btn-loading hidden">
                            <svg class="animate-spin h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Đang xử lý...
                        </span>
                    </button>
                </div>

                <div id="password-message" class="hidden mt-4"></div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Avatar Upload Handler
            const AvatarManager = {
                MAX_FILE_SIZE: 5 * 1024 * 1024, // 5MB
                ALLOWED_TYPES: ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'],

                init() {
                    document.getElementById('avatar-upload').addEventListener('change', this.handleAvatarUpload.bind(this));
                },

                handleAvatarUpload(event) {
                    const file = event.target.files[0];
                    if (!file) return;

                    if (!this.validateFile(file)) return;

                    this.previewAndUpload(file);
                },

                validateFile(file) {
                    if (!this.ALLOWED_TYPES.includes(file.type)) {
                        this.showMessage('avatar-message', 'Chỉ chấp nhận file ảnh (JPG, PNG, WebP)', 'error');
                        return false;
                    }

                    if (file.size > this.MAX_FILE_SIZE) {
                        this.showMessage('avatar-message', 'Kích thước file không được vượt quá 5MB', 'error');
                        return false;
                    }

                    return true;
                },

                previewAndUpload(file) {
                    // Preview image
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        document.getElementById('avatar-preview').src = e.target.result;
                    };
                    reader.readAsDataURL(file);

                    // Upload to server
                    this.uploadAvatar(file);
                },

                async uploadAvatar(file) {
                    const formData = new FormData();
                    formData.append('avatar', file);

                    try {
                        const response = await fetch('/api/admin/profile/avatar', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: formData
                        });

                        const result = await response.json();
                        if (result.success) {

                            this.showMessage('avatar-message', result.message, 'success');
                            // Cập nhật avatar preview với URL từ server
                            if (result.data && result.data.avatar_url) {
                                document.getElementById('avatar-preview').src = result.data.avatar_url;
                            }
                        } else {
                            throw new Error(result.message || 'Có lỗi xảy ra khi tải lên');
                        }
                    } catch (error) {
                        console.error('Upload error:', error);
                        this.showMessage('avatar-message', 'Không thể tải lên ảnh. Vui lòng thử lại.', 'error');
                    }
                },

                showMessage(elementId, message, type) {
                    const messageEl = document.getElementById(elementId);
                    messageEl.textContent = message;
                    messageEl.className = `mt-2 text-sm px-3 py-2 rounded ${
                        type === 'error' ? 'bg-red-100 text-red-700 border border-red-200' :
                        type === 'success' ? 'bg-green-100 text-green-700 border border-green-200' :
                        'bg-blue-100 text-blue-700 border border-blue-200'
                    }`;
                    messageEl.classList.remove('hidden');

                    setTimeout(() => messageEl.classList.add('hidden'), 5000);
                }
            };

            // Password Change Handler
            const PasswordManager = {
                init() {
                    document.getElementById('password-form').addEventListener('submit', this.handlePasswordChange.bind(this));
                    document.getElementById('reset-password-form').addEventListener('click', this.resetPasswordForm.bind(this));
                },

                async handlePasswordChange(event) {
                    event.preventDefault();

                    const formData = new FormData(event.target);
                    const passwordData = {
                        current_password: formData.get('current_password'),
                        new_password: formData.get('new_password'),
                        confirm_password: formData.get('confirm_password')
                    };

                    // Validate passwords match
                    if (passwordData.new_password !== passwordData.confirm_password) {
                        this.showMessage('Mật khẩu xác nhận không khớp', 'error');
                        return;
                    }

                    // Validate password strength
                    if (passwordData.new_password.length < 6) {
                        this.showMessage('Mật khẩu mới phải có ít nhất 6 ký tự', 'error');
                        return;
                    }

                    this.toggleButtonLoading(true);

                    try {
                        const response = await fetch('/api/admin/profile/password', {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify(passwordData)
                        });

                        const result = await response.json();

                        if (result.success) {
                            this.showMessage(result.message, 'success');
                            this.resetPasswordForm();
                        } else {
                            throw new Error(result.message || 'Có lỗi xảy ra khi đổi mật khẩu');
                        }
                    } catch (error) {
                        console.error('Password change error:', error);
                        this.showMessage('Không thể đổi mật khẩu. Vui lòng thử lại.', 'error');
                    } finally {
                        this.toggleButtonLoading(false);
                    }
                },

                resetPasswordForm() {
                    document.getElementById('password-form').reset();
                    document.getElementById('password-message').classList.add('hidden');
                },

                toggleButtonLoading(isLoading) {
                    const button = document.getElementById('change-password-btn');
                    const btnText = button.querySelector('.btn-text');
                    const btnLoading = button.querySelector('.btn-loading');

                    if (isLoading) {
                        btnText.classList.add('hidden');
                        btnLoading.classList.remove('hidden');
                        button.disabled = true;
                    } else {
                        btnText.classList.remove('hidden');
                        btnLoading.classList.add('hidden');
                        button.disabled = false;
                    }
                },

                showMessage(message, type) {
                    const messageEl = document.getElementById('password-message');
                    messageEl.textContent = message;
                    messageEl.className = `mt-2 text-sm px-3 py-2 rounded ${
                        type === 'error' ? 'bg-red-100 text-red-700 border border-red-200' :
                        type === 'success' ? 'bg-green-100 text-green-700 border border-green-200' :
                        'bg-blue-100 text-blue-700 border border-blue-200'
                    }`;
                    messageEl.classList.remove('hidden');

                    setTimeout(() => messageEl.classList.add('hidden'), 5000);
                }
            };

            // Initialize both managers
            AvatarManager.init();
            PasswordManager.init();
        });
    </script>
@endsection
