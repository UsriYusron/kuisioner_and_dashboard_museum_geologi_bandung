<?php

use App\Models\Kota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application.
|
*/

// Endpoint API untuk dropdown dinamis Kota berdasarkan Provinsi
Route::get('/kota-data/{provinsiId}', [DashboardController::class, 'getKotaDataByProvinsi']);