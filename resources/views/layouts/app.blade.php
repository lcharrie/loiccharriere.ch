<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Loïc Charrière – Software Engineer in Biel/Bienne')</title>
    <meta name="description" content="@yield('description', 'Resume of Loïc Charrière, software engineer in Biel/Bienne.')">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="theme-color" content="#010101">
    @stack('head')

    <script nonce="{{ Vite::cspNonce() }}">document.documentElement.classList.add('js');</script>

    @vite('resources/css/resume.css')
    @stack('scripts')
</head>

<body>
    @yield('content')
</body>
</html>
