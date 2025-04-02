@extends('layouts.app')
@section('title', 'Tìm kiếm vé sunworld')
@section('styles')
    <link href="{{ asset_ver('css/styles-sunworld.css') }}" rel="stylesheet">
    <link href="{{ asset_ver('css/mobile-sunworld.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/air-datepicker@3.5.3/air-datepicker.min.css" rel="stylesheet">
    <link href="{{ asset('css/air-datepicker.css') }}" rel="stylesheet">
@endsection

@section('content')
    <div class="div-contener-sunworld">
        <div id="plane_template">
            <div class="container-airlinetickets">
                @include('components.search_component', [
                    'key' => 4,
                ])
            </div>

            <div>
                @if (!empty($order_detail))
                    <p>Order Detail: {{ print_r($order_detail) }}</p>
                @endif

                @if (!empty($order_code))
                    <p>Order Code: {{ $order_code }}</p>
                @endif
            </div>

        </div>
    </div>
@endsection

@push('page-scripts')
    <script src="https://cdn.jsdelivr.net/npm/air-datepicker@3.5.3/air-datepicker.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/moon-time@2.4.0/calculate.min.js"></script>
@endpush
