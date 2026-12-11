<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('staff', function (Blueprint $table) {
            if (!Schema::hasColumn('staff', 'monthly_salary')) {
                $table->decimal('monthly_salary', 10, 2)->default(0)->after('bond_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('staff', function (Blueprint $table) {
            if (Schema::hasColumn('staff', 'monthly_salary')) {
                $table->dropColumn('monthly_salary');
            }
        });
    }
};