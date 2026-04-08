<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avu-Books — Contact Us</title>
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

        .page-wrapper { max-width: 640px; margin: 0 auto; padding: 48px 24px 80px; }

        .page-header { margin-bottom: 32px; }
        .page-header h1 { font-family: 'DM Serif Display', serif; font-size: 34px; font-weight: 400; color: var(--blue-900); }
        .page-header p { color: var(--gray-500); margin-top: 6px; }

        .contact-card {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }
        .contact-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 22px 28px;
            border-bottom: 1px solid var(--gray-200);
        }
        .contact-item:last-child { border-bottom: none; }

        .contact-icon {
            width: 42px; height: 42px;
            background: var(--blue-50);
            border: 1px solid var(--blue-100);
            border-radius: var(--radius-md);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            font-size: 18px;
        }
        .contact-label { font-size: 12px; font-weight: 600; letter-spacing: 0.5px; text-transform: uppercase; color: var(--gray-500); margin-bottom: 3px; }
        .contact-value { font-size: 15px; color: var(--blue-900); font-weight: 500; }
        .contact-value a { color: var(--blue-600); text-decoration: none; }
        .contact-value a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<nav>
    <a href="/" class="nav-brand">Avu Books</a>
    <a href="/">Home</a>
    <a href="/books">Books</a>
    <a href="{{ route('contact') }}" class="active">Contact</a>
</nav>

<div class="page-wrapper">
    <div class="page-header">
        <h1>Contact Us</h1>
        <p>We're here to help — reach out through any of the channels below.</p>
    </div>

    <div class="contact-card">
        <div class="contact-item">
            <div class="contact-icon">&#9993;</div>
            <div>
                <div class="contact-label">Email</div>
                <div class="contact-value"><a href="mailto:avu@sityoiii.com">avu@sitoyiii.com</a></div>
            </div>
        </div>
        <div class="contact-item">
            <div class="contact-icon">&#128222;</div>
            <div>
                <div class="contact-label">Phone</div>
                <div class="contact-value">+69 230 0123</div>
            </div>
        </div>
        <div class="contact-item">
            <div class="contact-icon">&#128205;</div>
            <div>
                <div class="contact-label">Address</div>
                <div class="contact-value">142 Harbour Road, Cape Town, 8001</div>
            </div>
        </div>
        <div class="contact-item">
            <div class="contact-icon">&#128336;</div>
            <div>
                <div class="contact-label">Hours</div>
                <div class="contact-value">Mon – Fri, 08:00 – 17:00</div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
