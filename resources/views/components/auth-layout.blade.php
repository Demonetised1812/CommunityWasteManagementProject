@props(['title' => 'Authentication'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>{{ $title }}</title>

    @vite('resources/css/app.css')
</head>

<body class="min-h-dvh flex items-center justify-center bg-green-50 p-4 sm:p-6">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-6 sm:p-8">

        {{ $slot }}

    </div>

</body>
</html>