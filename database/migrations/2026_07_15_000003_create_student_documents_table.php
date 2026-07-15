<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_documents', function (Blueprint $table) {
            $table->id();
            $table->string('enrollment_no');
            $table->string('student_type');
            $table->string('document_type');
            $table->string('document_scope')->nullable();
            $table->unsignedInteger('document_version')->default(1);
            $table->string('serial_no')->nullable()->unique();
            $table->string('barcode_value')->unique();
            $table->uuid('qr_token')->unique();
            $table->json('metadata')->nullable();
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->string('revoked_reason')->nullable();
            $table->timestamps();

            $table->unique(['enrollment_no', 'student_type', 'document_type', 'document_scope', 'document_version'], 'student_document_identity_unique');
            $table->index(['enrollment_no', 'student_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_documents');
    }
};
