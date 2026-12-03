<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Controllers\DashbaordController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectUserController;
use App\Http\Controllers\ReticketController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('customer')->name('customer.')->middleware(['auth', 'customer'])->group(function (): void {
    Route::get('/companies', [CustomerPortalController::class, 'companies'])->name('companies.index');
    Route::get('/dashboard', [CustomerPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/projects', [CustomerPortalController::class, 'projects'])->name('projects.index');
    Route::get('/projects/{id}', [CustomerPortalController::class, 'project'])->name('projects.show');
    Route::get('/tickets', [CustomerPortalController::class, 'tickets'])->name('tickets.index');
    Route::get('/tickets/create', [CustomerPortalController::class, 'createTicket'])->name('tickets.create');
    Route::post('/tickets', [CustomerPortalController::class, 'storeTicket'])->name('tickets.store');
    Route::get('/tickets/{id}', [CustomerPortalController::class, 'ticket'])->name('tickets.show');
});

Route::get('/dashboard', [DashbaordController::class, 'index'])->name('dashboard')->middleware(['auth', 'admin']);
Route::resource('companies', CompanyController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])->middleware(['auth', 'admin']);

Route::resource('roles', RoleController::class)->except(['show'])->middleware(['auth', 'admin']);
Route::resource('users', UserController::class)->except(['show'])->middleware(['auth', 'admin']);
Route::get('users/{user}', [UserController::class, 'show'])->name('users.show')->middleware(['auth', 'admin']);
Route::resource('projects', ProjectController::class)->middleware(['auth', 'admin']);
Route::get('projects/{project}/users', [ProjectUserController::class, 'index'])->name('projects.users.index')->middleware(['auth', 'admin']);
Route::get('projects/{project}/users/create', [ProjectUserController::class, 'create'])->name('projects.users.create')->middleware(['auth', 'admin']);
Route::post('projects/{project}/users', [ProjectUserController::class, 'store'])->name('projects.users.store')->middleware(['auth', 'admin']);
Route::delete('projects/{project}/users/{user}', [ProjectUserController::class, 'destroy'])->name('projects.users.destroy')->middleware(['auth', 'admin']);
Route::resource('tickets', TicketController::class)->except(['show'])->middleware(['auth', 'admin']);
Route::get('tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show')->middleware('auth');
Route::post('tickets/{ticket}/replies', [ReticketController::class, 'storeForTicket'])->name('tickets.replies.store')->middleware('auth');
Route::get('replies/{reply}/attachments/{attachment}', [ReticketController::class, 'downloadAttachment'])->whereNumber(['reply', 'attachment'])->name('replies.attachments.download')->middleware('auth');
Route::resource('retickets', ReticketController::class)->except(['show'])->middleware(['auth', 'admin']);
