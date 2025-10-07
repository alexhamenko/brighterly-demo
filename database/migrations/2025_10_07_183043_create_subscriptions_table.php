<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // Parent
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->enum('plan', ['trial', 'basic', 'premium'])->default('trial');
            $table->enum('status', ['active', 'cancelled', 'expired', 'suspended'])
                  ->default('active');
            $table->integer('lessons_per_month'); // Ліміт уроків
            $table->integer('lessons_used')->default(0);
            $table->decimal('price', 8, 2);
            $table->string('payment_method')->nullable(); // stripe_id
            $table->date('starts_at');
            $table->date('ends_at');
            $table->date('cancelled_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['ends_at', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};