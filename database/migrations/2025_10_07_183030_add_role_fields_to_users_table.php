<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'teacher', 'parent', 'student'])
                  ->default('student')
                  ->after('email');
            $table->string('phone')->nullable()->after('email');
            $table->date('birth_date')->nullable();
            $table->integer('grade_level')->nullable(); // Для студентів
            $table->foreignId('parent_id')->nullable()
                  ->constrained('users')->nullOnDelete(); // Зв'язок student -> parent
            $table->text('bio')->nullable(); // Для вчителів
            $table->boolean('is_active')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role', 'phone', 'birth_date', 'grade_level',
                'parent_id', 'bio', 'is_active'
            ]);
        });
    }
};