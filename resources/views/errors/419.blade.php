@extends('layout', ['title' => 'Сессия истекла'])
@section('content')
<div class="wrap page"><h1>Сессия истекла</h1><p>Откройте нужную страницу и заполните форму ещё раз.</p><a class="button" href="{{ route('home') }}">На главную</a></div>
@endsection
