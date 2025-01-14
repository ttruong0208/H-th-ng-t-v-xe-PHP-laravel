@extends('layouts.app')

@section('title', 'FAQ - Hỏi đáp')

@section('styles')
    <style>
        .container-faq .slider-nav .slick-slide{
            border: 1px solid #f37539;
            text-align: center;
            cursor: pointer;
            border-radius: 4px;
        }

        .container-faq .slider-nav .slick-slide{
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 180px
        }

        /* Thêm khoảng cách ngang giữa các slide */
        .slick-slide {
            margin: 0 7px; /* Mỗi bên 7px => tổng 14px giữa 2 slide */
        }

        /* Offset margin cho khớp chiều rộng, tránh tràn hai đầu */
        .slick-list {
            margin: 0 -7px;
        }
        .slick-prev::before{
            color: #000 !important;
            font-size: 37px;
            position: relative;
            z-index: 9999;
        }
        .slick-next::before{
            color: #000 !important;
            font-size: 37px;
            position: relative;
            z-index: 9999;
        }

        .slider-nav i{
            font-size: 25px;
            margin-bottom: 10px;
            color: #f37539 !important;
        }

        .slider-nav p{
            font-weight: 600;
            margin-bottom: 0px
        }

        .slick-prev{
            left: -17px;
            z-index: 999;
        }

        .slick-next{
            right: -3px;
            z-index: 999;
        }

        .faq-item {
            background: #ffffff;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            overflow: hidden;
        }
        /* Phần câu hỏi */
        .faq-question {
            display: flex;
            align-items: center;
            cursor: pointer;
            padding: 15px;
            font-weight: 600;
            background-color: #f2f2f2;
            justify-content: space-between;
        }
        .faq-question:hover {
            background-color: #e7e7e7;
        }
        .toggle-button {
            display: inline-block;
            width: 20px;
            text-align: center;
            margin-right: 10px;
            font-size: 18px;
            color: #555;
        }
        .faq-answer {
            display: none;
            padding: 15px;
            line-height: 1.5;
            background: #ffffff;
            border-top: 1px solid #ddd;
        }
        .faq-answer p{
           margin-bottom: 0px !important;
        }
        .bg-faq{
          padding: 100px 5px;
        }
        #main-content{
          background-image: url(https://www.vietnamairlines.com/~/media/Images/VNANew/FareDeal/default-bg.jpg?mw=1300);
          background-size: cover;
          background-repeat: no-repeat;
          background-position: center bottom;
          background-attachment: fixed;
          background-color: #041116;
          min-height: 100% !important;
        }
        .div-wrap-faq{
            border: 1px solid #f37539;
            margin-bottom: 20px;
            border-radius: 4px;
            padding: 13px 13px 13px 50px;
        }
        .div-wrap-faq p{
            margin-bottom: 0px;
        }
        .div-wrap-faq a{
            color: #000;
            font-weight: 600;
            font-size: 16px
        }
        .card-body{
            border: 0px !important;
            padding: 0px;
            padding-top: 12px;
        }
        .card-body p{
            font-size: 14px
        }
        .icon-toggle{
            font-size: 22px;
            line-height: 20px;
        }

        .slick-slide img{
            display: inline !important;
        }

        .div-wrap-faq{
            position: relative;
        }

        .stt-faq{
            position: absolute;
            top: 0px;
            left: 12px;
            background: #f37539;
            color: #fff;
            border-radius: 0px 0px 7px 7px;
            padding: 3px 5px;
            
        }
        .slick-slide.slick-current{
            background: #f37539;
            color: #fff
        }
    </style>
@endsection

@section('content')
    <div class="bg-faq">
      <div class="container-faq">
          <div class="title-faq">
              Câu Hỏi Thường Gặp
          </div>
          <p class="slogan-faq">Thương hiệu của bạn mang lại lợi ích gì cho khách hàng?</p>

          <!-- Slider Nav -->
          <div class="slider-nav">
            @forEach($categories as $category)
              <div data-type="{{ $category->id }}">
                  <div>
                      <img src="{{ asset('storage/images/icon_qas/' . $category->icon_url) }}" alt="" width="50px">
                      <p>{{ $category->name }}</p>
                  </div>
              </div>
            @endforeach
          </div>

          <!-- Slider For -->
          <div class="slider-for">

          </div>
      </div>
    </div>
@endsection

