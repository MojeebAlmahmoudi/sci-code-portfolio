<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
        ]);

        $this->call([
            SettingsSeeder::class,
            SectionsSeeder::class,
            SkillsSeeder::class,
            \App\Features\Projects\Database\Seeders\ProjectsSeeder::class,
            ServicesSeeder::class,
            TimelinesSeeder::class,
            TestimonialsSeeder::class,
            BlogPostsSeeder::class,
        ]);
    }
}
