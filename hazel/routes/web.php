<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
/**
 * ==============================
 * Public routes
 * ==============================
 */
Route::get('/', function () {
    return Inertia::render('Auth/Login', [
        'canResetPassword' => Route::has('password.request'),
        'status' => session('status'),
    ]);
});

/**
 * ==============================
 * Routes with checking auth
 * ==============================
 */

Route::get('/finances', [InvoiceController::class, 'showOffline'])->middleware(['auth', 'verified'])->name('finances');
Route::get('/bank', [InvoiceController::class, 'showOnline'])->middleware(['auth', 'verified'])->name('bank');

Route::middleware('auth')->group(function () {
    /**
     * ==============================
     * Profile routes
     * ==============================
     */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /**
     * ==============================
     * Invoice routes
     * ==============================
     */
    Route::post('/invoice', [InvoiceController::class, 'store'])->name('invoice.store');
    Route::delete('/invoice/{invoice}', [InvoiceController::class, 'destroy'])->name('invoice.destroy');
    Route::put('/invoice/{invoice}', [InvoiceController::class, 'update'])->name('invoice.update');

    /**
     * ==============================
     * Inventory routes
     * ==============================
     */
    Route::resource('inventory', \App\Http\Controllers\InventoryController::class);
});

require __DIR__ . '/auth.php';
