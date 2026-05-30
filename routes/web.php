<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransaccionController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::resource('transacciones', TransaccionController::class);
