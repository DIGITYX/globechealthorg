<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class InstituteSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('add_institute')->insert([
            'institute_name'     => 'Global Institute of Technology',
            'institute_email'    => 'institute@global.com',
            'institute_date'     => '2024-01-01',
            'institute_end_date' => '2026-12-31',
            'password'           => Hash::make('institute@123'),
            'password_show'      => 'institute@123',
            'institute_code'     => 'SDI10101',
        ]);
    }
}
