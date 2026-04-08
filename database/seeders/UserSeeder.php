<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::factory()->count(3)->create(['role' => 'admin']);
        \App\Models\User::factory()->count(5)->create(['role' => 'author']);
        \App\Models\User::factory()->count(10)->create(['role' => 'reader']);
    }
}
