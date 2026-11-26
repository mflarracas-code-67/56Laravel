<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Student POS</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Welcome to Student POS</h1>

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

    <h2>Landing Page</h2>
    <p>Welcome to the Student Point of Sale application.</p>
    <p>Use the navigation buttons to explore the pages and view information.</p>
</body>
</html>
