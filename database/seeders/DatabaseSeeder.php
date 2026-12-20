<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);
        User::factory()->create([
            'name' => 'Staff',
            'email' => 'staff@example.com',
            'role' => 'staff',
        ]);
        User::factory()->create([
            'name' => 'Student',
            'email' => 'student@example.com',
            'role' => 'student',
        ]);

        $this->call([CategorySeeder::class, BookSeeder::class]);
        Book::factory()->count(50)->create();
    }
}