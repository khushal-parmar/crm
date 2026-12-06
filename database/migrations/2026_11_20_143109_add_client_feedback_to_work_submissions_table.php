<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('work_submissions', function (Blueprint $table) {
            $table->enum('client_status', ['Pending', 'Approved', 'Changes Requested'])->default('Pending')->after('review_status');
            $table->text('client_feedback')->nullable()->after('client_status');
        });
    }

    public function down(): void
    {
        Schema::table('work_submissions', function (Blueprint $table) {
            $table->dropColumn(['client_status', 'client_feedback']);
        });
    }
};