<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Страхование онлайн' }} | InsureAI</title>
    <link rel="icon" href="{{ asset('shield.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('app.css') }}?v=3">
    <script src="{{ asset('app.js') }}?v=3" defer></script>
</head>
<body>
<a class="skip" href="#main">К содержанию</a>
<header class="header">
    <div class="wrap toolbar">
        <a class="brand" href="{{ route('home') }}"><img src="{{ asset('shield.svg') }}" alt="" width="39" height="39">InsureAI</a>
        <nav class="nav" aria-label="Основная навигация">
            <a href="{{ route('home') }}#programs">Программы</a>
            <a href="{{ route('calculator') }}" @if(request()->routeIs('calculator')) aria-current="page" @endif>Калькулятор</a>
            <a href="{{ route('consultant') }}" @if(request()->routeIs('consultant')) aria-current="page" @endif>Консультант</a>
        </nav>
        @auth
            <a class="button outline" href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>Мой кабинет</a>
        @else
            <div class="actions header-account">
                <a class="button outline" href="{{ route('login') }}">Войти</a>
                <a class="button" href="{{ route('register') }}">Регистрация</a>
            </div>
        @endauth
    </div>
</header>
<main id="main">@yield('content')</main>
<footer class="footer">
    <div class="wrap footer-inner">
        <div>
            <a class="brand" href="{{ route('home') }}"><img src="{{ asset('shield.svg') }}" alt="" width="35" height="35">InsureAI</a>
            <p>Учебный проект колледжа. Тарифы и заявки демонстрационные.</p>
        </div>
        <nav aria-label="Навигация в подвале">
            <a href="{{ route('home') }}#programs">Программы</a>
            <a href="{{ route('home') }}#faq">Вопросы и ответы</a>
            <a href="{{ route('consultant') }}">Консультант</a>
        </nav>
    </div>
</footer>
</body>
</html>
