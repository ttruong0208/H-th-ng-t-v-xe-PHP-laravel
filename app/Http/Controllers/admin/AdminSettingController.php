<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class AdminSettingController extends Controller
{
    /**
     * Hiển thị trang cài đặt
     */
    public function index()
    {
        // Lấy cài đặt theo nhóm
        $generalSettings = Setting::where('group', 'general')->orderBy('sort_order')->get();
        $contactSettings = Setting::where('group', 'contact')->orderBy('sort_order')->get();
        $socialSettings = Setting::where('group', 'social')->orderBy('sort_order')->get();
        $commissionSettings = Setting::where('group', 'commission')->orderBy('sort_order')->get();
        $paymentSettings = Setting::where('group', 'payment')->orderBy('sort_order')->get();

        // Trả về view với dữ liệu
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
            $settings = $request->except('_token');

            // Cập nhật từng cài đặt
            foreach ($settings as $key => $value) {
                Setting::updateValue($key, $value);
            }

            // Xóa tất cả cache
            Setting::clearCache();

            // Nếu có thay đổi về commission, cập nhật file config
            if (isset($settings['commission_bus'])) {
                $this->updateConfigFile('commission.bus', (int) $settings['commission_bus']);
            }

            if (isset($settings['commission_train'])) {
                $this->updateConfigFile('commission.train', (int) $settings['commission_train']);
            }

            if (isset($settings['commission_sunworld'])) {
                $this->updateConfigFile('commission.sunworld', (int) $settings['commission_sunworld']);
            }

            return redirect()->route('admin.settings.index')
                ->with('success', 'Cập nhật cài đặt thành công');
        } catch (\Exception $e) {
            return redirect()->route('admin.settings.index')
                ->with('error', 'Đã xảy ra lỗi: ' . $e->getMessage());
        }
    }

    /**
     * Phương thức được chuyển từ AdminBookingController
     * Cập nhật file cấu hình
     */
    private function updateConfigFile($key, $value)
    {
        $configPath = config_path('apps/common.php');
        $config = include($configPath);

        // Phân tích khóa thành mảng (ví dụ: 'commission.bus' => ['commission', 'bus'])
        $keys = explode('.', $key);

        // Cập nhật giá trị trong mảng cấu hình
        $temp = &$config;
        foreach ($keys as $i => $k) {
            if ($i < count($keys) - 1) {
                $temp = &$temp[$k];
            } else {
                $temp[$k] = (int) $value;
            }
        }

        $content = "<?php\n\nreturn " . $this->varExport($config) . ";\n";

        // Ghi nội dung mới vào file
        file_put_contents($configPath, $content);
        Artisan::call('config:clear');
    }

    /**
     * Phương thức được chuyển từ AdminBookingController
     * Xuất biến thành chuỗi PHP
     */
    private function varExport($var, $indent = "")
    {
        switch (gettype($var)) {
            case 'string':
                return '\'' . addcslashes($var, "\\\$\'\r\n\t\v\f") . '\'';
            case 'array':
                $indexed = array_keys($var) === range(0, count($var) - 1);
                $r = [];
                foreach ($var as $key => $value) {
                    $r[] = "$indent    "
                        . ($indexed ? "" : $this->varExport($key) . " => ")
                        . $this->varExport($value, "$indent    ");
                }
                return "[\n" . implode(",\n", $r) . "\n" . $indent . "]";
            case 'boolean':
                return $var ? 'true' : 'false';
            case 'NULL':
                return 'null';
            case 'integer':
            case 'double':
            default:
                return (string) $var;
        }
    }

    /**
     * Phương thức cũ từ AdminBookingController - được giữ lại để tương thích
     */
    public function configSettings(Request $request)
    {
        // Chuyển hướng đến phương thức index mới
        return $this->index();
    }

    /**
     * Phương thức cũ từ AdminBookingController - được giữ lại để tương thích
     */
    public function saveConfigSettings(Request $request)
    {
        $commission = $request->commission;

        if ($commission) {
            try {
                // Cập nhật vào database (mới)
                Setting::updateValue('commission_bus', $commission);

                // Lấy cấu hình hiện tại và cập nhật (cũ)
                $config = config('apps.common.commission');
                $config['bus'] = $commission;
                config(['apps.common.commission' => $config]);

                // Lưu cấu hình vào file config/apps/common.php
                $this->updateConfigFile('commission.bus', (int) $commission);

                // Xóa cache
                Setting::clearCache();

                // Redirect về trang setting với thông báo thành công
                return redirect()->route('admin.settings.index')
                    ->with('success', 'Cập nhật chênh giá thành công');
            } catch (\Exception $e) {
                // Xử lý lỗi nếu có
                return redirect()->route('admin.settings.index')
                    ->with('error', 'Đã xảy ra lỗi: ' . $e->getMessage());
            }
        }

        // Trường hợp không có giá trị commission
        return redirect()->route('admin.settings.index')
            ->with('error', 'Không có giá trị chênh giá được cung cấp');
    }
}
