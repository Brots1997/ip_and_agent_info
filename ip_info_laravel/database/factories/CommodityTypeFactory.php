<?php

namespace Database\Factories;

use App\Models\CommodityType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CommodityType>
 */
class CommodityTypeFactory extends Factory
{

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => fake()->name(),
        ];
    }
}
