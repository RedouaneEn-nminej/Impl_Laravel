<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/homeworks', [App\Http\Controllers\HomeworkController::class, 'index']);

