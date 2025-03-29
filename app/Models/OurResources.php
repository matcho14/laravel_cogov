<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OurResources extends Model
{
    protected $fillable = ['ask_ar', 'ask_en', 'answer_ar', 'answer_en'];
    public $timestamps = false;
}
