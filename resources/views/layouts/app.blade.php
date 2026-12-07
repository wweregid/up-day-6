<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — Учусь.РФ</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<nav class="navbar navbar-expand navbar-site mb-4">
    <div class="container">
        <span class="navbar-brand fw-bold">Учусь.РФ</span>
        <ul class="navbar-nav ms-auto align-items-center">
            @auth
                @if(auth()->user()->is_admin)
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.index') }}">Панель администратора</a></li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('cabinet') }}">Личный кабинет</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('applications.create') }}">Подать заявку</a></li>
                @endif
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-link nav-link">Выйти</button>
                    </form>
                </li>
            @endauth
        </ul>
    </div>
</nav>

<main class="container pb-5">
    @yield('content')
</main>

<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
