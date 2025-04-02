const vn = {
  days: ["Chủ Nhật", "Thứ Hai", "Thứ Ba", "Thứ Tư", "Thứ Năm", "Thứ Sáu", "Thứ Bảy"],
  daysShort: ["CN", "T2", "T3", "T4", "T5", "T6", "T7"],
  daysMin: ["CN", "T2", "T3", "T4", "T5", "T6", "T7"],
  months: ["Tháng Một", "Tháng Hai", "Tháng Ba", "Tháng Tư", "Tháng Năm", "Tháng Sáu", "Tháng Bảy", "Tháng Tám", "Tháng Chín", "Tháng Mười", "Tháng Mười Một", "Tháng Mười Hai"],
  monthsShort: ["Th1", "Th2", "Th3", "Th4", "Th5", "Th6", "Th7", "Th8", "Th9", "Th10", "Th11", "Th12"],
  today: "Hôm Nay",
  clear: "Bỏ chọn ngày về",
  dateFormat: "dd/mm/yyyy",
  timeFormat: "HH:ii",
  firstDay: 1,
};

$(document).ready(function () {
  new AirDatepicker(".sw-data-input", {
    locale: vn,
    dateFormat: "yyyy-MM-dd",
    selectedDates: new Date(),
    autoClose: true,
    minDate: new Date(),
    // isMobile: true,
    onRenderCell: function ({ date, cellType }) {
      if (cellType === "day") {
        const lunarDate = moonTime({
          year: date.getFullYear(),
          month: date.getMonth() + 1,
          day: date.getDate(),
        });
        return {
          html: `
            <div class="wrap-cell p-2">
                <div class="fw-bold">${date.getDate()}</div>
                <div class="lunar-date">${lunarDate.day}</div>
            </div>
            `,
        };
      }
    },
  });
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
  // Nút tìm kiếm
  $("#sw_search").on("click", function () {
    const location = $("#sw_location").val();
    let date = $("#sw_date").val();
    const adult = $("#adult").val();
    const child = $("#child").val();

    //Lấy value địa điểm
    let selectElement = document.getElementById("sw_location");
    let code = selectElement.value;

    // Lấy csrf token
    let csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");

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
