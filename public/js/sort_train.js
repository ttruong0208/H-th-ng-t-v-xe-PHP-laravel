// function Sort train
function updateTrainList (listRoutesTrain) {
    // add Loader here
    $.ajax({
        'type': 'POST',
        'url': route_update_train,
        data: {
            "list_train": listRoutesTrain,
        },
        success: function(response) {
            // Cập nhật danh sách trên giao diện với HTML mới
            $('.right-filter').empty().append(response.data);
            console.log('Success');
        },
        error: function(xhr) {
            console.error('Lỗi khi tải lại danh sách:', xhr);
        }
    })
    .done((response) => {
        // delete Loader here
    })
}

// Hàm ở block "Sắp Xếp"
function sortRoutesByAscendingPrice() {
    // Sắp xếp theo giá tăng dần
    listRoutesTrain.sort(function(a, b) {
        return a.min_price - b.min_price;
    });
    updateTrainList(listRoutesTrain);
}

function sortRoutesByDescendingPrice() {
    // Sắp xếp theo giá giảm dần
    listRoutesTrain.sort(function(a, b) {
        return b.min_price - a.min_price;
    });
    updateTrainList(listRoutesTrain);
}

function sortRoutesByEarliestDeparture() {
    // Sắp xếp theo giờ đi sớm nhất (thời gian tăng dần)
    listRoutesTrain.sort(function(a, b) {
        return new Date('1970/01/01 ' + a.time) - new Date('1970/01/01 ' + b.time);
    });
    updateTrainList(listRoutesTrain);
}

function sortRoutesByLatestDeparture() {
    // Sắp xếp theo giờ đi muộn nhất (thời gian giảm dần)
    listRoutesTrain.sort(function(a, b) {
        return new Date('1970/01/01 ' + b.time) - new Date('1970/01/01 ' + a.time);
    });
    updateTrainList(listRoutesTrain);
}

function sortRoutesByEarliestArrival() {
    // Sắp xếp theo giờ đến sớm nhất (thời gian tăng dần)
    listRoutesTrain.sort(function(a, b) {
        return new Date('1970/01/01 ' + a.arrival_time) - new Date('1970/01/01 ' + b.arrival_time);
    });
    updateTrainList(listRoutesTrain);
}

function sortRoutesByLatestArrival() {
    // Sắp xếp theo giờ đến muộn nhất (thời gian giảm dần)
    listRoutesTrain.sort(function(a, b) {
        return new Date('1970/01/01 ' + b.arrival_time) - new Date('1970/01/01 ' + a.arrival_time);
    });
    updateTrainList(listRoutesTrain);
}


// Block Sắp Xếp
$('input[name="radio-date-time"]').on("click", function() {
    console.log($('input[name="radio-date-time"]:checked').val());
    switch ($('input[name="radio-date-time"]:checked').val()) {
        case 'fare:asc':
            sortRoutesByAscendingPrice();
            break;
        case 'fare:desc':
            sortRoutesByDescendingPrice();
            break;
        case 'hourGo:asc':
            sortRoutesByEarliestDeparture();
            break;
        case 'hourGo:desc':
            sortRoutesByLatestDeparture();
            break; 
        case 'hourCome:asc':
            sortRoutesByEarliestArrival();
            break;
        case 'hourCome:desc':
            sortRoutesByLatestArrival();
            break;
        default:
            break;
    }
});

// Lọc theo giá
function filterByPrice(min_price, max_price) {
    let filterPrice = listRoutesTrain.filter(function(route) {
        return route.min_price >= parseInt(min_price.replace(/[^\d]/g, '')) && route.max_price <= parseInt(max_price.replace(/[^\d]/g, ''));
    });
    updateTrainList(filterPrice);
}
// Lọc theo "Giờ đi"
function filterByTimeRange(startTime, endTime, when) {
    let filteredRoutes;
    if (when == 'go') {
        // Lọc danh sách chuyến tàu theo khoảng thời gian
        filteredRoutes = listRoutesTrain.filter(function(route) {
            const routeTime = new Date('1970/01/01 ' + route.time);
            return routeTime >= new Date('1970/01/01 ' + startTime) && routeTime <= new Date('1970/01/01 ' + endTime);
        });
    } else if (when == 'come') {
        // Lọc danh sách chuyến tàu theo khoảng thời gian
        filteredRoutes = listRoutesTrain.filter(function(route) {
            const routeTime = new Date('1970/01/01 ' + route.arrival_time);
            return routeTime >= new Date('1970/01/01 ' + startTime) && routeTime <= new Date('1970/01/01 ' + endTime);
        });
    }
    // Cập nhật lại danh sách đã lọc
    updateTrainList(filteredRoutes);
}

