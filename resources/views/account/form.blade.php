@php
    $heading = ['login' => 'Вход в аккаунт', 'register' => 'Создайте аккаунт', 'profile' => 'Мой профиль'][$mode];
    $user = auth()->user();
@endphp
@extends('layout', ['title' => $heading])
@section('content')
<section class="wrap page auth-grid">
    <aside class="auth-art">
        <img src="{{ asset('coverage.svg') }}?v=2" alt="" width="580" height="495">
        <div><h2>Ваша страховка в одном кабинете</h2><p>Сохраняйте заявки и возвращайтесь к деталям покрытия и стоимости.</p></div>
    </aside>
    <div class="auth-card">
        @if($mode === 'profile')<a class="text-link back-link" href="{{ route('dashboard') }}">← Личный кабинет</a>@endif
        <h1>{{ $heading }}</h1>
        @include('feedback')
        <form class="stack" method="post" action="{{ route($mode) }}">
            @csrf
            @if($mode === 'profile') @method('PATCH') @endif
            @if($mode !== 'login')
                <label>Имя<input name="name" autocomplete="name" value="{{ old('name', $user?->name) }}" maxlength="100" @error('name') aria-invalid="true" @enderror required></label>
            @endif
            <label>Электронная почта<input type="email" name="email" autocomplete="email" value="{{ old('email', $user?->email) }}" maxlength="255" @error('email') aria-invalid="true" @enderror required></label>
            @if($mode !== 'profile')
                <label>Пароль<input type="password" name="password" autocomplete="{{ $mode === 'login' ? 'current-password' : 'new-password' }}" maxlength="72" @error('password') aria-invalid="true" @enderror @if($mode === 'register') minlength="8" aria-describedby="password-help" @endif required>
                    @if($mode === 'register')<small id="password-help">Не менее 8 символов.</small>@endif
                </label>
            @endif
            @if($mode === 'register')
                <label>Повторите пароль<input type="password" name="password_confirmation" autocomplete="new-password" minlength="8" maxlength="72" required></label>
            @endif
            <button class="button" type="submit">{{ ['login' => 'Войти', 'register' => 'Создать аккаунт', 'profile' => 'Сохранить изменения'][$mode] }}</button>
        </form>
        @if($mode === 'login')
            <p class="auth-switch">Впервые здесь? <a class="text-link" href="{{ route('register') }}">Зарегистрироваться</a></p>
            @if(request()->attributes->getBoolean('local_demo'))
                <div class="demo"><p>Демонстрационный аккаунт</p><p><code>demo@insureai.test</code><br><code>Demo12345!</code></p>
                <button class="button outline" type="button" data-demo data-email="demo@insureai.test" data-password="Demo12345!" hidden>Заполнить данные</button></div>
            @endif
        @elseif($mode === 'register')
            <p class="auth-switch">Уже есть аккаунт? <a class="text-link" href="{{ route('login') }}">Войти</a></p>
        @endif
    </div>
</section>
@endsection
