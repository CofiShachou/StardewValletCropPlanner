<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Crop extends Model
{
    protected $fillable=[
        "name",
        "growth_time",
        "regrowable",
        "regrow_time",
        "price",
        "image",
        "season"
    ];
}
