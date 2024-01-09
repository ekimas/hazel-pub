<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\UserController;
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
    if ((new App\Services\LoginService)->authenticated()) {
        return redirect()->route('book.show');
    } else {
        return Inertia::render('Auth/Login', [
            'canResetPassword' => Route::has('password.request'),
            'status' => session('status'),
        ]);
    }
});

Route::middleware('auth')->group(function () {
    /**
     * ==============================
     * Profile routes
     * ==============================
     */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    //Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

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
     * Book routes
     * ==============================
     */
    Route::get('/book/{bookId?}', [BookController::class, 'show'])->name('book.show')->where('bookId', '[0-9]+');;
    Route::post('/book', [BookController::class, 'store'])->name('book.store');
    Route::delete('/book/{id}', [BookController::class, 'destroy'])->name('book.destroy');

    Route::get('/book/generate', [BookController::class, 'generate'])->name('book.generate');
    Route::get('/book/pdf', [BookController::class, 'pdf'])->name('book.pdf');

    Route::get('/books/{onlyActive?}', [BookController::class, 'list'])->name('book.list')->middleware([\App\Http\Middleware\EnsureIsAdmin::class]);
    Route::get('/book/{id}/activate', [BookController::class, 'activate'])->name('book.activate')->middleware([\App\Http\Middleware\EnsureIsAdmin::class]);

    /**
     * ==============================
     * Inventory routes
     * ==============================
     */
    //Route::resource('inventory', \App\Http\Controllers\InventoryController::class);
    Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
    Route::delete('/inventory/{id}', [InventoryController::class, 'destroy'])->name('inventory.destroy');

    Route::middleware([\App\Http\Middleware\EnsureIsAdmin::class])->group(function () {
        /**
         * ==============================
         * Users routes
         * ==============================
         */
        Route::get('/users', [UserController::class, 'list'])->name('users.list');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::get('/users/{id}/activate', [UserController::class, 'activate'])->name('users.activate');

        /**
         * ==============================
         * Book_user routes
         * ==============================
         */
        Route::post('/user/book', [UserController::class, 'assignBook'])->name('user.assign');
    });

});

require __DIR__ . '/auth.php';
