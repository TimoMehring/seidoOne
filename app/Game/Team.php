<?php
namespace App\Game;

class Team{
    public Monster $left;
    public Monster $active;
    public Monster $right;


    public function __construct(Monster $left, Monster $active, Monster $right){
        $this->left = $left;
        $this->active = $active;
        $this->right = $right;
    }
}