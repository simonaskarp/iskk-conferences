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

@if(session('success'))
    <div
        id="flash-success"
        data-title="{{ __('app.layout.sweetalert.success_title') }}"
        data-message="{{ session('success') }}"
    ></div>
@endif

<body>

<nav class="navbar navbar-expand-lg fixed-top" style="background-color: darkslateblue" data-bs-theme="dark">
    <div class="container-fluid">
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="{{ route('conferences.index') }}">{{ __('app.layout.nav.home') }}</a>
                </li>
            </ul>
            <div class="d-flex">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-light">{{ __('app.layout.nav.login') }}</a>
                @else
                    <a href="{{ route('logout') }}" id="logout-btn" class="btn btn-outline-light">{{ __('app.layout.nav.logout') }} {{ auth()->user()->name }}</a>
                    <form action="{{ route('logout') }}" method="POST" id="logout-form" class="d-none">
                        @csrf
                    </form>
                @endguest
            </div>
        </div>
    </div>
</nav>

<main class="container pt-4 mt-5">
    @yield('content')
</main>

</body>
</html>
