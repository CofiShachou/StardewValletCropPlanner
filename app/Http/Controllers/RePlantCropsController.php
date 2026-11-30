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
}
