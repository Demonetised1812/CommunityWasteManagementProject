@props(['title' => 'Sign in'])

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
<body class="h-full bg-white">
    <x-flash />

    <div class="grid min-h-full lg:grid-cols-[1fr_minmax(0,40rem)] xl:grid-cols-[1fr_minmax(0,44rem)]">
        {{-- Brand panel --}}
        <aside class="relative hidden overflow-hidden bg-brand-900 p-10 text-white lg:flex lg:flex-col">
            <div class="absolute inset-0 opacity-[0.15]" style="background-image: radial-gradient(circle at 20% 20%, #80d2a3 0, transparent 40%), radial-gradient(circle at 80% 70%, #4bb77c 0, transparent 45%);"></div>
            <div class="absolute inset-0 opacity-[0.07]" style="background-image: linear-gradient(#fff 1px, transparent 1px), linear-gradient(90deg, #fff 1px, transparent 1px); background-size: 48px 48px;"></div>

            <x-brand inverted class="relative" :href="route('home')" />

            <div class="relative mt-auto max-w-md">
                <p class="text-3xl leading-tight font-semibold tracking-tight text-balance">A cleaner neighbourhood, one report and one drop-off at a time.</p>
                <p class="mt-4 text-brand-100/80">Report waste problems, follow them to resolution, and turn verified recycling into rewards for your household.</p>

                <dl class="mt-10 grid grid-cols-3 gap-4 border-t border-white/10 pt-6 text-sm">
                    <div><dt class="text-brand-200/70">Report</dt><dd class="mt-1 font-medium">Photo + location</dd></div>
                    <div><dt class="text-brand-200/70">Track</dt><dd class="mt-1 font-medium">Live status</dd></div>
                    <div><dt class="text-brand-200/70">Recycle</dt><dd class="mt-1 font-medium">Verified rewards</dd></div>
                </dl>
            </div>
        </aside>

        <main class="flex flex-col px-5 py-8 sm:px-10">
            <div class="flex items-center justify-between lg:justify-end">
                <x-brand class="lg:hidden" :href="route('home')" />
                <a href="{{ route('impact') }}" class="text-sm font-medium text-zinc-500 hover:text-zinc-900">Impact board</a>
            </div>
            <div class="mx-auto flex w-full max-w-sm flex-1 flex-col justify-center py-10">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>
