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
            $table->string('seats');
            $table->string('price');
            $table->string('status');
            $table->string('code');
            $table->string('booking_code');
            $table->string('tickets');
            $table->string('ticket_code');
            $table->date('pickup_date');
            $table->json('passengers');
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
