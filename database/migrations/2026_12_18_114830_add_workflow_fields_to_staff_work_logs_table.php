<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('staff_work_logs', function (Blueprint $table) {
            $table->foreignId('assigned_by')->nullable()->after('staff_id')->constrained('staff')->nullOnDelete();
            $table->enum('workflow_status', ['Assigned', 'Accepted', 'Done'])->nullable()->after('status');
            $table->timestamp('accepted_at')->nullable()->after('workflow_status');
            $table->timestamp('completed_at')->nullable()->after('accepted_at');
            $table->boolean('is_admin_override')->default(false)->after('admin_remark');
        });
    }

    public function down(): void
    {
        Schema::table('staff_work_logs', function (Blueprint $table) {
            $table->dropForeign(['assigned_by']);
            $table->dropColumn([
                'assigned_by',
                'workflow_status',
                'accepted_at',
                'completed_at',
                'is_admin_override',
            ]);
        });
    }
};