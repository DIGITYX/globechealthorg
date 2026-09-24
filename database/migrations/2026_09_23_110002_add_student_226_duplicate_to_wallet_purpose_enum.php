<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE wallet_transactions MODIFY purpose ENUM(
            'admin_topup',
            'credit_request_approved',
            'student_admission_admin',
            'student_admission_institute',
            'online_admission_approved',
            'institute_renewal',
            'old_student_admission_institute',
            'old_student_admission_admin',
            'student_226_admission_admin',
            'student_226_admission_institute',
            'old_student_transcript',
            'old_student_duplicate',
            'student_226_transcript',
            'student_226_lor',
            'student_226_moi',
            'student_226_migration',
            'student_226_consolidated',
            'student_226_duplicate'
        ) NULL DEFAULT NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE wallet_transactions MODIFY purpose ENUM(
            'admin_topup',
            'credit_request_approved',
            'student_admission_admin',
            'student_admission_institute',
            'online_admission_approved',
            'institute_renewal',
            'old_student_admission_institute',
            'old_student_admission_admin',
            'student_226_admission_admin',
            'student_226_admission_institute',
            'old_student_transcript',
            'old_student_duplicate',
            'student_226_transcript',
            'student_226_lor',
            'student_226_moi',
            'student_226_migration',
            'student_226_consolidated'
        ) NULL DEFAULT NULL");
    }
};
