<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('employees', function (Blueprint $table) {
            // Primary Key (Format: EMP01)
            $table->string('employee_id')->primary();
            $table->string('first_name');
            $table->string('last_name');
            // Foreign Key ke tabel Jobs
            $table->string('job_id');
            $table->foreign('job_id')->references('job_id')->on('jobs');
            $table->date('hire_date');
            $table->decimal('salary', 15, 2);
            // Foreign Key ke tabel ini sendiri (Self-reference untuk Manager)
            // Dibuat nullable karena Top Manager tidak punya manager_id
            $table->string('manager_id')->nullable();
            $table->string('departement_id');
            $table->foreign('departement_id')->references('departement_id')->on('departements');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
