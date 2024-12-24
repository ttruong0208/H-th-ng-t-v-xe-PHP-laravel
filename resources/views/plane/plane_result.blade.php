@extends('layouts.app')
@section('title', 'Kết quả tìm kiếm vé máy bay')
@section('styles')
    <link href="{{ asset('css/home-style.css') }}" rel="stylesheet">
@endsection
@section('content')
    <div id="plane_template">
        <div class="container-airlinetickets">
            <div class="back-home mb-2 ml-3">
                <a href="/"><i class="fa-solid fa-reply"></i>Quay về</a>
            </div>
            <div class="sbay-widget-search"></div>
        </div>
    </div>
@endsection
@push('page-scripts')
    <script type="text/javascript">
        var sbay_result_url = 'https://sbaygroup.com/route-search/may-bay?Request=';
        var sbay_domain_connect = window.location.hostname;
        (function() {
            var sbay_script_document = document.createElement("script");
            sbay_script_document.type = "text/javascript";
            sbay_script_document.async = true;
            sbay_script_document.src = "https://flight.sbaygroup.com/widget-search-flight.js";
            var s = document.getElementsByTagName("script")[0];
            s.parentNode.insertBefore(sbay_script_document, s);
        })();
    </script>
@endpush
