/*---------------------- Helpper func ------------------------------------------ */
//hàm load list bus item
// Lấy giá trị từ URL
let urlParams = new URLSearchParams(window.location.search);
const sortValueUrl = urlParams.get("sort");

$(document).ready(function () {
    if (sortValueUrl) {
        $('input[name="opt_array"]').prop("checked", false);
        $('input[name="opt_array"]')
            .filter(function () {
                return $(this).val() === sortValueUrl;
            })
            .prop("checked", true);
    }
});

// Lấy các giá trị cần thiết từ DOM (nếu có)
function searchBuses(pageNumber, ...params) {
    let urlParams = new URLSearchParams(window.location.search);
    let busFrom = $("#bus_from").attr('value') || urlParams.get("bus_from");
    let busFromPlace = $("#bus_from_input option:selected").attr("data-name");
    let busToPlace = $("#bus_to_input option:selected").attr("data-name");

    let busTo = $("#bus_to").attr('value') || urlParams.get("bus_to");
    let dateFrom = $("#bus_date_from").val() || urlParams.get("date_from") || "";
    let dateTo = $("#bus_date_to").val() || urlParams.get("date_to");

    let selectedPP = urlParams.get("pp_district") ? urlParams.get("pp_district").split(",") : [];
    let selectedPPName = urlParams.get("pp_district_name") ? urlParams.get("pp_district_name").split(",") : [];
    let selectedDP = urlParams.get("dp_district") ? urlParams.get("dp_district").split(",") : [];
    let selectedDPName = urlParams.get("dp_district_name") ? urlParams.get("dp_district_name").split(",") : [];
    let selectedCompany = urlParams.get("company_id") ? urlParams.get("company_id").split(",") : [];
    let selectedSeatType = urlParams.get("seat_type") ? urlParams.get("seat_type").split(",") : [];
    let selectedVehicleType = urlParams.get("limousine") ?? "";
    let selectedRating = urlParams.get("rating_min") ?? 1;
    // Lấy giá trị filter khác
    const minValueText = $(".custom-value-left").text().replace("₫", "").trim();
    const maxValueText = $(".custom-value-right").text().replace("₫", "").trim();
    const minValue = parseFloat(minValueText.replace(/[\.,]/g, "")) || urlParams.get("fare_min");
    const maxValue = parseFloat(maxValueText.replace(/[\.,]/g, "")) || urlParams.get("fare_max");
    const seatMin = $("#seat_min").val() || urlParams.get("available_seat_min");

    // Tạo data object
    let data = {
        q: convertToSlug(busFromPlace) + "-den-" + convertToSlug(busToPlace) ?? urlParams.get("q") ?? "",
        bus_from: busFrom,
        bus_to: busTo,
        date_from: dateFrom,
        date_to: dateTo,
        time_min: params[0]?.timeMin ?? urlParams.get("time_min") ?? $("#fromTime").val(),
        time_max: params[0]?.timeMax ?? urlParams.get("time_max") ?? $("#toTime").val(),
        fare_min: minValue,
        fare_max: maxValue,
        rating_min: params[0]?.ratingValue ?? selectedRating,
        pp_district: (params[0]?.selectedPP != [] ? params[0]?.selectedPP?.join(",") : []) ?? selectedPP.join(","),
        pp_district_name: (params[0]?.selectedPPName != [] ? params[0]?.selectedPPName?.join(",") : []) ?? selectedPPName.join(","),
        dp_district: (params[0]?.selectedDP != [] ? params[0]?.selectedDP?.join(",") : []) ?? selectedDP.join(","),
        dp_district_name: (params[0]?.selectedDPName != [] ? params[0]?.selectedDPName?.join(",") : []) ?? selectedDPName.join(","),
        company_id: params[0]?.selectedCompany?.join(",") ?? selectedCompany,
        limousine: params[0]?.vehicleType ?? selectedVehicleType,
        seat_type: (params[0]?.selectedSeatType != [] ? params[0]?.selectedSeatType?.join(",") : []) ?? selectedSeatType.join(","),
        sort: params[0]?.sortValue ?? urlParams.get("sort") ?? "time:asc",
        available_seat_min: params[0]?.seatMin ?? seatMin ?? "",
        page: (pageNumber ? pageNumber : urlParams.get("page")) ?? 1,
    };

    // Xóa các key không có giá trị
    function toQueryString(obj) {
        return Object.keys(obj)
            .filter((key) => {
                // Loại bỏ các cặp key-value cụ thể
                if (
                    (key === "time_min" && obj[key] === "00:00") ||
                    (key === "time_max" && obj[key] === "24:00") ||
                    (key === "fare_max" && obj[key] == "2000000") ||
                    (key === "fare_min" && obj[key] == "0") ||
                    (key === "rating_min" && obj[key] == 1) ||
                    (key === "available_seat_min" && obj[key] == 1) ||
                    (key === "page" && obj[key] == 1) ||
                    (key === "sort" && obj[key] == "time:asc") ||
                    obj[key] === null ||
                    obj[key] === undefined ||
                    obj[key] === "" ||
                    obj[key].length == 0
                ) {
                    return false; // Bỏ qua key này
                }
                return true; // Giữ lại key
            })
            .map((key) => `${encodeURIComponent(key)}=${encodeURIComponent(obj[key])}`)
            .join("&");
    }

    // Tạo query string và cập nhật URL
    let queryString = "";
    if (params[0]?.clear === true) {
        // Lấy các giá trị mặc định
        const defaults = {
            q: urlParams.get("q") || "",
            bus_from: busFrom,
            bus_to: busTo,
            date_to: dateTo,
            date_from: dateFrom,
        };

        // Tạo lại URL chỉ với các tham số mặc định
        urlParams = new URLSearchParams(defaults);
        queryString = urlParams.toString();
        const newUrl = `${window.location.href.split("?")[0]}?${urlParams.toString()}`;
        history.pushState(null, "", newUrl);
        console.log("queryStringClear: ", queryString);

    } else {
        queryString = toQueryString(data);
        let currentUrl = window.location.href.split("?")[0];
        let newUrl = `${currentUrl}?${queryString}`;
        history.pushState(null, "", newUrl);
        console.log("queryString: ", queryString);
    }

    updateSearchResults(queryString);
}

