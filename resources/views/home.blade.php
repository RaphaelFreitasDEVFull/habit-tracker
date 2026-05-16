<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Teste</title>
    </head>
    <body class="text-bold">
        {{ $name }} @foreach ($habits as $item ) {{ $item }} @endforeach
    </body>
</html>
