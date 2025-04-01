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
                        <div class="button-book-sunworld">
                            <a href="">Đặt vé</a>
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
