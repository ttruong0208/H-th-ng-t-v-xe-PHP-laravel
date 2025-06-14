<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class AdminSettingController extends Controller
{
    /**
     * Hiển thị trang cài đặt
     */
    public function index()
    {
        // Lấy cài đặt theo nhóm và sắp xếp theo thứ tự
        $generalSettings = Setting::where('group', 'general')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $contactSettings = Setting::where('group', 'contact')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $socialSettings = Setting::where('group', 'social')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $commissionSettings = Setting::where('group', 'commission')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $paymentSettings = Setting::where('group', 'payment')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('admin.setting.index', compact(
            'generalSettings',
            'contactSettings',
            'socialSettings',
            'commissionSettings',
            'paymentSettings'
        ));
    }

    /**
     * Lưu cài đặt
     */
    public function save(Request $request)
    {
        try {
            // Lấy tất cả dữ liệu từ form trừ token
            $settingsData = $request->except('_token');

            // Validate dữ liệu đầu vào
            $validatedData = $this->validateSettingsData($settingsData);

            // Cập nhật từng cài đặt
            foreach ($validatedData as $key => $value) {
                $this->updateSettingValue($key, $value);
            }

            // Xóa cache để áp dụng thay đổi mới
            Setting::clearCache();

            return redirect()->route('admin.settings.index')
                ->with('success', 'Cập nhật cài đặt thành công!');
        } catch (\Exception $e) {
            error_log('Lỗi khi lưu cài đặt: ' . $e->getMessage());

            return redirect()->route('admin.settings.index')
                ->with('error', 'Có lỗi xảy ra khi lưu cài đặt. Vui lòng thử lại!');
        }
    }

    public function updateLogo(Request $request)
    {
        try {
            if ($request->hasFile('logo')) {
                $file = $request->file('logo');

                // Kiểm tra loại tệp
                $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
                if (!in_array($file->getMimeType(), $allowedTypes)) {
                    return response()->json(['success' => false, 'message' => 'Chỉ chấp nhận hình ảnh (JPEG, PNG, GIF)'], 400);
                }

                $originalName = $file->getClientOriginalName();
                $filename = time() . '_' . preg_replace('/[^A-Za-z0-9\._-]/', '', $originalName); // Làm sạch tên tệp
                $targetDir = public_path('images/logo/');

                // Đảm bảo thư mục tồn tại với quyền rõ ràng
                if (!File::isDirectory($targetDir)) {
                    File::makeDirectory($targetDir, 0755, true);
                }

                // Di chuyển tệp và kiểm tra
                if ($file->move($targetDir, $filename)) { // Sử dụng $targetDir và $filename riêng biệt
                    $fullPath = $targetDir . $filename;
                    if (File::exists($fullPath) && getimagesize($fullPath)) {
                        $url = 'images/logo/' . $filename; // URL không cần /public

                        Setting::updateOrCreate(['key' => 'admin_logo'], ['value' => $url, 'type' => 'text']);

                        return response()->json(['status' => 'success', 'data' => asset($url), 'message' => 'Cập nhật logo thành công'], 200);
                    } else {
                        return response()->json(['status' => 'error', 'message' => 'Tệp không phải là hình ảnh hợp lệ'], 500);
                    }
                } else {
                    return response()->json(['status' => 'error', 'message' => 'Lỗi khi di chuyển tệp: ' . json_encode(error_get_last())], 500);
                }
            }
            return response()->json(['status' => 'error', 'message' => 'Không có tệp nào được tải lên'], 400);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Lỗi hệ thống: ' . $e->getMessage()], 500);
        }
    }

    public function indexLogo()
    {
        $logo =  Setting::where('key', 'admin_logo')->value('value') ?? 'Sbaygroup';
            
        return response()->json([
            'status' => 'success',
            'message' => "Fetch logo admin successfully",
            'data' => asset($logo)
        ], 200);
    }


    /**
     * Validate dữ liệu cài đặt
     */
    private function validateSettingsData(array $data): array
    {
        $validatedData = [];

        foreach ($data as $key => $value) {
            $setting = Setting::where('key', $key)->where('is_active', true)->first();

            if (!$setting) {
                continue; // Bỏ qua nếu setting không tồn tại hoặc không active
            }

            // Validate theo type
            switch ($setting->type) {
                case 'number':
                    $validatedData[$key] = is_numeric($value) ? $value : 0;
                    break;
                case 'boolean':
                    $validatedData[$key] = $value ? 1 : 0;
                    break;
                case 'text':
                default:
                    $validatedData[$key] = is_string($value) ? trim($value) : '';
                    break;
            }
        }

        return $validatedData;
    }

    /**
     * Cập nhật giá trị setting
     */
    private function updateSettingValue(string $key, $value): bool
    {
        $setting = Setting::where('key', $key)->where('is_active', true)->first();

        if (!$setting) {
            return false;
        }

        // Xử lý giá trị theo type
        switch ($setting->type) {
            case 'boolean':
                $setting->value = $value ? '1' : '0';
                break;
            case 'number':
                $setting->value = (string) $value;
                break;
            default:
                $setting->value = (string) $value;
                break;
        }

        return $setting->save();
    }


    public function indexTheme()
    {
        $settings = [
            'sidebarColor' => Setting::where('key', 'admin_sidebar_color')->value('value') ?? '#ffffff',
            'textColor' => Setting::where('key', 'admin_text_color')->value('value') ?? 'black',
            'hoverColor' => Setting::where('key', 'admin_hover_color')->value('value') ?? '#0E1726',
        ];

        return response()->json([
            'status' => 'success',
            'message' => "Fetch theme settings successfully",
            'data' => $settings
        ], 200);
    }

    public function updateTheme(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'selectedColor' => ['nullable', 'string'],
            'selectedTextColor' => ['nullable', 'string'],
            'selectedHoverColor' => ['nullable', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid color format.',
                'errors' => $validator->errors(),
            ], 422);
        }
        if ($request->has('selectedColor') && $request->has('selectedTextColor') && $request->has('selectedHoverColor')) {
            Setting::updateOrCreate(['key' => 'admin_sidebar_color'], ['value' => $request->selectedColor, 'type' => 'text']);
            Setting::updateOrCreate(['key' => 'admin_text_color'],    ['value' => $request->selectedTextColor, 'type' => 'text']);
            Setting::updateOrCreate(['key' => 'admin_hover_color'],   ['value' => $request->selectedHoverColor, 'type' => 'text']);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Theme settings updated successfully.',
            'data' => [
                'selectedColor' => $request->selectedColor,
                'selectedTextColor' => $request->selectedTextColor,
                'selectedHoverColor' => $request->selectedHoverColor,
            ],
        ], 200);
    }
}
