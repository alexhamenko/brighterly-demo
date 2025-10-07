<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->enum('subject', ['math', 'algebra', 'geometry', 'calculus']);
            $table->integer('grade_level'); // Клас: 1-12
            $table->integer('duration')->default(60); // Хвилини
            $table->integer('max_students')->default(1); // 1-на-1 або група
            $table->decimal('price', 8, 2)->default(0); // Ціна за урок
            $table->enum('status', ['scheduled', 'ongoing', 'completed', 'cancelled'])
                  ->default('scheduled');
            $table->dateTime('scheduled_at');
            $table->dateTime('started_at')->nullable();
            $table->dateTime('ended_at')->nullable();
            $table->string('meeting_link')->nullable(); // Zoom/Google Meet
            $table->text('notes')->nullable(); // Нотатки вчителя
            $table->timestamps();
            $table->softDeletes();

            $table->index(['teacher_id', 'scheduled_at']);
            $table->index(['status', 'scheduled_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};