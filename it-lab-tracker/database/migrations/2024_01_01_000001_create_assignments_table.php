<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->string('student_name');
            $table->string('student_id')->nullable();
            $table->string('course_code'); // e.g., CS101, IT301
            $table->string('course_name');
            $table->string('assignment_title');
            $table->enum('assignment_type', ['lab_report', 'coding_project', 'documentation', 'practical_exam', 'group_project', 'research']);
            $table->text('description')->nullable();
            $table->string('programming_language')->nullable(); // PHP, Python, Java, etc.
            $table->json('technologies')->nullable(); // Laravel, React, MySQL, etc.
            $table->enum('status', ['submitted', 'in_review', 'completed', 'needs_revision'])->default('submitted');
            $table->integer('rating')->nullable(); // 1-5 stars
            $table->date('submission_date');
            $table->date('due_date')->nullable();
            $table->text('code_snippet')->nullable(); // For preview
            $table->string('github_link')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};