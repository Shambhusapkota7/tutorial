<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Task Manager' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!--    <link rel="stylesheet" href="{{ asset('css/app.css') }}">-->
</head>

<body class="bg-gray-50 text-gray-900">

    <div class="flex min-h-screen flex-col md:flex-row">

        <x-navigation />

        <div class="min-w-0 flex-1">

            <header class="border-b border-gray-200 bg-white px-6 py-4">
                Task Management System
            </header>

            <main class="p-6">

                {{ $slot }}

            </main>

        </div>
    </div>
    @stack("scripts")
</body>

</html>