
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sections', function (Blueprint $table) {
            $table->id();

            // Basic section information
            $table->string('section_name', 50);

            // Course foreign key
            $table->foreignId('course_id')
                ->constrained('courses')
                ->onDelete('cascade');

            // Instructor foreign key
            $table->foreignId('instructor_id')
                ->constrained('users')
                ->onDelete('cascade');

            // Semester foreign key
            $table->foreignId('semester_id')
                ->constrained('semesters')
                ->onDelete('cascade');

            // Maximum number of students
            $table->unsignedInteger('capacity');

            // Creation date only
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sections');
    }
};
