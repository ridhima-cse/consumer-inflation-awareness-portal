<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WpiDashboardController;

Route::get('/', [WpiDashboardController::class, 'index']);
Route::get('/export-wpi-csv', [
    WpiDashboardController::class,
    'exportCsv'
])->name('wpi.export');
