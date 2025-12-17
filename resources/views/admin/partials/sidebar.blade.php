@php
    $oaPrimary = '#3FC787';
@endphp

<aside id="oa-sidebar"
       class="fixed top-0 left-0 z-40 w-72 h-screen transition-transform -translate-x-full bg-white border-r border-gray-200 lg:translate-x-0"
       aria-label="Sidebar">

    {{-- Header (no topbar, but keep a small header inside sidebar) --}}
    <div class="h-16 px-4 flex items-center justify-between border-b border-gray-100">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
            <span class="text-xl font-semibold tracking-tight" style="color: {{ $oaPrimary }};">OpenArms</span>
            <span class="text-xs font-medium text-gray-500">Admin</span>
        </a>

        {{-- Mobile close button --}}
        <button
            type="button"
            class="lg:hidden inline-flex items-center justify-center rounded-lg p-2 text-gray-500 hover:bg-gray-100"
            data-drawer-hide="oa-sidebar"
            aria-controls="oa-sidebar"
            aria-label="Close sidebar">
            ✕
        </button>
    </div>

    <div class="h-[calc(100%-4rem)] px-3 pb-4 overflow-y-auto">
        {{-- Mobile open button (outside sidebar area visually, but easiest here) --}}
        <div class="lg:hidden pt-4">
            <button
                type="button"
                class="w-full inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                data-drawer-target="oa-sidebar"
                data-drawer-show="oa-sidebar"
                aria-controls="oa-sidebar">
                Open menu
            </button>
        </div>

        <div class="px-2 pt-4 pb-2">
            <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Menu</p>
        </div>

        <ul class="space-y-1">
            <li>
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium
                   {{ request()->routeIs('admin.dashboard') ? 'text-gray-900' : 'text-gray-700 hover:bg-gray-100' }}"
                   @if(request()->routeIs('admin.dashboard')) style="background: rgba(63,199,135,0.12);" @endif>
                    🏠 Dashboard
                </a>
            </li>

            <li>
                <a href="{{ route('admin.analytics') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium
                   {{ request()->routeIs('admin.analytics') ? 'text-gray-900' : 'text-gray-700 hover:bg-gray-100' }}"
                   @if(request()->routeIs('admin.analytics')) style="background: rgba(63,199,135,0.12);" @endif>
                    📊 Analytics
                    <span class="ml-auto inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium text-emerald-800"
                          style="background-color: rgba(63,199,135,0.18);">Live</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.verifications.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium
                   {{ request()->routeIs('admin.verifications.*') ? 'text-gray-900' : 'text-gray-700 hover:bg-gray-100' }}"
                   @if(request()->routeIs('admin.verifications.*')) style="background: rgba(63,199,135,0.12);" @endif>
                    ✅ Verifications
                </a>
            </li>

            <li>
                <a href="{{ route('admin.reports.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium
                   {{ request()->routeIs('admin.reports.*') ? 'text-gray-900' : 'text-gray-700 hover:bg-gray-100' }}"
                   @if(request()->routeIs('admin.reports.*')) style="background: rgba(63,199,135,0.12);" @endif>
                    📝 Reports
                </a>
            </li>

            <li class="pt-2">
                <p class="px-3 text-xs font-semibold tracking-wider text-gray-400 uppercase">Operations</p>
            </li>

            <li>
                <a href="{{ route('admin.bookings.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium
                   {{ request()->routeIs('admin.bookings.*') ? 'text-gray-900' : 'text-gray-700 hover:bg-gray-100' }}"
                   @if(request()->routeIs('admin.bookings.*')) style="background: rgba(63,199,135,0.12);" @endif>
                    📅 Bookings
                </a>
            </li>

            <li>
                <a href="{{ route('admin.payments.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium
                   {{ request()->routeIs('admin.payments.index') ? 'text-gray-900' : 'text-gray-700 hover:bg-gray-100' }}"
                   @if(request()->routeIs('admin.payments.index')) style="background: rgba(63,199,135,0.12);" @endif>
                    💳 Payments
                </a>
            </li>

            <li>
                <a href="{{ route('admin.payments.refunds') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium
                   {{ request()->routeIs('admin.payments.refunds') ? 'text-gray-900' : 'text-gray-700 hover:bg-gray-100' }}"
                   @if(request()->routeIs('admin.payments.refunds')) style="background: rgba(63,199,135,0.12);" @endif>
                    ↩️ Refunds
                </a>
            </li>

            <li>
                <a href="{{ route('admin.reviews.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium
                   {{ request()->routeIs('admin.reviews.*') ? 'text-gray-900' : 'text-gray-700 hover:bg-gray-100' }}"
                   @if(request()->routeIs('admin.reviews.*')) style="background: rgba(63,199,135,0.12);" @endif>
                    ⭐ Reviews
                </a>
            </li>

            <li>
                <a href="{{ route('admin.feedback.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium
                   {{ request()->routeIs('admin.feedback.*') ? 'text-gray-900' : 'text-gray-700 hover:bg-gray-100' }}"
                   @if(request()->routeIs('admin.feedback.*')) style="background: rgba(63,199,135,0.12);" @endif>
                    💬 Feedback
                </a>
            </li>

            <li>
                <a href="{{ route('admin.settings.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium
                   {{ request()->routeIs('admin.settings.*') ? 'text-gray-900' : 'text-gray-700 hover:bg-gray-100' }}"
                   @if(request()->routeIs('admin.settings.*')) style="background: rgba(63,199,135,0.12);" @endif>
                    ⚙️ Settings
                </a>
            </li>
        </ul>

        <div class="mt-6 px-2">
            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                <p class="text-sm font-semibold text-gray-900">Logged in as</p>
                <p class="mt-1 text-sm text-gray-600 truncate">{{ auth()->user()->name ?? 'Admin' }}</p>

                <form action="{{ route('logout') }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit"
                            class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Logout
                    </button>
                </form>
            </div>
        </div>

    </div>
</aside>
