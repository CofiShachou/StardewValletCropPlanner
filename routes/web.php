<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CropController;
use App\Http\Controllers\FertilizerController;
use App\Http\Controllers\Proba;
use App\Http\Controllers\PlantCropController;
use App\Http\Controllers\RePlantCropsController;


// Route::get('/', function () {return view('index');});
Route::get('/', [RePlantCropsController::class,"index"]);
Route::get('/getRePlantCrops', [RePlantCropsController::class,"getRePlantCrops"]);
Route::post('/getCropsForDay', [RePlantCropsController::class,"getCropsForDay"]);

Route::get("/register",function(){
    return view("register");
});
Route::get("/getFertilizers",[FertilizerController::class,'index']);
Route::get("/getCrops",[CropController::class,'index']);

Route::post("/register",[Proba::class,'reg']);

Route::post("/plantCrop",[PlantCropController::class,"index"]);
