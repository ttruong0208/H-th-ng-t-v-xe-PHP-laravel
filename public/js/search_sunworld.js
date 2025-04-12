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
  // Xử lý tăng/giảm số lượng người lớn và trẻ em
  $(document).on("click", ".sw-btn-plus", function () {
    var target = $(this).data("target");
    var currentValue = parseInt($("#" + target).val());
    var maxValue = target === "adult" ? 10 : 10;

    if (currentValue < maxValue) {
      $("#" + target).val(currentValue + 1);
      $("#" + target + "-count").text(currentValue + 1);
    }
  });

  $(document).on("click", ".sw-btn-minus", function () {
    var target = $(this).data("target");
    var currentValue = parseInt($("#" + target).val());
    var minValue = target === "adult" ? 1 : 0;

    if (currentValue > minValue) {
      $("#" + target).val(currentValue - 1);
      $("#" + target + "-count").text(currentValue - 1);
    }
  });

  // Hiệu ứng hover cho quantity box
  $('.quantity-box').hover(
    function() {
      $(this).addClass('border-orange');
    },
    function() {
      $(this).removeClass('border-orange');
    }
  );

  // Xử lý nút tìm kiếm
  $("#sw_search").click(function () {
    var siteCode = $("#sw_location").val();
    var siteName = $("#sw_location option:selected").text();
    var dateInput = $("#sw_date").val();
    var adult = $("#adult").val();
    var child = $("#child").val();

    // Thay đổi text của nút tìm kiếm
    var $button = $(this);
    var originalText = $button.html();
    $button.html('<i class="fas fa-spinner fa-spin"></i> Đang tìm kiếm...');
    $button.prop('disabled', true);

    var redirectUrl = "/sunworld/product?q=" + encodeURIComponent(siteName) + "&code=" + encodeURIComponent(siteCode) + "&date=" + encodeURIComponent(dateInput) + "&adult=" + encodeURIComponent(adult) + "&child=" + encodeURIComponent(child);

    // Sử dụng setTimeout để đảm bảo UI được cập nhật trước khi chuyển trang
    setTimeout(function() {
      window.location.href = redirectUrl;
    }, 100);
  });
});
