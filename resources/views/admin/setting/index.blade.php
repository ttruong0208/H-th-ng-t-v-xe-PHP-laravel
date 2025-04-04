@extends('admin.layouts.app')

@section('title', 'Settings')
@section('contents')
    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-primary">
                <h5 class="card-title mb-0 text-white">Cài đặt hệ thống</h5>
            </div>
            <div class="card-body">
                <form id="settingForm" action="{{ route('admin.settings.save') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="commission" class="form-label font-bold">Chênh giá</label>
                        <input type="number" class="form-control" id="commission" name="commission" value="{{ config("apps.common.commission.bus") ?? 0}}" placeholder="Nhập chênh giá">
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="inline-block mr-2">
                                <path d="M5 12L9.5 16.5L19 7" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Lưu cài đặt
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success mt-4 alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger mt-4 alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>
@endsection
@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('settingForm');

            form.addEventListener('submit', function(e) {
                const submitBtn = form.querySelector('button[type="submit"]');
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Đang lưu...';
                submitBtn.disabled = true;
            });
        });
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@latest/dist/xlsx.full.min.js"></script>
    {{-- <script src="{{ asset_ver('/template/admin/ajax/qasManagement.js') }}"></script> --}}
@endsection
