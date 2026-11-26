<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Details - Student POS</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <h1>Customer Details</h1>

    <nav>
        <a href="/">Home</a>
        <a href="/about">About</a>
        <a href="{{ route('customers.index') }}">Customers</a>
        <a href="{{ route('users.index') }}">Users</a>
        <a href="/tasks">Tasks</a>
    </nav>

    <hr>

    <h2>{{ $customer->full_name }}</h2>

    <p><strong>Customer ID:</strong> {{ $customer->id }}</p>
    <p><strong>Full Name:</strong> {{ $customer->full_name }}</p>
    <p><strong>Email:</strong> {{ $customer->email }}</p>
    <p><strong>Phone:</strong> {{ $customer->phone }}</p>

    <br>

    <a href="{{ route('customers.edit', $customer->id) }}">
        Edit Customer
    </a>

    <br><br>

    <a href="{{ route('customers.index') }}">
        Back to Customer List
    </a>

</body>
</html>
