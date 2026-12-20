<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'andoherb')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/resep.css') }}">
    @stack('styles')
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    @include('layouts.header')

    @if (request()->is('admin*'))
        <div class="admin-shell">
            @include('layouts.sidebar')

            <div class="admin-main-area">
                <header class="admin-topbar">
                    <div class="admin-topbar-left">
                        <button type="button" class="sidebar-toggle-btn" id="adminSidebarToggle" aria-label="Toggle Sidebar">
                            <i data-lucide="panel-left"></i>
                        </button>
                        <div>
                            <h1 class="admin-page-title">@yield('page-title', 'Dashboard Admin')</h1>
                            <p class="admin-page-sub">@yield('page-subtitle', 'Pengelolaan data desa wisata & transparansi keuangan')</p>
                        </div>
                    </div>
                    <div class="admin-topbar-right">
                        <span class="badge-sage">Mode Pengelola Desa</span>
                    </div>
                </header>

                <main class="admin-content">
                    @if (session('success'))
                        <div class="alert-success" role="alert">
                            <i data-lucide="check-circle-2"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert-error" role="alert">
                            <div class="alert-error-title">
                                <i data-lucide="alert-triangle"></i>
                                <span>Periksa kembali isian formulir berikut:</span>
                            </div>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>
    @else
        @include('layouts.navbar')

        <main class="visitor-main">
            @if (session('success'))
                <div class="container-app mt-4">
                    <div class="alert-success" role="alert">
                        <i data-lucide="check-circle-2"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

        @include('layouts.footer')
    @endif

    <script src="{{ asset('js/script.js') }}"></script>
    <script>
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
    @stack('scripts')
</body>
</html>
