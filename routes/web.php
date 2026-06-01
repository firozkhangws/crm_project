<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin_Super\CompaniesController;
use App\Http\Controllers\Admin_Super\TicketsController;
use App\Http\Controllers\Admin_Super\ReportsController;
use App\Http\Controllers\Admin_Super\PackagesBillingController;
use App\Http\Controllers\Admin_Super\DashboardController as SuperAdminDashboard;
use App\Http\Controllers\Admin_Super\SystemManagementController;
use App\Http\Controllers\Admin_Super\KnowledgeBaseController;
use App\Http\Controllers\Admin_Super\LoginUiSubdomainController;
use App\Http\Controllers\Admin_Super\AiAutoReplyController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\AllClientsController;
use App\Http\Controllers\Admin\AllTicketsController;
use App\Http\Controllers\Admin\SalesReportsController;
use App\Http\Controllers\Admin\InvoicesBillingController;
use App\Http\Controllers\Admin\TallyReportsController;
use App\Http\Controllers\Admin\BiometricGpsController;
use App\Http\Controllers\Admin\InventoryManagementController;
use App\Http\Controllers\Admin\WhatsappSettingsController;
use App\Http\Controllers\Admin\LoginController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('admin.authenticate');
Route::any('/logout-user', [LoginController::class, 'logout'])->name('user.logout');

Route::prefix('super-admin')->middleware(['auth:admin', 'role:super_admin'])->group(function () {
    Route::get('/dashboards', [SuperAdminDashboard::class, 'index'])->name('dashboard');
    Route::get('/companies', [CompaniesController::class, 'index'])->name('companies.index');
    Route::get('/tickets', [TicketsController::class, 'index'])->name('tickets.index');
    Route::get('/reports', [ReportsController::class, 'index'])->name('reports.index');
    Route::get('/packages-billing', [PackagesBillingController::class, 'index'])->name('packages.index');
    Route::get('/system-management', [SystemManagementController::class, 'index'])->name('system.management');
    Route::get('/knowledge-base', [KnowledgeBaseController::class, 'index'])->name('knowledge.base');
    Route::get('/login-ui-subdomain', [LoginUiSubdomainController::class, 'index'])->name('login.ui.subdomain');
    Route::get('/ai-auto-reply', [AiAutoReplyController::class, 'index'])->name('ai.auto.reply');
});

Route::prefix('admin')->middleware(['auth:admin', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('admin.dashboard');
    
    Route::get('/employees', [EmployeeController::class, 'index'])->name('admin.employees');
    Route::post('/employees/store', [EmployeeController::class, 'store'])->name('employees.store');
    Route::get('/employees/edit/{id}', [EmployeeController::class, 'edit'])->name('employees.edit');
    Route::post('/employees/update/{id}', [EmployeeController::class, 'update'])->name('employees.update');
    Route::delete('/employees/delete/{id}', [EmployeeController::class, 'destroy'])->name('employees.delete');
    
    Route::get('/all-clients', [AllClientsController::class, 'index'])->name('admin.all_clients');
    Route::post('/clients-store', [AllClientsController::class, 'store'])->name('clients.store');
    Route::get('/clients/edit/{id}', [AllClientsController::class, 'edit'])->name('clients.edit');
    Route::post('/clients/update/{id}', [AllClientsController::class, 'update'])->name('clients.update');
    Route::delete('/clients/delete/{id}', [AllClientsController::class, 'destroy'])->name('clients.delete');

    Route::get('/all-tickets', [AllTicketsController::class, 'index'])->name('admin.all_tickets');
    Route::post('/tickets-store', [AllTicketsController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/edit/{id}', [AllTicketsController::class, 'edit'])->name('tickets.edit');
    Route::post('/tickets/update/{id}', [AllTicketsController::class, 'update'])->name('tickets.update');
    Route::delete('/tickets/delete/{id}', [AllTicketsController::class, 'destroy'])->name('tickets.delete');

    Route::get('/sales-reports', [SalesReportsController::class, 'index'])->name('admin.sales_reports');
    Route::get('/invoices-billing', [InvoicesBillingController::class, 'index'])->name('admin.invoices_billing');
    Route::post('invoices-store',[InvoicesBillingController::class, 'store'])->name('invoice.store');
    Route::post('/invoice/update/{invoice}', [InvoicesBillingController::class, 'update'])->name('invoice.update');
    Route::delete('/invoice/delete/{invoice}', [InvoicesBillingController::class, 'destroy']);
    
    Route::get('/tally-reports', [TallyReportsController::class, 'index'])->name('admin.tally_reports');
    Route::get('/biometric-gps', [BiometricGpsController::class, 'index'])->name('admin.biometric_gps');

    Route::get('/inventory-management', [InventoryManagementController::class, 'index'])->name('admin.inventory_management');
    Route::post('/inventory/store', [InventoryManagementController::class, 'store'])->name('inventory.store');
    Route::get('/inventory/edit/{id}', [InventoryManagementController::class, 'edit'])->name('inventory.edit');
    Route::post('/inventory/update/{id}', [InventoryManagementController::class, 'update'])->name('inventory.update');
    Route::delete('/inventory/delete/{id}', [InventoryManagementController::class, 'destroy'])->name('inventory.delete');

    Route::get('/whatsapp-settings', [WhatsappSettingsController::class, 'index'])->name('admin.whatsapp_settings');
    Route::post('/whatsapp-template-store', [WhatsappSettingsController::class, 'storeTemplate'])->name('whatsapp.template.store');
    Route::post('/whatsapp-trigger-store', [WhatsappSettingsController::class, 'storeTrigger'])->name('whatsapp.trigger.store');
});