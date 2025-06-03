<?php

namespace App\Helpers;

use App\Models\Setting;

class SettingsHelper
{
    /**
     * Lấy giá trị setting
     */
    public static function get(string $key, $default = null)
    {
        return Setting::get($key, $default);
    }

    /**
     * Lấy tất cả settings theo nhóm
     */
    public static function getByGroup(string $group): array
    {
        return Setting::getByGroup($group);
    }

    /**
     * Lấy commission cho bus
     */
    public static function getCommissionBus(): int
    {
        return (int) self::get('commission_bus', 10000);
    }

    /**
     * Lấy commission cho train
     */
    public static function getCommissionTrain(): int
    {
        return (int) self::get('commission_train', 10000);
    }

    /**
     * Lấy commission cho sunworld (số tiền VNĐ)
     */
    public static function getCommissionSunworld(): int
    {
        return (int) self::get('commission_sunworld', 15000);
    }

    /**
     * Lấy thông tin thanh toán
     */
    public static function getPaymentInfo(): array
    {
        return [
            'account_name' => self::get('payment_account_name', 'SBay Travel'),
            'account_number' => self::get('payment_account_number', ''),
            'bank_name' => self::get('payment_bank_name', 'VCB'),
        ];
    }

    /**
     * Lấy thông tin liên hệ
     */
    public static function getContactInfo(): array
    {
        return [
            'email' => self::get('contact_email', ''),
            'phone' => self::get('contact_phone', ''),
            'address' => self::get('contact_address', ''),
        ];
    }

    /**
     * Lấy thông tin mạng xã hội
     */
    public static function getSocialLinks(): array
    {
        return [
            'facebook' => self::get('social_facebook', ''),
            'youtube' => self::get('social_youtube', ''),
        ];
    }

    /**
     * Lấy thông tin chung của site
     */
    public static function getSiteInfo(): array
    {
        return [
            'name' => self::get('site_name', 'SBay Travel'),
            'description' => self::get('site_description', ''),
            'logo' => self::get('site_logo', '/images/logo.png'),
            'favicon' => self::get('site_favicon', '/favicon.ico'),
        ];
    }
}
