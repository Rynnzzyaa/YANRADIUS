<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hotspot_vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('batch_code', 32)->index();
            $table->string('code', 48)->unique();
            $table->string('password', 48);
            $table->foreignId('package_id')->constrained('packages')->restrictOnDelete();
            $table->foreignId('pop_id')->constrained('pops')->restrictOnDelete();
            $table->unsignedBigInteger('price');
            $table->enum('status', ['unused', 'active', 'expired', 'disabled'])->default('unused')->index();
            $table->string('reseller_name')->nullable();
            $table->timestamp('activated_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hotspot_vouchers');
    }
};
