<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Crop;
use App\Models\Fertilizer;
class PlantCrop extends Model
{
    protected $fillable = [
        "user_id",
        "name",
        "crop_id",
        "fertilizer_id",
        "day",
        "ammount",
        "fertilized",
    ];
    public function getCrop(){
        return $this->belongsTo(Crop::class,'crop_id');
    }
    public function getFertilizer(){
        return $this->belongsTo(Fertilizer::class,'fertilizer_id');
    }
}
