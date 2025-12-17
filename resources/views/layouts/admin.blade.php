<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - ' . config('app.name'))</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root{
            --oa-primary:#3FC787;
            --oa-1:#39AC9F;
            --oa-2:#3DB5A9;
            --oa-3:#28C1A3;
            --oa-4:#3DC7AE;
        }
        body { background:#f9fafb; }
    </style>

    @stack('styles')
</head>
<body class="min-h-screen bg-gray-50">
    @yield('content')

    {{-- Flowbite --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.5.2/flowbite.min.js"></script>
    @stack('scripts')
</body>
</html>
