<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Mảng cài đặt mặc định
        $defaultSettings = [
            // Nhóm general - Thông tin chung
            [
                'key' => 'site_name',
                'value' => 'SBay Travel',
                'group' => 'general',
                'type' => 'text',
                'description' => 'Tên website',
                'is_public' => true,
                'is_active' => true,
                'sort_order' => 0,
            ],
            [
                'key' => 'site_description',
                'value' => 'Đặt vé SunWorld, vé tàu, vé xe giá tốt',
                'group' => 'general',
                'type' => 'text',
                'description' => 'Mô tả website',
                'is_public' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'key' => 'site_logo',
                'value' => '/images/logo.png',
                'group' => 'general',
                'type' => 'text',
                'description' => 'Logo website',
                'is_public' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],

            // Logo admin
            [
                'key' => 'admin_logo',
                'value' => 'Sbaygroup',
                'group' => 'general',
                'type' => 'text',
                'description' => 'Logo trang admin',
                'is_public' => true,
                'is_active' => true,
                'sort_order' => 5
            ],

            [
                'key' => 'site_favicon',
                'value' => '/favicon.ico',
                'group' => 'general',
                'type' => 'text',
                'description' => 'Favicon của website',
                'is_public' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],

            // Nhóm contact - Thông tin liên hệ
            [
                'key' => 'contact_email',
                'value' => 'info@sbaytravel.com',
                'group' => 'contact',
                'type' => 'text',
                'description' => 'Email liên hệ',
                'is_public' => true,
                'is_active' => true,
                'sort_order' => 0,
            ],
            [
                'key' => 'contact_phone',
                'value' => '1900 1234',
                'group' => 'contact',
                'type' => 'text',
                'description' => 'Số điện thoại liên hệ',
                'is_public' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'key' => 'contact_address',
                'value' => 'Hà Nội, Việt Nam',
                'group' => 'contact',
                'type' => 'text',
                'description' => 'Địa chỉ liên hệ',
                'is_public' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],

            // Nhóm social - Mạng xã hội
            [
                'key' => 'social_facebook',
                'value' => 'https://facebook.com/sbaytravel',
                'group' => 'social',
                'type' => 'text',
                'description' => 'Facebook page',
                'is_public' => true,
                'is_active' => true,
                'sort_order' => 0,
            ],
            [
                'key' => 'social_youtube',
                'value' => 'https://youtube.com/sbaytravel',
                'group' => 'social',
                'type' => 'text',
                'description' => 'Kênh Youtube',
                'is_public' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],

            // Nhóm commission - Hoa hồng
            [
                'key' => 'commission_bus',
                'value' => '10000',
                'group' => 'commission',
                'type' => 'number',
                'description' => 'Phí hoa hồng cho vé xe (VND)',
                'is_public' => false,
                'is_active' => true,
                'sort_order' => 0,
            ],
            [
                'key' => 'commission_train',
                'value' => '10000',
                'group' => 'commission',
                'type' => 'number',
                'description' => 'Phí hoa hồng cho vé tàu (VND)',
                'is_public' => false,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'key' => 'commission_sunworld',
                'value' => '10000',
                'group' => 'commission',
                'type' => 'number',
                'description' => 'Phí hoa hồng cho vé SunWorld',
                'is_public' => false,
                'is_active' => true,
                'sort_order' => 2,
            ],

            // Nhóm payment - Thanh toán
            [
                'key' => 'payment_account_name',
                'value' => 'SBay Travel',
                'group' => 'payment',
                'type' => 'text',
                'description' => 'Tên tài khoản ngân hàng',
                'is_public' => true,
                'is_active' => true,
                'sort_order' => 0,
            ],
            [
                'key' => 'payment_account_number',
                'value' => '0123456789',
                'group' => 'payment',
                'type' => 'text',
                'description' => 'Số tài khoản ngân hàng',
                'is_public' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'key' => 'payment_bank_name',
                'value' => 'VCB',
                'group' => 'payment',
                'type' => 'text',
                'description' => 'Tên ngân hàng',
                'is_public' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],

            // Nhóm theme sidebar
            [
                'key' => 'admin_sidebar_color',
                'value' => '#ffffff',
                'group' => 'general',
                'type' => 'text',
                'description' => 'Màu cho sidebar',
                'is_public' => true,
                'is_active' => true,
                'sort_order' => 4
            ],

            [
                'key' => 'admin_text_color',
                'value' => 'black',
                'group' => 'general',
                'type' => 'text',
                'description' => 'Màu cho text sidebar',
                'is_public' => true,
                'is_active' => true,
                'sort_order' => 4
            ],

            [
                'key' => 'admin_hover_color',
                'value' => '#0E1726',
                'group' => 'general',
                'type' => 'text',
                'description' => 'Màu cho text sidebar khi hover',
                'is_public' => true,
                'is_active' => true,
                'sort_order' => 4
            ],


            

        ];

        // Thêm timestamp vào mỗi dòng dữ liệu và tiến hành insert
        foreach ($defaultSettings as $setting) {
            DB::table('settings')->insertOrIgnore(array_merge($setting, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
