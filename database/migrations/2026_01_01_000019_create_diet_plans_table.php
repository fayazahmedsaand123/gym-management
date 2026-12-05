<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diet_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('member_id')->constrained()->restrictOnDelete();
            $table->foreignId('trainer_id')->nullable()->constrained()->nullOnDelete();
            $table->string('goal')->nullable();
            $table->unsignedTinyInteger('meals_per_day')->default(3);
            $table->unsignedInteger('calories_target')->nullable();
            $table->decimal('protein_target', 7, 2)->nullable();
            $table->decimal('carbohydrate_target', 7, 2)->nullable();
            $table->decimal('fat_target', 7, 2)->nullable();
            $table->text('notes')->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->enum('status', ['active', 'completed', 'cancelled'])->default('active')->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['member_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diet_plans');
    }
};
