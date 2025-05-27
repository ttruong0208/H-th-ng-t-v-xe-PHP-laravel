@extends('admin.layouts.app')

@section('title', 'Cài đặt hệ thống')
@section('contents')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-lg-12">
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="flex justify-between items-center px-6 py-4 border-b">
                        <h3 class="text-lg font-medium text-gray-800">Cài đặt hệ thống</h3>
                        <div class="flex items-center gap-2">
                            <button type="button" class="btn btn-primary" id="save-all-settings">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="inline-block mr-2">
                                    <path d="M5 12L9.5 16.5L19 7" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                Lưu tất cả cài đặt
                            </button>
                        </div>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success m-4 alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger m-4 alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Tabs -->
                    <div class="panel px-6 py-4">
                        <!-- Horizontal Tabs Navigation -->
                        <div class="mb-5 border-b border-gray-200">
                            <ul class="flex flex-wrap text-sm font-medium text-center" role="tablist">
                                <li class="mr-2">
                                    <a href="javascript:;" class="inline-block px-4 py-3 rounded-t-lg text-primary border-b-2 border-primary active-tab" data-tab="general">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="inline-block mr-1">
                                            <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.5"></circle>
                                            <path opacity="0.5" d="M13.7654 2.15224C13.3978 2 12.9319 2 12 2C11.0681 2 10.6022 2 10.2346 2.15224C9.74457 2.35523 9.35522 2.74458 9.15223 3.23463C9.05957 3.45834 9.0233 3.7185 9.00911 4.09799C8.98826 4.65568 8.70226 5.17189 8.21894 5.45093C7.73564 5.72996 7.14559 5.71954 6.65219 5.45876C6.31645 5.2813 6.07301 5.18262 5.83294 5.15102C5.30704 5.08178 4.77518 5.22429 4.35436 5.5472C4.03874 5.78938 3.80577 6.1929 3.33983 6.99993C2.87389 7.80697 2.64092 8.21048 2.58899 8.60491C2.51976 9.1308 2.66227 9.66266 2.98518 10.0835C3.13256 10.2756 3.3397 10.437 3.66119 10.639C4.1338 10.936 4.43789 11.4419 4.43786 12C4.43783 12.5581 4.13375 13.0639 3.66118 13.3608C3.33965 13.5629 3.13248 13.7244 2.98508 13.9165C2.66217 14.3373 2.51966 14.8691 2.5889 15.395C2.64082 15.7894 2.87379 16.193 3.33973 17C3.80568 17.807 4.03865 18.2106 4.35426 18.4527C4.77508 18.7756 5.30694 18.9181 5.83284 18.8489C6.07289 18.8173 6.31632 18.7186 6.65204 18.5412C7.14547 18.2804 7.73556 18.27 8.2189 18.549C8.70224 18.8281 8.98826 19.3443 9.00911 19.9021C9.02331 20.2815 9.05957 20.5417 9.15223 20.7654C9.35522 21.2554 9.74457 21.6448 10.2346 21.8478C10.6022 22 11.0681 22 12 22C12.9319 22 13.3978 22 13.7654 21.8478C14.2554 21.6448 14.6448 21.2554 14.8477 20.7654C14.9404 20.5417 14.9767 20.2815 14.9909 19.902C15.0117 19.3443 15.2977 18.8281 15.781 18.549C16.2643 18.2699 16.8544 18.2804 17.3479 18.5412C17.6836 18.7186 17.927 18.8172 18.167 18.8488C18.6929 18.9181 19.2248 18.7756 19.6456 18.4527C19.9612 18.2105 20.1942 17.807 20.6601 16.9999C21.1261 16.1929 21.3591 15.7894 21.411 15.395C21.4802 14.8691 21.3377 14.3372 21.0148 13.9164C20.8674 13.7243 20.6602 13.5628 20.3387 13.3608C19.8662 13.0639 19.5621 12.558 19.5621 11.9999C19.5621 11.4418 19.8662 10.9361 20.3387 10.6392C20.6603 10.4371 20.8675 10.2757 21.0149 10.0835C21.3378 9.66273 21.4803 9.13087 21.4111 8.60497C21.3592 8.21055 21.1262 7.80703 20.6602 7C20.1943 6.19297 19.9613 5.78945 19.6457 5.54727C19.2249 5.22436 18.693 5.08185 18.1671 5.15109C17.9271 5.18269 17.6837 5.28136 17.3479 5.4588C16.8545 5.71959 16.2644 5.73002 15.7811 5.45096C15.2977 5.17191 15.0117 4.65566 14.9909 4.09794C14.9767 3.71848 14.9404 3.45833 14.8477 3.23463C14.6448 2.74458 14.2554 2.35523 13.7654 2.15224Z" stroke="currentColor" stroke-width="1.5"></path>
                                        </svg>
                                        Cài đặt chung
                                    </a>
                                </li>
                                <li class="mr-2">
                                    <a href="javascript:;" class="inline-block px-4 py-3 rounded-t-lg hover:text-primary hover:border-b-2 hover:border-primary transition-all" data-tab="contact">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="inline-block mr-1">
                                            <path d="M16.1007 13.359L16.5562 12.9062C17.1858 12.2801 18.1672 12.1515 18.9728 12.5894L20.8833 13.628C22.1102 14.2949 22.3806 15.9295 21.4217 16.883L20.0011 18.2954C19.6399 18.6546 19.1917 18.9171 18.6763 18.9651M4.00289 5.74561C3.96765 5.12559 4.25823 4.56668 4.69185 4.13552L6.26145 2.57483C7.13596 1.70529 8.61028 1.83992 9.37326 2.85908L10.6342 4.54348C11.2507 5.36691 11.1841 6.49484 10.4775 7.19738L10.1907 7.48257" stroke="currentColor" stroke-width="1.5"></path>
                                            <path opacity="0.5" d="M18.6763 18.9651C17.0469 19.117 13.0622 18.9492 8.8154 14.7266C4.81076 10.7447 4.09308 7.33182 4.00293 5.74561" stroke="currentColor" stroke-width="1.5"></path>
                                            <path opacity="0.5" d="M16.1007 13.3589C16.1007 13.3589 15.0181 14.4353 12.0631 11.4971C9.10807 8.55886 10.1907 7.48242 10.1907 7.48242" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                        </svg>
                                        Thông tin liên hệ
                                    </a>
                                </li>
                                <li class="mr-2">
                                    <a href="javascript:;" class="inline-block px-4 py-3 rounded-t-lg hover:text-primary hover:border-b-2 hover:border-primary transition-all" data-tab="social">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="inline-block mr-1">
                                            <path d="M2 12H5.88889M18.1111 12H22M6 12C6 15.3137 8.68629 18 12 18C15.3137 18 18 15.3137 18 12C18 8.68629 15.3137 6 12 6C8.68629 6 6 8.68629 6 12Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                            <path opacity="0.5" d="M5.88889 12C5.88889 9.48223 7.48223 7.12535 10 6.23452M18.1111 12C18.1111 9.48223 16.5178 7.12535 14 6.23452" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                        </svg>
                                        Mạng xã hội
                                    </a>
                                </li>
                                <li class="mr-2">
                                    <a href="javascript:;" class="inline-block px-4 py-3 rounded-t-lg hover:text-primary hover:border-b-2 hover:border-primary transition-all" data-tab="commission">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="inline-block mr-1">
                                            <path d="M18.04 13.55C17.62 13.96 17.38 14.55 17.44 15.18C17.53 16.26 18.52 17.05 19.6 17.05H21.5V18.24C21.5 20.31 19.81 22 17.74 22H6.26C4.19 22 2.5 20.31 2.5 18.24V11.51C2.5 9.44001 4.19 7.75 6.26 7.75H17.74C19.81 7.75 21.5 9.44001 21.5 11.51V12.95H19.48C18.92 12.95 18.41 13.17 18.04 13.55Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path opacity="0.5" d="M2.5 15.0961C2.5 15.0961 2.7 14.6461 3.2 14.5661C3.7 14.4861 6.7 14.2361 9.05 15.7961C13.7 18.7461 21.35 15.5961 21.47 15.5361" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path opacity="0.5" d="M12 12C13.1046 12 14 11.1046 14 10C14 8.89543 13.1046 8 12 8C10.8954 8 10 8.89543 10 10C10 11.1046 10.8954 12 12 12Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                        Hoa hồng
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:;" class="inline-block px-4 py-3 rounded-t-lg hover:text-primary hover:border-b-2 hover:border-primary transition-all" data-tab="payment">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="inline-block mr-1">
                                            <circle cx="12" cy="9" r="5" stroke="currentColor" stroke-width="1.5"></circle>
                                            <path opacity="0.5" d="M19 15.9C18.5 15.9 17.8 16.3 17 16.9C16.207 17.5 15.3 18 14.8 18H3C3 17.4 3.4 16.8 4.2 16.2C5 15.6 6.1 15.1 7.2 14.7C8.3 14.3 9.7 14 10.8 13.9" stroke="currentColor" stroke-width="1.5"></path>
                                        </svg>
                                        Thanh toán
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <!-- Tab Contents -->
                        <div class="text-sm">
                            <form id="settingsForm" action="{{ route('admin.settings.save') }}" method="POST">
                                @csrf
                                <!-- General Settings -->
                                <div class="tab-content active" id="general-tab">
                                    <div class="p-4 bg-gray-50 rounded-lg mb-6">
                                        <h4 class="font-semibold text-lg mb-2 text-primary">Cài đặt chung</h4>
                                        <p class="text-gray-600 text-sm">Quản lý thông tin chung của website</p>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                        @foreach($generalSettings as $setting)
                                            <div class="mb-4">
                                                <label for="{{ $setting->key }}" class="block text-sm font-medium mb-2">{{ $setting->description }}</label>
                                                @if($setting->type == 'text')
                                                    <input type="text" class="form-control" id="{{ $setting->key }}" name="{{ $setting->key }}" value="{{ $setting->value }}" placeholder="{{ $setting->description }}">
                                                @elseif($setting->type == 'boolean')
                                                    <label class="inline-flex items-center cursor-pointer">
                                                        <input type="checkbox" class="sr-only peer" name="{{ $setting->key }}" value="1" {{ $setting->value ? 'checked' : '' }}>
                                                        <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                                        <span class="ms-3 text-sm font-medium text-gray-600">{{ $setting->value ? 'Đã bật' : 'Đã tắt' }}</span>
                                                    </label>
                                                @elseif($setting->type == 'number')
                                                    <input type="number" class="form-control" id="{{ $setting->key }}" name="{{ $setting->key }}" value="{{ $setting->value }}" placeholder="{{ $setting->description }}">
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Contact Settings -->
                                <div class="tab-content hidden" id="contact-tab">
                                    <div class="p-4 bg-gray-50 rounded-lg mb-6">
                                        <h4 class="font-semibold text-lg mb-2 text-primary">Thông tin liên hệ</h4>
                                        <p class="text-gray-600 text-sm">Quản lý thông tin liên hệ của công ty</p>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                        @foreach($contactSettings as $setting)
                                            <div class="mb-4">
                                                <label for="{{ $setting->key }}" class="block text-sm font-medium mb-2">{{ $setting->description }}</label>
                                                <input type="text" class="form-control" id="{{ $setting->key }}" name="{{ $setting->key }}" value="{{ $setting->value }}" placeholder="{{ $setting->description }}">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Social Settings -->
                                <div class="tab-content hidden" id="social-tab">
                                    <div class="p-4 bg-gray-50 rounded-lg mb-6">
                                        <h4 class="font-semibold text-lg mb-2 text-primary">Mạng xã hội</h4>
                                        <p class="text-gray-600 text-sm">Quản lý liên kết đến các trang mạng xã hội</p>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                        @foreach($socialSettings as $setting)
                                            <div class="mb-4">
                                                <label for="{{ $setting->key }}" class="block text-sm font-medium mb-2">{{ $setting->description }}</label>
                                                <div class="flex">
                                                    <span class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-200 border border-e-0 border-gray-300 rounded-s-md">
                                                        <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                                            <path d="M13.8 10.5 21.9 2.4a1 1 0 0 0-1.4-1.4L2.4 18.1a1 1 0 0 0 0 1.4l.5.5h3.4a1 1 0 0 0 .7-.3L9.5 17l4.3-6.5Z"/>
                                                        </svg>
                                                    </span>
                                                    <input type="text" class="form-control rounded-none rounded-e-md" id="{{ $setting->key }}" name="{{ $setting->key }}" value="{{ $setting->value }}" placeholder="{{ $setting->description }}">
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Commission Settings -->
                                <div class="tab-content hidden" id="commission-tab">
                                    <div class="p-4 bg-gray-50 rounded-lg mb-6">
                                        <h4 class="font-semibold text-lg mb-2 text-primary">Cài đặt hoa hồng</h4>
                                        <p class="text-gray-600 text-sm">Quản lý tỷ lệ hoa hồng cho các dịch vụ</p>
                                    </div>

                                    <div class="grid grid-cols-1 gap-5">
                                        @foreach($commissionSettings as $setting)
                                            <div class="mb-4">
                                                <label for="{{ $setting->key }}" class="block text-sm font-medium mb-2">{{ $setting->description }}</label>
                                                <div class="flex items-center">
                                                    <input type="number" class="form-control" id="{{ $setting->key }}" name="{{ $setting->key }}" value="{{ $setting->value }}" placeholder="{{ $setting->description }}">
                                                    <span class="ml-2 text-gray-700 font-medium">{{ str_contains($setting->description, '%') ? '%' : 'VNĐ' }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Payment Settings -->
                                <div class="tab-content hidden" id="payment-tab">
                                    <div class="p-4 bg-gray-50 rounded-lg mb-6">
                                        <h4 class="font-semibold text-lg mb-2 text-primary">Cài đặt thanh toán</h4>
                                        <p class="text-gray-600 text-sm">Quản lý thông tin thanh toán và cổng thanh toán</p>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                        @foreach($paymentSettings as $setting)
                                            <div class="mb-4">
                                                <label for="{{ $setting->key }}" class="block text-sm font-medium mb-2">{{ $setting->description }}</label>
                                                <input type="text" class="form-control" id="{{ $setting->key }}" name="{{ $setting->key }}" value="{{ $setting->value }}" placeholder="{{ $setting->description }}">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="mt-6 flex justify-end">
                                    <button type="submit" class="btn btn-primary">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="inline-block mr-2">
                                            <path d="M5 12L9.5 16.5L19 7" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        Lưu tất cả cài đặt
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('settingsForm');
            const tabs = document.querySelectorAll('[data-tab]');
            const tabContents = document.querySelectorAll('.tab-content');
            const saveAllBtn = document.getElementById('save-all-settings');

            // Tab handling
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const target = this.getAttribute('data-tab');

                    // Remove active class from all tabs
                    tabs.forEach(t => {
                        t.classList.remove('text-primary', 'border-b-2', 'border-primary');
                        t.classList.add('hover:text-primary', 'hover:border-b-2', 'hover:border-primary');
                    });

                    // Add active class to clicked tab
                    this.classList.add('text-primary', 'border-b-2', 'border-primary');
                    this.classList.remove('hover:text-primary', 'hover:border-b-2', 'hover:border-primary');

                    // Hide all tab contents
                    tabContents.forEach(content => {
                        content.classList.add('hidden');
                        content.classList.remove('active');
                    });

                    // Show the selected tab content
                    const contentToShow = document.getElementById(target + '-tab');
                    if (contentToShow) {
                        contentToShow.classList.remove('hidden');
                        contentToShow.classList.add('active');
                    }
                });
            });

            // Form submit handling
            form.addEventListener('submit', function(e) {
                const submitBtn = form.querySelector('button[type="submit"]');
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Đang lưu...';
                submitBtn.disabled = true;
            });

            // Save all button handling (same as form submit)
            saveAllBtn.addEventListener('click', function() {
                form.submit();
            });

            // Toggle switch label update
            const toggleSwitches = document.querySelectorAll('input[type="checkbox"]');
            toggleSwitches.forEach(toggle => {
                toggle.addEventListener('change', function() {
                    const label = this.nextElementSibling.nextElementSibling;
                    if (this.checked) {
                        label.textContent = 'Đã bật';
                    } else {
                        label.textContent = 'Đã tắt';
                    }
                });
            });
        });
    </script>
@endsection
