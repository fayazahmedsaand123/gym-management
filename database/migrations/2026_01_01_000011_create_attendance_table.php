<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance', function (Blueprint $table) {
            $table->id();
            $table->enum('attendee_type', ['member', 'trainer', 'staff'])->index();
            $table->foreignId('member_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('trainer_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('staff_id')->nullable()->constrained('staff')->restrictOnDelete();
            $table->date('attendance_date')->index();
            $table->dateTime('check_in');
            $table->dateTime('check_out')->nullable();
            $table->enum('status', ['present', 'late', 'absent', 'half_day'])->default('present');
            $table->enum('method', ['manual', 'barcode', 'qr'])->default('manual');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['member_id', 'attendance_date']);
            $table->index(['trainer_id', 'attendance_date']);
            $table->index(['staff_id', 'attendance_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance');
    }
};
