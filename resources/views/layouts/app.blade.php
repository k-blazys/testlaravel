<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('site.title') }}</title>
    <link rel="stylesheet" href="{{ mix('css/conference.css') }}">
    <script defer src="{{ mix('js/conference.js') }}"></script>
</head>
<body>
    <nav class="navbar navbar-expand-md navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">{{ __('site.title') }}</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#menu" aria-controls="menu" aria-expanded="false"
                    aria-label="{{ __('site.menu') }}">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="menu">
                @auth
                    <span class="navbar-text me-3">
                        {{ auth()->user()->name }} {{ auth()->user()->last_name }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-light btn-sm" type="submit">{{ __('site.logout') }}</button>
                    </form>
                @else
                    <a class="nav-link text-light me-3" href="{{ route('login') }}">{{ __('account.login') }}</a>
                    <a class="nav-link text-light" href="{{ route('register') }}">{{ __('account.register') }}</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container py-5">
        @yield('content')
    </main>
</body>
</html>