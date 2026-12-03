<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-brand-custom shadow-sm py-3">
    <div class="container" style="max-width: 960px;">
        <a class="navbar-brand fw-semibold text-white" href="{{ route('conferences.index') }}">
            {{ __('app.layout.nav.home') }}
        </a>

        <div class="ms-auto d-flex align-items-center gap-2">
            @guest
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-3">
                    {{ __('app.layout.nav.login') }}
                </a>
            @endguest

            @auth
                <button type="button" id="logout-btn" class="btn btn-outline-light btn-sm px-3">
                    {{ __('app.layout.nav.logout') }} ({{ auth()->user()->name }})
                </button>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            @endauth
        </div>
    </div>
</nav>

@if(session('success'))
    <div
        id="flash-success"
        data-title="{{ __('app.layout.sweetalert.success_title') }}"
        data-message="{{ session('success') }}"
    ></div>
@endif

<main class="container py-5" style="max-width: 960px;">
    @yield('content')
</main>
</body>
</html>
