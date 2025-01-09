@extends('layouts.app')

@section('title', 'SBay AI - Trợ lý ảo')
@section('styles')
    <link href="{{ asset_ver('css/ai.styles.css') }}" rel="stylesheet">
    <style>
        mjx-container[jax="CHTML"][display="true"] mjx-math {
            text-wrap: initial !important;
        }
    </style>
@endsection

@section('content')

    <div class="main-ai">
        <div class="main-ai-overlay">
            <div class="spinner-grow text-danger" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
        <ul class="nav nav-tabs" id="ai-toolbar" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane" type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true" data-assistant-id="">Tin nhắn</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-tab-pane" type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false">Cài đặt</button>
            </li>
            <div class="tag-status-version">
                <span class="badge text-bg-success">Thử nghiệm</span>
            </div>
        </ul>
        <div class="tab-content w-100 p-0 m-0" id="ai-content">
            <div class="tab-pane fade h-100 w-100" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab" tabindex="0">
                <div class="row justify-content-center chat-container">
                    <div class="col-md-4 col-sm-12 p-0">
                        <div class="card shadow h-100 border border-0 rounded-0">
                            <div class="card-header">
                                <div class="d-flex w-100 justify-content-between align-items-center">
                                    <h5 class="mb-0">Lịch sử</h5>
                                    <button type="button" class="btn btn-outline-primary" id="btn-new-message" title="Thêm mới"><i class="fa-solid fa-plus"></i></button>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <ol class="list-group m-0 list-group-numbered p-1" id="threadsList">
                                    <!-- Load list threads here -->
                                    <div class="d-flex w-100 h-100 align-items-center justify-content-center mt-2">
                                        <div class="spinner-border" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                    </div>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8 col-sm-12 p-0" id="chat-wrap-content">
                        <div class="w-100 h-100 justify-content-center align-items-center d-none" id="not-thread-selected">
                            <div class="alert alert-warning d-flex align-items-center justify-content-center">
                                <i class="fa-solid fa-exclamation border"></i>
                                <div class="ms-2">Vui lòng chọn một cuộc trò chuyện để bắt đầu</div>
                            </div>
                        </div>
                        <div class="card shadow h-100 border border-0 rounded-0" id="chatbox">
                            <div class="card-header bg-primary text-white d-flex border border-0 rounded-0">
                                <div class="d-flex justify-content-between w-100 align-items-center">
                                    <div class="d-flex align-items-center" id="info-assistant">
                                        <img src="{{ asset('images/logo-ai.jfif') }}" class="rounded-circle me-2" width="40" height="40" alt="Bot Avatar" />
                                        <h5 class="mb-0 name-assistant">Financy AI</h5>
                                    </div>
                                    <!-- <div class="tool-wrap d-flex gap-1">
                                  
                                </div> -->
                                </div>
                            </div>
                            <div class="card-body chat-body" id="chatBody">
                                <div class="d-flex h-100 w-100 justify-content-center align-items-center">
                                    <div class="spinner-border text-danger" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-white chat-input">
                                <form id="chatForm" class="d-flex flex-column">
                                    <div id="filePreview" class="mb-2"></div>
                                    <!-- Nơi hiển thị tên file -->
                                    <input type="hidden" id="threadId" value="" />
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="messageInput" placeholder="Nhập câu hỏi..." aria-label="Nhập câu hỏi" />
                                        <label class="btn btn-outline-secondary" for="fileInput">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-paperclip" viewBox="0 0 16 16">
                                                <path d="M4.5 3a2.5 2.5 0 0 1 5 0v9a1.5 1.5 0 0 1-3 0V5a.5.5 0 0 1 1 0v7a.5.5 0 0 0 1 0V3a1.5 1.5 0 1 0-3 0v9a2.5 2.5 0 0 0 5 0V5a.5.5 0 0 1 1 0v7a3.5 3.5 0 1 1-7 0V3z" />
                                            </svg>
                                        </label>
                                        <input type="file" disabled id="fileInput" class="d-none" accept="image/*,.pdf,.doc,.docx" />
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
            <div class="tab-pane fade h-100 w-100 active show" id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
                <!-- Setting asssistant here -->
                <!-- Button trigger modal -->
                <div class="d-flex flex-column h-100 w-100">
                    <div class="d-flex justify-content-between align-items-center ps-2 pe-3 pt-3 pb-3">
                        <div class="text-center fw-bold" style="font-size: 18px">GPT của bạn</div>
                        <button type="button" class="btn btn-primary position-relative btn-create-assistant" data-bs-toggle="modal" data-bs-target="#createAssistant">
                            Tạo mới
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger credit">
                                1
                                <span class="visually-hidden">credit</span>
                            </span>
                        </button>
                    </div>
                    <div class="d-flex w-100 p-1">
                        <ol class="list-group list-group-numbered w-100" id="list-assistants">
                            <!-- Load list asssistant here  -->
                            <div class="d-flex w-100 h-100 align-items-center justify-content-center">
                                <div class="spinner-border" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </ol>
                    </div>
                </div>
                <!-- Modal -->
                <div class="modal fade" id="createAssistant" tabindex="-1">
                    <div class="modal-dialog modal-lg modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="ai-name" class="form-label">Tên AI&</label>
                                    <input type="text" class="form-control" id="new-ai-name" placeholder="Nhập tên AI" required />
                                </div>
                                <div class="mb-3">
                                    <label for="ai-temperature" class="form-label">Độ sáng tạo*</label>
                                    <input type="number" max="9" min="1" step="1" value="1" class="form-control" id="new-ai-temperature" required />
                                </div>
                                <div class="mb-3">
                                    <label for="ai-description" class="form-label">Mô tả</label>
                                    <textarea class="form-control" id="new-ai-description" placeholder="Nhập mô tả chức năng" rows="2"></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="ai-instructions" class="form-label">Hướng dẫn*</label>
                                    <textarea class="form-control" id="new-ai-instructions" placeholder="Nhập hướng dẫn tính năng cho gpt" rows="4" required></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                <button type="button" class="btn btn-primary create-assistants">Tạo</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('page-scripts')
    <script>
        const token = @json($token ?? "");
    </script>
    <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <script src="{{ asset_ver('js/ai.scripts.js') }}"></script>
@endpush
