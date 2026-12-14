<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // 1. Akun Operator Multi-Role (untuk login ke sistem)
        DB::table('users')->insert([
            [
                'name' => 'Raka Pratama',
                'email' => 'admin@nusalink.net.id',
                'role' => 'super_admin',
                'shift_name' => 'Helpdesk Pagi',
                'shift_hours' => '07:00 – 15:00 WIB',
                'shift_location' => 'Pos NOC Pusat',
                'checkin_time' => '06:54 WIB',
                'attendance_status' => 'Hadir · Tepat Waktu',
                'is_active' => true,
                'password' => Hash::make('password123'),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Deni Kurniawan',
                'email' => 'noc@nusalink.net.id',
                'role' => 'noc_teknisi',
                'shift_name' => 'NOC Shift Siang',
                'shift_hours' => '15:00 – 23:00 WIB',
                'shift_location' => 'Pos NOC Pusat',
                'checkin_time' => '14:50 WIB',
                'attendance_status' => 'Hadir · Tepat Waktu',
                'is_active' => true,
                'password' => Hash::make('password123'),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Sinta Dewi',
                'email' => 'kasir@nusalink.net.id',
                'role' => 'kasir_billing',
                'shift_name' => 'Kasir Loket Pusat',
                'shift_hours' => '08:00 – 17:00 WIB',
                'shift_location' => 'Kantor Layanan Pusat',
                'checkin_time' => '07:55 WIB',
                'attendance_status' => 'Hadir · Tepat Waktu',
                'is_active' => true,
                'password' => Hash::make('password123'),
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 2. Satu POP default agar dropdown area tersedia saat input MikroTik / PSB
        DB::table('pops')->insert([
            'code' => 'POP-PUSAT',
            'name' => 'POP Pusat',
            'city' => 'Utama',
            'uptime_percent' => 100.00,
            'status' => 'online',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 3. Template WhatsApp Otomatis
        DB::table('whatsapp_templates')->insert([
            [
                'key' => 'invoice_created',
                'name' => 'Tagihan Terbit',
                'body' => "Halo *{nama}*,\nTagihan internet paket *{paket}* periode ini telah terbit sebesar *{nominal}*.\nJatuh tempo: *{jatuh_tempo}*.\nID Pelanggan/PPPoE: `{username}`.",
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'due_reminder_h3',
                'name' => 'Pengingat H-3 Jatuh Tempo',
                'body' => "Yth. *{nama}*,\nMengingatkan tagihan layanan *{paket}* sebesar *{nominal}* akan jatuh tempo pada *{jatuh_tempo}* (3 hari lagi).",
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'isolated_notice',
                'name' => 'Notifikasi Isolir',
                'body' => "Halo *{nama}*,\nLayanan internet *{paket}* (`{username}`) sementara terisolir karena tagihan sebesar *{nominal}* melewati jatuh tempo *{jatuh_tempo}*.",
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'payment_confirmed',
                'name' => 'Konfirmasi Pembayaran Lunas',
                'body' => "Terima kasih *{nama}*!\nPembayaran tagihan *{paket}* sebesar *{nominal}* telah kami terima (LUNAS). Layanan Anda aktif normal kembali.",
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 4. Pengaturan Dasar Sistem
        DB::table('system_settings')->insert([
            ['key' => 'company_name', 'value' => 'NusaLink ISP', 'group' => 'general', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'company_phone', 'value' => '0812-0000-0000', 'group' => 'general', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'company_address', 'value' => 'Alamat Kantor ISP Anda', 'group' => 'general', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'default_ppn_percent', 'value' => '11', 'group' => 'billing', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'isolir_redirect_url', 'value' => 'http://isolir.nusalink.net.id', 'group' => 'radius', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
