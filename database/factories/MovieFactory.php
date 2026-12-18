<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MovieFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'director' => fake()->name(),
            'genre' => fake()->randomElement(['Sci-Fi', 'Drama', 'Comedy', 'Horror', 'Action', 'Animation']),
            'release_year' => fake()->numberBetween(1970, 2026),
            'synopsis' => fake()->paragraph(),
            'poster_url' => fake()->imageUrl(400, 600, 'movies'),
        ];
    }
}