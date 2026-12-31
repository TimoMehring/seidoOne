<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arena</title>
    <link rel="stylesheet" href="{{ asset('css/arena.css') }}">

</head>
<body>
    <div class="arena">
        <div class="enemy-team">
            <div class="monster-left">
                <img class="monster-sprite" src="{{ asset('images/monsters/' . $enemy->left->sprite) }}" alt="{{ $enemy->left->name }}">
                <p> {{ $enemy->left->name }} </p>
            </div>

            <div class="monster-active">
                <img class="monster-sprite" src="{{ asset('images/monsters/' . $enemy->active->sprite) }}" alt="{{ $enemy->active->name }}">
                <p> {{ $enemy->active->name }} </p>
            </div>

            <div class="monster-right">
                <img class="monster-sprite" src="{{ asset('images/monsters/' . $enemy->right->sprite) }}" alt="{{ $enemy->right->name }}">
                <p> {{ $enemy->right->name }} </p>
            </div>

        </div>
        
        <div class="player-team">
            <div class="monster-left">
                <img class="monster-sprite" src="{{ asset('images/monsters/' . $player->left->sprite) }}" alt="{{ $player->left->name }}">
                <p> {{ $player->left->name }} </p>
            </div>

            <div class="monster-active">
                <img class="monster-sprite" src="{{ asset('images/monsters/' . $player->active->sprite) }}" alt="{{ $player->active->name }}">
                <p> {{ $player->active->name }} </p>
            </div>

            <div class="monster-right">
                <img class="monster-sprite" src="{{ asset('images/monsters/' . $player->right->sprite) }}" alt="{{ $player->right->name }}">
                <p> {{ $player->right->name }} </p>
            </div>
        </div>

    </div>
    
</body>
</html>