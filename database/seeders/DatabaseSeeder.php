<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            InstituteSeeder::class,
            AcademicSeeder::class,
            HomepageContentSeeder::class,
            StudentSeeder::class,
        ]);
    }
}
