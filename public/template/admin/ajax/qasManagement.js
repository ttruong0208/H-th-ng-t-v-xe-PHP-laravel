const dataTables = $('#dataTables-example').DataTable({
    ajax: {
        url: `/admin/qas/fetch-data-category`,
        type: 'GET',
    },
    columns: [
        { data: 'name' },
        {
            data: 'icon_url',
            render: function(data, type) {
                return '<image src="/storage/images/icon_qas/' + data + '" style="width: 50px; height: 50px; object-fit: cover; object-position: center center" />';
            }
        },
        {
            data: 'status',
            render: function(data) {
                switch(data) {
                    case 0: return '<span class="badge bg-warning">Ẩn</span>';
                    case 1: return '<span class="badge bg-info">Kích hoạt</span>';
                    default: return '<span class="badge bg-light text-secondary">Unknown</span>';
                }
            }
        },
        {
            data: null,
            orderable: false,
            render: function(data, type, row) {
                return `<div class="flex items-center justify-center gap-2">
                        <button class="btn btn-sm btn-outline-primary text-nowrap edit_btn"
                            data-id="${data.id}">Chỉnh Sửa</button>
                        <button class="btn btn-sm btn-outline-danger text-nowrap btn_remove"
                            data-id="${data.id}" >Xóa</button>
                    </div>`;
            }
        },
    ],
});

// Data table QAS
const dataTablesQAS = $('#dataTables-qas').DataTable({
    ajax: {
        url: `/admin/qas/fetch-data-question`,
        type: 'GET',
    },
    columns: [
        { data: 'category_name'},
        { data: 'question' },
        { data: 'answer' },
        {
            data: 'status',
            render: function(data) {
                switch(data) {
                    case 0: return '<span class="badge bg-warning">Ẩn</span>';
                    case 1: return '<span class="badge bg-info">Kích hoạt</span>';
                    default: return '<span class="badge bg-light text-secondary">Unknown</span>';
                }
            }
        },
        {
            data: null,
            orderable: false,
            render: function(data, type, row) {
                return `<div class="flex items-center justify-center gap-2">
                        <button class="btn btn-sm btn-outline-primary text-nowrap edit_btn_qas"
                            data-id="${data.id}">Chỉnh Sửa</button>
                        <button class="btn btn-sm btn-outline-danger text-nowrap btn_remove_qas"
                            data-id="${data.id}" >Xóa</button>
                    </div>`;
            }
        },
    ],
});

let rotation = 0; // Biến để lưu góc xoay hiện tại
$('.restart_table').on('click', function() {
    dataTablesQAS.ajax.reload(() => {
        dataTablesQAS.draw();
    });
    dataTables.ajax.reload(() => {
        dataTables.draw();
    });

    rotation += 360; // Tăng góc xoay thêm 360 độ
    $(this).css('transform', `rotate(${rotation}deg)`);
})

// -------------- Thêm ------------
$("#add_btn").on("click", function () {
    $("#addModal").removeClass("hidden");
    $("#form_add")[0].reset();
});

function closeModalAdd(event) {
    if (event) {
        if (event.target === event.currentTarget) {
            $("#addModal").addClass("hidden");
            $("#addModalQas").addClass("hidden");
            $("#addModalQasAI").addClass("hidden");
        }
    } else {
        $("#addModal").addClass("hidden");
        $("#addModalQas").addClass("hidden");
        $("#addModalQasAI").addClass("hidden");
    }
}

// Update Image
var image = $('#img_review');
$('#file_input').on('change', function(){
    image[0].src = URL.createObjectURL(this.files[0]);
});

// Update Image Preview
var image_preview = $('#img_review_e');
$('#image_e').on('change', function(){
    image_preview[0].src = URL.createObjectURL(this.files[0]);
});

// Update 
function closeModalEdit(event) {
    if (event && event.target.id === "editModal") {
        $("#editModal").addClass("hidden");
        $("#editModalQas").addClass("hidden");
    } else if (!event) {
        $("#editModal").addClass("hidden");
        $("#editModalQas").addClass("hidden");
    }
}

$(document).on("click", '.edit_btn', function () {
    $("#editModal").removeClass("hidden");
    $("#form_edit")[0].reset();
    var id = $(this).data("id");
    $.ajax({
        url: `/admin/qas/edit-category/${id}`,
        method: "GET",
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (res) {
            $('#id_edit').val(res.data.id);
            $("#name_e").val(res.data.name);
            $("#img_review_e").attr('src', `/storage/images/icon_qas/${res.data.icon_url}`);
            $("#status_e").val(res.data.status);
        },
    });
});

