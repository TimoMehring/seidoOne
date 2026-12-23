<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monster Preview</title>

<link rel="stylesheet" href="{{ asset('css/monsters.css') }}">

</head>
<body>
    @foreach ($monsters as $monster)
    <img class="monster-sprite"
         src="{{ asset('images/monsters/' . $monster['sprite'])}}"
         alt="{{ $monster['name'] }}">
    @endforeach
</body>
</html>