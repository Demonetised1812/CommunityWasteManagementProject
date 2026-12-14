{{--
    Layout for signed-in pages.

    Desktop: a sidebar on the left.
    Phone:   a slim top bar and a tab bar at the bottom.

    Pass :focus="true" on full-screen forms (new report, log drop-off) to hide
    the tab bar, so the form's own submit button sits at the bottom instead.
--}}
@props(['title' => null, 'focus' => false])

@php($user = auth()->user())

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <x-head :title="$title" />
</head>
<body>
    <x-flash />

    <div class="lg:flex">
        <x-sidebar :user="$user" />

        <div class="min-w-0 flex-1">
            {{-- Phone top bar --}}
            <header class="sticky top-0 z-30 flex h-14 items-center justify-between border-b border-neutral-200 bg-surface px-4 lg:hidden">
                {{-- Narrow phones show only the mark, leaving room for the language and theme switches. --}}
                <span class="min-[430px]:hidden"><x-logo size="size-7" :wordmark="false" /></span>
                <span class="hidden min-[430px]:block"><x-logo size="size-7" /></span>
                <div class="flex items-center gap-2">
                    <x-language-switcher />
                    <x-theme-switcher />
                    <a href="{{ route('profile.edit') }}" aria-label="{{ __('Your profile and sign out') }}"><x-avatar :user="$user" size="size-8" /></a>
                </div>
            </header>

            <main @class(['mx-auto w-full max-w-5xl px-4 pt-6 sm:px-6 lg:px-10 lg:pt-10 lg:pb-16', 'pb-28' => ! $focus, 'pb-36' => $focus])>
                {{ $slot }}
            </main>
        </div>
    </div>

    @unless ($focus)
        <x-tab-bar :user="$user" />
    @endunless
</body>
</html>
