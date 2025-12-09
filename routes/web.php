<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StaticController;
use App\Http\Controllers\ComputerController;

Route::get('/', [StaticController::class, 'home']);
Route::get('/services', [StaticController::class, 'Services']);
Route::get('/contact', [StaticController::class, 'Contact']);


Route::resource('computers', ComputerController::class);


Route::get('/computers/create', [ComputerController::class, 'create'])->name('computers.create');

Route::get('/computers/show', [ComputerController::class, 'create'])->name('computers.show');
