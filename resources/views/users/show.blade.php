<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details - Student POS</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <h1>User Details</h1>

    <nav>
        <a href="/">Home</a>
        <a href="/about">About</a>
        <a href="{{ route('customers.index') }}">Customers</a>
        <a href="{{ route('users.index') }}">Users</a>
        <a href="/tasks">Tasks</a>
    </nav>

    <hr>

    <h2>{{ $user->full_name }}</h2>

    @if ($user->avatar)
        <img
            src="{{ asset('storage/' . $user->avatar) }}"
            alt="User Avatar"
            width="150"
            height="150"
            style="object-fit: cover; border-radius: 50%;"
        >
    @else
        <img
            src="{{ asset('images/avatar-placeholder.svg') }}"
            alt="Default Avatar"
            width="150"
            height="150"
        >
    @endif

    <p><strong>User ID:</strong> {{ $user->id }}</p>
    <p><strong>Username:</strong> {{ $user->username }}</p>
    <p><strong>Full Name:</strong> {{ $user->full_name }}</p>
    <p><strong>Email:</strong> {{ $user->email }}</p>

    <br>

    <a href="{{ route('users.edit', $user->id) }}">
        Edit User
    </a>

    <br><br>

    <a href="{{ route('users.index') }}">
        Back to User List
    </a>

</body>
</html>
