@props(['title' => 'Dashboard'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>{{ $title }}</title>

    @vite('resources/css/app.css')
</head>

<body class="min-h-dvh bg-green-50">

    <div class="flex min-h-dvh">

        <x-sidebar />

        <div class="flex-1 min-w-0">

            <!-- Mobile Header -->
            <header class="md:hidden bg-white shadow-sm p-5 text-center">

                <h1 class="text-xl font-bold text-green-900">
                    Recycling App
                </h1>

            </header>

            <!-- Main Page Content -->
            <main class="p-4 sm:p-6 pb-24 md:pb-6">

                {{ $slot }}

            </main>

        </div>

    </div>

    <x-bottom-nav />

</body>
</html>