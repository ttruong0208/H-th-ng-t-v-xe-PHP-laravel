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

// Add question equal File
$('#add_btn_qas_file').on('click', function () {
    $("#addModalQasFile").removeClass("hidden");
    $("#form_add_qas_file")[0].reset();
    getDataCategories();
})


function closeModalAddMany(event) {
    if (event) {
        if (event.target === event.currentTarget) {
            $("#addModalQasFile").addClass("hidden");
        }
    } else {
        $("#addModalQasFile").addClass("hidden");
    }
}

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


$('#file_fqa_input').on('change', function() {
    const fileInput = $(this)[0]; // Lấy thẻ input file
    if (!fileInput.files.length) {
        alert('Vui lòng chọn file Excel.');
        return;
    }

    const file = fileInput.files[0];
    const reader = new FileReader();

    // Đọc file
    reader.onload = function(e) {
        const data = new Uint8Array(e.target.result);
        const workbook = XLSX.read(data, { type: 'array' });

        // Lấy sheet đầu tiên
        const sheetName = workbook.SheetNames[0];
        const sheet = workbook.Sheets[sheetName];

        // Chuyển đổi dữ liệu sheet thành JSON
        const jsonData = XLSX.utils.sheet_to_json(sheet, { header: 1 }); // Header: 1 = lấy dữ liệu theo hàng

        processExcelData(jsonData);
    };

    reader.readAsArrayBuffer(file);
});

let editors = [];

function processExcelData(data) {
    $('#file-preview').empty();
    let html = "";
    const result = [];
    const [header, ...rows] = data;

    rows.forEach((row, index) => {
        const question = row[0]?.toString().replace(/"/g, '&quot;') ?? "";
        const answer = row[1]?.toString().replace(/</g, '&lt;').replace(/>/g, '&gt;') ?? "";
        
        html += `<div class="mb-5 p-2 qa-item shadow-[4px_6px_10px_-3px_#bfc9d4] rounded border border-[#e0e6ed]" data-index="${index}">
            <div class="flex items-center gap-2">
                <input type="text" value="${question}" class="form-input w-4/5 qa-question" data-index="${index}">
                <button class="btn btn-primary w-1/5 ask_ai" type="button">Trả lời bằng AI</button>
                <button class="btn btn-danger delete-qa" type="button" onclick="deleteQA(${index})">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            <div class="mt-2">
                <div id="editor_${index}">${answer}</div>
            </div>
        </div>`;
                
        result.push({ question, answer });
    });

    $('#file-preview').html(html);
    updateQAData(result);

    // Initialize editors and bind change events
    rows.forEach((_, index) => {
        ClassicEditor
            .create(document.querySelector(`#editor_${index}`), {
                toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote'],
                removePlugins: ['PasteFromOffice']
            })
            .then(editor => {
                editors[index] = editor;
                editor.model.document.on('change:data', () => {
                    updateAnswer(index, editor.getData());
                });
            });
    });

    // Bind question input change events
    $(document).on('input', '.qa-question', function() {
        const index = $(this).data('index');
        updateQuestion(index, $(this).val());
    });
}

function updateQuestion(index, newQuestion) {
    const data = JSON.parse($('#qa_data').val() || '[]');
    data[index].question = newQuestion;
    updateQAData(data);
}

function updateAnswer(index, newAnswer) {
    const data = JSON.parse($('#qa_data').val() || '[]');
    data[index].answer = newAnswer;
    updateQAData(data);
}

function updateQAData(data) {
    $('#qa_data').val(JSON.stringify(data));
}

function deleteQA(index) {
    if (editors[index]) {
        editors[index].destroy();
        editors.splice(index, 1);
    }
    $(`.qa-item[data-index="${index}"]`).remove();
    
    const data = JSON.parse($('#qa_data').val() || '[]');   
    data.splice(index, 1);
    updateQAData(data);
    
    // Reindex remaining items
    $('.qa-item').each((idx, element) => {
        $(element).attr('data-index', idx); 
        $(element).find('.qa-question').attr('data-index', idx);
        $(element).find('.delete-qa').attr('onclick', `deleteQA(${idx})`);
    });
}


$(document).on('click', '.ask_ai', function() {
    const $button = $(this);
    const $qaItem = $button.closest('.qa-item');
    const index = $qaItem.data('index');
    const question = $qaItem.find('.qa-question').val();
    const category = $("#category_ids option:selected").text();
    const submitFile = $('#import-file-submit');

    submitFile.attr('disabled', true).text("Đang trả lời...");
    $button.attr('disabled', true).text("Đang trả lời ...");

    if (!question) {
        toastr.error("Vui lòng nhập câu hỏi");
        $button.attr('disabled', false).text("Trả lời bằng AI");
        submitFile.attr('disabled', false).text("Thêm");

        return;
    }

    $.ajax({
        url: '/admin/qas/send-question-ai',
        method: 'POST',
        data: { question, category },
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        success: function(res) {
            if (res.status == 200) {
                $button.attr('disabled', false).text("Trả lời bằng AI");
                submitFile.attr('disabled', false).text("Thêm");
                if (editors[index]) {
                    editors[index].setData(formatGPTData(res.data.answer));
                    updateAnswer(index, formatGPTData(res.data.answer));
                }
            } else {
                toastr.error(res.data);
            }
        },
        error: function() {
            $button.attr('disabled', false).text("Trả lời bằng AI");
            toastr.error("Có lỗi xảy ra");
        }
    });
});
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