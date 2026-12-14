<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page not found · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="grid h-full place-items-center p-6">
    <div class="max-w-md text-center">
        <p class="font-mono text-sm font-semibold text-brand-600">404</p>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-zinc-900">Page not found</h1>
        <p class="mt-2 text-zinc-500">The page you're looking for doesn't exist or has been moved.</p>
        <a href="{{ url('/') }}" class="btn btn-primary mt-6">Go home</a>
    </div>
</body>
</html>
