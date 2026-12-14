<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->enum('role', ['super_admin', 'noc_teknisi', 'kasir_billing'])->default('super_admin')->index();
            $table->string('shift_name')->default('Helpdesk Pagi');
            $table->string('shift_hours')->default('07:00 – 15:00 WIB');
            $table->string('shift_location')->default('Pos NOC Pusat · POP Jakarta Selatan');
            $table->string('checkin_time')->default('06:54 WIB');
            $table->string('attendance_status')->default('Hadir · Tepat Waktu');
            $table->boolean('is_active')->default(true);
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('users');
    }
};
