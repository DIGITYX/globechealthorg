<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Eligibility;

class EligibilitySeeder extends Seeder
{
    public function run(): void
    {
        $eligibilities = [
            ['name' => '10th Pass Or Equivalent'],
            ['name' => '12th Any Stream'],
            ['name' => '12th (Science)'],
            ['name' => 'MBBS / MD / DM / MS / MCh / DNB / BAMS / BUMS / BHMS / BNYS'],
            ['name' => 'All medical graduates and professionals'],
        ];

        foreach ($eligibilities as $item) {
            Eligibility::firstOrCreate(['name' => $item['name']], $item);
        }
    }
}
