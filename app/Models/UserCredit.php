<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class UserCredit extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'credit', 'status', 'expire'];

    /**
     * Liên kết với User (Nhiều user credits thuộc về một user).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
