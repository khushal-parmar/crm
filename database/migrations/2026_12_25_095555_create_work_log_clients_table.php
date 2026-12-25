<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('staff_work_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('staff_work_logs', 'pending_reason')) {
                $table->text('pending_reason')->nullable()->after('admin_remark');
            }
            if (!Schema::hasColumn('staff_work_logs', 'submitted_at')) {
                $table->timestamp('submitted_at')->nullable()->after('completed_at');
            }
        });

        Schema::create('work_log_clients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_work_log_id')->constrained('staff_work_logs')->cascadeOnDelete();
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            $table->text('work_description')->nullable();
            $table->enum('status', ['Pending', 'Done'])->default('Pending');
            $table->string('work_file')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_log_clients');

        Schema::table('staff_work_logs', function (Blueprint $table) {
            $table->dropColumn(['pending_reason', 'submitted_at']);
        });
    }
};