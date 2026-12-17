<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Note: the jobs table is called "job_titles" because Laravel already has a "jobs" table for its queue.
    public function up(): void
    {
        foreach (['branches', 'job_titles', 'departments'] as $name) {
            Schema::create($name, function (Blueprint $table) {
                $table->id();
                $table->string('name', 100)->unique();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        foreach (['departments', 'job_titles', 'branches'] as $name) {
            Schema::dropIfExists($name);
        }
    }
};
