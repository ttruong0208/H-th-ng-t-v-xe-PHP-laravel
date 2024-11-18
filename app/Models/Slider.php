<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory;
     
    protected $table = 'banner_page_searches';

    protected $fillable = [
        'slide_name',
        'slide_path',
        'link',
    ];
}
