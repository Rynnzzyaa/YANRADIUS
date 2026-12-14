# NusaLink Core — ISP Billing & RADIUS Management System

Aplikasi web lengkap manajemen **ISP Billing, PSB, CRM Pelanggan, Hotspot Voucher, Infrastruktur OLT/ODP, & FreeRADIUS** berbasis **Laravel 11 + Blade + Tailwind CSS + MySQL** untuk **Laragon** dan **MikroTik RouterOS**.

## Modul & Fitur Utama
- **Multi-Role Auth (`super_admin`, `noc_teknisi`, `kasir_billing`)** + Quick Login Demo di halaman `/login`.
- **Dashboard NOC & Billing**: KPI real-time, grafik pertumbuhan pelanggan & pendapatan 6 bulan, tabel *Live PPPoE Sessions* (`radacct` `acctstoptime IS NULL`) + Kick CoA, log `radpostauth`, status router NAS, dan widget Kehadiran Hari Ini.
- **Manajemen PSB & Onboarding**: Alur `Prospek -> Survei -> Instalasi -> Aktivasi NOC -> Aktif` dengan **One-Click Provisioning NOC** (generate kredensial PPPoE, pilih OLT/ODP, sync ke FreeRADIUS, dan terbitkan invoice pertama).
- **Billing 2 Skema Prabayar**:
  - **Prabayar Fixed**: Jatuh tempo seragam (tgl 1/10), tagihan awal otomatis dihitung **prorata**.
  - **Prabayar Cycle**: Jatuh tempo 30 hari dari tanggal aktivasi, tagihan awal **full**.
  - Mendukung PPN/Non-PPN, bukti bayar, nota cetak PDF-ready, tombol kirim ke WhatsApp, `billing:generate-invoices`, dan `billing:auto-isolate`.
- **Auto-Sync FreeRADIUS & CoA/POD**: Otomatis menulis ke `radcheck`, `radreply`, `radgroupreply`, `radusergroup`, dan `nas`, serta mengirim Packet of Disconnect (`radclient` atau pure PHP UDP RFC 5176 port `3799`).
- **Infrastruktur & Pengaturan**: CRUD Router NAS + Test Koneksi, Master OLT & ODP, Template WhatsApp dinamis (`{nama}`, `{paket}`, `{nominal}`, `{jatuh_tempo}`), dan Manajemen User/Role.

---

## Cara Menjalankan di Laragon (Windows)

1. Copy/pindahkan folder project ini ke web root Laragon:
   ```
   C:\laragon\www\nusalink-radius-billing
   ```
2. Klik **Start All** di Laragon (Apache/Nginx + MySQL).
3. Buka **Terminal bawaan Laragon** (`Menu -> Terminal`), lalu jalankan:
   ```powershell
   cd C:\laragon\www\nusalink-radius-billing
   .\setup-laragon.ps1
   ```
4. Klik **Reload** di Laragon, lalu buka:
   - `http://nusalink-radius-billing.test`

### Akun Demo (Password: `password123`)
- **Super Admin:** `admin@nusalink.net.id`
- **NOC / Teknisi:** `noc@nusalink.net.id`
- **Kasir / Admin Billing:** `kasir@nusalink.net.id`

---

## Integrasi FreeRADIUS + MikroTik

1. Jalankan container FreeRADIUS yang membaca langsung database `nusalink_radius` milik MySQL Laragon:
   ```bash
   docker compose up -d
   ```
2. Konfigurasi modul SQL ada di [freeradius/mods-available/sql](freeradius/mods-available/sql) dan site config di [freeradius/sites-available/default](freeradius/sites-available/default).
3. Terapkan script MikroTik di [freeradius/mikrotik-setup.rsc](freeradius/mikrotik-setup.rsc).
4. Untuk mengirim CoA/Disconnect sungguhan ke NAS MikroTik (non-simulasi), ubah di [.env](.env):
   ```env
   RADIUS_SIMULATE_COA=false
   ```

## Artisan Commands & Scheduler
- `php artisan billing:generate-invoices` — terbitkan tagihan bulanan otomatis.
- `php artisan billing:auto-isolate` — isolir pelanggan melewati jatuh tempo ke group `ISOLIR` + kirim CoA Disconnect.
