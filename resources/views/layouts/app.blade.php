<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - SIAKAD-KITA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="app-body">
<div class="app-shell">

    @include('layouts.partials.sidebar')
    <div id="sidebar-backdrop" class="sidebar-backdrop"></div>

    <div class="app-main">
        <header class="topbar">
            <button id="menu-toggle" class="menu-toggle" type="button"
                    aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false">&#9776;</button>
            <h1>@yield('page_title', 'SIAKAD-KITA')</h1>
        </header>

        <main class="app-content">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Periksa kembali isian Anda:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="app-footer">SIAKAD-KITA &copy; {{ date('Y') }}</footer>
    </div>
</div>
@stack('scripts')
</body>
</html>
