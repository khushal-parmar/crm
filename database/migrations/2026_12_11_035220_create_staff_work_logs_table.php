<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('staff_work_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained('users')->onDelete('cascade');
            $table->date('work_date');
            $table->text('work_description')->nullable();
            $table->string('work_link')->nullable();
            $table->enum('status', ['Present', 'Absent', 'Holiday', 'Half Day'])->default('Present');
            $table->text('admin_remark')->nullable();
            $table->timestamps();

            $table->unique(['staff_id', 'work_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_work_logs');
    }
};