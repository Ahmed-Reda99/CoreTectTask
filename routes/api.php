<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\InvoiceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('/login', [AuthController::class, 'login']);

Route::group(['middleware' => ['auth']], function(){
    Route::post('/api/contracts/{contract}/invoices', [InvoiceController::class, 'store']);
    Route::get('/api/contracts/{contract}/invoices', [InvoiceController::class, 'index']);
    Route::get('/api/contracts/{contract}/summary', [InvoiceController::class, 'financialSummary']);

    Route::get('/api/invoices/{invoice}', [InvoiceController::class, 'show']);
    Route::post('/api/invoices/{invoice}/payments', [InvoiceController::class, 'recordPayment']);
});
