<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Employer registrations submitted from
     * Placement → Employer Registration → Register Your Organisation.
     *
     * Organisation proof (if uploaded) is stored under
     * storage/app/public/employer-documents.
     */
    public function up(): void
    {
        if (!Schema::hasTable('employer_registrations')) {
            Schema::create('employer_registrations', function (Blueprint $table) {
                $table->id();
                $table->string('reference', 30)->unique();

                // Organisation
                $table->string('org_name', 200);
                $table->string('org_type', 100);
                $table->string('sector', 150);
                $table->string('intl', 10)->default('No');
                $table->text('address');
                $table->string('city', 100);
                $table->string('state', 100);
                $table->string('country', 100);
                $table->string('pin', 20)->nullable();
                $table->string('website', 255)->nullable();
                $table->string('org_doc_path', 255)->nullable();
                $table->string('org_doc_name', 255)->nullable();

                // Authorised contact
                $table->string('contact_name', 150);
                $table->string('designation', 150);
                $table->string('email', 150);
                $table->string('phone', 30);
                $table->string('alt_phone', 30)->nullable();
                $table->string('alt_email', 150)->nullable();

                // Collaboration
                $table->json('collab')->nullable();
                $table->string('collab_other', 255)->nullable();
                $table->json('jobs')->nullable();
                $table->text('job_note')->nullable();

                // Internship
                $table->string('int_area', 150)->nullable();
                $table->string('int_dur', 100)->nullable();
                $table->string('int_elig', 200)->nullable();
                $table->unsignedInteger('int_num')->nullable();
                $table->string('int_loc', 150)->nullable();
                $table->string('int_sup', 200)->nullable();

                // Skills / remarks / declaration
                $table->text('skills_req')->nullable();
                $table->text('remarks')->nullable();
                $table->json('consents')->nullable();

                // Admin workflow
                $table->string('status', 20)->default('new')->index(); // new | reviewing | approved | rejected
                $table->boolean('is_read')->default(false)->index();
                $table->text('admin_note')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('employer_registrations');
    }
};
