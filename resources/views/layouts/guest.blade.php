<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name'))</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --oa-primary: #10b981;
            --oa-primary-dark: #059669;
        }
    </style>

    @stack('styles')
</head>

<body class="min-h-screen bg-slate-50 text-gray-900 antialiased">

    {{-- Guest Navigation Bar --}}
    <x-guest-navbar />

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Scripts --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.5.2/flowbite.min.js"></script>
    @stack('scripts')
</body>

</html>
