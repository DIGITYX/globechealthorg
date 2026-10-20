<?php

use App\Models\CareerJob;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Location and Job type are now dropdowns with a fixed list. Older rows
     * may hold typed variants ("kolkata", "fulltime") that would otherwise
     * split into duplicate filter options, so bring them in line first.
     */
    public function up(): void
    {
        $normalise = function ($value) {
            return strtolower(preg_replace('/[^a-z]/i', '', (string) $value));
        };

        foreach (['location' => CareerJob::LOCATIONS, 'job_type' => CareerJob::JOB_TYPES] as $column => $allowed) {
            $map = [];
            foreach ($allowed as $canonical) {
                $map[$normalise($canonical)] = $canonical;
            }

            $rows = DB::table('career_jobs')->select('id', $column)->get();
            foreach ($rows as $row) {
                $value = $row->{$column};
                if ($value === null || in_array($value, $allowed, true)) {
                    continue;
                }

                $key = $normalise($value);
                if (isset($map[$key])) {
                    DB::table('career_jobs')->where('id', $row->id)->update([$column => $map[$key]]);
                }
            }
        }
    }

    public function down(): void
    {
        // Normalising data is intentionally one-way.
    }
};
