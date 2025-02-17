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
                <h1>SbayTravel kiến tạo sự nghiệp</h1>
            </div>
        </div>
        <ul class="right-header">
            @guest
                <li class="menu-group-item">
                    <div class="Navbar2__ButtonHotline-sa2air-8  a-menu-group-item">
                        <a target="_blank" href="https://sbay.com.vn/gioi-thieu" class="base__Headline03-sc-1tvbuqk-15 content-button-nav a-gioithieu">Giới Thiệu</a>
                    </div>
                    @if (Request::is('/'))
                        <div class="Navbar2__ButtonHotline-sa2air-8  a-menu-group-item a-gioithieu-none">
                            <a target="_blank" href="{{ route('faq') }}" class="base__Headline03-sc-1tvbuqk-15 content-button-nav a-gioithieu">Hỏi Đáp</a>
                        </div>
                        <div class="Navbar2__ButtonHotline-sa2air-8  a-menu-group-item">
                            <a target="_blank" href="https://www.datve.sbayvietnam.com/" class="base__Headline03-sc-1tvbuqk-15 content-button-nav a-gioithieu">Vé Tham Quan</a>
                        </div>
                        <div class="Navbar2__ButtonHotline-sa2air-8 a-menu-group-item a-gioithieu-none">
                            <a target="_blank" href="https://sbay.com.vn/?gidzl=QtTz0W-9MLLkQdiC3fHHLMjWTG8MoLu9ScSk0KIS2mbrC2nJ5yiC221aBG0Na0vQV6Gg1p9JpHDk2efMN0" class="base__Headline03-sc-1tvbuqk-15 content-button-nav a-gioithieu ">Du lịch</a>
                        </div>
                        <div class="Navbar2__ButtonHotline-sa2air-8 a-menu-group-item a-gioithieu-none a-chinhsach">
                            <a target="_blank" href="https://sbay.com.vn/tin-tuc/chinh-sach-hop-tac-dai-ly-doi-tac/chuong-trinh-hop-tac-dai-ly-ve-may-bay-sbay-viet-nam-n4136" class="base__Headline03-sc-1tvbuqk-15 content-button-nav a-gioithieu ">Chính sách hợp tác</a>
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
            <div class="color-menu-pc-n">
                <a target="_blank" href="https://sbay.com.vn/tin-tuc/chinh-sach-hop-tac-dai-ly-doi-tac/chuong-trinh-hop-tac-dai-ly-ve-may-bay-sbay-viet-nam-n4136">Chính sách hợp tác</a>
            </div>
            <div class="color-menu-pc-n">
                <a target="_blank" href="https://sbay.com.vn/?gidzl=QtTz0W-9MLLkQdiC3fHHLMjWTG8MoLu9ScSk0KIS2mbrC2nJ5yiC221aBG0Na0vQV6Gg1p9JpHDk2efMN0">Du lịch</a>
            </div>
            <div class="color-menu-pc-n">
                <a target="_blank" href="https://www.datve.sbayvietnam.com/">Vé Tham Quan</a>
            </div>
            <div class="color-menu-pc-n color-menu-mobi-n">
                <a target="_blank" href="{{ route('ai.index') }}">Trợ Lý AI</a>
            </div>
                <li class="dropdown ms-2" style="cursor: pointer">
                    
                    <div class="d-flex align-items-center " data-bs-toggle="dropdown" aria-expanded="false" id="show-dangnhap">
                       
                        <div class="profile-icon rounded-circle shadow">
                            <img src="{{ Auth::user()->avatar ?? 'https://229a2c9fe669f7b.cmccloud.com.vn/svgIcon/user_profile.svg' }}"
                                 width="32" height="32" alt="User Avatar">
                        </div>
                        <i class="material-icons-outlined dropdown-icon icon-dropdown-menu">arrow_drop_down</i>
                    </div>
                    <!-- Dropdown menu -->
                    <ul class="dropdown-menu dropdown-menu-end"
                        style="border-radius: 8px;">
                        <li class="mb-2">
                            <a class="dropdown-item" href="{{ route('auth.info') }}">
                                <i class="fa-solid fa-user"></i>
                                <span class="ms-2 fw-medium" style="font-size: 14px;">Thông tin tài khoản</span>
                            </a>
                        </li>
                        <li class="mb-2">
                            <a class="dropdown-item" href="{{ route('auth.ticket') }}">
                                <i class="fa-solid fa-ticket"></i>
                                <span class="ms-2 fw-medium" style="font-size: 14px;">Vé xe khách của tôi</span>
                            </a>
                        </li>
                        <li class="mb-2">
                            <a class="dropdown-item" href="{{ route('auth.ticket.train') }}">
                                <i class="fa-solid fa-ticket"></i>
                                <span class="ms-2 fw-medium" style="font-size: 14px;">Vé tàu của tôi</span>
                            </a>
                        </li>
                        <li class="mb-2">
                            <a class="dropdown-item" href="{{ route('ai.index') }}">
                                <i class="fa-solid fa-robot"></i>
                                <span class="ms-2 fw-medium" style="font-size: 14px;">Trợ lí AI</span>
                            </a>
                        </li>
                        <li class="mb-2">
                            <a target="_blank" class="dropdown-item" href="https://www.datve.sbayvietnam.com/">
                                <i class="fa-solid fa-ticket"></i>
                                <span class="ms-2 fw-medium" style="font-size: 14px;">Vé Tham Quan</span>
                            </a>
                        </li>
                        <li class="mb-2">
                            <a class="dropdown-item" target="_blank" href="https://sbay.com.vn/?gidzl=QtTz0W-9MLLkQdiC3fHHLMjWTG8MoLu9ScSk0KIS2mbrC2nJ5yiC221aBG0Na0vQV6Gg1p9JpHDk2efMN0">
                                <i class="fa-solid fa-ticket"></i>
                                <span class="ms-2 fw-medium" style="font-size: 14px;">Du Lịch</span>
                            </a>
                        </li>
                        <li class="mb-2">
                            <a class="dropdown-item" target="_blank" href="https://sbay.com.vn/tin-tuc/chinh-sach-hop-tac-dai-ly-doi-tac/chuong-trinh-hop-tac-dai-ly-ve-may-bay-sbay-viet-nam-n4136">
                                <i class="fa-solid fa-book"></i>
                                <span class="ms-2 fw-medium" style="font-size: 14px;">Chính sách hợp tác</span>
                            </a>
                        </li>
                        <li class="mb-2">
                            <a class="dropdown-item" target="_blank" href="{{ route('faq') }}">
                                <i class="fa-solid fa-circle-question"></i>
                                <span class="ms-2 fw-medium" style="font-size: 14px;">Hỏi đáp</span>
                            </a>
                        </li>
                        <li class="mb-2">
                            <a class="dropdown-item" onclick="logout()">
                                <i class="fa-solid fa-right-from-bracket"></i>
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
<div class="modal fade div-show-home" id="authModal" tabindex="-1" aria-labelledby="authModalLabel" aria-hidden="true">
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
                <a class="btn btn-outline-danger w-100 mt-2"  href="https://sbaygroup.net/login.php">Đăng nhập tài khoản Đại Lý</a>
            </div>
        </div>
    </div>
</div>
@auth
    @php
        $user = Auth::user();
    @endphp
@endauth

