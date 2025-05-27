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
        // Tạo bảng order_sunworld mới
        Schema::create('order_sunworld', function (Blueprint $table) {
            $table->id();
            $table->string('order_code')->nullable();
            $table->integer('order_status')->nullable();
            $table->timestamp('order_date')->nullable();
            $table->unsignedBigInteger('booking_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->integer('is_send_email')->default(0);
            $table->timestamps();

            // Tạo liên kết đến bảng booking_sunworld
            $table->foreign('booking_id')->references('id')->on('booking_sunworld')->onDelete('set null');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });

        // Cập nhật cấu trúc bảng booking_sunworld để phù hợp với payload
        if (Schema::hasTable('booking_sunworld')) {
            // Xóa các cột cũ nếu tồn tại để tránh lỗi
            Schema::table('booking_sunworld', function (Blueprint $table) {
                $columns = ['order_code', 'order_status', 'customer_name', 'customer_email', 'customer_phone'];
                foreach ($columns as $column) {
                    if (Schema::hasColumn('booking_sunworld', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });

            // Thêm các cột mới
            Schema::table('booking_sunworld', function (Blueprint $table) {
                if (!Schema::hasColumn('booking_sunworld', 'products')) {
                    $table->json('products')->nullable();
                }
                if (!Schema::hasColumn('booking_sunworld', 'third_party_number')) {
                    $table->string('third_party_number')->nullable();
                }
                if (!Schema::hasColumn('booking_sunworld', 'email')) {
                    $table->string('email')->nullable();
                }
                if (!Schema::hasColumn('booking_sunworld', 'mobile')) {
                    $table->string('mobile')->nullable();
                }
                if (!Schema::hasColumn('booking_sunworld', 'fullname')) {
                    $table->string('fullname')->nullable();
                }
                if (!Schema::hasColumn('booking_sunworld', 'special_request')) {
                    $table->string('special_request')->nullable();
                }
                if (!Schema::hasColumn('booking_sunworld', 'booking_status')) {
                    $table->integer('booking_status')->default(0);
                }
            });
        } else {
            // Tạo bảng booking_sunworld mới nếu chưa tồn tại
            Schema::create('booking_sunworld', function (Blueprint $table) {
                $table->id();
                $table->json('products');
                $table->string('third_party_number')->nullable();
                $table->string('email')->nullable();
                $table->string('mobile')->nullable();
                $table->string('fullname')->nullable();
                $table->string('special_request')->nullable();
                $table->integer('booking_status')->default(0);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Xóa bảng order_sunworld trước
        Schema::dropIfExists('order_sunworld');

        // Xóa hoặc khôi phục lại cấu trúc bảng booking_sunworld
        if (Schema::hasTable('booking_sunworld')) {
            // Xóa các cột đã thêm
            Schema::table('booking_sunworld', function (Blueprint $table) {
                $table->dropColumn(['products', 'third_party_number', 'email', 'mobile', 'fullname', 'booking_status', 'special_request']);
            });

            // Thêm lại các cột cũ nếu cần
            Schema::table('booking_sunworld', function (Blueprint $table) {
                $table->string('order_code')->nullable();
                $table->string('order_status')->nullable();
                $table->string('customer_name')->nullable();
                $table->string('customer_email')->nullable();
                $table->string('customer_phone')->nullable();
            });
        } else {
            // Xóa bảng booking_sunworld nếu nó được tạo bởi migration này
            Schema::dropIfExists('booking_sunworld');
        }
    }
};
