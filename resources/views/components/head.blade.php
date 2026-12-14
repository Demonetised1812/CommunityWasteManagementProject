{{-- Shared <head> tags: title, icons, install-to-home-screen manifest, fonts and assets. --}}
@props(['title' => null])

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="description" content="Report rubbish, follow it until it's cleared, and get rewarded for recycling in {{ config('wastewise.community') }}.">
<meta name="theme-color" content="#13341F">
<meta name="apple-mobile-web-app-title" content="{{ config('app.name') }}">
<meta property="og:title" content="{{ config('app.name') }}">
<meta property="og:description" content="Community waste reporting and recycling rewards for {{ config('wastewise.community') }}.">
<meta property="og:image" content="{{ asset('images/og.png') }}">
<title>{{ $title ? $title.' · ' : '' }}{{ config('app.name') }}</title>
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="apple-touch-icon" href="{{ asset('images/icon-180.png') }}">
<link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
@fonts
@vite(['resources/css/app.css', 'resources/js/app.js'])
