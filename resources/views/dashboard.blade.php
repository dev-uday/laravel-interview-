<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body style="font-family: system-ui, sans-serif; padding: 2rem;">
    <h1>Dashboard</h1>
    <p>Welcome, <strong>{{ $email }}</strong>! You are now logged in.</p>
    <a href="{{ route('home') }}">Logout</a>
</body>
</html>