// -------------- CKEditor ------------
document.addEventListener('DOMContentLoaded', function () {
    // Edit 
    ClassicEditor
    .create(document.querySelector('#editor_answer'), {
        toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote'],
        removePlugins: ['PasteFromOffice'],
        typing: {
            transformations: {
                remove: []
            }
        }
    })
    .then(editor => {
        window.editor_answer = editor;
    })
    .catch(error => {
        console.error('CKEditor initialization failed:', error);
    });

    // Add question equal AI
    ClassicEditor
    .create(document.querySelector('#editor_AI'), {
        toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote'],
        removePlugins: ['PasteFromOffice'],
        typing: {
            transformations: {
                remove: []
            }
        }
    })
    .then(editor => {
        window.editor_ai = editor;
    })
    .catch(error => {
        console.error('CKEditor initialization failed:', error);
    });
});

// Delete
$(document).on('click', '.btn_remove', function () {
    var id = $(this).data("id");
    $.ajax({
        url: `/admin/qas/delete-category/${id}`,
        method: "DELETE",
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (res) {
            if (res.success) {
                toastr.success(res.message);
                dataTables.ajax.reload(() => {
                    dataTables.draw();
                });
                dataTablesQAS.ajax.reload(() => {
                    dataTablesQAS.draw();
                });
            } else {
                toastr.error(res.message);
            }
        },
    });
});

// Add Question
$('#add_btn_qas').on('click', function () {
    $("#addModalQas").removeClass("hidden");
    $("#form_add_qas")[0].reset();
    getDataCategories();
})

// get data categories
function getDataCategories () {
    $.ajax({
        url: '/admin/qas/fetch-data-category',
        type: 'GET',
        success: function(response) {
            let categories = response.data;
            let select = $('.category_id');
            select.empty();
            categories.forEach(category => {
                select.append(new Option(category.name, category.id));
            });
        },
        error: function(error) {
            console.error('Error fetching categories:', error);
        }
    });
}

// Update Question
$(document).on('click', '.edit_btn_qas', function () {
    $("#editModalQas").removeClass("hidden");
    $("#form_edit_qas")[0].reset();
    getDataCategories();
    var id = $(this).data("id");
    $.ajax({
        url: `/admin/qas/edit-question/${id}`,
        method: "GET",
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (res) {
            $('#id_qas').val(res.data.id);
            $('#question_m').val(res.data.question);
            if (window.editor_answer) {
                window.editor_answer.setData(res.data.answer);
            }
            $('.category_id').val(res.data.category_id);
            $('#status_qas').val(res.data.status);
        },
    });
});

// Delete Question
$(document).on('click', '.btn_remove_qas', function () {
    var id = $(this).data("id");
    $.ajax({
        url: `/admin/qas/delete-question/${id}`,
        method: "DELETE",
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (res) {
            if (res.success) {
                toastr.success(res.message);
                dataTablesQAS.ajax.reload(() => {
                    dataTablesQAS.draw();
                });
            } else {
                toastr.error(res.message);
            }
        },
    });
});

// Add question equal AI
$('#add_btn_qas_ai').on('click', function () {
    $("#addModalQasAI").removeClass("hidden");
    $("#form_add_qas_ai")[0].reset();
    getDataCategories();
})

$("#ask_ai").click(function () {
    $(this).attr('disabled', true).text("waiting...");
    var question = $("#question_ai").val();
    var category = $("#category_id option:selected").text();
    if (question === "") {
        toastr.error("Vui lòng nhập câu hỏi");
        $(this).attr('disabled', false).text("Ask AI");
        return;
    }
    $.ajax({
        url: '/admin/qas/send-question-ai',
        method: 'POST',
        data: {
            question: question,
            category: category
        },
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (res) {
            if (res.status == 200) {
                $("#ask_ai").attr('disabled', false).text("Ask AI");
                $("#question_ai").val(res.data.question);

                if (window.editor_ai) {
                    window.editor_ai.setData(formatGPTData(res.data.answer));
                }
            } else {
                toastr.error(res.data);
            }
        },
    });
})

// 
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