<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'booking';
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
        'ticket_code', // Trả về của bus: Đây là ticket_code trả về khi payment xong
        'vxr_transaction_id', // Trả về của bus: Đây là vxr_transaction_id trả về khi payment xong
        'pickup_id', // Tàu là picket_date
        'drop_off_info',
        'drop_off_point_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'user_id',
        'type', // 0: Bus / 1: Train
        'passengers' // Mảng hành khách chỉ có ở train
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    // Trong model Booking.php
    public static function createMany(array $data)
    {
        $instances = [];
        foreach ($data as $item) {
            $instances[] = self::create($item);
        }
        return $instances;
    }
}
