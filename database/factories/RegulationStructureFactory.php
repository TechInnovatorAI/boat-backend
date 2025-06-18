<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use app\Models\RequirementSource;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Regulation_structure>
 */
class RegulationStructureFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'level' => fake()->numberBetween(1, 3),
            'level_name' => fake()->word(),
            'regulation_id' => RequirementSource::inRandomOrder()->first()->id,
        ];
    }
}
