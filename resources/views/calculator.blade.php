@extends('layout', ['title' => 'Калькулятор'])
@section('content')
<section class="wrap page">
    <div class="page-heading"><h1>Калькулятор страховки</h1><p class="intro">Выберите программу, сумму покрытия и срок действия.</p></div>
    @include('feedback')
    <div class="split calculator">
        <form class="panel stack" action="{{ route('calculator') }}" method="post">
            @csrf
            <fieldset class="program-picker">
                <legend>Страховая программа</legend>
                <div class="choices">
                    @foreach(config('insurance') as $key => $item)
                        <label class="choice">
                            <input type="radio" name="type" value="{{ $key }}" @checked(old('type', $type) === $key) required>
                            <span><svg width="23" height="23" aria-hidden="true"><use href="{{ asset('icons.svg') }}#{{ $key }}"></use></svg>{{ $item['name'] }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>
            <div class="field-grid">
                <label>Сумма покрытия, ₽
                    <input name="amount" type="number" value="{{ old('amount', $quote['amount'] ?? 100000) }}" min="10000" max="10000000" step="1" aria-describedby="amount-help" required>
                    <small id="amount-help">От 10 000 до 10 000 000 ₽</small>
                </label>
                <label>Срок, месяцев
                    <input name="months" type="number" value="{{ old('months', $quote['months'] ?? 12) }}" min="1" max="12" step="1" aria-describedby="term-help" required>
                    <small id="term-help">От 1 до 12 месяцев</small>
                </label>
            </div>
            <button class="button" type="submit">Рассчитать стоимость</button>
        </form>
        <section class="panel result">
            <h2>Стоимость страховки</h2>
            @isset($quote)
                <p class="price">{{ number_format($quote['premium'], 0, ',', ' ') }} ₽</p>
                <dl class="quote-details">
                    <div><dt>Программа</dt><dd>{{ config('insurance')[$quote['type']]['name'] }}</dd></div>
                    <div><dt>Срок</dt><dd>{{ $quote['months'] }} мес.</dd></div>
                    <div><dt>Покрытие</dt><dd>{{ number_format($quote['amount'], 0, ',', ' ') }} ₽</dd></div>
                </dl>
                @auth
                    <form method="post" action="{{ route('applications.store') }}">
                        @csrf
                        @foreach(['type', 'amount', 'months'] as $field)
                            <input type="hidden" name="{{ $field }}" value="{{ $quote[$field] }}">
                        @endforeach
                        <button class="button" type="submit">Создать заявку</button>
                    </form>
                @else
                    <p>Для оформления заявки войдите или создайте аккаунт.</p>
                    <div class="actions"><a class="button" href="{{ route('login') }}">Войти</a><a class="button hero-ghost" href="{{ route('register') }}">Регистрация</a></div>
                @endauth
            @else
                <p class="price" aria-hidden="true">— ₽</p>
                <p>Заполните параметры и рассчитайте стоимость.</p>
            @endisset
            <small>Стоимость рассчитана по учебным тарифам.</small>
        </section>
    </div>
</section>
@endsection
