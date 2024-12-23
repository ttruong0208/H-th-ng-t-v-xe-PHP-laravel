@extends('layouts.app')

@section('title', 'Trang chủ')
@section('styles')
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="https://cdn.jsdelivr.net/npm/air-datepicker@3.5.3/air-datepicker.min.css" rel="stylesheet">
    <link href="{{ asset('css/air-datepicker.css') }}" rel="stylesheet">
    <link href="{{ asset('css/home-style.css') }}?v=1.0.1" rel="stylesheet">
@endsection

@section('content')
    <!-- slide -->
    <div class="total-slide position-relative">
        <div class="container-airlinetickets position-absolute top-50 start-50 translate-middle shadow">
            @include('components.search_component', [
                'params' => [],
                'key' => 2,
            ])
            <div class="wrap-filter my-top1">
                <div class="sbay-widget-search"></div>
            </div>
        </div>
        <div class="img-slide">
            <img alt="slide" src="{{ asset('storage/images/banner/' . optional($banner_current)->slide_path) }}">
        </div>
        <div class="wrap-criteria">
            <div class="criteria-slide">
                <img alt="criteria" src="{{ asset('images/criteria1.svg') }}">
                <p>Chắc chắn có chỗ</p>
            </div>
            <div class="criteria-slide">
                <img alt="criteria" src="{{ asset('images/criteria2.svg') }}">
                <p>Hỗ Trợ 24/7</p>
            </div>
            <div class="criteria-slide">
                <img alt="criteria" src="{{ asset('images/criteria3.svg') }}">
                <p>Nhiều ưu đãi</p>
            </div>
            <div class="criteria-slide">
                <img alt="criteria" src="{{ asset('images/criteria4.svg') }}">
                <p>Thanh toán đa dạng</p>
            </div>
        </div>
    </div>
    <div class="formCard">
        @if (isset($allPosts) && $allPosts->count())
            @php
                $groupedPosts = $allPosts->groupBy('type');
            @endphp

            @foreach ($groupedPosts as $type => $posts)
                <div class="nigt">
                    <div class="text-card blogs">
                        <p class="card-type popular-route-label">{{ $typeMapping[$type] ?? ucfirst($type) }}</p>
                    </div>
                    <div class="blogs">
                        <div class="scroll-container popular">
                            <div class="container item-card-list">
                                @foreach ($posts as $post)
                                    @if ($post->status !== 'archived')
                                        <div class="card-wrapper">
                                            <a href="{{ route('blog.content', ['slug' => \Illuminate\Support\Str::slug($post->title, '-')]) }}">
                                                <div class="card card-item listben">
                                                    <img alt="{{ $post->title }}" class="card-image" src="{{ Storage::url($post->picture) }}">
                                                    <div class="card-content">
                                                        <div class="text-nvc">
                                                            <h4 class="card-title">{{ $post->title }}</h4>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="w-100 p-2 d-flex justify-content-center align-items-center">
                <p>Chưa có bài viết nào. Liên hệ Admin để thêm bài viết.</p>
            </div>
        @endif
    </div>
    @if (isset($listProduct))
        <div class="container">
            <div class="block-recommend">
                <div class="title-recommend">
                    Sản phẩm đề xuất
                </div>
                <div class="block-items">
                    <div class="card-items">
                        @for ($i = 1; $i < 11; $i++)
                            <div class="card-item">
                                <img alt="" src="https://picsum.photos/{{ $i }}00" srcset="">
                                <div class="card-info">
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Blanditiis at minus delectus velit iste magni, possimus autem ipsa error non porro ex id
                                        necessitatibus eum voluptatem soluta doloribus corporis maiores?</p>
                                    <div class="price"><small>₫</small>{{ $i }}00.000</div>
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
    @endif
    </div>
    @include('components._modal_warning')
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
    <script src="https://cdn.jsdelivr.net/npm/air-datepicker@3.5.3/air-datepicker.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/moon-time@2.4.0/calculate.min.js"></script>
    <script>
        // data load search component
        // #bus
        const busCities = @json($list_areas ?? []);
        const dateTo = @json($params->dateTo ?? '');
        const dateFrom = @json($params->dateFrom ?? '');
        // #train
        const trainStations = @json($list_areas_train ?? []);
        const dateToTrain = @json($params->dateToTrain ?? '');
        const dateFromTrain = @json($params->dateFromTrain ?? '');
    </script>
    <script src="{{ asset('js/search_component.js') }}"></script>
    <script>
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
@endpush
