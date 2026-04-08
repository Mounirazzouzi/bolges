<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //créer : – 200 commentaires (avec quelques réponses imbriquées) 
        \App\Models\Comment::factory()->count(200)->create();
    }
}
