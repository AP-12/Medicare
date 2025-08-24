<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MedicineController;

Route::get('/medicines', [MedicineController::class, 'index']);

