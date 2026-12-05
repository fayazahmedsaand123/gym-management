<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_code')->unique();
            $table->foreignId('member_id')->nullable()->constrained()->restrictOnDelete();
            $table->nullableMorphs('payable');
            $table->enum('payment_type', ['membership', 'training_package', 'class', 'locker', 'other'])->default('membership');
            $table->decimal('amount', 12, 2);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('tax', 12, 2)->default(0);
            $table->decimal('total', 12, 2);
            $table->enum('payment_method', ['cash', 'bank_transfer', 'card', 'jazzcash', 'easypaisa']);
            $table->date('payment_date')->index();
            $table->date('due_date')->nullable()->index();
            $table->enum('status', ['paid', 'pending', 'overdue', 'partial', 'cancelled'])->default('paid');
            $table->string('reference')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['member_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
