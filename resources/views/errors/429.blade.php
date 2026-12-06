@extends('layout', ['title' => 'Слишком много попыток'])
@section('content')
<div class="wrap page"><h1>Слишком много попыток</h1><p>Подождите минуту и попробуйте снова.</p><a class="button" href="{{ route('home') }}">На главную</a></div>
@endsection
