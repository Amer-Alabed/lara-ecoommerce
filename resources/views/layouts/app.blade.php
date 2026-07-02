<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kanban Task Board') - TaskSync</title>
    <!-- Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="glass">
        <a href="{{ route('boards.index') }}" class="logo">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="3" y="3" width="18" height="18" rx="3" fill="#6366F1"/>
                <rect x="7" y="7" width="2" height="10" rx="1" fill="#FFFFFF" opacity="0.9"/>
                <rect x="11" y="7" width="2" height="7" rx="1" fill="#FFFFFF" opacity="0.9"/>
                <rect x="15" y="7" width="2" height="4" rx="1" fill="#FFFFFF" opacity="0.9"/>
            </svg>
            <span>TaskSync</span>
        </a>
        <div class="nav-links">
            <a href="{{ route('boards.index') }}" class="btn btn-secondary">Dashboard</a>
            @yield('header_actions')
        </div>
    </header>

    @if (session('success'))
        <div style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.3); color: #10b981; padding: 1rem 2rem; border-radius: 8px; max-width: 1400px; margin: 1.5rem auto 0 auto;">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')

    <!-- CSRF and AJAX Settings -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Set up axios or fetch global headers if needed
            window.csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        });
    </script>
    @yield('scripts')
</body>
</html>
