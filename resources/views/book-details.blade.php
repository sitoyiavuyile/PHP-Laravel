<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avu-Books— {{ $book['title'] }}</title>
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
        nav a:not(.nav-brand):hover { color: var(--white); border-bottom-color: var(--blue-400); }

        .page-wrapper { max-width: 760px; margin: 0 auto; padding: 48px 24px 80px; }

        .breadcrumb { font-size: 13px; color: var(--gray-500); margin-bottom: 24px; }
        .breadcrumb a { color: var(--blue-600); text-decoration: none; }
        .breadcrumb a:hover { text-decoration: underline; }
        .breadcrumb span { margin: 0 6px; }

        .detail-card {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-lg);
            padding: 40px 40px 36px;
            box-shadow: var(--shadow-sm);
        }

        .detail-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; margin-bottom: 24px; }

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
            padding: 3px 12px;
        }
        .book-price-badge {
            background: var(--blue-900);
            color: var(--white);
            border-radius: var(--radius-sm);
            font-size: 20px;
            font-weight: 600;
            padding: 6px 18px;
            white-space: nowrap;
        }

        .book-title {
            font-family: 'DM Serif Display', serif;
            font-size: 32px;
            font-weight: 400;
            color: var(--blue-900);
            line-height: 1.2;
            margin-bottom: 8px;
        }
        .book-author { font-size: 15px; color: var(--gray-500); margin-bottom: 28px; }

        .divider { border: none; border-top: 1px solid var(--gray-200); margin: 28px 0; }

        .meta-row { display: flex; flex-wrap: wrap; gap: 24px; margin-bottom: 28px; }
        .meta-item { }
        .meta-label { font-size: 11px; font-weight: 600; letter-spacing: 0.6px; text-transform: uppercase; color: var(--gray-500); margin-bottom: 4px; }
        .meta-value { font-size: 15px; color: var(--blue-900); font-weight: 500; }

        .description-label { font-size: 13px; font-weight: 600; color: var(--gray-500); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
        .description-text { font-size: 15px; line-height: 1.7; color: var(--gray-700); }

        .category-filter {
            margin-top: 20px;
            padding: 14px 18px;
            background: var(--blue-50);
            border: 1px solid var(--blue-100);
            border-radius: var(--radius-md);
            font-size: 13px;
            color: var(--blue-800);
        }
        .category-filter strong { color: var(--blue-600); }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 28px;
            color: var(--blue-600);
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
        }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

<nav>
    <a href="/" class="nav-brand">Avu-Books</a>
    <a href="/">Home</a>
    <a href="/books">Books</a>
    <a href="{{ route('contact') }}">Contact</a>
</nav>

<div class="page-wrapper">

    <div class="breadcrumb">
        <a href="/books">Books</a>
        <span>›</span>
        {{ $book['title'] }}
    </div>

    <div class="detail-card">

        <div class="detail-top">
            <span class="book-category">{{ $book['category'] }}</span>
            <span class="book-price-badge">R{{ number_format($book['price'], 2) }}</span>
        </div>

        <div class="book-title">{{ $book['title'] }}</div>
        <div class="book-author">by {{ $book['author'] }}</div>

        <hr class="divider">

        <div class="meta-row">
            <div class="meta-item">
                <div class="meta-label">Author</div>
                <div class="meta-value">{{ $book['author'] }}</div>
            </div>
            <div class="meta-item">
                <div class="meta-label">Category</div>
                <div class="meta-value">{{ $book['category'] }}</div>
            </div>
            <div class="meta-item">
                <div class="meta-label">Price</div>
                <div class="meta-value">R{{ number_format($book['price'], 2) }}</div>
            </div>
        </div>

        <div class="description-label">About this book</div>
        <div class="description-text">{{ $book['description'] }}</div>

        @if ($category)
            <div class="category-filter">
                Browsing from category: <strong>{{ $category }}</strong>
            </div>
        @endif

    </div>

    <a href="/books" class="back-link">&#8592; Back to all books</a>

</div>
</body>
</html>

