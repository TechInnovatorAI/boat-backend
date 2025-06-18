<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use app\Models\RequirementSource;
use app\Models\RegulationStructure;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Clause>
 */
class ClauseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'clause_ref' => fake()->numberBetween(1, 100),
            'clause_text' => fake()->realText(220),
            'regulation_id' => RequirementSource::inRandomOrder()->first()->id,
            'regulation_structure_id' => RegulationStructure::inRandomOrder()->first()->id,
        ];
    }
}
