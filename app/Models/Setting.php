<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
        'description',
        'is_public',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Lấy giá trị setting theo key
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function get($key, $default = null)
    {
        // Cache key để tăng hiệu suất
        $cacheKey = "setting_{$key}";

        // Kiểm tra cache trước
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        // Nếu không có trong cache, truy vấn DB
        $setting = self::where('key', $key)->where('is_active', true)->first();

        if (!$setting) {
            return $default;
        }

        // Xử lý giá trị theo loại dữ liệu
        $value = self::parseValue($setting->value, $setting->type);

        // Lưu vào cache trong 60 phút
        Cache::put($cacheKey, $value, 3600);

        return $value;
    }

    /**
     * Lấy nhiều cài đặt theo nhóm
     *
     * @param string $group
     * @return array
     */
    public static function getByGroup($group)
    {
        $cacheKey = "setting_group_{$group}";

        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $settings = self::where('group', $group)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $result = [];

        foreach ($settings as $setting) {
            $result[$setting->key] = self::parseValue($setting->value, $setting->type);
        }

        Cache::put($cacheKey, $result, 3600);

        return $result;
    }

    /**
     * Cập nhật giá trị setting
     *
     * @param string $key
     * @param mixed $value
     * @return bool
     */
    public static function updateValue($key, $value)
    {
        $setting = self::where('key', $key)->first();

        if (!$setting) {
            return false;
        }

        $setting->value = (string) $value;
        $success = $setting->save();

        // Xóa cache
        Cache::forget("setting_{$key}");
        Cache::forget("setting_group_{$setting->group}");

        return $success;
    }

    /**
     * Xóa cache của tất cả settings
     */
    public static function clearCache()
    {
        $settings = self::all();

        foreach ($settings as $setting) {
            Cache::forget("setting_{$setting->key}");
            Cache::forget("setting_group_{$setting->group}");
        }
    }

    /**
     * Chuyển đổi giá trị theo loại dữ liệu
     *
     * @param string $value
     * @param string $type
     * @return mixed
     */
    protected static function parseValue($value, $type)
    {
        switch ($type) {
            case 'boolean':
                return filter_var($value, FILTER_VALIDATE_BOOLEAN);
            case 'number':
                return is_numeric($value) ? (strpos($value, '.') !== false ? (float) $value : (int) $value) : 0;
            case 'json':
                return json_decode($value, true) ?: [];
            case 'array':
                return explode(',', $value);
            default:
                return $value;
        }
    }
}
