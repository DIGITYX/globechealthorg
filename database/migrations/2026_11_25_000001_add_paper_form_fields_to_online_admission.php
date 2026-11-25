<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Online admission now asks for everything the Council's printed
 * "Application for Admission" form asks for, so the downloaded PDF can be
 * the same form, filled in. Every new column is nullable: applications made
 * before this change simply leave the new boxes empty.
 */
return new class extends Migration
{
    private const APPLICATION = [
        'admission_type' => ['string', 30],      // Fresh / Lateral / On Demand
        'semester_applied' => ['string', 50],    // e.g. "1st Semester", "2nd Year"
        'marital_status' => ['string', 30],
        'whatsapp_no' => ['string', 20],
        'experience' => ['string', 255],
        'reference_through' => ['string', 255],
        'reference_contact' => ['string', 20],
        'declaration_accepted_at' => ['timestamp'],
        'payment_date' => ['date'],
        'payment_bank' => ['string', 255],
        'payment_amount' => ['decimal'],
    ];

    /** Existing qualification rows that gain the paper form's extra columns. */
    private const ROWS = ['class_tenth', 'class_twelveth', 'diploma', 'master'];

    /** New qualification rows (all optional). */
    private const NEW_ROWS = ['professional', 'others'];

    public function up(): void
    {
        Schema::table('online_applications', function (Blueprint $table) {
            foreach (self::APPLICATION as $column => $type) {
                if (Schema::hasColumn('online_applications', $column)) {
                    continue;
                }
                match ($type[0]) {
                    'string' => $table->string($column, $type[1])->nullable(),
                    'timestamp' => $table->timestamp($column)->nullable(),
                    'date' => $table->date($column)->nullable(),
                    'decimal' => $table->decimal($column, 10, 2)->nullable(),
                };
            }
        });

        Schema::table('admission_academicdetails', function (Blueprint $table) {
            $add = function (string $column, int $length = 255) use ($table) {
                if (!Schema::hasColumn('admission_academicdetails', $column)) {
                    $table->string($column, $length)->nullable();
                }
            };

            foreach (self::ROWS as $row) {
                $add($row . '_school');
                $add($row . '_passing', 20);   // "YYYY-MM"
                $add($row . '_marks', 50);     // "450 / 500"
            }
            foreach (self::NEW_ROWS as $row) {
                $add($row . '_name');          // e.g. "GNM", "Computer course"
                $add($row . '_school');
                $add($row . '_board_council');
                $add($row . '_passing', 20);
                $add($row . '_marks', 50);
                $add($row . '_percentage', 20);
            }
            $add('professional_document');
            $add('experience_document');
        });
    }

    public function down(): void
    {
        Schema::table('online_applications', function (Blueprint $table) {
            foreach (array_keys(self::APPLICATION) as $column) {
                if (Schema::hasColumn('online_applications', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('admission_academicdetails', function (Blueprint $table) {
            $columns = ['professional_document', 'experience_document'];
            foreach (self::ROWS as $row) {
                array_push($columns, $row . '_school', $row . '_passing', $row . '_marks');
            }
            foreach (self::NEW_ROWS as $row) {
                foreach (['_name', '_school', '_board_council', '_passing', '_marks', '_percentage'] as $suffix) {
                    $columns[] = $row . $suffix;
                }
            }
            foreach ($columns as $column) {
                if (Schema::hasColumn('admission_academicdetails', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
