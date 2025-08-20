<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
    body {
        background-color: #f4f6f9;
    }

    .navbar {
        background-color: #8AAEE0 !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        z-index: 1050;
    }

    .navbar .navbar-brand,
    .navbar .nav-link,
    .navbar .dropdown-menu,
    .navbar .dropdown-item {
        color: #ffffff !important;
    }

    .navbar .dropdown-menu {
        background-color: #3D90D7;
        border: none;
    }

    .navbar .dropdown-item:hover {
        background-color: #2c6ba4;
        color: #ffffff;
    }

    .sidebar {
        background-color: #ffffff;
        color: #3D90D7;
        min-height: 100vh;
        padding-top: 70px;
        border-right: 1px solid #e0e0e0;
        position: fixed;
        top: 0;
        bottom: 0;
        left: 0;
        z-index: 1000;
        overflow-y: auto;
    }

    .sidebar .sidebar-header,
    .sidebar h5 {
        color: #3D90D7;
    }

    .sidebar .nav-link {
        color: #3D90D7;
        padding: 12px 20px;
        display: flex;
        align-items: center;
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .sidebar .nav-link:hover {
        background-color: #f1f1f1;
        color: #3D90D7;
        text-decoration: none;
    }

    .sidebar .nav-item .nav-link.active {
        background-color: #3D90D7;
        color: #ffffff;
        font-weight: bold;
        border-radius: 0 50px 50px 0;
        margin-right: 15px;
    }

    .main-content-wrapper {
        margin-left: 16.666667%;
        padding-top: 90px;
        background-color: #f4f6f9;
        min-height: 100vh;
    }

    .main-content {
        padding: 25px;
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        margin-bottom: 25px;
    }

    @media (max-width: 767.98px) {
        .sidebar {
            position: static;
            height: auto;
            padding-top: 0;
            border-right: none;
            border-bottom: 1px solid #e0e0e0;
        }

        .main-content-wrapper {
            margin-left: 0;
            padding-top: 90px;
        }
    }
</style>

</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm fixed-top">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'Laravel') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto"></ul>
                    <ul class="navbar-nav ms-auto">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }} ({{ Auth::user()->role === 'admin' ? 'Admin Desa' : 'Pengguna' }})
                                </a>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container-fluid">
            <div class="row">
                @auth
                    @if (Auth::user()->role === 'admin')
                        <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                            <div class="position-sticky pt-3 sidebar-sticky">
                                <h5 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                                    <span>Manajemen</span>
                                </h5>
                                <ul class="nav flex-column">
                                    <li class="nav-item">
                                        <a class="nav-link {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                                            <span data-feather="home"></span>
                                            Dashboard
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ Request::routeIs('admin.surats.index') ? 'active' : '' }}" href="{{ route('admin.surats.index') }}">
                                            <span data-feather="file-text"></span>
                                            Daftar Surat
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ Request::routeIs('admin.penduduk.index') ? 'active' : '' }}" href="{{ route('admin.penduduk.index') }}">
                                            <span data-feather="users"></span>
                                            Data Penduduk
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ Request::routeIs('admin.riwayat.index') ? 'active' : '' }}" href="{{ route('admin.riwayat.index') }}">
                                            <span data-feather="clock"></span>
                                            Riwayat
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </nav>
                    @endif
                @endauth

                <main role="main" class="col-md-{{ Auth::check() && Auth::user()->role === 'admin' ? '9' : '12' }} ms-sm-auto px-md-4 main-content-wrapper">
                    <div class="main-content">
                        @yield('content')
                    </div>
                </main>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
    <script>
        // Memastikan DOM sudah sepenuhnya dimuat sebelum menjalankan feather.replace()
        document.addEventListener('DOMContentLoaded', function() {
            feather.replace();
        });
    </script>
    {{-- @stack('scripts') ada di sini juga jika ada script tambahan dari view turunan --}}
</body>
</html>