<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avu-Books — All Books</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=DM+Serif+Display&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --blue-900: #0A2540; --blue-800: #103a6b; --blue-600: #1a5fad;
            --blue-400: #2d80e1; --blue-100: #dbeafe; --blue-50: #eff6ff;
            --white: #ffffff; --gray-100: #f1f5f9; --gray-200: #e2e8f0;
            --gray-500: #64748b; --gray-700: #334155;
            --radius-sm: 6px; --radius-md: 10px; --radius-lg: 14px;
            --shadow-sm: 0 1px 3px rgba(10,37,64,.08);
        }
        body { font-family: 'Inter', sans-serif; font-size: 15px; color: var(--gray-700); background: var(--gray-100); min-height: 100vh; }

        nav { background: var(--blue-900); padding: 0 40px; display: flex; align-items: center; gap: 32px; height: 60px; position: sticky; top: 0; z-index: 100; }
        .nav-brand { font-family: 'DM Serif Display', serif; font-size: 20px; color: var(--white); text-decoration: none; margin-right: auto; }
        nav a:not(.nav-brand) { color: rgba(255,255,255,0.72); text-decoration: none; font-size: 14px; font-weight: 500; padding: 6px 0; border-bottom: 2px solid transparent; transition: color .15s, border-color .15s; }
        nav a:not(.nav-brand):hover, nav a.active { color: var(--white); border-bottom-color: var(--blue-400); }

        .page-wrapper { max-width: 1080px; margin: 0 auto; padding: 48px 24px 80px; }

        .page-header { margin-bottom: 32px; }
        .page-header h1 { font-family: 'DM Serif Display', serif; font-size: 34px; font-weight: 400; color: var(--blue-900); }
        .page-header p { color: var(--gray-500); font-size: 15px; margin-top: 6px; }

        .books-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; }

        .book-card {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-lg);
            padding: 24px;
            box-shadow: var(--shadow-sm);
            display: flex;
            flex-direction: column;
            transition: box-shadow .2s, transform .2s;
        }
        .book-card:hover { box-shadow: 0 8px 24px rgba(10,37,64,.12); transform: translateY(-2px); }

        .book-category {
            display: inline-block;
            background: var(--blue-50);
            color: var(--blue-600);
            border: 1px solid var(--blue-100);
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            padding: 3px 10px;
            margin-bottom: 14px;
            align-self: flex-start;
        }
        .book-title { font-family: 'DM Serif Display', serif; font-size: 20px; font-weight: 400; color: var(--blue-900); margin-bottom: 6px; line-height: 1.3; }
        .book-author { font-size: 13px; color: var(--gray-500); margin-bottom: 16px; }
        .book-footer { display: flex; align-items: center; justify-content: space-between; margin-top: auto; padding-top: 16px; border-top: 1px solid var(--gray-200); }
        .book-price { font-size: 18px; font-weight: 600; color: var(--blue-900); }

        .btn-details {
            background: var(--blue-600);
            color: var(--white);
            text-decoration: none;
            padding: 8px 18px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 600;
            transition: background .15s;
        }
        .btn-details:hover { background: var(--blue-800); }
    </style>
</head>
<body>

<nav>
    <a href="/" class="nav-brand">Avu-Books</a>
    <a href="/">Home</a>
    <a href="/books" class="active">Books</a>
    <a href="{{ route('contact') }}">Contact</a>
</nav>

<div class="page-wrapper">
    <div class="page-header">
        <h1>All Books</h1>
        <p>{{ count($books) }} titles available across all categories</p>
    </div>

    <div class="books-grid">
        @forelse ($books as $book)
            <div class="book-card">
                <span class="book-category">{{ $book['category'] }}</span>
                <div class="book-title">{{ $book['title'] }}</div>
                <div class="book-author">{{ $book['author'] }}</div>
                <div class="book-footer">
                    <span class="book-price">R{{ number_format($book['price'], 2) }}</span>
                    <a class="btn-details" href="/books/{{ $book['id'] }}/{{ $book['category'] }}">View details</a>
                </div>
            </div>
        @empty
            <p>No books available.</p>
        @endforelse
    </div>
</div>

</body>
</html>
