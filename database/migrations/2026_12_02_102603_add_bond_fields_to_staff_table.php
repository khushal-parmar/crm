<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->string('bond_duration')->default('No Bond')->after('status'); // દા.ત. No Bond, 6 Months, 1 Year, 2 Years
            $table->decimal('bond_amount', 10, 2)->default(0)->after('bond_duration');
            $table->string('bond_status')->default('Not Required')->after('bond_amount'); // Not Required, Pending, Signed
            $table->string('bond_signature')->nullable()->after('bond_status'); // સહીની ઈમેજનો પાથ
            $table->timestamp('bond_signed_at')->nullable()->after('bond_signature');
        });
    }

    public function down(): void
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->dropColumn([
                'bond_duration',
                'bond_amount',
                'bond_status',
                'bond_signature',
                'bond_signed_at',
            ]);
        });
    }
};