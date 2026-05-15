<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'register');

Route::view('/', 'login');

Route::view('/login', 'login');

Route::view('/orders', 'orders.index');

Route::view('/orders/create', 'orders.create');

Route::view('/', 'home');