<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use App\Models\Tag;

class PostSeeder extends Seeder
{
 

public function run(): void
{
    $authors = User::where('role', 'author')->get();

    Post::factory(50)->create([
        'user_id' => $authors->random()->id
    ])->each(function ($post) {

        $post->categories()->attach(
            Category::inRandomOrder()->take(rand(1,3))->pluck('id')
        );

        $post->tags()->attach(
            Tag::inRandomOrder()->take(rand(2,5))->pluck('id')
        );
    });
}
}