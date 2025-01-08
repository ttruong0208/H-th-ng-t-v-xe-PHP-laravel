@extends('layouts.app')

@section('title', 'FAQ - Hỏi đáp')

@section('styles')
    <style>
        .container-faq .slider-nav .slick-slide{
            border: 1px solid #f37539;
            text-align: center;
            cursor: pointer;
        }

        .container-faq .slider-nav .slick-slide{
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 160px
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
            color: #f37539 !important;
            font-size: 37px;
        }
        .slick-next::before{
            color: #f37539 !important;
            font-size: 37px;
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
              <!-- Gán data-type cho mỗi tab để phân biệt -->
              <div data-type="du-lich">
                  <div>
                      <i class="fa-solid fa-car"></i>
                      <p>DU LỊCH</p>
                  </div>
              </div>
              <div data-type="khach-san">
                  <div>
                      <i class="fa-solid fa-hotel"></i>
                      <p>KHÁCH SẠN</p>
                  </div>
              </div>
              <div data-type="ve-may-bay">
                  <div>
                      <i class="fa-solid fa-plane"></i>
                      <p>VÉ MÁY BAY</p>
                  </div>
              </div>
              <div data-type="ve-xe">
                  <div>
                      <i class="fa-solid fa-bus"></i>
                      <p>VÉ XE</p>
                  </div>
              </div>
              <div data-type="ve-tau">
                  <div>
                      <i class="fa-solid fa-ship"></i>
                      <p>VÉ TÀU</p>
                  </div>
              </div>
          </div>

          <!-- Slider For -->
          <div class="slider-for">
              <!-- Dưới đây vẫn là 5 slide như cũ, chỉ khác là ta sẽ
                  'load động' nội dung FAQ trong mỗi slide bằng AJAX -->
              <div>
                  <div class="faq-container" id="faq-du-lich">
                      <!-- Nội dung FAQ cho DU LỊCH sẽ được AJAX đổ vào -->
                  </div>
              </div>
              <div>
                  <div class="faq-container" id="faq-khach-san">
                      <!-- Nội dung FAQ cho KHÁCH SẠN sẽ được AJAX đổ vào -->
                  </div>
              </div>
              <div>
                  <div class="faq-container" id="faq-ve-may-bay">
                      <!-- Nội dung FAQ cho VÉ MÁY BAY sẽ được AJAX đổ vào -->
                  </div>
              </div>
              <div>
                  <div class="faq-container" id="faq-ve-xe">
                      <!-- Nội dung FAQ cho VÉ XE sẽ được AJAX đổ vào -->
                  </div>
              </div>
              <div>
                  <div class="faq-container" id="faq-ve-tau">
                      <!-- Nội dung FAQ cho VÉ TÀU sẽ được AJAX đổ vào -->
                  </div>
              </div>
          </div>
      </div>
    </div>
@endsection

@push('page-scripts')
    <script>
        $(document).ready(function() {
            // Khởi tạo slick
            $('.slider-for').slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                arrows: false,
                fade: true,
                asNavFor: '.slider-nav'
            });

            $('.slider-nav').slick({
                slidesToShow: 4,
                slidesToScroll: 1,
                asNavFor: '.slider-for',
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

            // Bắt sự kiện click trên slider-nav
            $('.slider-nav .slick-slide').on('click', function() {
                // Lấy data-type (du-lich, khach-san, ...)
                let faqType = $(this).data('type');
                // Xác định ID container
                let containerID = '#faq-' + faqType;

                // Gọi AJAX để lấy nội dung FAQ tương ứng
                $.ajax({
                    url: '/ajax-get-faq',  // Route để xử lý yêu cầu lấy nội dung
                    type: 'GET',
                    data: {
                        type: faqType
                    },
                    success: function(response) {
                        // Server trả về HTML, ta đổ vào container
                        $(containerID).html(response);
                        
                        // Sau khi đã đổ content xong, ta có thể kích hoạt script 
                        // để xử lý toggle hiển thị ẩn/hiện cho câu hỏi
                        initFaqToggle(containerID);
                    },
                    error: function() {
                        $(containerID).html('<p>Không thể tải dữ liệu FAQ.</p>');
                    }
                });
            });

            // Hàm init toggle cho FAQ
            function initFaqToggle(containerSelector) {
                // Trong container đó, tìm toàn bộ .faq-item
                let faqItems = document.querySelectorAll(containerSelector + ' .faq-item');
                faqItems.forEach(item => {
                    let question = item.querySelector('.faq-question');
                    let toggleBtn = item.querySelector('.toggle-button');
                    let answer   = item.querySelector('.faq-answer');

                    question.addEventListener('click', () => {
                        if (answer.style.display === 'block') {
                            answer.style.display = 'none';
                            toggleBtn.textContent = '+';
                        } else {
                            answer.style.display = 'block';
                            toggleBtn.textContent = '–';
                        }
                    });
                });
            }
        });
    </script>
@endpush
