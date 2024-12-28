// Hàm ở block "Sắp Xếp"
function handleAddParamToUrl(arrayParams) {
    let currentUrl = new URL(window.location.href);
    arrayParams.forEach((param) => {
        // Lấy key đầu tiên của object param
        const key = Object.keys(param)[0];
        // Lấy giá trị tương ứng với key
        const value = param[key];
        currentUrl.searchParams.set(key, value);
    });
    window.history.pushState({ path: currentUrl.toString() }, '', currentUrl.toString());
    sortTrain();
}


// Block Sắp Xếp
$('input[name="radio-date-time"]').on("click", function() {
    let value_checked = $('input[name="radio-date-time"]:checked').val();
    switch (value_checked) {
        case 'fare:asc':
            handleAddParamToUrl([{'sort': 'fare:asc'}]);
            break;
        case 'fare:desc':
            handleAddParamToUrl([{'sort': 'fare:desc'}]);
            break;
        case 'departure_time:asc':
            handleAddParamToUrl([{'sort': 'departure_time:asc'}]);
            break;
        case 'departure_time:desc':
            handleAddParamToUrl([{'sort': 'departure_time:desc'}]);
            break; 
        case 'arrival_time:asc':
            handleAddParamToUrl([{'sort': 'arrival_time:asc'}]);
            break;
        case 'arrival_time:desc':
            handleAddParamToUrl([{'sort': 'arrival_time:desc'}]);
            break;
        default:
            handleAddParamToUrl([{'sort': 'fare:asc'}]);
            break;
    }
});

// Lọc theo giờ đi
$('.departure_time').click((e) => {
    // remove active another button
    $('.departure_time').removeClass('bg-primary text-white');
    let value_min = e.currentTarget.dataset.value_min;
    let value_max = e.currentTarget.dataset.value_max;

    let arrayParams = [{'departure_time_min': value_min}, {'departure_time_max': value_max}];
    handleAddParamToUrl(arrayParams);

    // add active button
    e.currentTarget.className += " bg-primary text-white";
})

// Lọc theo giờ đến
$('.arrival_time').click((e) => {
    $('.arrival_time').removeClass('bg-primary text-white');
    let value_min = e.currentTarget.dataset.value_min;
    let value_max = e.currentTarget.dataset.value_max;

    let arrayParams = [{'arrival_time_min': value_min}, {'arrival_time_max': value_max}];
    handleAddParamToUrl(arrayParams);

    // add active button
    e.currentTarget.className += " bg-primary text-white";
})

// Khi có sự thay đổi checkbox, thực hiện lọc
$(".checkBoxGroup-b input[type='checkbox']").on("change", function() {
    let currentUrl = new URL(window.location.href);
    let searchParams = currentUrl.searchParams;
    
    // Xóa param tương ứng khi bỏ check
    if (!$(this).is(":checked")) {
        let paramKey = `seat_type_${$(this).data('value_index')}`;
        searchParams.delete(paramKey);
        window.history.pushState({}, '', currentUrl);
        sortTrain();
        return;
    }

    // Thêm param mới khi check
    let selectedSeats = filterSeats();
    handleAddParamToUrl(selectedSeats);
});

// checkbox all
$("#allSeats").on("change", () => {
    // Kiểm tra nếu checkbox "Tất cả" được chọn
    if ($("#allSeats").is(":checked")) {
        $(".ant-checkbox-input-b").each(function() {
            $(this).prop('checked', true);
        });
        // Gọi hàm filterSeats và handleAddParamToUrl khi check tất cả
        let selectedSeats = filterSeats();
        handleAddParamToUrl(selectedSeats);
    } else {
        $(".ant-checkbox-input-b").each(function() {
            $(this).prop('checked', false);
        });
        // Xóa tất cả params seat_type khi bỏ check tất cả
        let currentUrl = new URL(window.location.href);
        let searchParams = currentUrl.searchParams;
        searchParams.delete('seat_type_0');
        searchParams.delete('seat_type_1'); 
        searchParams.delete('seat_type_2');
        window.history.pushState({}, '', currentUrl);
        sortTrain();
    }
});

// Hàm để lọc và hiển thị kết quả
function filterSeats() {
    let selectedSeats = [];
    
    // Lấy các giá trị data-value của các checkbox đã được chọn
    $(".checkBoxGroup-b .ant-checkbox-input-b:checked").each(function() {
        let index =  `seat_type_${$(this).data('value_index')}` ;
        let value = $(this).data('value');
        selectedSeats.push({[index]: value}); 
    });

    // Nếu không chọn checkbox nào hoặc chọn "Tất cả" thì hiển thị toàn bộ
    if (selectedSeats.length === 0 || $("#allSeats").is(":checked")) {
        selectedSeats = [{'seat_type_0': 'NGC'}, {'seat_type_1': 'NAC'}, {'seat_type_2': 'NAM'}];
    }

    
    return selectedSeats;
}

