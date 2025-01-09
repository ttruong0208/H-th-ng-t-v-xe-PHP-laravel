<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Messages;
use App\Models\Assistant;

class Threads extends Model
{
    protected $table = 'gpt_threads';
    public $timestamps = true;

    protected $fillable = [
        'assistant_id',
        'user_id',
        'user_agent',
        'thread_id', // ID từ GPT API
    ];

    public function assistant()
    {
        return $this->belongsTo(Assistant::class, 'assistant_id', 'assistant_id');
    }

    public function messages()
    {
        return $this->hasMany(Messages::class, 'thread_id', 'thread_id');
    }

    public function firstMessage()
    {
        return $this->hasOne(Messages::class, 'thread_id', 'thread_id')->latest();
    }
}
