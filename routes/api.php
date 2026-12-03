<?php

use App\Http\Controllers\api\SalesManagementController;
use Illuminate\Support\Facades\Route;

Route::post('/sales', [SalesManagementController::class, 'store']);