function filterMorningEarly(when) {
    // Sáng sớm: 00:00 - 06:00
    filterByTimeRange("00:00", "06:00", when);
}

function filterMorning(when) {
    // Buổi sáng: 06:01 - 12:00
    filterByTimeRange("06:01", "12:00", when);
}

function filterAfternoon(when) {
    // Buổi chiều: 12:01 - 18:00
    filterByTimeRange("12:01", "18:00", when);
}

function filterEvening(when) {
    // Buổi tối: 18:01 - 23:59
    filterByTimeRange("18:01", "23:59", when);
}

$('.group-time').click((e) => {
    // remove active another button
    $('.group-time').removeClass('bg-primary text-white');

    switch (e.currentTarget.dataset.value) {
        case 'timeGo:6h':
            filterMorningEarly('go');
            break;
        case 'timeGo:12h':
            filterMorning('go');
            break; 
        case 'timeGo:18h':
            filterAfternoon('go');
            break;
        case 'timeGo:23h':
            filterEvening('go');
            break;   
        // Come time
        case 'timeCome:6h':
            filterMorningEarly('come');
            break;
        case 'timeCome:12h':
            filterMorning('come');
            break; 
        case 'timeCome:18h':
            filterAfternoon('come');
            break; 
        case 'timeCome:23h':
            filterEvening('come');
            break;     
        default:
            break;
    }

    // add active button
    e.currentTarget.className += " bg-primary text-white";
})

// 
// Khi có sự thay đổi checkbox, thực hiện lọc
$(".checkBoxGroup-b input[type='checkbox']").on("change", filterSeats);
// checkbox all
$("#allSeats").on("change", () => {
    // Kiểm tra nếu checkbox "Tất cả" được chọn
    if ($("#allSeats").is(":checked")) {
        $(".ant-checkbox-input-b").each(function() {
            console.log($(this).val());
            
            $(this).prop('checked', true);
        });
    } else {
        $(".ant-checkbox-input-b").each(function() {
            console.log($(this).val());

            $(this).prop('checked', false);
        });
    } 
    filterSeats()
});

// Hàm để lọc và hiển thị kết quả
function filterSeats() {
    let selectedSeats = [];
        // Lấy các giá trị của các checkbox đã được chọn
        $(".ant-checkbox-input-b:checked").each(function() {
            selectedSeats.push($(this).val());
        });
    
    // Hiển thị kết quả sau khi lọc
    filteredRoutes = listRoutesTrain.map(function(route) {          
        // Sử dụng filter để lọc những phần tử có type chung giữa array1 và array2
        var commonTypes = route.seat_group_status.filter((item) => selectedSeats.includes(item.type))
        if (commonTypes.length > 0 ) {
            return route;
        }
    });
    // nếu ko chọn checkbox nào thì sẽ lấy data mặc định
    if (selectedSeats.length > 0) {
        updateTrainList(filteredRoutes);
    } else {
        updateTrainList(listRoutesTrain)
    }
}

// Hàm định dạng tiền tệ
function formatCurrency(value) {
    return value.toLocaleString("vi-VN", {
        style: "currency",
        currency: "VND",
    });
}

// Cấu hình slider giá vé
const sliderM = document.querySelector(".custom-slider");
const handleM1 = sliderM.querySelector(".custom-slider-handle-1");
const handleM2 = sliderM.querySelector(".custom-slider-handle-2");
const trackM = sliderM.querySelector(".custom-slider-track-1");
const valueLeft = document.querySelector(".custom-value-left");
const valueRight = document.querySelector(".custom-value-right");
const maxM = 2000000; // Giá trị tối đa cho giá vé

