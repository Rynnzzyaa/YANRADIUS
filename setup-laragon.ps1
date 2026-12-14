# Jalankan script ini dari Terminal Laragon (Menu -> Terminal) di dalam folder project:
# .\setup-laragon.ps1

Write-Host "=== NusaLink Core — Setup Laravel & RADIUS di Laragon ===" -ForegroundColor Yellow

if (-not (Get-Command php -ErrorAction SilentlyContinue)) {
    Write-Host "ERROR: 'php' tidak ditemukan. Jalankan script ini dari Terminal bawaan Laragon!" -ForegroundColor Red
    exit 1
}

if (-not (Get-Command composer -ErrorAction SilentlyContinue)) {
    Write-Host "ERROR: 'composer' tidak ditemukan di Terminal Laragon." -ForegroundColor Red
    exit 1
}

if (-not (Test-Path ".env")) {
    Copy-Item ".env.example" ".env"
    Write-Host "[1/5] File .env dibuat dari .env.example" -ForegroundColor Green
}

Write-Host "[2/5] Menjalankan composer install..." -ForegroundColor Cyan
composer install --no-interaction

Write-Host "[3/5] Membuat APP_KEY..." -ForegroundColor Cyan
php artisan key:generate

Write-Host "[4/5] Membuat database MySQL 'nusalink_radius' jika belum ada..." -ForegroundColor Cyan
if (Get-Command mysql -ErrorAction SilentlyContinue) {
    mysql -u root -e "CREATE DATABASE IF NOT EXISTS nusalink_radius CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
} else {
    Write-Host "Pastikan database 'nusalink_radius' sudah dibuat di HeidiSQL / phpMyAdmin Laragon." -ForegroundColor Yellow
}

Write-Host "[5/5] Menjalankan migrasi & seeder data awal..." -ForegroundColor Cyan
php artisan migrate:fresh --seed

Write-Host ""
Write-Host "SELESAI! Silakan Reload Apache/Nginx di Laragon lalu buka:" -ForegroundColor Green
Write-Host "  http://nusalink-radius-billing.test" -ForegroundColor White
