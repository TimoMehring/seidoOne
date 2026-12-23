<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
}); 

Route::get('/monsters', function () {

    $monsters = [
        [
            'name' => 'Voidling 001',
            'sprite' => 'voidlings/void_001.png',
        ],
        [
            'name' => 'Voidling 002',
            'sprite' => 'voidlings/void_002.png',
        ],
    ];

    return view('monsters', ['monsters' => $monsters,]);

})->name('monsters'); 