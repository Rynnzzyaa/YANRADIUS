<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HotspotController;
use App\Http\Controllers\InfrastructureController;
use App\Http\Controllers\NocController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PsbController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

// Autentikasi & Quick Role Switch
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/quick-login', [AuthController::class, 'quickLogin'])->name('login.quick');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    // Dashboard Overview (Semua role)
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen PSB & Onboarding (Semua role bisa lihat; Teknisi/NOC & Admin bisa aktivasi)
    Route::get('/psb', [PsbController::class, 'index'])->name('psb.index');
    Route::post('/psb', [PsbController::class, 'store'])->name('psb.store');
    Route::patch('/psb/{psb}/stage', [PsbController::class, 'updateStage'])
        ->middleware('role:super_admin,noc_teknisi')
        ->name('psb.stage');
    Route::post('/psb/{psb}/activate', [PsbController::class, 'activate'])
        ->middleware('role:super_admin,noc_teknisi')
        ->name('psb.activate');

    // Pelanggan & Perangkat CRM
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::post('/customers', [CustomerController::class, 'store'])
        ->middleware('role:super_admin,noc_teknisi')
        ->name('customers.store');
    Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
    Route::put('/customers/{customer}', [CustomerController::class, 'update'])
        ->middleware('role:super_admin,noc_teknisi')
        ->name('customers.update');
    Route::post('/customers/{customer}/toggle-isolir', [CustomerController::class, 'toggleIsolir'])
        ->middleware('role:super_admin,noc_teknisi,kasir_billing')
        ->name('customers.toggle-isolir');
    Route::post('/customers/{customer}/disconnect', [CustomerController::class, 'disconnect'])
        ->middleware('role:super_admin,noc_teknisi')
        ->name('customers.disconnect');
    Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])
        ->middleware('role:super_admin')
        ->name('customers.destroy');

    // Paket Layanan & Profil RADIUS
    Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
    Route::post('/packages', [PackageController::class, 'store'])
        ->middleware('role:super_admin,noc_teknisi')
        ->name('packages.store');
    Route::put('/packages/{package}', [PackageController::class, 'update'])
        ->middleware('role:super_admin,noc_teknisi')
        ->name('packages.update');
    Route::delete('/packages/{package}', [PackageController::class, 'destroy'])
        ->middleware('role:super_admin')
        ->name('packages.destroy');

    // Billing, Tagihan & Auto-Isolir
    Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
    Route::post('/billing/generate', [BillingController::class, 'generate'])
        ->middleware('role:super_admin,kasir_billing')
        ->name('billing.generate');
    Route::post('/billing/auto-isolate', [BillingController::class, 'autoIsolate'])
        ->middleware('role:super_admin,kasir_billing,noc_teknisi')
        ->name('billing.auto-isolate');
    Route::post('/billing/invoices/{invoice}/pay', [BillingController::class, 'pay'])
        ->middleware('role:super_admin,kasir_billing')
        ->name('billing.pay');
    Route::get('/billing/invoices/{invoice}/print', [BillingController::class, 'printInvoice'])->name('billing.print');

    // Hotspot Voucher
    Route::get('/hotspot', [HotspotController::class, 'index'])->name('hotspot.index');
    Route::post('/hotspot/generate', [HotspotController::class, 'generate'])
        ->middleware('role:super_admin,kasir_billing,noc_teknisi')
        ->name('hotspot.generate');
    Route::get('/hotspot/print/{batch}', [HotspotController::class, 'printBatch'])->name('hotspot.print');
    Route::post('/hotspot/{voucher}/toggle', [HotspotController::class, 'toggle'])
        ->middleware('role:super_admin,noc_teknisi')
        ->name('hotspot.toggle');

    // Infrastruktur Router NAS, POP, OLT & ODP
    Route::get('/infrastructure', [InfrastructureController::class, 'index'])->name('infrastructure.index');
    Route::post('/infrastructure/pops', [InfrastructureController::class, 'storePop'])
        ->middleware('role:super_admin,noc_teknisi')
        ->name('infrastructure.pops.store');
    Route::post('/infrastructure/routers', [InfrastructureController::class, 'storeRouter'])
        ->middleware('role:super_admin,noc_teknisi')
        ->name('infrastructure.routers.store');
    Route::post('/infrastructure/routers/{router}/test', [InfrastructureController::class, 'testRouter'])
        ->middleware('role:super_admin,noc_teknisi')
        ->name('infrastructure.routers.test');
    Route::delete('/infrastructure/routers/{router}', [InfrastructureController::class, 'destroyRouter'])
        ->middleware('role:super_admin')
        ->name('infrastructure.routers.destroy');
    Route::post('/infrastructure/olts', [InfrastructureController::class, 'storeOlt'])
        ->middleware('role:super_admin,noc_teknisi')
        ->name('infrastructure.olts.store');
    Route::post('/infrastructure/odps', [InfrastructureController::class, 'storeOdp'])
        ->middleware('role:super_admin,noc_teknisi')
        ->name('infrastructure.odps.store');
    Route::delete('/infrastructure/odps/{odp}', [InfrastructureController::class, 'destroyOdp'])
        ->middleware('role:super_admin')
        ->name('infrastructure.odps.destroy');

    // Konsol NOC & Sesi RADIUS
    Route::get('/noc', [NocController::class, 'index'])->name('noc.index');
    Route::post('/noc/incidents', [NocController::class, 'storeIncident'])
        ->middleware('role:super_admin,noc_teknisi')
        ->name('noc.incidents.store');
    Route::post('/noc/incidents/{incident}/resolve', [NocController::class, 'resolveIncident'])
        ->middleware('role:super_admin,noc_teknisi')
        ->name('noc.incidents.resolve');
    Route::post('/noc/disconnect-session', [NocController::class, 'disconnectSession'])
        ->middleware('role:super_admin,noc_teknisi')
        ->name('noc.disconnect');

    // Tiket Gangguan & Helpdesk
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::patch('/tickets/{ticket}/status', [TicketController::class, 'updateStatus'])->name('tickets.status');

    // Pengaturan Sistem, Template WA & Role User (Super Admin)
    Route::get('/settings', [SettingsController::class, 'index'])
        ->middleware('role:super_admin')
        ->name('settings.index');
    Route::post('/settings/general', [SettingsController::class, 'updateGeneral'])
        ->middleware('role:super_admin')
        ->name('settings.general');
    Route::post('/settings/whatsapp/{template}', [SettingsController::class, 'updateTemplate'])
        ->middleware('role:super_admin')
        ->name('settings.whatsapp');
    Route::post('/settings/users', [SettingsController::class, 'storeUser'])
        ->middleware('role:super_admin')
        ->name('settings.users.store');
    Route::patch('/settings/users/{user}/role', [SettingsController::class, 'updateUserRole'])
        ->middleware('role:super_admin')
        ->name('settings.users.role');
});
