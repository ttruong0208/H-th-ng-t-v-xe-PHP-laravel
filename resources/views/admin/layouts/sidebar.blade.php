<div :class="{ 'dark text-white-dark': $store.app.semidark }">
    <nav class="sidebar fixed top-0 bottom-0 z-50 h-full min-h-screen w-[260px] shadow-[5px_0_25px_0_rgba(94,92,154,0.1)] transition-all duration-300">
        <div id="sidebar-main" class="h-full bg-white dark:bg-[#0e1726]">
            <div class="flex items-center justify-between px-4 py-3">
                <a class="main-logo flex shrink-0 items-center" href="{{ route('admin') }}">
                    <span id="companyLogo" class="align-middle text-2xl font-semibold ltr:ml-1.5 rtl:mr-1.5 dark:text-white-light lg:inline">
                        Sbaygroup
                    </span>
                </a>
                <a class="collapse-icon flex h-8 w-8 items-center rounded-full transition duration-300 hover:bg-gray-500/10 dark:text-white-light dark:hover:bg-dark-light/10"
                    href="javascript:;">
                    <img alt="Icon" src="{{ asset('/template/admin/assets/images/icons/ic_toggle.svg') }}">
                </a>
            </div>
            <ul class="pt-3 perfect-scrollbar relative h-[calc(100vh-80px)] space-y-1 overflow-y-auto overflow-x-hidden p-4 py-0 font-semibold">
                <li class="nav-item">
                    <a class="item-sidebar nav-link group {{ request()->is('admin') ? 'active' : '' }}" href="{{ route('admin') }}" type="button">
                        <div class="flex items-center">
                            <svg class="shrink-0 group-hover:!text-primary" fill="none" height="18" viewbox="0 0 24 24" width="18"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M2 12.2039C2 9.91549 2 8.77128 2.5192 7.82274C3.0384 6.87421 3.98695 6.28551 5.88403 5.10813L7.88403 3.86687C9.88939 2.62229 10.8921 2 12 2C13.1079 2 14.1106 2.62229 16.116 3.86687L18.116 5.10812C20.0131 6.28551 20.9616 6.87421 21.4808 7.82274C22 8.77128 22 9.91549 22 12.2039V13.725C22 17.6258 22 19.5763 20.8284 20.7881C19.6569 22 17.7712 22 14 22H10C6.22876 22 4.34315 22 3.17157 20.7881C2 19.5763 2 17.6258 2 13.725V12.2039Z"
                                    fill="currentColor" opacity="0.5"></path>
                                <path
                                    d="M9 17.25C8.58579 17.25 8.25 17.5858 8.25 18C8.25 18.4142 8.58579 18.75 9 18.75H15C15.4142 18.75 15.75 18.4142 15.75 18C15.75 17.5858 15.4142 17.25 15 17.25H9Z"
                                    fill="currentColor"></path>
                            </svg>
                            <span class="text-black ltr:pl-3 rtl:pr-3 dark:text-white hover:text-black dark:group-hover:text-white">Tổng quan</span>
                        </div>
                    </a>
                </li>
                @if (auth()->user()->role == 2 || auth()->user()->role == 3 || auth()->user()->role == 4)
                    <!-- Mục Đặt vé với xổ lên/xuống -->
                    <li class="nav-item">
                        <a class="item-sidebar nav-link group flex items-center justify-between py-2 px-4 rounded-md hover:bg-primary/5 transition-all duration-200"
                            href="javascript:;" id="booking-toggle">
                            <div class="flex items-center">
                                <svg class="shrink-0 group-hover:!text-primary" fill="none" height="18" viewBox="0 0 24 24" width="18"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M17.625 21.0002C18.2666 20.4299 19.2334 20.4299 19.875 21.0002C20.3109 21.3876 21 21.0782 21 20.495V3.50519C21 2.92196 20.3109 2.61251 19.875 2.99999C19.2334 3.57029 18.2666 3.57029 17.625 2.99999C16.9834 2.42969 16.0166 2.42969 15.375 2.99999C14.7334 3.57029 13.7666 3.57029 13.125 2.99999C12.4834 2.42969 11.5166 2.42969 10.875 2.99999C10.2334 3.57029 9.26659 3.57029 8.625 2.99999C7.98341 2.42969 7.01659 2.42969 6.375 2.99999C5.73341 3.57029 4.76659 3.57029 4.125 2.99999C3.68909 2.61251 3 2.92196 3 3.50519V20.495C3 21.0782 3.68909 21.3876 4.125 21.0002C4.76659 20.4299 5.73341 20.4299 6.375 21.0002C7.01659 21.5705 7.98341 21.5705 8.625 21.0002C9.26659 20.4299 10.2334 20.4299 10.875 21.0002C11.5166 21.5705 12.4834 21.5705 13.125 21.0002C13.7666 20.4299 14.7334 20.4299 15.375 21.0002C16.0166 21.5705 16.9834 21.5705 17.625 21.0002Z"
                                        fill="currentColor" opacity="0.4" stroke="#1C274C" stroke-width="1.5" />
                                    <path d="M7.5 15.5H16.5" stroke="#1C274C" stroke-linecap="round" stroke-width="1.5" />
                                    <path d="M7.5 12H16.5" stroke="#1C274C" stroke-linecap="round" stroke-width="1.5" />
                                    <path d="M7.5 8.5H16.5" stroke="#1C274C" stroke-linecap="round" stroke-width="1.5" />
                                </svg>
                                <span class="text-black ltr:pl-3 rtl:pr-3 dark:text-white dark:group-hover:text-white">Quản lý đặt vé</span>
                            </div>
                            <svg class="transition-transform duration-200" id="booking-arrow" width="12" height="12" viewBox="0 0 24 24"
                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 6L15 12L9 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                        <ul class="ml-6 mt-1 space-y-1 {{ (request()->segment(2) == 'booking' && request()->segment(3) != 'sunworld') || (request()->segment(2) == 'booking-overview' && request()->segment(3) != 'sunworld') ? '' : 'hidden' }}"
                            id="booking-menu">
                            <li>
                                <a class="nav-link group flex items-center py-2 px-3 rounded-md text-sm hover:bg-primary/5 transition-all duration-200 {{ request()->is('admin/booking') ? 'active text-primary bg-primary/10' : '' }}"
                                    href="/admin/booking/bus-train/bus">
                                    <div class="w-2 h-2 rounded-full bg-gray-400 group-hover:bg-primary mr-3 transition-colors duration-200"></div>
                                    <span class="text-gray-600 dark:text-white group-hover:text-primary">Đặt vé xe buýt</span>
                                </a>
                            </li>
                            <li>
                                <a class="nav-link group flex items-center py-2 px-3 rounded-md text-sm hover:bg-primary/5 transition-all duration-200 {{ request()->is('admin/booking-overview') ? 'active text-primary bg-primary/10' : '' }}"
                                    href="/admin/booking/train">
                                    <div class="w-2 h-2 rounded-full bg-gray-400 group-hover:bg-primary mr-3 transition-colors duration-200"></div>
                                    <span class="text-gray-600 dark:text-white group-hover:text-primary">Đặt vé tàu hỏa</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif
                @if (auth()->user()->role == 3 || auth()->user()->role == 2|| auth()->user()->role == 4)
                    <li class="nav-item">
                        <a class="item-sidebar nav-link group {{ request()->segment(3) == 'sunworld' ? 'active' : '' }}"
                            href="/admin/booking/sunworld">
                            <div class="flex items-center">
                                <svg class="shrink-0 group-hover:!text-primary" width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M16.9456 2.84731C18.3542 2.14979 19.0585 1.80104 19.5345 2.11769C20.0104 2.43435 19.9427 3.20671 19.8074 4.75143L19.7724 5.15106C19.7339 5.59003 19.7147 5.80951 19.7834 6.00845C19.852 6.2074 20.0008 6.36329 20.2984 6.67507L20.5694 6.95892C21.6166 8.05609 22.1402 8.60468 21.9676 9.16677C21.795 9.72887 21.0405 9.93221 19.5315 10.3389L19.1411 10.4441C18.7123 10.5597 18.4979 10.6175 18.3269 10.7517C18.156 10.8859 18.0478 11.0814 17.8314 11.4723L17.6344 11.8281C16.873 13.2038 16.4924 13.8916 15.9098 13.9223C15.3272 13.953 14.9285 13.3063 14.1312 12.013L13.925 11.6784C13.6984 11.3108 13.5851 11.1271 13.4108 11.0111C13.2365 10.8951 13.0208 10.86 12.5895 10.7898L12.1968 10.7259C10.6791 10.4789 9.92016 10.3554 9.7327 9.81228C9.54524 9.26918 10.0534 8.66616 11.0696 7.46012L11.3325 7.14811C11.6213 6.80539 11.7657 6.63403 11.8289 6.42812C11.8921 6.22222 11.867 6.00508 11.8168 5.57079L11.7711 5.17542C11.5945 3.64716 11.5062 2.88303 11.9729 2.51664C12.4396 2.15025 13.1523 2.42425 14.5776 2.97224L14.9464 3.11402C15.3514 3.26974 15.554 3.3476 15.7674 3.33634C15.9808 3.32508 16.1809 3.22598 16.5812 3.02776L16.9456 2.84731Z"
                                        fill="currentColor" />
                                    <g opacity="0.5">
                                        <path
                                            d="M9.04452 11.3203C5.99048 13.2697 3.27111 16.7967 2.0908 20.0321C1.70785 21.0818 2.59069 22.0006 3.71668 22.0006H4.75C4.75007 21.6498 4.83224 21.2139 4.95372 20.7564C5.07876 20.2855 5.25886 19.743 5.48334 19.1616C5.93221 17.9992 6.57058 16.6505 7.33621 15.3652C8.09909 14.0845 9.0062 12.8366 10.0012 11.8992C10.0258 11.876 10.0506 11.853 10.0754 11.83C10.052 11.8229 10.0289 11.8157 10.0062 11.8084C9.72191 11.7169 9.36664 11.5713 9.04452 11.3203Z"
                                            fill="currentColor" />
                                        <path
                                            d="M12.0202 12.2173C11.7015 12.4123 11.3705 12.67 11.0298 12.991C10.1729 13.7983 9.34809 14.9188 8.62489 16.1329C7.90444 17.3423 7.30253 18.6146 6.88264 19.7019C6.67275 20.2455 6.51136 20.7351 6.40349 21.1413C6.29223 21.5604 6.25008 21.8464 6.25 22.0006H9.08304C9.08314 20.8766 9.47243 18.7949 10.1769 16.7088C10.6939 15.1781 11.4097 13.5555 12.3322 12.2681L12.0202 12.2173Z"
                                            fill="currentColor" />
                                        <path
                                            d="M13.2982 13.5134C12.6225 14.5571 12.0472 15.8587 11.5981 17.1888C10.9202 19.1961 10.5832 21.1042 10.583 22.0006H11.8718C12.9978 22.0006 13.9043 21.0942 13.9793 19.9804C14.1081 18.0663 14.4036 16.3411 14.7411 15.1142C14.407 14.918 14.1488 14.6602 13.9589 14.4372C13.7399 14.1801 13.5196 13.859 13.2982 13.5134Z"
                                            fill="currentColor" />
                                    </g>
                                </svg>
                                <span class="text-black ltr:pl-3 rtl:pr-3 dark:text-white dark:group-hover:text-white">SunWorld</span>
                            </div>
                        </a>
                    </li>
                @endif
                @if (auth()->user()->role == 2)
                <li class="nav-item">
                    <a class="item-sidebar nav-link group {{ request()->segment(2) == 'blogs' ? 'active' : '' }}"
                        href="{{ route('admin.blogs.index') }}">
                        <div class="flex items-center">
                            <svg class="shrink-0 group-hover:!text-primary" fill="none" height="18" viewbox="0 0 24 24" width="18"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M10.4036 22.4797L10.6787 22.015C11.1195 21.2703 11.3399 20.8979 11.691 20.6902C12.0422 20.4825 12.5001 20.4678 13.4161 20.4385C14.275 20.4111 14.8523 20.3361 15.3458 20.1317C16.385 19.7012 17.2106 18.8756 17.641 17.8365C17.9639 17.0571 17.9639 16.0691 17.9639 14.093V13.2448C17.9639 10.4683 17.9639 9.08006 17.3389 8.06023C16.9892 7.48958 16.5094 7.0098 15.9388 6.66011C14.919 6.03516 13.5307 6.03516 10.7542 6.03516H8.20964C5.43314 6.03516 4.04489 6.03516 3.02507 6.66011C2.45442 7.0098 1.97464 7.48958 1.62495 8.06023C1 9.08006 1 10.4683 1 13.2448V14.093C1 16.0691 1 17.0571 1.32282 17.8365C1.75326 18.8756 2.57886 19.7012 3.61802 20.1317C4.11158 20.3361 4.68882 20.4111 5.5477 20.4385C6.46368 20.4678 6.92167 20.4825 7.27278 20.6902C7.6239 20.8979 7.84431 21.2703 8.28514 22.015L8.5602 22.4797C8.97002 23.1721 9.9938 23.1721 10.4036 22.4797ZM13.1928 14.5171C13.7783 14.5171 14.253 14.0424 14.253 13.4568C14.253 12.8713 13.7783 12.3966 13.1928 12.3966C12.6072 12.3966 12.1325 12.8713 12.1325 13.4568C12.1325 14.0424 12.6072 14.5171 13.1928 14.5171ZM10.5422 13.4568C10.5422 14.0424 10.0675 14.5171 9.48193 14.5171C8.89637 14.5171 8.42169 14.0424 8.42169 13.4568C8.42169 12.8713 8.89637 12.3966 9.48193 12.3966C10.0675 12.3966 10.5422 12.8713 10.5422 13.4568ZM5.77108 14.5171C6.35664 14.5171 6.83133 14.0424 6.83133 13.4568C6.83133 12.8713 6.35664 12.3966 5.77108 12.3966C5.18553 12.3966 4.71084 12.8713 4.71084 13.4568C4.71084 14.0424 5.18553 14.5171 5.77108 14.5171Z"
                                    fill-rule="evenodd" fill="currentColor" />
                                <path
                                    d="M15.486 1C16.7529 0.999992 17.7603 0.999986 18.5683 1.07681C19.3967 1.15558 20.0972 1.32069 20.7212 1.70307C21.3632 2.09648 21.9029 2.63623 22.2963 3.27821C22.6787 3.90219 22.8438 4.60265 22.9226 5.43112C22.9994 6.23907 22.9994 7.24658 22.9994 8.51343V9.37869C22.9994 10.2803 22.9994 10.9975 22.9597 11.579C22.9191 12.174 22.8344 12.6848 22.6362 13.1632C22.152 14.3323 21.2232 15.2611 20.0541 15.7453C20.0249 15.7574 19.9955 15.7691 19.966 15.7804C19.8249 15.8343 19.7039 15.8806 19.5978 15.915H17.9477C17.9639 15.416 17.9639 14.8217 17.9639 14.093V13.2448C17.9639 10.4683 17.9639 9.08006 17.3389 8.06023C16.9892 7.48958 16.5094 7.0098 15.9388 6.66011C14.919 6.03516 13.5307 6.03516 10.7542 6.03516H8.20964C7.22423 6.03516 6.41369 6.03516 5.73242 6.06309V4.4127C5.76513 4.29934 5.80995 4.16941 5.86255 4.0169C5.95202 3.75751 6.06509 3.51219 6.20848 3.27821C6.60188 2.63623 7.14163 2.09648 7.78361 1.70307C8.40759 1.32069 9.10805 1.15558 9.93651 1.07681C10.7445 0.999986 11.7519 0.999992 13.0188 1H15.486Z"
                                    fill="currentColor" opacity="0.5" />
                            </svg>
                            <span class="text-black ltr:pl-3 rtl:pr-3 dark:text-white dark:group-hover:text-white">Tin tức</span>
                        </div>
                    </a>
                </li>
                @endif
                @if (auth()->user()->role == 2)
                    <li class="nav-item">
                        <a class="item-sidebar nav-link group {{ request()->segment(2) == 'users' ? 'active' : '' }}"
                            href="{{ route('admin.user') }}">
                            <div class="flex items-center">
                                <svg class="shrink-0 group-hover:!text-primary" fill="none" height="18" viewbox="0 0 24 24" width="18"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="15" cy="6" fill="currentColor" opacity="0.5" r="3" />
                                    <ellipse cx="16" cy="17" fill="currentColor" opacity="0.5" rx="5" ry="3" />
                                    <circle cx="9.00098" cy="6" fill="currentColor" r="4" />
                                    <ellipse cx="9.00098" cy="17.001" fill="currentColor" rx="7" ry="4" />
                                </svg>
                                <span class="text-black ltr:pl-3 rtl:pr-3 dark:text-white dark:group-hover:text-white">Người dùng</span>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="item-sidebar nav-link group {{ request()->segment(2) == 'user-tool' ? 'active' : '' }}"
                            href="{{ route('admin.user.tool') }}">
                            <div class="flex items-center">
                                <svg class="shrink-0 group-hover:!text-primary" fill="none" height="18" viewbox="0 0 24 24" width="18"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M10.0002 14C10.0002 16.2091 11.7911 18 14.0002 18C16.2093 18 18.0002 16.2091 18.0002 14V10C18.0002 7.79086 16.2093 6 14.0002 6C11.7911 6 10.0002 7.79086 10.0002 10V14Z"
                                        fill="currentColor" />
                                    <path opacity="0.5" d="M10.0002 10H14.0002" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round" />
                                    <path opacity="0.5" d="M12.0002 14H16.0002" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round" />
                                    <path opacity="0.5"
                                        d="M2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12Z"
                                        stroke="currentColor" stroke-width="1.5" />
                                </svg>
                                <span class="text-black ltr:pl-3 rtl:pr-3 dark:text-white dark:group-hover:text-white">Công cụ người
                                    dùng</span>
                            </div>
                        </a>
                    </li>
                @endif
                <li class="nav-item">
                    <a class="item-sidebar nav-link group {{ request()->segment(2) == 'banner' ? 'active' : '' }}"
                        href="{{ route('admin.banner') }}">
                        <div class="flex items-center">
                            <svg class="shrink-0 group-hover:!text-primary" fill="none" height="18" viewBox="0 0 24 24" width="18"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M14.859 16.4999L12.3975 14.0385L11.6459 14.7902C10.8764 15.5597 10.4916 15.9444 10.0781 15.8536C9.66452 15.7628 9.47641 15.2522 9.10019 14.231L7.84544 10.8253C7.09492 8.78816 6.71966 7.7696 7.24463 7.24463C7.7696 6.71966 8.78816 7.09492 10.8253 7.84544L14.231 9.10019C15.2522 9.47641 15.7628 9.66451 15.8536 10.0781C15.9444 10.4916 15.5597 10.8764 14.7902 11.6459L14.0385 12.3975L16.4999 14.859C16.7548 15.1138 16.8822 15.2413 16.9411 15.3834C17.0196 15.573 17.0196 15.7859 16.9411 15.9755C16.8822 16.1176 16.7548 16.2451 16.4999 16.4999C16.2451 16.7548 16.1176 16.8822 15.9755 16.9411C15.7859 17.0196 15.573 17.0196 15.3834 16.9411C15.2413 16.8822 15.1138 16.7548 14.859 16.4999Z"
                                    stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" />
                                <path
                                    d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z"
                                    opacity="0.5" stroke="currentColor" stroke-width="1.5" />
                            </svg>
                            <span class="text-black ltr:pl-3 rtl:pr-3 dark:text-white dark:group-hover:text-white">Quảng cáo</span>
                        </div>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="item-sidebar nav-link group {{ request()->segment(2) == 'slider' ? 'active' : '' }}"
                        href="{{ route('admin.slider') }}">
                        <div class="flex items-center">
                            <svg class="shrink-0 group-hover:!text-primary" fill="none" height="18" viewBox="0 0 24 24" width="18"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M22 3L2 3" opacity="0.5" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" />
                                <path d="M22 21L2 21" opacity="0.5" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" />
                                <path
                                    d="M20 12C20 10.1144 20 9.17157 19.4142 8.58579C18.8284 8 17.8856 8 16 8L8 8C6.11438 8 5.17157 8 4.58579 8.58579C4 9.17157 4 10.1144 4 12C4 13.8856 4 14.8284 4.58579 15.4142C5.17157 16 6.11438 16 8 16H16C17.8856 16 18.8284 16 19.4142 15.4142C20 14.8284 20 13.8856 20 12Z"
                                    stroke="currentColor" stroke-width="1.5" />
                            </svg>
                            <span class="text-black ltr:pl-3 rtl:pr-3 dark:text-white dark:group-hover:text-white">Slide show</span>
                        </div>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="item-sidebar nav-link group {{ request()->segment(2) == 'qas' ? 'active' : '' }}"
                        href="{{ route('admin.qas.index') }}">
                        <div class="flex items-center">
                            <svg class="shrink-0 group-hover:!text-primary" width="18" height="18" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M18.18 8.03933L18.6435 7.57589C19.4113 6.80804 20.6563 6.80804 21.4241 7.57589C22.192 8.34374 22.192 9.58868 21.4241 10.3565L20.9607 10.82M18.18 8.03933C18.18 8.03933 18.238 9.02414 19.1069 9.89309C19.9759 10.762 20.9607 10.82 20.9607 10.82M18.18 8.03933L13.9194 12.2999C13.6308 12.5885 13.4865 12.7328 13.3624 12.8919C13.2161 13.0796 13.0906 13.2827 12.9882 13.4975C12.9014 13.6797 12.8368 13.8732 12.7078 14.2604L12.2946 15.5L12.1609 15.901M20.9607 10.82L16.7001 15.0806C16.4115 15.3692 16.2672 15.5135 16.1081 15.6376C15.9204 15.7839 15.7173 15.9094 15.5025 16.0118C15.3203 16.0986 15.1268 16.1632 14.7396 16.2922L13.5 16.7054L13.099 16.8391M13.099 16.8391L12.6979 16.9728C12.5074 17.0363 12.2973 16.9867 12.1553 16.8447C12.0133 16.7027 11.9637 16.4926 12.0272 16.3021L12.1609 15.901M13.099 16.8391L12.1609 15.901"
                                    stroke="currentColor" stroke-width="1.5" />
                                <path d="M8 13H10.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                <path d="M8 9H14.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                <path d="M8 17H9.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                <path opacity="0.5"
                                    d="M3 10C3 6.22876 3 4.34315 4.17157 3.17157C5.34315 2 7.22876 2 11 2H13C16.7712 2 18.6569 2 19.8284 3.17157C21 4.34315 21 6.22876 21 10V14C21 17.7712 21 19.6569 19.8284 20.8284C18.6569 22 16.7712 22 13 22H11C7.22876 22 5.34315 22 4.17157 20.8284C3 19.6569 3 17.7712 3 14V10Z"
                                    stroke="currentColor" stroke-width="1.5" />
                            </svg>
                            <span class="text-black ltr:pl-3 rtl:pr-3 dark:text-white dark:group-hover:text-white">FAQ</span>
                        </div>
                    </a>
                </li>
                @if (auth()->user()->role == 2)
                    <li class="nav-item">
                        <a class="item-sidebar nav-link group {{ request()->segment(2) == 'settings' ? 'active' : '' }}"
                            href="{{ route('admin.settings.index') }}">
                            <div class="flex items-center">
                                <svg class="shrink-0 group-hover:!text-primary" fill="currentColor" height="18" width="18"
                                    viewBox="0 0 54 54" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M51.22,21h-5.052c-0.812,0-1.481-0.447-1.792-1.197s-0.153-1.54,0.42-2.114l3.572-3.571 c0.525-0.525,0.814-1.224,0.814-1.966c0-0.743-0.289-1.441-0.814-1.967l-4.553-4.553c-1.05-1.05-2.881-1.052-3.933,0l-3.571,3.571 c-0.574,0.573-1.366,0.733-2.114,0.421C33.447,9.313,33,8.644,33,7.832V2.78C33,1.247,31.753,0,30.22,0H23.78 C22.247,0,21,1.247,21,2.78v5.052c0,0.812-0.447,1.481-1.197,1.792c-0.748,0.313-1.54,0.152-2.114-0.421l-3.571-3.571 c-1.052-1.052-2.883-1.05-3.933,0l-4.553,4.553c-0.525,0.525-0.814,1.224-0.814,1.967c0,0.742,0.289,1.44,0.814,1.966l3.572,3.571 c0.573,0.574,0.73,1.364,0.42,2.114S8.644,21,7.832,21H2.78C1.247,21,0,22.247,0,23.78v6.439C0,31.753,1.247,33,2.78,33h5.052 c0.812,0,1.481,0.447,1.792,1.197s0.153,1.54-0.42,2.114l-3.572,3.571c-0.525,0.525-0.814,1.224-0.814,1.966 c0,0.743,0.289,1.441,0.814,1.967l4.553,4.553c1.051,1.051,2.881,1.053,3.933,0l3.571-3.572c0.574-0.573,1.363-0.731,2.114-0.42 c0.75,0.311,1.197,0.98,1.197,1.792v5.052c0,1.533,1.247,2.78,2.78,2.78h6.439c1.533,0,2.78-1.247,2.78-2.78v-5.052 c0-0.812,0.447-1.481,1.197-1.792c0.751-0.312,1.54-0.153,2.114,0.42l3.571,3.572c1.052,1.052,2.883,1.05,3.933,0l4.553-4.553 c0.525-0.525,0.814-1.224,0.814-1.967c0-0.742-0.289-1.44-0.814-1.966l-3.572-3.571c-0.573-0.574-0.73-1.364-0.42-2.114 S45.356,33,46.168,33h5.052c1.533,0,2.78-1.247,2.78-2.78V23.78C54,22.247,52.753,21,51.22,21z M52,30.22 C52,30.65,51.65,31,51.22,31h-5.052c-1.624,0-3.019,0.932-3.64,2.432c-0.622,1.5-0.295,3.146,0.854,4.294l3.572,3.571 c0.305,0.305,0.305,0.8,0,1.104l-4.553,4.553c-0.304,0.304-0.799,0.306-1.104,0l-3.571-3.572c-1.149-1.149-2.794-1.474-4.294-0.854 c-1.5,0.621-2.432,2.016-2.432,3.64v5.052C31,51.65,30.65,52,30.22,52H23.78C23.35,52,23,51.65,23,51.22v-5.052 c0-1.624-0.932-3.019-2.432-3.64c-0.503-0.209-1.021-0.311-1.533-0.311c-1.014,0-1.997,0.4-2.761,1.164l-3.571,3.572 c-0.306,0.306-0.801,0.304-1.104,0l-4.553-4.553c-0.305-0.305-0.305-0.8,0-1.104l3.572-3.571c1.148-1.148,1.476-2.794,0.854-4.294 C10.851,31.932,9.456,31,7.832,31H2.78C2.35,31,2,30.65,2,30.22V23.78C2,23.35,2.35,23,2.78,23h5.052 c1.624,0,3.019-0.932,3.64-2.432c0.622-1.5,0.295-3.146-0.854-4.294l-3.572-3.571c-0.305-0.305-0.305-0.8,0-1.104l4.553-4.553 c0.304-0.305,0.799-0.305,1.104,0l3.571,3.571c1.147,1.147,2.792,1.476,4.294,0.854C22.068,10.851,23,9.456,23,7.832V2.78 C23,2.35,23.35,2,23.78,2h6.439C30.65,2,31,2.35,31,2.78v5.052c0,1.624,0.932,3.019,2.432,3.64 c1.502,0.622,3.146,0.294,4.294-0.854l3.571-3.571c0.306-0.305,0.801-0.305,1.104,0l4.553,4.553c0.305,0.305,0.305,0.8,0,1.104 l-3.572,3.571c-1.148,1.148-1.476,2.794-0.854,4.294c0.621,1.5,2.016,2.432,3.64,2.432h5.052C51.65,23,52,23.35,52,23.78V30.22z">
                                </svg>
                                <span class="text-black ltr:pl-3 rtl:pr-3 dark:text-white dark:group-hover:text-white">Cài đặt hệ
                                    thống</span>
                            </div>
                        </a>
                    </li>
                @endif
            </ul>
        </div>
    </nav>