// Hiển thị loading trước khi gọi API
function showLoading() {
    $(".wrap-filter .right-filter").html(`<div class='container loading-wrap-page'>
        <svg class="truck" viewBox="0 0 48 24" width="48px" height="24px">
            <g fill="none" stroke="currentcolor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                transform="translate(0,2)">
                <g class="truck__body">
                    <g stroke-dasharray="105 105">
                        <polyline class="truck__outside1" points="2 17,1 17,1 11,5 9,7 1,39 1,39 6" />
                        <polyline class="truck__outside2" points="39 12,39 17,31.5 17" />
                        <polyline class="truck__outside3" points="22.5 17,11 17" />
                        <polyline class="truck__window1" points="6.5 4,8 4,8 9,5 9" />
                        <polygon class="truck__window2" points="10 4,10 9,14 9,14 4" />
                    </g>
                    <polyline class="truck__line" points="43 8,31 8" stroke-dasharray="10 2 10 2 10 2 10 2 10 2 10 26" />
                    <polyline class="truck__line" points="47 10,31 10" stroke-dasharray="14 2 14 2 14 2 14 2 14 18" />
                </g>
                <g stroke-dasharray="15.71 15.71">
                    <g class="truck__wheel">
                        <circle class="truck__wheel-spin" r="2.5" cx="6.5" cy="17" />
                    </g>
                    <g class="truck__wheel">
                        <circle class="truck__wheel-spin" r="2.5" cx="27" cy="17" />
                    </g>
                </g>
            </g>
        </svg>
    </div>`);

    // Thêm hiệu ứng animation cho xe
    $(".truck").css({
        "animation": "truck-move 2s infinite linear"
    });
}

