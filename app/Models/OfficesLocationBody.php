<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfficesLocationBody extends Model
{
    protected $table = 'offices_location_bodies';

    protected $fillable = [
        'office_name_ar',
        'office_name_en',
        'address_ar',
        'address_en',
        'phone',
        'email',
    ];
}
