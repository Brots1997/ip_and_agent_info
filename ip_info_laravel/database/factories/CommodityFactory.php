<?php

namespace Database\Factories;

use App\Models\Commodity;
use App\Models\CommodityType;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Commodity>
 */
class CommodityFactory extends Factory
{

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'model' => fake()->name(),
            'commodity_type_id' => CommodityType::factory(),
            'vendor_id' => Vendor::factory(),
            'value' => $this->faker->randomFloat(),
        ];
    }
}
