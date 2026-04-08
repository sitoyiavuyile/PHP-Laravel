<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookstore - Restricted</title>
    <style>
        body { font-family: sans-serif; max-width: 800px; margin: 40px auto; padding: 0 20px; }
        nav a { margin-right: 15px; text-decoration: none; color: #333; }
    </style>
</head>
<body>

    <nav>
        <a href="/">Home</a>
        <a href="/books">Books</a>
        <a href="{{ route('contact') }}">Contact Us</a>
    </nav>

    <hr>

    <h1> Restricted Area</h1>
    <p>Welcome! You are old enough to view this page.</p>

</body>
</html>
