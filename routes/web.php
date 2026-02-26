<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::view('/customers', 'customers.index')->name('customers.index');
Route::view('/orders', 'orders.index')->name('orders.index');
