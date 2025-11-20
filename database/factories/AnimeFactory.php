<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Anime>
 */
class AnimeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'english_title' => $this->faker->sentence(3),
            'japanese_title' => $this->faker->sentence(3),
            'release_date' => $this->faker->date(),
            'poster_path' => $this->faker->imageUrl(300, 400, 'anime'),
            'description' => $this->faker->paragraph(),
            'rating' => $this->faker->randomFloat(1, 1, 10),
        ];
    }
}
