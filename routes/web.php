<?php

use Illuminate\Support\Facades\Route;
use App\Game\Monster;

Route::get('/', function () {
    return view('welcome');
}); 

Route::get('/monsters', function () {

    $monsters = [
        new Monster('Voidling 001', 'voidlings/void_001.png'),
        new Monster('Voidling 002', 'voidlings/void_002.png'),
        new Monster('Voidling 003', 'voidlings/void_003.png'),
        new Monster('Plant 001', 'plants/plant_001.png'),
        new Monster('Plant 002', 'plants/plant_002.png'),
        new Monster('Plant 003', 'plants/plant_003.png'),
    ];

    return view('monsters', ['monsters' => $monsters,]);

})->name('monsters'); 