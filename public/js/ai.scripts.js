const defaultURL = `${window.location.origin ?? "http://localhost:8000"}`;

$(document).ready(function () {
  const fileIcons = {
    "application/pdf": "fa-file-pdf",
    "application/msword": "fa-file-word",
    "application/vnd.openxmlformats-officedocument.wordprocessingml.document": "fa-file-word",
    "application/vnd.ms-excel": "fa-file-excel",
    "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet": "fa-file-excel",
    "text/csv": "fa-file-csv",
    "application/csv": "fa-file-csv",
    "text/x-csv": "fa-file-csv",
    "application/x-csv": "fa-file-csv",
    image: "fa-file-image",
  };

  let selectedFiles = new Map();

  $("#fileInput").change(function (e) {
    handleFiles(e.target.files);
    $(this).val(""); // Reset input to allow selecting same file again
  });

  function handleFiles(files) {
    $.each(files, function (i, file) {
      const fileId = Date.now() + "_" + i;
      selectedFiles.set(fileId, file);
      previewFile(file, fileId);
      uploadFile(file, fileId);
    });
  }

  function previewFile(file, fileId) {
    const $preview = $(`
          <div class="file-preview-item" data-id="${fileId}">
              <div class="file-icon">
                  ${file.type.startsWith("image/") ? `<img src="${URL.createObjectURL(file)}" alt="${file.name}">` : `<i class="fa-solid ${fileIcons[file.type] || "fa-file"}"></i>`}
              </div>
              <div class="d-flex flex-column ms-1 me-1 file-preview-content">
                <div class="file-name">${file.name}</div>
                 <div class="file-status">
                  <div class="progress upload-progress" role="progressbar" aria-label="Basic example" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar progress-text" style="width: 0%"></div>
                  </div>
                  <i class="fa-solid fa-check text-success d-none"></i>
                  <i class="fa-solid fa-xmark text-danger d-none"></i>
              </div>
              </div>
              <div class="remove-file">
                  <i class="fa-solid fa-times"></i>
              </div>
          </div>
      `);

    $(".file-preview-container").removeClass("d-none").append($preview);

    $preview.find(".remove-file").click(async function () {
      const fileId = $(this).closest(".file-preview-item")?.attr("data-file-id");
      const id = $(this).closest(".file-preview-item")?.attr("data-id");
      const success = await deleteFile(fileId, id, $preview);
      if (!success) {
        alert("Failed to delete file. Please try again.");
      }
    });
  }

  async function deleteFile(fileId, id, $preview) {
    try {
      if (fileId && id) {
        const response = await fetch(`/api/v1/ai/files/${fileId}`, {
          method: "DELETE",
          headers: {
            "Content-Type": "application/json",
            Authorization: `Bearer ${token}`, // Thêm token vào header
          },
        });

        if (!response.ok) {
          throw new Error("Failed to delete file");
        }
      }

      // Remove from storage and UI
      selectedFiles.delete(id);
      $preview.remove();

      // Hide container if no files
      if (selectedFiles.size === 0) {
        $(".file-preview-container").addClass("d-none");
      }

      return true;
    } catch (error) {
      console.error("Delete file error:", error);
      return false;
    }
  }

  let uploadedFileIds = [];
  console.log(uploadedFileIds);

  function trackUploadProgress(xhr, fileId) {
    xhr.upload.addEventListener("progress", (evt) => {
      if (evt.lengthComputable) {
        const percent = Math.round((evt.loaded / evt.total) * 100);
        updateProgressUI(fileId, percent);
      }
    });
  }

  function updateProgressUI(fileId, percent) {
    $(`.file-preview-item[data-id="${fileId}"]`).find(".progress-bar").css("width", `${percent}%`).text(`${percent}%`);
  }

  function handleUploadResponse(xhr, file, fileId) {
    const result = JSON.parse(xhr.responseText);
    if (result?.data?.id) {
      uploadedFileIds.push({ id: result.data.id, type: file.type });
      updateUploadStatus(fileId, "success", result.data.id);
      return result;
    }
    throw new Error("Invalid response format");
  }

  async function uploadFile(file, fileId) {
    if (!file || !fileId) throw new Error("Missing required parameters");

    const formData = new FormData();
    formData.append("file", file);

    try {
      $("#messageInput").attr("disabled", true);

      return await new Promise((resolve, reject) => {
        const xhr = new XMLHttpRequest();

        trackUploadProgress(xhr, fileId);

        xhr.onload = () => {
          try {
            if (xhr.status === 200) {
              resolve(handleUploadResponse(xhr, file, fileId));
            } else {
              throw new Error("Upload failed");
            }
          } catch (error) {
            reject(error);
          }
        };

        xhr.onerror = () => reject(new Error("Network error"));

        xhr.open("POST", "/api/v1/ai/files/upload");
        xhr.setRequestHeader("Authorization", `Bearer ${token}`);
        xhr.send(formData);
      });
    } catch (error) {
      updateUploadStatus(fileId, "error");
      throw error;
    } finally {
      $("#messageInput").removeAttr("disabled");
    }
  }

  function updateUploadStatus(fileId, status, id = null) {
    const $preview = $(`.file-preview-item[data-id="${fileId}"]`);
    const $progress = $preview.find(".upload-progress");
    const $success = $preview.find(".fa-check");
    const $error = $preview.find(".fa-xmark");

    $progress.addClass("d-none");

    if (status === "success") {
      if (id) $preview.attr("data-file-id", id);
      $success.removeClass("d-none");
    } else {
      $error.removeClass("d-none");
    }
  }

  let activeDownloadControllers = []; // Array to track ongoing download AbortControllers
  const CACHE_DURATION = 8 * 60 * 60 * 1000;

  async function handleFileDownload(fileId, targetElement) {
    try {
      const cacheName = "filechat-cache"; // Define a cache name
      const cache = await caches.open(cacheName); // Open or create cache

      // Check if the file is already cached
      const cachedResponse = await cache.match(`/api/v1/ai/files/${fileId}/download`);
      if (cachedResponse) {
        const cachedTime = new Date(cachedResponse.headers.get("Date")).getTime() || 0;
        const now = Date.now();

        if (now - cachedTime < CACHE_DURATION) {
          // If cached, use the cached response
          const blob = await cachedResponse.blob();
          const contentType = cachedResponse.headers.get("Content-Type");
          if (contentType.startsWith("image/")) {
            const imageUrl = URL.createObjectURL(blob);
            $(targetElement).html(`<img src="${imageUrl}" alt="Image">`);
          } else {
            const fileName = cachedResponse.headers.get("Content-Disposition")?.split(";")[1]?.split("=")[1] || `file_${fileId}`;
            const url = URL.createObjectURL(blob);
            $(targetElement).html(`
                  <div>
                    ${fileName}
                    <a href="${url}" download="${fileName}" class="download-link"><i class="fa-solid fa-download"></i></a>
                  </div>
                `);
          }
          return; // Exit function after serving from cache
        } else {
          // Delete expired cache
          await cache.delete(`/api/v1/ai/files/${fileId}/download`);
        }
      }

      // If not cached, fetch from server
      const downloadController = new AbortController();
      activeDownloadControllers.push(downloadController); // Track the controller
      const signal = downloadController.signal;

      const response = await fetch(`/api/v1/ai/files/${fileId}/download`, {
        method: "GET",
        headers: {
          Authorization: `Bearer ${token}`,
        },
        signal,
      });
      if (!response.ok) {
        throw new Error("Failed to download file");
      }

      // Cache the response for future use
      await cache.put(`/api/v1/ai/files/${fileId}/download`, response.clone());

      // Handle the file response
      const blob = await response.blob();
      const contentType = response.headers.get("Content-Type");
      if (contentType.startsWith("image/")) {
        const imageUrl = URL.createObjectURL(blob);
        $(targetElement).html(`<img src="${imageUrl}" alt="Image">`);
      } else {
        const fileName = response.headers.get("Content-Disposition")?.split(";")[1]?.split("=")[1] || `file_${fileId}`;
        const url = URL.createObjectURL(blob);
        $(targetElement).html(`
              <div>
                ${fileName}
                <a href="${url}" download="${fileName}" class="download-link"><i class="fa-solid fa-download"></i></a>
              </div>
            `);
      }
    } catch (error) {
      if (error.name === "AbortError") {
        console.warn("Download request was aborted.");
      } else {
        console.error("Error handling file:", error);
        $(targetElement).html(`<p class="error">File bị lỗi!</p>`);
      }
    }
  }

  $(".main-ai-overlay").hide();
  const $chatForm = $("#chatForm");
  const $messageInput = $("#messageInput");
  const $chatBody = $("#chatBody");
  $chatBody.scrollTop($chatBody.prop("scrollHeight"));
  const btnNewMessage = document.getElementById("btn-new-message");

  if (localStorage.getItem("activeTab")) {
    const activeTab = localStorage.getItem("activeTab");
    const assistantId = localStorage.getItem("assistantId");
    getThreads(assistantId ?? "");
    $("#ai-toolbar").find(".nav-link").removeClass("active");
    $("#ai-toolbar").find(`.nav-link[data-bs-target="#${activeTab}-pane"]`).addClass("active");
    $("#ai-content").find(`#profile-tab-pane`).removeClass("active show");
    $(`#${activeTab}-pane`).addClass("active show");
  }

  let isLoading = false;
  let lastMessageId = null;
  let limitMessage = 0;
  $("#chatBody").on("scroll", function () {
    if ($(this).children().length > 1 && limitMessage >= 10) {
      lastMessageId = $(this).attr("data-message-id");
      let threadId = $("#threadId").val();
      if ($(this).scrollTop() === 0 && !isLoading) {
        isLoading = true;

        // Add loading indicator
        const $loader = $('<div class="text-center mb-2 loading-messages">Đang tải...</div>');
        $(this).prepend($loader);

        // Calculate current scroll height
        const currentHeight = $(this).prop("scrollHeight");

        fetch(`/api/v1/ai/messages/${threadId}?after=${lastMessageId}`, {
          headers: {
            Authorization: `Bearer ${token}`,
          },
        })
          .then((response) => response.json())
          .then((data) => {
            $loader.remove();

            if (data.messages && data.messages.length > 0) {
              // Update last message ID for next pagination
              lastMessageId = data.messages[data.messages.length - 1].id;
              $(this).attr("data-message-id", lastMessageId);
              limitMessage = data.messages.length;
              // Add messages in reverse order
              data.messages.forEach((message) => {
                // Nếu có file đính kèm (attachments)
                if (message.attachments.length > 0) {
                  if (message.role == "user") {
                    message.attachments.forEach(async (attachment) => {
                      addMessage(
                        `
                      <div class="d-flex w-100 h-100" id="file-sent-${attachment.file_id}">
                        <div class="dot-loader">
                          <span></span>
                          <span></span>
                          <span></span>
                        </div>
                      </div>
                      `,
                        "sent",
                        [],
                        message,
                        "prepend"
                      );
                      // Thêm liên kết tải ảnh
                      await handleFileDownload(attachment.file_id, "#file-sent-" + attachment.file_id);
                    });
                  } else {
                    message.attachments.forEach(async (attachment) => {
                      addMessage(
                        `
                      <div class="d-flex w-100 h-100" id="file-ai-received-${attachment.file_id}">
                        <div class="dot-loader">
                          <span></span>
                          <span></span>
                          <span></span>
                        </div>
                      </div>
                      `,
                        "received",
                        [],
                        message,
                        "prepend"
                      );
                      // Thêm liên kết tải ảnh
                      await handleFileDownload(attachment.file_id, "#file-ai-received-" + attachment.file_id);
                    });
                  }
                }

                if (message.role == "user") {
                  message.content.forEach(async (content) => {
                    if (content.type == "text") {
                      addMessage(formatGPTData(content.text.value), "sent", [], message, "prepend");
                    } else if (content.type == "image_file") {
                      // Thêm liên kết tải ảnh
                      addMessage(
                        `
                      <div>
                        <div class="d-flex w-100 h-100" id="preview-${content.image_file.file_id}">
                          <div class="img-preview d-flex justify-content-center align-items-center">
                              <div class="spinner-border" role="status">
                                <span class="visually-hidden">Loading...</span>
                              </div>
                          </div>
                        </div>
                        <a href="#" class="download-img" data-file-id="${content.image_file.file_id}"><i class="fa-solid fa-download"></i></a>
                      </div>
                      `,
                        "sent",
                        [],
                        message,
                        "prepend"
                      );
                      await handleFileDownload(content.image_file.file_id, "#preview-" + content.image_file.file_id);
                    }
                  });
                } else {
                  message.content.reverse().forEach(async (content) => {
                    if (content.type == "text") {
                      addMessage(formatGPTData(content.text.value), "received", [], message, "prepend");
                    } else if (content.type == "image_file") {
                      // Thêm liên kết tải ảnh
                      addMessage(
                        `
                      <div>
                        <div class="d-flex w-100 h-100" id="preview-ai-received-${content.image_file.file_id}">
                          <div class="img-preview d-flex justify-content-center align-items-center">
                              <div class="spinner-border" role="status">
                                <span class="visually-hidden">Loading...</span>
                              </div>
                          </div>
                        </div>
                        <a href="#" class="download-img" data-file-id="${content.image_file.file_id}">Tải về</a>
                      </div>
                      `,
                        "received",
                        [],
                        message,
                        "prepend"
                      );
                      await handleFileDownload(content.image_file.file_id, "#preview-ai-received-" + content.image_file.file_id);
                    }
                  });
                }
              });

              // Maintain scroll position
              const newHeight = $(this).prop("scrollHeight");
              $(this).scrollTop(newHeight - currentHeight);
            } else {
              limitMessage = 0;
            }
          })
          .catch((error) => {
            console.error("Error loading messages:", error);
            $loader.remove();
          })
          .finally(() => {
            isLoading = false;
          });
      }
    }
  });

  btnNewMessage.addEventListener("click", (e) => {
    e.preventDefault();
    const id = $("#home-tab").attr("data-assistant-id");
    createThread(id);
  });

  // Xử lý gửi tin nhắn
  $chatForm.on("submit", async function (e) {
    e.preventDefault();
    const userMessage = $messageInput.val().trim();
    if (userMessage === "") return $messageInput.focus();
    if (userMessage || uploadedFileIds.length > 0) {
      // Add user message with attachments if any
      const files = Array.from(selectedFiles.values()).map((file) => ({
        name: file.name,
        type: file.type,
        url: URL.createObjectURL(file),
      }));

      addMessage(userMessage, "sent");
      if (files.length > 0) {
        addMessage("", "sent", files);
      }

      // Clear input and files
      $messageInput.val("");
      selectedFiles = new Map();
      $(".file-preview-container").empty().addClass("d-none");

      // Show AI loading message
      const aiContent = addMessage(
        `<div class="dot-loader">
                <span></span>
                <span></span>
                <span></span>
            </div>`,
        "received"
      );

      // Send message with file IDs
      sendMessage(userMessage, aiContent, uploadedFileIds);

      // Reset uploaded file IDs
      uploadedFileIds = [];
    }
  });

  function deleteThread(threadId = $("#threadId").val()) {
    let assistantId = $("#home-tab").attr("data-assistant-id");
    $(".main-ai-overlay").show();
    fetch(`${defaultURL}/api/v1/ai/thread/${threadId}`, {
      method: "DELETE",
      headers: {
        "Content-Type": "application/json",
        Authorization: `Bearer ${token}`, // Thêm token vào header
      },
    })
      .then(async (response) => {
        if (!response.body) throw new Error("Không nhận được dữ liệu từ server");
        const data = await response.json();
        if (data) {
          $(".main-ai-overlay").hide();
          getThreads(assistantId);
        }
      })
      .catch((error) => {
        console.error("Lỗi khi xoá thread:", error);
      });
  }

  function createThread(assistantId = $("#home-tab").attr("data-assistant-id")) {
    $(".main-ai-overlay").show();
    fetch(`${defaultURL}/api/v1/ai/thread/create`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Authorization: `Bearer ${token}`, // Thêm token vào header
      },
      body: JSON.stringify({ assistantId: assistantId }),
    })
      .then(async (response) => {
        if (!response.body) throw new Error("Không nhận được dữ liệu từ server");
        const data = await response.json();
        if (data.thread_id) {
          $("#threadId").val(data.thread_id);
          getThreads(assistantId);
        }
      })
      .catch((error) => {
        console.error("Lỗi khi xử lý stream:", error);
        addMessage("Đã xảy ra lỗi khi xử lý phản hồi.", "received");
      });
  }
  // Scroll chat container into view
  $(".div-left-ai").animate(
    {
      scrollTop: $(".input-group").offset().top + $(".div-left-ai").scrollTop()
    },
    {
      duration: 500,
      complete: function() {
        // Ensure input area is visible in viewport
        $(".input-group")[0].scrollIntoView({
          behavior: "smooth",
          block: "end"
        });
      }
    }
  );

  async function getThreads(assistantId = "") {
    const $threadsList = $("#threadsList");
    $threadsList.html(`
      <div class="d-flex w-100 h-100 align-items-center justify-content-center mt-2">
          <div class="spinner-border" role="status">
              <span class="visually-hidden">Loading...</span>
          </div>
      </div>
      `);
    fetch(`${defaultURL}/api/v1/ai/thread/history?assistant_id=${assistantId}`, {
      method: "GET",
      headers: {
        "Content-Type": "application/json",
        Authorization: `Bearer ${token}`, // Thêm token vào header
      },
    })
      .then(async (response) => {
        if (!response.body) throw new Error("Không nhận được dữ liệu từ server");
        const data = await response.json();
        if (data.threads && data.threads.length > 0) {
          $("#info-assistant .name-assistant").text(data.assistant.name);
          $("#threadId").val(data.threads[data.threads.length - 1].thread_id);
          $threadsList.empty();
          data.threads.forEach(function (thread, index) {
            let contentMess = "";
            if (thread.first_message != null) {
              let contents = JSON.parse(thread.first_message.content);
              contents.map((val) => {
                if (val.type == "text") {
                  contentMess += val.text.value;
                } else if (val.type == "image_file") {
                  contentMess += "Hình ảnh";
                }
              });
            } else {
              contentMess = "Chào bạn! Tôi có thể giúp gì cho bạn?";
            }

            const $li = $("<li class='list-group-item d-flex justify-content-between align-items-start li-thread'>");
            const $a = $("<a>")
              .addClass(`dropdown-item item-thread ${thread.thread_id == data.thread_id ? "active" : ""}`)
              .attr("href", `#${thread.thread_id}`).html(`
                <div data-thread-id='${thread.thread_id}'>
                <strong class="title-mb-thread"> Chat ${index + 1} </strong>
                <strong class="title-thread"> Đoạn chat mới ${index + 1}</strong>
                <div class="des-thread" style="
                  height: 30px;
                  width: 90%;
                  font-size: 0.85rem;
                  white-space: nowrap; 
                  overflow: hidden; 
                  text-overflow: ellipsis;
                ">
                  ${contentMess ?? "Chào bạn! Tôi có thể giúp gì cho bạn?"}
                </div>
                </div>
              `);
            const $deleteBtn = $("<button>")
              .addClass("btn btn-outline-danger btn-sm btn-delete-thread")
              .html(`<i class="fa-solid fa-xmark"></i>`)
              .attr("title", "Xoá đoạn chat")
              .click(function () {
                deleteThread(thread.thread_id);
              });
            $li.append($a).append($deleteBtn);
            $threadsList.append($li);
            $(".main-ai-overlay").hide();
          });
        } else {
          // Nếu không có threads, hiển thị thông báo
          $threadsList.empty();
          $threadsList.append("<li>Chưa có nội dung. Tạo mới ngay</li>");
        }
        $("#chat-wrap-content").find("#not-thread-selected").removeClass("d-none").addClass("d-flex");
        const $firstThread = $(".item-thread").last();
        if ($firstThread.length) {
          $firstThread.trigger("click");
        }``
        return true;
      })
      .catch((error) => {
        console.error("Lỗi khi xử lý stream:", error);
        $threadsList.append("<li>Error loading threads.</li>");
        return false;
      });
  }

  // Add event listener for thread selection
  $(".main-ai").on("click", ".item-thread", function (e) {
    e.preventDefault();

    // Abort all ongoing download fetch requests
    activeDownloadControllers.forEach((controller) => controller.abort());
    activeDownloadControllers = []; // Reset the controllers array

    $(".main-ai-overlay").show();
    $(".item-thread").closest(".list-group-item").removeClass("active");
    $(this).closest(".list-group-item").addClass("active");

    // Get thread ID
    let threadId = $(this).attr("href").replace("#", "");
    $("#threadId").val(threadId);

    // Fetch thread messages
    getListMessage(threadId);
  });

  function getListMessage(threadId = $("#threadId").val()) {
    if (!threadId) {
      $("#chat-wrap-content").find("#chatbox").addClass("d-none");
      $("#chat-wrap-content").find("#not-thread-selected").removeClass("d-none").addClass("d-flex");
      return;
    }
    // show div chatbox
    $("#chat-wrap-content").find("#not-thread-selected").removeClass("d-flex").addClass("d-none");
    $("#chat-wrap-content").find("#chatbox").removeClass("d-none");
    $("#chat-wrap-content").find("#chatBody").attr("data-message-id", "");
    $("#chat-wrap-content").find("#chatBody").html(`
      <div class="d-flex h-100 w-100 justify-content-center align-items-center">
        <div class="spinner-border text-danger" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
      </div>`);
    // $("#messageInput").attr("disabled", true);

    fetch(`${defaultURL}/api/v1/ai/messages/${threadId}`, {
      method: "GET",
      headers: {
        "Content-Type": "application/json",
        Authorization: `Bearer ${token}`, // Thêm token vào header
      },
    })
      .then(async (response) => {
        if (!response.body) throw new Error("Không nhận được dữ liệu từ server");
        const data = await response.json();
        $(".main-ai-overlay").hide();
        if (data.messages.length > 0) {
          limitMessage = data.messages.length;
          $("#messageInput").removeAttr("disabled");
          $chatBody.html(""); // Xóa nội dung cũ
          console.log(data.messages);
          // Thêm nội dung, có hình ảnh
          const firstMessage = data.messages[data.messages.length - 1];
          $("#chatBody").attr("data-message-id", firstMessage.id);
          data.messages.reverse().forEach((message) => {
            if (message.role == "user") {
              message.content.forEach(async (content) => {
                if (content.type == "text") {
                  addMessage(formatGPTData(content.text.value), "sent", [], message);
                } else if (content.type == "image_file") {
                  // Thêm liên kết tải ảnh
                  addMessage(
                    `
                    <div>
                      <div class="d-flex w-100 h-100" id="preview-${content.image_file.file_id}">
                        <div class="img-preview d-flex justify-content-center align-items-center">
                            <div class="spinner-border" role="status">
                              <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                      </div>
                      <a href="#" class="download-img" data-file-id="${content.image_file.file_id}">Tải về</a>
                    </div>
                    `,
                    "sent"
                  );
                  await handleFileDownload(content.image_file.file_id, "#preview-" + content.image_file.file_id);
                }
              });
            } else {
              message.content.forEach(async (content) => {
                if (content.type == "text") {
                  addMessage(formatGPTData(content.text.value), "received", [], message);
                } else if (content.type == "image_file") {
                  // Thêm liên kết tải ảnh
                  addMessage(
                    `
                    <div>
                      <div class="d-flex w-100 h-100" id="preview-ai-received-${content.image_file.file_id}">
                        <div class="img-preview d-flex justify-content-center align-items-center">
                            <div class="spinner-border" role="status">
                              <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                      </div>
                      <a href="#" class="download-img" data-file-id="${content.image_file.file_id}">Tải về</a>
                    </div>
                    `,
                    "received"
                  );
                  await handleFileDownload(content.image_file.file_id, "#preview-ai-received-" + content.image_file.file_id);
                }
              });
            }

            // Nếu có file đính kèm (attachments)
            if (message.attachments.length > 0) {
              if (message.role == "user") {
                message.attachments.forEach(async (attachment) => {
                  addMessage(
                    `
                    <div class="d-flex w-100 h-100" id="file-sent-${attachment.file_id}">
                      <div class="dot-loader">
                        <span></span>
                        <span></span>
                        <span></span>
                      </div>
                    </div>
                    `,
                    "sent"
                  );
                  // Thêm liên kết tải ảnh
                  await handleFileDownload(attachment.file_id, "#file-sent-" + attachment.file_id);
                });
              } else {
                message.attachments.forEach(async (attachment) => {
                  console.log(attachment);

                  addMessage(
                    `
                    <div class="d-flex w-100 h-100" id="file-ai-received-${attachment.file_id}">
                      <div class="dot-loader">
                        <span></span>
                        <span></span>
                        <span></span>
                      </div>
                    </div>
                    `,
                    "received"
                  );
                  // Thêm liên kết tải ảnh
                  await handleFileDownload(attachment.file_id, "#file-ai-received-" + attachment.file_id);
                });
              }
            }
          });
        } else {
          $("#messageInput").removeAttr("disabled");
          $chatBody.html(""); // Xóa nội dung cũ
          addMessage("Chào bạn! Tôi có thể giúp gì cho bạn?", "received");
        }
      })
      .catch((error) => {
        console.log("Lỗi khi xử lý stream:", error);
        addMessage("Đã xảy ra lỗi khi xử lý phản hồi.", "received");
      });
  }

  // Hàm thêm tin nhắn vào khung chat
  function addMessage(message, type, attachments = [], data = [], render = "append") {
    const renderAttachments = (files) => {
      return files
        .map((file) => {
          if (file.type?.startsWith("image/")) {
            return `
                    <div class="message-attachment image-attachment">
                        <img src="${file.url}" alt="${file.name}" class="img-fluid rounded" style="max-width: 200px"/>
                    </div>`;
          }
          return `
                <div class="message-attachment file-attachment">
                    <div class="d-flex align-items-center p-2 border rounded">
                        <i class="fa-solid ${fileIcons[file.type]} me-2"></i>
                        <span class="file-name">${file.name}</span>
                    </div>
                </div>`;
        })
        .join("");
    };

    const $messageDiv = $(`
        <div class="message-${type} mb-3 ${type === "sent" ? "text-end" : ""}" data-id="${data?.id}">
            <div class="alert alert-${type === "sent" ? "primary" : "secondary"} d-inline-block mb-1">
                <div class="message-content">${message}</div>
                ${
                  attachments.length
                    ? `
                    <div class="message-attachments mt-2">
                        ${renderAttachments(attachments)}
                    </div>
                `
                    : ""
                }
            </div>
        </div>
    `);

    if (render === "append") {
      $chatBody.append($messageDiv);
      $chatBody.scrollTop($chatBody.prop("scrollHeight"));
    } else {
      $chatBody.prepend($messageDiv);
    }
    MathJax.typeset();
    return $messageDiv.find(".message-content");
  }

  function formatGPTData(data) {
    // Render Markdown [Download
    data = data.replace(/\[Download.*?\]\(sandbox:\/.*?\)/g, "");

    // Convert Markdown tables to HTML with Bootstrap classes
    data = data.replace(/(\|.*\|(?:\n\|[-|]+\|)+\n(?:\|.*\|(?:\n|$))*)/g, (match) => {
      let htmlTable = marked.parse(match).replace(/<\/?p>/g, "");
      return htmlTable.replace("<table>", '<table class="table table-bordered">').trim();
    });

    // Convert "- **" items to bold list
    data = data.replace(/-\s+\*\*(.*?):\*\*/g, "<li><strong>$1:</strong></li>");

    // Bold **...** content
    data = data.replace(/\*\*(.*?)\*\*/g, "<strong>$1</strong>");

    // Convert ### titles to <h3>
    data = data.replace(/^###\s+(.+)$/gm, (_, title) => {
      return `<h3 style="font-size: 1.5rem; font-weight: bold;">${title}</h3>`;
    });

    // Add <br> to non-HTML lines
    data = data
      .split("\n")
      .map((line) => (line.trim().startsWith("<") ? line : `${line}<br>`))
      .join("");

    // Remove multiple consecutive <br> tags
    data = data.replace(/(<br>){2,}/g, "<br>");

    // Process MathJax
    if (typeof MathJax !== "undefined") MathJax.typeset();
    return data;
  }
  // Hàm gửi tin nhắn
  function sendMessage(userMessage, aiContent = null) {
    $("#messageInput").attr("disabled", true);

    // Danh sách các tin nhắn hiển thị tạm thời
    const loadingMessages = [
      `<div class="d-flex align-items-end gap-1">
        <span>Đang phân tích yêu cầu</span>
        <div class="dot-loader">
            <span></span>
            <span></span>
            <span></span>
        </div>
      </div>`,
      `<div class="d-flex align-items-end gap-1">
        <span>Đang xử lí yêu cầu</span>
        <div class="dot-loader">
            <span></span>
            <span></span>
            <span></span>
        </div>
      </div>`,
    ];

    let loadingIndex = 0;

    // Tạo phần tử tin nhắn động
    if (!aiContent) {
      aiContent = addMessage(loadingMessages[loadingIndex], "received");
    }

    // Cập nhật tin nhắn tạm thời sau mỗi 1 giây
    const loadingInterval = setInterval(() => {
      loadingIndex = (loadingIndex + 1) % loadingMessages.length;
      aiContent.html(loadingMessages[loadingIndex]);
    }, 2000);

    // Gửi yêu cầu tới server
    fetch(`${defaultURL}/api/v1/ai/messages/send`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Authorization: `Bearer ${token}`, // Thêm token vào header
      },
      body: JSON.stringify({
        message: userMessage,
        threadId: $("#threadId").val(),
        files: uploadedFileIds,
      }),
    })
      .then(async (response) => {
        if (!response.body) throw new Error("Không nhận được dữ liệu từ server");

        const data = await response.json();
        console.log(data);

        // Xóa tin nhắn tạm thời và hiển thị phản hồi thực tế
        clearInterval(loadingInterval); // Dừng cập nhật tin nhắn tạm thời
        $("#messageInput").attr("disabled", false);

        if (aiContent) {
          aiContent.closest(".message-received").remove();
        }

        if (data.messages) {
          data.messages.content.forEach(async (val) => {
            if (val.type == "text") {
              addMessage(formatGPTData(val.text.value), "received", [], data.messages);
            } else if (val.type == "image_file") {
              addMessage(
                `
                <div>
                  <div class="d-flex w-100 h-100" id="preview-ai-received-${val.image_file.file_id}">
                    <div class="img-preview d-flex justify-val-center align-items-center">
                        <div class="spinner-border" role="status">
                          <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                  </div>
                  <a href="#" class="download-img" data-file-id="${val.image_file.file_id}">Tải về</a>
                </div>
                `,
                "received"
              );
              await handleFileDownload(val.image_file.file_id, "#preview-ai-received-" + val.image_file.file_id);
            }
          });

          if (data.messages.attachments.length > 0) {
            data.messages.attachments.forEach(async (attachment) => {
              addMessage(
                `
                <div class="d-flex w-100 h-100" id="file-ai-received-${attachment.file_id}">
                  <div class="dot-loader">
                    <span></span>
                    <span></span>
                    <span></span>
                  </div>
                </div>
                `,
                "received"
              );
              // Thêm liên kết tải ảnh
              await handleFileDownload(attachment.file_id, "#file-ai-received-" + attachment.file_id);
            });
          }
        }

        $("#messageInput").focus();
      })
      .catch((error) => {
        console.error("Lỗi khi xử lý stream:", error);

        // Dừng tin nhắn tạm thời và hiển thị lỗi
        clearInterval(loadingInterval);
        $("#messageInput").attr("disabled", false);
        aiContent.html("Đã xảy ra lỗi khi xử lý phản hồi.");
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
        Authorization: `Bearer ${token}`, // Thêm token vào header
      },
    }).then(async (response) => {
      if (!response.ok) throw new Error("Failed to fetch assistants");
      const data = await response.json();

      if (data.credit && data.credit.credit <= 0) {
        $(".btn-create-assistant").attr("disabled", true);
        $(".btn-create-assistant").find(".credit").addClass("d-none");
        $(".btn-create-assistant").text("Hết lượt");
      } else {
        $(".btn-create-assistant").removeAttr("disabled");
        $(".btn-create-assistant").find(".credit").text(data.credit.credit);
      }

      if (data.assistants && data.assistants.length > 0) {
        $("#home-tab").attr("disabled", false);
        const assistantsHtml = data.assistants
          .map((assistant) => {
            return `<div class="mt-1">
                    <li class="list-group-item list-group-item-action d-flex justify-content-between align-items-start shadow-sm bg-body-tertiary rounded " data-id="${assistant.id}">
                      <div class="ms-2 me-auto">
                          <div class="fw-bold"> 
                          ${assistant.name} 
                          <span class="badge text-bg-primary rounded-pill">${assistant.temperature * 10}</span>
                          </div>
                          <div class="fw-italic">
                          ${assistant.description}
                          </div>
                      </div>
                      <div class="btn-group" role="group">
                          <button class="btn btn-primary btn-use-ai" data-tab-id="home-tab" data-assistant-id="${assistant.id}" ${isActiveAssistant == assistant.id ? "disabled='true'" : ""}>
                            ${isActiveAssistant && isActiveAssistant == assistant.id ? "Đang kích hoạt" : "Sử dụng"}
                          </button>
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
                                <input type="number" max="9" min="1" step="1" class="form-control" id="ai-temperature-${assistant.id}" value="${assistant.temperature * 10}" required/>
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
                </div>`;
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
        Authorization: `Bearer ${token}`, // Thêm token vào header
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
          loadAssistants();
          getThreads(assistantId);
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
      headers: {
        "Content-Type": "application/json",
        Authorization: `Bearer ${token}`, // Thêm token vào header
      },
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
      headers: {
        "Content-Type": "application/json",
        Authorization: `Bearer ${token}`, // Thêm token vào header
      },
    })
      .then(async (response) => {
        if (!response.ok) throw new Error("Failed to delete assistant");
        const data = await response.json();
        $(".main-ai-overlay").hide();
        if (data) {
          $(this).attr("disabled", false);
          localStorage.removeItem("assistantId");
          localStorage.removeItem("activeTab");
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
    e.preventDefault();
    const $this = $(this);
    $this.attr("disabled", true);
    $(".main-ai-overlay").show();

    const name = $("#new-ai-name").val().trim();
    const temperature = $("#new-ai-temperature").val().trim();
    const description = $("#new-ai-description").val().trim();
    const instructions = $("#new-ai-instructions").val().trim();

    // Validation
    if (!name || !temperature || !instructions) {
      alert("Vui lòng nhập đầy đủ thông tin trước khi tạo.");
      $this.attr("disabled", false);
      $(".main-ai-overlay").hide();
      return;
    }

    const requestData = {
      name: name,
      temperature: temperature,
      description: description,
      instructions: instructions,
    };

    fetch(`${defaultURL}/api/v1/ai/assistant/create`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Authorization: `Bearer ${token}`, // Thêm token vào header
      },
      body: JSON.stringify(requestData),
    })
      .then(async (response) => {
        if (!response.ok) throw new Error("Failed to create assistant");
        await response.json();
        $(".main-ai-overlay").hide();
        $this.attr("disabled", false);
        loadAssistants();

        $("#new-ai-name").val("");
        $("#new-ai-temperature").val("");
        $("#new-ai-description").val("");
        $("#new-ai-instructions").val("");

        $(".modal-backdrop").remove();
        $(`#createAssistant`).modal("hide");
      })
      .catch((error) => {
        console.error("Error creating assistant:", error);
        $this.attr("disabled", false);
        $(".main-ai-overlay").hide();
      });
  });
});
