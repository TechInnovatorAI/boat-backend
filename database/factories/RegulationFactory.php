<?php

namespace Database\Factories;

use App\Models\Country;
use App\Models\Language;
use Illuminate\Database\Eloquent\Factories\Factory;
use app\Models\RequirementSource;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Clause>
 */
class RegulationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reference' => fake()->numberBetween(1, 100),
            'title' => fake()->word(),
            'language_id' => Language::inRandomOrder()->first()->id,
            'regulator' => fake()->company(),
            'country_id' => Country::inRandomOrder()->first()->id,
            'version' => fake()->numberBetween(1, 10),
            'issue_date' => fake()->dateTime(),
            'deprecate_date' => fake()->dateTime(),
            'current' => fake()->boolean(),
            'url' => fake()->url()
        ];
    }
}
