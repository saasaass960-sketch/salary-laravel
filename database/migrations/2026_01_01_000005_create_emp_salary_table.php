<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empSalary', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empID')->constrained('employees')->cascadeOnDelete();
            $table->foreignId('salaryMonthID')->constrained('salaryMonths')->cascadeOnDelete();
            $table->decimal('salaryAmount', 12, 2);
            $table->timestamps();

            $table->unique(['empID', 'salaryMonthID']); // one salary per employee per month
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empSalary');
    }
};
