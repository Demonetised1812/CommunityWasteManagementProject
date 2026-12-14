{{-- Error page (404). --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <x-head title="Page not found" />
</head>
<body class="grid min-h-dvh place-items-center bg-surface p-6">
    <div class="max-w-sm text-center">
        <x-logo :wordmark="false" size="size-12" class="mx-auto" />
        <p class="mt-8 text-sm font-medium text-neutral-400">Error 404</p>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-neutral-900">Page not found</h1>
        <p class="mt-2 text-neutral-500">The page you're looking for doesn't exist or has been moved.</p>
        <a href="{{ url('/') }}" class="btn btn-primary mt-6">Go home</a>
    </div>
</body>
</html>
