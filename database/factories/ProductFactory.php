<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition()
    {
        
        return [
            'name' => fake()->word(),
            'price' => fake()->numberBetween(1000,10000),
            'category_id' => fake()->numberBetween(60,70),
            'country_id' => fake()->numberBetween(35,40),
            'description' => fake()->paragraph(),
            'image' => asset('/storage/products/1.jpg'),
            'count' => fake()->numberBetween(1,10),
        ];
    }
}