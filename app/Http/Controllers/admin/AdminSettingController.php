<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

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
}
