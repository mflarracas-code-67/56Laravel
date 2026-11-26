<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Student POS</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>About Student POS</h1>

    <nav>
        <a href="/">Home</a>
        <a href="/about">About</a>

        @auth
            <a href="{{ route('dashboard') }}">Dashboard</a>
        @endauth

        <a href="/customers">Customers</a>
        <a href="/users">Users</a>
        <a href="/tasks">Tasks</a>

        @auth
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @endauth
    </nav>

    <hr>

    <h2>About This Application</h2>
    <p>This Student POS application demonstrates Laravel routing, controllers, Blade views, and database operations.</p>
    <p>It includes customer records, user records, and task management using SQLite.</p>
</body>
</html>
