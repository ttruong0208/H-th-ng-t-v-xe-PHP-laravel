$(document).ready(function () {
    // Chọn ngày
    $(document).ready(function () {
        $("#sw_date").datepicker({
            format: "dd/mm/yyyy", // Format hiển thị
            language: "vi", // Ngôn ngữ tiếng Việt
            autoclose: true, // Đóng sau khi chọn
            todayHighlight: true, // Tô sáng ngày hôm nay
            startDate: new Date(), // Không cho chọn ngày quá khứ
            orientation: "bottom auto", // Hiển thị popup bên dưới
        });
    });

    // Xử lý cộng/trừ số lượng
    $(document).ready(function () {
        // Gán sự kiện cho nút cộng/trừ mới
        $(".sw-btn-minus, .sw-btn-plus").on("click", function () {
            const target = $(this).data("target");
            const $input = $("#" + target);
            let value = parseInt($input.val());

            if ($(this).hasClass("sw-btn-minus") && value > 0) {
                $input.val(value - 1);
            }

            if ($(this).hasClass("sw-btn-plus")) {
                $input.val(value + 1);
            }
        });
    });

    // Nút tìm kiếm
    $("#sw_search").on("click", function () {
        const location = $("#sw_location").val();
        let date = $("#sw_date").val();
        const adult = $("#adult").val();
        const child = $("#child").val();
        // alert(`Địa điểm: ${location}\nNgày: ${date}\nNgười lớn: ${adult}, Trẻ em: ${child}`);

        //Lấy value địa điểm
        let selectElement = document.getElementById("sw_location");
        let code = selectElement.value;

        // Lấy csrf token
        let csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");

        //Format theo YYYY--MM--DD
        if (date) {
            let parts = date.split("/");
            if (parts.length === 3) {
                let day = parts[0].padStart(2, "0"); // Lấy ngày (2 chữ số)
                let month = parts[1].padStart(2, "0"); // Lấy tháng (2 chữ số)
                let year = parts[2]; // Lấy năm
                date = `${year}-${month}-${day}`; // Chuyển sang YYYY-MM-DD
            }
        }

        // Gọi fetch API (// Sau này bạn gọi API tại đây)
        fetch(apiUrl, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken, // Laravel CSRF Token
            },
            body: JSON.stringify({
                code: code,
                date: date,
                adult: adult,
                child: child,
            }),
        })
            .then((response) => response.json())
            .then((data) => {
                if (data.code == 200) {
                    window.location.href = data.url;
                } else {
                    console.info(data.error);
                }
            })
            .catch((error) => {
                console.error("Error:", error);
            });
    });
});
