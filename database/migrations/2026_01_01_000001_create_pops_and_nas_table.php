<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pops', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique();
            $table->string('name');
            $table->string('city');
            $table->decimal('uptime_percent', 5, 2)->default(99.90);
            $table->enum('status', ['online', 'degraded', 'offline'])->default('online');
            $table->timestamps();
        });

        Schema::create('routers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pop_id')->nullable()->constrained('pops')->nullOnDelete();
            $table->string('name');
            $table->string('nas_ip', 64)->unique();
            $table->string('radius_secret', 64);
            $table->integer('api_port')->default(8728);
            $table->integer('ssh_port')->default(22);
            $table->integer('coa_port')->default(3799);
            $table->string('description')->nullable();
            $table->integer('auth_latency_ms')->default(5);
            $table->enum('status', ['normal', 'degraded', 'offline'])->default('normal');
            $table->string('last_test_status')->nullable();
            $table->timestamp('last_tested_at')->nullable();
            $table->timestamps();
        });

        // Tabel standar FreeRADIUS `nas` (tersinkronisasi otomatis dari tabel `routers`)
        Schema::create('nas', function (Blueprint $table) {
            $table->id();
            $table->string('nasname', 128)->index();
            $table->string('shortname', 32)->nullable();
            $table->string('type', 30)->default('mikrotik');
            $table->integer('ports')->nullable()->default(1812);
            $table->string('secret', 60);
            $table->string('server', 64)->nullable();
            $table->string('community', 50)->nullable();
            $table->string('description', 200)->nullable()->default('RADIUS Client');
        });

        Schema::create('olt_devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pop_id')->constrained('pops')->cascadeOnDelete();
            $table->string('name');
            $table->string('vendor', 64)->default('ZTE C320');
            $table->string('ip_address', 45);
            $table->integer('pon_ports')->default(16);
            $table->string('uplink_router')->nullable();
            $table->enum('status', ['online', 'warning', 'offline'])->default('online');
            $table->timestamps();
        });

        Schema::create('odp_devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pop_id')->constrained('pops')->cascadeOnDelete();
            $table->foreignId('olt_device_id')->nullable()->constrained('olt_devices')->nullOnDelete();
            $table->string('name', 64)->unique();
            $table->string('pon_port', 32)->nullable();
            $table->integer('capacity_ports')->default(8);
            $table->integer('used_ports')->default(0);
            $table->string('coordinates', 80)->nullable();
            $table->string('area_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('odp_devices');
        Schema::dropIfExists('olt_devices');
        Schema::dropIfExists('nas');
        Schema::dropIfExists('routers');
        Schema::dropIfExists('pops');
    }
};
