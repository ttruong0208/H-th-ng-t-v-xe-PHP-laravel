<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingTrain extends Model
{
    protected $table = 'booking_train';
    protected $primaryKey = 'id';

    protected $fillable = [
        'order_code',
        'trip_code',
        'seats',
        'price',
        'status',
        'code', // Trả về của train: Đây là order_code trả về khi payment xong
        'booking_code',
        'tickets',
        'pickup_date',
        'ticket_code', // Trả về của bus: Đây là ticket_code trả về khi payment xong
        'customer_name',
        'customer_phone',
        'customer_email',
        'user_id',
        'passengers' // Mảng hành khách chỉ có ở train
    ];
}