</div>

<script>
    document.addEventListener("DOMContentLoaded", async () => {
        const collapseIcon = document.querySelector('.collapse-icon');
        const sidebar = document.querySelector('.sidebar');
        const toggleBtn = document.getElementById('booking-toggle');
        const menu = document.getElementById('booking-menu');
        const arrow = document.getElementById('booking-arrow');

        // Kiểm tra nếu trang hiện tại thuộc phần booking
        const isBookingPage = window.location.pathname.includes('/admin/booking') && !window.location.pathname.includes(
            '/admin/booking/sunworld');

        // Đặt trạng thái ban đầu dựa trên trang hiện tại hoặc localStorage
        const shouldOpenMenu = isBookingPage || localStorage.getItem('bookingMenuOpen') === 'true';

        if (shouldOpenMenu) {
            menu.classList.remove('hidden');
            arrow.classList.add('rotated');
            localStorage.setItem('bookingMenuOpen', 'true');
        }

        // Hàm toggle menu sidebar
        function toggleSidebar() {
            const isCollapsed = sidebar.classList.contains('collapsed');

            if (isCollapsed) {
                sidebar.classList.remove('collapsed');
                sidebar.style.width = '260px';
                sidebar.querySelector('ul').style.display = 'block'; // Hiển thị menu con
                collapseIcon.classList.remove('rotated');
            } else {
                sidebar.classList.add('collapsed');
                sidebar.style.width = '200px';
                // sidebar.querySelector('ul').style.display = 'none'; // Ẩn menu con
                collapseIcon.classList.add('rotated');
            }
        }

        // Sự kiện click cho nút collapse-icon
        if (collapseIcon) {
            collapseIcon.addEventListener('click', function(event) {
                event.preventDefault(); // Ngăn chặn hành vi mặc định nếu có
                toggleSidebar();
            });
        } else {
            console.error("Phần tử .collapse-icon không được tìm thấy!");
        }

        // Hàm toogle menu con
        function toggleMenu() {
            const isHidden = menu.classList.contains('hidden');

            if (isHidden) {
                menu.classList.remove('hidden');
                arrow.classList.add('rotated');
                localStorage.setItem('bookingMenuOpen', 'true');
            } else {
                menu.classList.add('hidden');
                arrow.classList.remove('rotated');
                localStorage.setItem('bookingMenuOpen', 'false');
            }
        }

        // Sự kiện click cho toggle menu con
        if (toggleBtn) {
            toggleBtn.addEventListener('click', function(event) {
                event.preventDefault();
                toggleMenu();
            });
        } else {
            console.error("Phần tử #booking-toggle không được tìm thấy!");
        }

        // Giữ trạng thái menu khi click vào các mục con
        const submenuItems = document.querySelectorAll('#booking-menu a');
        submenuItems.forEach(item => {
            item.addEventListener('click', function() {
                localStorage.setItem('bookingMenuOpen', 'true');
            });
        });



        // Thay đổi màu cho sidebar và text
        const colorOptions = document.querySelectorAll('.color-option');
        const sidebarInner = document.getElementById('sidebar-main');
        const textSideBarInner = document.querySelectorAll('.sidebar span.text-black');
        const applyButton = document.getElementById('applySetting');
        const itemSidebar = document.querySelectorAll('.item-sidebar');
        let selectedColor = null;
        let selectedTextColor = null;
        let selectedHoverColor = null;

        // Thêm sự kiện click cho các ô màu
        colorOptions.forEach(option => {
            option.addEventListener('click', function() {
                const color = this.style.backgroundColor;
                const textColor = this.style.color;
                const hoverColor = '#3498db';

                colorOptions.forEach(opt => opt.classList.remove('selected'));

                this.classList.add('selected');

                // Lưu màu tạm thời
                selectedColor = color;
                selectedTextColor = textColor;
                selectedHoverColor = hoverColor;
            });
        });

        function applySidebarColor(color, textColor, hoverColor) {
            if (sidebarInner) {
                //  Xóa các class màu cũ (nếu có)
                sidebarInner.classList.remove('bg-white', 'dark:bg-[#0e1726]');

                sidebarInner.style.setProperty('background-color', color, 'important');
            } else {
                console.warn('Không tìm thấy phần tử sidebar (ID: sidebar-main) để áp dụng màu.');
            }
            if (textSideBarInner) {
                textSideBarInner.forEach(element => {
                    element.style.color = textColor;

                    itemSidebar.forEach(item => {
                        const span = item.querySelector('span');
                        if (span) {
                            span.style.color = textColor;
                            item.addEventListener('mouseover', function() {
                                span.style.color = hoverColor; // màu khi hover
                            });

                            item.addEventListener('mouseout', function() {
                                span.style.color = textColor; // màu trở lại sau khi hover
                            });

                        }
                    })
                })
            }
        }

        // Gọi API lấy màu cho sidebar
        try {
            const response = await fetch('/api/admin/theme-settings', {
                headers: {
                    'Accept': 'application/json'
                },
            });
            if (!response.ok) {
                throw new Error(`Http error! status: ${response.status}`);
            }

            const result = await response.json();

            const {
                sidebarColor,
                textColor,
                hoverColor
            } = result.data;


            // Áp dụng màu đã lưu từ api trả về hoặc từ localStorage khi tải trang
            const savedColor = sidebarColor || localStorage.getItem('sidebarColor');
            const savedTextColor = textColor || localStorage.getItem('textColor');
            const savedHoverColor = hoverColor || localStorage.getItem('hoverColor');
            if (savedColor && savedTextColor && savedHoverColor) {
                applySidebarColor(savedColor, savedTextColor, savedHoverColor);
                colorOptions.forEach(option => {
                    const optionColor = option.style.backgroundColor;
                    if (optionColor === savedColor || (savedColor.toLowerCase() === '#ffffff' && optionColor.toLowerCase() ===
                            'rgb(255, 255, 255)')) {
                        option.classList.add('selected');
                    }
                });
            }

        } catch (err) {
            console.error("Lỗi khi tải theme từ API", error.message);
        }

        if (applyButton) {
            applyButton.addEventListener('click', async () => {
                try {
                    const payload = {};
                    if (selectedColor) payload.selectedColor = selectedColor;
                    if (selectedTextColor) payload.selectedTextColor = selectedTextColor;
                    if (selectedHoverColor) payload.selectedHoverColor = selectedHoverColor;

                    const response = await fetch('/api/admin/theme-settings', {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const result = await response.json();

                    if (result.status !== 'success') {
                        console.error('API lỗi:', result);
                        alert('Không thể cập nhật giao diện: ' + (result.message || 'Lỗi không xác định'));
                        return;
                    }

                    // Thực hiện chạy khi thành công
                    if (selectedColor && selectedTextColor && selectedHoverColor) {
                        applySidebarColor(selectedColor, selectedTextColor, selectedHoverColor);
                        localStorage.setItem('sidebarColor', selectedColor);
                        localStorage.setItem('textColor', selectedTextColor);
                        localStorage.setItem('hoverColor', selectedHoverColor);

                        // Áp dụng lại trạng thái selected dựa trên màu đã lưu
                        colorOptions.forEach(option => {
                            const optionColor = option.style.backgroundColor;
                            if (optionColor === selectedColor || (selectedColor.toLowerCase() === '#ffffff' &&
                                    optionColor
                                    .toLowerCase() === 'rgb(255, 255, 255)')) {
                                option.classList.add('selected');
                            }
                        });
                    }

                } catch (error) {
                    alert("Lỗi khi gửi yêu cầu cập nhật");
                    console.error('Lỗi khi gửi yêu cầu cập nhật:', error);
                }
            })
        }


        // Thay đổi logo
        const logoUpload = document.getElementById('logoUpload');
        const companyLogo = document.getElementById('companyLogo');
        const uploadMessage = document.getElementById('uploadMessage');

        // API lấy logo từ db
        try {
            const response = await fetch('/api/admin/logo-settings', {
                headers: {
                    'Accept': 'application/json'
                },
            });

            if (!response.ok) {
                throw new Error(`Http error! status: ${response.status}`);
            }

            const result = await response.json();

            if (!result.success !== true) {
                console.error('API lỗi:', result);
                alert('Không thể thay đổi logo: ' + (result.message || 'Lỗi không xác định'));
                return;
            }

            if (result.status === 'success' && result.data) {
                const imgElement = document.createElement('img');
                const imageUrl = result.data; // đường dẫn trả về từ server
                imgElement.src = imageUrl;
                imgElement.style.maxWidth = '100px';
                imgElement.style.maxHeight = '50px';

                imgElement.onerror = function() {
                    companyLogo.innerHTML = 'Sbaygroup';
                }

                imgElement.onload = function() {
                    companyLogo.innerHTML = '';
                    companyLogo.appendChild(imgElement);
                }

                // Lưu URL vào localStorage (tạm thời)
                localStorage.setItem('companyLogoUrl', imageUrl);

            }

        } catch (error) {
            console.error("Lỗi khi tải logo từ API", error.message);
        }


        // Thêm logo vào db
        if (logoUpload && companyLogo && uploadMessage) {
            logoUpload.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    uploadMessage.textContent = `Đang tải lên: ${file.name}...`;

                    // Tạo FormData để gửi tệp
                    const formData = new FormData();
                    formData.append('logo', file);

                    // Tạo một delay cho hiển thị text
                    setTimeout(() => {
                        uploadMessage.textContent = `Nhấn vào lưu và áp dụng để cập nhật: ${file.name}`;
                    }, 1000);

                    if (applyButton) {
                        applyButton.addEventListener('click', async () => {
                            try {
                                // Gửi tệp lên API
                                const response = await fetch('/api/admin/logo-settings', {
                                    method: 'POST',
                                    headers: {
                                        'Accept': 'application/json'
                                    },
                                    body: formData
                                });

                                if (!response.ok) {
                                    throw new Error(`HTTP error! status: ${response.status}`);
                                }

                                const result = await response.json();

                                if (result.status !== 'success') {
                                    console.error('API lỗi:', result);
                                    alert('Không thể thay đổi logo: ' + (result.message || 'Lỗi không xác định'));
                                    return;
                                }

                                // Khi gọi thành công
                                if (result.status === 'success' && result.data) {
                                    uploadMessage.textContent = `Cập nhật thành công: ${file.name}`;
                                } else {
                                    uploadMessage.textContent = `Lỗi: ${result.message || 'Tải lên thất bại'}`;
                                    companyLogo.textContent = 'Sbaygroup';
                                }

                            } catch (error) {
                                alert("Lỗi khi gửi yêu cầu cập nhật 1");
                                console.error('Lỗi khi gửi yêu cầu cập nhật:', error);
                            }
                        });
                    }
                } else {
                    uploadMessage.textContent = 'Không có tệp nào được chọn.';
                    companyLogo.textContent = 'Sbaygroup';
                }
            });
        }



        // Khởi tạo logo từ localStorage khi tải trang
        const savedLogoUrl = localStorage.getItem('companyLogoUrl');
        if (savedLogoUrl) {
            const imgElement = document.createElement('img');
            imgElement.src = savedLogoUrl;
            imgElement.style.maxWidth = '100px';
            imgElement.style.maxHeight = '50px';

            imgElement.onerror = function() {
                companyLogo.textContent = 'Sbaygroup';
            };

            imgElement.onload = function() {
                companyLogo.innerHTML = '';
                companyLogo.appendChild(imgElement);
            }

        } else {
            companyLogo.textContent = 'Sbaygroup';
        }
    });
</script>
