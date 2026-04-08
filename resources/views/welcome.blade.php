
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avu-Books Bookstore</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=DM+Serif+Display&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --blue-900: #0A2540;
            --blue-800: #103a6b;
            --blue-600: #1a5fad;
            --blue-400: #2d80e1;
            --blue-100: #dbeafe;
            --blue-50:  #eff6ff;
            --white:    #ffffff;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-500: #64748b;
            --gray-700: #334155;
            --radius-sm: 6px;
            --radius-md: 10px;
            --radius-lg: 14px;
            --shadow-sm: 0 1px 3px rgba(10,37,64,.08), 0 1px 2px rgba(10,37,64,.05);
            --shadow-md: 0 4px 16px rgba(10,37,64,.10);
        }

        body {
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            color: var(--gray-700);
            background: var(--gray-100);
            min-height: 100vh;
        }

        /* ── NAV ── */
        nav {
            background: var(--blue-900);
            padding: 0 40px;
            display: flex;
            align-items: center;
            gap: 32px;
            height: 60px;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .nav-brand {
            font-family: 'DM Serif Display', serif;
            font-size: 20px;
            color: var(--white);
            text-decoration: none;
            letter-spacing: 0.3px;
            margin-right: auto;
        }
        nav a:not(.nav-brand) {
            color: rgba(255,255,255,0.72);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            padding: 6px 0;
            border-bottom: 2px solid transparent;
            transition: color .15s, border-color .15s;
        }
        nav a:not(.nav-brand):hover,
        nav a:not(.nav-brand).active {
            color: var(--white);
            border-bottom-color: var(--blue-400);
        }

        /* ── WRAPPER ── */
        .page-wrapper {
            max-width: 1080px;
            margin: 0 auto;
            padding: 48px 24px 80px;
        }

        /* ── ALERT ── */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 18px;
            border-radius: var(--radius-md);
            margin-bottom: 28px;
            font-size: 14px;
            font-weight: 500;
        }
        .alert-error {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
        }
        .alert-icon { font-size: 16px; flex-shrink: 0; }

        /* ── HERO ── */
        .hero {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-lg);
            padding: 56px 48px;
            text-align: center;
            box-shadow: var(--shadow-sm);
        }
        .hero-eyebrow {
            display: inline-block;
            background: var(--blue-50);
            color: var(--blue-600);
            border: 1px solid var(--blue-100);
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            padding: 4px 14px;
            margin-bottom: 20px;
        }
        .hero h1 {
            font-family: 'DM Serif Display', serif;
            font-size: 42px;
            font-weight: 400;
            color: var(--blue-900);
            line-height: 1.15;
            margin-bottom: 16px;
        }
        .hero p {
            font-size: 16px;
            color: var(--gray-500);
            max-width: 480px;
            margin: 0 auto 32px;
            line-height: 1.6;
        }
        .btn-primary {
            display: inline-block;
            background: var(--blue-600);
            color: var(--white);
            text-decoration: none;
            padding: 12px 28px;
            border-radius: var(--radius-sm);
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.2px;
            transition: background .15s, transform .1s;
        }
        .btn-primary:hover { background: var(--blue-800); transform: translateY(-1px); }

        /* ── STATS ROW ── */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-top: 32px;
        }
        .stat-card {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-md);
            padding: 24px;
            text-align: center;
            box-shadow: var(--shadow-sm);
        }
        .stat-card .number {
            font-family: 'DM Serif Display', serif;
            font-size: 32px;
            color: var(--blue-600);
        }
        .stat-card .label {
            font-size: 13px;
            color: var(--gray-500);
            margin-top: 4px;
        }
    </style>
</head>
<body>

<nav>
    <a href="/" class="nav-brand">Avu-Books</a>
    <a href="/" class="active">Home</a>
    <a href="/books">Books</a>
    <a href="{{ route('contact') }}">Contact</a>
    <a href="/restricted?age=20">Members Area</a>
</nav>

<div class="page-wrapper">

    @if (session('error'))
        <div class="alert alert-error">
            <span class="alert-icon">&#9888;</span>
            {{ session('error') }}
        </div>
    @endif

    <div class="hero">
        <span class="hero-eyebrow">Enterprise Bookstore</span>
        <h1>Your next great read<br>starts here.</h1>
        <p>Discover curated titles across fiction, science, technology, and more — all in one place.</p>
        <a href="/books" class="btn-primary">Browse the collection</a>
    </div>

    <div class="stats-row">
        <div class="stat-card">
            <div class="number">1,200+</div>
            <div class="label">Titles in stock</div>
        </div>
        <div class="stat-card">
            <div class="number">4</div>
            <div class="label">Categories</div>
        </div>
        <div class="stat-card">
            <div class="number">98%</div>
            <div class="label">Customer satisfaction</div>
        </div>
    </div>

</div>
</body>
</html>

