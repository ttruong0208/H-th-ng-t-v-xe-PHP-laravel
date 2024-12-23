@extends('layouts.app')
@section('title', 'Tìm kiếm vé máy bay')
@section('styles')
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="https://cdn.jsdelivr.net/npm/air-datepicker@3.5.3/air-datepicker.min.css" rel="stylesheet">
    <link href="{{ asset('css/air-datepicker.css') }}" rel="stylesheet">
    <link href="{{ asset('css/home-style.css') }}" rel="stylesheet">
@endsection
@section('content')
    <div class="bg-planewidget">
        <img alt="slide" src="/images/bg.png">
        <div id="plane_template">
            <div class="container-airlinetickets">
                @include('components.search_component', [
                    'params' => $params,
                    'key' => 2,
                ])
            </div>
            <div class="wrap-filter my-top1">
                <div class="sbay-widget-search"></div>
                <?php

                ?>
            </div>
        </div>
    </div>
@endsection
@push('page-scripts')
    <script src="https://cdn.jsdelivr.net/npm/air-datepicker@3.5.3/air-datepicker.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/moon-time@2.4.0/calculate.min.js"></script>
    <script>
        // URL của proxy Laravel
        var sbay_result_url = 'https://sbaygroup.com/planeWidget.php?Request=';
        // var sbay_result_url = '/proxy-url?url=' + encodeURIComponent('https://demo.sanwp.com/wpdemo/wltg/flight/?Request=');
        var sbay_domain_connect = window.location.hostname;

        // Tải script thông qua proxy Laravel
        (function() {
            var sbay_script_document = document.createElement("script");
            sbay_script_document.type = "text/javascript";
            sbay_script_document.async = true;
            sbay_script_document.src = "/proxy-script"; // Laravel proxy
            var s = document.getElementsByTagName("script")[0];
            s.parentNode.insertBefore(sbay_script_document, s);
        })();
    </script>

    <script type="text/javascript">
        // var sbay_result_url = 'https://demo.sanwp.com/wpdemo/wltg/flight/?Request=';
        // var sbay_domain_connect = window.location.hostname;//'bun1.sbay.com.vn';
        // (function () {
        //     var sbay_script_document = document.createElement("script");
        //     sbay_script_document.type = "text/javascript"; sbay_script_document.async = true;
        //     sbay_script_document.src =  "https://flight.sbaygroup.com/widget-search-flight.js";
        //     var s = document.getElementsByTagName("script")[0];
        //     s.parentNode.insertBefore(sbay_script_document, s);
        // })();

        // data load search component
        // #bus
        const busCities = @json($list_areas ?? []);
        const dateTo = @json($params->dateTo ?? '');
        const dateFrom = @json($params->dateFrom ?? '');
        // #train
        const trainStations = @json($list_areas_train ?? []);
        const dateToTrain = @json($params->dateToTrain ?? '');
        const dateFromTrain = @json($params->dateFromTrain ?? '');

        document.addEventListener("DOMContentLoaded", function() {
            const cards = document.querySelectorAll('.listben');
            let maxHeight = 0;
            cards.forEach(card => {
                card.style.height = 'auto';
                if (card.offsetHeight > maxHeight) {
                    maxHeight = card.offsetHeight;
                }
            });
            const maxCardHeight = 220;
            cards.forEach(card => {
                card.style.height = Math.min(maxHeight, maxCardHeight) + 'px';
            });
        });
    </script>
    <script src="{{ asset('js/search_component.js') }}"></script>
@endpush
