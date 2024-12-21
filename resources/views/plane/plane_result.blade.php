@extends('layouts.app')
@section('title', 'Kết quản tìm kiếm vé máy bay')
@section('styles')
    <link href="{{ asset('css/home-style.css') }}" rel="stylesheet">
@endsection
@section('content')
    <div id="plane_template">
        <div class="container-airlinetickets">
            <div class="sbay-widget-search"></div>
        </div>
    </div>
@endsection
@push('page-scripts')
@endpush
