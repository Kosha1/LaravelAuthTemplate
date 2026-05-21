<!DOCTYPE html>
<html lang="en">
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dashboard</title>

        <link rel="stylesheet" href="{{ asset('css/styles.css') }}">

    </head>
    <body>
        <form class="logout-button" id="logout-form" action="{{ route('logout.post') }}" method="POST">
            @csrf
            <input type="submit" value="Logout"/>
        </form>

        <h2>Dashboard</h2>
        <p>You are logged in, {{ auth()->user()->username }}</p>
    </body>

</html>