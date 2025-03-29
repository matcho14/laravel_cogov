<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Introductionhead extends Model
{
    protected $table = 'introductionheads';
    protected $fillable = [
        'title_ar',
        'title_en',
        'description_ar',
        'description_en',
        'image',
    ];
}
