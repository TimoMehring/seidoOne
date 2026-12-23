<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});



Route::get('/monsters', function () {
    return view('monsters');
})->name('monsters');   