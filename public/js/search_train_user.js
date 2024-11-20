$(document).ready(function () {
    $(".select-user").click(function (event) {
        event.stopPropagation();
        $(".user-block-items").toggleClass("active");
        $(".icon-arrow").toggleClass("active-icon");
    });

    $(".icon-close").click(function (event) {
        event.stopPropagation();
        $(".user-block-items").removeClass("active");
        $(".icon-arrow").removeClass("active-icon");
    });
    $(document).click(function (event) {
        if (
            !$(event.target).closest(".select-user, .user-block-items").length
        ) {
            $(".user-block-items").removeClass("active");
            $(".icon-arrow").removeClass("active-icon");
        }
    });
});

var defaultUserData = {
    adult: {
        label: "Người lớn",
        valuePrefix: 1,
        dataCustomerType: "ADT",
        proportion: 100,
        numberType: 1,
        description: "Tử trên 10-59 tuổi vào ngày khởi hành",
        selectedSeat: [],
    },
    child: {
        label: "Trẻ em",
        valuePrefix: 0,
        dataCustomerType: "CHD",
        proportion: 75,
        numberType: 2,
        description:
            "Từ trên 0-10 tuổi vào ngày khời hành, ưu đãi áp dụng cho công dân Việt Nam",
        selectedSeat: [],
    },
    student: {
        label: "Sinh viên",
        valuePrefix: 0,
        dataCustomerType: "STU",
        proportion: 90,
        numberType: 12,
        description:
            "Ưu đãi áp dụng cho sinh viên Việt Nam có đem theo Thẻ Sinh viên khi đi tàu",
        selectedSeat: [],
    },
    seniors: {
        label: "Người cao tuổi",
        valuePrefix: 0,
        dataCustomerType: "ELD",
        proportion: 85,
        numberType: 13,
        description: "Từ 60 tuổi trở lên vào ngày khởi hành",
        selectedSeat: [],
    },
    unionMember: {
        label: "Công đoàn viên",
        valuePrefix: 0,
        dataCustomerType: "UNI",
        proportion: 95,
        numberType: 25,
        description:
            "Ưu đãi áp dụng cho công dân Việt Nam có đem theo Thẻ Đoàn vien hợp lệ",
        selectedSeat: [],
    },
    totalUsers: 1,
};

// Check if 'selectedUser' exists in localStorage
let userPresent =
    JSON.parse(localStorage.getItem("selectedUser")) || defaultUserData;

// Lưu vào localStorage nếu 'selectedUser' chưa tồn tại
if (!localStorage.getItem("selectedUser")) {
    localStorage.setItem("selectedUser", JSON.stringify(defaultUserData));
}

function addUser(value) {
    if (userPresent.totalUsers == 8) {
        userPresent.totalUsers = ++userPresent.totalUsers;
        $("#total-user").text(userPresent.totalUsers);
        $(".user-block-items .add-btn").attr("disabled", "disabled");
    } else {
        userPresent.totalUsers = ++userPresent.totalUsers;
        $("#total-user").text(userPresent.totalUsers);
        $(".user-block-items .add-btn").removeAttr("disabled");
        $(".user-block-items .minus-btn").removeAttr("disabled");
    }
    switch (value) {
        case 1:
            userPresent.adult.valuePrefix = userPresent.adult.valuePrefix + 1;
            break;
        case 2:
            userPresent.child.valuePrefix = userPresent.child.valuePrefix + 1;
            break;
        case 12:
            userPresent.student.valuePrefix =
                userPresent.student.valuePrefix + 1;
            break;
        case 13:
            userPresent.seniors.valuePrefix =
                userPresent.seniors.valuePrefix + 1;
            break;
        case 25:
            userPresent.unionMember.valuePrefix =
                userPresent.unionMember.valuePrefix + 1;
            break;
        default:
            break;
    }
    // lưu khách hàng vào local storage khi người dùng nhấn cộng
    setSelectedUserLocalStorage();
}

function minusUser() {
    if (userPresent.totalUsers == 2) {
        userPresent.totalUsers = --userPresent.totalUsers;
        $("#total-user").text(userPresent.totalUsers);

        return false;
    } else {
        userPresent.totalUsers = --userPresent.totalUsers;
        $("#total-user").text(userPresent.totalUsers);
        $(".user-block-items .add-btn").removeAttr("disabled");
        $(".user-block-items .minus-btn").removeAttr("disabled");
    }
}

$(".user-block-items").on("click", ".add-btn", function () {
    let currentNumberUser = Number($(this).siblings("div").text());
    currentNumberUser = currentNumberUser + 1;
    $(this).siblings("div").text(currentNumberUser);
    addUser($(this).data("value"));
});

$(".user-block-items").on("click", ".minus-btn", function () {
    let currentNumberUser = Number($(this).siblings("div").text());
    if (currentNumberUser == 0 || userPresent.totalUsers == 1) {
        console.log("Bạn phải chọn số lượng ghế!");
        return false;
    } else {
        currentNumberUser = currentNumberUser - 1;
        $(this).siblings("div").text(currentNumberUser);
        minusUser();
        switch ($(this).data("value")) {
            case 1:
                userPresent.adult.valuePrefix =
                    userPresent.adult.valuePrefix - 1;
                break;
            case 2:
                userPresent.child.valuePrefix =
                    userPresent.child.valuePrefix - 1;
                break;
            case 12:
                userPresent.student.valuePrefix =
                    userPresent.student.valuePrefix - 1;
                break;
            case 13:
                userPresent.seniors.valuePrefix =
                    userPresent.seniors.valuePrefix - 1;
                break;
            case 25:
                userPresent.unionMember.valuePrefix =
                    userPresent.unionMember.valuePrefix - 1;
                break;
            default:
                break;
        }

        // lưu khách hàng vào local storage khi người dùng nhấn trừ
        setSelectedUserLocalStorage();
    }
});

function setSelectedUserLocalStorage() {
    localStorage.setItem("selectedUser", JSON.stringify(userPresent));
}

function renderUsers() {
    let selectedUser = userPresent;
    // console.log(selectedUser);
    let returnHtml = "";
    Object.keys(selectedUser).map((key) => {
        if (key == "totalUsers") {
            $("#total-user").text(selectedUser[key]);
            return false;
        } else {
            returnHtml += `
                <div class="item-info">
                    <div class="item-title-decs">
                        <div class="item-title">${selectedUser[key].label}</div>
                        <div class="item-decs">
                            ${selectedUser[key].description}
                        </div>
                    </div>
                    <div class="item-action">
                        <button type="button" class="btn action minus-btn false" data-value="${selectedUser[key].numberType}">
                            <img src="${window.location.origin}/template/admin/assets/images/icons/ic_minus.svg" alt="Icon">
                        </button>
                        <div class="item-number">
                            ${selectedUser[key].valuePrefix}
                        </div>
                        <button type="button" class="btn action add-btn active" data-value="${selectedUser[key].numberType}">
                            <img src="${window.location.origin}/template/admin/assets/images/icons/ic_plus.svg" alt="Icon">
                        </button>
                    </div>
                </div>
            `;
        }
    });
    $(".user-block-items .render_users").replaceWith(returnHtml);
}

renderUsers();
