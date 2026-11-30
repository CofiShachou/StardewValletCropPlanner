<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    @include('partials.header');
    <form action="/register" method="POST" id="register">
        @csrf
        <label for="name">Ime: </label>
        <input type="text" name="name" id="name">
        <label for="email">Emal: </label>
        <input type="email" name="email" id="email">
        <label for="pass">Lozinka: </label>
        <input type="password" name="pass" id="pass">
        <input type="submit" name="register" id="register">
    </form>
</body>
</html>