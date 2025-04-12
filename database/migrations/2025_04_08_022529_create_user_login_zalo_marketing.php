marketing.php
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
        Schema::create('users_zalo_mkt', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->text('fullname')->nullable();
            $table->integer('plan')->default(0); // 0: trial, 1: 1_month, 2: 3_month, 3: 6_month, 4: 1_year, 5: lifetime
            $table->timestamp('subscription_end_date')->nullable();
            $table->unsignedBigInteger('sbay_account_id')->nullable();
            $table->string('created_by')->nullable();
            $table->enum('user_type', ['admin', 'user', 'manager'])->default('user');
            $table->boolean('is_active')->default(true);
            $table->rememberToken();
            $table->timestamps();

            // Foreign key relation nếu bạn có bảng users của sbay
            // $table->foreign('sbay_account_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users_zalo_mkt');
    }
};
