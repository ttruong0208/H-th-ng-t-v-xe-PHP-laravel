<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Threads;

class Assistant extends Model
{
    protected $table = 'gpt_assistants';
    public $timestamps = true;

    protected $fillable = [
        'assistant_id',
        'user_id',
        'user_agent',
    ];

    public function threads()
    {
        return $this->hasMany(Threads::class, 'thread_id', 'thread_id');
    }
}
