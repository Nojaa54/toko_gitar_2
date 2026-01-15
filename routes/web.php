<?php

use App\Http\Controllers\GuitarController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return redirect('/guitars'); });

Route::middleware(['auth'])->group(function () {
    Route::get('/guitars', [GuitarController::class, 'index'])->name('guitars.index');
    
    // Route CRUD Gitar
    Route::get('/admin/dashboard', [GuitarController::class, 'adminIndex'])->name('dashboard');
    Route::get('/guitars/create', [GuitarController::class, 'create'])->name('guitars.create');
    Route::post('/guitars', [GuitarController::class, 'store'])->name('guitars.store');
    Route::get('/guitars/{id}/edit', [GuitarController::class, 'edit'])->name('guitars.edit');
    Route::put('/guitars/{id}', [GuitarController::class, 'update'])->name('guitars.update');
    Route::delete('/guitars/{id}', [GuitarController::class, 'destroy'])->name('guitars.destroy');

    // Route Transaksi
    Route::post('/cart/add/{id}', [GuitarController::class, 'addToCart'])->name('cart.add');
    Route::get('/cart', [GuitarController::class, 'showCart'])->name('cart.show');
    Route::post('/checkout', [GuitarController::class, 'checkout'])->name('checkout');
    Route::get('/history', [GuitarController::class, 'history'])->name('history');
    Route::post('/admin/confirm/{id}', [GuitarController::class, 'confirmOrder'])->name('admin.confirm');
    Route::delete('/admin/transaction/{id}', [GuitarController::class, 'destroyTransaction'])->name('admin.transaction.destroy');
});

require __DIR__.'/auth.php';