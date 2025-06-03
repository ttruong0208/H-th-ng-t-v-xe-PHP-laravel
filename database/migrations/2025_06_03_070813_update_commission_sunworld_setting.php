<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Đảm bảo setting commission_sunworld tồn tại
        DB::table('settings')->updateOrInsert(
            ['key' => 'commission_sunworld'],
            [
                'key' => 'commission_sunworld',
                'value' => '15000',
                'group' => 'commission',
                'type' => 'number',
                'description' => 'Phí hoa hồng cho booking SunWorld',
                'is_public' => false,
                'is_active' => true,
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('settings')->where('key', 'commission_sunworld')->delete();
    }
};
