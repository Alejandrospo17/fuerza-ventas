<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', config('app.name', 'Fuerza Ventas'))</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @yield('customcss')
</head>

<body class="bg-gray-100 text-gray-800">
    <main class="min-h-screen">
        @yield('content')
    </main>

    @yield('customjs')
</body>

</html>
