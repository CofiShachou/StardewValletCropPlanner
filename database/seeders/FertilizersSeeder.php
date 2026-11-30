<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Fertilizer;

class FertilizersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fertilizers=[
            [
                "name"=>"Basic Fertelizer",
                "value_increase"=>true,
                "value_increase_amount"=>3,
                "reduce_grow_time"=>false,
                "grow_time_reduction"=>0,
                "description"=>"Increases the values of the crop for 3%.",
                "image"=>"basic_fertilizer.png",
            ],
            [
                "name"=>"Quality Fertelizer",
                "value_increase"=>true,
                "value_increase_amount"=>8,
                "reduce_grow_time"=>false,
                "grow_time_reduction"=>0,
                "description"=>"Increases the values of the crop for 8%.",
                "image"=>"quality_fertilizer.png",
            ],
            [
                "name"=>"Speed-Gro",
                "value_increase"=>false,
                "value_increase_amount"=>0,
                "reduce_grow_time"=>true,
                "grow_time_reduction"=>10,
                "description"=>"Reduces the grow time of the crop for 10%.",
                "image"=>"speed_gro.png",
            ],
            [
                "name"=>"Delux Speed-Gro",
                "value_increase"=>false,
                "value_increase_amount"=>0,
                "reduce_grow_time"=>true,
                "grow_time_reduction"=>25,
                "description"=>"Reduces the grow time of the crop for 25%.",
                "image"=>"deluxe_speed_gro.png",
            ]
        ];
        foreach($fertilizers as $f){
            Fertilizer::create($f);
        }
    }
}
