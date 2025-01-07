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
        Schema::create('gpt_messages', function (Blueprint $table) {
            $table->id(); // Tự động tạo khóa chính
            $table->string('message_id')->nullable(); // ID của message
            $table->string('assistant_id')->nullable(); // ID của assistant
            $table->longText('content')->nullable(); // Nội dung tin nhắn
            $table->string('thread_id')->index(); // ID chuỗi tin nhắn
            $table->string('run_id')->nullable(); // ID chạy
            $table->tinyText('role')->nullable(); // Vai trò (user/assistant)
            $table->json('attachments')->nullable(); // File đính kèm
            $table->string('type')->nullable(); // Loại tin nhắn
            $table->timestamps(); // Tự động tạo cột created_at và updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('gpt_messages');
    }
};