// Cập nhật kết quả tìm kiếm
function updateSearchResults(queryString) {
    // Hiển thị loading
    showLoading();

    // Giới hạn thời gian tối thiểu hiển thị loading để tránh nhấp nháy
    const loadingStartTime = Date.now();
    const minLoadingTime = 500; // Thời gian tối thiểu hiển thị loading (ms)

    // Gọi API
    fetch(`/api/search/xe-khach?${queryString}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(result => {
            // Tính thời gian đã hiển thị loading
            const elapsedTime = Date.now() - loadingStartTime;

            // Nếu đã hiển thị đủ thời gian tối thiểu thì cập nhật ngay, nếu không thì chờ
            const updateDelay = Math.max(0, minLoadingTime - elapsedTime);

            setTimeout(() => {
                // Cập nhật nội dung
                $(".wrap-filter .right-filter").html(result.dataHTML);
                $("#total-route").text(result.total > 0 ? `Có ${result.total} chuyến đi` : `Không có chuyến đi nào`);

                // Thêm hiệu ứng fade-in cho kết quả
                $(".wrap-filter .right-filter").css('opacity', 0).animate({
                    opacity: 1
                }, 300);

                // Cập nhật các bộ lọc
                if (result.filters) {
                    updateCompanyFilter(result.filters.companies);
                    updatePickupPointFilter(result.filters.pickup_points);
                    updateDropoffPointFilter(result.filters.dropoff_points);
                    updateVehicleTypeFilter(result.filters.vehicle_types);
                    updateSeatTypeFilter(result.filters.template_seats);
                }

                // Thêm hiệu ứng highlight cho các item mới
                $(".bus-route-item").addClass("highlight-new");
                setTimeout(() => {
                    $(".bus-route-item").removeClass("highlight-new");
                }, 1000);
            }, updateDelay);
        });
}

// load api filter nhà xe
function updateCompanyFilter(listCompanyCount) {
    let urlParams = new URLSearchParams(window.location.search);
    let selectedCompany = urlParams.get("company_id") ? urlParams.get("company_id").split(",") : [];
    $(".select_company:checked").each(function () {
        let currentValue = $(this).val();
        if (!selectedCompany.includes(currentValue)) {
            selectedCompany.push($(this).val());
        }
    });
    // Kiểm tra nếu không có dữ liệu
    if (!listCompanyCount || Object.keys(listCompanyCount).length === 0) {
        $("#companyList").html("<p>Không có dữ liệu nhà xe</p>");
        return;
    }

    // Tạo HTML từ đối tượng
    let html = Object.keys(listCompanyCount)
        .map((key) => {
            const company = listCompanyCount[key];
            const isChecked = selectedCompany.includes(company.id.toString()) ? "checked" : "";
            return `
                <label class="checkbox-item list-search_filter">
                    <span class="checkbox-wrapper ps-2 pe-1">
                        <input class="form-check-input tree-checkbox-inner select_company" type="checkbox" value="${company.id}" ${isChecked}>
                        <span class="checkbox-inner"></span>
                    </span>
                    <span>${company.name} (${company.trip_count})</span>
                </label>
            `;
        })
        .join("");

    // Gắn HTML mới vào #companyList
    $("#companyList").html(html);

    // Gắn sự kiện tìm kiếm cho input
    $("#companySearchInput").on("input", function () {
        const searchValue = $(this).val().toLowerCase();
        $(".list-search_filter").each(function () {
            const text = $(this).text().toLowerCase();
            if (text.includes(searchValue)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    $("#companyList .select_company").on("change", function () {
        const checkedValues = $("#companyList .select_company:checked")
            .map((_, el) => $(el).val())
            .get();
        currentValues = [...new Set([...selectedCompany, ...checkedValues])].filter((value) => checkedValues.includes(value));
        searchBuses("", { selectedCompany: currentValues });
    });
}

// load api filter pickup points
function updatePickupPointFilter(listPickupDistricts) {
    let urlParams = new URLSearchParams(window.location.search);
    let selectedPP = urlParams.get("pp_district") ? urlParams.get("pp_district").split(",") : [];
    let selectedPPName = urlParams.get("pp_district_name") ? urlParams.get("pp_district_name").split(",") : [];

    // Kiểm tra nếu không có dữ liệu
    if (!listPickupDistricts || listPickupDistricts.length === 0) {
        $("#ppDistrictList").html("<p>Không có dữ liệu điểm đón</p>");
        return;
    }

    // Tạo HTML từ đối tượng
    let html = listPickupDistricts
        .map((districtInfo) => {
            const districtName = districtInfo.district;
            const tripCount = districtInfo.trip_count;
            const childDistricts = districtInfo.points
                ? districtInfo.points
                      .map((point) => {
                          return `
                            <li class="tree-treenode-switcher d-flex">
                                <span class="tree-checkbox">
                                    <input class="form-check-input tree-checkbox-inner select_pp_district_name" type="checkbox" value="${point.name}">
                                </span>
                                <span class="tree-content district-name">
                                    ${point.name} (${point.trip_count})
                                </span>
                            </li>
                        `;
                      })
                      .join("")
                : "";

            return `
                <li class="tree-treenode-switcher list-search_filter">
                    <div class="d-flex align-items-center">
                        <span class="tree-switcher show-pp_district_name">
                            <i class="cusicon tree-switcher-icon">
                                <svg aria-hidden="true" fill="currentColor" height="1em" viewBox="0 0 1024 1024" width="1em">
                                    <path
                                        d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z">
                                    </path>
                                </svg>
                            </i>
                        </span>
                        <span class="tree-checkbox">
                            <input class="form-check-input tree-checkbox-inner select_pp_district" type="checkbox" value="${districtName}">
                        </span>
                        <span class="tree-content district-name">
                            ${districtName} (${tripCount})
                        </span>
                    </div>
                    <ul class="tree-child-tree d-none">
                        ${childDistricts}
                    </ul>
                </li>
            `;
        })
        .join("");

    // Gắn HTML mới vào #ppDistrictList
    $("#ppDistrictList").html(`<ul class="cus-tree">${html}</ul>`);

    // Gắn sự kiện tìm kiếm cho input
    $("#ppSearchInput").on("input", function () {
        const searchValue = $(this).val().toLowerCase();
        $(".list-search_filter").each(function () {
            const text = $(this).text().toLowerCase();
            if (text.includes(searchValue)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    // Gắn sự kiện mở/đóng danh sách con
    $(".show-pp_district_name").on("click", function () {
        const childTree = $(this).closest(".list-search_filter").find(".tree-child-tree");
        childTree.toggleClass("d-none");

        const $icon = $(this).find("svg");
        $icon.toggleClass("rotated");
        if ($icon.hasClass("rotated")) {
            $icon.css("transform", "rotate(0deg)");
        } else {
            $icon.css("transform", "rotate(-90deg)");
        }
    });

    // Điểm đón
    // Lặp qua các checkbox và check những cái có value tương ứng
    $(".select_pp_district").each(function () {
        if (selectedPP.includes($(this).val())) {
            const parentCheckbox = $(this);
            const childCheckboxes = parentCheckbox.closest(".list-search_filter").find(".tree-child-tree .select_pp_district_name");
            // Check checkbox cha
            parentCheckbox.prop("checked", true);
            // Kiểm tra các checkbox con
            if (!childCheckboxes.toArray().some((checkbox) => selectedPPName.includes($(checkbox).val()))) {
                // Nếu không có giá trị nào của checkbox con nằm trong selectedPPName
                childCheckboxes.each(function () {
                    const childValue = $(this).val();
                    if (!selectedPPName.includes(childValue)) {
                        selectedPPName.push(childValue); // Thêm giá trị checkbox con vào selectedPPName
                    }
                    $(this).prop("checked", true); // Check checkbox con
                });
            } else {
                // Nếu đã có giá trị trùng, chỉ check những checkbox con tương ứng
                childCheckboxes.each(function () {
                    const childValue = $(this).val();
                    if (selectedPPName.includes(childValue)) {
                        $(this).prop("checked", true);
                    } else {
                        $(this).prop("checked", false);
                    }
                });
            }
        } else {
            // Nếu checkbox cha không có trong selectedPP, bỏ check cả cha lẫn con
            $(this).prop("checked", false);
            const childCheckboxes = $(this).closest(".list-search_filter").find(".tree-child-tree .select_pp_district_name");
            childCheckboxes.each(function () {
                const childValue = $(this).val();

                // Xóa giá trị checkbox con khỏi selectedPPName nếu bị bỏ check
                if (selectedPPName.includes(childValue)) {
                    selectedPPName = selectedPPName.filter((value) => value !== childValue);
                }
                $(this).prop("checked", false); // Bỏ check checkbox con
            });
        }
    });

    $(".select_pp_district")
        .off("change")
        .on("change", function () {
            const currentValue = $(this).val(); // Lấy giá trị hiện tại của checkbox
            const childCheckboxes = $(this).closest("li").find(".tree-child-tree .select_pp_district_name");

            // Logic thêm/bỏ giá trị vào mảng selectedPP
            if ($(this).prop("checked")) {
                if (!selectedPP.includes(currentValue)) {
                    selectedPP.push(currentValue); // Thêm vào mảng nếu chưa tồn tại
                }

                childCheckboxes.each(function () {
                    const childValue = $(this).val();
                    if (!selectedPPName.includes(childValue)) {
                        selectedPPName.push(childValue);
                    }
                    $(this).prop("checked", true); // Bỏ check các checkbox con
                });
            } else {
                selectedPP = selectedPP.filter((value) => value !== currentValue); // Xóa khỏi mảng nếu đã tồn tại

                childCheckboxes.each(function () {
                    const childValue = $(this).val();
                    if (selectedPPName.includes(childValue)) {
                        selectedPPName = selectedPPName.filter((value) => value !== childValue); // Loại bỏ giá trị checkbox con khỏi mảng
                    }
                    $(this).prop("checked", false); // Bỏ check các checkbox con
                });
            }

            searchBuses("", {
                selectedPP,
                selectedPPName: "",
            });
        });

    // Tên điểm đón
    // Sự kiện thay đổi cho checkbox con (select_pp_district_name)
    $(".select_pp_district_name")
        .off("change")
        .on("change", function () {
            const currentValue = $(this).val(); // Lấy giá trị của checkbox hiện tại
            const parentLi = $(this).closest(".list-search_filter");
            const parentCheckbox = parentLi.find(".select_pp_district");
            const parentValue = parentCheckbox.val();

            // Logic thêm/bỏ giá trị vào mảng selectedPPName và selectedPP
            if ($(this).prop("checked")) {
                // Thêm giá trị vào mảng selectedPPName nếu chưa tồn tại
                if (!selectedPPName.includes(currentValue)) {
                    selectedPPName.push(currentValue);
                }

                // Thêm giá trị vào mảng selectedPP nếu chưa tồn tại
                if (!selectedPP.includes(parentValue)) {
                    selectedPP.push(parentValue);
                }
            } else {
                // Xóa giá trị khỏi mảng selectedPPName
                selectedPPName = selectedPPName.filter((value) => value !== currentValue);

                // Kiểm tra xem còn checkbox con nào được check hay không
                const anyChildChecked = parentLi.find(".tree-child-tree .select_pp_district_name:checked").length > 0;

                // Nếu không còn checkbox con nào được check thì xóa cha khỏi mảng selectedPP
                if (!anyChildChecked) {
                    selectedPP = selectedPP.filter((value) => value !== parentValue);
                }
            }

            // Kiểm tra trạng thái của các checkbox con
            const allChecked = parentLi.find(".tree-child-tree .select_pp_district_name").length === parentLi.find(".tree-child-tree .select_pp_district_name:checked").length;
            const anyChecked = parentLi.find(".tree-child-tree .select_pp_district_name:checked").length > 0;

            // Cập nhật trạng thái của checkbox cha
            if (allChecked || anyChecked) {
                parentCheckbox.prop("checked", true).prop("indeterminate", false);
            } else {
                parentCheckbox.prop("checked", false).prop("indeterminate", false);
            }

            // Xóa giá trị trùng lặp khỏi selectedPP để đảm bảo duy nhất
            selectedPP = [...new Set(selectedPP)];

            // // Áp dụng bộ lọc
            searchBuses("", {
                selectedPPName: allChecked ? "" : selectedPPName,
                selectedPP: selectedPP,
            });
        });
}
// load api filter dropoff points
function updateDropoffPointFilter(listDropoffDistricts) {
    let urlParams = new URLSearchParams(window.location.search);
    let selectedDP = urlParams.get("dp_district") ? urlParams.get("dp_district").split(",") : [];
    let selectedDPName = urlParams.get("dp_district_name") ? urlParams.get("dp_district_name").split(",") : [];

    // Kiểm tra nếu không có dữ liệu
    if (!listDropoffDistricts || Object.keys(listDropoffDistricts).length === 0) {
        $("#dpDistrictList").html("<p>Không có dữ liệu điểm trả</p>");
        return;
    }

    let html = listDropoffDistricts
        .map((districtInfo) => {
            const districtName = districtInfo.district;
            const tripCount = districtInfo.trip_count;
            const childDistricts = districtInfo.points
                ? districtInfo.points
                      .map((point) => {
                          return `
                            <li class="tree-treenode-switcher d-flex">
                                <span class="tree-checkbox">
                                    <input class="form-check-input tree-checkbox-inner select_dp_district_name" type="checkbox" value="${point.name}">
                                </span>
                                <span class="tree-content district-name">
                                    ${point.name} (${point.trip_count})
                                </span>
                            </li>
                        `;
                      })
                      .join("")
                : ""; // Nếu không có `points`, để danh sách con rỗng

            return `
                <li class="tree-treenode-switcher list-search_filter">
                    <div class="d-flex align-items-center">
                        <span class="tree-switcher show-dp_district_name">
                            <i class="cusicon tree-switcher-icon">
                                <svg aria-hidden="true" fill="currentColor" height="1em" viewBox="0 0 1024 1024" width="1em">
                                    <path
                                        d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z">
                                    </path>
                                </svg>
                            </i>
                        </span>
                        <span class="tree-checkbox">
                            <input class="form-check-input tree-checkbox-inner select_dp_district" type="checkbox" value="${districtName}">
                        </span>
                        <span class="tree-content district-name">
                            ${districtName} (${tripCount})
                        </span>
                    </div>
                    <ul class="tree-child-tree d-none">
                        ${childDistricts}
                    </ul>
                </li>
            `;
        })
        .join("");

    // Gắn HTML mới vào #dpDistrictList
    $("#dpDistrictList").html(`<ul class="cus-tree">${html}</ul>`);

    // Gắn sự kiện tìm kiếm cho input
    $("#dpSearchInput").on("input", function () {
        const searchValue = $(this).val().toLowerCase();
        $(".list-search_filter").each(function () {
            const text = $(this).text().toLowerCase();
            if (text.includes(searchValue)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    // Gắn sự kiện mở/đóng danh sách con
    $(".show-dp_district_name").on("click", function () {
        const childTree = $(this).closest(".list-search_filter").find(".tree-child-tree");
        childTree.toggleClass("d-none");
        const $icon = $(this).find("svg");

        $icon.toggleClass("rotated");
        if ($icon.hasClass("rotated")) {
            $icon.css("transform", "rotate(0deg)");
        } else {
            $icon.css("transform", "rotate(-90deg)");
        }
    });

    // Hàm xử lý cho checkbox cha và checkbox con cho Điểm trả
    $(".select_dp_district").each(function () {
        if (selectedDP.includes($(this).val())) {
            const parentCheckbox = $(this);
            const childCheckboxes = parentCheckbox.closest(".list-search_filter").find(".tree-child-tree .select_dp_district_name");

            // Check checkbox cha
            parentCheckbox.prop("checked", true);

            // Kiểm tra các checkbox con
            if (!childCheckboxes.toArray().some((checkbox) => selectedDPName.includes($(checkbox).val()))) {
                // Nếu không có giá trị nào của checkbox con nằm trong selectedDPName
                childCheckboxes.each(function () {
                    const childValue = $(this).val();
                    if (!selectedDPName.includes(childValue)) {
                        selectedDPName.push(childValue); // Thêm giá trị checkbox con vào selectedDPName
                    }
                    $(this).prop("checked", true); // Check checkbox con
                });
            } else {
                // Nếu đã có giá trị trùng, chỉ check những checkbox con tương ứng
                childCheckboxes.each(function () {
                    const childValue = $(this).val();
                    if (selectedDPName.includes(childValue)) {
                        $(this).prop("checked", true);
                    } else {
                        $(this).prop("checked", false);
                    }
                });
            }
        } else {
            // Nếu checkbox cha không có trong selectedDP, bỏ check cả cha lẫn con
            $(this).prop("checked", false);
            const childCheckboxes = $(this).closest(".list-search_filter").find(".tree-child-tree .select_dp_district_name");
            childCheckboxes.each(function () {
                const childValue = $(this).val();

                // Xóa giá trị checkbox con khỏi selectedDPName nếu bị bỏ check
                if (selectedDPName.includes(childValue)) {
                    selectedDPName = selectedDPName.filter((value) => value !== childValue);
                }
                $(this).prop("checked", false); // Bỏ check checkbox con
            });
        }
    });

    $(".select_dp_district")
        .off("change")
        .on("change", function () {
            const currentValue = $(this).val(); // Lấy giá trị hiện tại của checkbox
            const childCheckboxes = $(this).closest("li").find(".tree-child-tree .select_dp_district_name");

            // Logic thêm/bỏ giá trị vào mảng selectedDP
            if ($(this).prop("checked")) {
                if (!selectedDP.includes(currentValue)) {
                    selectedDP.push(currentValue); // Thêm vào mảng nếu chưa tồn tại
                }

                childCheckboxes.each(function () {
                    const childValue = $(this).val();
                    if (!selectedDPName.includes(childValue)) {
                        selectedDPName.push(childValue);
                    }
                    $(this).prop("checked", true); // Bỏ check các checkbox con
                });
            } else {
                selectedDP = selectedDP.filter((value) => value !== currentValue); // Xóa khỏi mảng nếu đã tồn tại

                childCheckboxes.each(function () {
                    const childValue = $(this).val();
                    if (selectedDPName.includes(childValue)) {
                        selectedDPName = selectedDPName.filter((value) => value !== childValue); // Loại bỏ giá trị checkbox con khỏi mảng
                    }
                    $(this).prop("checked", false); // Bỏ check các checkbox con
                });
            }

            searchBuses("", {
                selectedDP,
                selectedDPName: "",
            });
        });

    // Sự kiện thay đổi cho checkbox con (select_dp_district_name)
    $(".select_dp_district_name")
        .off("change")
        .on("change", function () {
            const currentValue = $(this).val(); // Lấy giá trị của checkbox hiện tại
            const parentLi = $(this).closest(".list-search_filter");
            const parentCheckbox = parentLi.find(".select_dp_district");

            const parentValue = parentCheckbox.val();

            // Logic thêm/bỏ giá trị vào mảng selectedDPName và selectedDP
            if ($(this).prop("checked")) {
                // Thêm giá trị vào mảng selectedDPName nếu chưa tồn tại
                if (!selectedDPName.includes(currentValue)) {
                    selectedDPName.push(currentValue);
                }

                // Thêm giá trị vào mảng selectedDP nếu chưa tồn tại
                if (!selectedDP.includes(parentValue)) {
                    selectedDP.push(parentValue);
                }
            } else {
                // Xóa giá trị khỏi mảng selectedDPName
                selectedDPName = selectedDPName.filter((value) => value !== currentValue);

                // Kiểm tra xem còn checkbox con nào được check hay không
                const anyChildChecked = parentLi.find(".tree-child-tree .select_dp_district_name:checked").length > 0;

                // Nếu không còn checkbox con nào được check thì xóa cha khỏi mảng selectedDP
                if (!anyChildChecked) {
                    selectedDP = selectedDP.filter((value) => value !== parentValue);
                }
            }

            // Kiểm tra trạng thái của các checkbox con
            const allChecked = parentLi.find(".tree-child-tree .select_dp_district_name").length === parentLi.find(".tree-child-tree .select_dp_district_name:checked").length;
            const anyChecked = parentLi.find(".tree-child-tree .select_dp_district_name:checked").length > 0;

            // Cập nhật trạng thái của checkbox cha
            if (allChecked || anyChecked) {
                parentCheckbox.prop("checked", true).prop("indeterminate", false);
            } else {
                parentCheckbox.prop("checked", false).prop("indeterminate", false);
            }

            // Xóa giá trị trùng lặp khỏi selectedDP để đảm bảo duy nhất
            selectedDP = [...new Set(selectedDP)];
            // Áp dụng bộ lọc
            searchBuses("", {
                selectedDPName: allChecked ? "" : selectedDPName,
                selectedDP: selectedDP,
            });
        });
}
// load api filter type bus
function updateVehicleTypeFilter(listVehicleType) {
    let urlParams = new URLSearchParams(window.location.search);
    let selectedVehicleType = urlParams.get("limousine") ?? ""; // Giá trị ban đầu từ URL

    // Kiểm tra nếu không có dữ liệu
    if (!listVehicleType || listVehicleType.length === 0) {
        $("#list_vehicle_typeList").html("<p>Không có dữ liệu loại xe</p>");
        return;
    }

    // Kiểm tra nếu `selectedVehicleType` không hợp lệ, mặc định chọn "Tất cả"
    const isDefaultChecked = selectedVehicleType === "" || selectedVehicleType === null;

    // Tạo tùy chọn "Tất cả"
    const allOptionHTML = `
        <label class="tree-treenode-switcher radio-item list-search_filter">
            <span class="radio-wrapper">
                <input class="form-check-input tree-radio-inner selectVehicle_type" type="radio" name="vehicle_type" value="" ${isDefaultChecked ? "checked" : ""}>
                <span class="radio-inner"></span>
            </span>
            <span class="tree-content seat-type-name">Tất cả</span>
        </label>
    `;

    // Tạo HTML từ danh sách loại xe (listVehicleType)
    const vehicleOptionsHTML = listVehicleType
        .map((vehicleType, index) => {
            const { value, count } = vehicleType; // Destructure đối tượng loại xe
            const isChecked = index.toString() === selectedVehicleType ? "checked" : ""; // Check nếu giá trị trùng với selectedVehicleType
            return `
                <label class="tree-treenode-switcher radio-item list-search_filter">
                    <span class="radio-wrapper">
                        <input class="form-check-input tree-radio-inner selectVehicle_type" id="all-vehicle_type" type="radio" name="vehicle_type" value="${index}" ${isChecked}>
                        <span class="radio-inner"></span>
                    </span>
                    <span class="tree-content seat-type-name">${value} (${count})</span>
                </label>
            `;
        })
        .join("");

    // Gắn HTML mới vào #list_vehicle_typeList
    $("#list_vehicle_typeList").html(`<ul class="cus-tree">${allOptionHTML + vehicleOptionsHTML}</ul>`);

    // Gắn sự kiện khi thay đổi radio button
    $("#list_vehicle_typeList .selectVehicle_type").on("change", function () {
        searchBuses("", { vehicleType: $(this).val() }); // Gọi API với loại xe được chọn
    });
}

// load api filter type seat
function updateSeatTypeFilter(listSeatType) {
    let urlParams = new URLSearchParams(window.location.search);
    let selectedSeatType = urlParams.get("seat_type") ? urlParams.get("seat_type").split(",") : [];

    $(".selectSeat_type:checked").each(function () {
        let currentValue = $(this).val();
        if (!selectedSeatType.includes(currentValue)) {
            selectedSeatType.push(currentValue);
        }
    });

    // Kiểm tra nếu không có dữ liệu
    if (!listSeatType || listSeatType.length === 0) {
        $("#seatTypeList").html("<p>Không có dữ liệu loại ghế / giường</p>");
        return;
    }

    // Tạo HTML từ danh sách loại ghế
    const html = listSeatType
        .map((seatType) => {
            const { type_number, type, number } = seatType; // Destructure đối tượng
            const isChecked = selectedSeatType.includes(type_number.toString()) ? "checked" : ""; // Đánh dấu nếu trùng
            return `
                <label class="tree-treenode-switcher checkbox-item list-search_filter">
                    <span class="checkbox-wrapper ps-2 pe-1">
                        <input class="form-check-input tree-checkbox-inner selectSeat_type" type="checkbox" value="${type_number}" ${isChecked}>
                        <span class="checkbox-inner"></span>
                    </span>
                    <span class="tree-content seat-type-name">${type} (${number})</span>
                </label>
            `;
        })
        .join("");

    // Gắn HTML mới vào danh sách loại ghế
    $("#seatTypeList").html(`<ul class="cus-tree">${html}</ul>`);

    // Gắn sự kiện tìm kiếm cho input
    $("#seatTypeSearchInput").on("input", function () {
        const searchValue = $(this).val().toLowerCase();
        $(".list-search_filter").each(function () {
            const text = $(this).text().toLowerCase();
            if (text.includes(searchValue)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    // Gắn sự kiện khi thay đổi checkbox
    $("#seatTypeList .selectSeat_type").on("change", function () {
        const checkedValues = $("#seatTypeList .selectSeat_type:checked")
            .map((_, el) => $(el).val())
            .get();
        searchBuses("", { selectedSeatType: checkedValues }); // Gọi API với giá trị đã chọn
    });
}

// chuyển đổi thành Slug url
function convertToSlug(text) {
    return text
        .toLowerCase()
        .replace(/á|à|ả|ã|ạ|â|ấ|ầ|ẩ|ẫ|ậ|ă|ắ|ằ|ẳ|ẵ|ặ/g, "a")
        .replace(/é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ/g, "e")
        .replace(/i|í|ì|ỉ|ĩ|ị/g, "i")
        .replace(/ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ/g, "o")
        .replace(/ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự/g, "u")
        .replace(/ý|ỳ|ỷ|ỹ|ỵ/g, "y")
        .replace(/đ/g, "d")
        .replace(/[^a-z0-9\s]/g, "")
        .replace(/\s+/g, "-")
        .replace(/-+/g, "-");
}

function timeToHours(time) {
    return parseInt(time.split(":")[0]);
}

// Function to convert hours to time
function hoursToTime(hours) {
    return `${String(hours).padStart(2, "0")}:00`;
}

// Function to convert monney
function formatCurrency(value) {
    return value
        .toLocaleString("vi-VN", {
            style: "currency",
            currency: "VND",
        })
        .replace(/\s/g, "");
}
/*---------------------------------------------------------------- */

/*----------------------- Filter ----------------------------------------- */
let quantity = parseInt(urlParams.get("available_seat_min")) || 1;
let selectedRating = parseInt(urlParams.get("rating_min")) || 1;
let debounceTimeout; // Biến lưu timeout cho debounce
const DEBOUNCE_DELAY = 300; // Thời gian debounce (300ms)
$(document).ready(function () {
    //---------------------Sắp xếp  ---------------------
    $(".array_filter-radio").on("change", function () {
        let selectedValue = $('input[name="opt_array"]:checked').val();
        console.log("Giá trị được chọn: " + selectedValue);
        searchBuses("", { sortValue: selectedValue });
    });
    // --------------------- Bộ lọc ---------------------

    // Đánh giá
    updateStars(selectedRating);

    $(".Rates__GroupRate-sc-1ioptsc-1 span.fa-star").on("click", function () {
        // Xác định chỉ số của ngôi sao được nhấp
        selectedRating = $(this).index() + 1;
        updateStars(selectedRating);

        // Cập nhật số lượng sao được chọn
        $("#rating-count").text(selectedRating);

        // Debounce để giới hạn request
        clearTimeout(debounceTimeout);
        debounceTimeout = setTimeout(() => {
            searchBuses("", { ratingValue: selectedRating });
        }, DEBOUNCE_DELAY);
    });

    function updateStars(count) {
        $(".Rates__GroupRate-sc-1ioptsc-1 span.fa-star").removeClass("checked_rating");
        $(".Rates__GroupRate-sc-1ioptsc-1 span.fa-star").each(function (index) {
            if (index < count) {
                $(this).addClass("checked_rating");
            }
        });
    }

    // Số ghế trống
    function updateQuantityAndSearch(delta = 0) {
        quantity = Math.max(1, quantity + delta);
        $("#quantity-value").text(quantity);
        $("#seat_decrease").prop("disabled", quantity <= 1);

        // Debounce gọi API
        clearTimeout(debounceTimeout);
        debounceTimeout = setTimeout(() => {
            searchBuses("", { seatMin: quantity });
        }, DEBOUNCE_DELAY);
    }
    updateQuantityAndSearch(0);

    // Xử lý sự kiện click cho tăng/giảm số lượng
    $("#seat_increase").on("click", () => updateQuantityAndSearch(1));
    $("#seat_decrease").on("click", () => updateQuantityAndSearch(-1));

    /* ----- Range slider ----------*/
    /* ---------------- Lọc thời gian ---------------------------*/
    const slider = document.querySelector(".slider");
    const handle1 = slider.querySelector(".slider-handle-1");
    const handle2 = slider.querySelector(".slider-handle-2");
    const track = slider.querySelector(".slider-track");
    const inputFrom = document.querySelector(".from-time");
    const inputTo = document.querySelector(".to-time");
    const max = 24; // Max value for the slider in hours
    function updateTrack() {
        const value1 = parseFloat(handle1.style.left);
        const value2 = parseFloat(handle2.style.left);

        // Cập nhật giao diện thanh track
        track.style.left = Math.min(value1, value2) + "%";
        track.style.width = Math.abs(value1 - value2) + "%";

        // Tính toán giá trị thời gian
        const timeMin = hoursToTime(Math.round((Math.min(value1, value2) * max) / 100));
        const timeMax = hoursToTime(Math.round((Math.max(value1, value2) * max) / 100));

        // Cập nhật giá trị cho input
        inputFrom.setAttribute("value", timeMin);
        inputTo.setAttribute("value", timeMax);
    }
    function onDrag(event, handle) {
        let clientX;
        // Kiểm tra loại sự kiện là `touch` hay `mouse`
        if (event.type === "touchmove" || event.type === "touchstart") {
            if (event.touches && event.touches[0]) {
                clientX = event.touches[0].clientX;
            }
        } else {
            clientX = event.clientX;
        }

        // Kiểm tra nếu `clientX` có giá trị, nếu không thì bỏ qua
        if (clientX === undefined) return;

        const sliderRect = slider.getBoundingClientRect();
        const newLeft = Math.min(Math.max(0, clientX - sliderRect.left), sliderRect.width);
        const valueInHours = Math.round((newLeft / sliderRect.width) * max);
        handle.style.left = (valueInHours / max) * 100 + "%";
        updateTrack();
    }

    // Kết thúc kéo
    function onDragEnd() {
        document.removeEventListener("mousemove", onMouseMove);
        document.removeEventListener("mouseup", onMouseUp);
        document.removeEventListener("touchmove", onMouseMove);
        document.removeEventListener("touchend", onMouseUp);
    }

    // Xử lý khi chuột hoặc cảm ứng di chuyển
    function onMouseMove(event) {
        onDrag(event, draggingHandle);
    }

    // Xử lý khi chuột hoặc cảm ứng nhả
    function onMouseUp(event) {
        onDrag(event, draggingHandle);
        onDragEnd();
        const value1 = parseFloat(handle1.style.left);
        const value2 = parseFloat(handle2.style.left);

        // Tính toán giá trị thời gian
        const timeMin = hoursToTime(Math.round((Math.min(value1, value2) * max) / 100));
        const timeMax = hoursToTime(Math.round((Math.max(value1, value2) * max) / 100));
        searchBuses("", { timeMin, timeMax }); // Gọi bộ lọc sau khi kéo kết thúc
    }

    // Thiết lập các sự kiện cho chuột và cảm ứng
    let draggingHandle;
    handle1.addEventListener("mousedown", function (event) {
        draggingHandle = handle1;
        document.addEventListener("mousemove", onMouseMove);
        document.addEventListener("mouseup", onMouseUp);
    });
    handle2.addEventListener("mousedown", function (event) {
        draggingHandle = handle2;
        document.addEventListener("mousemove", onMouseMove);
        document.addEventListener("mouseup", onMouseUp);
    });
    handle1.addEventListener(
        "touchstart",
        function (event) {
            draggingHandle = handle1;
            document.addEventListener("touchmove", onMouseMove, {
                passive: true,
            });
            document.addEventListener("touchend", onMouseUp, { passive: true });
        },
        { passive: true }
    );

    handle2.addEventListener(
        "touchstart",
        function (event) {
            draggingHandle = handle2;
            document.addEventListener("touchmove", onMouseMove, {
                passive: true,
            });
            document.addEventListener("touchend", onMouseUp, { passive: true });
        },
        { passive: true }
    );

    // Cập nhật vị trí ban đầu của các handle
    handle1.style.left = "0%";
    handle2.style.left = "100%";
    updateTrack();
    // Update the slider based on input change
    inputFrom.addEventListener("change", function () {
        const hours = Math.min(Math.max(timeToHours(inputFrom.value), 0), max);
        handle1.style.left = (hours / max) * 100 + "%";
        updateTrack();
    });
    inputTo.addEventListener("change", function () {
        const hours = Math.min(Math.max(timeToHours(inputTo.value), 0), max);
        handle2.style.left = (hours / max) * 100 + "%";
        updateTrack();
    });

    // Set giá trị mặc định cho slider là từ 0:00 đến 6:00
    const defaultFrom = timeToHours(urlParams.get("time_min") ?? "0"); // Giờ bắt đầu
    const defaultTo = timeToHours(urlParams.get("time_max") ?? "24"); // Giờ kết thúc

    handle1.style.left = (defaultFrom / max) * 100 + "%"; // 0%
    handle2.style.left = (defaultTo / max) * 100 + "%"; // 25%
    updateTrack();
    inputFrom.setAttribute("value", urlParams.get("time_min") ?? "00:00");
    inputTo.setAttribute("value", urlParams.get("time_max") ?? "24:00");

    /* -------------------------------------------*/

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
        const minValue = 0; // Giá trị tối thiểu của thanh trượt
        const maxValue = maxM; // Giá trị tối đa của thanh trượt

        const value1 = parseFloat(handleM1.style.left); // Giá trị phần trăm
        const value2 = parseFloat(handleM2.style.left);

        // Tính giá trị thực tế dựa trên khoảng min và max
        const realValue1 = minValue + (value1 / 100) * (maxValue - minValue);
        const realValue2 = minValue + (value2 / 100) * (maxValue - minValue);

        // Cập nhật thanh track
        trackM.style.left = Math.min(value1, value2) + "%";
        trackM.style.width = Math.abs(value1 - value2) + "%";

        // Cập nhật giá trị hiển thị
        valueRight.textContent = formatCurrency(Math.max(realValue1, realValue2));
        valueLeft.textContent = formatCurrency(Math.min(realValue1, realValue2));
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
        const newLeft = Math.min(Math.max(0, clientX - sliderRect.left), sliderRect.width);
        handle.style.left = (newLeft / sliderRect.width) * 100 + "%";
        updateTrack2();
    }

    // G���i hàm lọc khi kéo kết thúc
    function onDragEndM() {
        document.removeEventListener("mousemove", onMouseMoveM);
        document.removeEventListener("mouseup", onMouseUpM);
        document.removeEventListener("touchmove", onMouseMoveM);
        document.removeEventListener("touchend", onMouseUpM);
        searchBuses(); // Gọi searchBuses() để lọc sau khi kéo xong
    }

    // Kiểm tra và cập nhật giá trị khi di chuyển chuột hoặc cảm ứng
    function onMouseMoveM(event) {
        onDragM(event, draggingHandleM);
    }

    // Xử lý khi nhả chuột hoặc cảm ứng
    function onMouseUpM(event) {
        onDragM(event, draggingHandleM);
        onDragEndM();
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
    handleM1.addEventListener(
        "touchstart",
        function (event) {
            draggingHandleM = handleM1;
            document.addEventListener("touchmove", onMouseMoveM, {
                passive: true,
            });
            document.addEventListener("touchend", onMouseUpM, {
                passive: true,
            });
        },
        { passive: true }
    );

    handleM2.addEventListener(
        "touchstart",
        function (event) {
            draggingHandleM = handleM2;
            document.addEventListener("touchmove", onMouseMoveM, {
                passive: true,
            });
            document.addEventListener("touchend", onMouseUpM, {
                passive: true,
            });
        },
        { passive: true }
    );
    // Set giá trị mặc định cho fare
    const defaulFareMin = parseInt(urlParams.get("fare_min") ?? "0"); // Giờ bắt đầu
    const defaulFareMax = parseInt(urlParams.get("fare_max") ?? "2000000"); // Giờ kết thúc
    const percentageFareMin = ((defaulFareMin - 0) / (maxM - 0)) * 100;
    const percentageFareMax = ((defaulFareMax - 0) / (maxM - 0)) * 100;

    // Gán phần trăm cho slider
    handleM1.style.left = `${percentageFareMin}%`;
    handleM2.style.left = `${percentageFareMax}%`;
    valueLeft.textContent = formatCurrency(defaulFareMin);
    valueRight.textContent = formatCurrency(defaulFareMax);
    updateTrack2();
    /* -------------------------------------------*/

    /* -------------------- Clear filter -----------------------*/
    $(".left-filter .btn-clear").on("click", function () {
        // Remove sorting
        $('input[name="opt_array"][id="timeAsc"]').prop("checked", true);
        // Remove slide time
        handle1.style.left = "0%";
        handle2.style.left = "100%";
        inputFrom.value = hoursToTime(0);
        inputTo.value = hoursToTime(24);
        updateTrack();
        // Remove slide currency
        handleM1.style.left = "0%";
        handleM2.style.left = "100%";
        valueLeft.value = formatCurrency(0);
        valueRight.value = formatCurrency(maxM);
        updateTrack2();
        // Nhà xe
        $(".select_company").prop("checked", false);
        selectedCompany = [];
        $(".selectSeat_type").prop("checked", false);
        selectedSeatType = [];
        // Bỏ chọn các checkbox và làm trống mảng cho điểm đón
        $(".select_pp_district").prop("checked", false);
        $(".select_pp_district_name").prop("checked", false);
        selectedPP = [];
        selectedPPName = [];
        // Bỏ chọn các checkbox và làm trống mảng cho điểm trả
        $(".select_dp_district").prop("checked", false);
        $(".select_dp_district_name").prop("checked", false);
        selectedDP = [];
        selectedDPName = [];
        // Đặt số ghế về giá trị mặc định
        quantity = 1;
        $("#quantity-value").text(quantity);
        $("#seat_decrease").prop("disabled", quantity <= 1);
        // Đặt lại số lượng sao được chọn về 0
        selectedRating = 1;
        $(".Rates__GroupRate-sc-1ioptsc-1 span.fa-star").removeClass("checked_rating");
        $(".Rates__GroupRate-sc-1ioptsc-1 span.fa-star").each(function (index) {
            if (index < selectedRating) {
                $(this).addClass("checked_rating");
            }
        });
        $("#rating-count").text(selectedRating);
        // Đặt lại loại xe
        $("#all-vehicle_type").prop("checked", true);
        // Đặt lại loại ghế
        $("#selectSeat_type").prop("checked", false);
        searchBuses("", { clear: true });
    });
});

// Hàm mở/đóng menu
function toggleMenuFilter() {
    const sidebar = document.getElementById("sidebar-filter");
    sidebar.classList.toggle("active-filter");
}
