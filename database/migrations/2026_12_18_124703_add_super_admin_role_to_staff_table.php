<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("ALTER TABLE `staff` MODIFY `role` VARCHAR(50) NOT NULL DEFAULT 'Staff'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `staff` MODIFY `role` ENUM('Admin', 'Manager', 'Staff') NOT NULL DEFAULT 'Staff'");
    }
};