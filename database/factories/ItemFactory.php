<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Item;

class ItemFactory extends Factory
{
    protected $model = Item::class;

    public function definition()
    {
        return [
            'title' => $this->faker->words(3, true),
            'description' => $this->faker->sentence(),
            'status' => $this->faker->randomElement(['lost','found']),
            'user_id' => 1,
            'category_id' => rand(1,4),
            'location' => $this->faker->city(),
            'date_reported' => now()->subDays(rand(0,10)),
        ];
    }
}
