<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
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
            'content' => fake()->paragraphs(3, true),
            'excerpt' => fake()->text(200),
            'status' => fake()->randomElement(['draft', 'published']),
            'published_at' => fake()->boolean() ,
             'user_id' => User::inRandomOrder()->first()?->id ?? User::factory(),
        ];
    }
}
