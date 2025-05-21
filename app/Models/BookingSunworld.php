<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BookingSunworld extends Model
{
    use HasFactory;

    protected $table = 'booking_sunworld';

    protected $fillable = [
        'products',
        'third_party_number',
        'email',
        'mobile',
        'fullname',
        'special_request',
        'booking_status',
        'updated_at',
        'created_at'
    ];

    protected $casts = [
        'products' => 'array',
    ];

    /**
     * Lấy thông tin order liên quan
     */
    public function order(): HasOne
    {
        return $this->hasOne(OrderSunworld::class, 'booking_id');
    }
}
