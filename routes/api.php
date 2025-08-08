<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AcaController;

// External API endpoint
Route::post('/aca/call', [AcaController::class, 'call']);
