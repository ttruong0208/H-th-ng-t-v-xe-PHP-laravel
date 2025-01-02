<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('threads_gpt', function (Blueprint $table) {
            $table->id(); // Khóa chính tự tăng
            $table->unsignedBigInteger('user_id')->nullable(); // ID người dùng
            $table->string('user_agent')->nullable(); // Thông tin user agent
            $table->string('thread_id')->unique(); // ID chuỗi từ GPT API
            $table->timestamps(); // Tự động thêm created_at và updated_at
        });

        // Sửa đổi bảng messages_gpt để liên kết với threads_gpt
        Schema::table('messages_gpt', function (Blueprint $table) {
            $table->foreign('thread_id') // Tạo khóa ngoại
                ->references('thread_id')
                ->on('threads_gpt')
                ->onDelete('cascade'); // Xóa thread sẽ xóa các message liên quan
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        // Xóa khóa ngoại trước khi xóa bảng
        Schema::table('messages_gpt', function (Blueprint $table) {
            $table->dropForeign(['thread_id']);
        });

        Schema::dropIfExists('threads_gpt');
    }
};
