<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return view('welcome');
});


Route::resource('menus', MenuController::class);
Route::resource('orders', OrderController::class);
Route::get('/orders/{order}/print', [OrderController::class, 'print'])->name('orders.print');
