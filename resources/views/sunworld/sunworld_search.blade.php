@extends('layouts.app')
@section('title', 'Tìm kiếm vé sunworld')
@section('styles')
    <link href="{{ asset_ver('css/styles-sunworld.css') }}" rel="stylesheet">
    <link href="{{ asset_ver('css/mobile-sunworld.css') }}" rel="stylesheet">
@endsection

@section('content')
    <div class="div-contener-sunworld">
        <div id="plane_template">
            <div class="container-airlinetickets">
                @include('components.search_component', [
                    'key' => 4,
                ])
            </div>
            <div class="container-sunworld">
                <div class="div-wrap-sunworld">
                    <div class="wrap-sunworld">
                        <div class="img-sunworld">
                            <a href="">
                                <img src="{{ asset('images/img-sunworld.webp') }}" alt="name">
                            </a>
                        </div>
                        <div class="name-sunworld">
                            <a href="">
                                Cáp Treo Đỉnh Vân Sơn Khứ Hồi Cáp Treo Đỉnh Vân Sơn Khứ Hồi
                            </a>
                        </div>
                        <div class="sold-sunworld">
                            Đã bán: 100 vé
                        </div>
                        <div class="price-sunworld">
                            <div class="promotional-original">
                                400,000đ
                            </div>
                            <div class="price-original">
                                600,000đ
                            </div>
                        </div>
                        <div class="button-book-sunworld">
                           <a href="">Đặt vé</a>
                        </div>
                    </div>
                    <div class="wrap-sunworld">
                        <div class="img-sunworld">
                            <a href="">
                                <img src="{{ asset('images/img-sunworld.webp') }}" alt="name">
                            </a>
                        </div>
                        <div class="name-sunworld">
                            <a href="">
                                Cáp Treo Đỉnh Vân Sơn Khứ Hồi
                            </a>
                        </div>
                        <div class="sold-sunworld">
                            Đã bán: 100 vé
                        </div>
                        <div class="price-sunworld">
                            <div class="promotional-original">
                                400,000đ
                            </div>
                            <div class="price-original">
                                600,000đ
                            </div>
                        </div>
                        <div class="button-book-sunworld">
                           <a href="">Đặt vé</a>
                        </div>
                    </div>
                    <div class="wrap-sunworld">
                        <div class="img-sunworld">
                            <a href="">
                                <img src="{{ asset('images/img-sunworld.webp') }}" alt="name">
                            </a>
                        </div>
                        <div class="name-sunworld">
                            <a href="">
                                Cáp Treo Đỉnh Vân Sơn Khứ Hồi Cáp Treo Đỉnh Vân Sơn Khứ Hồi
                            </a>
                        </div>
                        <div class="sold-sunworld">
                            Đã bán: 100 vé
                        </div>
                        <div class="price-sunworld">
                            <div class="promotional-original">
                                400,000đ
                            </div>
                            <div class="price-original">
                                600,000đ
                            </div>
                        </div>
                        <div class="button-book-sunworld">
                           <a href="">Đặt vé</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
