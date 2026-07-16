<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('institute_documents', function (Blueprint $table) {
            $table->id();
            $table->string('institute_code');
            $table->string('document_type');
            $table->string('document_scope')->nullable();
            $table->unsignedInteger('document_version')->default(1);
            $table->string('serial_no')->nullable()->unique();
            $table->string('certificate_no')->nullable();
            $table->string('barcode_value')->unique();
            $table->uuid('qr_token')->unique();
            $table->json('metadata')->nullable();
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->string('revoked_reason')->nullable();
            $table->timestamps();

            $table->unique(['institute_code', 'document_type', 'document_scope', 'document_version'], 'institute_document_identity_unique');
            $table->index('institute_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('institute_documents');
    }
};
