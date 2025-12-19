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

<body class="min-h-screen bg-gray-50 text-gray-900 antialiased">

    @php
        // Optional flags that pages can set
        $hideTopNav = $hideTopNav ?? false;
        $fullBleed  = $fullBleed ?? false;

        $mainPy     = $fullBleed ? 'py-0' : 'py-8';
        $wrapClass  = $fullBleed ? 'w-full' : 'mx-auto max-w-7xl px-4 sm:px-6 lg:px-8';
    @endphp

    {{-- Top Navigation (hide on dashboards when needed) --}}
    @unless($hideTopNav)
        @include('layouts.navigation')
    @endunless

    {{-- Main Content --}}
    <main class="{{ $mainPy }}">
        <div class="{{ $wrapClass }}">

            {{-- Flash Messages --}}
            @if (session('success'))
                <x-alert type="success" class="mb-6">
                    {{ session('success') }}
                </x-alert>
            @endif

            @if (session('error'))
                <x-alert type="error" class="mb-6">
                    {{ session('error') }}
                </x-alert>
            @endif

            @if (session('warning'))
                <x-alert type="warning" class="mb-6">
                    {{ session('warning') }}
                </x-alert>
            @endif

            @if (session('info'))
                <x-alert type="info" class="mb-6">
                    {{ session('info') }}
                </x-alert>
            @endif

            {{-- Page Content --}}
            @yield('content')

        </div>
    </main>

    {{-- Flowbite JS --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.5.2/flowbite.min.js"></script>
    @stack('scripts')
</body>

</html>
