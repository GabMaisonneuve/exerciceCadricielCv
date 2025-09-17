<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;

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

Route::get('/', function () {
    return view('index');
});

Route::get('/', [indexController::class, 'index']);

Route::get('/experience', [indexController::class, 'experience']);

Route::get('/skills', [indexController::class, 'skills']);

Route::get('/education', [indexController::class, 'education']);

Route::get('/contact', [indexController::class, 'contact']);

