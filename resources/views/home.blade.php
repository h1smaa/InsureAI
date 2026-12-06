@extends('layout')
@section('content')
<section class="hero">
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <p class="eyebrow"><span></span> Страхование онлайн</p>
            <h1>Защитите то,<br>что вам важно</h1>
            <p class="hero-description">Подберите программу для автомобиля, здоровья, дома или поездки. Рассчитайте стоимость и сохраните заявку в личном кабинете.</p>
            <div class="actions">
                <a class="button" href="{{ route('calculator') }}">Рассчитать стоимость <span aria-hidden="true">↗</span></a>
                <a class="button hero-ghost" href="#programs">Смотреть программы</a>
            </div>
            <p class="hero-note">Учебный сервис с демонстрационными тарифами</p>
        </div>
        <div class="hero-art"><img src="{{ asset('coverage.svg') }}?v=2" alt="" width="580" height="495" fetchpriority="high"></div>
    </div>
</section>

<section id="programs" class="wrap section">
    <div class="section-heading"><h2>Программы страхования</h2><p>Четыре программы для разных ситуаций.</p></div>
    <div class="program-grid">
        @foreach(config('insurance') as $key => $item)
            <a class="program program--{{ $key }}" href="{{ route('calculator', ['type' => $key]) }}">
                <span class="program-icon"><svg width="30" height="30" aria-hidden="true"><use href="{{ asset('icons.svg') }}#{{ $key }}"></use></svg></span>
                <h3>{{ $item['name'] }}</h3>
                <p>{{ $item['description'] }}</p>
                <span class="program-link">Рассчитать <span aria-hidden="true">↗</span></span>
            </a>
        @endforeach
    </div>
</section>

<section class="benefits">
    <div class="wrap section">
        <div class="section-heading"><h2>Условия, в которых легко разобраться</h2></div>
        <div class="benefit-grid">
            <article><strong aria-hidden="true">₽</strong><div><h3>Стоимость до заявки</h3><p>Проверьте, как срок и сумма покрытия влияют на итог.</p></div></article>
            <article><strong aria-hidden="true">↗</strong><div><h3>Расчёт в кабинете</h3><p>Войдите в аккаунт, выберите программу и посмотрите стоимость.</p></div></article>
            <article><strong aria-hidden="true">≡</strong><div><h3>Заявки под рукой</h3><p>Просматривайте сроки, покрытие и стоимость в кабинете.</p></div></article>
        </div>
    </div>
</section>

<section class="wrap section">
    <div class="section-heading"><h2>Как это работает</h2></div>
    <ol class="steps">
        <li><h3>Выберите программу</h3><p>Определите, что хотите защитить.</p></li>
        <li><h3>Рассчитайте стоимость</h3><p>Укажите сумму покрытия и срок.</p></li>
        <li><h3>Создайте заявку</h3><p>Войдите в аккаунт и сохраните результат.</p></li>
    </ol>
</section>

<section class="wrap assistant-section">
    <div class="assistant-banner">
        <div>
            <p class="eyebrow"><span></span> Виртуальный консультант</p>
            <h2>Задайте вопрос о страховке</h2>
            <p>Узнайте, что входит в программы, как рассчитать стоимость и где найти свои заявки. Консультант подбирает ответы по локальным правилам и имитирует работу ИИ.</p>
            <a class="button" href="{{ route('consultant') }}">Открыть консультанта <span aria-hidden="true">↗</span></a>
        </div>
        <div class="conversation-preview">
            <p class="preview-question">Что покрывает страхование имущества?</p>
            <div class="message"><span class="avatar" aria-hidden="true">AI</span><p>В учебном сценарии страхование имущества охватывает жильё и вещи при пожаре или затоплении.</p></div>
        </div>
    </div>
</section>

<section id="faq" class="wrap section faq-grid">
    <div class="section-heading"><h2>Вопросы и ответы</h2><p>Что стоит знать перед расчётом и созданием заявки.</p></div>
    <div class="faq">
        <details><summary>Нужен ли аккаунт для расчёта стоимости?</summary><p>Да. Войдите или зарегистрируйтесь, затем откройте калькулятор и укажите параметры.</p></details>
        <details><summary>Что влияет на стоимость страховки?</summary><p>Учебная стоимость зависит от вида страхования, суммы покрытия и срока в месяцах.</p></details>
        <details><summary>Где я увижу созданную заявку?</summary><p>Заявка появится в истории личного кабинета с суммой покрытия, сроком и результатом расчёта.</p></details>
        <details><summary>Можно ли получить действующий полис?</summary><p>Сервис оформляет только учебные заявки. Для действующего полиса обратитесь в страховую организацию.</p></details>
    </div>
</section>
@endsection
