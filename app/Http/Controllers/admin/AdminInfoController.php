<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class AdminInfoController extends Controller
{
    // Constants cho avatar upload
    const AVATAR_MAX_SIZE_KB = 5120; // 5MB
    const ALLOWED_IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    /**
     * Kiểm tra file có phải là hình ảnh hợp lệ không
     * Không sử dụng php_fileinfo extension
     */
    private function isValidImageFile($file, $allowedExtensions = self::ALLOWED_IMAGE_EXTENSIONS)
    {
        // Kiểm tra extension
        $fileExtension = strtolower($file->getClientOriginalExtension());
        if (!in_array($fileExtension, $allowedExtensions)) {
            return [
                'valid' => false,
                'message' => 'File phải có định dạng: ' . implode(', ', $allowedExtensions),
                'extension' => null
            ];
        }

        // Kiểm tra file có thực sự là hình ảnh không
        $imageInfo = @getimagesize($file->getPathname());
        if ($imageInfo === false) {
            return [
                'valid' => false,
                'message' => 'File không phải là hình ảnh hợp lệ',
                'extension' => null
            ];
        }

        return [
            'valid' => true,
            'message' => 'File hợp lệ',
            'extension' => $fileExtension
        ];
    }
    public function index()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->withErrors('Vui lòng đăng nhập lại');
        }
        return view('admin.account.info', compact('user'));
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

        if (!$admin) {
            return back()->withErrors(['error' => 'Vui lòng đăng nhập lại']);
        }

        // Kiểm tra mật khẩu hiện tại
        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng']);
        }

        // Cập nhật mật khẩu mới
        $admin->password = Hash::make($request->new_password);
        $admin->save();

        return back()->with('success', 'Đổi mật khẩu thành công');
    }

    /**
     * Upload avatar via API
     *
     * Sử dụng validation không phụ thuộc vào php_fileinfo extension
     * để tránh lỗi "Unable to guess the MIME type" trên server production
     */
    public function uploadAvatar(Request $request)
    {
        try {
            // Validation cơ bản không dựa vào MIME type
            $validator = Validator::make($request->all(), [
                'avatar' => 'required|file|max:' . self::AVATAR_MAX_SIZE_KB,
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 400);
            }

                                    // Kiểm tra file hình ảnh
            $file = $request->file('avatar');
            $validation = $this->isValidImageFile($file);

            if (!$validation['valid']) {
                return response()->json([
                    'success' => false,
                    'message' => $validation['message']
                ], 400);
            }

            $fileExtension = $validation['extension'];

            /** @var User $admin */
            $admin = Auth::user();
            if (!$admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vui lòng đăng nhập lại'
                ], 401);
            }

            // Xóa avatar cũ nếu có
            if ($admin->avatar && Storage::disk('public')->exists($admin->avatar)) {
                Storage::disk('public')->delete($admin->avatar);
            }

            // Tạo tên file an toàn
            $fileName = 'avatar_' . $admin->id . '_' . time() . '.' . $fileExtension;

            // Upload avatar mới với tên file custom
            $avatarPath = $file->storeAs('avatars', $fileName, 'public');

            // Cập nhật database
            $admin->avatar = $avatarPath;
            $admin->save();

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật avatar thành công!',
                'data' => [
                    'avatar_url' => Storage::url($avatarPath)
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi tải lên: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Change password via API
     */
    public function changePasswordApi(Request $request)
    {
        try {
            // Validation
            $validator = Validator::make($request->all(), [
                'current_password' => 'required',
                'new_password' => 'required|min:6',
                'confirm_password' => 'required|same:new_password',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 400);
            }

            /** @var User $admin */
            $admin = Auth::user();
            if (!$admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vui lòng đăng nhập lại'
                ], 401);
            }

            // Kiểm tra mật khẩu hiện tại
            if (!Hash::check($request->current_password, $admin->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mật khẩu hiện tại không đúng'
                ], 400);
            }

            // Cập nhật mật khẩu mới
            $admin->password = Hash::make($request->new_password);
            $admin->save();

            return response()->json([
                'success' => true,
                'message' => 'Đổi mật khẩu thành công!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }
}
