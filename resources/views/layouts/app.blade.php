<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ config('app.name') ?: trans('messages.app_name') }}</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Styles -->
    <style>
        body {
            background-color: #f5f6f8;
        }

        /* Navbar */
        .navbar-brand {
            font-weight: 600;
            letter-spacing: .3px;
        }

        .nav-link {
            font-weight: 500;
            opacity: .85;
            transition: .2s;
        }

        .nav-link:hover {
            opacity: 1;
        }

        .nav-link.active {
            font-weight: 600;
            border-bottom: 2px solid #fff;
        }

        /* Language Switch */
        .lang-switch .btn {
            min-width: 55px;
        }

        /* Main Content */
        main.container {
            background: transparent;
        }
    </style>

    @stack('styles')
</head>

<body>

@auth
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">

        <!-- Brand -->
        <a class="navbar-brand" href="{{ route('movies.index') }}">
            {{ trans('messages.app_name') }}
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">

            <!-- Left Menu -->
            <ul class="navbar-nav ms-3">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('movies.index') ? 'active' : '' }}"
                       href="{{ route('movies.index') }}">
                        🎬 {{ __('Movies') }}
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('favourites.index') ? 'active' : '' }}"
                       href="{{ route('favourites.index') }}">
                        ⭐ {{ __('Favourites') }}
                    </a>
                </li>

            </ul>

            <!-- Right Menu -->
            <div class="d-flex align-items-center ms-auto gap-2">

                <!-- Language Switch -->
                <div class="btn-group lang-switch">

                    <a href="{{ route('lang.switch', 'en') }}"
                       class="btn btn-sm btn-outline-light {{ app()->getLocale() === 'en' ? 'active' : '' }}">
                        English
                    </a>

                    <a href="{{ route('lang.switch', 'id') }}"
                       class="btn btn-sm btn-outline-light {{ app()->getLocale() === 'id' ? 'active' : '' }}">
                        Indonesia
                    </a>

                </div>

                <!-- Logout -->
                <form action="{{ route('logout') }}" method="POST" class="mb-0">
                    {{ csrf_field() }}

                    <button type="submit" class="btn btn-sm btn-outline-danger">
                        {{ trans('messages.logout') }}
                    </button>
                </form>

            </div>

        </div>
    </div>
</nav>
@endauth


<!-- Main Content -->
<main class="container mt-4">
    @yield('content')
</main>


<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>