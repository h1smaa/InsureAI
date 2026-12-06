@extends('layout', ['title' => 'Личный кабинет'])
@section('content')
<section class="wrap page workspace">
    <aside class="panel account-nav">
        <nav aria-label="Личный кабинет">
            <a href="{{ route('dashboard') }}" aria-current="page">Обзор и заявки</a>
            <a href="{{ route('profile') }}">Редактировать профиль</a>
            <form method="post" action="{{ route('logout') }}">@csrf<button type="submit">Выйти</button></form>
        </nav>
    </aside>
    <div class="workspace-content">
        <div class="dashboard-heading">
            <div><h1>Личный кабинет</h1><p class="intro">Здравствуйте, {{ auth()->user()->name }}!</p></div>
            <a class="button" href="{{ route('calculator') }}"><span aria-hidden="true">＋</span> Новая заявка</a>
        </div>
        @include('feedback')
        <section class="summary" aria-labelledby="summary-title">
            <h2 id="summary-title">Сводка по этой странице</h2>
            <dl class="summary-grid">
                <div><dt>Заявки</dt><dd>{{ $applications->count() }}</dd></div>
                <div><dt>Общее покрытие</dt><dd>{{ number_format($applications->getCollection()->sum('amount'), 0, ',', ' ') }} ₽</dd></div>
                <div><dt>Стоимость заявок</dt><dd>{{ number_format($applications->getCollection()->sum('premium'), 0, ',', ' ') }} ₽</dd></div>
            </dl>
        </section>
        <section aria-labelledby="history-title">
            <div class="history-heading">
                <h2 id="history-title">История заявок</h2>
                @if($applications->hasPages())<p>Страница {{ $applications->currentPage() }}</p>@endif
            </div>
            <div class="history">
                @forelse($applications as $application)
                    <article class="history-row">
                        <div class="history-program">
                            <span class="program-icon"><svg width="22" height="22" aria-hidden="true"><use href="{{ asset('icons.svg') }}#{{ $application->type }}"></use></svg></span>
                            <div><h3>{{ config('insurance')[$application->type]['name'] }}</h3><p>№ {{ $application->id }} · {{ $application->created_at->format('d.m.Y') }}</p></div>
                        </div>
                        <div><span>Покрытие</span><strong>{{ number_format($application->amount, 0, ',', ' ') }} ₽</strong></div>
                        <div><span>Срок</span><strong>{{ $application->months }} мес.</strong></div>
                        <div><span>Стоимость</span><strong>{{ number_format($application->premium, 0, ',', ' ') }} ₽</strong></div>
                    </article>
                @empty
                    <div class="panel empty">
                        @if($applications->onFirstPage())
                            <h3>Заявок пока нет</h3><p>Рассчитайте стоимость и создайте первую заявку.</p>
                            <a class="button outline" href="{{ route('calculator') }}">Открыть калькулятор</a>
                        @else
                            <h3>На этой странице нет заявок</h3><p>Вернитесь к началу истории.</p>
                            <a class="button outline" href="{{ route('dashboard') }}">Первая страница</a>
                        @endif
                    </div>
                @endforelse
            </div>
            @if($applications->hasPages())
                <nav aria-label="Страницы заявок" class="actions pagination">
                    @if($applications->previousPageUrl())<a class="button outline" href="{{ $applications->previousPageUrl() }}">Назад</a>@endif
                    @if($applications->nextPageUrl())<a class="button outline" href="{{ $applications->nextPageUrl() }}">Далее</a>@endif
                </nav>
            @endif
        </section>
    </div>
</section>
@endsection
