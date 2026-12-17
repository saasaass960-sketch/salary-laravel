<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salaryMonths', function (Blueprint $table) {
            $table->id();
            $table->string('monthName', 20)->unique();        // e.g. nov-2026
            $table->boolean('openned')->default(true);        // true = open for editing, false = closed
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salaryMonths');
    }
};
