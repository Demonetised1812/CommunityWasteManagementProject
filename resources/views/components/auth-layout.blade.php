@props(['title'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Mentari Waste</title>
    @vite('resources/css/app.css')
</head>
<body class="auth-body">
    <div class="auth-split">
        <aside class="auth-side">
            <x-brand />
            <div class="auth-context">
                <x-icon name="pin" />
                <p>Desa Mentari</p>
                <strong>Waste reporting and recycling for residents.</strong>
            </div>
        </aside>
        <main class="auth-main">
            <div class="auth-content">
                <a href="{{ route('home') }}" class="auth-back"><x-icon name="back" /> Back to overview</a>
                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>
