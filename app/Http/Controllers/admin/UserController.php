<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserZaloMkt;
use App\Repositories\Interface\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function index()
    {
        $title = 'Danh sách người dùng';
        $users = $this->userRepository->all();
        return view('admin.auth.user_list', compact('users', 'title'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:15',
            'password' => 'required|string|min:5',
            'password_c' => 'required|same:password',
            'status' => 'required|integer',
            'role' => 'required|integer'
        ], [
            'name.required' => 'Vui lòng nhập tên',
            'email.required' => 'Vui lòng nhập email',
            'email.email' => 'Vui lòng nhập đúng định dạng của email',
            'email.unique' => 'Email đã được sử dụng',
            'phone.required' => 'Vui lòng nhập số điện thoại',
            'phone.max' => 'Số điện thoại không được quá 15 ký tự',
            'password.required' => 'Vui lòng nhập mật khẩu',
            'password.min' => 'Độ dài mật khẩu tối thiểu là 5 ký tự',
            'password_c.same' => 'Mật khẩu không giống nhau',
            'password_c.required' => 'Vui lòng nhập mật khẩu',
            'status.required' => 'Vui lòng chọn trạng thái',
            'role.required' => 'Vui lòng chọn quyền hạn'
        ]);

        try {
            $this->userRepository->create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => Hash::make($validated['password']),
                'status' => $validated['status'],
                'role' => $validated['role'],
            ]);
            return response()->json([
                'success' => true,
                'message' => 'Thêm thành viên thành công'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Có lỗi xảy ra khi thêm dữ liệu.'
            ], 500);
        }
    }

    public function edit($id)
    {
        $user = $this->userRepository->find($id); // Lấy người dùng

        if ($user) {
            return response()->json(['success' => true, 'user' => $user]);
        } else {
            return response()->json(['success' => false, 'error' => 'Không tìm thấy người dùng.'], 404);
        }
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:15',
            'status' => 'required|integer',
            'role' => 'required|integer'
        ], [
            'name.required' => 'Vui lòng nhập tên',
            'email.required' => 'Vui lòng nhập email',
            'email.email' => 'Vui lòng nhập đúng định dạng của email',
            'phone.required' => 'Vui lòng nhập số điện thoại',
            'phone.max' => 'Số điện thoại không được quá 15 ký tự',
            'status.required' => 'Vui lòng chọn trạng thái',
            'role.required' => 'Vui lòng chọn quyền hạn'
        ]);

        try {
            $this->userRepository->update($id, [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'status' => $request->status,
                'role' => $request->role
            ]);
            return response()->json(['success' => true, 'message' => 'Cập nhật thông tin thành công']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => 'Có lỗi xảy ra khi cập nhật dữ liệu. Vui lòng thử lại.'], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $this->userRepository->delete($id);
            return response()->json(['success' => true, 'message' => 'Xóa người dùng thành công.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => 'Có lỗi xảy ra khi xóa người dùng.'], 500);
        }
    }
    public function delete($id)
    {
        if (!auth()->user() || auth()->user()->role == config('apps.common.role.user')) {
            return response()->json([
                'success' => false,
                'error' => 'Bạn không có quyền xóa người dùng.'
            ], 403);
        }
        $user = User::find($id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'error' => 'Người dùng không tồn tại!'
            ]);
        }
        try {
            $user->delete();
            return response()->json([
                'success' => true,
                'message' => 'Đã xóa tài khoản thành công!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Có lỗi xảy ra khi xóa người dùng.'
            ]);
        }
    }
    public function show($id)
    {
        if (!auth()->user() || auth()->user()->role == config('apps.common.role.user')) {
            return response()->json([
                'success' => false,
                'error' => 'Bạn không có quyền chỉnh sửa người dùng.'
            ], 403);
        }
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'error' => 'Người dùng không tồn tại.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'user' => $user
        ], 200);
    }

    public function checkDateExpired(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email'
        ]);

        $user = UserZaloMkt::where('email', $validated['email'])->first();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Người dùng không tồn tại.'
            ]);
        }

        $currentDate = now();
        $plan = config('apps.common.zalo_mkt_plan_name.' . $user->plan);
        if ($user->plan == 5) {
            return response()->json([
                'success' => true,
                'days_remaining' => "Vĩnh viễn",
                'register_date' => $user->created_at,
                'expiry_date' => $user->subscriptionEndDate,
                'email' => $user->email,
                'address' => $user->address,
                'plan' => $user->plan,
                'license_type' => $plan,
                'id' => $user->id,
                'expired' => false
            ]);
        }
        $subscriptionEndDate = $user->subscription_end_date;

        if (!$subscriptionEndDate || $user->plan == 5) {
            return response()->json([
                'success' => true,
                'id' => $user->id,
                'expired' => true
            ]);
        }

        $endDate = \Carbon\Carbon::parse($subscriptionEndDate);
        $diffHours = $currentDate->diffInHours($endDate);
        $diffDays = $currentDate->diffInDays($endDate);

        if ($currentDate->greaterThan($endDate)) {
            return response()->json([
                'success' => true,
                'id' => $user->id,
                'expired' => true
            ]);
        }

        $remainingTime = '';
        if ($diffHours >= 24) {
            $totalHours = $currentDate->diffInHours($endDate, false);
            $decimalDays = number_format($totalHours / 24, 1);
            $remainingTime = $decimalDays . ' ngày';
        } else {
            $totalMinutes = $currentDate->diffInMinutes($endDate);
            $decimalHours = number_format($totalMinutes / 60, 1);
            $remainingTime = $decimalHours . ' tiếng';
        }

        return response()->json([
            'success' => true,
            'days_remaining' => $remainingTime,
            'register_date' => formatDateTime($user->created_at, 'd/m/Y'),
            'expiry_date' => formatDateTime($endDate, 'd/m/Y'),
            'email' => $user->email,
            'address' => $user->address,
            'plan' => $user->plan,
            'license_type' => $plan,
            'id' => $user->id,
            'expired' => false
        ]);
    }

    public function registerZaloMkt(Request $request)
    {
        // Validate request parameters
        $validated = $request->validate([
            'email' => 'required|email|unique:users_zalo_mkt,email',
            'password' => 'required|string|min:5',
            'app_id' => 'required|numeric',
            'phone' => 'required|string',
            'address' => 'required|string',
            'plan' => 'required|numeric',
            'fullname' => 'required|string'
        ]);

        $subscriptionEndDate = now()->addDays((int)config('apps.common.zalo_mkt_plane.' . $validated['plan']));
        $user = UserZaloMkt::create([
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'app_id' => $validated['app_id'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'plan' => $validated['plan'] ?? 1,
            'fullname' => $validated['fullname'],
            'subscription_end_date' => $subscriptionEndDate,
        ]);


        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Có lỗi xảy ra khi đăng ký tài khoản.'
            ], 500);
        }

        return response()->json([
            'status' => true,
            'message' => 'Đăng ký tài khoản thành công!'
        ]);
    }

    public function loginZaloMkt(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = UserZaloMkt::where('email', $validated['email'])->first();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Tài khoản không tồn tại.'
            ]);
        }

        if (!Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Mật khẩu không chính xác.'
            ]);
        }

        // Check if account has expired
        if ($user->subscription_end_date && now()->greaterThan($user->subscription_end_date)) {
            return response()->json([
                'status' => false,
                'message' => 'Tài khoản đã hết hạn sử dụng.',
                'expired' => true
            ]);
        }

        return response()->json([
            'status' => true,
            'user' => $user->makeHidden('password'),
            'message' => 'Đăng nhập thành công!'
        ]);
    }

    public function changePasswordZaloMkt(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|numeric',
            'old_password' => 'required|string|min:5',
            'new_password' => 'required|string|min:5',
        ]);

        $user = UserZaloMkt::find($validated['id']);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Tài khoản không tồn tại.'
            ]);
        }

        if (!Hash::check($validated['old_password'], $user->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Mật khẩu cũ không chính xác.'
            ]);
        }

        $user->password = Hash::make($validated['new_password']);
        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Đổi mật khẩu thành công!'
        ]);
    }

    public function getZaloMkt()
    {
        $user = UserZaloMkt::all();
        return response()->json([
            'success' => true,
            'user' => $user
        ]);
    }
}
