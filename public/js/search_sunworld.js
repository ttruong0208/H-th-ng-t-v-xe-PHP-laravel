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
    let name = selectElement.options[selectElement.selectedIndex].text;
    let code = selectElement.value;

    // Redirect đến trang kết quả
    let apiUrl = "/sunworld/product?q=" + name + "&code=" + code + "&date=" + date + "&adult=" + adult;
    if (child > 0) {
      apiUrl += "&child=" + child;
    }
    window.location.href = apiUrl;
  });
});
