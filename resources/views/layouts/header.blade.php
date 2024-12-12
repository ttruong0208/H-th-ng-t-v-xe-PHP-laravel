<header>
    <div class="total-header shadow">
        <div class="left-header">
            @if (Request::is('route-search/xe-khach', 'route-search/tau-hoa'))
                <button class="menu-button-filter" id="menuButton" onclick="toggleMenuFilter()">☰</button>
            @endif
            <div class="logo-header">
                <a class="sss" href="/">
                    <img src="{{ asset('images/logosbaytravel.png') }}" alt="logo">
                </a>
            </div>
            <div class="slogan-header">
                <h1>SBAY-TRAVEL KIẾN TẠO SỰ NGHIỆP</h1> 
            </div>
            
        </div>
        <ul class="right-header nav">
            @guest
                <li class="menu-group-item">
                    <div class="Navbar2__ButtonHotline-sa2air-8  a-menu-group-item">
                        <a target="_blank" href="https://sbay.com.vn/gioi-thieu" class="base__Headline03-sc-1tvbuqk-15 content-button-nav a-gioithieu">Giới Thiệu</a>
                    </div>
                    @if (Request::is('/'))
                        <div class="Navbar2__ButtonHotline-sa2air-8  a-menu-group-item">
                            <a target="_blank" href="https://www.datve.sbayvietnam.com/" class="base__Headline03-sc-1tvbuqk-15 content-button-nav a-gioithieu ">Vé Tham Quan</a>
                        </div>
                        <div class="Navbar2__ButtonHotline-sa2air-8 a-menu-group-item a-gioithieu-none">
                            <a target="_blank" href="https://sbay.com.vn/?gidzl=QtTz0W-9MLLkQdiC3fHHLMjWTG8MoLu9ScSk0KIS2mbrC2nJ5yiC221aBG0Na0vQV6Gg1p9JpHDk2efMN0" class="base__Headline03-sc-1tvbuqk-15 content-button-nav a-gioithieu ">Du lịch</a>
                        </div>
                    @endif
                    <div class="Navbar2__ButtonHotline-sa2air-8 button-nav a-menu-group-item">
                        <p class="base__Headline03-sc-1tvbuqk-15 content-button-nav" data-bs-toggle="modal"
                            data-bs-target="#authModal">
                            Đăng nhập
                        </p>
                    </div>
                </li>
            @else
                <li class="dropdown ms-2" style="cursor: pointer">
                    <div class="d-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="profile-icon rounded-circle shadow">
                            <img src="{{ Auth::user()->avatar ?? 'https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/user_profile.svg' }}"
                                 width="32" height="32" alt="User Avatar">
                        </div>
                        <i class="material-icons-outlined dropdown-icon">arrow_drop_down</i>
                    </div>
                    <!-- Dropdown menu -->
                    <ul class="dropdown-menu dropdown-menu-end"
                        style="border-radius: 8px; box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 2px;">
                        <li class="mb-2">
                            <a class="dropdown-item d-flex align-items-center" href="{{ route('auth.info') }}">
                                <img src="https://229a2c9fe669f7b.cmccloud.com.vn/images/Auth/account-circle.svg"
                                    width="16" height="16" alt="">
                                <span class="ms-2 fw-medium" style="font-size: 14px;">Thông tin tài khoản</span>
                            </a>
                        </li>
                        <li class="mb-2">
                            <a class="dropdown-item d-flex align-items-center" href="{{ route('auth.ticket') }}">
                                <img src="https://229a2c9fe669f7b.cmccloud.com.vn/images/ticket.svg" width="16"
                                    height="16" alt="">
                                <span class="ms-2 fw-medium" style="font-size: 14px;">Đơn hàng của tôi</span>
                            </a>
                        </li>
                        <li class="mb-2">
                            <a class="dropdown-item d-flex align-items-center" href="{{ route('auth.logout') }}">
                                <img src="https://229a2c9fe669f7b.cmccloud.com.vn/images/Auth/logout.svg" width="16"
                                    height="16" alt="">
                                <span class="ms-2 fw-medium" style="font-size: 14px;">Đăng xuất</span>
                            </a>
                        </li>
                    </ul>
                </li>
            @endguest
        </ul>
    </div>
</header>

<!-- Modal Login/Register -->
<div class="modal fade" id="authModal" tabindex="-1" aria-labelledby="authModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="authModalLabel">Đăng nhập</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <a href="{{ route('auth.google') }}" class="btn btn-danger w-100" style="text-decoration: none;">
                    Tiếp tục với Google
                </a>  
                <a class="btn btn-outline-danger w-100 mt-2"  href="https://sbaygroup.net/login.php">Đăng nhập tới SBAYGROUP.NET</a>
            </div>
        </div>
    </div>
</div>

@auth
    @php
        $user = Auth::user();
    @endphp

    {{-- @if (is_null($user->phone))
        <div class="modal fade" id="addPhonenumberModal" tabindex="-1" aria-labelledby="addPhonenumberModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addPhonenumberModalLabel">Xác thực số điện thoại</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-4">
                            <label for="phoneNumber" class="form-label m-0">Số điện thoại</label>
                            <div class="input-group mb-4">
                                <select class="form-select flex-shrink-1" style="max-width: 120px" id="add_phoneCode"
                                    aria-label="Phone code">
                                    <option value="84" selected>(Viet Nam) +84</option>
                                    <option value="01">(A) +01</option>
                                    <option value="02">(B) +02</option>
                                </select>
                                <input type="text" name="phone" class="form-control flex-grow-1"
                                    style="flex-grow: 1;" id="add_phoneNumber" placeholder="Số điện thoại">
                            </div>
                        </div>
                        <button id="btn-phone-auth" type="button" class="btn btn-primary w-100"
                            data-url="{{ route('auth.addPhone') }}">Tiếp tục</button>
                    </div>
                </div>
            </div>
        </div>
    @endif --}}
@endauth

