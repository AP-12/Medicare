<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\MedicineController;
use App\Http\Controllers\Admin\DistributorController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\DistributorOrderController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->name('admin.')->group(function () {
    // Medicines
    Route::get('medicines/data', [MedicineController::class, 'data'])->name('medicines.data');
    Route::resource('medicines', MedicineController::class);

    // Distributors
    Route::get('distributors/data', [DistributorController::class, 'data'])->name('distributors.data');
    Route::resource('distributors', DistributorController::class);
    
    //Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/data', [OrderController::class, 'data'])->name('orders.data');
    Route::post('/orders/{order}/assign-distributor', [OrderController::class, 'assignDistributor']);
    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');   
});
 // Distributor Orders
    Route::prefix('distributors')->name('distributors.')->group(function () {
        Route::get('orders', [DistributorOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/data', [DistributorOrderController::class, 'distributorOrdersData'])->name('orders.data');
        Route::post('orders/{id}/accept', [DistributorOrderController::class, 'acceptOrder']);
        Route::post('orders/{id}/reject', [DistributorOrderController::class, 'rejectOrder']);
    });
