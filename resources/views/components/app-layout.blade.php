@props(['title' => 'Dashboard'])

<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#16643f">
    <title>{{ $title }} · {{ config('app.name') }}</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'><rect width='24' height='24' rx='6' fill='%231a7d4c'/><path d='M11 18a6 6 0 0 1-1-11.9c4.9-.9 6.2-1.4 7.9-3.5.9 1.7 1.7 3.6 1.7 6.9 0 4.7-4.1 8.5-8.6 8.5Z' fill='white'/></svg>">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:shadow-pop">Skip to content</a>

    <x-flash />

    <div class="lg:flex lg:min-h-full">
        <x-sidebar />

        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Mobile top bar --}}
            <header class="sticky top-0 z-30 flex items-center justify-between gap-3 border-b border-zinc-200/70 bg-canvas/85 px-4 py-3 backdrop-blur-md lg:hidden">
                <x-brand />
                <div class="flex items-center gap-2">
                    <x-demo-pill class="hidden min-[380px]:inline-flex" />
                    <details class="relative">
                        <summary class="list-none cursor-pointer rounded-full [&::-webkit-details-marker]:hidden" aria-label="Account menu">
                            <x-avatar :user="auth()->user()" />
                        </summary>
                        <div class="absolute right-0 mt-2 w-60 rounded-xl border border-zinc-200 bg-white p-1.5 shadow-pop">
                            <div class="px-3 py-2.5">
                                <p class="truncate text-sm font-semibold text-zinc-900">{{ auth()->user()->name }}</p>
                                <p class="truncate text-xs text-zinc-500">{{ auth()->user()->role->label() }}</p>
                            </div>
                            <a href="{{ route('profile.edit') }}" class="nav-link"><x-icon name="user" /> Profile</a>
                            <a href="{{ route('impact') }}" class="nav-link"><x-icon name="chart" /> Impact board</a>
                            @can('manage', App\Models\GuideItem::class)
                                <a href="{{ route('admin.guide-items.index') }}" class="nav-link"><x-icon name="list" /> Guide list</a>
                            @endcan
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="nav-link w-full"><x-icon name="logout" /> Sign out</button>
                            </form>
                        </div>
                    </details>
                </div>
            </header>

            <main id="main" class="mx-auto w-full max-w-6xl flex-1 px-4 pt-6 pb-28 sm:px-6 lg:px-10 lg:pt-10 lg:pb-12">
                {{ $slot }}
            </main>
        </div>
    </div>

    <x-bottom-nav />
</body>
</html>
