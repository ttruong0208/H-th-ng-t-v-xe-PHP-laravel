@extends('admin.layouts.app')

@section('title', 'Cài đặt hệ thống')
@section('contents')
    <!-- breadcrumb -->
    <div class="mb-5">
        <ul class="flex space-x-2 rtl:space-x-reverse">
            <li>
                <a href="#" class="text-primary hover:underline">Dashboard</a>
            </li>
            <li class="before:content-['/'] ltr:before:mr-1 rtl:before:ml-1">
                <span>Cài đặt hệ thống</span>
            </li>
        </ul>
    </div>

    <!-- page header with save button -->
    <div class="panel mb-5">
        <div class="flex items-center justify-between p-5">
            <div>
                <h2 class="text-xl font-semibold text-white-dark dark:font-bold">Cài đặt hệ thống</h2>
                <p class="text-white-dark text-sm mt-1 dark:text-[#E0E0E0]">Quản lý cấu hình toàn bộ hệ thống</p>
            </div>
            <button type="button" class="btn btn-primary shadow-[0_10px_20px_-10px_rgba(67,97,238,0.44)]" id="quick-save-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="ltr:mr-2 rtl:ml-2">
                    <path d="M5 12L9.5 16.5L19 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Lưu nhanh
            </button>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success-light mb-5">
            <div class="flex items-center">
                <svg class="w-5 h-5 ltr:mr-3 rtl:ml-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                        clip-rule="evenodd"></path>
                </svg>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger-light mb-5">
            <div class="flex items-center">
                <svg class="w-5 h-5 ltr:mr-3 rtl:ml-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                        clip-rule="evenodd"></path>
                </svg>
                {{ session('error') }}
            </div>
        </div>
    @endif

    <!-- Main Panel with Tabs -->
    <div class="panel">
        <div class="mb-5">
            <!-- Tab Navigation -->
            <div class="flex flex-wrap border-b border-white-light dark:border-[#191e3a]" style="gap: 10px">
                <a href="javascript:;" class="border-b border-primary p-3 text-primary !outline-none active-tab dark:text-gray-400" data-tab="general">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                        class="h-4 w-4 ltr:mr-2 rtl:ml-2">
                        <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.5"></circle>
                        <path opacity="0.5"
                            d="M13.7654 2.15224C13.3978 2 12.9319 2 12 2C11.0681 2 10.6022 2 10.2346 2.15224C9.74457 2.35523 9.35522 2.74458 9.15223 3.23463C9.05957 3.45834 9.0233 3.7185 9.00911 4.09799C8.98826 4.65568 8.70226 5.17189 8.21894 5.45093C7.73564 5.72996 7.14559 5.71954 6.65219 5.45876C6.31645 5.2813 6.07301 5.18262 5.83294 5.15102C5.30704 5.08178 4.77518 5.22429 4.35436 5.5472C4.03874 5.78938 3.80577 6.1929 3.33983 6.99993C2.87389 7.80697 2.64092 8.21048 2.58899 8.60491C2.51976 9.1308 2.66227 9.66266 2.98518 10.0835C3.13256 10.2756 3.3397 10.437 3.66119 10.639C4.1338 10.936 4.43789 11.4419 4.43786 12C4.43783 12.5581 4.13375 13.0639 3.66118 13.3608C3.33965 13.5629 3.13248 13.7244 2.98508 13.9165C2.66217 14.3373 2.51966 14.8691 2.5889 15.395C2.64082 15.7894 2.87379 16.193 3.33973 17C3.80568 17.807 4.03865 18.2106 4.35426 18.4527C4.77508 18.7756 5.30694 18.9181 5.83284 18.8489C6.07289 18.8173 6.31632 18.7186 6.65204 18.5412C7.14547 18.2804 7.73556 18.27 8.2189 18.549C8.70224 18.8281 8.98826 19.3443 9.00911 19.9021C9.02331 20.2815 9.05957 20.5417 9.15223 20.7654C9.35522 21.2554 9.74457 21.6448 10.2346 21.8478C10.6022 22 11.0681 22 12 22C12.9319 22 13.3978 22 13.7654 21.8478C14.2554 21.6448 14.6448 21.2554 14.8477 20.7654C14.9404 20.5417 14.9767 20.2815 14.9909 19.902C15.0117 19.3443 15.2977 18.8281 15.781 18.549C16.2643 18.2699 16.8544 18.2804 17.3479 18.5412C17.6836 18.7186 17.927 18.8172 18.167 18.8488C18.6929 18.9181 19.2248 18.7756 19.6456 18.4527C19.9612 18.2105 20.1942 17.807 20.6601 16.9999C21.1261 16.1929 21.3591 15.7894 21.411 15.395C21.4802 14.8691 21.3377 14.3372 21.0148 13.9164C20.8674 13.7243 20.6602 13.5628 20.3387 13.3608C19.8662 13.0639 19.5621 12.558 19.5621 11.9999C19.5621 11.4418 19.8662 10.9361 20.3387 10.6392C20.6603 10.4371 20.8675 10.2757 21.0149 10.0835C21.3378 9.66273 21.4803 9.13087 21.4111 8.60497C21.3592 8.21055 21.1262 7.80703 20.6602 7C20.1943 6.19297 19.9613 5.78945 19.6457 5.54727C19.2249 5.22436 18.693 5.08185 18.1671 5.15109C17.9271 5.18269 17.6837 5.28136 17.3479 5.4588C16.8545 5.71959 16.2644 5.73002 15.7811 5.45096C15.2977 5.17191 15.0117 4.65566 14.9909 4.09794C14.9767 3.71848 14.9404 3.45833 14.8477 3.23463C14.6448 2.74458 14.2554 2.35523 13.7654 2.15224Z"
                            stroke="currentColor" stroke-width="1.5"></path>
                    </svg>
                    Chung
                </a>
                <a href="javascript:;" class="p-3 hover:border-b hover:border-primary hover:text-primary dark:text-gray-400" data-tab="contact">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                        class="h-4 w-4 ltr:mr-2 rtl:ml-2">
                        <path
                            d="M16.1007 13.359L16.5562 12.9062C17.1858 12.2801 18.1672 12.1515 18.9728 12.5894L20.8833 13.628C22.1102 14.2949 22.3806 15.9295 21.4217 16.883L20.0011 18.2954C19.6399 18.6546 19.1917 18.9171 18.6763 18.9651M4.00289 5.74561C3.96765 5.12559 4.25823 4.56668 4.69185 4.13552L6.26145 2.57483C7.13596 1.70529 8.61028 1.83992 9.37326 2.85908L10.6342 4.54348C11.2507 5.36691 11.1841 6.49484 10.4775 7.19738L10.1907 7.48257"
                            stroke="currentColor" stroke-width="1.5"></path>
                        <path opacity="0.5"
                            d="M18.6763 18.9651C17.0469 19.117 13.0622 18.9492 8.8154 14.7266C4.81076 10.7447 4.09308 7.33182 4.00293 5.74561"
                            stroke="currentColor" stroke-width="1.5"></path>
                        <path opacity="0.5"
                            d="M16.1007 13.3589C16.1007 13.3589 15.0181 14.4353 12.0631 11.4971C9.10807 8.55886 10.1907 7.48242 10.1907 7.48242"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                    </svg>
                    Liên hệ
                </a>
                <a href="javascript:;" class="p-3 hover:border-b hover:border-primary hover:text-primary dark:text-gray-400" data-tab="social">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                        class="h-4 w-4 ltr:mr-2 rtl:ml-2">
                        <path
                            d="M2 12H5.88889M18.1111 12H22M6 12C6 15.3137 8.68629 18 12 18C15.3137 18 18 15.3137 18 12C18 8.68629 15.3137 6 12 6C8.68629 6 6 8.68629 6 12Z"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                        <path opacity="0.5"
                            d="M5.88889 12C5.88889 9.48223 7.48223 7.12535 10 6.23452M18.1111 12C18.1111 9.48223 16.5178 7.12535 14 6.23452"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                    </svg>
                    Mạng XH
                </a>
                <a href="javascript:;" class="p-3 hover:border-b hover:border-primary hover:text-primary dark:text-gray-400" data-tab="commission">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                        class="h-4 w-4 ltr:mr-2 rtl:ml-2">
                        <path
                            d="M18.04 13.55C17.62 13.96 17.38 14.55 17.44 15.18C17.53 16.26 18.52 17.05 19.6 17.05H21.5V18.24C21.5 20.31 19.81 22 17.74 22H6.26C4.19 22 2.5 20.31 2.5 18.24V11.51C2.5 9.44001 4.19 7.75 6.26 7.75H17.74C19.81 7.75 21.5 9.44001 21.5 11.51V12.95H19.48C18.92 12.95 18.41 13.17 18.04 13.55Z"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.5"
                            d="M2.5 15.0961C2.5 15.0961 2.7 14.6461 3.2 14.5661C3.7 14.4861 6.7 14.2361 9.05 15.7961C13.7 18.7461 21.35 15.5961 21.47 15.5361"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.5"
                            d="M12 12C13.1046 12 14 11.1046 14 10C14 8.89543 13.1046 8 12 8C10.8954 8 10 8.89543 10 10C10 11.1046 10.8954 12 12 12Z"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    Hoa hồng
                </a>
                <a href="javascript:;" class="p-3 hover:border-b hover:border-primary hover:text-primary dark:text-gray-400" data-tab="payment">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                        class="h-4 w-4 ltr:mr-2 rtl:ml-2">
                        <circle cx="12" cy="9" r="5" stroke="currentColor" stroke-width="1.5"></circle>
                        <path opacity="0.5"
                            d="M19 15.9C18.5 15.9 17.8 16.3 17 16.9C16.207 17.5 15.3 18 14.8 18H3C3 17.4 3.4 16.8 4.2 16.2C5 15.6 6.1 15.1 7.2 14.7C8.3 14.3 9.7 14 10.8 13.9"
                            stroke="currentColor" stroke-width="1.5"></path>
                    </svg>
                    Thanh toán
                </a>
            </div>
        </div>

        <!-- Form -->
        <form id="settingsForm" action="{{ route('admin.settings.save') }}" method="POST">
            @csrf

            <!-- General Settings Tab -->
            <div class="tab-content active" id="general-tab">
                <div class="space-y-4">
                    <div
                        class="flex items-center py-2 text-[#e0e6ed] before:w-1 before:h-5 before:bg-primary before:inline-block before:relative before:opacity-[0.15] before:rounded before:ltr:mr-2 before:rtl:ml-2">
                        <span class="dark:text-white text-white-dark font-semibold text-md">CÀI ĐẶT CHUNG</span>
                    </div>

                    {{-- --}}
                    <div class="flex justify-around">
                        <div class="flex flex-col gap-2">
                            <h3 class="font-bold text-xl">Logo Công ty</h3>
                            <div class="border border-dashed border-gray-300 flex flex-col gap-2" style="padding: 40px 25px">
                                <input type="file" id="logoUpload" accept="image/*" />
                                <p id="uploadMessage" class="text-sm text-gray-600"></p>
                            </div>
                        </div>

                        <div class="flex flex-col gap-2">
                            <h3 class="font-bold text-xl">Chọn màu chính</h3>
                            <div class="grid grid-cols-4" style="gap: 15px 18px">
                                <div class="rounded-full color-option w-9 h-9 cursor-pointer border border-gray-600" style="background-color: #ffffff;  color:
                                black;"></div>
                                <div class="rounded-full color-option w-9 h-9 cursor-pointer" style="background-color: #3498db; color: white;"></div>
                                <div class="rounded-full color-option w-9 h-9 cursor-pointer" style="background-color: #e74c3c; color: white;"></div>
                                <div class="rounded-full color-option w-9 h-9 cursor-pointer" style="background-color: #e67e22; color: white;"></div>
                                <div class="rounded-full color-option w-9 h-9 cursor-pointer" style="background-color: #2980b9; color: white;"></div>
                                <div class="rounded-full color-option w-9 h-9 cursor-pointer" style="background-color: #1abc9c; color: white;"></div>
                                <div class="rounded-full color-option w-9 h-9 cursor-pointer" style="background-color: #2ecc71; color: white;"></div>
                                <div class="rounded-full color-option w-9 h-9 cursor-pointer" style="background-color: #eccc68; color: white;"></div>
                            </div>
                        </div>

                    </div>

                    <div class="space-y-3">
                        @foreach ($generalSettings as $setting)
                            <div class="flex items-center justify-between py-2 px-0">
                                <div class="flex-1">
                                    <label for="{{ $setting->key }}" class="text-white-dark font-medium mb-0">{{ $setting->description }}</label>
                                </div>
                                <div class="flex-shrink-0 w-64">
                                    @if ($setting->type == 'text')
                                        <input type="text" class="form-input" id="{{ $setting->key }}" name="{{ $setting->key }}"
                                            value="{{ $setting->value }}" placeholder="{{ $setting->description }}">
                                    @elseif($setting->type == 'boolean')
                                        <label class="w-12 h-6 relative">
                                            <input type="checkbox" class="custom_switch absolute w-full h-full opacity-0 z-10 cursor-pointer peer"
                                                id="{{ $setting->key }}" name="{{ $setting->key }}" value="1"
                                                {{ $setting->value ? 'checked' : '' }} />
                                            <span
                                                class="bg-[#ebedf2] dark:bg-dark block h-full rounded-full before:absolute before:left-1 before:bg-white dark:before:bg-white-dark dark:bg-[#1b2e4b] before:bottom-1 before:w-4 before:h-4 before:rounded-full before:transition-all before:duration-300 peer-checked:before:left-7 peer-checked:bg-primary"></span>
                                        </label>
                                    @elseif($setting->type == 'number')
                                        <input type="number" class="form-input" id="{{ $setting->key }}" name="{{ $setting->key }}"
                                            value="{{ $setting->value }}" placeholder="{{ $setting->description }}">
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Contact Settings Tab -->
            <div class="tab-content hidden" id="contact-tab">
                <div class="space-y-4">
                    <div
                        class="flex items-center py-2 text-[#e0e6ed] before:w-1 before:h-5 before:bg-success before:inline-block before:relative before:opacity-[0.15] before:rounded before:ltr:mr-2 before:rtl:ml-2">
                        <span class="text-black dark:text-[#506690] dark:text-white-dark font-semibold text-md">THÔNG TIN LIÊN HỆ</span>
                    </div>

                    <div class="space-y-3">
                        @foreach ($contactSettings as $setting)
                            <div class="flex items-center justify-between py-2 px-0">
                                <div class="flex-1">
                                    <label for="{{ $setting->key }}" class="text-white-dark font-medium mb-0">{{ $setting->description }}</label>
                                </div>
                                <div class="flex-shrink-0 w-64">
                                    <input type="text" class="form-input" id="{{ $setting->key }}" name="{{ $setting->key }}"
                                        value="{{ $setting->value }}" placeholder="{{ $setting->description }}">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Social Settings Tab -->
            <div class="tab-content hidden" id="social-tab">
                <div class="space-y-4">
                    <div
                        class="flex items-center py-2 text-[#e0e6ed] before:w-1 before:h-5 before:bg-secondary before:inline-block before:relative before:opacity-[0.15] before:rounded before:ltr:mr-2 before:rtl:ml-2">
                        <span class="text-black dark:text-[#506690] dark:text-white-dark font-semibold text-md">MẠNG XÃ HỘI</span>
                    </div>

                    <div class="space-y-3">
                        @foreach ($socialSettings as $setting)
                            <div class="flex items-center justify-between py-2 px-0">
                                <div class="flex-1">
                                    <label for="{{ $setting->key }}" class="text-white-dark font-medium mb-0">{{ $setting->description }}</label>
                                </div>
                                <div class="flex-shrink-0 w-64">
                                    <div class="relative">
                                        <input type="text" class="form-input ltr:pl-10 rtl:pr-10" id="{{ $setting->key }}"
                                            name="{{ $setting->key }}" value="{{ $setting->value }}" placeholder="{{ $setting->description }}">
                                        <span class="absolute ltr:left-3 rtl:right-3 top-1/2 -translate-y-1/2">
                                            <svg class="w-4 h-4 text-white-dark" fill="currentColor" viewBox="0 0 24 24">
                                                <path
                                                    d="M13.8 10.5 21.9 2.4a1 1 0 0 0-1.4-1.4L2.4 18.1a1 1 0 0 0 0 1.4l.5.5h3.4a1 1 0 0 0 .7-.3L9.5 17l4.3-6.5Z" />
                                            </svg>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Commission Settings Tab -->
            <div class="tab-content hidden" id="commission-tab">
                <div class="space-y-4">
                    <div
                        class="flex items-center py-2 text-[#e0e6ed] before:w-1 before:h-5 before:bg-warning before:inline-block before:relative before:opacity-[0.15] before:rounded before:ltr:mr-2 before:rtl:ml-2">
                        <span class="text-black dark:text-[#506690] dark:text-white-dark font-semibold text-md">CÀI ĐẶT HOA HỒNG</span>
                    </div>

                    <div class="space-y-3">
                        @foreach ($commissionSettings as $setting)
                            <div class="flex items-center justify-between py-3 px-4 bg-warning-light/10 rounded-lg border border-warning-light/20">
                                <div class="flex-1">
                                    <label for="{{ $setting->key }}" class="text-white-dark font-medium mb-0">{{ $setting->description }}</label>
                                    <div class="text-xs text-white-dark/70 mt-1">Nhập số tiền hoa hồng cố định</div>
                                </div>
                                <div class="flex-shrink-0 w-48">
                                    <div class="relative">
                                        <input type="number" class="form-input text-right font-semibold" id="{{ $setting->key }}"
                                            name="{{ $setting->key }}" value="{{ $setting->value }}" placeholder="0" min="0" step="1000">
                                        <span
                                            class="absolute ltr:right-3 rtl:left-3 top-1/2 -translate-y-1/2 text-warning font-medium text-xs">VNĐ</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Payment Settings Tab -->
            <div class="tab-content hidden" id="payment-tab">
                <div class="space-y-4">
                    <div
                        class="flex items-center py-2 text-[#e0e6ed] before:w-1 before:h-5 before:bg-info before:inline-block before:relative before:opacity-[0.15] before:rounded before:ltr:mr-2 before:rtl:ml-2">
                        <span class="text-black dark:text-[#506690] dark:text-white-dark font-semibold text-md">CÀI ĐẶT THANH TOÁN</span>
                    </div>

                    <div class="space-y-3">
                        @foreach ($paymentSettings as $setting)
                            <div class="flex items-center justify-between py-2 px-0">
                                <div class="flex-1">
                                    <label for="{{ $setting->key }}" class="text-white-dark font-medium mb-0">{{ $setting->description }}</label>
                                </div>
                                <div class="flex-shrink-0 w-64">
                                    <input type="text" class="form-input" id="{{ $setting->key }}" name="{{ $setting->key }}"
                                        value="{{ $setting->value }}" placeholder="{{ $setting->description }}">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end gap-3 pt-5 mt-6 border-t border-white-light dark:border-[#191e3a]">
                <button type="button" class="btn btn-outline-danger" onclick="window.location.reload()">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                        class="ltr:mr-2 rtl:ml-2">
                        <path
                            d="M4 7H20M10 11V17M14 11V17M5 7L6 19C6 19.5304 6.21071 20.0391 6.58579 20.4142C6.96086 20.7893 7.46957 21 8 21H16C16.5304 21 17.0391 20.7893 17.4142 20.4142C17.7893 20.0391 18 19.5304 18 19L19 7M9 7V4C9 3.73478 9.10536 3.48043 9.29289 3.29289C9.48043 3.10536 9.73478 3 10 3H14C14.2652 3 14.5196 3.10536 14.7071 3.29289C14.8946 3.48043 15 3.73478 15 4V7"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Đặt lại
                </button>
                <button id="applySetting" type="submit" class="btn btn-primary shadow-[0_10px_20px_-10px_rgba(67,97,238,0.44)]">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                        class="ltr:mr-2 rtl:ml-2">
                        <path d="M5 12L9.5 16.5L19 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Lưu & Áp dụng cài đặt
                </button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('settingsForm');
            const tabs = document.querySelectorAll('[data-tab]');
            const tabContents = document.querySelectorAll('.tab-content');
            const quickSaveBtn = document.getElementById('quick-save-btn');

            // Tab handling
            tabs.forEach(tab => {
                tab.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = this.getAttribute('data-tab');

                    // Remove active class from all tabs
                    tabs.forEach(t => {
                        t.classList.remove('border-b', 'border-primary', 'text-primary', 'active-tab');
                    });

                    // Add active class to clicked tab
                    this.classList.add('border-b', 'border-primary', 'text-primary', 'active-tab');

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

            // Quick save button (top button)
            quickSaveBtn.addEventListener('click', function() {
                this.innerHTML =
                    '<span class="animate-spin inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full ltr:mr-2 rtl:ml-2"></span> Đang lưu...';
                this.disabled = true;
                form.submit();
            });

            // Form submit handling
            form.addEventListener('submit', function(e) {
                const submitBtn = form.querySelector('button[type="submit"]');
                submitBtn.innerHTML =
                    '<span class="animate-spin inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full ltr:mr-2 rtl:ml-2"></span> Đang áp dụng...';
                submitBtn.disabled = true;

                // Also disable quick save button
                quickSaveBtn.disabled = true;
            });

            // Custom switch handling for boolean settings
            const toggleSwitches = document.querySelectorAll('input[type="checkbox"]');
            toggleSwitches.forEach(toggle => {
                toggle.addEventListener('change', function() {
                    // Visual feedback that setting has changed
                    const parentDiv = this.closest('div');
                    if (parentDiv) {
                        parentDiv.classList.add('animate-pulse');
                        setTimeout(() => {
                            parentDiv.classList.remove('animate-pulse');
                        }, 300);
                    }
                });
            });

        });
    </script>
@endsection
