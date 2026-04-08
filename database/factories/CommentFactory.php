<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comment>
 */
class CommentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'slug' => fake()->unique()->slug(),
            'auteur' => fake()->name(),
            'content' => fake()->paragraph(),
            'excerpt' => fake()->text(100),
            'status' => fake()->randomElement(['pending', 'approved']),
            'published_at' => fake()->boolean() ? now() : null,
        ];
    }
}
