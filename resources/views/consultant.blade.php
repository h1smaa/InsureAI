@extends('layout', ['title' => 'Консультант'])
@section('content')
<section class="wrap page chat-page">
    <div class="page-heading"><h1>Страховой консультант</h1><p class="intro">Помощник отвечает по локальной базе знаний. Не вводите персональные и медицинские данные.</p></div>
    @include('feedback')
    <div class="panel chat" data-chat>
        <div class="chat-header">
            <span class="avatar" aria-hidden="true">AI</span>
            <div><h2>Помощник InsureAI</h2><p>Виртуальный консультант · Демо-режим</p></div>
            @if($exchanges->isNotEmpty() || $exchanges->hasPages())
                <form method="post" action="{{ route('consultant.clear') }}" data-clear>
                    @csrf
                    @method('DELETE')
                    <button class="button outline" type="submit">Очистить историю</button>
                </form>
            @endif
        </div>
        <div class="chat-body" role="log" aria-label="Сообщения" tabindex="0" data-chat-log>
            @if($exchanges->nextPageUrl() || $exchanges->previousPageUrl())
                <nav class="actions" aria-label="Страницы истории">
                    @if($exchanges->nextPageUrl())<a class="text-link" href="{{ $exchanges->nextPageUrl() }}">Ранние сообщения</a>@endif
                    @if($exchanges->previousPageUrl())<a class="text-link" href="{{ $exchanges->previousPageUrl() }}">Более новые сообщения</a>@endif
                </nav>
            @endif
            @if($exchanges->isEmpty())
                <div class="message"><span class="avatar" aria-hidden="true">AI</span><p>Здравствуйте! Спросите о программах, документах, выплатах или учебных заявках.</p></div>
            @endif
            @foreach($exchanges->getCollection()->reverse() as $exchange)
                <div class="message message-user"><p>{{ $exchange->question }}</p></div>
                <div class="message"><span class="avatar" aria-hidden="true">AI</span><div class="message-content"><p>{{ $exchange->answer }}</p><button class="copy-answer" type="button" data-copy hidden>Копировать ответ</button></div></div>
            @endforeach
        </div>
        <p class="chat-status" role="status" data-chat-status hidden></p>
        <form class="chat-form" method="post" action="{{ route('consultant.send') }}">
            @csrf
            <div class="quick" aria-label="Следующие вопросы" data-suggestions>
                @foreach($suggestions as $example)
                    <button class="chip" name="example" value="{{ $example }}" type="submit" formnovalidate>{{ $example }}</button>
                @endforeach
            </div>
            <label for="question">Ваш вопрос</label>
            <textarea id="question" name="question" maxlength="300" rows="2" required placeholder="Например, что делать при затоплении квартиры?">{{ old('question') }}</textarea>
            <div class="chat-actions"><small>Enter — отправить, Shift + Enter — новая строка</small><button class="button" type="submit" data-send>Отправить вопрос <span aria-hidden="true">↗</span></button></div>
        </form>
        <template data-user-template><div class="message message-user"><p></p></div></template>
        <template data-answer-template><div class="message"><span class="avatar" aria-hidden="true">AI</span><div class="message-content"><p></p><button class="copy-answer" type="button" data-copy>Копировать ответ</button></div></div></template>
        <template data-clear-template><form method="post" action="{{ route('consultant.clear') }}" data-clear>@csrf @method('DELETE')<button class="button outline" type="submit">Очистить историю</button></form></template>
    </div>
</section>
@endsection
