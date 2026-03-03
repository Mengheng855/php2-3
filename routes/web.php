<?php

use App\Http\Controllers\PhoneController;
use Illuminate\Support\Facades\Route;
use Termwind\Components\Raw;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/',[PhoneController::class,'index']);
Route::post('/insert',[PhoneController::class,'insert']);
Route::get('/delete/{id}',[PhoneController::class,'delete']); //dynamic route
Route::post('/edit/{id}',[PhoneController::class,'edit']);
