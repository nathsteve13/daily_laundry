<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\KurirController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PesanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceTypeController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// Public pages: company profile and the order form for customers
Route::get('/', fn () => view('home'));
Route::get('/pesan', [PesanController::class, 'create'])->name('pesan.create');
Route::post('/pesan', [PesanController::class, 'store'])->name('pesan.store');
Route::get('/api/kelurahan/{kecamatan_id}', [PesanController::class, 'getKelurahan'])->name('api.kelurahan');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))->middleware('verified')->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin and cashier
    Route::middleware('role:admin,kasir')->group(function () {
        Route::get('/order', [OrderController::class, 'index'])->name('order.index');
        Route::post('/order/terima', [OrderController::class, 'terima'])->name('order.terima');
        Route::post('/order/tolak', [OrderController::class, 'tolak'])->name('order.tolak');

        Route::post('/transactions/status-update', [TransactionController::class, 'updateStatus'])->name('transactions.status.update');
        Route::post('/transactions/assign-kurir', [TransactionController::class, 'assignKurir'])->name('transactions.assignKurir');
        Route::resource('transactions', TransactionController::class)
            ->parameters(['transactions' => 'no_transaction']);

        Route::resource('customers', CustomerController::class);
        Route::resource('service-types', ServiceTypeController::class);
        Route::resource('payments', PaymentController::class)
            ->parameters(['payments' => 'no_payment']);
    });

    // Courier pages, also open to admin and cashier
    Route::middleware('role:admin,kasir,kurir')->prefix('kurir')->name('kurir.')->group(function () {
        Route::get('/pengantaran', [KurirController::class, 'index'])->name('pengantaran.index');
        Route::get('/pengantaran/create', [KurirController::class, 'create'])->name('pengantaran.create');
        Route::post('/pengantaran', [KurirController::class, 'store'])->name('pengantaran.store');
        Route::get('/pengantaran/{no_delivery}/edit', [KurirController::class, 'edit'])->name('pengantaran.edit');
        Route::put('/pengantaran/{id}', [KurirController::class, 'update'])->name('pengantaran.update');
        Route::delete('/pengantaran/{id}', [KurirController::class, 'destroy'])->name('pengantaran.destroy');

        Route::get('/pengambilan', [KurirController::class, 'pengambilanIndex'])->name('pengambilan.index');
        Route::get('/pengambilan/create', [KurirController::class, 'pengambilanCreate'])->name('pengambilan.create');
        Route::post('/pengambilan', [KurirController::class, 'pengambilanStore'])->name('pengambilan.store');
        Route::get('/pengambilan/{id}/edit', [KurirController::class, 'pengambilanEdit'])->name('pengambilan.edit');
        Route::put('/pengambilan/{id}', [KurirController::class, 'pengambilanUpdate'])->name('pengambilan.update');
        Route::delete('/pengambilan/{id}', [KurirController::class, 'pengambilanDestroy'])->name('pengambilan.destroy');
    });
});

require __DIR__.'/auth.php';
