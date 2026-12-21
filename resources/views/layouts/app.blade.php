<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Training Institute')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-gray-50 text-gray-900">

    @include('components.navbar')

    <main class="flex-1 w-full mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        @include('components.alert')

        @yield('content')
    </main>

    @include('components.footer')

</body>
</html>
