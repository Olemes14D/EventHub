<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - Event World</title>

    <!-- Styles -->
    @vite(['resources/css/admin.css'])
    @stack('styles')
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        @include('admin.partials.sidebar')

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Bar -->
            @include('admin.partials.topbar')

            <!-- Content -->
            <div class="page-content">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Scripts -->
    @vite(['resources/js/admin.js'])
    @stack('scripts')
</body>
</html>
