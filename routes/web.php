<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerTTHController;
use App\Http\Controllers\CustomerTTHDetailController;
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

// Customer CRUD
Route::resource('customers', CustomerController::class)->only(['index','store','destroy']);

// TTH CRUD
Route::resource('tths', CustomerTTHController::class)->only(['index','create','show','store','destroy']);

// TTH Detail CRUD
Route::resource('tth-details', CustomerTTHDetailController::class)->only(['store','update','destroy']);

Route::get('/', function () {
    return redirect('/customers'); // redirect ke daftar customer
});



