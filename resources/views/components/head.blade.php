{{-- Shared <head> tags: title, icons, install-to-home-screen manifest, fonts and assets. --}}
@props(['title' => null])

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="description" content="{{ __('Report rubbish, follow it until it\'s cleared, and get rewarded for recycling in :community.', ['community' => config('wastewise.community')]) }}">
<meta name="theme-color" content="#FFFFFF" media="(prefers-color-scheme: light)">
<meta name="theme-color" content="#151816" media="(prefers-color-scheme: dark)">
<meta name="apple-mobile-web-app-title" content="{{ config('app.name') }}">
<meta property="og:title" content="{{ config('app.name') }}">
<meta property="og:description" content="{{ __('Community waste reporting and recycling rewards for :community.', ['community' => config('wastewise.community')]) }}">
<meta property="og:image" content="{{ asset('images/og.png') }}">
<title>{{ $title ? $title.' · ' : '' }}{{ config('app.name') }}</title>
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="apple-touch-icon" href="{{ asset('images/icon-180.png') }}">
<link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
{{-- Apply the saved theme (or the system's) before the page paints, so it never flashes. --}}
<script>
    (() => {
        const theme = localStorage.getItem('theme') ?? 'system';
        const dark = theme === 'dark' || (theme === 'system' && matchMedia('(prefers-color-scheme: dark)').matches);
        document.documentElement.classList.toggle('dark', dark);
    })();
</script>
@fonts
@vite(['resources/css/app.css', 'resources/js/app.js'])
