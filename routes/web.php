<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BookController;

Route::get('/', function () {
    return redirect()->route('books.index'); //view('welcome');
});


Route::resource('books', BookController::class);
