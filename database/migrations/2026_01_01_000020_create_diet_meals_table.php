<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diet_meals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('diet_plan_id')->constrained()->cascadeOnDelete();
            $table->string('meal_name');
            $table->time('meal_time')->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('calories')->nullable();
            $table->decimal('protein', 7, 2)->nullable();
            $table->decimal('carbohydrate', 7, 2)->nullable();
            $table->decimal('fat', 7, 2)->nullable();
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diet_meals');
    }
};