// ------------
// Hàm sắp xếp chuyến tàu
function sortTrain() {
    // Lấy URL hiện tại
    let currentUrl = new URL(window.location.href);
    let searchParams = currentUrl.searchParams;

    // Gọi Ajax để sắp xếp
    $.ajax({
        url: '/route-search/sort-tau-hoa',
        type: 'GET', 
        data: {
            from: searchParams.get('from'),
            to: searchParams.get('to'),
            time: searchParams.get('time'),
            quantity: searchParams.get('quantity'),
            page: searchParams.get('page'),
            pagesize: searchParams.get('pagesize'),
            departure_time_min: searchParams.get('departure_time_min'),
            departure_time_max: searchParams.get('departure_time_max'),
            arrival_time_min: searchParams.get('arrival_time_min'),
            arrival_time_max: searchParams.get('arrival_time_max'),
            seat_type_0: searchParams.get('seat_type_0'),
            seat_type_1: searchParams.get('seat_type_1'),
            seat_type_2: searchParams.get('seat_type_2'),
            sort: searchParams.get('sort')
        },
        beforeSend: function() {
            // Hiển thị loading
            $('.container-steps-train').html(`
                <div class="d-flex w-100 h-100 justify-content-center align-items-center">
                    <div class="spinner-grow" role="status">
                        <span class="visually-hidden">Đang tải...</span>
                    </div>
                </div>
            `);
        },
        success: function(response) {
            // Cập nhật nội dung
            $('.right-filter').html(response.data);
            localStorage.removeItem('listSeatChoosed');
        },
        error: function(xhr, status, error) {
            // Xử lý lỗi
            alert('Đã xảy ra lỗi: ' + error);
        }
    });
}
// Hàm kiểm tra và active các filter khi load trang
function checkAndActiveFilters() {
    // Lấy URL hiện tại
    let currentUrl = new URL(window.location.href);
    let searchParams = currentUrl.searchParams;

    // Kiểm tra và active các loại ghế
    for(let i = 0; i <= 2; i++) {
        let seatType = searchParams.get(`seat_type_${i}`);
        if(seatType) {
            $(`.ant-checkbox-input-b[data-value_index="${i}"]`).prop('checked', true);
        }
    }

    // Kiểm tra và active thời gian đi
    let depTimeMin = searchParams.get('departure_time_min');
    let depTimeMax = searchParams.get('departure_time_max');
    if(depTimeMin && depTimeMax) {
        $(`.departure_time[data-value_min="${depTimeMin}"][data-value_max="${depTimeMax}"]`)
            .addClass('bg-primary text-white');
    }

    // Kiểm tra và active thời gian đến  
    let arrTimeMin = searchParams.get('arrival_time_min');
    let arrTimeMax = searchParams.get('arrival_time_max');
    if(arrTimeMin && arrTimeMax) {
        $(`.arrival_time[data-value_min="${arrTimeMin}"][data-value_max="${arrTimeMax}"]`).addClass('bg-primary text-white');
    }

    // Kiểm tra nếu tất cả các loại ghế được chọn thì check vào "Tất cả"
    if(searchParams.get('seat_type_0') && 
       searchParams.get('seat_type_1') && 
       searchParams.get('seat_type_2')) {
        $('#allSeats').prop('checked', true);
    }

    // Kiểm tra và active các filter khác
    let sort = searchParams.get('sort');
    
    if(sort) {
        $('.radio-wrapper').removeClass('checked'); // Xóa class checked ở tất cả radio-wrapper
        $(`input[name="radio-date-time"][value="${sort}"]`).prop('checked', true);
        $(`input[name="radio-date-time"][value="${sort}"]`).closest('.radio-wrapper').addClass('checked');
    }
}

// Gọi hàm khi trang load xong
$(document).ready(function() {
    checkAndActiveFilters();
    sortTrain();
});


// Lắng nghe sự thay đổi của URL
window.addEventListener('popstate', function() {
    sortTrain();
});

// Xử lý sự kiện click nút clear filter
$('.btn-clear').on('click', function() {
    // Bỏ check tất cả các checkbox
    $('.ant-checkbox-input-b').prop('checked', false);
    
    // Xóa active class của các filter thời gian
    $('.departure_time, .arrival_time').removeClass('bg-primary text-white');
    
    // Lấy URL hiện tại và xóa tất cả params
    let currentUrl = new URL(window.location.href);
    let baseParams = ['from', 'to', 'time', 'quantity', 'page']; // Giữ lại các param cơ bản
    
    let newUrl = new URL(currentUrl.origin + currentUrl.pathname);
    let searchParams = currentUrl.searchParams;
    
    // Chỉ giữ lại các param cơ bản
    baseParams.forEach(param => {
        if(searchParams.has(param)) {
            newUrl.searchParams.set(param, searchParams.get(param));
        }
    });
    
    // Cập nhật URL và load lại dữ liệu
    window.history.pushState({}, '', newUrl);
    sortTrain();
});
