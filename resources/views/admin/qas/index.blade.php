@extends('admin.layouts.app')

@section('title', ' Booking Management')
@section('contents')
    <div class="container mt-5">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <button type="button" class="btn btn-primary gap-2" id="add_btn">Thêm danh mục FQA</button>
        </div>
        <div class="panel mt-5 overflow-hidden border-0 p-4">
            <div class="flex" style="justify-content: space-between">
                <h2 class="text-xl fw-bold">Danh mục của FQA</h2><button class="restart_table" style="transition: transform 0.5s"><img src="{{ asset('/template/admin/assets/images/icons/ic_restart.svg') }}" alt="Icon"></button>
            </div>
            <div class="table-responsive">
                <table class="table-striped table-hover" id="dataTables-example">
                    <thead>
                        <tr>
                            <th>Tên</th>
                            <th>Icon</th>
                            <th>Trạng thái</th>
                            <th>Chức năng</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Render data in here --}}
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    {{-- Modal thêm Danh muc --}}
    <div class="fixed inset-0 z-50 hidden bg-black/60 overflow-y-auto" id="addModal">
        <div class="flex items-center justify-center min-h-screen px-4" onclick="closeModalAdd(event)">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative">
                <!-- Modal Header -->
                <h3 class="text-lg font-medium text-center mb-4">Thêm danh mục</h3>
                <button type="button" class="absolute top-4 right-4 text-gray-600 hover:text-black" onclick="closeModalAdd()">
                    <img src="{{ asset('/template/admin/assets/images/icons/ic_close.svg') }} " alt="Icon">
                </button>
                <!-- Modal Add -->
                <div>
                    <form id="form_add" enctype="multipart/form-data" action="{{ route('admin.qasCategory.store') }}" method="POST">
                        @csrf
                        <div class="mb-5">
                            <label for="name">Name</label>
                            <input id="name" name="name" type="text" placeholder="Nhập tên" class="form-input">
                        </div>
                        <div class="mb-5">
                            <label for="file_input">Icon danh mục</label>
                            <input id="file_input" type="file" name="icon_url" placeholder="icon danh mục" class="form-input">
                        </div>
                        <div class="mb-5">
                            <img src="" id="img_review" width="auto" height="" />
                        </div>
                        <!-- Action Buttons -->
                        <div class="mt-8 flex items-center justify-end">
                            <button type="button" class="btn btn-outline-danger" onclick="closeModalAdd()">Hủy
                            </button>
                            <button type="submit" class="btn btn-primary ltr:ml-4 rtl:mr-4">Thêm</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal chỉnh sửa -->
    <div class="fixed inset-0 z-50 hidden bg-black/60 overflow-y-auto" id="editModal" onclick="closeModalEdit(event)">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative" onclick="event.stopPropagation()">
                <!-- Modal Header -->
                <h3 class="text-lg font-medium text-center mb-4">Chỉnh sửa</h3>
                <button type="button" class="absolute top-4 right-4 text-gray-600 hover:text-black" onclick="closeModalEdit()">
                    <img src="{{ asset('/template/admin/assets/images/icons/ic_close.svg') }} " alt="Icon">
                </button>
                <!-- Modal Form -->
                <div>
                    <form id="form_edit" enctype="multipart/form-data" action="{{ route('admin.qasCategory.update') }}" method="POST">
                        @csrf
                        <input type="hidden" id="id_edit" name="id">
                        <div class="mb-5">
                            <label for="name_e">Name</label>
                            <input id="name_e" type="text" name="name" placeholder="Nhập tên" class="form-input">
                        </div>
                        <div class="mb-5">
                            <label for="image_e">Icon</label>
                            <input id="image_e" type="file" name="icon_url" placeholder="icon" class="form-input">
                        </div>
                        <div class="mb-5">
                            <img src="" alt="" srcset="" id="img_review_e" style="width: 100%; object-fit: cover; max-height: 455px; min-height: 450px; object-position: center center" />
                        </div>
                        <div class="mb-5">
                            <label for="status_e">Status </label>
                            <select name="status" id="status_e" class="form-input">
                                <option value="0">Ẩn</option>
                                <option value="1">Hiển thị</option>
                            </select>
                        </div>

                        <!-- Action Buttons -->
                        <div class="mt-8 flex items-center justify-end">
                            <button type="button" class="btn btn-outline-danger" onclick="closeModalEdit()">Hủy</button>
                            <button type="submit" class="btn btn-primary ltr:ml-4 rtl:mr-4" id="btn_update">Cập nhật</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- table QA --}}
    <div class="container mt-5">
        <div class="flex flex-wrap items-center gap-4">
            <button type="button" class="btn btn-primary gap-2" id="add_btn_qas_ai">Thêm FQA bằng AI</button>
            <button type="button" class="btn btn-success gap-2" id="add_btn_qas_file">Nhập FQA bằng File</button>
            <a href="{{ asset('/template/admin/assets/sample_questions.xlsx') }}" 
                class="btn btn-outline-success inline-flex items-center gap-2">
                <i class="fas fa-download"></i>
                Tải file câu hỏi mẫu
            </a>
        </div>
       <div class="panel mt-5 overflow-hidden border-0 p-4">
            <div class="flex" style="justify-content: space-between">
                <h2 class="text-xl fw-bold">Danh sách câu hỏi & trả lời</h2><button class="restart_table" style="transition: transform 0.5s"><img src="{{ asset('/template/admin/assets/images/icons/ic_restart.svg') }}" alt="Icon"></button>
            </div>
            <div class="table-responsive">
                <table class="table-striped table-hover" id="dataTables-qas">
                    <thead>
                        <tr>
                            <th class="w-15">Danh mục</th>
                            <th>Câu hỏi</th>
                            <th>Trả lời</th>
                            <th class="min-w-[100px]">Trạng thái</th>
                            <th>Chức năng</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Render data in here --}}
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    {{-- Modal thêm QAS bằng AI --}}
    <div class="fixed inset-0 z-50 hidden bg-black/60 overflow-y-auto" id="addModalQasAI">
        <div class="flex items-center justify-center min-h-screen px-4" onclick="closeModalAdd(event)">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative">
                <!-- Modal Header -->
                <h3 class="text-lg font-medium text-center mb-4">Thêm câu hỏi và trả lời</h3>
                <button type="button" class="absolute top-4 right-4 text-gray-600 hover:text-black" onclick="closeModalAdd()">
                    <img src="{{ asset('/template/admin/assets/images/icons/ic_close.svg') }} " alt="Icon">
                </button>
                <!-- Modal Add -->
                <div>
                    <form id="form_add_qas_ai" enctype="multipart/form-data" action="{{ route('admin.qasQuestion.store') }}" method="POST">
                        @csrf
                        <div class="mb-5">
                            <label for="category_id">Danh mục </label>
                            <select name="category_id" id="category_id" class="form-input category_id">
                                <option value=""></option>
                            </select>
                        </div>
                        <div class="mb-5">
                            <label for="question_ai">Câu hỏi</label>
                            <div class="flex items-center gap-2">
                                <input id="question_ai" name="question" type="text" placeholder="Nhập câu hỏi" class="form-input w-4/5">
                                <button class="btn btn-primary w-1/5" type="button" id="ask_ai">Ask AI</button>
                            </div>
                        </div>
                        <div class="mb-5">
                            <label for="answer">Trả lời</label>
                            <textarea name="answer" id="editor_AI" rows="10"></textarea>
                        </div>
                        <!-- Action Buttons -->
                        <div class="mt-8 flex items-center justify-end">
                            <button type="button" class="btn btn-outline-danger" onclick="closeModalAdd()">Hủy
                            </button>
                            <button type="submit" class="btn btn-primary ltr:ml-4 rtl:mr-4">Thêm</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal thêm QAS bằng File --}}
    <div class="fixed inset-0 z-50 hidden bg-black/60 overflow-y-auto" id="addModalQasFile">
        <div class="flex items-center justify-center min-h-screen px-4" onclick="closeModalAddMany(event)">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-full h-full p-6 relative">
                <!-- Modal Header -->
                <h3 class="text-lg font-medium text-center mb-4">Thêm câu hỏi và trả lời</h3>
                <button type="button" class="absolute top-4 right-4 text-gray-600 hover:text-black" onclick="closeModalAddMany()">
                    <img src="{{ asset('/template/admin/assets/images/icons/ic_close.svg') }} " alt="Icon">
                </button>
                <!-- Modal Add -->
                <div>
                    <form id="form_add_qas_file" enctype="multipart/form-data" action="{{ route('admin.qasQuestion.import') }}" method="POST">
                        @csrf
                        <div class="mb-5">
                            <label for="category_id">Danh mục </label>
                            <select name="category_id" id="category_ids" class="form-input category_id">
                                <option value=""></option>
                            </select>
                        </div>
                        <div class="mb-5">
                            <label for="file_input">Chọn file câu hỏi</label>
                            <input id="file_fqa_input" type="file" class="form-input">
                            <input type="hidden" id="qa_data" name="qa_data" value="">
                        </div>
                        <div id="file-preview"></div>
                        <!-- Action Buttons -->
                        <div class="mt-8 flex items-center justify-end">
                            <button type="button" class="btn btn-outline-danger" onclick="closeModalAddMany()">Hủy
                            </button>
                            <button type="submit" class="btn btn-primary ltr:ml-4 rtl:mr-4" id="import-file-submit">Thêm</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal chỉnh sửa -->
    <div class="fixed inset-0 z-50 hidden bg-black/60 overflow-y-auto" id="editModalQas" onclick="closeModalEdit(event)">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative" onclick="event.stopPropagation()">
                <!-- Modal Header -->
                <h3 class="text-lg font-medium text-center mb-4">Chỉnh sửa</h3>
                <button type="button" class="absolute top-4 right-4 text-gray-600 hover:text-black" onclick="closeModalEdit()">
                    <img src="{{ asset('/template/admin/assets/images/icons/ic_close.svg') }} " alt="Icon">
                </button>
                <!-- Modal Form -->
                <div>
                    <form id="form_edit_qas" enctype="multipart/form-data" action="{{ route('admin.qasQuestion.update') }}" method="POST">
                        @csrf
                        <input type="hidden" id="id_qas" name="id">
                        <div class="mb-5">
                            <label for="category_id">Danh mục </label>
                            <select name="category_id" class="form-input category_id">
                                <option value=""></option>
                            </select>
                        </div>
                        <div class="mb-5">
                            <label for="question_m">Question</label>
                            <input id="question_m" type="text" name="question" placeholder="Câu hỏi" class="form-input">
                        </div>
                        <div class="mb-5">
                            <label for="answer_m">Answer</label>
                            <textarea name="answer" id="editor_answer" rows="10"></textarea>
                        </div>
                        <div class="mb-5">
                            <label for="status_qas">Status </label>
                            <select name="status" id="status_qas" class="form-input">
                                <option value="0">Ẩn</option>
                                <option value="1">Hiển thị</option>
                            </select>
                        </div>

                        <!-- Action Buttons -->
                        <div class="mt-8 flex items-center justify-end">
                            <button type="button" class="btn btn-outline-danger" onclick="closeModalEdit()">Hủy</button>
                            <button type="submit" class="btn btn-primary ltr:ml-4 rtl:mr-4" id="btn_update">Cập nhật</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css">
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/38.0.1/classic/ckeditor.js"></script>
    <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@latest/dist/xlsx.full.min.js"></script>
    <script src="{{ asset_ver('/template/admin/ajax/qasManagement.js') }}"></script>
@endsection
