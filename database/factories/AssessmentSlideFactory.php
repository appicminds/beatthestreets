<?php

namespace Database\Factories;

use App\Models\Assessment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AssessmentSlide>
 */
class AssessmentSlideFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'assessment_id' => Assessment::factory(),
            'title' => $this->faker->sentence,
            'content' => $this->faker->paragraph,
            'type' => 'multiple-choice',
            'options' => ['A', 'B', 'C', 'D'],
            'order' => $this->faker->randomDigitNotNull,
        ];
    }
}
