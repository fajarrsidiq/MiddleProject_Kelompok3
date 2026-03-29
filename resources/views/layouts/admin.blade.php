<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex flex-col min-h-screen">

    @include('components.header')

    <div class="flex flex-1">
        @include('components.sidebar')
        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>

    @include('components.footer')

</body>
</html>