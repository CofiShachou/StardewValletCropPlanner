<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Season;

class SeasonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $seasons=["Spring","Summer","Autumn","Winter"];
        
        foreach($seasons as $s){
            Season::create(["name"=>$s]);
        }
    }
}
