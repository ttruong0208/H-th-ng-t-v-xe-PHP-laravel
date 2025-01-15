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
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            line-height: 22px;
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
        <div class="d-flex justify-content-center align-items-center">
            <input type="text" name="search_input" id="search_input" class="form-control me-2" placeholder="Tìm kiếm câu hỏi">
            <button class="btn btn-warning text-nowrap" id="btn_search_question">Tìm kiếm</button>
        </div>
          <div class="title-faq">
              Câu Hỏi Thường Gặp
          </div>
          <p class="slogan-faq">Thương hiệu của bạn mang lại lợi ích gì cho khách hàng?</p>

          <!-- Slider Nav -->
          <div class="slider-nav">
            @forEach($categories as $category)
              <div data-c="{{ slugify($category->name) }}">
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
            let urlType = new URLSearchParams(window.location.search).get('c');
            
            // kiểm tra xem có type trong URL không
            if (!urlType) {
                // Find and click slide with matching type
                let defaultUrl = $('.slider-nav .slick-slide.slick-active').data('c');
                let newUrl = window.location.pathname + '?c=' + defaultUrl;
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
                let faqType = $(this).data('c');
                // Thêm type vào URL
                let newUrl = window.location.pathname + '?c=' + faqType;
                // Thay đổi URL trên trình duyệt
                window.history.pushState({ path: newUrl }, '', newUrl);
                // Gọi hàm để lấy dữ liệu FAQ
                getDataFAQ();
            });
            
        });

        // Hàm lấy dữ liệu FAQ từ server
        function getDataFAQ () {
            // Lấy cat từ URL
            let slug = new URLSearchParams(window.location.search).get('c');
            // Xác định ID container
            let containerQuestion = $(".slider-for");

            // Gọi AJAX để lấy nội dung FAQ tương ứng
            $.ajax({
                url: '/ajax-get-faq',  // Route để xử lý yêu cầu lấy nội dung
                type: 'GET',
                data: {
                    slug: slug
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
                                    aria-controls="collapse-${val.id}"
                                    data-slug="${ convertToSlug(val.question) }"
                                    >
                                    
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
            })
            .done(function() {
                // Khi AJAX hoàn tất, chuyển đến câu hỏi được chọn
                const url = new URL(window.location.href);
                const paramA = url.searchParams.get('a'); // Lấy giá trị của tham số 'a'

                if (paramA) {
                    // Tìm tất cả các thẻ <a> có data-slug trùng với giá trị 'a'
                    const $matchingLink = $(`a[data-slug="${paramA}"]`);

                    // Nếu tìm thấy, thêm class 'show' và x
                    if ($matchingLink.length) {
                        const targetId = $matchingLink.attr('href'); // Lấy href để tìm <div class="collapse">
                        $matchingLink.removeClass('collapsed'); // Xóa class 'collapsed' nếu có
                        $(targetId).addClass('show'); // Mở collapse
                        // Đổi dấu + thành -
                        $matchingLink.find('.icon-toggle').text('-');
                        
                        // Cuộn tới câu hỏi được chọn
                        $('html, body').animate({
                            scrollTop: $matchingLink.offset().top - 100
                        }, 500);
                    }
                }
            });
        }

        // Hàm chuyển chuỗi thành slug
        function convertToSlug(string) {
            // Bảng thay thế ký tự có dấu tiếng Việt
            const map = {
                'à': 'a', 'á': 'a', 'ạ': 'a', 'ả': 'a', 'ã': 'a',
                'â': 'a', 'ầ': 'a', 'ấ': 'a', 'ậ': 'a', 'ẩ': 'a', 'ẫ': 'a',
                'ă': 'a', 'ằ': 'a', 'ắ': 'a', 'ặ': 'a', 'ẳ': 'a', 'ẵ': 'a',
                'è': 'e', 'é': 'e', 'ẹ': 'e', 'ẻ': 'e', 'ẽ': 'e',
                'ê': 'e', 'ề': 'e', 'ế': 'e', 'ệ': 'e', 'ể': 'e', 'ễ': 'e',
                'ì': 'i', 'í': 'i', 'ị': 'i', 'ỉ': 'i', 'ĩ': 'i',
                'ò': 'o', 'ó': 'o', 'ọ': 'o', 'ỏ': 'o', 'õ': 'o',
                'ô': 'o', 'ồ': 'o', 'ố': 'o', 'ộ': 'o', 'ổ': 'o', 'ỗ': 'o',
                'ơ': 'o', 'ờ': 'o', 'ớ': 'o', 'ợ': 'o', 'ở': 'o', 'ỡ': 'o',
                'ù': 'u', 'ú': 'u', 'ụ': 'u', 'ủ': 'u', 'ũ': 'u',
                'ư': 'u', 'ừ': 'u', 'ứ': 'u', 'ự': 'u', 'ử': 'u', 'ữ': 'u',
                'ỳ': 'y', 'ý': 'y', 'ỵ': 'y', 'ỷ': 'y', 'ỹ': 'y',
                'đ': 'd',
                'À': 'A', 'Á': 'A', 'Ạ': 'A', 'Ả': 'A', 'Ã': 'A',
                'Â': 'A', 'Ầ': 'A', 'Ấ': 'A', 'Ậ': 'A', 'Ẩ': 'A', 'Ẫ': 'A',
                'Ă': 'A', 'Ằ': 'A', 'Ắ': 'A', 'Ặ': 'A', 'Ẳ': 'A', 'Ẵ': 'A',
                'È': 'E', 'É': 'E', 'Ẹ': 'E', 'Ẻ': 'E', 'Ẽ': 'E',
                'Ê': 'E', 'Ề': 'E', 'Ế': 'E', 'Ệ': 'E', 'Ể': 'E', 'Ễ': 'E',
                'Ì': 'I', 'Í': 'I', 'Ị': 'I', 'Ỉ': 'I', 'Ĩ': 'I',
                'Ò': 'O', 'Ó': 'O', 'Ọ': 'O', 'Ỏ': 'O', 'Õ': 'O',
                'Ô': 'O', 'Ồ': 'O', 'Ố': 'O', 'Ộ': 'O', 'Ổ': 'O', 'Ỗ': 'O',
                'Ơ': 'O', 'Ờ': 'O', 'Ớ': 'O', 'Ợ': 'O', 'Ở': 'O', 'Ỡ': 'O',
                'Ù': 'U', 'Ú': 'U', 'Ụ': 'U', 'Ủ': 'U', 'Ũ': 'U',
                'Ư': 'U', 'Ừ': 'U', 'Ứ': 'U', 'Ự': 'U', 'Ử': 'U', 'Ữ': 'U',
                'Ỳ': 'Y', 'Ý': 'Y', 'Ỵ': 'Y', 'Ỷ': 'Y', 'Ỹ': 'Y',
                'Đ': 'D'
            };

            // Thay thế ký tự có dấu thành không dấu
            slug = string.replace(/[^\u0000-\u007E]/g, function (char) {
                return map[char] || char;
            });

            // Chuyển sang chữ thường
            slug = slug.toLowerCase();

            // Thay thế các ký tự đặc biệt và khoảng trắng
            slug = slug.replace(/[^a-z0-9\s-]/g, ''); // Chỉ giữ chữ, số, khoảng trắng và dấu gạch ngang
            slug = slug.replace(/\s+/g, '-'); // Thay khoảng trắng bằng dấu gạch ngang
            slug = slug.replace(/-+/g, '-'); // Xóa dấu gạch ngang thừa

            // Xóa dấu gạch ngang ở đầu hoặc cuối chuỗi
            slug = slug.replace(/^-+|-+$/g, '');

            return slug;
        }

        function updateParam(key, value) {
            // Lấy URL hiện tại
            const url = new URL(window.location.href);

            // Cập nhật hoặc thêm tham số
            url.searchParams.set(key, value);

            // Cập nhật URL trên thanh địa chỉ mà không tải lại trang
            window.history.replaceState({}, '', url);
        }
        
        // Lắng nghe sự kiện trên document cho tất cả .collapse
        $(document).on('show.bs.collapse', '.collapse', function () {
            // this chính là <div class="collapse" id="collapse-...">
            // Từ đó ta tìm ra thẻ <a> bên trên (toggle-btn)
            let $toggleBtn = $(`a[href="#${this.id}"]`);
            $toggleBtn.removeClass('collapsed'); // Bootstrap sẽ tự remove, ta chỉ chắc chắn
            $toggleBtn.find('.icon-toggle').text('-'); // Đổi dấu cộng thành trừ

            let slug = $toggleBtn.data('slug');
            updateParam('a', slug);
        });

        $(document).on('hide.bs.collapse', '.collapse', function () {
            let $toggleBtn = $(`a[href="#${this.id}"]`);
            $toggleBtn.addClass('collapsed'); // Bootstrap sẽ tự add, ta chỉ chắc chắn
            $toggleBtn.find('.icon-toggle').text('+'); // Đổi dấu trừ thành cộng
        });

        $(document).ready(function() {            
            $('#btn_search_question').on('click', function() {
                let query = $('#search_input').val();
                if (query === '') {
                    toastr.warning('Vui lòng nhập từ khóa tìm kiếm');
                    return;                    
                }
                $.ajax({
                    url: '/search-faq',
                    method: 'GET',
                    data: { query: query },
                    success: function(response) {
                        let html = '';
                        if(response.length > 0) {
                            response.map(function (val, index) {
                                // Chuyển số (index + 1) thành chuỗi, sau đó padStart(2, '0') để bổ sung '0' nếu chưa đủ 2 ký tự
                                const stt = String(index + 1).padStart(2, '0'); 

                                html += `
                                    <div class="div-wrap-faq">
                                        <p class="stt-faq">${stt}</p>
                                        <p>
                                            <a class="toggle-btn collapsed" 
                                                data-bs-toggle="collapse" 
                                                href="#collapse-${val.id}" 
                                                role="button" 
                                                aria-expanded="false" 
                                                aria-controls="collapse-${val.id}"
                                                data-slug="${ convertToSlug(val.question) }"
                                            >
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
                        } else {
                            html = '<div class="no-results">Không tìm thấy kết quả</div>';
                        }
                        $('.slider-for').html(html);
                    }
                });
            });
        });
    </script>
@endpush
