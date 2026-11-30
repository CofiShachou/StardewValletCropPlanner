<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Crop;

class CropSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $crops = [
            ["name" => "Parsnip", "growth_time" => 4, "regrowable" => false, "regrow_time" => 0, "price" => 35, "image" => "parsnip.png", "season_id" => 1],
            ["name" => "Green Bean", "growth_time" => 10, "regrowable" => true, "regrow_time" => 3, "price" => 40, "image" => "green_bean.png", "season_id" => 1],
            ["name" => "Cauliflower", "growth_time" => 12, "regrowable" => false, "regrow_time" => 0, "price" => 175, "image" => "cauliflower.png", "season_id" => 1],
            ["name" => "Potato", "growth_time" => 6, "regrowable" => false, "regrow_time" => 0, "price" => 80, "image" => "potato.png", "season_id" => 1],
            ["name" => "Kale", "growth_time" => 6, "regrowable" => false, "regrow_time" => 0, "price" => 110, "image" => "kale.png", "season_id" => 1],
            ["name" => "Garlic", "growth_time" => 4, "regrowable" => false, "regrow_time" => 0, "price" => 60, "image" => "garlic.png", "season_id" => 1],
            ["name" => "Rhubarb", "growth_time" => 13, "regrowable" => false, "regrow_time" => 0, "price" => 220, "image" => "rhubarb.png", "season_id" => 1],
            ["name" => "Strawberry", "growth_time" => 8, "regrowable" => true, "regrow_time" => 4, "price" => 120, "image" => "strawberry.png", "season_id" => 1],
            ["name" => "Blue Jazz", "growth_time" => 7, "regrowable" => false, "regrow_time" => 0, "price" => 50, "image" => "blue_jazz.png", "season_id" => 1],
            ["name" => "Tulip", "growth_time" => 6, "regrowable" => false, "regrow_time" => 0, "price" => 30, "image" => "tulip.png", "season_id" => 1],
            ["name" => "Unmilled Rice", "growth_time" => 8, "regrowable" => false, "regrow_time" => 0, "price" => 30, "image" => "unmilled_rice.png", "season_id" => 1],
            ["name" => "Carrot", "growth_time" => 3, "regrowable" => false, "regrow_time" => 0, "price" => 35, "image" => "carrot.png", "season_id" => 1],
            ["name" => "Coffee Bean", "growth_time" => 10, "regrowable" => true, "regrow_time" => 2, "price" => 15, "image" => "coffee_bean.png", "season_id" => 1],
            ["name" => "Ancient Fruit", "growth_time" => 28, "regrowable" => true, "regrow_time" => 7, "price" => 550, "image" => "ancient_fruit.png", "season_id" => 1],

            ["name" => "Melon", "growth_time" => 12, "regrowable" => false, "regrow_time" => 0, "price" => 250, "image" => "melon.png", "season_id" => 2],
            ["name" => "Tomato", "growth_time" => 11, "regrowable" => true, "regrow_time" => 4, "price" => 60, "image" => "tomato.png", "season_id" => 2],
            ["name" => "Blueberry", "growth_time" => 13, "regrowable" => true, "regrow_time" => 4, "price" => 50, "image" => "blueberry.png", "season_id" => 2],
            ["name" => "Hot Pepper", "growth_time" => 5, "regrowable" => true, "regrow_time" => 3, "price" => 40, "image" => "hot_pepper.png", "season_id" => 2],
            ["name" => "Wheat", "growth_time" => 4, "regrowable" => false, "regrow_time" => 0, "price" => 25, "image" => "wheat.png", "season_id" => 2],
            ["name" => "Radish", "growth_time" => 6, "regrowable" => false, "regrow_time" => 0, "price" => 90, "image" => "radish.png", "season_id" => 2],
            ["name" => "Red Cabbage", "growth_time" => 9, "regrowable" => false, "regrow_time" => 0, "price" => 260, "image" => "red_cabbage.png", "season_id" => 2],
            ["name" => "Starfruit", "growth_time" => 13, "regrowable" => false, "regrow_time" => 0, "price" => 750, "image" => "starfruit.png", "season_id" => 2],
            ["name" => "Corn", "growth_time" => 14, "regrowable" => true, "regrow_time" => 4, "price" => 50, "image" => "corn.png", "season_id" => 2],
            ["name" => "Hops", "growth_time" => 11, "regrowable" => true, "regrow_time" => 1, "price" => 25, "image" => "hops.png", "season_id" => 2],
            ["name" => "Poppy", "growth_time" => 7, "regrowable" => false, "regrow_time" => 0, "price" => 140, "image" => "poppy.png", "season_id" => 2],
            ["name" => "Summer Spangle", "growth_time" => 8, "regrowable" => false, "regrow_time" => 0, "price" => 90, "image" => "summer_spangle.png", "season_id" => 2],
            ["name" => "Sunflower", "growth_time" => 8, "regrowable" => false, "regrow_time" => 0, "price" => 80, "image" => "sunflower.png", "season_id" => 2],
            ["name" => "Summer Squash", "growth_time" => 6, "regrowable" => true, "regrow_time" => 3, "price" => 45, "image" => "summer_squash.png", "season_id" => 2],
            ["name" => "Taro Root", "growth_time" => 10, "regrowable" => false, "regrow_time" => 0, "price" => 100, "image" => "taro_root.png", "season_id" => 2],
            ["name" => "Pineapple", "growth_time" => 14, "regrowable" => true, "regrow_time" => 7, "price" => 300, "image" => "pineapple.png", "season_id" => 2],

            ["name" => "Eggplant", "growth_time" => 5, "regrowable" => true, "regrow_time" => 5, "price" => 60, "image" => "eggplant.png", "season_id" => 3],
            ["name" => "Artichoke", "growth_time" => 8, "regrowable" => false, "regrow_time" => 0, "price" => 160, "image" => "artichoke.png", "season_id" => 3],
            ["name" => "Pumpkin", "growth_time" => 13, "regrowable" => false, "regrow_time" => 0, "price" => 320, "image" => "pumpkin.png", "season_id" => 3],
            ["name" => "Bok Choy", "growth_time" => 4, "regrowable" => false, "regrow_time" => 0, "price" => 80, "image" => "bok_choy.png", "season_id" => 3],
            ["name" => "Yam", "growth_time" => 10, "regrowable" => false, "regrow_time" => 0, "price" => 160, "image" => "yam.png", "season_id" => 3],
            ["name" => "Cranberries", "growth_time" => 7, "regrowable" => true, "regrow_time" => 5, "price" => 75, "image" => "cranberries.png", "season_id" => 3],
            ["name" => "Beet", "growth_time" => 6, "regrowable" => false, "regrow_time" => 0, "price" => 100, "image" => "beet.png", "season_id" => 3],
            ["name" => "Amaranth", "growth_time" => 7, "regrowable" => false, "regrow_time" => 0, "price" => 150, "image" => "amaranth.png", "season_id" => 3],
            ["name" => "Grape", "growth_time" => 10, "regrowable" => true, "regrow_time" => 3, "price" => 80, "image" => "grape.png", "season_id" => 3],
            ["name" => "Fairy Rose", "growth_time" => 12, "regrowable" => false, "regrow_time" => 0, "price" => 290, "image" => "fairy_rose.png", "season_id" => 3],
            ["name" => "Broccoli", "growth_time" => 8, "regrowable" => true, "regrow_time" => 4, "price" => 70, "image" => "broccoli.png", "season_id" => 3],
            ["name" => "Sweet Gem Berry", "growth_time" => 24, "regrowable" => false, "regrow_time" => 0, "price" => 3000, "image" => "sweet_gem_berry.png", "season_id" => 3],

            ["name" => "Powdermelon", "growth_time" => 7, "regrowable" => false, "regrow_time" => 0, "price" => 60, "image" => "powdermelon.png", "season_id" => 4],
        ];

        foreach ($crops as $crop) {
            Crop::create($crop);
        }
    }
}
