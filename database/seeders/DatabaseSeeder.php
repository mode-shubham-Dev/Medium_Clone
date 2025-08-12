<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'testuser',
            'username' => 'testuser',
            'email' => 'test@example.com'
        ]);

        $categories = ['Technology', 'Health', 'Lifestyle', 'Education', 'Travel'];
        foreach ($categories as $category) {
            Category::firstOrCreate(['name' => $category]);
        }

        // Post::factory(100)->create();

   

     
    }
}
