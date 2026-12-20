<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            if (!Schema::hasColumn('companies', 'plan_price')) {
                $table->decimal('plan_price', 12, 2)->default(0)->after('plan_name');
            }
            if (!Schema::hasColumn('companies', 'paid_amount')) {
                $table->decimal('paid_amount', 12, 2)->default(0)->after('plan_price');
            }
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['plan_price', 'paid_amount']);
        });
    }
};