<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fertilizer extends Model
{
     protected $fillable = [
        'name',
        'value_increase',
        'value_increase_amount',
        'reduce_grow_time',
        'grow_time_reduction',
        'description',
    ];
}
