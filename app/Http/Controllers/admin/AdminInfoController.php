<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminInfoController extends Controller
{
    public function index()
    {
        $admin = Auth::user();
        if (!$admin) {
            return redirect()->route('login')->withErrors('Vui lòng đăng nhập lại');
        }
        return view('admin.account.info', compact('admin'));
    }
    public function changePassword(Request $request)
    {
        // Validate dữ liệu đầu vào
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        // Lấy admin đang đăng nhập
        $admin = Auth::user();

        // Kiểm tra mật khẩu hiện tại
        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng']);
        }

        // Cập nhật mật khẩu mới
        $admin->password = Hash::make($request->new_password);
        $admin->save();

        return back()->with('success', 'Đổi mật khẩu thành công');
    }
}
