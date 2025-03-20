<?php

namespace Database\Factories;

use App\Models\Clause;
use App\Models\Language;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ClausesText>
 */
class ClausesTextFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'clause_id' => Clause::inRandomOrder()->first()->id,
            'language_id' => Language::inRandomOrder()->first()->id,
            'text' => $this->faker->realText(250),
        ];
    }
}
