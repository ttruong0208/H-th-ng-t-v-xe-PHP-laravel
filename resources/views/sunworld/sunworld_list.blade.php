@extends('layouts.app')
@section('title', 'Danh sách vé sunworld')
@section('styles')
    <link href="{{ asset_ver('css/styles-sunworld.css') }}" rel="stylesheet">
    <link href="{{ asset_ver('css/mobile-sunworld.css') }}" rel="stylesheet">
@endsection

@section('content')
    <div class="container-sunworld">
        @if (!empty($product))
            <div class="div-wrap-sunworld">
                @foreach ($product as $item)
                    <div class="wrap-sunworld">
                        <div class="img-sunworld">
                            <a href="">
                                <img src="{{ asset('images/img-sunworld.webp') }}" alt="name">
                            </a>
                        </div>
                        <div class="name-sunworld">
                            <a href="">
                                {{ $item['name'] }}
                            </a>
                        </div>
                        <div class="sold-sunworld">
                            Đã bán: 100 vé
                        </div>
                        <div class="price-sunworld">
                            <div class="promotional-original">
                                {{ $item['unitPrice'] }}
                            </div>
                            <div class="price-original">
                                {{ $item['publicPrice'] }}
                            </div>
                        </div>

                        {{-- <div class="button-book-sunworld">
                            <a href="">Đặt vé</a>
                        </div> --}}

                        <div class="mt-3 button-book-sunworld">
                            <button type="button" data-bs-toggle="modal" data-bs-target="#bookingModal">
                                Đặt vé
                            </button>
                        </div>

                    </div>
                @endforeach
            </div>
        @else
        @endif
    </div>

    {{-- <div class="d-flex justify-content-center">
        <div class="bg-white px-3 py-4 shadow-lg rounded-4 text-white w-50" style="margin: mx-auto">
            <h2 class="fw-semibold display-6 text-dark text-center" style="margin-bottom: 15px">Đặt vé</h2>
            <div>
                <h2 class="fs-5 text-dark">Ngày mở bán</h2>
                <div class="d-flex gap-3 align-items-center">
                    <p class="text-white rounded-pill px-2 py-1 bg-warning">Ngày mai</p>
                    <p class="text-white rounded-pill px-2 py-1 bg-warning">Apr 2</p>
                    <p class="text-white rounded-pill px-2 py-1 bg-warning">Apr 3</p>
                </div>
            </div>

            <div>
                <h2 class="fs-5 text-dark">Đối tượng</h2>
                <div class="d-flex gap-3 align-items-center">
                    <p class="text-white rounded-pill px-2 py-1 bg-warning">Ngoại tỉnh</p>
                    <p class="text-white rounded-pill px-2 py-1 bg-warning">Miền Trung Tây Nguyên</p>
                </div>
            </div>

            <div>
                <h2 class="fs-5 text-dark">Thời gian</h2>
                <div class="d-flex gap-3 align-items-center">
                    <p class="text-white rounded-pill px-2 py-1 bg-warning">16:00-22:00</p>
                    <p class="text-white rounded-pill px-2 py-1 bg-warning">18:00-22:00</p>
                    <p class="text-white rounded-pill px-2 py-1 bg-warning">19:00-22:00</p>
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-between" style="margin-top: 12px">
                <div class="d-flex flex-column">
                    <h2 class="fs-5 text-dark">Người lớn</h2>
                    <p class="text-primary fs-5">140cm trở lên</p>
                </div>
                <div class="d-flex gap-3">
                    <div class="d-flex flex-column">
                        <p class="text-dark fs-5">970.000</p>
                        <p class="text-primary text-decoration-line-through fs-5">1.000.000</p>
                    </div>
                    <div class="d-flex gap-2 align-items-center">
                        <button class="btn btn-warning text-white rounded-circle">-</button>
                        <input type="text" class="form-control text-lg text-center" value="1" style="width: 50px;">
                        <button class="btn btn-warning text-white rounded-circle">+</button>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-column mt-3 text-dark">
                <p class="text-dark fs-5 fs-4">Tổng tiền:</p>
                <p class="display-7 fư-semibold fs-3">1.200.000</p>
            </div>

            <div class="mt-3 text-center">
                <button type="submit" class="btn btn-warning text-white rounded-pill px-3 py-2 w-50">
                    Đặt ngay
                </button>
            </div>
        </div>
    </div> --}}

    <!-- Modal -->
    <div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="bg-white px-3 py-5 shadow-lg rounded-xl text-white">
                        <h2 class="fw-semibold display-6 text-dark text-center">Đặt vé</h2>
                        <div>
                            <h2 class="fs-5 text-dark">Ngày mở bán</h2>
                            <div class="d-flex gap-3 align-items-center">
                                <p class="text-white rounded-pill px-2 py-1 bg-warning">Ngày mai</p>
                                <p class="text-white rounded-pill px-2 py-1 bg-warning">Apr 2</p>
                                <p class="text-white rounded-pill px-2 py-1 bg-warning">Apr 3</p>
                            </div>
                        </div>
                        <div>
                            <h2 class="fs-5 text-dark">Đối tượng</h2>
                            <div class="d-flex gap-3 align-items-center">
                                <p class="text-white rounded-pill px-2 py-1 bg-warning">Ngoại tỉnh</p>
                                <p class="text-white rounded-pill px-2 py-1 bg-warning">Miền Trung Tây Nguyên</p>
                            </div>
                        </div>
                        <div>
                            <h2 class="fs-5 text-dark">Thời gian</h2>
                            <div class="d-flex gap-3 align-items-center">
                                <p class="text-white rounded-pill px-2 py-1 bg-warning">16:00-22:00</p>
                                <p class="text-white rounded-pill px-2 py-1 bg-warning">18:00-22:00</p>
                                <p class="text-white rounded-pill px-2 py-1 bg-warning">19:00-22:00</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex flex-column gap-1">
                                <p class="fs-5 text-dark">Người lớn</p>
                                <p class="text-primary fs-5">140cm trở lên</p>
                            </div>
                            <div class="d-flex gap-3">
                                <div class="d-flex flex-column gap-1">
                                    <p class="text-dark fs-5">970.000</p>
                                    <p class="text-primary text-decoration-line-through fs-5">1.000.000</p>
                                </div>
                                <div class="d-flex gap-2 align-items-center">
                                    <button class="btn btn-warning text-white rounded-circle">-</button>
                                    <input type="text" class="form-control text-lg text-center" value="1" style="width: 50px;">
                                    <button class="btn btn-warning text-white rounded-circle">+</button>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex flex-column gap-2 mt-3">
                            <p class="text-dark fs-5">Tổng tiền:</p>
                            <p class="fs-3 fw-semibold text-dark">1.200.000</p>
                        </div>
                        <div class="mt-3 text-center">
                            <button type="submit" class="btn btn-warning text-white rounded-pill px-3 py-2 w-50">
                                Đặt ngay
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('page-scripts')
@endpush
