<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Qas extends Model
{
    use HasFactory;
     
    protected $table = 'qas';

    protected $fillable = [
        'id',
        'question',
        'answer',
        'category_id',
        'status',
    ];

    public function category()
    {
        return $this->belongsTo(QasCategory::class, 'category_id');
    }
}