// Cập nhật thanh trượt giá và hiển thị giá trị
function updateTrack2() {
    const value1 = parseFloat(handleM1.style.left);
    const value2 = parseFloat(handleM2.style.left);
    trackM.style.left = Math.min(value1, value2) + "%";
    trackM.style.width = Math.abs(value1 - value2) + "%";
    valueLeft.textContent = formatCurrency(
        (Math.min(value1, value2) * maxM) / 100
    );
    valueRight.textContent = formatCurrency(
        (Math.max(value1, value2) * maxM) / 100
    );
}

// Hàm lọc danh sách chuyến tàu dựa trên khoảng giá
function filterRoutesByPriceRange(minPrice, maxPrice) {
    const filteredRoutes = listRoutesTrain.filter(route => {
        return route.min_price >= minPrice && route.max_price <= maxPrice;
    });
    updateTrainList(filteredRoutes); // Cập nhật danh sách chuyến tàu sau khi lọc
}

// Xử lý kéo thanh trượt giá vé
function onDragM(event, handle) {
    let clientX;

    // Kiểm tra loại sự kiện
    if (event.type === "touchmove" || event.type === "touchstart") {
        if (event.touches && event.touches[0]) {
            clientX = event.touches[0].clientX;
        }
    } else {
        clientX = event.clientX;
    }

    if (clientX === undefined) return;

    const sliderRect = sliderM.getBoundingClientRect();
    const newLeft = Math.min(
        Math.max(0, clientX - sliderRect.left),
        sliderRect.width
    );
    handle.style.left = (newLeft / sliderRect.width) * 100 + "%";
    updateTrack2();
}

// Gọi hàm lọc khi kéo kết thúc
function onDragEndM() {
    document.removeEventListener("mousemove", onMouseMoveM);
    document.removeEventListener("mouseup", onMouseUpM);
    document.removeEventListener("touchmove", onMouseMoveM);
    document.removeEventListener("touchend", onMouseUpM);
}

// Kiểm tra và cập nhật giá trị khi di chuyển chuột hoặc cảm ứng
function onMouseMoveM(event) {
    onDragM(event, draggingHandleM);
}

// Xử lý khi nhả chuột hoặc cảm ứng
function onMouseUpM(event) {
    onDragM(event, draggingHandleM);
    onDragEndM();

    // Lấy giá trị min và max từ vị trí của các tay cầm
    const value1 = parseFloat(handleM1.style.left) / 100;
    const value2 = parseFloat(handleM2.style.left) / 100;
    const minPrice = Math.min(value1, value2) * maxM;
    const maxPrice = Math.max(value1, value2) * maxM;

    // Gọi hàm lọc dựa trên giá trị minPrice và maxPrice
    filterRoutesByPriceRange(minPrice, maxPrice);
}

// Thiết lập sự kiện cho các handle của thanh trượt
let draggingHandleM;
handleM1.addEventListener("mousedown", function (event) {
    draggingHandleM = handleM1;
    document.addEventListener("mousemove", onMouseMoveM);
    document.addEventListener("mouseup", onMouseUpM);
});
handleM2.addEventListener("mousedown", function (event) {
    draggingHandleM = handleM2;
    document.addEventListener("mousemove", onMouseMoveM);
    document.addEventListener("mouseup", onMouseUpM);
});
handleM1.addEventListener("touchstart", function (event) {
    draggingHandleM = handleM1;
    document.addEventListener("touchmove", onMouseMoveM, { passive: true });
    document.addEventListener("touchend", onMouseUpM, { passive: true });
}, { passive: true });

handleM2.addEventListener("touchstart", function (event) {
    draggingHandleM = handleM2;
    document.addEventListener("touchmove", onMouseMoveM, { passive: true });
    document.addEventListener("touchend", onMouseUpM, { passive: true });
}, { passive: true });

// Thiết lập vị trí ban đầu và cập nhật thanh trượt
handleM1.style.left = "0%";
handleM2.style.left = "100%";
updateTrack2();