<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homework_proofs', function (Blueprint $table) {
            $table->id();
            $table->string('student_name');
            $table->string('subject');
            $table->text('description')->nullable();
            $table->string('file_path');
            $table->string('file_type'); // image, pdf, document
            $table->date('homework_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homework_proofs');
    }
};