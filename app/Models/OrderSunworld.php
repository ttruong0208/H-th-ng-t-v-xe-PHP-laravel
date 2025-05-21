<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class OrderSunworld extends Model
{
    use HasFactory;

    protected $table = 'order_sunworld';

    protected $fillable = [
        'order_code',
        'order_status',
        'order_date',
        'booking_id',
        'user_id',
        'is_send_email'
    ];

    protected $casts = [
        'order_date' => 'datetime',
    ];

    /**
     * Lấy thông tin booking liên quan
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(BookingSunworld::class, 'booking_id');
    }
}
