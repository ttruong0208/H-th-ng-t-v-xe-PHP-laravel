<style>
/* Ẩn popup mặc định */
    .popup {
        display: none; 
        position: fixed;       /* Cố định vị trí trên màn hình */
        z-index: 9999;        /* Nằm trên các phần tử khác */
        left: 0; 
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5); /* Màn che mờ */
        padding: 20px;
    }

    /* Nội dung bên trong popup */
    .popup-content {
        position: relative;
        margin: 8% auto;
        padding: 20px;
        box-shadow: 0 0 10px rgba(0,0,0,0.3);
        border-radius: 4px;
        text-align: center;
        max-width: 550px;
        background: #fff;
    }

    /* Nút đóng (X) */
    .close {
        position: absolute; /* Để đặt tại góc */
        top: 0px;
        right: 4px;
        font-size: 30px;
        cursor: pointer;
        opacity: 1 !important;
    }
    #popup img{
        max-width: 500px;
        max-height: 500px;
        width: 100%;
    }
</style>
<div class="popup" id="popup">
    <div class="popup-content">
        <span class="close" id="closeBtn">&times;</span>
        <a target="_blank" href="https://zalo.me/g/jbhslx614">
            <img src="{{ asset('images/popup1.jpg') }}" alt="popup">
        </a>
    </div>
</div>
<script>
    window.addEventListener('DOMContentLoaded', function() {
        // Sau 1 giây sẽ hiển thị popup (bạn có thể đổi về 7000 cho 7s)
        setTimeout(function() {
            document.getElementById('popup').style.display = 'block';
        }, 1000);

        // Bắt sự kiện click của nút X để tắt popup
        document.getElementById('closeBtn').addEventListener('click', function() {
            document.getElementById('popup').style.display = 'none';
        });

        // Bắt sự kiện click vào nền mờ để tắt popup
        // Nếu người dùng click vào chính phần nền mờ (có id="popup"),
        // chứ không phải nội dung bên trong (popup-content), thì đóng popup.
        document.getElementById('popup').addEventListener('click', function(e) {
            // so sánh phần tử vừa click vào (target) với chính popup
            if (e.target === document.getElementById('popup')) {
            document.getElementById('popup').style.display = 'none';
            }
        });
    });
</script>