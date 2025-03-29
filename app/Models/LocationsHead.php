<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LocationsHead extends Model
{
    protected $table = 'locations_heads';
    protected $fillable = [
        'title_ar',
        'title_en',
        'description_ar',
        'description_en',
        'image',
    ];
}
