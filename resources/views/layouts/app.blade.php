<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="Dashboard administrasi Jajanyuk">
    <meta name="theme-color" content="#2563eb">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard | Jajanyuk')</title>

    <link rel="icon" href="{{ asset('assets/images/jajanyuk.png') }}">

    @vite([
        'resources/css/metis/scss/main.scss',
        'resources/js/metis/scripts/main.js'
    ])
</head>

<body class="with-welcome-text" data-page="@yield('page', 'dashboard')">

    <div class="admin-shell">

        <div class="sidebar-backdrop" data-sidebar-close></div>

        @include('admin.partials.sidebar')

        <div class="admin-main">

            @include('admin.partials.header')

            <main class="dashboard-content" id="main-content">
                @yield('content')
            </main>

            @include('admin.partials.footer')

        </div>

    </div>

    @stack('scripts')

</body>
</html>
