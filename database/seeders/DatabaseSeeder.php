<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Sabhi Seeders ko Order mein call karein
        $this->call([
            UserSeeder::class,      // 1. Pehle Admin User banao
            CategorySeeder::class,  // 2. Phir Categories banao
            MenuItemSeeder::class,  // 3. Phir Menu Items banao
        ]);
    }
}