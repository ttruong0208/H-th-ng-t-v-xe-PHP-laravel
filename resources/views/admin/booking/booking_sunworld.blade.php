@extends('admin.layouts.app')

@section('title', 'Quản lý đặt vé Sunworld')
@section('contents')
    <!-- breadcrumb -->
    <div class="mb-5">
        <ul class="flex space-x-2 rtl:space-x-reverse">
            <li>
                <a href="#" class="text-primary hover:underline">Dashboard</a>
            </li>
            <li class="before:content-['/'] ltr:before:mr-1 rtl:before:ml-1">
                <span>Quản lý đặt vé Sunworld</span>
            </li>
        </ul>
    </div>

    <!-- page header -->
    <div class="panel mb-2">
        <div class="flex items-center justify-between top-bar">
            <div class="">
                <h3 class="text-xl font-semibold text-white-dark">Danh sách đặt vé Sunworld</h3>
                <p class="text-white-dark text-sm mt-1">Quản lý và theo dõi các đơn đặt vé Sunworld</p>
            </div>
            <div class="flex items-center gap-2 top-action-bar">
                <button type="button" class="btn btn-primary btn-fund" onclick="openDepositModal()">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                        class="ltr:mr-2 rtl:ml-2">
                        <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.5"></circle>
                        <path opacity="0.5"
                            d="M13.7654 2.15224C13.3978 2 12.9319 2 12 2C11.0681 2 10.6022 2 10.2346 2.15224C9.74457 2.35523 9.35522 2.74458 9.15223 3.23463C9.05957 3.45834 9.0233 3.7185 9.00911 4.09799C8.98826 4.65568 8.70226 5.17189 8.21894 5.45093C7.73564 5.72996 7.14559 5.71954 6.65219 5.45876C6.31645 5.2813 6.07301 5.18262 5.83294 5.15102C5.30704 5.08178 4.77518 5.22429 4.35436 5.5472C4.03874 5.78938 3.80577 6.1929 3.33983 6.99993C2.87389 7.80697 2.64092 8.21048 2.58899 8.60491C2.51976 9.1308 2.66227 9.66266 2.98518 10.0835C3.13256 10.2756 3.3397 10.437 3.66119 10.639C4.1338 10.936 4.43789 11.4419 4.43786 12C4.43783 12.5581 4.13375 13.0639 3.66118 13.3608C3.33965 13.5629 3.13248 13.7244 2.98508 13.9165C2.66217 14.3373 2.51966 14.8691 2.5889 15.395C2.64082 15.7894 2.87379 16.193 3.33973 17C3.80568 17.807 4.03865 18.2106 4.35426 18.4527C4.77508 18.7756 5.30694 18.9181 5.83284 18.8489C6.07289 18.8173 6.31632 18.7186 6.65204 18.5412C7.14547 18.2804 7.73556 18.27 8.2189 18.549C8.70224 18.8281 8.98826 19.3443 9.00911 19.9021C9.02331 20.2815 9.05957 20.5417 9.15223 20.7654C9.35522 21.2554 9.74457 21.6448 10.2346 21.8478C10.6022 22 11.0681 22 12 22C12.9319 22 13.3978 22 13.7654 21.8478C14.2554 21.6448 14.6448 21.2554 14.8477 20.7654C14.9404 20.5417 14.9767 20.2815 14.9909 19.902C15.0117 19.3443 15.2977 18.8281 15.781 18.549C16.2643 18.2699 16.8544 18.2804 17.3479 18.5412C17.6836 18.7186 17.927 18.8172 18.167 18.8488C18.6929 18.9181 19.2248 18.7756 19.6456 18.4527C19.9612 18.2105 20.1942 17.807 20.6601 16.9999C21.1261 16.1929 21.3591 15.7894 21.411 15.395C21.4802 14.8691 21.3377 14.3372 21.0148 13.9164C20.8674 13.7243 20.6602 13.5628 20.3387 13.3608C19.8662 13.0639 19.5621 12.558 19.5621 11.9999C19.5621 11.4418 19.8662 10.9361 20.3387 10.6392C20.6603 10.4371 20.8675 10.2757 21.0149 10.0835C21.3378 9.66273 21.4803 9.13087 21.4111 8.60497C21.3592 8.21055 21.1262 7.80703 20.6602 7C20.1943 6.19297 19.9613 5.78945 19.6457 5.54727C19.2249 5.22436 18.693 5.08185 18.1671 5.15109C17.9271 5.18269 17.6837 5.28136 17.3479 5.4588C16.8545 5.71959 16.2644 5.73002 15.7811 5.45096C15.2977 5.17191 15.0117 4.65566 14.9909 4.09794C14.9767 3.71848 14.9404 3.45833 14.8477 3.23463C14.6448 2.74458 14.2554 2.35523 13.7654 2.15224Z"
                            stroke="currentColor" stroke-width="1.5"></path>
                    </svg>
                    <p>Nạp Quỹ</p>
                </button>
                <button type="button" class="btn btn-primary restart_table">
                    <svg width="24" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12ZM5.46056 11.0833C5.83331 7.79988 8.62404 5.25 12.0096 5.25C14.148 5.25 16.0489 6.26793 17.2521 7.84246C17.5036 8.17158 17.4406 8.64227 17.1115 8.89376C16.7824 9.14526 16.3117 9.08233 16.0602 8.7532C15.1289 7.53445 13.6613 6.75 12.0096 6.75C9.45213 6.75 7.33639 8.63219 6.9733 11.0833H7.33652C7.63996 11.0833 7.9135 11.2662 8.02953 11.5466C8.14556 11.8269 8.0812 12.1496 7.86649 12.364L6.69823 13.5307C6.40542 13.8231 5.9311 13.8231 5.63829 13.5307L4.47003 12.364C4.25532 12.1496 4.19097 11.8269 4.30699 11.5466C4.42302 11.2662 4.69656 11.0833 5 11.0833H5.46056ZM18.3617 10.4693C18.0689 10.1769 17.5946 10.1769 17.3018 10.4693L16.1335 11.636C15.9188 11.8504 15.8545 12.1731 15.9705 12.4534C16.0865 12.7338 16.3601 12.9167 16.6635 12.9167H17.0267C16.6636 15.3678 14.5479 17.25 11.9905 17.25C10.3464 17.25 8.88484 16.4729 7.9529 15.2638C7.70002 14.9358 7.22908 14.8748 6.90101 15.1277C6.57295 15.3806 6.512 15.8515 6.76487 16.1796C7.96886 17.7416 9.86205 18.75 11.9905 18.75C15.376 18.75 18.1667 16.2001 18.5395 12.9167H19C19.3035 12.9167 19.577 12.7338 19.693 12.4534C19.8091 12.1731 19.7447 11.8504 19.53 11.636L18.3617 10.4693Z"
                            fill="currentColor"></path>
                    </svg>
                    <p>Làm mới</p>
                </button>
            </div>
        </div>
    </div>

    <!-- Sunworld Balance Panel (đặc biệt cho Sunworld) -->
    <div class="panel mb-2">
        <div class="space-y-9 p-2">
            @if (isset($balance) && (!is_array($balance) || !empty($balance)))
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Hạn mức khả dụng -->
                    <div class="border rounded-lg p-4 shadow-sm">
                        <div class="flex items-center">
                            <div class="h-9 w-9 ltr:mr-3 rtl:ml-3">
                                <div
                                    class="grid h-9 w-9 place-content-center rounded-full bg-secondary-light text-secondary dark:bg-secondary dark:text-secondary-light">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M3.74157 18.5545C4.94119 20 7.17389 20 11.6393 20H12.3605C16.8259 20 19.0586 20 20.2582 18.5545M3.74157 18.5545C2.54194 17.1091 2.9534 14.9146 3.77633 10.5257C4.36155 7.40452 4.65416 5.84393 5.76506 4.92196M3.74157 18.5545C3.74156 18.5545 3.74157 18.5545 3.74157 18.5545ZM20.2582 18.5545C21.4578 17.1091 21.0464 14.9146 20.2235 10.5257C19.6382 7.40452 19.3456 5.84393 18.2347 4.92196M20.2582 18.5545C20.2582 18.5545 20.2582 18.5545 20.2582 18.5545ZM18.2347 4.92196C17.1238 4 15.5361 4 12.3605 4H11.6393C8.46374 4 6.87596 4 5.76506 4.92196M18.2347 4.92196C18.2347 4.92196 18.2347 4.92196 18.2347 4.92196ZM5.76506 4.92196C5.76506 4.92196 5.76506 4.92196 5.76506 4.92196Z"
                                            stroke="currentColor" stroke-width="1.5"></path>
                                        <path opacity="0.5"
                                            d="M9.1709 8C9.58273 9.16519 10.694 10 12.0002 10C13.3064 10 14.4177 9.16519 14.8295 8"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="mb-2 flex font-semibold text-white-dark">
                                    <h6>Hạn mức khả dụng</h6>
                                    <p class="ltr:ml-auto rtl:mr-auto">
                                        {{ number_format(is_array($balance) ? $balance['availableCredit'] : $balance['availableCredit'], 0, ',', '.') }}
                                        VNĐ
                                    </p>
                                </div>
                                <div class="h-2 rounded-full bg-dark-light shadow dark:bg-[#1b2e4b]">
                                    <div class="h-full w-11/12 rounded-full bg-gradient-to-r from-[#7579ff] to-[#b224ef]"></div>
                                </div>
                                <div class="mt-2 text-xs text-gray-500">
                                    Mã điểm: <span class="font-semibold">{{ $balance['siteCode'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Đã thanh toán -->
                    <div class="border rounded-lg p-4 shadow-sm">
                        <div class="flex items-center">
                            <div class="h-9 w-9 ltr:mr-3 rtl:ml-3">
                                <div
                                    class="grid h-9 w-9 place-content-center rounded-full bg-success-light text-success dark:bg-success dark:text-success-light">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M4.72848 16.1369C3.18295 14.5914 2.41018 13.8186 2.12264 12.816C1.83509 11.8134 2.08083 10.7485 2.57231 8.61875L2.85574 7.39057C3.26922 5.59881 3.47597 4.70292 4.08944 4.08944C4.70292 3.47597 5.59881 3.26922 7.39057 2.85574L8.61875 2.57231C10.7485 2.08083 11.8134 1.83509 12.816 2.12264C13.8186 2.41018 14.5914 3.18295 16.1369 4.72848L17.9665 6.55812C20.6555 9.24711 22 10.5916 22 12.2623C22 13.933 20.6555 15.2775 17.9665 17.9665C15.2775 20.6555 13.933 22 12.2623 22C10.5916 22 9.24711 20.6555 6.55812 17.9665L4.72848 16.1369Z"
                                            stroke="currentColor" stroke-width="1.5"></path>
                                        <circle opacity="0.5" cx="8.60699" cy="8.87891" r="2"
                                            transform="rotate(-45 8.60699 8.87891)" stroke="currentColor" stroke-width="1.5">
                                        </circle>
                                        <path opacity="0.5" d="M11.5417 18.5L18.5208 11.5208" stroke="currentColor"
                                            stroke-width="1.5" stroke-linecap="round"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="mb-2 flex font-semibold text-white-dark">
                                    <h6>Đã thanh toán</h6>
                                    <p class="ltr:ml-auto rtl:mr-auto">
                                        {{ number_format(is_array($balance) ? $balance['paid'] : $balance['paid'], 0, ',', '.') }}
                                        VNĐ
                                    </p>
                                </div>
                                @php
                                    $paidPercent = 0;
                                    $availableCredit = is_array($balance) ? $balance['availableCredit'] : $balance['availableCredit'];
                                    $paid = is_array($balance) ? $balance['paid'] : $balance['paid'];
                                    if ($availableCredit > 0) {
                                        $paidPercent = min(100, round(($paid / $availableCredit) * 100));
                                    }
                                @endphp
                                <div class="h-2 w-full rounded-full bg-dark-light shadow dark:bg-[#1b2e4b]">
                                    <div class="h-full rounded-full bg-gradient-to-r from-[#3cba92] to-[#0ba360]"
                                        style="width: {{ $paidPercent }}%"></div>
                                </div>
                                <div class="mt-2 text-xs text-gray-500">
                                    Ngày tín dụng: <span
                                        class="font-semibold">{{ is_array($balance) ? $balance['creditDays'] : $balance['creditDays'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Chưa thanh toán -->
                    <div class="border rounded-lg p-4 shadow-sm">
                        <div class="flex items-center">
                            <div class="h-9 w-9 ltr:mr-3 rtl:ml-3">
                                <div
                                    class="grid h-9 w-9 place-content-center rounded-full bg-warning-light text-warning dark:bg-warning dark:text-warning-light">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M2 12C2 8.22876 2 6.34315 3.17157 5.17157C4.34315 4 6.22876 4 10 4H14C17.7712 4 19.6569 4 20.8284 5.17157C22 6.34315 22 8.22876 22 12C22 15.7712 22 17.6569 20.8284 18.8284C19.6569 20 17.7712 20 14 20H10C6.22876 20 4.34315 20 3.17157 18.8284C2 17.6569 2 15.7712 2 12Z"
                                            stroke="currentColor" stroke-width="1.5"></path>
                                        <path opacity="0.5" d="M10 16H6" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round"></path>
                                        <path opacity="0.5" d="M14 16H12.5" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round"></path>
                                        <path opacity="0.5" d="M2 10L22 10" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="mb-2 flex font-semibold text-white-dark">
                                    <h6>Chưa thanh toán</h6>
                                    <p class="ltr:ml-auto rtl:mr-auto">
                                        {{ number_format(is_array($balance) ? $balance['unsettled'] : $balance['unsettled'], 0, ',', '.') }}
                                        VNĐ
                                    </p>
                                </div>
                                @php
                                    $unsettledPercent = 0;
                                    $unsettled = is_array($balance) ? $balance['unsettled'] : $balance['unsettled'];
                                    if ($availableCredit > 0) {
                                        $unsettledPercent = min(100, round(($unsettled / $availableCredit) * 100));
                                    }
                                @endphp
                                <div class="h-2 w-full rounded-full bg-dark-light shadow dark:bg-[#1b2e4b]">
                                    <div class="h-full rounded-full bg-gradient-to-r from-[#f09819] to-[#ff5858]"
                                        style="width: {{ $unsettledPercent }}%"></div>
                                </div>
                                <div class="mt-2 text-xs text-gray-500">
                                    Hoạt động: <span
                                        class="font-semibold">{{ number_format(is_array($balance) ? $balance['activity'] : $balance['activity'], 0, ',', '.') }}
                                        VNĐ</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center text-gray-500">
                    Không có dữ liệu balance
                </div>
            @endif
        </div>
    </div>

    <!-- Main booking table panel -->
    <div class="panel">
        <div class="mb-5">
            <div
                class="flex items-center py-2 text-[#e0e6ed] before:w-1 before:h-5 before:bg-primary before:inline-block before:relative before:opacity-[0.15] before:rounded before:ltr:mr-2 before:rtl:ml-2">
                <span class="text-black dark:text-[#506690] dark:text-white-dark font-semibold text-md">DANH SÁCH ĐẶT VÉ
                    SUNWORLD</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table-striped table-hover" id="sunWorldTable">
                <thead>
                    <tr>
                        <th>Mã đặt vé</th>
                        <th>Trạng thái</th>
                        <th>SL</th>
                        <th>Tên khách hàng</th>
                        <th>SDT</th>
                        <th>Ngày tạo</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>



    <!-- Modal Nạp tiền tự động -->
    <div class="fixed inset-0 z-50 hidden bg-black/60" id="depositModal" onclick="closeDepositModal(event)">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative" onclick="event.stopPropagation()">
                <!-- Modal Header -->
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-semibold text-gray-800">Nạp tiền tự động</h3>
                    <button type="button" class="text-gray-400 hover:text-gray-600" onclick="closeDepositModal()">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                            </path>
                        </svg>
                    </button>
                </div>

                <!-- Modal Content -->
                <div class="space-y-4">
                    <!-- Input Field -->
                    <div>
                        <label for="deposit_amount" class="block text-sm font-medium text-gray-700 mb-2">
                            Nhập số tiền cần nạp
                        </label>
                        <input type="text" id="deposit_amount" name="deposit_amount"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-colors"
                            placeholder="Nhập số tiền" autocomplete="off">
                        <div id="amount_error" class="text-red-500 text-sm mt-1 hidden"></div>
                    </div>

                    <!-- Ghi chú -->
                    <div class="bg-orange-50 border border-orange-200 rounded-lg p-3">
                        <div class="text-sm text-gray-600">
                            <p class="mb-1"><strong>Ghi chú:</strong></p>
                            <p class="mb-1">1. Khi thực hiện nạp tiền tự động, hệ thống sẽ tự động ghi nhận thông tin giao
                                dịch của khách hàng vào hệ thống.</p>
                            <p class="mb-1">2. Chỉ hỗ trợ giao dịch chuyển tiền nhanh 24/7.</p>
                            <div class="mt-2 p-2 bg-white rounded border">
                                <p class="text-center">
                                    <span class="text-orange-600 font-semibold">Giá trị giao dịch tối đa trên 1 lần nạp tiền
                                        tự động nhỏ hơn </span>
                                    <span class="text-orange-600 font-bold">500.000.000đ</span>
                                    <span class="text-orange-600 font-semibold">, tối thiểu là </span>
                                    <span class="text-orange-600 font-bold">2.000đ</span>
                                </p>
                                <p class="text-center mt-1">
                                    <span class="text-orange-600 font-semibold">Nếu quý khách muốn nạp số tiền từ </span>
                                    <span class="text-orange-600 font-bold">500.000.000đ</span>
                                    <span class="text-orange-600 font-semibold"> trở lên vui lòng sử dụng tính năng </span>
                                    <span class="text-orange-600 font-bold">Nạp tiền thủ công</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="mt-6 flex items-center justify-end space-x-3">
                    <button type="button"
                        class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition-colors"
                        onclick="closeDepositModal()">
                        Hủy
                    </button>
                    <button type="button" id="confirm_deposit_btn"
                        class="px-6 py-2 bg-primary text-white rounded-lg transition-colors flex items-center"
                        onclick="processAutoDeposit()">
                        <span class="mr-2">Xác nhận</span>
                        <div id="deposit_loading" class="hidden">
                            <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"></div>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Chi tiết đơn đặt vé - Tailwind CSS -->
    <div class="fixed inset-0 z-50 hidden bg-black/60 overflow-y-auto" id="bookingDetailModal"
        onclick="closeBookingModal(event)">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-5xl p-6 relative" onclick="event.stopPropagation()">
                <!-- Modal Header -->
                <h3 class="text-lg font-medium mb-4 flex items-center">
                    <i class="fas fa-ticket-alt text-primary mr-2"></i>Chi tiết đơn đặt vé
                </h3>
                <!-- Modal Content -->
                <div class="space-y-4">
                    <!-- Thông tin cơ bản -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Thông tin đặt vé -->
                        <div class="border rounded-md shadow-sm">
                            <div class="bg-gray-100 p-3 rounded-t-md">
                                <h6 class="font-medium flex items-center">
                                    <i class="fas fa-info-circle text-primary mr-2"></i>Thông tin đặt vé
                                </h6>
                            </div>
                            <div class="p-4">
                                <table class="w-full">
                                    <tr class="border-b">
                                        <td class="py-2 font-medium">No.:</td>
                                        <td class="py-2" id="detail-order-code"></td>
                                    </tr>
                                    <tr class="border-b">
                                        <td class="py-2 font-medium">Mã đặt vé:</td>
                                        <td class="py-2" id="detail-third-party-number"></td>
                                    </tr>
                                    <tr class="border-b">
                                        <td class="py-2 font-medium">Ngày đặt:</td>
                                        <td class="py-2" id="detail-created-at"></td>
                                    </tr>
                                    <tr>
                                        <td class="py-2 font-medium">Trạng thái:</td>
                                        <td class="py-2" id="detail-status"></td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <!-- Thông tin khách hàng -->
                        <div class="border rounded-md shadow-sm">
                            <div class="bg-gray-100 p-3 rounded-t-md">
                                <h6 class="font-medium flex items-center">
                                    <i class="fas fa-user text-primary mr-2"></i>Thông tin khách hàng
                                </h6>
                            </div>
                            <div class="p-4 customer-infor-modal">
                                <table class="w-full">
                                    <tr class="border-b">
                                        <td class="py-2 font-medium">Họ tên:</td>
                                        <td class="py-2" id="detail-customer-name"></td>
                                    </tr>
                                    <tr class="border-b">
                                        <td class="py-2 font-medium">Email:</td>
                                        <td class="py-2" id="detail-customer-email"></td>
                                    </tr>
                                    <tr>
                                        <td class="py-2 font-medium">Số điện thoại:</td>
                                        <td class="py-2" id="detail-customer-phone"></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Thông tin sản phẩm -->
                    <div class="border rounded-md shadow-sm">
                        <div class="bg-gray-100 p-3 rounded-t-md">
                            <h6 class="font-medium flex items-center">
                                <i class="fas fa-shopping-cart text-primary mr-2"></i>Thông tin sản phẩm
                                <span id="product-count"
                                    class="ml-2 px-2 py-0.5 text-xs text-white bg-primary rounded-full">0</span>
                            </h6>
                        </div>
                        <div class="p-4 infor-product-padding">
                            <div id="detail-products" class="overflow-x-auto">
                                <table id="product-info-modal" class="w-full border">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-2 border">#</th>
                                            <th class="px-4 py-2 border">Tên vé</th>
                                            <th class="px-4 py-2 border">Khu vực</th>
                                            <th class="px-4 py-2 border">S.Lượng</th>
                                            <th class="px-4 py-2 border">Loại</th>
                                            <th class="px-4 py-2 border">Thông tin giá</th>
                                            <th class="px-4 py-2 border">Ngày hết hạn</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Dữ liệu sản phẩm sẽ được thêm vào đây bằng JavaScript -->
                                    </tbody>
                                </table>
                            </div>

                            <div class="list-responsive-product hidden"></div>

                        </div>
                    </div>

                    <!-- Yêu cầu đặc biệt -->
                    <div class="border rounded-md shadow-sm">
                        <div class="bg-gray-100 p-3 rounded-t-md">
                            <h6 class="font-medium flex items-center">
                                <i class="fas fa-file-alt text-primary mr-2"></i>Yêu cầu đặc biệt
                            </h6>
                        </div>
                        <div class="p-4">
                            <p id="detail-special-request" class="italic text-gray-600">Không có yêu cầu đặc biệt</p>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="mt-6 flex items-center justify-end space-x-3">
                        <button type="button" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300"
                            onclick="closeBookingModal()">
                            Đóng
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal xác nhận xuất vé -->
    <div class="fixed inset-0 z-50 hidden bg-black/60 overflow-y-auto" id="confirmExportModal"
        onclick="closeConfirmModal(event)">
        <div class="flex items-center justify-center min-h-screen px-4 py-10">
            <div class="bg-white rounded-xl shadow-xl w-full max-w-3xl p-6 relative" onclick="event.stopPropagation()">
                <!-- Modal Header -->
                <div class="flex items-center justify-center font-semibold mb-3 text-gray-800">
                    <i class="fas fa-ticket-alt text-success mr-2"></i>
                    <p class="text-3xl font-semibold">Xác nhận xuất vé</p>
                </div>

                <!-- Modal Content -->
                <div class="space-y-6">
                    <p class="text-[#95a5a6] text-right mb-2">Bạn có chắc chắn muốn xuất vé cho đơn hàng này không?</p>

                    <div class="border rounded-xl bg-white p-4 shadow-lg">
                        <div class="flex items-center gap-3 mb-4">
                            <svg width="30px" height="30px" viewBox="0 0 1024 1024" class="icon" version="1.1"
                                xmlns="http://www.w3.org/2000/svg" fill="#000000">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path d="M841.2 841.1H182.9V182.9h292.5v-73.2H109.7v804.6h804.6V621.7h-73.1z"
                                        fill="#616365"></path>
                                    <path
                                        d="M402.3 585.1h73.1c0-100.8 82-182.9 182.9-182.9s182.9 82 182.9 182.9h73.1c0-102.2-60.2-190.6-147-231.6 23.2-25.9 37.3-60.1 37.3-97.5 0-80.8-65.5-146.3-146.3-146.3-80.8 0-146.3 65.5-146.3 146.3 0 37.5 14.1 71.7 37.3 97.5-86.8 41.1-147 129.4-147 231.6z m256-402.2c40.3 0 73.1 32.8 73.1 73.1s-32.8 73.1-73.1 73.1-73.1-32.8-73.1-73.1 32.8-73.1 73.1-73.1zM219.4 256h219.4v73.1H219.4zM219.4 658.3h585.1v73.1H219.4zM219.4 402.3h146.3v73.1H219.4z"
                                        fill="#616365"></path>
                                </g>
                            </svg>
                            <h2 class="text-lg font-semibold text-gray-800">Thông tin khách hàng</h2>
                        </div>

                        <!-- Thông tin khách hàng -->
                        <table id="customer-info"
                            class="table table-hover min-w-full text-sm text-gray-700 border border-gray-200 rounded-lg">
                            <thead class="bg-gray-100 text-gray-800 uppercase text-[10px] md:text-xs">
                                <tr>
                                    <th class="px-3 py-2 text-left border font-bold">Mã đặt vé</th>
                                    <th class="px-3 py-2 text-left border font-bold">Khách hàng</th>
                                    <th class="px-3 py-2 text-left border font-bold">Email</th>
                                    <th class="px-3 py-2 text-left border font-bold">Số điện thoại</th>

                                </tr>
                            </thead>
                            <tbody>
                                {{-- Hiển thị thông tin khách hàng tại đây --}}
                            </tbody>
                        </table>

                        {{-- Thông tin khách hàng dưới dạng list khi responsive --}}
                        <div class="list-responsive-customer hidden"></div>

                    </div>

                    <!-- Thông tin sản phẩm -->
                    <div class="border rounded-xl bg-white p-4 shadow-lg">
                        <div class="flex items-center gap-3 mb-4">
                            <svg width="30px" height="30px" viewBox="0 0 1024 1024" class="icon" version="1.1"
                                xmlns="http://www.w3.org/2000/svg" fill="#000000">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M845.4 383H758c-16.6 0-30-13.4-30-30s13.4-30 30-30h87.4c16.6 0 30 13.4 30 30s-13.5 30-30 30zM662.3 383H263.1c-16.6 0-30-13.4-30-30s13.4-30 30-30h399.2c16.6 0 30 13.4 30 30s-13.5 30-30 30z"
                                        fill="#33CC99"></path>
                                    <path d="M433.2 873.2m-55 0a55 55 0 1 0 110 0 55 55 0 1 0-110 0Z" fill="#FFB89A"></path>
                                    <path d="M854.5 873.2m-55 0a55 55 0 1 0 110 0 55 55 0 1 0-110 0Z" fill="#FFB89A"></path>
                                    <path
                                        d="M889.8 722.1h-511c-37.7 0-68.4-30.7-68.4-68.4v-1.4L274.5 270v-0.2-0.2l-6-55.4c-8.6-86.8-57.6-117.5-97.3-128.1L101.5 69c-16.1-4-32.3 5.9-36.3 22s5.9 32.3 22 36.3l68.9 16.9c16.2 4.3 28.1 12.4 36.6 24.7 8.6 12.4 14 29.7 16.1 51.4l6 55.6 35.6 379.3c0.8 70.1 58.1 126.9 128.4 126.9h511c16.6 0 30-13.4 30-30s-13.4-30-30-30z"
                                        fill="#45484C"></path>
                                    <path
                                        d="M840.3 197.8H381c-16.6 0-30 13.4-30 30s13.4 30 30 30h459.3c30.2 0 54.9 24.3 55.5 54.3l-19.9 226.5-0.1 1.3v1.3c0 30.6-24.9 55.5-55.5 55.5H436c-16.6 0-30 13.4-30 30s13.4 30 30 30h384.3c63.2 0 114.7-51.1 115.5-114.1L955.7 316l0.1-1.3v-1.3c0-63.8-51.8-115.6-115.5-115.6z"
                                        fill="#45484C"></path>
                                    <path
                                        d="M408.5 842.1c7.2 0 13.1 5.9 13.1 13.1s-5.9 13.1-13.1 13.1-13.1-5.9-13.1-13.1 5.9-13.1 13.1-13.1m0-60c-40.4 0-73.1 32.7-73.1 73.1s32.7 73.1 73.1 73.1 73.1-32.7 73.1-73.1-32.7-73.1-73.1-73.1zM823.1 842.1c7.2 0 13.1 5.9 13.1 13.1s-5.9 13.1-13.1 13.1-13.1-5.9-13.1-13.1 5.9-13.1 13.1-13.1m0-60c-40.4 0-73.1 32.7-73.1 73.1s32.7 73.1 73.1 73.1 73.1-32.7 73.1-73.1-32.7-73.1-73.1-73.1z"
                                        fill="#45484C"></path>
                                </g>
                            </svg>
                            <div class="flex items-center">
                                <h2 class="text-lg font-semibold text-gray-800">Thông tin sản phẩm</h2>
                                <span id="product-count-export"
                                    class="ml-2 text-white text-xs font-medium px-2 py-0.5 rounded-full flex items-center justify-center w-5 h-5"
                                    style="background-color: green; color: white">0</span>
                            </div>

                        </div>

                        <table id="product-info"
                            class="table table-hover min-w-full text-sm text-gray-700 border border-gray-200 rounded-lg">
                            <thead class="bg-gray-100 text-gray-800 uppercase text-xs">
                                <tr>
                                    <th class="px-3 py-2 text-left border font-bold" style="width: 32px">#</th>
                                    <th class="px-3 py-2 text-left border font-bold">Tên vé</th>
                                    <th class="px-3 py-2 text-left border font-bold">Khu vực</th>
                                    <th class="px-3 py-2 text-left border font-bold" style="width: 64px">S.Lượng</th>
                                    <th class="px-3 py-2 text-left border font-bold">Loại</th>
                                    <th class="px-3 py-2 text-left border font-bold" style="min-width: 180px">Thông tin giá
                                    </th>
                                    <th class="px-3 py-2 text-left border font-bold">Ngày hết hạn</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Hiển thị thông tin vé tại đây --}}
                            </tbody>
                        </table>

                        {{-- Thông tin vé dưới dạng list khi responsive --}}
                        <div class="list-responsive-product hidden"></div>
                    </div>

                    <!-- Thông báo -->
                    <div id="export-message" class="hidden p-3 rounded"></div>

                    <!-- Modal Footer -->
                    <div class="flex items-center justify-end space-x-3">
                        <button type="button"
                            class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300 transition"
                            onclick="closeConfirmModal()">
                            Hủy
                        </button>
                        <button type="button" id="confirm-export-btn"
                            class="px-4 py-2 btn btn-outline-success text-white rounded flex items-center gap-2 transition"
                            onclick="confirmExport()">
                            <i class="fas fa-check"></i>
                            Xác nhận
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal xác nhận xóa -->
    <div class="fixed inset-0 z-50 hidden bg-black/60 overflow-y-auto" id="confirmDeleteModal"
        onclick="closeDeleteModal(event)">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative" onclick="event.stopPropagation()">
                <!-- Modal Header -->
                <h3 class="text-lg font-medium mb-4 flex items-center text-red-600">
                    <i class="fas fa-trash-alt text-red-600 mr-2"></i>Xác nhận xóa
                </h3>

                <!-- Modal Content -->
                <div class="space-y-4">
                    <p class="text-gray-700">Bạn có chắc chắn muốn xóa đơn hàng này không?</p>

                    <div class="border rounded p-4 bg-gray-50">
                        <div class="flex items-center mb-2">
                            <span class="font-medium w-24">Mã đặt vé:</span>
                            <span id="delete-booking-code" class="text-red-600"></span>
                        </div>
                        <div class="flex items-center">
                            <span class="font-medium w-24">Khách hàng:</span>
                            <span id="delete-customer-name"></span>
                        </div>
                    </div>

                    <div id="delete-message" class="hidden p-3 rounded"></div>

                    <!-- Modal Footer -->
                    <div class="mt-6 flex items-center justify-end space-x-3">
                        <button type="button" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300"
                            onclick="closeDeleteModal()">
                            Hủy
                        </button>
                        <button type="button" id="confirm-delete-btn" class="btn btn-danger px-4 py-2"
                            onclick="confirmDelete()">
                            <i class="fas fa-trash-alt mr-1.5"></i> Xác nhận xóa
                        </button>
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
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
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

        .bg-info {
            background-color: #06b6d4;
            color: white;
        }

        .bg-warning {
            background-color: #f59e0b;
            color: white;
        }

        .bg-secondary {
            background-color: #6b7280;
            color: white;
        }

        .bg-success {
            background-color: #10b981;
            color: white;
        }

        .bg-dark {
            background-color: #374151;
            color: white;
        }

        .bg-light {
            background-color: #f3f4f6;
            color: #374151;
        }

        /* Modal auto deposit styles */
        #depositModal input:focus {
            border-color: #3b82f6;
            ring-color: #3b82f6;
        }

        #depositModal .transition-colors {
            transition: all 0.2s ease-in-out;
        }

        /* Sunworld form modal styles */
        #sunworldFormModal .sunworld-form-content {
            max-height: 60vh;
            overflow-y: auto;
        }

        #sunworldFormModal .sunworld-deposit-form input,
        #sunworldFormModal .sunworld-deposit-form select,
        #sunworldFormModal .sunworld-deposit-form textarea {
            width: 100%;
            max-width: 100%;
        }

        #sunworldFormModal .sunworld-deposit-form .form-group {
            margin-bottom: 1rem;
        }

        #sunworldFormModal .sunworld-deposit-form table {
            width: 100%;
            border-collapse: collapse;
        }

        #sunworldFormModal .sunworld-deposit-form td,
        #sunworldFormModal .sunworld-deposit-form th {
            padding: 8px;
            border: 1px solid #ddd;
        }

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
            .ajaxSend(function () {
                showLoading();
                // Set timeout 15 giây để tránh treo
                loadingTimeout = setTimeout(function () {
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
        $(window).on('load', function () {
            setTimeout(function () {
                if ($('#ajax-loading-overlay').is(':visible')) {
                    ajaxCount = 0;
                    $('#ajax-loading-overlay').fadeOut(300);
                }
            }, 1000);
        });
    </script>

    <script>
        // Mở modal nạp quỹ
        function openDepositModal() {
            document.getElementById('depositModal').classList.remove('hidden');
        }

        // Đóng modal nạp quỹ
        function closeDepositModal(event) {
            if (event && event.target !== event.currentTarget) return;
            document.getElementById('depositModal').classList.add('hidden');
        }

        function formatCurrency(amount) {
            return new Intl.NumberFormat('vi-VN', {
                style: 'currency',
                currency: 'VND'
            }).format(amount);
        }

        function formatDate(dateString) {
            if (!dateString) return 'N/A';
            const date = new Date(dateString);

            // Định dạng ngày
            const day = date.getDate().toString().padStart(2, '0');
            const month = (date.getMonth() + 1).toString().padStart(2, '0');
            const year = date.getFullYear();

            // Định dạng giờ
            const hours = date.getHours().toString().padStart(2, '0');
            const minutes = date.getMinutes().toString().padStart(2, '0');

            // Trả về định dạng hai dòng
            return `<div class="flex flex-col">
                            <span class="text-sm">${hours}:${minutes}</span>
                            <span class="text-sm">${day}/${month}/${year}</span>
                        </div>`;
        }

        // Hiển thị trạng thái bằng badge
        function renderStatus(status) {
            status = parseInt(status);
            switch (status) {
                case 1:
                    return '<span class="badge bg-success">Đã thanh toán</span>';
                case 0:
                    return '<span class="badge bg-warning">Đợi thanh toán</span>';
                case 2:
                    return '<span class="badge bg-secondary">Hoàn vé</span>';
                default:
                    return '<span class="badge bg-dark">Không xác định</span>';
            }
        }

        // Mở modal và gọi API chi tiết
        function openBookingModal(code, id) {
            // Hiển thị loading hoặc placeholder trong modal trước khi có dữ liệu
            document.getElementById('bookingDetailModal').classList.remove('hidden');
            $('#detail-order-code').text('Đang tải...');
            $('#detail-third-party-number').text('Đang tải...');
            $('#detail-created-at').text('Đang tải...');
            $('#detail-status').html('<span class="px-2 py-1 bg-gray-100 text-gray-800 rounded-full text-xs">Đang tải...</span>');
            $('#detail-customer-name').text('Đang tải...');
            $('#detail-customer-phone').text('Đang tải...');
            $('#detail-special-request').text('Đang tải...');
            $('#detail-products table tbody').html('<tr><td colspan="7" class="px-4 py-2 border text-center">Đang tải dữ liệu...</td></tr>');

            // Gọi API lấy chi tiết
            viewBookingDetail(code, id);
        }

        // Đóng modal
        function closeBookingModal(event) {
            if (event && event.target !== event.currentTarget) return;
            document.getElementById('bookingDetailModal').classList.add('hidden');
        }

        // Xem chi tiết đơn đặt vé - chỉ gọi API, không tự đổi trạng thái modal
        function viewBookingDetail(code, id) {
            $.ajax({
                url: `/admin/booking/sunworld-detail/${code}?booking_id=${id}`,
                type: 'GET',
                success: function (response) {
                    const data = response.data;

                    // Cập nhật thông tin cơ bản
                    $('#detail-order-code').text(data.booking_code || data.id);
                    $('#detail-third-party-number').text(data.third_party_number || 'N/A');
                    $('#detail-created-at').html(formatDate(data.created_at));
                    $('#detail-status').html(renderStatus(data.booking_status || 0));

                    // Cập nhật thông tin khách hàng
                    $('#detail-customer-name').text(data.fullname || 'N/A');
                    $('#detail-customer-email').text(data.email || 'N/A');
                    $('#detail-customer-phone').text(data.mobile || 'N/A');

                    // Cập nhật yêu cầu đặc biệt
                    $('#detail-special-request').text(data.special_request || 'Không có yêu cầu đặc biệt');

                    const productsTable = $('#detail-products table tbody');
                    productsTable.html("");

                    let products = [];
                    try {
                        if (typeof data.products === 'string') {
                            products = JSON.parse(data.products);
                        } else {
                            products = data.products || [];
                        }
                    } catch (e) {
                        console.error('Lỗi khi xử lý thông tin sản phẩm:', e);
                        products = [];
                    }

                    // Cập nhật số lượng sản phẩm
                    $('#product-count').text(products.length);

                    if (products && products.length > 0) {
                        products.forEach((product, index) => {
                            productsTable.append(`
                                    <tr class="${index % 2 === 0 ? 'bg-gray-50' : ''}">
                                        <td class="px-4 py-2 border">${index + 1}</td>
                                        <td class="px-4 py-2 border" data-product-code="${product.productCode}">
                                            ${product.productName || 'N/A'}
                                        </td>
                                        <td class="px-4 py-2 border">${product.siteCode || 'N/A'}</td>
                                        <td class="px-4 py-2 border">${product.quantity || 1}</td>
                                        <td class="px-4 py-2 border">${(product.personType == "ALL" ? "Tất cả" : product.personType == "ADULT" ? "Người lớn" : "Trẻ em")}</td>
                                        <td class="px-4 py-2 border">
                                            <div class="space-y-1 text-sm">
                                                <div class="flex justify-between items-center">
                                                    <span class="text-gray-600">Đơn giá:</span>
                                                    <span class="font-medium">${formatCurrency(product.unitPrice || 0)}</span>
                                                </div>
                                                <div class="flex justify-between items-center">
                                                    <span class="text-gray-600">Thực giá:</span>
                                                    <span class="font-medium text-green-600">${formatCurrency(product.publicPrice || 0)}</span>
                                                </div>
                                                <div class="flex justify-between items-center border-t pt-1">
                                                    <span class="text-gray-600 font-medium">Tổng:</span>
                                                    <span class="font-bold text-primary">${formatCurrency(product.totalPrice || 0)}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-2 border">${product.usageDate || 'N/A'}</td>
                                    </tr>
                                `);


                            const productResponsive = $('.list-responsive-product');
                            productResponsive.html("");
                            // Cấu trúc list thông tin vé dưới thiết bị nhỏ
                            const productResRow = `
                                    <div class="space-y-4">
                                        <div class="border rounded-lg p-4 bg-white shadow-md">
                                            <div class="flex flex-col space-y-2">
                                                <div class="flex justify-between">
                                                    <span class="font-bold text-gray-700" data-product-code ="${product.productCode}">Tên vé:</span>
                                                    <span class="ticket-name text-gray-900">${product.productName || 'N/A'}</span>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span class="font-bold text-gray-700">Khu vực:</span>
                                                    <span class="text-gray-900">${product.siteCode || 'N/A'}</span>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span class="font-bold text-gray-700">S.Lượng:</span>
                                                    <span class="text-gray-900">${product.quantity || 1}</span>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span class="font-bold text-gray-700">Loại:</span>
                                                    <span class="text-gray-900">${(product.personType == "ALL" ? "Tất cả" : product.personType == "ADULT" ? "Người lớn" : "Trẻ em")}</span>
                                                </div>
                                                <div class="flex justify-between" style="flex-direction: column">
                                                    <span class="font-bold text-gray-700 mb-1">Thông tin giá:</span>
                                                    <div class="flex align-items-center flex-wrap" style="gap: 4px; font-size: 13px; justify-content: space-around"> 
                                                        <div class="flex align-items-center" style="gap: 4px">
                                                            <p class="font-semibold">Đơn giá:</p>
                                                            <span class="line-through text-gray-400">${formatCurrency(product.unitPrice || 0)}</span>
                                                        </div>

                                                         <div class="flex align-items-center" style="gap: 2px">
                                                            <p class="font-semibold">Thực giá:</p>
                                                            <span class="text-gray-600">${formatCurrency(product.publicPrice || 0)}</span>
                                                        </div>

                                                         <div class="flex align-items-center" style="gap: 2px">
                                                            <p class="font-semibold">Tổng:</p>
                                                            <span class="font-semibold" style="color: blue">${formatCurrency(product.totalPrice || 0)}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span class="font-bold text-gray-700">Ngày hết hạn:</span>
                                                    <span class="text-gray-900">${product.usageDate || 'N/A'}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    `

                            productResponsive.html(productResRow);
                        });
                    } else {
                        productsTable.append(`
                                <tr>
                                    <td colspan="7" class="px-4 py-2 border text-center text-gray-500">Không có thông tin sản phẩm</td>
                                </tr>
                            `);
                    }
                },
                error: function (error) {
                    console.error('Error fetching booking details:', error);
                    alert('Không thể lấy thông tin chi tiết đơn hàng. Vui lòng thử lại sau.');
                    closeBookingModal();
                }
            });
        }


        function displayProductInfor(code, id) {
            $.ajax({
                url: `/admin/booking/sunworld-detail/${code}?booking_id=${id}`,
                type: 'GET',
                success: function (response) {
                    const data = response.data;

                    const productsTable = $('#product-info tbody');
                    productsTable.html("");

                    let products = [];
                    try {
                        if (typeof data.products === 'string') {
                            products = JSON.parse(data.products);
                        } else {
                            products = data.products || [];
                        }
                    } catch (e) {
                        console.error('Lỗi khi xử lý thông tin sản phẩm:', e);
                        products = [];
                    }

                    // Cập nhật số lượng sản phẩm
                    $('#product-count-export').text(products.length);

                    if (products && products.length > 0) {
                        products.forEach((product, index) => {
                            productsTable.append(`
                                    <tr class="${index % 2 === 0 ? 'bg-gray-100' : ''}">
                                            <td class="px-3 py-2 border ">${index + 1}</td>
                                            <td class="px-3 py-2 border" data-product-code ="${product.productCode}">${product.productName || 'N/A'}</td>
                                            <td class="px-3 py-2 border">${product.siteCode || 'N/A'}</td>
                                            <td class="px-3 py-2 border">${product.quantity || 1}</td>
                                            <td class="px-3 py-2 border">${(product.personType == "ALL" ? "Tất cả" : product.personType == "ADULT" ? "Người lớn" : "Trẻ em")}</td>
                                            <td class="px-3 py-2 border">
                                                <div class="text-sm space-y-1">
                                                    <div class="flex items-center justify-between gap-x-3">
                                                        <p class="font-semibold min-w-[80px]">Đơn giá:</p>
                                                        <span class="line-through text-gray-400 ml-auto">${formatCurrency(product.unitPrice || 0)}</span>
                                                    </div>
                                                    <div class="flex justify-between items-center gap-x-3">
                                                        <p class="font-semibold min-w-[80px]">Thực giá:</p>
                                                        <span class="text-gray-600 ml-auto">${formatCurrency(product.publicPrice || 0)}</span>
                                                    </div>
                                                    <div class="flex items-center justify-between gap-x-3 border-t border-gray-300 pt-2">
                                                        <p class="font-semibold min-w-[80px]">Tổng:</p>
                                                        <span class="font-semibold ml-auto" style="color: blue">${formatCurrency(product.totalPrice || 0)}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-3 py-2 border">${product.usageDate || 'N/A'}</td>
                                        </tr>
                                `);

                            const productResponsive = $('.list-responsive-product');
                            productResponsive.html("");
                            // Cấu trúc list thông tin vé dưới thiết bị nhỏ
                            const productResRow = `
                                    <div class="space-y-4">
                                        <div class="border rounded-lg p-4 bg-white shadow-md">
                                            <div class="flex flex-col space-y-2">
                                                <div class="flex justify-between">
                                                    <span class="font-bold text-gray-700" data-product-code ="${product.productCode}">Tên vé:</span>
                                                    <span class="ticket-name text-gray-900">${product.productName || 'N/A'}</span>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span class="font-bold text-gray-700">Khu vực:</span>
                                                    <span class="text-gray-900">${product.siteCode || 'N/A'}</span>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span class="font-bold text-gray-700">S.Lượng:</span>
                                                    <span class="text-gray-900">${product.quantity || 1}</span>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span class="font-bold text-gray-700">Loại:</span>
                                                    <span class="text-gray-900">${(product.personType == "ALL" ? "Tất cả" : product.personType == "ADULT" ? "Người lớn" : "Trẻ em")}</span>
                                                </div>
                                                <div class="flex justify-between" style="flex-direction: column">
                                                    <span class="font-bold text-gray-700 mb-1">Thông tin giá:</span>
                                                    <div class="flex align-items-center flex-wrap" style="gap: 4px; font-size: 13px; justify-content: space-around"> 
                                                        <div class="flex align-items-center" style="gap: 4px">
                                                            <p class="font-semibold">Đơn giá:</p>
                                                            <span class="line-through text-gray-400">${formatCurrency(product.unitPrice || 0)}</span>
                                                        </div>

                                                         <div class="flex align-items-center" style="gap: 2px">
                                                            <p class="font-semibold">Thực giá:</p>
                                                            <span class="text-gray-600">${formatCurrency(product.publicPrice || 0)}</span>
                                                        </div>

                                                         <div class="flex align-items-center" style="gap: 2px">
                                                            <p class="font-semibold">Tổng:</p>
                                                            <span class="font-semibold" style="color: blue">${formatCurrency(product.totalPrice || 0)}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span class="font-bold text-gray-700">Ngày hết hạn:</span>
                                                    <span class="text-gray-900">${product.usageDate || 'N/A'}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    `
                            productResponsive.append(productResRow);


                        });



                    } else {
                        productsTable.append(`
                                <tr>
                                    <td colspan="7" class="px-4 py-2 border text-center text-gray-500">Không có thông tin sản phẩm</td>
                                </tr>
                            `);
                    }
                },
                error: function (error) {
                    console.error('Error fetching booking details:', error);
                    alert('Không thể lấy thông tin chi tiết đơn hàng. Vui lòng thử lại sau.');
                }
            });
        }


        // Mở modal xác nhận xuất vé
        function exportTicket(code, id) {
            // Lấy thông tin đơn hàng từ DataTables để hiển thị trong modal xác nhận
            let rowData = dataTables.rows().data().toArray().find(row => row.id.toString() === id.toString());

            if (rowData) {
                const isPaid = parseInt(rowData.booking_status) === 1;

                // Gọi API lấy chi tiết đơn hàng
                displayProductInfor(code, id);

                // Hiển thị modal xác nhận với thông tin đơn hàng
                document.getElementById('confirmExportModal').classList.remove('hidden');

                // Thay đổi title và nội dung dựa trên trạng thái thanh toán
                const modalTitle = document.querySelector('#confirmExportModal .flex.items-center.justify-center.font-semibold p.font-semibold');
                const modalContent = document.querySelector('#confirmExportModal .space-y-6 p');
                const confirmButton = document.getElementById('confirm-export-btn');

                if (isPaid) {
                    modalTitle.innerHTML = '<p class="text-3xl font-semibold">Xuất lại vé</p>';
                    modalContent.textContent = 'Vé này đã được xuất trước đó. Bạn có muốn xuất lại vé không?';
                    confirmButton.innerHTML = '<i class="fas fa-redo mr-1.5"></i> Xuất lại vé';
                    confirmButton.className = 'px-4 py-2 bg-info text-white rounded hover:bg-blue-600 flex items-center';
                } else {
                    modalTitle.innerHTML = '<p class="text-3xl font-semibold">Xác nhận xuất vé</p>';
                    modalContent.textContent = 'Bạn có chắc chắn muốn xuất vé cho đơn hàng này không?';
                    confirmButton.innerHTML = '<i class="fas fa-check mr-1.5"></i> Xác nhận';
                    confirmButton.className = 'px-4 py-2 btn text-success btn-outline-success  rounded flex items-center gap-2 transition';
                }

                const customerTable = $('#customer-info tbody');
                customerTable.html("");

                const customerRow = `
                        <tr>
                            <td class="px-3 py-2 border">${code || 'N/A'}</td>
                            <td class="px-3 py-2 border">${rowData.fullname || 'N/A'}</td>
                            <td class="px-3 py-2 border">${rowData.email || 'N/A'}</td>
                            <td class="px-3 py-2 border">${rowData.mobile || 'N/A'}</td>
                        </tr>
                        `;

                customerTable.append(customerRow);


                const customerResponsive = $('.list-responsive-customer');
                customerResponsive.html("");
                const customerResRow = `
                        <div class="space-y-4">
                            <div class="border rounded p-4 bg-white shadow-md">
                                <div class="flex flex-col space-y-2">
                                    <div class="flex justify-between">
                                        <span class="font-bold text-gray-700">Mã đặt vé:</span>
                                        <span class="text-gray-900">${code || 'N/A'}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="font-bold text-gray-700">Khách hàng:</span>
                                        <span class="text-gray-900">${rowData.fullname || 'N/A'}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="font-bold text-gray-700">Email:</span>
                                        <span class="text-gray-900">${rowData.email || 'N/A'}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="font-bold text-gray-700">Số điện thoại:</span>
                                        <span class="text-gray-900">${rowData.mobile || 'N/A'}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `
                customerResponsive.append(customerResRow);

                // Lưu mã đơn hàng và trạng thái vào nút xác nhận để sử dụng khi gọi API
                document.getElementById('confirm-export-btn').setAttribute('data-code', code);
                document.getElementById('confirm-export-btn').setAttribute('data-id', id);
                document.getElementById('confirm-export-btn').setAttribute('data-is-paid', isPaid);

                // Ẩn thông báo kết quả (nếu có)
                document.getElementById('export-message').classList.add('hidden');
            } else {
                console.error("Error fetching booking");
                alert('Không tìm thấy thông tin đơn hàng. Hãy thử lại sau!');
                closeConfirmModal();
            }
        }

        // Đóng modal xác nhận
        function closeConfirmModal(event = null) {
            if (event && event.target !== event.currentTarget) return;

            // Ẩn modal
            $('#confirmExportModal').addClass('hidden');

            // Reset modal về trạng thái ban đầu
            const $confirmBtn = $('#confirm-export-btn');
            const $messageBox = $('#export-message');
            const $modalTitle = $('#confirmExportModal .flex.items-center.justify-center.font-semibold p.font-semibold');
            const $modalContent = $('#confirmExportModal .space-y-6 p');

            // Reset title và content về mặc định
            $modalTitle.html('<p class="text-3xl font-semibold">Xác nhận xuất vé</p>');
            $modalContent.text('Bạn có chắc chắn muốn xuất vé cho đơn hàng này không?');

            // Hiển thị lại nút xác nhận và reset về trạng thái mặc định
            $confirmBtn.removeClass('hidden')
                .prop('disabled', false)
                .html('<i class="fas fa-check mr-1.5"></i> Xác nhận')
                .attr('class', 'px-4 py-2 btn text-success btn-outline-success rounded flex items-center gap-2 transition');

            // Ẩn thông báo kết quả
            $messageBox.addClass('hidden');

            // Xóa các nút tải PDF và gửi email nếu có
            $('#download-pdf-btn, #send-email-btn').remove();

            // Xóa dữ liệu đã lưu trong các thuộc tính data
            $confirmBtn.removeAttr('data-code data-id data-is-paid');
        }

        // Xử lý khi người dùng xác nhận xuất vé
        function confirmExport() {
            const code = $('#confirm-export-btn').attr('data-code');
            const id = $('#confirm-export-btn').attr('data-id');
            const isPaid = $('#confirm-export-btn').attr('data-is-paid') === 'true';
            const $messageBox = $('#export-message');
            const $confirmBtn = $('#confirm-export-btn');

            // Hiển thị trạng thái đang xử lý
            $confirmBtn.prop('disabled', true);
            $confirmBtn.html('<i class="fas fa-spinner fa-spin mr-1.5"></i> Đang xử lý...');

            // Gọi API xuất vé
            $.ajax({
                url: `/admin/booking/sunworld-export-ticket/${code}?booking_id=${id}`,
                type: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    $confirmBtn.prop('disabled', false);

                    if (response.success) {
                        // Hiển thị thông báo thành công
                        $messageBox.removeClass('hidden bg-red-100 text-red-700')
                            .addClass('bg-green-100 text-green-700');

                        const successMessage = isPaid ? 'Xuất lại vé thành công!' : 'Xuất vé thành công!';
                        $messageBox.html('<i class="fas fa-check-circle mr-1"></i> ' + (response.message || successMessage));

                        // Ẩn nút xác nhận
                        $confirmBtn.addClass('hidden');

                        // Tìm footer của modal
                        const $modalFooter = $('#confirmExportModal .flex.items-center.justify-end.space-x-3');

                        // Xóa các nút cũ nếu có
                        $('#download-pdf-btn, #send-email-btn').remove();

                        // Tạo nút tải PDF bằng jQuery
                        const $downloadPdfBtn = $('<button>', {
                            id: 'download-pdf-btn',
                            type: 'button',
                            class: 'px-4 py-2 bg-primary text-white rounded flex items-center transition',
                            html: '<i class="fas fa-file-pdf mr-1"></i> Tải PDF'
                        }).on('click', function () {
                            downloadPdf(code);
                        });

                        // Tạo nút gửi email bằng jQuery
                        const $sendEmailBtn = $('<button>', {
                            id: 'send-email-btn',
                            type: 'button',
                            class: 'px-4 py-2 bg-success text-white rounded flex items-center transition',
                            html: '<i class="fas fa-envelope mr-1"></i> Gửi mail'
                        }).on('click', function () {
                            sendEmail(code);
                        });

                        // Thêm các nút vào đầu footer (trước nút Hủy)
                        $modalFooter.prepend($sendEmailBtn);
                        $modalFooter.prepend($downloadPdfBtn);

                        // Làm mới bảng dữ liệu
                        dataTables.ajax.reload();
                    } else {
                        // Reset button text dựa trên trạng thái
                        if (isPaid) {
                            $confirmBtn.html('<i class="fas fa-redo mr-1.5"></i> Xuất lại vé');
                        } else {
                            $confirmBtn.html('<i class="fas fa-check mr-1"></i> Xác nhận');
                        }

                        // Hiển thị thông báo lỗi
                        $messageBox.removeClass('hidden bg-green-100 text-green-700')
                            .addClass('bg-red-100 text-red-700');

                        const errorMessage = isPaid ? 'Có lỗi xảy ra khi xuất lại vé' : 'Có lỗi xảy ra khi xuất vé';
                        $messageBox.html('<i class="fas fa-exclamation-circle mr-1"></i> ' + (response.message || errorMessage));
                    }
                },
                error: function (xhr) {
                    $confirmBtn.prop('disabled', false);

                    // Reset button text dựa trên trạng thái
                    if (isPaid) {
                        $confirmBtn.html('<i class="fas fa-redo mr-1.5"></i> Xuất lại vé');
                    } else {
                        $confirmBtn.html('<i class="fas fa-check mr-1.5"></i> Xác nhận');
                    }

                    // Hiển thị thông báo lỗi
                    $messageBox.removeClass('hidden bg-green-100 text-green-700')
                        .addClass('bg-red-100 text-red-700');

                    const errorMessage = isPaid ? 'Có lỗi xảy ra khi xuất lại vé. Vui lòng thử lại sau.' : 'Có lỗi xảy ra khi xuất vé. Vui lòng thử lại sau.';
                    $messageBox.html('<i class="fas fa-exclamation-circle mr-1"></i> ' + (xhr.responseJSON?.message || errorMessage));
                }
            });
        }

        // Hàm tải PDF
        function downloadPdf(code) {
            const $messageBox = $('#export-message');

            // Hiển thị thông báo đang xử lý
            $messageBox.removeClass('hidden bg-red-100 text-red-700 bg-green-100 text-green-700')
                .addClass('bg-blue-100 text-blue-700')
                .html('<i class="fas fa-spinner fa-spin mr-1"></i> Đang tạo file PDF...');

            // Lấy ID từ nút xác nhận
            const id = $('#confirm-export-btn').attr('data-id');

            // Gọi API để tải PDF
            $.ajax({
                url: `/admin/booking/sunworld-download-pdf/${code}?booking_id=${id}`,
                type: 'GET',
                xhrFields: {
                    responseType: 'blob' // Nhận dữ liệu dưới dạng blob
                },
                success: function (response) {
                    // Tạo URL từ blob
                    const url = window.URL.createObjectURL(new Blob([response]));
                    const link = document.createElement('a');
                    link.href = url;
                    link.setAttribute('download', `ve-sunworld-${code}.pdf`);
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);

                    // Hiển thị thông báo thành công
                    $messageBox.removeClass('bg-blue-100 text-blue-700')
                        .addClass('bg-green-100 text-green-700')
                        .html('<i class="fas fa-check-circle mr-1"></i> Tải PDF thành công!');
                },
                error: function (xhr) {
                    // Hiển thị thông báo lỗi
                    $messageBox.removeClass('bg-blue-100 text-blue-700')
                        .addClass('bg-red-100 text-red-700')
                        .html('<i class="fas fa-exclamation-circle mr-1"></i> Có lỗi xảy ra khi tạo file PDF. Vui lòng thử lại sau.');
                }
            });
        }

        // Hàm gửi email
        function sendEmail(code) {
            const $messageBox = $('#export-message');

            // Hiển thị thông báo đang xử lý
            $messageBox.removeClass('hidden bg-red-100 text-red-700 bg-green-100 text-green-700')
                .addClass('bg-blue-100 text-blue-700')
                .html('<i class="fas fa-spinner fa-spin mr-1"></i> Đang gửi email...');

            // Lấy ID từ nút xác nhận
            const id = $('#confirm-export-btn').attr('data-id');

            // Gọi API để gửi email
            $.ajax({
                url: `/admin/booking/sunworld-send-email/${code}?booking_id=${id}`,
                type: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    if (response.success) {
                        // Hiển thị thông báo thành công
                        $messageBox.removeClass('bg-blue-100 text-blue-700')
                            .addClass('bg-green-100 text-green-700')
                            .html('<i class="fas fa-check-circle mr-1"></i> ' + (response.message || 'Gửi email thành công!'));
                    } else {
                        // Hiển thị thông báo lỗi
                        $messageBox.removeClass('bg-blue-100 text-blue-700')
                            .addClass('bg-red-100 text-red-700')
                            .html('<i class="fas fa-exclamation-circle mr-1"></i> ' + (response.message || 'Có lỗi xảy ra khi gửi email'));
                    }
                },
                error: function (xhr) {
                    // Hiển thị thông báo lỗi
                    $messageBox.removeClass('bg-blue-100 text-blue-700')
                        .addClass('bg-red-100 text-red-700')
                        .html('<i class="fas fa-exclamation-circle mr-1"></i> ' + (xhr.responseJSON?.message || 'Có lỗi xảy ra khi gửi email. Vui lòng thử lại sau.'));
                }
            });
        }

        // Mở modal xác nhận xóa
        function deleteBooking(code) {
            // Hiển thị modal xác nhận với thông tin đơn hàng
            document.getElementById('confirmDeleteModal').classList.remove('hidden');
            document.getElementById('delete-booking-code').textContent = code;

            // Lưu mã đơn hàng vào nút xác nhận để sử dụng khi gọi API
            document.getElementById('confirm-delete-btn').setAttribute('data-code', code);

            // Ẩn thông báo kết quả (nếu có)
            document.getElementById('delete-message').classList.add('hidden');
        }

        // Đóng modal xác nhận xóa
        function closeDeleteModal(event) {
            if (event && event.target !== event.currentTarget) return;
            document.getElementById('confirmDeleteModal').classList.add('hidden');

            // Reset modal về trạng thái ban đầu
            const confirmBtn = document.getElementById('confirm-delete-btn');
            const messageBox = document.getElementById('delete-message');

            confirmBtn.disabled = false;
            confirmBtn.innerHTML = '<i class="fas fa-trash-alt mr-1.5"></i> Xác nhận xóa';
            messageBox.classList.add('hidden');

            // Xóa dữ liệu đã lưu
            confirmBtn.removeAttribute('data-code');
        }

        // Xử lý khi người dùng xác nhận xóa
        function confirmDelete() {
            const code = document.getElementById('confirm-delete-btn').getAttribute('data-code');
            const messageBox = document.getElementById('delete-message');
            const confirmBtn = document.getElementById('confirm-delete-btn');

            // Hiển thị trạng thái đang xử lý
            confirmBtn.disabled = true;
            confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1.5"></i> Đang xử lý...';

            // Gọi API xóa booking sử dụng jQuery
            $.ajax({
                url: `/admin/booking/sunworld-delete/${code}`,
                type: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    if (response.success) {
                        // Làm mới DataTable
                        dataTables.ajax.reload();

                        // Reset và đóng modal
                        closeDeleteModal();
                    } else {
                        // Hiển thị thông báo lỗi
                        messageBox.classList.remove('hidden', 'bg-green-100', 'text-green-700');
                        messageBox.classList.add('bg-red-100', 'text-red-700');
                        messageBox.innerHTML = '<i class="fas fa-exclamation-circle mr-1"></i> ' + (response.message ||
                            'Có lỗi xảy ra khi xóa đơn hàng');

                        // Reset nút xác nhận
                        confirmBtn.disabled = false;
                        confirmBtn.innerHTML = '<i class="fas fa-trash-alt mr-1.5"></i> Xác nhận xóa';
                    }
                },
                error: function (xhr) {
                    // Hiển thị thông báo lỗi
                    messageBox.classList.remove('hidden', 'bg-green-100', 'text-green-700');
                    messageBox.classList.add('bg-red-100', 'text-red-700');
                    messageBox.innerHTML = '<i class="fas fa-exclamation-circle mr-1"></i> ' +
                        (xhr.responseJSON?.message || 'Có lỗi xảy ra khi xóa đơn hàng. Vui lòng thử lại sau.');

                    // Reset nút xác nhận
                    confirmBtn.disabled = false;
                    confirmBtn.innerHTML = '<i class="fas fa-trash-alt mr-1.5"></i> Xác nhận xóa';
                }
            });
        }

        // Khởi tạo DataTable
        const dataTables = $('#sunWorldTable').DataTable({
            ajax: {
                url: `/admin/booking/get-data-sunworld-table`,
                type: 'GET',
                dataSrc: function (json) {
                    return json.data.map(item => {
                        // Parse products nếu là string
                        if (typeof item.products === 'string') {
                            try {
                                item.products = JSON.parse(item.products);
                            } catch (e) {
                                console.error('Error parsing products', e);
                                item.products = [];
                            }
                        }
                        return item;
                    });
                }
            },
            columns: [{
                data: 'third_party_number',
                render: function (data) {
                    return `<a href="#">${data}</a>` || '<span class="text-muted">N/A</span>';
                }
            },
            {
                data: 'booking_status',
                render: function (data) {
                    return renderStatus(data || 0);
                }
            },
            {
                data: 'products',
                render: function (data) {
                    if (Array.isArray(data) && data.length > 0) {
                        return data[0].quantity || 1;
                    }
                    return '<span class="text-muted">0</span>';
                }
            },
            {
                data: 'fullname',
                render: function (data) {
                    return data || '<span class="text-muted">N/A</span>';
                }
            },
            {
                data: 'mobile',
                render: function (data) {
                    return data || '<span class="text-muted">N/A</span>';
                }
            },
            {
                data: 'created_at',
                render: function (data, type) {
                    if (type === 'display') {
                        return formatDate(data);
                    } else if (type === 'filter') {
                        const date = new Date(data);
                        return `${date.getDate()}/${date.getMonth() + 1}/${date.getFullYear()}`;
                    } else {
                        return new Date(data).getTime();
                    }
                }
            },
            {
                data: null,
                orderable: false,
                render: function (data, type, row) {
                    // Kiểm tra trạng thái booking
                    const isPaid = parseInt(row.booking_status) === 1;

                    // Lấy role của người dùng từ backend
                    let isAccountant = {{ auth()->user()->role == 4 ? 'true' : 'false' }};

                    // Tạo các nút với style tương tự như trang khác
                    let buttons = `<div class="table-actions flex flex-col justify-center items-center">
            <button class="btn btn-outline-primary btn-sm"
                onclick="openBookingModal('${row.third_party_number}', '${row.id}')"
                data-id="${row.id}">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="ltr:mr-1 rtl:ml-1">
                    <path d="M15 12C15 13.6569 13.6569 15 12 15C10.3431 15 9 13.6569 9 12C9 10.3431 10.3431 9 12 9C13.6569 9 15 10.3431 15 12Z" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M12.0012 3.5C7.52282 3.5 3.73089 6.94288 2.45793 11.5C3.73089 16.0571 7.52282 19.5 12.0012 19.5C16.4795 19.5 20.2715 16.0571 21.5444 11.5C20.2715 6.94288 16.4795 3.5 12.0012 3.5Z" stroke="currentColor" stroke-width="1.5"/>
                </svg>
                Chi tiết
            </button>`;

                    // Nếu người dùng không phải là kế toán (role khác 4), cho phép xuất vé và xóa
                    if (!isAccountant) {
                        buttons += `
                <button class="btn btn-outline-success btn-sm"
                    data-id="${row.id}" onclick="exportTicket('${row.third_party_number}', '${row.id}')" data-is-paid="${isPaid}">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="ltr:mr-1 rtl:ml-1">
                        <path d="M15.2869 3.15178C14.3601 2.22497 12.8206 2.22497 11.8938 3.15178L4.83852 10.2071C4.56196 10.4836 4.40036 10.8421 4.3792 11.2238L4.06296 15.6608C4.03127 16.304 4.60771 16.8804 5.25085 16.8487L9.68781 16.5325C10.0695 16.5113 10.428 16.3497 10.7046 16.0732L17.7598 9.01787C18.6866 8.09106 18.6866 6.55159 17.7598 5.62478L15.2869 3.15178Z" stroke="currentColor" stroke-width="1.5"/>
                        <path opacity="0.5" d="M11.8938 3.15178L14.3668 5.62478L17.7598 9.01787L20.2328 11.4909" stroke="currentColor" stroke-width="1.5"/>
                        <path opacity="0.5" d="M20 15V22H3V15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Xuất vé
                </button>
                <button class="btn btn-outline-danger btn-sm"
                    onclick="deleteBooking('${row.third_party_number}')"
                    data-id="${row.id}">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="ltr:mr-1 rtl:ml-1">
                        <path d="M9.17065 4C9.58249 2.83481 10.6937 2 11.9999 2C13.3062 2 14.4174 2.83481 14.8292 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M20.5001 6H3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M18.8334 8.5L18.3735 15.3991C18.1965 18.054 18.108 19.3815 17.243 20.1907C16.378 21 15.0476 21 12.3868 21H11.6134C8.9526 21 7.6222 21 6.75719 20.1907C5.89218 19.3815 5.80368 18.054 5.62669 15.3991L5.16675 8.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                    Xóa
                </button>`;
                    }

                    // Nếu người dùng là kế toán (role == 4), ẩn hoàn toàn các nút "Xuất vé" và "Xóa"
                    else {
                        // Không thêm các button "Xuất vé" và "Xóa" vào HTML
                    }

                    buttons += '</div>';
                    return buttons;
                }

            },
            ],
            order: [
                [5, 'desc']
            ],
            language: {
                "emptyTable": "Không có dữ liệu trong bảng",
                "info": "Hiển thị _START_ đến _END_ của _TOTAL_ mục",
                "infoEmpty": "Hiển thị 0 đến 0 của 0 mục",
                "infoFiltered": "(lọc từ _MAX_ mục)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Hiển thị _MENU_ mục",
                "loadingRecords": "Đang tải...",
                "processing": "Đang xử lý...",
                "search": "Tìm kiếm:",
                "zeroRecords": "Không tìm thấy kết quả",
                "paginate": {
                    "first": "Đầu",
                    "last": "Cuối",
                    "next": "Sau",
                    "previous": "Trước"
                },
                "aria": {
                    "sortAscending": ": kích hoạt để sắp xếp cột tăng dần",
                    "sortDescending": ": kích hoạt để sắp xếp cột giảm dần"
                }
            },
            dom: '<"d-flex justify-content-between align-items-center mb-3"lf>rt<"d-flex justify-content-between align-items-center mt-3"ip>',
            responsive: true,
            processing: true
        });

        // Làm mới bảng
        $('.restart_table').on('click', function () {
            dataTables.ajax.reload();
        });

        // Xử lý modal nạp tiền tự động
        function processAutoDeposit() {
            const amount = document.getElementById('deposit_amount').value.trim();
            const errorDiv = document.getElementById('amount_error');
            const confirmBtn = document.getElementById('confirm_deposit_btn');
            const loadingDiv = document.getElementById('deposit_loading');

            // Reset error state
            errorDiv.classList.add('hidden');
            errorDiv.textContent = '';

            // Validate input
            if (!amount) {
                showDepositError('Vui lòng nhập số tiền cần nạp');
                return;
            }

            // Chuyển đổi số tiền và kiểm tra
            const numericAmount = parseFloat(amount.replace(/[,.]/g, ''));

            if (isNaN(numericAmount) || numericAmount <= 0) {
                showDepositError('Số tiền không hợp lệ');
                return;
            }

            if (numericAmount < 2000) {
                showDepositError('Số tiền tối thiểu là 2.000 VNĐ');
                return;
            }

            if (numericAmount >= 500000000) {
                showDepositError('Số tiền vượt quá giới hạn 500.000.000 VNĐ. Vui lòng sử dụng tính năng nạp tiền thủ công');
                return;
            }

            // Hiển thị loading state
            confirmBtn.disabled = true;
            loadingDiv.classList.remove('hidden');
            confirmBtn.querySelector('span').textContent = 'Đang xử lý...';

            // Gọi API
            $.ajax({
                url: '/admin/booking/sunworld/auto-deposit',
                type: 'POST',
                data: {
                    amount: numericAmount,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    if (response.success && response.depositFormHtml) {
                        // Hiển thị form nạp tiền từ Sunworld trong modal
                        showSunworldDepositForm(response.depositFormHtml, response.amount);
                    } else {
                        showDepositError(response.message || 'Không thể lấy giao diện nạp tiền từ Sunworld');
                    }
                },
                error: function (xhr) {
                    let errorMessage = 'Có lỗi xảy ra khi xử lý yêu cầu. Vui lòng thử lại sau.';

                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    } else if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        // Validation errors
                        const errors = Object.values(xhr.responseJSON.errors).flat();
                        errorMessage = errors.join(', ');
                    }

                    showDepositError(errorMessage);
                },
                complete: function () {
                    // Reset loading state
                    confirmBtn.disabled = false;
                    loadingDiv.classList.add('hidden');
                    confirmBtn.querySelector('span').textContent = 'Xác nhận';
                }
            });
        }

        function showDepositError(message) {
            const errorDiv = document.getElementById('amount_error');
            errorDiv.textContent = message;
            errorDiv.classList.remove('hidden');
        }

        function showSunworldDepositForm(depositFormHtml, amount) {
            // Đóng modal hiện tại
            closeDepositModal();

            // Tạo modal mới để hiển thị form Sunworld
            const modalHtml = `
                    <div class="fixed inset-0 z-50 bg-black/60" id="sunworldFormModal" onclick="closeSunworldFormModal(event)">
                        <div class="flex items-center justify-center min-h-screen px-4">
                            <div class="bg-white rounded-lg shadow-lg w-full max-w-4xl max-h-[90vh] overflow-y-auto p-6 relative" onclick="event.stopPropagation()">
                                <!-- Modal Header -->
                                <div class="flex items-center justify-between mb-4 sticky top-0 bg-white pb-2 border-b">
                                    <h3 class="text-xl font-semibold text-gray-800">Form Nạp Tiền Sunworld</h3>
                                    <button type="button" class="text-gray-400 hover:text-gray-600" onclick="closeSunworldFormModal()">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>

                                <!-- Modal Content -->
                                <div class="sunworld-form-content">
                                    ${depositFormHtml}
                                </div>

                                <!-- Modal Footer -->
                                <div class="mt-6 flex items-center justify-end space-x-3 sticky bottom-0 bg-white pt-2 border-t">
                                    <button type="button"
                                            class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition-colors"
                                            onclick="closeSunworldFormModal()">
                                        Đóng
                                    </button>
                                    <button type="button"
                                            class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors"
                                            onclick="openSunworldInNewTab()">
                                        <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                        </svg>
                                        Mở Sunworld
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;

            // Thêm modal vào body
            document.body.insertAdjacentHTML('beforeend', modalHtml);

            // Hiển thị thông báo thành công
            showSuccessMessage(`Đã tải form nạp tiền Sunworld. Số tiền: ${new Intl.NumberFormat('vi-VN').format(amount)} VNĐ`);
        }

        function closeSunworldFormModal(event) {
            if (event && event.target !== event.currentTarget) return;

            const modal = document.getElementById('sunworldFormModal');
            if (modal) {
                modal.remove();
            }
        }

        function openSunworldInNewTab() {
            // Mở trang nạp tiền Sunworld trong tab mới
            window.open('https://b2b.sunworld.vn/Finance/Deposit', '_blank');
            closeSunworldFormModal();
        }

        function showSuccessMessage(message) {
            // Hiển thị thông báo thành công bằng SweetAlert hoặc notification đơn giản
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Thành công!',
                    text: message,
                    icon: 'success',
                    timer: 3000,
                    showConfirmButton: false
                });
            } else {
                // Fallback notification đơn giản
                const notification = document.createElement('div');
                notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50';
                notification.textContent = message;
                document.body.appendChild(notification);

                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 3000);
            }
        }

        function closeDepositModal() {
            document.getElementById('depositModal').classList.add('hidden');
            // Reset form
            document.getElementById('deposit_amount').value = '';
            document.getElementById('amount_error').classList.add('hidden');

            // Reset button state
            const confirmBtn = document.getElementById('confirm_deposit_btn');
            const loadingDiv = document.getElementById('deposit_loading');
            confirmBtn.disabled = false;
            loadingDiv.classList.add('hidden');
            confirmBtn.querySelector('span').textContent = 'Xác nhận';
        }

        // Format số tiền khi nhập
        document.getElementById('deposit_amount').addEventListener('input', function (e) {
            let value = e.target.value.replace(/[^\d]/g, '');
            if (value) {
                // Format with thousands separator
                value = parseInt(value).toLocaleString('vi-VN');
                e.target.value = value;
            }
        });

        // Prevent non-numeric input
        document.getElementById('deposit_amount').addEventListener('keypress', function (e) {
            if (!/[\d]/.test(e.key) && !['Backspace', 'Delete', 'Tab', 'ArrowLeft', 'ArrowRight'].includes(e.key)) {
                e.preventDefault();
            }
        });
    </script>
@endsection