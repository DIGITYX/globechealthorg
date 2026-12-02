<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Platform (landlord) database: run with
 *   php artisan migrate --database=landlord --path=database/migrations/landlord
 */
return new class extends Migration
{
    protected $connection = 'landlord';

    public function up(): void
    {
        Schema::connection('landlord')->create('plans', function (Blueprint $t) {
            $t->id();
            $t->string('code', 40)->unique();
            $t->string('name', 100);
            $t->string('tagline')->nullable();
            $t->decimal('price_monthly', 10, 2)->default(0);
            $t->decimal('price_yearly', 10, 2)->default(0);
            $t->json('limits')->nullable();     // students, centres, staff, storage_gb (null = unlimited)
            $t->json('features')->nullable();   // lms, erp, exams, classes, app, white_label, custom_domain
            $t->boolean('is_active')->default(true);
            $t->unsignedSmallInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::connection('landlord')->create('tenants', function (Blueprint $t) {
            $t->id();
            $t->string('slug', 40)->unique();
            $t->string('name');
            $t->string('name_hi')->nullable();
            $t->string('name_bn')->nullable();
            $t->string('short_name', 40)->nullable();
            $t->string('status', 12)->default('trial');   // trial, active, suspended, cancelled
            $t->string('db_database', 64)->unique();
            $t->boolean('is_primary')->default(false);    // GAHSC: keeps its own storage paths
            $t->string('logo_path')->nullable();
            $t->string('primary_color', 9)->default('#7A0202');
            $t->string('accent_color', 9)->default('#FBD13A');
            $t->string('contact_name')->nullable();
            $t->string('contact_email')->nullable();
            $t->string('contact_phone', 30)->nullable();
            $t->string('address')->nullable();
            $t->foreignId('plan_id')->nullable()->constrained('plans')->nullOnDelete();
            $t->date('trial_ends_on')->nullable();
            $t->date('paid_until')->nullable();
            $t->string('suspend_reason')->nullable();
            $t->timestamps();
        });

        Schema::connection('landlord')->create('tenant_domains', function (Blueprint $t) {
            $t->id();
            $t->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $t->string('domain')->unique();
            $t->boolean('is_primary')->default(false);
            $t->string('ssl_status', 12)->default('pending');   // pending, active, failed
            $t->timestamps();
        });

        Schema::connection('landlord')->create('subscriptions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $t->foreignId('plan_id')->nullable()->constrained('plans')->nullOnDelete();
            $t->string('cycle', 8)->default('yearly');     // monthly, yearly
            $t->string('status', 10)->default('pending');  // pending, paid, cancelled
            $t->date('starts_on');
            $t->date('ends_on');
            $t->decimal('amount', 10, 2)->default(0);
            $t->string('payment_mode', 12)->nullable();
            $t->string('payment_ref', 120)->nullable();
            $t->date('paid_on')->nullable();
            $t->string('notes', 500)->nullable();
            $t->unsignedBigInteger('created_by')->nullable();
            $t->timestamps();
        });

        Schema::connection('landlord')->create('platform_users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->unique();
            $t->string('password');
            $t->rememberToken();
            $t->dateTime('last_login_at')->nullable();
            $t->timestamps();
        });

        Schema::connection('landlord')->create('platform_audit', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id')->nullable();
            $t->string('action', 60);
            $t->string('subject', 120)->nullable();
            $t->json('meta')->nullable();
            $t->string('ip', 45)->nullable();
            $t->dateTime('created_at');
        });
    }

    public function down(): void
    {
        foreach (['platform_audit', 'platform_users', 'subscriptions', 'tenant_domains', 'tenants', 'plans'] as $t) {
            Schema::connection('landlord')->dropIfExists($t);
        }
    }
};
