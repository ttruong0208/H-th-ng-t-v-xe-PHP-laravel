<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QasCategory extends Model
{
    protected $table = 'qas_category';

    protected $fillable = [
        'id',
        'name',
        'icon_url',
        'status',
    ];
    
    public function qas()
    {
        return $this->hasMany(Qas::class, 'category_id');
    }
}
