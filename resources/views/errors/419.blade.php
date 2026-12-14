{{-- Error page (419). --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <x-head :title="__('Page expired')" />
</head>
<body class="grid min-h-dvh place-items-center bg-surface p-6">
    <div class="max-w-sm text-center">
        <x-logo :wordmark="false" size="size-12" class="mx-auto" />
        <p class="mt-8 text-sm font-medium text-neutral-400"> {{ __('Error :code', ['code' => 419]) }}</p>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-neutral-900">{{ __('Page expired') }}</h1>
        <p class="mt-2 text-neutral-500">{{ __('Your session timed out. Go back, refresh the page and try again.') }}</p>
        <a href="{{ url('/') }}" class="btn btn-primary mt-6">{{ __('Go home') }}</a>
    </div>
</body>
</html>
