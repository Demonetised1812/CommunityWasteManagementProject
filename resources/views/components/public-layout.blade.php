{{-- Layout for public pages: landing page, impact board, sign in and register. --}}
@props(['title' => null, 'bare' => false])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <x-head :title="$title" />
</head>
<body class="flex min-h-dvh flex-col bg-surface">
    <x-flash />

    <header class="border-b border-neutral-200">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6">
            <x-logo />
            <nav class="flex items-center gap-1 sm:gap-2">
                <x-language-switcher class="mr-1" />
                <div class="mr-1 hidden sm:block"><x-theme-switcher /></div>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">{{ __('Open app') }}</a>
                @else
                    <a href="{{ route('impact') }}" class="btn btn-ghost btn-sm hidden sm:inline-flex">{{ __('Impact') }}</a>
                    <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">{{ __('Sign in') }}</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">{{ __('Join') }}</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-1">
        {{ $slot }}
    </main>

    @unless ($bare)
        <footer class="border-t border-neutral-200">
            <div class="mx-auto flex max-w-6xl flex-col gap-1 px-4 py-6 text-sm text-neutral-500 sm:flex-row sm:justify-between sm:px-6">
                <p>{{ config('app.name') }} · {{ config('wastewise.community') }}</p>
                <p>WasteWise Management Hackathon 2026</p>
                <div class="mt-2 sm:hidden"><x-theme-switcher /></div>
            </div>
        </footer>
    @endunless
</body>
</html>
