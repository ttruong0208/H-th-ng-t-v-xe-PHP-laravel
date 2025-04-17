<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserZaloMkt extends Model
{
    //
    use HasFactory;

    protected $table = 'users_zalo_mkt';
    protected $hidden = ['password'];
    protected $fillable = ['email', 'password', 'phone', 'address', 'fullname', 'plan', 'is_active', 'subscription_end_date'];
}
