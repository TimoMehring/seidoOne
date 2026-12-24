<?php

use Illuminate\Support\Facades\Route;
use App\Game\MonsterFactory;
use App\Game\Team;

Route::get('/', function () {
    return view('welcome');
}); 

Route::get('/monsters', function () {
    $monsters = MonsterFactory::createMonsters();
    //dd($playerTeam, $enemyTeam);

    return view('monsters', ['monsters' => $monsters,]);

})->name('monsters'); 

Route::get('/arena', function(){
    $monsters = MonsterFactory::createMonsters();

        $playerTeam = new Team(
        $monsters[0],
        $monsters[1],
        $monsters[2]
    );
    
    $enemyTeam = new Team(
        $monsters[3],
        $monsters[4],
        $monsters[5]
    );

    return view('arena', ['player'=> $playerTeam, 'enemy' => $enemyTeam]);
})->name('arena');