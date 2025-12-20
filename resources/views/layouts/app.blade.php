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

@php
    // if a page sets these, layout will respect them
    $fullBleed  = $fullBleed  ?? false;
    $hideTopNav = $hideTopNav ?? false;

    // dashboard layout flag (sidebar + content)
    $hasSidebar = trim((string)($__env->yieldContent('sidebar'))) !== '';
@endphp

<body class="min-h-screen bg-gray-50 text-gray-900 antialiased">

    {{-- Top Navigation (optional) --}}
    @unless($hideTopNav)
        @include('layouts.navigation')
    @endunless

    {{-- Main --}}
    @if($hasSidebar)
        <div class="min-h-screen bg-gray-50">
            {{-- Sidebar --}}
            <aside class="fixed inset-y-0 left-0 z-30 hidden w-56 border-r border-gray-200 bg-white lg:block">
                <div class="h-full px-4 py-6">
                    @yield('sidebar')
                </div>
            </aside>

            {{-- Content --}}
            <main class="min-h-screen bg-gray-50 lg:pl-56">
                <div class="{{ $fullBleed ? 'px-4 sm:px-6 lg:px-8 py-6 lg:py-8' : 'py-8' }}">
                    @unless($fullBleed)
                        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    @endunless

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

                    @unless($fullBleed)
                        </div>
                    @endunless
                </div>
            </main>
        </div>
    @else
        <main class="py-8">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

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

                @yield('content')
            </div>
        </main>
    @endif

    {{-- Flowbite --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.5.2/flowbite.min.js"></script>
    @stack('scripts')
</body>
</html>
