<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Something went wrong · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="grid h-full place-items-center p-6">
    <div class="max-w-md text-center">
        <p class="font-mono text-sm font-semibold text-brand-600">500</p>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-zinc-900">Something went wrong</h1>
        <p class="mt-2 text-zinc-500">We hit an unexpected error. Please try again in a moment.</p>
        <a href="{{ url('/') }}" class="btn btn-primary mt-6">Go home</a>
    </div>
</body>
</html>
