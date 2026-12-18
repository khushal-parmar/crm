<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    private array $tables = [
        'staff',
        'departments',
        'service_packages',
        'clients',
        'tasks',
        'invoices',
        'payments',
        'staff_work_logs',
    ];

    public function up(): void
    {
        $defaultBranchId = DB::table('branches')->insertGetId([
            'name' => 'Jamnagar',
            'code' => 'JMN',
            'city' => 'Jamnagar',
            'status' => 'Active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach ($this->tables as $tableName) {
            if (Schema::hasTable($tableName) && !Schema::hasColumn($tableName, 'branch_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->foreignId('branch_id')->nullable()->after('id')->constrained('branches')->nullOnDelete();
                });

                DB::table($tableName)->whereNull('branch_id')->update([
                    'branch_id' => $defaultBranchId,
                ]);
            }
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'branch_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropForeign(['branch_id']);
                    $table->dropColumn('branch_id');
                });
            }
        }
    }
};