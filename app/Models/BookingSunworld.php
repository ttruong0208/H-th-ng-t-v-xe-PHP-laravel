<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingSunworld extends Model
{
    protected $table = 'booking_sunworld';
    protected $fillable = [
        'order_code',
        'order_status',
        'customer_name',
        'customer_email',
        'customer_phone'
    ];
}
