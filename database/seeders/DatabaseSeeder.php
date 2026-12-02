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
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            CountrySeeder::class,
            ProvinceSeeder::class,
            LocationSeeder::class,
            RefereeSeeder::class,
            PlayerSeeder::class,
            EventSeeder::class,
        ]);
        \App\Models\Comment::factory(100)->create();
        \App\Models\Image::factory(1000)->create();
    }
}
