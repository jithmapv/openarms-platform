@php
    use Illuminate\Support\Facades\Route;

    $appName = config('app.name', 'OpenArms');

    $href = function (string $routeName, string $fallbackPath) {
        return Route::has($routeName) ? route($routeName) : url($fallbackPath);
    };
@endphp

<header class="sticky top-0 z-40 border-b border-slate-200/70 bg-white/85 backdrop-blur">
    <div class="mx-auto flex w-full max-w-6xl items-center justify-between px-4 py-3">
        {{-- Logo --}}
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2">
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-600 text-white">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 21s-7-4.35-7-11a4 4 0 017-2.65A4 4 0 0119 10c0 6.65-7 11-7 11z" />
                </svg>
            </span>
            <span class="text-sm font-extrabold tracking-tight text-slate-900">{{ $appName }}</span>
        </a>

        {{-- Navigation Links --}}
        <nav class="hidden items-center gap-6 md:flex">
            <a href="{{ $href('how-it-works', '/how-it-works') }}"
                class="text-sm font-semibold text-slate-700 hover:text-slate-900">How it works</a>
            <a href="{{ $href('search.professionals', '/professionals') }}"
                class="text-sm font-semibold text-slate-700 hover:text-slate-900">Professionals</a>
            <a href="{{ $href('faq', '/faq') }}"
                class="text-sm font-semibold text-slate-700 hover:text-slate-900">FAQ</a>
            <a href="{{ $href('crisis-support', '/crisis-support') }}"
                class="text-sm font-semibold text-rose-700 hover:text-rose-800">Crisis support</a>
        </nav>

        {{-- Right Side Buttons --}}
        <div class="flex items-center gap-2">
            @auth
                <a href="{{ $href('dashboard', '/dashboard') }}"
                    class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                    Dashboard
                </a>
            @else
                <a href="{{ $href('login', '/login') }}"
                    class="hidden rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-900 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-200 sm:inline-flex">
                    Log in
                </a>
                <a href="{{ $href('register', '/register') }}"
                    class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                    Create account
                </a>
            @endauth

            {{-- Mobile Menu Button --}}
            <button type="button"
                class="md:hidden inline-flex items-center justify-center rounded-lg p-2 text-slate-700 hover:bg-slate-100 focus:outline-none focus:ring-4 focus:ring-slate-200"
                id="mobile-menu-button">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                    </path>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div class="hidden border-t border-slate-200 bg-white px-4 py-4 md:hidden" id="mobile-menu">
        <nav class="flex flex-col space-y-3">
            <a href="{{ $href('how-it-works', '/how-it-works') }}"
                class="text-sm font-semibold text-slate-700 hover:text-slate-900">How it works</a>
            <a href="{{ $href('search.professionals', '/professionals') }}"
                class="text-sm font-semibold text-slate-700 hover:text-slate-900">Professionals</a>
            <a href="{{ $href('faq', '/faq') }}"
                class="text-sm font-semibold text-slate-700 hover:text-slate-900">FAQ</a>
            <a href="{{ $href('crisis-support', '/crisis-support') }}"
                class="text-sm font-semibold text-rose-700 hover:text-rose-800">Crisis support</a>
            @guest
                <a href="{{ $href('login', '/login') }}"
                    class="text-sm font-semibold text-slate-700 hover:text-slate-900 sm:hidden">Log in</a>
            @endguest
        </nav>
    </div>
</header>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');

            if (menuButton && mobileMenu) {
                menuButton.addEventListener('click', function() {
                    mobileMenu.classList.toggle('hidden');
                });
            }
        });
    </script>
@endpush
