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
        Schema::create('gpt_assistants', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable(); // ID người dùng
            $table->string('user_agent')->nullable(); // Thông tin user agent
            $table->string('assistant_id')->unique(); // ID chuỗi từ GPT API
            $table->timestamps();
        });

        Schema::table('gpt_threads', function (Blueprint $table) {
            $table->foreign('assistant_id') // Tạo khóa ngoại
                ->references('assistant_id')
                ->on('gpt_assistants')
                ->onDelete('cascade'); // Xóa thread sẽ xóa các message liên quan
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gpt_threads', function (Blueprint $table) {
            $table->dropForeign(['assistant_id']);
        });
        Schema::dropIfExists('gpt_assistants');
    }
};
