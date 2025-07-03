@extends('admin.layouts.app')
@section('title', 'Danh sách bài viết')
@section('contents')
<form method="POST" action="{{ route('admin.account.change_password') }}">
    @csrf
    <div>
        <label>Mật khẩu hiện tại</label>
        <input type="password" name="current_password" required>
    </div>
    <div>
        <label>Mật khẩu mới</label>
        <input type="password" name="new_password" required>
    </div>
    <div>
        <label>Xác nhận mật khẩu mới</label>
        <input type="password" name="new_password_confirmation" required>
    </div>
    <button type="submit">Đổi mật khẩu</button>
</form>
@endsection