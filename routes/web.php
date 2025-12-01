<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;



Route::get('/', function () {
    return view('home');
});

Route::resource('users', UserController::class);


Route::resource('authors', AuthorController::class);


Route::resource('categories', CategoryController::class);


Route::resource('books', BookController::class);


Route::resource('loans', LoanController::class);
