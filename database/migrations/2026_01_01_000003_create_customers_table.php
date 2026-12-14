<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('customer_code', 32)->unique();
            $table->string('name');
            $table->string('nik', 32)->nullable();
            $table->string('phone', 32)->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('rt_rw', 20)->nullable();
            $table->string('village_district', 120)->nullable();
            $table->string('coordinates', 120)->nullable();
            $table->foreignId('pop_id')->constrained('pops')->restrictOnDelete();
            $table->foreignId('package_id')->constrained('packages')->restrictOnDelete();
            $table->foreignId('olt_device_id')->nullable()->constrained('olt_devices')->nullOnDelete();
            $table->foreignId('odp_device_id')->nullable()->constrained('odp_devices')->nullOnDelete();
            $table->enum('service_type', ['pppoe', 'hotspot'])->default('pppoe')->index();
            $table->enum('billing_scheme', ['prabayar_fixed', 'prabayar_cycle'])->default('prabayar_fixed');
            $table->unsignedTinyInteger('billing_day')->default(10);
            $table->string('username', 64)->unique();
            $table->string('password', 64);
            $table->string('static_ip', 45)->nullable();
            $table->enum('status', ['aktif', 'terisolir', 'suspend', 'berhenti'])->default('aktif')->index();
            $table->string('ont_sn', 64)->nullable();
            $table->string('mac_address', 32)->nullable();
            $table->string('pon_port', 32)->nullable();
            $table->string('vlan_id', 16)->nullable();
            $table->string('signal_dbm', 16)->nullable();
            $table->timestamp('activated_at')->nullable();
            $table->timestamp('next_due_date')->nullable();
            $table->timestamp('suspended_at')->nullable();
            $table->timestamps();
        });

        Schema::create('psb_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('registration_code', 32)->unique();
            $table->string('full_name');
            $table->string('nik', 32)->nullable();
            $table->string('whatsapp', 32);
            $table->text('address');
            $table->string('rt_rw', 20)->nullable();
            $table->string('village_district', 120)->nullable();
            $table->string('coordinates', 120)->nullable();
            $table->string('maps_link')->nullable();
            $table->foreignId('pop_id')->constrained('pops')->restrictOnDelete();
            $table->foreignId('package_id')->constrained('packages')->restrictOnDelete();
            $table->enum('billing_scheme', ['prabayar_fixed', 'prabayar_cycle'])->default('prabayar_fixed');
            $table->unsignedTinyInteger('billing_day')->default(10);
            $table->enum('status', ['prospek', 'survei', 'instalasi', 'aktivasi_noc', 'aktif'])->default('prospek')->index();
            $table->string('technician_name')->nullable();
            $table->date('survey_date')->nullable();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('psb_registrations');
        Schema::dropIfExists('customers');
    }
};
