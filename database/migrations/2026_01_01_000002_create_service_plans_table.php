<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name');
            $table->enum('type', ['pppoe', 'hotspot'])->default('pppoe')->index();
            $table->unsignedBigInteger('price'); // Harga dasar
            $table->boolean('include_ppn')->default(false);
            $table->decimal('ppn_percent', 5, 2)->default(11.00);
            $table->string('rate_limit', 64); // misal 20M/20M
            $table->string('burst_limit', 64)->nullable(); // misal 30M/30M 15M/15M 10/10
            $table->unsignedTinyInteger('priority')->default(8);
            $table->string('ip_pool', 64)->nullable();
            $table->integer('validity_days')->default(30);
            $table->integer('session_timeout')->nullable();
            $table->string('mikrotik_group', 64)->unique();
            $table->boolean('is_isolir_profile')->default(false);
            $table->string('isolir_redirect_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
