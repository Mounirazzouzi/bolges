<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
    */
    public function run(): void
    {
        $posts = Post::all();
        $users = User::all();
    
        Comment::factory(200)->create([
            'post_id' => $posts->random()->id,
            'user_id' => $users->random()->id,
        ])->each(function ($comment) use ($users) {
    
            // replies
            if (rand(0,1)) {
                Comment::factory(rand(1,3))->create([
                    'parent_id' => $comment->id,
                    'post_id' => $comment->post_id,
                    'user_id' => $users->random()->id,
                ]);
            }
    
        });
    }
    
}
