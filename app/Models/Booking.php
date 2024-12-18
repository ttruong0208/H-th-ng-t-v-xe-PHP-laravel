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
        'surcharge_pickup', // số tiền phụ thu điểm đón
        'surcharge_type_pickup', // 1: nhà xe thu => ko cộng tiền vào Tổng, 2: vexere thu => phải cộng vào tiền Tổng
        'surcharge_drop', // số tiền phụ thu điểm về 
        'surcharge_type_drop', // 
        'status',
        'code',
        'booking_code',
        'tickets',
        'ticket_code', // Trả về của bus: Đây là ticket_code trả về khi payment xong
        'vxr_transaction_id', // Trả về của bus: Đây là vxr_transaction_id trả về khi payment xong
        'pickup_id', // lưu chung cho pickup_id và trung chuyển
        'pickup_info', // điểm đón 
        'drop_off_id', // lưu chung cho pickup_id và trung chuyển
        'drop_off_info',
        'customer_name',
        'customer_phone',
        'customer_email',
        'user_id',
        'type', // 2 vs 3 là chguyeens đi hoặc về
        'expires_at',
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
