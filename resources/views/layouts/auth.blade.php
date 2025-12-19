<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --oa-primary: #10b981;
            --oa-primary-dark: #059669;
        }
    </style>
</head>

<body class="min-h-screen bg-gray-50 text-gray-900 antialiased">

    {{-- Auth Container --}}
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-12 sm:px-6 lg:px-8">

        {{-- Logo / Brand --}}
        <div class="mb-8 text-center">
            <a href="{{ route('home') }}" class="inline-block text-3xl font-semibold tracking-tight text-emerald-600">
                OpenArms
            </a>
        </div>

        {{-- Auth Card --}}
        <div class="w-full max-w-md">
            <div class="rounded-lg border border-gray-200 bg-white px-6 py-8 shadow-sm sm:px-10">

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

            {{-- Footer Links (Optional) --}}
            <div class="mt-6 text-center">
                @yield('auth-footer')
            </div>
        </div>
    </div>

    {{-- Flowbite JS --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.5.2/flowbite.min.js"></script>
    @stack('scripts')
</body>

</html>
