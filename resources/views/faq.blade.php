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
            margin: 0 7px; /* Mỗi bên 5px => tổng 10px giữa 2 slide */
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
    </style>
@endsection
@section('content')
    <div class="container-faq">
        <div class="title-faq">
            Bạn Hỏi Chúng Tôi Trả Lời
        </div>
        <p class="slogan-faq">Thương hiệu của bạn mang lại lợi ích gì cho khách hàng?</p>
        <div class="slider-nav">
            <div>
                <div>
                    <i class="fa-solid fa-car"></i>
                    <p>DU LỊCH </p>
                </div>
            </div>
            <div>
                <div>
                    <i class="fa-solid fa-hotel"></i>
                    <p>KHÁCH SẠN </p>
                    </div>
            </div>
            <div>
                <div>
                    <i class="fa-solid fa-plane"></i>
                    <p>VÉ MÁY BAY</p>
                </div>
            </div>
            <div>
                <div>
                    <i class="fa-solid fa-bus"></i>
                    <p>VÉ XE</p>
                </div>
            </div>
            <div>
                <div>
                    <i class="fa-solid fa-ship"></i>
                    <p>VÉ TÀU</p>
                </div>
            </div>
        </div>

        <div class="slider-for">
            <div>
                <div class="faq-container">
                    <!-- Câu hỏi 1 -->
                    <div class="faq-item">
                      <div class="faq-question">
                        <span class="question-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
                            Sed et sapien vel ligula ornare tempor ?</span>
                        <span class="toggle-button">+</span>
                      </div>
                      <div class="faq-answer">
                        <p>
                          Nội dung trả lời số 1: Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
                          Sed et sapien vel ligula ornare tempor.
                        </p>
                      </div>
                    </div>
                    <!-- Câu hỏi 2 -->
                    <div class="faq-item">
                      <div class="faq-question">
                        <span class="question-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
                            Sed et sapien vel ligula ornare tempor ?</span>
                        <span class="toggle-button">+</span>
                      </div>
                      <div class="faq-answer">
                        <p>
                          Nội dung trả lời số 2: Proin semper, nisl in laoreet vestibulum, metus felis bibendum neque, 
                          quis ullamcorper nisi tellus eu lorem.
                        </p>
                      </div>
                    </div>
                    <!-- Câu hỏi 3 -->
                    <div class="faq-item">
                      <div class="faq-question">
                        <span class="question-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
                            Sed et sapien vel ligula ornare tempor ?</span>
                        <span class="toggle-button">+</span>
                      </div>
                      <div class="faq-answer">
                        <p>
                          Nội dung trả lời số 3: Suspendisse potenti. Donec ullamcorper at lorem a convallis. 
                          Fusce iaculis dictum leo.
                        </p>
                      </div>
                    </div>
                     <!-- Câu hỏi 4 -->
                    <div class="faq-item">
                        <div class="faq-question">
                          <span class="question-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
                              Sed et sapien vel ligula ornare tempor ?</span>
                          <span class="toggle-button">+</span>
                        </div>
                        <div class="faq-answer">
                          <p>
                            Nội dung trả lời số 4: Suspendisse potenti. Donec ullamcorper at lorem a convallis. 
                            Fusce iaculis dictum leo.
                          </p>
                        </div>
                    </div>
                </div>
            </div>
            <div>
                <div class="faq-container">
                    <!-- Câu hỏi 1 -->
                    <div class="faq-item">
                      <div class="faq-question">
                        <span class="question-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
                            Sed et sapien vel ligula ornare tempor ?</span>
                        <span class="toggle-button">+</span>
                      </div>
                      <div class="faq-answer">
                        <p>
                          Nội dung trả lời số 1: Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
                          Sed et sapien vel ligula ornare tempor.
                        </p>
                      </div>
                    </div>
                
                    <!-- Câu hỏi 2 -->
                    <div class="faq-item">
                      <div class="faq-question">
                        <span class="question-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
                            Sed et sapien vel ligula ornare tempor ?</span>
                        <span class="toggle-button">+</span>
                      </div>
                      <div class="faq-answer">
                        <p>
                          Nội dung trả lời số 2: Proin semper, nisl in laoreet vestibulum, metus felis bibendum neque, 
                          quis ullamcorper nisi tellus eu lorem.
                        </p>
                      </div>
                    </div>
                
                    <!-- Câu hỏi 3 -->
                    <div class="faq-item">
                      <div class="faq-question">
                        <span class="question-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
                            Sed et sapien vel ligula ornare tempor ?</span>
                        <span class="toggle-button">+</span>
                      </div>
                      <div class="faq-answer">
                        <p>
                          Nội dung trả lời số 3: Suspendisse potenti. Donec ullamcorper at lorem a convallis. 
                          Fusce iaculis dictum leo.
                        </p>
                      </div>
                    </div>
                </div>
            </div>
            <div>
                <div class="faq-container">
                    <!-- Câu hỏi 1 -->
                    <div class="faq-item">
                      <div class="faq-question">
                        <span class="question-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
                            Sed et sapien vel ligula ornare tempor ?</span>
                        <span class="toggle-button">+</span>
                      </div>
                      <div class="faq-answer">
                        <p>
                          Nội dung trả lời số 1: Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
                          Sed et sapien vel ligula ornare tempor.
                        </p>
                      </div>
                    </div>
                
                    <!-- Câu hỏi 2 -->
                    <div class="faq-item">
                      <div class="faq-question">
                        <span class="question-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
                            Sed et sapien vel ligula ornare tempor ?</span>
                        <span class="toggle-button">+</span>
                      </div>
                      <div class="faq-answer">
                        <p>
                          Nội dung trả lời số 2: Proin semper, nisl in laoreet vestibulum, metus felis bibendum neque, 
                          quis ullamcorper nisi tellus eu lorem.
                        </p>
                      </div>
                    </div>
                
                    <!-- Câu hỏi 3 -->
                    <div class="faq-item">
                      <div class="faq-question">
                        <span class="question-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
                            Sed et sapien vel ligula ornare tempor ?</span>
                        <span class="toggle-button">+</span>
                      </div>
                      <div class="faq-answer">
                        <p>
                          Nội dung trả lời số 3: Suspendisse potenti. Donec ullamcorper at lorem a convallis. 
                          Fusce iaculis dictum leo.
                        </p>
                      </div>
                    </div>
                </div>
            </div>
            <div>
                <div class="faq-container">
                    <!-- Câu hỏi 1 -->
                    <div class="faq-item">
                      <div class="faq-question">
                        <span class="question-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
                            Sed et sapien vel ligula ornare tempor ?</span>
                        <span class="toggle-button">+</span>
                      </div>
                      <div class="faq-answer">
                        <p>
                          Nội dung trả lời số 1: Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
                          Sed et sapien vel ligula ornare tempor.
                        </p>
                      </div>
                    </div>
                
                    <!-- Câu hỏi 2 -->
                    <div class="faq-item">
                      <div class="faq-question">
                        <span class="question-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
                            Sed et sapien vel ligula ornare tempor ?</span>
                        <span class="toggle-button">+</span>
                      </div>
                      <div class="faq-answer">
                        <p>
                          Nội dung trả lời số 2: Proin semper, nisl in laoreet vestibulum, metus felis bibendum neque, 
                          quis ullamcorper nisi tellus eu lorem.
                        </p>
                      </div>
                    </div>
                
                    <!-- Câu hỏi 3 -->
                    <div class="faq-item">
                      <div class="faq-question">
                        <span class="question-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
                            Sed et sapien vel ligula ornare tempor ?</span>
                        <span class="toggle-button">+</span>
                      </div>
                      <div class="faq-answer">
                        <p>
                          Nội dung trả lời số 3: Suspendisse potenti. Donec ullamcorper at lorem a convallis. 
                          Fusce iaculis dictum leo.
                        </p>
                      </div>
                    </div>
                </div>
            </div>
            <div>
                <div class="faq-container">
                    <!-- Câu hỏi 1 -->
                    <div class="faq-item">
                      <div class="faq-question">
                        <span class="question-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
                            Sed et sapien vel ligula ornare tempor ?</span>
                        <span class="toggle-button">+</span>
                      </div>
                      <div class="faq-answer">
                        <p>
                          Nội dung trả lời số 1: Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
                          Sed et sapien vel ligula ornare tempor.
                        </p>
                      </div>
                    </div>
                
                    <!-- Câu hỏi 2 -->
                    <div class="faq-item">
                      <div class="faq-question">
                        <span class="question-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
                            Sed et sapien vel ligula ornare tempor ?</span>
                        <span class="toggle-button">+</span>
                      </div>
                      <div class="faq-answer">
                        <p>
                          Nội dung trả lời số 2: Proin semper, nisl in laoreet vestibulum, metus felis bibendum neque, 
                          quis ullamcorper nisi tellus eu lorem.
                        </p>
                      </div>
                    </div>
                
                    <!-- Câu hỏi 3 -->
                    <div class="faq-item">
                      <div class="faq-question">
                        <span class="question-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
                            Sed et sapien vel ligula ornare tempor ?</span>
                        <span class="toggle-button">+</span>
                      </div>
                      <div class="faq-answer">
                        <p>
                          Nội dung trả lời số 3: Suspendisse potenti. Donec ullamcorper at lorem a convallis. 
                          Fusce iaculis dictum leo.
                        </p>
                      </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('page-scripts')
    <script>
        $(document).ready(function() {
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
                    // Khi kích thước màn hình nhỏ hơn 768px
                    breakpoint: 1000, 
                    settings: {
                    slidesToShow: 3, // Hiển thị 2 slider
                    slidesToScroll: 1
                    }
                },
              {
                // Khi kích thước màn hình nhỏ hơn 768px
                breakpoint: 768, 
                settings: {
                  slidesToShow: 2, // Hiển thị 2 slider
                  slidesToScroll: 1
                }
              }
            ]
          });
        });
    </script>

    <script>
        // Lấy tất cả các phần tử .faq-item
        const faqItems = document.querySelectorAll('.faq-item');

            faqItems.forEach(item => {
            // Trong mỗi .faq-item, tìm .faq-question
            const question = item.querySelector('.faq-question');
            // Và tìm .toggle-button
            const toggleBtn = item.querySelector('.toggle-button');
            // Và phần nội dung câu trả lời .faq-answer
            const answer = item.querySelector('.faq-answer');

            // Bắt sự kiện click vào vùng câu hỏi
            question.addEventListener('click', () => {
                // Kiểm tra trạng thái ẩn/hiện
                if (answer.style.display === 'block') {
                // Nếu đang hiển thị, ẩn đi
                answer.style.display = 'none';
                toggleBtn.textContent = '+';
                } else {
                // Nếu đang ẩn, hiển thị
                answer.style.display = 'block';
                toggleBtn.textContent = '–';
                }
            });
        });
    </script>
@endpush
