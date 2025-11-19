<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            CategorySeeder::class,
        ]);
        // You can also create sample items:
        // \App\Models\Item::factory()->count(10)->create();
    }
}
