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
      Schema::create('job_history', function (Blueprint $table) {
        $table->string('employee_id');
        $table->date('start_date');
        $table->date('end_date');
        $table->string('job_id');
        $table->string('departement_id');

        // Definisi Relasi (Foreign Keys)
        // Menghubungkan employee_id ke tabel employees
        $table->foreign('employee_id')->references('employee_id')->on('employees');
        
        $table->foreign('job_id')->references('job_id')->on('jobs');
        $table->foreign('departement_id')->references('departement_id')->on('departements');
        
        // Composite Primary Key
        $table->primary(['employee_id', 'start_date']);
        
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_histories');
    }
};
