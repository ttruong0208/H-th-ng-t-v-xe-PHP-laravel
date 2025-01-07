<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Threads;

class Messages extends Model
{
    protected $table = 'gpt_messages';

    protected $fillable = [
        'assistant_id',
        'content',
        'thread_id',
        'run_id',
        'role',
        'id',
        'attachments',
        'type',
    ];

    public function thread()
    {
        return $this->belongsTo(Threads::class, 'thread_id', 'thread_id');
    }
}
