<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Eligibility;

class EligibilitySeeder extends Seeder
{
    public function run(): void
    {
        $eligibilities = [
            ['name' => '10th Pass Or Equivalent',          'duration' => null],
            ['name' => '12th Any Stream',                  'duration' => null],
            ['name' => '12th (Science)',                    'duration' => null],
            ['name' => 'MBBS / MD / DM / MS / MCh / DNB / BAMS / BUMS / BHMS / BNYS', 'duration' => null],
            ['name' => 'All medical graduates and professionals', 'duration' => null],
        ];

        foreach ($eligibilities as $item) {
            Eligibility::firstOrCreate(['name' => $item['name']], $item);
        }
    }
}
