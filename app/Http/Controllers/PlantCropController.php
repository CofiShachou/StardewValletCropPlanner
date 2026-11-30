<?php

namespace App\Http\Controllers;
use App\Models\PlantCrop;
use Illuminate\Http\Request;

class PlantCropController extends Controller
{
    public function index(Request $req) {
        $data=$req->validate([
            // "user"=>["required","exists:user_id"],
            "crops"=>["required","exists:crops,id"],
            "fertilizer"=>["required","exists:fertilizers,id"],
            // "day"=>["required","min:1","max:28"],
            "ammount"=>["required","min:1"],
            // "fertilized"=>["required"],
        ]);
        $fertilized=false;
        if($data["fertilizer"]>0)  $fertilized=true;
        PlantCrop::create([
            "user_id"=>1,
            "crop_id"=>$data["crops"],
            "fertilizer_id"=>$data["fertilizer"],
            "ammount"=>$data["ammount"],
            "day"=>2,
            "fertilized"=>$fertilized,
        ]);
    }
}
