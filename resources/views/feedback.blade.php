@if(session('notice'))
    <p class="notice" role="status">{{ session('notice') }}</p>
@endif
@if($errors->any())
    <ul class="error" role="alert">
        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
    </ul>
@endif
