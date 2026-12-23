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
        [
            'name' => 'Voidling 003',
            'sprite' => 'voidlings/void_003.png',
        ],
        [
            'name' => 'Plant 001',
            'sprite' => 'plants/plant_001.png',
        ],
        [
            'name' => 'Plant 002',
            'sprite' => 'plants/plant_002.png',
        ],
        [
            'name' => 'Plant 003',
            'sprite' => 'plants/plant_003.png',
        ],
        
    ];

    return view('monsters', ['monsters' => $monsters,]);

})->name('monsters'); 