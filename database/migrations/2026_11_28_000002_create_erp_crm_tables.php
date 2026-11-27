<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ERP — admission enquiries (CRM). A lead is a person who may take admission;
 * activities are its timeline (notes, calls, stage changes). Website contact
 * messages become leads automatically (one lead per phone number).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('erp_leads', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('institute_id')->nullable()->index();
            $t->string('name');
            $t->string('phone', 20)->index();
            $t->string('email')->nullable();
            $t->string('course_interest')->nullable();
            $t->string('city')->nullable();
            $t->string('source', 20);                       // website | walk_in | phone | social | referral | other
            $t->string('source_ref', 40)->nullable();        // e.g. CM-12 (contact message)
            $t->string('stage', 12)->default('new');         // new | contacted | interested | counselling | applied | admitted | lost
            $t->unsignedBigInteger('owner_staff_id')->nullable()->index();
            $t->dateTime('next_followup_at')->nullable()->index();   // UTC
            $t->string('lost_reason')->nullable();
            $t->string('admitted_enrollment', 100)->nullable();
            $t->dateTime('stage_changed_at')->nullable();
            $t->timestamps();
            $t->index(['stage', 'created_at']);
        });

        Schema::create('erp_lead_activities', function (Blueprint $t) {
            $t->id();
            $t->foreignId('erp_lead_id')->constrained('erp_leads')->cascadeOnDelete();
            $t->string('type', 12);                          // note | call | whatsapp | email | visit | stage | system
            $t->text('body')->nullable();
            $t->string('by_type', 10)->nullable();
            $t->unsignedBigInteger('by_id')->nullable();
            $t->dateTime('created_at');
            $t->index(['erp_lead_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('erp_lead_activities');
        Schema::dropIfExists('erp_leads');
    }
};
