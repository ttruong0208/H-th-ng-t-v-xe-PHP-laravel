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

        </div>
    </div>
@endsection
