<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Конференции.РФ')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-primary: #343A40;
            --color-light: #CED4DA;
            --color-accent: #28A745;
            --color-white: #FFFFFF;
        }
        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--color-light);
            color: var(--color-primary);
        }
        h1 { font-size: 36px; font-weight: 700; }
        h2, h3 { font-size: 24px; font-weight: 600; }
        .small-text { font-size: 12px; font-weight: 300; }
        .navbar { background-color: var(--color-primary) !important; }
        .navbar-brand { color: var(--color-white) !important; font-weight: 700; }
        .nav-link { color: var(--color-light) !important; }
        .nav-link:hover { color: var(--color-white) !important; }
        .btn-accent {
            background-color: var(--color-accent);
            color: var(--color-white);
            border: none;
        }
        .btn-accent:hover {
            background-color: #218838;
            color: var(--color-white);
        }
        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
        }
        .badge-new { background-color: #007bff; }
        .badge-assigned { background-color: var(--color-accent); }
        .badge-completed { background-color: #6c757d; }
        footer {
            background-color: var(--color-primary);
            color: var(--color-light);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="/">Конференции.РФ</a>
            <div class="navbar-nav ms-auto">
                @auth
                    <a class="nav-link" href="{{ route('dashboard') }}">Личный кабинет</a>
                    @if(auth()->user()->role === 'admin')
                        <a class="nav-link" href="{{ route('admin.index') }}">Админ-панель</a>
                    @endif
                    <a class="nav-link" href="{{ route('booking.create') }}">Забронировать</a>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button class="btn btn-sm btn-outline-light ms-2">Выйти</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container my-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="text-center py-3 small-text">
        © 2026 Конференции.РФ
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>