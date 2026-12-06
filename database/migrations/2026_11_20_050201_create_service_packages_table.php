<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_packages', function (Blueprint $table) {
            $table->id();
            $table->string('package_code')->unique();
            $table->string('name');
            $table->string('category');
            $table->decimal('price', 10, 2);
            $table->enum('billing_type', ['Monthly', 'One-time', 'Quarterly', 'Yearly'])->default('Monthly');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_packages');
    }
};