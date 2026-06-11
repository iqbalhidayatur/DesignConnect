<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('/login');
});

Route::get('/register', function () {
    return view('/register');
});

Route::get('/home', function () {
    return view('/homeClient');
});

Route::get('/discover', function () {
    return view('/discoverClient');
});