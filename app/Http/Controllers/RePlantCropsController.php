<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PlantCrop;

class RePlantCropsController extends Controller
{
    public function index(){
        $cropsData=PlantCrop::with(['getCrop','getFertilizer'])->get();
        return view("index",["cropsData"=>$cropsData]);
        // return view("index");
        // return $cropsData;
    }
    public function getRePlantCrops(){
        $cropsData=PlantCrop::with(['getCrop','getFertilizer'])->get();
        return ["cropsData"=>$cropsData];
    }
    public function getCropsForDay(Request $req){
        $cropsForDay=PlantCrop::with(["getCrop","getFertilizer"])->where("day",$req->day)->get();
        return ["cropsForDay"=>$cropsForDay];
    }
}
