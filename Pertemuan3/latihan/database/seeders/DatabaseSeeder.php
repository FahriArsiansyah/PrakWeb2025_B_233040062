<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // 1. Membuat 10 User manual
        for ($i = 1; $i <= 10; $i++) {
            User::create([
                'name' => 'User ' . $i,
                'email' => "user{$i}@example.com",
                'password' => bcrypt('password'),
            ]);
        }

        // 2. Membuat Category manual
        $categories = [
            ['name' => 'Teknologi'],
            ['name' => 'Olahraga'],
            ['name' => 'Politik'],
            ['name' => 'Kuliner'],
            ['name' => 'Musik'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // 3. Membuat 50 Post otomatis
        Post::factory(50)
            ->recycle(User::all())        // pilih user random
            ->recycle(Category::all())    // pilih category random
            ->create();
    }
}
