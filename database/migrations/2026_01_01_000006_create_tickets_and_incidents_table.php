<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code', 32)->unique();
            $table->foreignId('pop_id')->constrained('pops')->restrictOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('title');
            $table->enum('category', ['gangguan', 'psb', 'billing', 'abuse'])->default('gangguan')->index();
            $table->enum('priority', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->enum('status', ['open', 'in_progress', 'scheduled', 'resolved'])->default('open')->index();
            $table->string('assignee')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('noc_incidents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pop_id')->nullable()->constrained('pops')->nullOnDelete();
            $table->string('title');
            $table->string('affected_node');
            $table->integer('impacted_customers')->default(0);
            $table->enum('severity', ['warning', 'critical'])->default('critical');
            $table->enum('status', ['active', 'monitoring', 'resolved'])->default('active')->index();
            $table->timestamp('started_at');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('whatsapp_templates', function (Blueprint $table) {
            $table->id();
            $table->string('key', 48)->unique();
            $table->string('name');
            $table->text('body');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 64)->unique();
            $table->text('value')->nullable();
            $table->string('group', 32)->default('general');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_settings');
        Schema::dropIfExists('whatsapp_templates');
        Schema::dropIfExists('noc_incidents');
        Schema::dropIfExists('tickets');
    }
};
