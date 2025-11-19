<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $names = ['Electronics','Bags','ID Cards','Clothing','Accessories'];
        foreach ($names as $n) {
            Category::create(['name'=>$n]);
        }
    }
}
