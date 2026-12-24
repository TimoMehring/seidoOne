<?php

namespace App\Game;

class Monster{
    public string $name;
    public string $sprite;
    
    public function __construct(string $name, string $sprite){
        $this->name = $name;
        $this->sprite = $sprite;
    }
}