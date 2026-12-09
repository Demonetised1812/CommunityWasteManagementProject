@props(['title' => 'Overview'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Mentari Waste</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a href="#main-content" class="skip-link">Skip to content</a>

    <div class="app-shell">
        <x-sidebar />

        <div class="app-body">
            <header class="top-bar">
                <div class="top-bar-inner">
                    <div class="mobile-brand"><x-brand /></div>
                    <div class="breadcrumb">
                        <a href="{{ route('home') }}">Desa Mentari</a>
                        <x-icon name="chevron" />
                        <span>{{ $title }}</span>
                    </div>
                    <div class="top-bar-actions">
                        <span class="sample-label">Sample data</span>
                        <a href="{{ route('login') }}" class="button button-secondary button-small">
                            <x-icon name="user" /> Sign in
                        </a>
                    </div>
                </div>
            </header>

            <main class="workspace" id="main-content">
                {{ $slot }}
            </main>
        </div>
    </div>

    <x-bottom-nav />
</body>
</html>
