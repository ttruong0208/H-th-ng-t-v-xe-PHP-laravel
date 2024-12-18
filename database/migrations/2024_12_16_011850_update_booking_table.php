<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('booking', function (Blueprint $table) {
            // Thêm các cột mới
            $table->string('surcharge_pickup', 10, 2)->nullable()->after('price'); // số tiền phụ thu điểm đón
            $table->tinyInteger('surcharge_type_pickup')->nullable()->after('surcharge_pickup'); // 1: nhà xe thu, 2: vexere thu
            $table->string('surcharge_drop', 10, 2)->nullable()->after('surcharge_type_pickup'); // số tiền phụ thu điểm về
            $table->tinyInteger('surcharge_type_drop')->nullable()->after('surcharge_drop');
            $table->string('pickup_info')->nullable()->after('pickup_id'); // điểm đón
            $table->integer('drop_off_id')->nullable()->after('pickup_info'); // lưu chung cho drop_off_id và trung chuyển
            $table->timestamp('expires_at')->nullable();
            // Sửa đổi cột hiện có
            $table->string('type')->nullable()->change(); // Bổ sung nullable cho cột type nếu chưa có

            // Xóa cột không còn dùng 
            $table->dropColumn('passengers');
            $table->dropColumn('drop_off_point_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('booking', function (Blueprint $table) {
            // Xóa các cột đã thêm
            $table->dropColumn('surcharge_pickup');
            $table->dropColumn('surcharge_type_pickup');
            $table->dropColumn('surcharge_drop');
            $table->dropColumn('surcharge_type_drop');
            $table->dropColumn('pickup_info');
            $table->dropColumn('drop_off_id');
            $table->dropColumn('expires_at');
            
            // Đổi lại các cột đã thay đổi
            $table->tinyText('drop_off_point_id')->nullable()->change();
            $table->tinyText('type')->nullable()->change();

            // Thêm lại các cột đã xóa
            $table->json('passengers')->nullable();
        });
    }
};
