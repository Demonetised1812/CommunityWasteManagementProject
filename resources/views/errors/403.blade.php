<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>You don't have access to this page · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="grid h-full place-items-center p-6">
    <div class="max-w-md text-center">
        <p class="font-mono text-sm font-semibold text-brand-600">403</p>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-zinc-900">You don't have access to this page</h1>
        <p class="mt-2 text-zinc-500">This area is for a different role. If you think this is a mistake, contact the community office.</p>
        <a href="{{ url('/') }}" class="btn btn-primary mt-6">Go home</a>
    </div>
</body>
</html>
