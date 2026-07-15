<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('passout_document_access_logs', function (Blueprint $table) {
            $table->id();
            $table->string('enrollment_no');
            $table->enum('document_type', ['consolidated_marksheet', 'migration_card', 'transcript_card']);
            $table->enum('accessed_by_type', ['admin', 'institute']);
            $table->unsignedBigInteger('accessed_by_id');
            $table->string('ip_address')->nullable();
            $table->timestamp('accessed_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('passout_document_access_logs');
    }
};
