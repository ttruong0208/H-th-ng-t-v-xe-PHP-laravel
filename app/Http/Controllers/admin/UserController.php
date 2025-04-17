<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserZaloMkt;
use App\Repositories\Interface\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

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

        try {
            // Tạo user với gói trial mặc định
            $user = UserZaloMkt::create([
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'app_id' => $validated['app_id'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'plan' => 6, // Gói trial
                'fullname' => $validated['fullname'],
                'subscription_end_date' => now()->addDays(1), // Trial không có thời hạn
                'is_active' => 1
            ]);

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Có lỗi xảy ra khi đăng ký tài khoản.'
                ], 500);
            }

            // Check payment theo plan đăng ký
            $paymentResult = $this->checkPayment(
                $validated['email'],
                $validated['app_id'],
                $user->id
            );

            if ($paymentResult['success']) {
                return response()->json([
                    'status' => true,
                    'message' => 'Đăng ký tài khoản thành công!',
                    'user' => $paymentResult['user'],
                    'plan' => $paymentResult['plan']
                ]);
            }

            // Nếu không có thanh toán, trả về thông tin user với gói trial
            return response()->json([
                'status' => true,
                'message' => 'Đăng ký tài khoản thành công với gói trial!',
                'user' => $user,
                'plan' => 'Trial'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Có lỗi xảy ra khi đăng ký tài khoản.'
            ], 500);
        }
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

    public function getListUser()
    {
        $title = 'Danh sách người dùng tool Zalo';
        if (request()->ajax()) {
            $query = UserZaloMkt::query();

            // Xử lý tìm kiếm
            if (request()->has('search') && !empty(request('search')['value'])) {
                $search = request('search')['value'];
                $query->where(function ($q) use ($search) {
                    $q->where('fullname', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%");
                });
            }

            // Lấy tổng số bản ghi
            $totalRecords = $query->count();

            // Xử lý phân trang
            $start = request('start', 0);
            $length = request('length', 10);
            $query->skip($start)->take($length);

            // Sắp xếp
            $order = request('order', []);
            if (!empty($order)) {
                $columns = ['id', 'fullname', 'email', 'phone', 'address', 'plan', 'is_active', 'subscription_end_date'];
                $columnIndex = $order[0]['column'];
                $columnName = $columns[$columnIndex] ?? 'id';
                $direction = $order[0]['dir'] == 'asc' ? 'asc' : 'desc';
                $query->orderBy($columnName, $direction);
            } else {
                $query->orderBy('id', 'desc');
            }

            $users = $query->get();

            // Xử lý dữ liệu trước khi trả về
            $data = $users->map(function ($user) {
                return [
                    'id' => $user->id,
                    'fullname' => $user->fullname,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'address' => $user->address,
                    'plan' => $this->getPlanName($user->plan),
                    'is_active' => $user->is_active,
                    'subscription_end_date' => $this->formatSubscriptionDate($user->subscription_end_date)
                ];
            });

            return response()->json([
                'data' => $data,
                'draw' => request()->input('draw'),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords
            ]);
        }

        return view('admin.tool.user_tool_list', compact('title'));
    }

    public function createUserTool()
    {
        return view('admin.tool.user_create');
    }

    public function storeUserTool(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:users_zalo_mkt,email',
            'password' => 'required|string|min:5',
            'phone' => 'required|string',
            'address' => 'required|string',
            'fullname' => 'required|string',
            'plan' => 'required|numeric',
            'app_id' => 'required|numeric'
        ]);

        try {
            $subscriptionEndDate = now()->addDays((int)config('apps.common.zalo_mkt_plane.' . $validated['plan']));

            UserZaloMkt::create([
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'fullname' => $validated['fullname'],
                'plan' => $validated['plan'],
                'app_id' => $validated['app_id'],
                'subscription_end_date' => $subscriptionEndDate,
                'is_active' => 1
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Thêm người dùng thành công'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Có lỗi xảy ra khi thêm dữ liệu.'
            ], 500);
        }
    }

    public function editUserTool($id)
    {
        $user = UserZaloMkt::find($id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'error' => 'Người dùng không tồn tại'
            ], 404);
        }
        return response()->json([
            'success' => true,
            'user' => $user
        ]);
    }

    public function updateUserTool(Request $request, $id)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:users_zalo_mkt,email,' . $id,
        ]);

        try {
            $user = UserZaloMkt::find($id);
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'error' => 'Người dùng không tồn tại'
                ], 404);
            }

            $updateData = [
                'email' => $validated['email'],
                'phone' => $request->phone,
                'address' => $request->address,
                'fullname' => $request->fullname,
                'plan' => $request->plan,
                'is_active' => $request->is_active
            ];

            // Nếu plan thay đổi, cập nhật subscription_end_date
            if ($user->plan != $request->plan) {
                $planConfig = config('apps.common.zalo_mkt_plan_name.' . $request->plan);
                if ($planConfig && isset($planConfig['duration']) && $planConfig['duration'] > 0) {
                    $updateData['subscription_end_date'] = now()->addDays($planConfig['duration']);
                } else {
                    $updateData['subscription_end_date'] = null; // Vĩnh viễn
                }

            }

            $user->update($updateData);

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật thông tin thành công'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Có lỗi xảy ra khi cập nhật dữ liệu.'
            ], 500);
        }
    }

    public function deleteUserTool($id)
    {
        try {
            $user = UserZaloMkt::find($id);
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'error' => 'Người dùng không tồn tại'
                ], 404);
            }

            $user->delete();
            return response()->json([
                'success' => true,
                'message' => 'Xóa người dùng thành công'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Có lỗi xảy ra khi xóa người dùng.'
            ], 500);
        }
    }

    public function showUserTool($id)
    {
        $user = UserZaloMkt::find($id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'error' => 'Người dùng không tồn tại'
            ], 404);
        }
        return response()->json([
            'success' => true,
            'user' => $user
        ]);
    }

    public function showDataToolTransactionsTable()
    {
        // Gọi api giao dịch
        $response = Http::get('https://sbaygroup.net/global-apis/bun-vcb.php', [
            'key' => env('PAYMENT_VCB_KEY', 'tin_sbay_key_vcb'),
            'gidzl' => env('PAYMENT_VCB_GIDZL')
        ]);

        if ($response !== null) {
            $data = json_decode($response, true);

            if (json_last_error() === JSON_ERROR_NONE) {
                $filteredData = collect($data['data'] ?? [])->filter(function ($item) {
                    $createdAt = Carbon::createFromTimestamp($item['createdAt']);
                    $threeDaysAgo = Carbon::now()->subDays(3);

                    return $createdAt >= $threeDaysAgo
                        && strpos($item['memo'], 'TToan') === 0
                        && $item['type'] === 'deposit';
                })->values()->all();
                // Đảm bảo trả về một mảng, ngay cả khi không có dữ liệu
                return response()->json(['data' => $filteredData]);
            } else {
                return response()->json([]);
            }
        } else {
            return response()->json([]);
        }
    }

    private function checkPayment($email, $appId, $userId)
    {
        // Gọi api giao dịch
        $response = Http::get('https://sbaygroup.net/global-apis/bun-vcb.php', [
            'key' => env('PAYMENT_VCB_KEY', 'tin_sbay_key_vcb'),
            'gidzl' => env('PAYMENT_VCB_GIDZL')
        ]);

        if ($response !== null) {
            $data = json_decode($response, true);

            if (json_last_error() === JSON_ERROR_NONE) {
                // Lấy 30 giao dịch gần nhất
                $filteredData = collect($data['data'] ?? [])
                    ->filter(function ($item) use ($email) {
                        // Kiểm tra memo bắt đầu bằng "TToan" và chứa email người dùng
                        return strpos($item['memo'], 'TToan') === 0
                            && strpos($item['memo'], $email) !== false
                            && $item['type'] === 'deposit';
                    })
                    ->take(30)
                    ->values()
                    ->all();

                if (!empty($filteredData)) {
                    // Tìm user theo ID
                    $user = User::find($userId);

                    if ($user) {
                        // Lấy số tiền từ giao dịch đầu tiên (gần nhất)
                        $amount = $filteredData[0]['amount'] ?? 0;

                        // Xác định plan dựa trên số tiền
                        $plan = null;
                        $zaloMktPlane = config('apps.common.zalo_mkt_plan_name');
                        $foundPlan = false;

                        // Tìm plan phù hợp với số tiền
                        foreach ($zaloMktPlane as $key => $config) {
                            if ($config['amount'] == $amount) {
                                $foundPlan = true;
                                // Cập nhật thông tin người dùng
                                $user->plan = $key;
                                $user->subscription_end_date = Carbon::now()->addDays($config['duration']);
                                $user->is_active = true;
                                $user->save();

                                $plan = $config['name'];
                                break;
                            }
                        }

                        if ($foundPlan) {
                            return [
                                'success' => true,
                                'message' => 'Thanh toán thành công',
                                'user' => $user,
                                'plan' => $plan
                            ];
                        } else {
                            return [
                                'success' => false,
                                'message' => 'Không tìm thấy gói phù hợp với số tiền thanh toán'
                            ];
                        }
                    }
                }

                return [
                    'success' => false,
                    'message' => 'Không tìm thấy giao dịch phù hợp'
                ];
            }
        }

        return [
            'success' => false,
            'message' => 'Không thể kết nối đến dịch vụ thanh toán'
        ];
    }

    public function checkPaymentTool(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'app_id' => 'required|numeric',
            'user_id' => 'required|numeric'
        ]);

        $result = $this->checkPayment(
            $validated['email'],
            $validated['app_id'],
            $validated['user_id']
        );

        return response()->json($result);
    }

    private function getPlanName($planId)
    {
        $planConfig = config('apps.common.zalo_mkt_plan_name.' . $planId);
        return $planConfig ? $planConfig['name'] : 'Không xác định';
    }

    private function formatSubscriptionDate($date)
    {
        if (!$date) {
            return 'Vĩnh viễn';
        }
        return Carbon::parse($date)->format('d/m/Y');
    }
}
