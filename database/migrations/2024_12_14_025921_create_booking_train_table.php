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
        Schema::create('booking_train', function (Blueprint $table) {
            $table->id();
            $table->string('order_code');
            $table->string('trip_code');
            $table->string('user_id')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('customer_phone');
            $table->string('customer_email')->nullable();
            $table->tinyText('seats');
            $table->string('price');
            $table->tinyText('status');
            $table->tinyText('code')->nullable();
            $table->tinyText('booking_code');
            $table->tinyText('tickets');
            $table->tinyText('pickup_date')->nullable();
            $table->tinyText('route_name');
            $table->json('passengers');
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_train');
    }
};
