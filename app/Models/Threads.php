<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Messages;

class Threads extends Model
{
    protected $table = 'threads_gpt';

    protected $fillable = [
        'user_id',
        'user_agent',
        'thread_id', // ID từ GPT API
    ];

    public function messages()
    {
        return $this->hasMany(Messages::class, 'thread_id', 'thread_id');
    }

    public function firstMessage()
    {
        return $this->hasOne(Messages::class, 'thread_id', 'thread_id')->latest();
    }
}
