<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('admins_credentials')->insert([
            'adminemail' => 'admin@global.com',
            'password'   => Hash::make('admin@123'),
        ]);
    }
}
