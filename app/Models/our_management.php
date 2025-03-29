<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class our_management extends Model
{
    protected $fillable = [
        'name_ar',
        'name_en',
        'job_title_ar',
        'job_title_en',
        'image',
    ];
}
