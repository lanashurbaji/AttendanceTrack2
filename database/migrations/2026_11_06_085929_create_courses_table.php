<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // public function up(): void
    // {
    //     Schema::create('courses', function (Blueprint $table) {
    //         $table->id();
    //         $table->timestamps();
    //     });
    // }
public function up(): void
{
    Schema::create('courses', function (Blueprint $table) {
        $table->id();
        $table->string('course_name', 100);
        $table->string('course_code', 20)->unique();
        $table->unsignedTinyInteger('credit_hours');

        $table->foreignId('department_id')->constrained('departments')->restrictOnDelete();
        $table->foreignId('instructor_id')->constrained('users')->restrictOnDelete();
        $table->foreignId('semester_id')->constrained('semesters')->restrictOnDelete();

        $table->string('academic_year', 20);
        $table->text('description')->nullable();
        $table->foreignId('prerequisite_id')->nullable()->constrained('courses')->nullOnDelete();
        $table->enum('status', ['active', 'inactive'])->default('active');
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