@push('page-scripts')
    <script>
        $(document).ready(function() {
            $('.slider-nav').slick({
                slidesToShow: 4,
                slidesToScroll: 1,
                dots: true,
                centerMode: false,
                focusOnSelect: true,
                responsive: [
                    {
                        breakpoint: 1000,
                        settings: {
                            slidesToShow: 3,
                            slidesToScroll: 1
                        }
                    },
                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 1
                        }
                    }
                ]
            });

            // Get type from URL on first load
            let urlType = new URLSearchParams(window.location.search).get('type');
            
            // kiểm tra xem có type trong URL không
            if (!urlType) {
                // Find and click slide with matching type
                // $(`.slider-nav .slick-slide[data-type="${urlType}"]`).trigger('click');
                let defaultUrl = $('.slider-nav .slick-slide:first').data('type');
                let newUrl = window.location.pathname + '?type=' + defaultUrl;
                window.history.pushState({ path: newUrl }, '', newUrl);
                getDataFAQ();                
            } else {
                // Default: click first slide
                // Gọi hàm getDataFAQ() khi trang được load            
                getDataFAQ();
            }

            // Bắt sự kiện click trên slider-nav
            $(document).on('click', '.slider-nav .slick-slide', function() {
                // Lấy type từ data-type của slide
                let faqType = $(this).data('type');
                // Thêm type vào URL
                let newUrl = window.location.pathname + '?type=' + faqType;
                // Thay đổi URL trên trình duyệt
                window.history.pushState({ path: newUrl }, '', newUrl);
                // Gọi hàm để lấy dữ liệu FAQ
                getDataFAQ();
            });
            
        });

        // Hàm lấy dữ liệu FAQ từ server
        function getDataFAQ () {
            // Lấy type từ URL
            let faqType = new URLSearchParams(window.location.search).get('type');
            // Xác định ID container
            let containerQuestion = $(".slider-for");

            // Gọi AJAX để lấy nội dung FAQ tương ứng
            $.ajax({
                url: '/ajax-get-faq',  // Route để xử lý yêu cầu lấy nội dung
                type: 'GET',
                data: {
                    category_id: faqType
                },
                success: function(response) {
                    // Server trả về HTML, ta đổ vào container
                    let htmlData = "";
                    if (response.length === 0) {
                        htmlData = '<p>Không có câu hỏi nào.</p>';
                    }
                    response.map(function (val, index) {
                        // Chuyển số (index + 1) thành chuỗi, sau đó padStart(2, '0') để bổ sung '0' nếu chưa đủ 2 ký tự
                        const stt = String(index + 1).padStart(2, '0'); 

                        htmlData += `
                            <div class="div-wrap-faq">
                                <p class="stt-faq">${stt}</p>
                                <p>
                                    <a class="toggle-btn collapsed" 
                                    data-bs-toggle="collapse" 
                                    href="#collapse-${val.id}" 
                                    role="button" 
                                    aria-expanded="false" 
                                    aria-controls="collapse-${val.id}">
                                    
                                    <!-- Hiển thị số thứ tự + tên câu hỏi với định dạng 01, 02, 03, ... -->
                                    ${val.question}
                                    <span class="icon-toggle float-end">+</span>
                                    </a>
                                    
                                    <div class="collapse" id="collapse-${val.id}">
                                        <div class="card card-body">
                                            ${val.answer}
                                        </div>
                                    </div>
                                </p>
                            </div>
                        `;
                    });
                    containerQuestion.html(htmlData);
                },
                error: function() {
                    containerQuestion.html('<p>Không thể tải dữ liệu FAQ.</p>');
                }
            });
        }
        
        // Lắng nghe sự kiện trên document cho tất cả .collapse
        $(document).on('show.bs.collapse', '.collapse', function () {
            // this chính là <div class="collapse" id="collapse-...">
            // Từ đó ta tìm ra thẻ <a> bên trên (toggle-btn)
            let $toggleBtn = $(`a[href="#${this.id}"]`);
            $toggleBtn.removeClass('collapsed'); // Bootstrap sẽ tự remove, ta chỉ chắc chắn
            $toggleBtn.find('.icon-toggle').text('-'); // Đổi dấu cộng thành trừ
        });

        $(document).on('hide.bs.collapse', '.collapse', function () {
            let $toggleBtn = $(`a[href="#${this.id}"]`);
            $toggleBtn.addClass('collapsed'); // Bootstrap sẽ tự add, ta chỉ chắc chắn
            $toggleBtn.find('.icon-toggle').text('+'); // Đổi dấu trừ thành cộng
        });
    </script>
@endpush
