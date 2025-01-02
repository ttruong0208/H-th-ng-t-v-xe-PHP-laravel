<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Care Chat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="{{ asset_ver('css/ai-style.css') }}" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        mjx-container[jax="CHTML"][display="true"] mjx-math {
            text-wrap: initial !important;
        }
    </style>

</head>

<body class="bg-light">
    <div class="container py-5 w-100">
        <div class="row justify-content-center chat-container">
            {{-- <div class="col-md-4 col-lg-4">
                <div class="card shadow h-100">
                    <div class="card-header">
                        <div class="d-flex w-100 justify-content-between align-items-center">
                            <h5 class="mb-0">Chat History</h5>
                            <button class="btn btn-primary"><i class="fa-solid fa-plus"></i></button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="list-group">
                            <a href="#" class="list-group-item list-group-item-action active" aria-current="true">
                                <div class="d-flex w-100 justify-content-between">
                                    <h5 class="mb-1">List group item heading</h5>
                                    <small>3 days ago</small>
                                </div>
                                <p class="mb-1">Some placeholder content in a paragraph.</p>
                                <small>And some small print.</small>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h5 class="mb-1">List group item heading</h5>
                                    <small class="text-body-secondary">3 days ago</small>
                                </div>
                                <p class="mb-1">Some placeholder content in a paragraph.</p>
                                <small class="text-body-secondary">And some muted small print.</small>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h5 class="mb-1">List group item heading</h5>
                                    <small class="text-body-secondary">3 days ago</small>
                                </div>
                                <p class="mb-1">Some placeholder content in a paragraph.</p>
                                <small class="text-body-secondary">And some muted small print.</small>
                            </a>
                        </div>
                    </div>
                </div>
            </div> --}}
            <div class="col-md-12 col-lg-12">
                <div class="card shadow h-100">
                    <div class="card-header bg-primary text-white d-flex">
                        <div class="d-flex justify-content-between w-100 align-items-center">
                            <div class="d-flex align-items-center">
                                <img src="https://images.unsplash.com/photo-1633332755192-727a05c4013d?w=50&h=50" class="rounded-circle me-2" width="40" height="40" alt="Bot Avatar">
                                <h5 class="mb-0">Financy AI</h5>
                            </div>
                            <div class="d-flex align-items-center gap-1">
                                <div class="btn-group dropstart">
                                    <button type="button" class="btn btn-light btn-history" id="historyDropdown" data-bs-toggle="dropdown" aria-expanded="false">Lịch sử</button>
                                    <ul class="dropdown-menu" id="threadsList">
                                        <li>
                                            <a class="dropdown-item" href="#">
                                                <div class="spinner-border" role="status">
                                                    <span class="visually-hidden">Loading...</span>
                                                </div>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <button type="button" class="btn btn-light btn-create">Tạo mới</button>
                            </div>
                        </div>
                    </div>
                    {{-- {{ dd($messages) }} --}}
                    <div class="card-body chat-body" id="chatBody">
                    </div>
                    <div class="card-footer bg-white chat-input">
                        <form id="chatForm" class="d-flex flex-column">
                            <div id="filePreview" class="mb-2"></div> <!-- Nơi hiển thị tên file -->
                            <input type="hidden" id="threadId" value="{{ $threadId }}">
                            <div class="input-group">
                                <input type="text" class="form-control" id="messageInput" placeholder="Type your message..." aria-label="Type your message">
                                <label class="btn btn-outline-secondary" for="fileInput">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-paperclip" viewBox="0 0 16 16">
                                        <path d="M4.5 3a2.5 2.5 0 0 1 5 0v9a1.5 1.5 0 0 1-3 0V5a.5.5 0 0 1 1 0v7a.5.5 0 0 0 1 0V3a1.5 1.5 0 1 0-3 0v9a2.5 2.5 0 0 0 5 0V5a.5.5 0 0 1 1 0v7a3.5 3.5 0 1 1-7 0V3z" />
                                    </svg>
                                </label>
                                <input type="file" id="fileInput" class="d-none" accept="image/*,.pdf,.doc,.docx">
                                <button type="submit" class="btn btn-primary d-flex align-items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-send" viewBox="0 0 16 16">
                                        <path d="M15.854.146a.5.5 0 0 1 .11.54l-5.819 14.547a.75.75 0 0 1-1.329.124l-3.178-4.995L.643 7.184a.75.75 0 0 1 .124-1.33L15.314.037a.5.5 0 0 1 .54.11ZM6.636 10.07l2.761 4.338L14.13 2.576 6.636 10.07Zm6.787-8.201L1.591 6.602l4.339 2.76 7.494-7.493Z" />
                                    </svg>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/markdown/lib/markdown.min.js"></script>


    <script>
        $(document).ready(function() {
            const $chatForm = $('#chatForm');
            const $messageInput = $('#messageInput');
            const $chatBody = $('#chatBody');
            $chatBody.scrollTop($chatBody.prop('scrollHeight'));
            const fileInput = document.getElementById("fileInput");
            const filePreview = document.getElementById("filePreview");

            function removeFile() {
                fileInput.value = ""; // Reset file input
                filePreview.innerHTML = ""; // Xóa hiển thị file
            }

            fileInput.addEventListener("change", () => {
                filePreview.innerHTML = ""; // Xóa nội dung cũ
                const file = fileInput.files[0];
                if (file) {
                    const fileInfo = document.createElement("div");
                    fileInfo.className = "alert alert-info d-flex justify-content-between align-items-center";
                    fileInfo.innerHTML = `
                        <span>${file.name}</span>
                        <button type="button" class="btn-close" aria-label="Close" onclick="removeFile()"></button>
                    `;
                    filePreview.appendChild(fileInfo);
                }
            });

            $('#historyDropdown').on('show.bs.dropdown', function() {
                getThreads();
            });

            $('#historyDropdown').on('hide.bs.dropdown', function() {
                $("#threadsList").html(`
                <li>
                    <a class="dropdown-item" href="#">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </a>
                </li>`);
            });

            $('.btn-create').on('click', function() {
                createThread();
            });

            function createThread() {
                fetch('/ai-financy/create-message', {
                        method: 'GET',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        },
                    })
                    .then(async (response) => {
                        if (!response.body) throw new Error('Không nhận được dữ liệu từ server');
                        const data = await response.json();
                        if (data.threadId) window.location.reload();
                    })
                    .catch((error) => {
                        console.error('Lỗi khi xử lý stream:', error);
                        addMessage('Đã xảy ra lỗi khi xử lý phản hồi.', 'received');
                    });
            }

            function getThreads() {
                const $threadsList = $("#threadsList");
                fetch('/ai-financy/history', {
                        method: 'GET',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        },
                    })
                    .then(async (response) => {
                        if (!response.body) throw new Error('Không nhận được dữ liệu từ server');
                        const data = await response.json();
                        if (data.threads && data.threads.length > 0) {
                            // Duyệt qua danh sách threads và thêm vào ul
                            $threadsList.empty();
                            data.threads.forEach(function(thread) {
                                const $li = $("<li>");
                                const $a = $("<a>")
                                    .addClass(`dropdown-item item-thread ${thread.thread_id == $('#threadId').val() ? 'active' : ''}`)
                                    .attr("href", `#${thread.thread_id}`)
                                    .html(`
                                    <div>
                                        <strong>${thread.thread_id}</strong>
                                        <div style="
                                            width: 300px;
                                            font-size: 0.85rem;
                                            color: #555;
                                            white-space: nowrap; 
                                            overflow: hidden; 
                                            text-overflow: ellipsis;
                                        ">
                                            ${thread.first_message.content ?? "Chưa có nội dung"}
                                        </div>
                                    </div>
                                `);
                                $li.append($a);
                                $threadsList.append($li);
                            });
                        } else {
                            // Nếu không có threads, hiển thị thông báo
                            $threadsList.append('<li>No threads found.</li>');
                        }
                        $('.item-thread').off('click').on('click', function(e) {
                            e.preventDefault();
                            const threadId = $(this).attr('href').replace('#', '');
                            $('#threadId').val(threadId);
                            getListMessage();
                        });
                    })
                    .catch((error) => {
                        console.error('Lỗi khi xử lý stream:', error);
                        $threadsList.append('<li>Error loading threads.</li>');
                    });
            }

            function getListMessage(threadId = $('#threadId').val()) {
                $chatBody.html('<div class="message-received mb-3 text-center">Đang tải lịch sử tin nhắn . . .</div>');
                fetch(`/ai-financy/list-message/${threadId}`, {
                        method: 'GET',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        }
                    })
                    .then(async (response) => {
                        if (!response.body) throw new Error('Không nhận được dữ liệu từ server');
                        const data = await response.json();
                        console.log(data);
                        if (data.messages) {
                            $chatBody.empty();
                            data.messages.forEach(message => {
                                if (message.role == 'user') {
                                    addMessage(formatGPTData(message.content[0].text.value), 'sent');
                                } else {
                                    addMessage(formatGPTData(message.content[0].text.value), 'received');
                                }
                            });
                        }
                    })
                    .catch((error) => {
                        console.error('Lỗi khi xử lý stream:', error);
                        addMessage('Đã xảy ra lỗi khi xử lý phản hồi.', 'received');
                    });
            }

            getListMessage();
            // Hàm thêm tin nhắn vào khung chat
            function addMessage(message, type) {
                const $messageDiv = $(`
                    <div class="message-${type} mb-3 ${type === 'sent' ? 'text-end' : ''}">
                        <div class="alert alert-${type === 'sent' ? 'primary' : 'secondary'} d-inline-block mb-1">
                            <span class="message-content">${message}</span>
                        </div>
                    </div>
                `);

                $chatBody.append($messageDiv);
                $chatBody.scrollTop($chatBody.prop('scrollHeight')); // Cuộn xuống cuối khung chat
                return $messageDiv.find('.message-content'); // Trả về DOM nội dung để cập nhật
            }

            // Xử lý gửi tin nhắn
            $chatForm.on('submit', function(e) {
                e.preventDefault();
                const userMessage = $messageInput.val().trim();
                if (userMessage) {
                    addMessage(userMessage, 'sent'); // Thêm tin nhắn người dùng
                    $messageInput.val(''); // Xóa nội dung ô nhập

                    const aiContent = addMessage('Đang phân tích . . .', 'received'); // Tạo khung tin nhắn AI rỗng
                    fetchStream(userMessage, aiContent); // Gửi tin nhắn đến API và nhận phản hồi
                }
            });

            function formatGPTData(data) {
                // Chuyển đổi bảng Markdown thành HTML với Bootstrap lớp
                data = data.replace(/(\|.*\|(?:\n\|[-|]+\|)+\n(?:\|.*\|(?:\n|$))*)/g, (match) => {
                    let htmlTable = marked.parse(match).replace(/<\/?p>/g, ''); // Render bảng và bỏ <p>
                    return htmlTable.replace('<table>', '<table class="table table-bordered">').trim();
                });

                // Chuyển đổi các mục "- **" thành danh sách in đậm
                data = data.replace(/-\s+\*\*(.*?):\*\*/g, '<li><strong>$1:</strong></li>');

                // In đậm các nội dung **...**
                data = data.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');

                // Chuyển đổi tiêu đề ### thành thẻ <h3> với style tùy chỉnh
                data = data.replace(/^###\s+(.+)$/gm, (_, title) => {
                    return `<h3 style="font-size: 1.5rem; font-weight: bold;">${title}</h3>`;
                });

                // Thêm <br> vào các dòng không phải HTML
                data = data
                    .split('\n')
                    .map((line) => (line.trim().startsWith('<') ? line : `${line}<br>`))
                    .join('');

                // Xử lý MathJax nếu tồn tại
                if (typeof MathJax !== 'undefined') MathJax.typeset();

                return data;
            }

            // Hàm xử lý stream
            function fetchStream(userMessage, aiContent = null) {
                fetch('/ai-financy/send-message', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        },
                        body: JSON.stringify({
                            message: userMessage,
                            threadId: $('#threadId').val(),
                        }),
                    })
                    .then(async (response) => {
                        if (!response.body) throw new Error('Không nhận được dữ liệu từ server');
                        const data = await response.json();
                        console.log(data);
                        if (data.messages) {
                            if (aiContent) {
                                aiContent.closest('.message-received').remove();
                            }
                            addMessage(formatGPTData(data.messages.content[0].text.value), 'received');
                        }
                    })
                    .catch((error) => {
                        console.error('Lỗi khi xử lý stream:', error);
                        addMessage('Đã xảy ra lỗi khi xử lý phản hồi.', 'received');
                    });
            }
        });
    </script>
</body>

</html>
