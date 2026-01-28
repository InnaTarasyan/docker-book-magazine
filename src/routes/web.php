<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BookController;


Route::get('/', [BookController::class, 'index']);
Route::post('/books', [BookController::class, 'store']);


