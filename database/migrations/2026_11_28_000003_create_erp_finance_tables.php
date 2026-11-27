<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * ERP — expenses and other income (the cash book). Fee receipts and centre
 * wallet top-ups already have their own tables; the income-expense report
 * reads them together with these entries. Entries are voided, never deleted.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('erp_finance_categories', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('institute_id')->nullable()->index();
            $t->string('direction', 3);          // out | in
            $t->string('name', 80);
            $t->boolean('is_active')->default(true);
            $t->unsignedSmallInteger('position')->default(0);
            $t->timestamps();
        });

        Schema::create('erp_finance_entries', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('institute_id')->nullable()->index();
            $t->string('direction', 3);          // out = expense | in = other income
            $t->foreignId('erp_finance_category_id')->constrained('erp_finance_categories');
            $t->date('entry_date');
            $t->decimal('amount', 12, 2);
            $t->string('party')->nullable();     // paid to / received from
            $t->string('mode', 12);
            $t->string('reference', 120)->nullable();
            $t->string('note', 500)->nullable();
            $t->string('bill_path')->nullable(); // private disk
            $t->string('created_by_type', 10);
            $t->unsignedBigInteger('created_by');
            $t->dateTime('voided_at')->nullable();
            $t->string('void_reason')->nullable();
            $t->timestamps();
            $t->index(['direction', 'entry_date']);
        });

        $now = now();
        $rows = [];
        foreach (['Rent', 'Salaries & wages', 'Electricity', 'Internet & phone', 'Printing & stationery', 'Marketing & advertising', 'Travel & conveyance', 'Repairs & maintenance', 'Lab supplies', 'Examination expenses', 'Bank charges', 'Other expenses'] as $i => $n) {
            $rows[] = ['direction' => 'out', 'name' => $n, 'position' => $i + 1, 'created_at' => $now, 'updated_at' => $now];
        }
        foreach (['Donation', 'Rent received', 'Interest', 'Other income'] as $i => $n) {
            $rows[] = ['direction' => 'in', 'name' => $n, 'position' => $i + 1, 'created_at' => $now, 'updated_at' => $now];
        }
        DB::table('erp_finance_categories')->insert($rows);
    }

    public function down(): void
    {
        Schema::dropIfExists('erp_finance_entries');
        Schema::dropIfExists('erp_finance_categories');
    }
};
