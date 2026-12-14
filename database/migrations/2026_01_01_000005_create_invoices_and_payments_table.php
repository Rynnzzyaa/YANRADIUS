<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number', 40)->unique();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('package_id')->constrained('packages')->restrictOnDelete();
            $table->string('period_label', 32);
            $table->unsignedBigInteger('subtotal');
            $table->unsignedBigInteger('ppn_amount')->default(0);
            $table->unsignedBigInteger('amount');
            $table->boolean('is_prorated')->default(false);
            $table->date('due_date')->index();
            $table->enum('status', ['unpaid', 'paid', 'overdue', 'void'])->default('unpaid')->index();
            $table->timestamp('paid_at')->nullable();
            $table->string('payment_method', 40)->nullable();
            $table->string('payment_proof')->nullable();
            $table->string('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->unsignedBigInteger('amount');
            $table->string('method', 40)->default('QRIS');
            $table->string('reference', 80)->nullable();
            $table->string('proof_path')->nullable();
            $table->string('received_by')->default('Raka Pratama');
            $table->timestamp('paid_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('invoices');
    }
};
