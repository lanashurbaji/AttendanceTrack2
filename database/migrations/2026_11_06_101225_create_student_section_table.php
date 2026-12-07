
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_section', function (Blueprint $table) {
            $table->id();

            // Student foreign key
            $table->foreignId('student_id')
                ->constrained('students')
                ->onDelete('cascade');

            // Section foreign key
            $table->foreignId('section_id')
                ->constrained('sections')
                ->onDelete('cascade');

            // Date of registration
            $table->date('registration_date');

            $table->timestamp('created_at')->useCurrent();

            // Prevent registering the same student twice in one section
            $table->unique(['student_id', 'section_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_section');
    }
};
