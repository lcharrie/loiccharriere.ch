@extends('layouts.app')

@section('title', 'Not found | Loïc Charrière')

@section('content')
    <div class="container error-page">
        <p><span class="prompt">loiccharriere@127.0.0.1:/home/loic</span> $ cd {{ request()->path() }}</p>
        <p class="error">cd: {{ request()->path() }}: No such file or directory (404)</p>
        <p>Type '<a href="{{ route('resume') }}">resume</a>' to go back home.</p>
    </div>
@endsection
