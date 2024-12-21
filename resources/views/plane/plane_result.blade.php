@extends('layouts.app')
@section('title', 'Tìm kiếm vé máy bay')
@section('styles')
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="https://cdn.jsdelivr.net/npm/air-datepicker@3.5.3/air-datepicker.min.css" rel="stylesheet">
    <link href="{{ asset('css/air-datepicker.css') }}" rel="stylesheet">
    <link href="{{ asset('css/home-style.css') }}" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
@endsection
@section('content')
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
    <div id="plane_template">
        <div class="container-airlinetickets">
            <div class="sbay-widget-search"></div>
        </div>
    </div>

@endsection
@push('page-scripts')
    <script src="https://cdn.jsdelivr.net/npm/air-datepicker@3.5.3/air-datepicker.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/moon-time@2.4.0/calculate.min.js"></script>
@endpush
