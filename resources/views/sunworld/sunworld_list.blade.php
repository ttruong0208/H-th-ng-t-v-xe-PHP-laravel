@extends('layouts.app')
@section('title', 'Danh sách vé sunworld')
@section('styles')
    <link href="{{ asset_ver('css/styles-sunworld.css') }}" rel="stylesheet">
    <link href="{{ asset_ver('css/mobile-sunworld.css') }}" rel="stylesheet">
@endsection

@section('content')

    {{-- Test xem adult child đã được lưu hay chưa ? --}}
    @if (session('adult') && session('child'))
        <p>Adult quantity: {{ session('adult') }}</p>
        <p>Child quantity: {{ session('child') }}</p>
    @else
        <p>No quanity of adult or child in session !</p>
    @endif

    {{-- Gọi performance Result --}}
    @if (!empty($performanceResult))
        <pre>{{ json_encode($performanceResult, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
    @else
        <p>Hãy chọn ngày khác hoặc địa điểm khác</p>
    @endif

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
                                {{ formatCurrency($item['unitPrice']) }}
                            </div>
                            {{-- Xử lý ẩn public Price nếu nó bằng 0 --}}
                            @if ($item['publicPrice'] === 0)
                                <div class="price-original" style="display: none">
                                    {{ $item['publicPrice'] }}
                                </div>
                            @else
                                <div class="price-original">
                                    {{ formatCurrency($item['publicPrice']) }}
                                </div>
                            @endif
                        </div>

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

@endsection

@push('page-scripts')
@endpush
