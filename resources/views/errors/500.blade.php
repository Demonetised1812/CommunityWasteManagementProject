{{-- Error page (500). --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <x-head title="Something went wrong" />
</head>
<body class="grid min-h-dvh place-items-center bg-surface p-6">
    <div class="max-w-sm text-center">
        <x-logo :wordmark="false" size="size-12" class="mx-auto" />
        <p class="mt-8 text-sm font-medium text-neutral-400">Error 500</p>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-neutral-900">Something went wrong</h1>
        <p class="mt-2 text-neutral-500">We hit an unexpected error. Please try again in a moment.</p>
        <a href="{{ url('/') }}" class="btn btn-primary mt-6">Go home</a>
    </div>
</body>
</html>
