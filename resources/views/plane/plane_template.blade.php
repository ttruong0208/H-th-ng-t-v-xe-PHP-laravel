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
                <div class="sbay-widget-search">
                    <div class="plane-preload">
                        <div class="spinner-border text-danger" role="status" style="width: 3rem; height: 3rem;">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('page-scripts')
    <script type="text/javascript">
        $(document).on({
            ajaxStart: function() {
                const button = $('.btn.btn-tim-ve');
                // Thay thế nội dung nút bằng spinner và Loading...
                button.html(`
            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
            <span class="visually-hidden">Loading...</span>
        `).addClass('disabled').css('pointer-events', 'none'); // Vô hiệu hóa nút
            },
            ajaxStop: function() {
                const button = $('.btn.btn-tim-ve');
                // Khôi phục nội dung ban đầu của nút
                button.html(`
            <i class="fa fa-search" aria-hidden="true"></i> TÌM CHUYẾN BAY
        `).removeClass('disabled').css('pointer-events', 'auto'); // Kích hoạt lại nút
            }
        });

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
    <script src="https://cdn.jsdelivr.net/npm/air-datepicker@3.5.3/air-datepicker.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/moon-time@2.4.0/calculate.min.js"></script>
    <script type="text/javascript">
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
