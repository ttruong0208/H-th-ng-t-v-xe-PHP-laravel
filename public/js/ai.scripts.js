// const defaultURL = "https://sbaygroup.com"; //http://localhost:8000
const defaultURL = "http://localhost:8000";

$(document).ready(function () {
    $(".main-ai-overlay").hide();
    const $chatForm = $("#chatForm");
    const $messageInput = $("#messageInput");
    const $chatBody = $("#chatBody");
    $chatBody.scrollTop($chatBody.prop("scrollHeight"));
    const fileInput = document.getElementById("fileInput");
    const filePreview = document.getElementById("filePreview");
    const btnNewMessage = document.getElementById("btn-new-message");

    if (localStorage.getItem("activeTab")) {
        const activeTab = localStorage.getItem("activeTab");
        getThreads();
        getListMessage();
        $("#ai-toolbar").find(".nav-link").removeClass("active");
        $("#ai-toolbar").find(`.nav-link[data-bs-target="#${activeTab}-pane"]`).addClass("active");
        $("#ai-content").find(`#profile-tab-pane`).removeClass("active show");
        $(`#${activeTab}-pane`).addClass("active show");
    }

    $("#home-tab").on("shown.bs.tab", function (e) {
        getThreads();
    });

    btnNewMessage.addEventListener("click", (e) => {
        e.preventDefault();
        const id = $("#home-tab").attr("data-assistant-id");
        createThread(id);
    });

    // Xử lý gửi tin nhắn
    $chatForm.on("submit", function (e) {
        e.preventDefault();
        const userMessage = $messageInput.val().trim();
        if (userMessage) {
            addMessage(userMessage, "sent"); // Thêm tin nhắn người dùng
            $messageInput.val(""); // Xóa nội dung ô nhập

            const aiContent = addMessage(
                `<div class="dot-loader">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>`,
                "received"
            ); // Tạo khung tin nhắn AI rỗng
            sendMessage(userMessage, aiContent);
        }
    });

    function createThread(assistantId = $("#home-tab").attr("data-assistant-id")) {
        $(".main-ai-overlay").show();
        fetch(`${defaultURL}/api/v1/ai/thread/create`, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ assistantId: assistantId }),
        })
            .then(async (response) => {
                if (!response.body) throw new Error("Không nhận được dữ liệu từ server");
                const data = await response.json();
                $(".main-ai-overlay").hide();
                if (data.thread_id) {
                    $("#threadId").val(data.thread_id);
                    getThreads();
                }
            })
            .catch((error) => {
                console.error("Lỗi khi xử lý stream:", error);
                addMessage("Đã xảy ra lỗi khi xử lý phản hồi.", "received");
            });
    }

    function getThreads() {
        const $threadsList = $("#threadsList");
        fetch(`${defaultURL}/api/v1/ai/thread/history`, {
            method: "GET",
            credentials: 'include', // Gửi cookie trong request
            headers: {
                "Content-Type": "application/json",
            },
        })
            .then(async (response) => {
                if (!response.body) throw new Error("Không nhận được dữ liệu từ server");
                const data = await response.json();
                if (data.threads && data.threads.length > 0) {
                    $("#info-assistant .name-assistant").text(data.assistant.name);
                    $("#threadId").val(data.thread_id);
                    // Duyệt qua danh sách threads và thêm vào ul
                    $threadsList.empty();
                    data.threads.forEach(function (thread, index) {
                        const $li = $("<li class='list-group-item d-flex justify-content-between align-items-start'>");
                        const $a = $("<a>")
                            .addClass(`dropdown-item item-thread ${thread.thread_id == data.thread_id ? "active" : ""}`)
                            .attr("href", `#${thread.thread_id}`).html(`
                            <div data-thread-id='${thread.thread_id}'>
                            <strong> Đoạn chat mới ${index + 1}</strong>
                            <div style="
                                height: 30px;
                                width: 90%;
                                font-size: 0.85rem;
                                white-space: nowrap; 
                                overflow: hidden; 
                                text-overflow: ellipsis;
                            ">
                                ${thread.first_message?.content ?? "Chưa có nội dung"}
                            </div>
                            </div>
                        `);
                        $li.append($a);
                        $threadsList.append($li);
                    });
                } else {
                    // Nếu không có threads, hiển thị thông báo
                    $threadsList.empty();
                    $threadsList.append("<li>Chưa có nội dung. Tạo mới ngay</li>");
                }
                $(".item-thread")
                    .off("click")
                    .on("click", function (e) {
                        e.preventDefault();
                        $(".main-ai-overlay").show();
                        $(".item-thread").closest(".list-group-item").removeClass("active");
                        $(this).closest(".list-group-item").addClass("active");
                        const threadId = $(this).attr("href").replace("#", "");
                        $("#threadId").val(threadId);
                        getListMessage(threadId);
                    });
            })
            .catch((error) => {
                console.error("Lỗi khi xử lý stream:", error);
                $threadsList.append("<li>Error loading threads.</li>");
            });
    }

    function getListMessage(threadId = $("#threadId").val()) {
        if (!threadId) {
            $("#chat-wrap-content").find("#chatbox").addClass("d-none");
            $("#chat-wrap-content").find("#not-thread-selected").removeClass("d-none").addClass("d-flex");
            return;
        }
        // show div chatbox
        $("#chat-wrap-content").find("#not-thread-selected").removeClass("d-flex").addClass("d-none");
        $("#chat-wrap-content").find("#chatbox").removeClass("d-none");
        $("#messageInput").attr("disabled", true);

        fetch(`${defaultURL}/api/v1/ai/messages/${threadId}`, {
            method: "GET",
            headers: {
                "Content-Type": "application/json",
            },
        })
            .then(async (response) => {
                if (!response.body) throw new Error("Không nhận được dữ liệu từ server");
                const data = await response.json();
                $(".main-ai-overlay").hide();
                if (data.messages) {
                    $("#chat-wrap-content").find("#not-thread-selected").removeClass("d-flex").addClass("d-none");
                    $("#chat-wrap-content").find("#chatbox").removeClass("d-none");
                    $("#messageInput").attr("disabled", false);
                    $chatBody.html(""); // Xóa nội dung cũ
                    data.messages.forEach((message) => {
                        if (message.role == "user") {
                            addMessage(formatGPTData(message.content[0].text.value), "sent");
                        } else {
                            addMessage(formatGPTData(message.content[0].text.value), "received");
                        }
                    });
                }
            })
            .catch((error) => {
                console.log("Lỗi khi xử lý stream:", error);
                addMessage("Đã xảy ra lỗi khi xử lý phản hồi.", "received");
            });
    }

    getListMessage();
    // Hàm thêm tin nhắn vào khung chat
    function addMessage(message, type) {
        const $messageDiv = $(`
            <div class="message-${type} mb-3 ${type === "sent" ? "text-end" : ""}">
                <div class="alert alert-${type === "sent" ? "primary" : "secondary"} d-inline-block mb-1">
                    <span class="message-content">${message}</span>
                </div>
            </div>
        `);

        $chatBody.append($messageDiv);
        $chatBody.scrollTop($chatBody.prop("scrollHeight")); // Cuộn xuống cuối khung chat
        MathJax.typeset();
        return $messageDiv.find(".message-content"); // Trả về DOM nội dung để cập nhật
    }

    function formatGPTData(data) {
        // Chuyển đổi bảng Markdown thành HTML với Bootstrap lớp
        data = data.replace(/(\|.*\|(?:\n\|[-|]+\|)+\n(?:\|.*\|(?:\n|$))*)/g, (match) => {
            let htmlTable = marked.parse(match).replace(/<\/?p>/g, ""); // Render bảng và bỏ <p>
            return htmlTable.replace("<table>", '<table class="table table-bordered">').trim();
        });

        // Chuyển đổi các mục "- **" thành danh sách in đậm
        data = data.replace(/-\s+\*\*(.*?):\*\*/g, "<li><strong>$1:</strong></li>");

        // In đậm các nội dung **...**
        data = data.replace(/\*\*(.*?)\*\*/g, "<strong>$1</strong>");

        // Chuyển đổi tiêu đề ### thành thẻ <h3> với style tùy chỉnh
        data = data.replace(/^###\s+(.+)$/gm, (_, title) => {
            return `<h3 style="font-size: 1.5rem; font-weight: bold;">${title}</h3>`;
        });

        // Thêm <br> vào các dòng không phải HTML
        data = data
            .split("\n")
            .map((line) => (line.trim().startsWith("<") ? line : `${line}<br>`))
            .join("");

        // Xử lý MathJax nếu tồn tại
        if (typeof MathJax !== "undefined") MathJax.typeset();
        return data;
    }

    // Hàm gửi tin nhắn
    function sendMessage(userMessage, aiContent = null) {
        $("#messageInput").attr("disabled", true);
        fetch(`${defaultURL}/api/v1/ai/messages/send`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
            },
            body: JSON.stringify({
                message: userMessage,
                threadId: $("#threadId").val(),
            }),
        })
            .then(async (response) => {
                if (!response.body) throw new Error("Không nhận được dữ liệu từ server");
                const data = await response.json();
                console.log(data);
                if (data.messages) {
                    $("#messageInput").attr("disabled", false);
                    if (aiContent) {
                        aiContent.closest(".message-received").remove();
                    }
                    addMessage(formatGPTData(data.messages.content[0].text.value), "received");
                }
            })
            .catch((error) => {
                console.error("Lỗi khi xử lý stream:", error);
                $("#messageInput").attr("disabled", false);
                addMessage("Đã xảy ra lỗi khi xử lý phản hồi.", "received");
            });
    }

    function loadAssistants() {
        $("#list-assistants").html(`
            <div class="d-flex w-100 h-100 align-items-center justify-content-center">
                <div class="spinner-border" role="status">
                <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        `);
        let isActiveAssistant = "";

        if (localStorage.getItem("assistantId")) {
            isActiveAssistant = localStorage.getItem("assistantId");
            console.log(isActiveAssistant);
            $("#home-tab").attr("data-assistant-id", isActiveAssistant);
        }

        fetch(`${defaultURL}/api/v1/ai/assistant/list`, {
            method: "GET",
            headers: {
                "Content-Type": "application/json",
            },
        }).then(async (response) => {
            if (!response.ok) throw new Error("Failed to fetch assistants");
            const data = await response.json();
            if (data.assistants && data.assistants.length > 0) {
                $("#home-tab").attr("disabled", false);
                $(".btn-create-assistant").attr("disabled", true);
                $(".btn-create-assistant").find(".credit").addClass("d-none");
                $(".btn-create-assistant").text("Hết lượt");

                const assistantsHtml = data.assistants
                    .map((assistant) => {
                        return `
                        <li class="list-group-item list-group-item-action d-flex justify-content-between align-items-start" data-id="${assistant.id}">
                        <div class="ms-2 me-auto">
                            <div class="fw-bold"> 
                            ${assistant.name} 
                            <span class="badge text-bg-primary rounded-pill">${assistant.temperature}</span>
                            </div>
                            <div class="fw-italic">
                            ${assistant.description}
                            </div>
                        </div>
                        <div class="btn-group" role="group">
                            <button class="btn btn-primary btn-use-ai" data-tab-id="home-tab" data-assistant-id="${assistant.id}" ${isActiveAssistant == assistant.id ? "disabled='true'" : ""}>${
                                        isActiveAssistant && isActiveAssistant == assistant.id ? "Đang kích hoạt" : "Sử dụng"
                                    }</button>
                            <button class="btn btn-warning btn-edit-ai" data-bs-toggle="modal" data-bs-target="#modifyAssistant-${assistant.id}">Sửa</button>
                            <button class="btn btn-danger btn-delete-ai" data-bs-toggle="modal" data-bs-target="#deleteAssistant-${assistant.id}">Xóa</button>
                        </div>
                        </li>
                        <div class="modal fade" id="modifyAssistant-${assistant.id}" tabindex="-1">
                            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-body">
                                <div class="mb-3">
                                    <label for="ai-name-${assistant.id}" class="form-label">Tên AI*</label>
                                    <input type="text" class="form-control" id="ai-name-${assistant.id}" value="${assistant.name}" required/>
                                </div>
                                <div class="mb-3">
                                    <label for="ai-temperature-${assistant.id}" class="form-label">Độ sáng tạo*</label>
                                    <input type="number" max="9" min="1" step="1" class="form-control" id="ai-temperature-${assistant.id}" value="${assistant.temperature}" required/>
                                </div>
                                <div class="mb-3">
                                    <label for="ai-description-${assistant.id}" class="form-label">Mô tả</label>
                                    <textarea class="form-control" id="ai-description-${assistant.id}" rows="2">${assistant.description}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="ai-instructions-${assistant.id}" class="form-label">Hướng dẫn*</label>
                                    <textarea class="form-control" id="ai-instructions-${assistant.id}" rows="4" required>${assistant.instructions}</textarea>
                                </div>
                                </div>
                                <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                <button type="button" class="btn btn-warning edit-assistants" data-id="${assistant.id}">Chỉnh sửa</button>
                                </div>
                            </div>
                            </div>
                        </div>

                        <div class="modal fade" id="deleteAssistant-${assistant.id}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-body">
                                <p>Bạn có chắc chắn muốn xoá AI này không?</p>
                                <p class="text-danger">Lưu ý: Thao tác này không thể hoàn tác.</p>
                                <div class="d-flex w-100 justify-content-end gap-1">
                                    <button type="button" class="btn btn-danger delete-assistants" data-id=${assistant.id}>Xoá</button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                </div>
                            </div>
                            </div>
                        </div>
                        `;
                    })
                    .join("");

                $("#list-assistants").html(assistantsHtml);
            } else {
                $("#home-tab").attr("disabled", true);
                $("#list-assistants").html("<li class='p-1 m-1'>Bạn chưa tạo GPT nào. Bấm nút Tạo mới để tạo.</li>");
            }
        });
    }

    loadAssistants();

    // Add event to btn
    $(".main-ai").on("click", ".btn-use-ai", function (e) {
        e.preventDefault();
        $(".main-ai-overlay").show();

        // Lấy ID của tab cần mở từ thuộc tính data-tab-id của nút
        const tabId = $(this).data("tab-id");
        const assistantId = $(this).data("assistant-id");
        console.log(tabId, assistantId);
        $(`#${tabId}`).attr("data-assistant-id", assistantId);
        $(this).attr("disabled", true);

        fetch(`${defaultURL}/api/v1/ai/assistant/${assistantId}`, {
            method: "GET",
            headers: {
                "Content-Type": "application/json",
            },
        })
            .then(async (response) => {
                if (!response.body) throw new Error("Không nhận được dữ liệu từ server");
                const data = await response.json();
                $(".main-ai-overlay").hide();
                if (data.assistant) {
                    $("#info-assistant .name-assistant").text(data.assistant.name);
                    localStorage.setItem("assistantId", data.assistant.id);
                    localStorage.setItem("activeTab", tabId);
                    getThreads();
                    getListMessage();
                    $(this).attr("disabled", false);
                    $(`#${tabId}`).tab("show");
                }
            })
            .catch((error) => {
                console.error("Lỗi khi xử lý stream:", error);
            });
    });

    $(".main-ai").on("click", ".edit-assistants", function (e) {
        const $this = $(this).attr("disabled", true);
        const id = $this.data("id");
        $(".main-ai-overlay").show();

        // Sử dụng ID duy nhất cho từng trường
        const requestData = {
            name: $(`#ai-name-${id}`).val().trim(),
            temperature: $(`#ai-temperature-${id}`).val().trim(),
            description: $(`#ai-description-${id}`).val().trim(),
            instructions: $(`#ai-instructions-${id}`).val().trim(),
        };

        fetch(`${defaultURL}/api/v1/ai/assistant/${id}`, {
            method: "PUT",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(requestData),
        })
            .then(async (response) => {
                if (!response.ok) throw new Error("Failed to update assistant");
                await response.json();
                $(".main-ai-overlay").hide();
                loadAssistants();
                $this.attr("disabled", false);
                $(".modal-backdrop").remove();
                $(`#modifyAssistant-${id}`).modal("hide");
            })
            .catch((error) => {
                console.log("Error updating assistant:", error);
                $this.attr("disabled", false);
            });
    });

    $(".main-ai").on("click", ".delete-assistants", function (e) {
        $(this).attr("disabled", true);
        const id = $(this).data("id");
        $(".main-ai-overlay").show();
        fetch(`${defaultURL}/api/v1/ai/assistant/${id}`, {
            method: "DELETE",
            headers: { "Content-Type": "application/json" },
        })
            .then(async (response) => {
                if (!response.ok) throw new Error("Failed to delete assistant");
                const data = await response.json();
                $(".main-ai-overlay").hide();
                if (data) {
                    $(this).attr("disabled", false);
                    localStorage.removeItem("assistantId");
                    $(".btn-create-assistant").attr("disabled", false);
                    $(".btn-create-assistant").find(".credit").removeClass("d-none");
                    $(".btn-create-assistant").html(`
              Tạo mới
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger credit">
                  1
                  <span class="visually-hidden">credit</span>
              </span>
            `);

                    loadAssistants();
                    $(".modal-backdrop").remove();
                }
            })
            .catch((error) => console.error("Error deleting assistant:", error));
    });

    $("#profile-tab-pane .create-assistants").on("click", function (e) {
        $(this).attr("disabled", true);
        $(".main-ai-overlay").show();
        e.preventDefault();
        const requestData = {
            name: $("#new-ai-name").val().trim(),
            temperature: $("#new-ai-temperature").val().trim(),
            description: $("#new-ai-description").val().trim(),
            instructions: $("#new-ai-instructions").val().trim(),
        };

        fetch(`${defaultURL}/api/v1/ai/assistant/create`, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(requestData),
        })
            .then(async (response) => {
                if (!response.ok) throw new Error("Failed to create assistant");
                await response.json();
                $(".main-ai-overlay").hide();
                $(this).attr("disabled", false);
                loadAssistants();
                $(".modal-backdrop").remove();
                $(`#createAssistant`).modal("hide");
            })
            .catch((error) => console.error("Error creating assistant:", error));
    });
});
