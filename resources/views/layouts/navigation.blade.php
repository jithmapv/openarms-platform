@php
    $vm = view_contract(
        $vm ?? get_defined_vars(),
        required: ['currentUser', 'isAuthenticated'],
        defaults: [],
        viewName: 'layouts/navigation',
    );
    extract($vm);
@endphp

<nav class="bg-white border-b border-gray-200">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">

            {{-- Logo --}}
            <div class="shrink-0">
                <a href="{{ route('home') }}"
                    class="text-2xl font-semibold tracking-tight text-emerald-600 transition-colors hover:text-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 rounded">
                    OpenArms
                </a>
            </div>

            {{-- Desktop Navigation --}}
            <div class="hidden md:flex md:items-center md:gap-6">
                @if ($vm['isAuthenticated'])

                    {{-- Patient Links --}}
                    @if ($vm['currentUser']->isPatient())
                        <a href="{{ route('patient.dashboard') }}"
                            class="text-sm font-medium text-gray-700 transition-colors hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 rounded px-2 py-1">
                            Dashboard
                        </a>
                        <a href="{{ route('patient.profile.edit') }}"
                            class="text-sm font-medium text-gray-700 transition-colors hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 rounded px-2 py-1">
                            My Profile
                        </a>
                        <a href="{{ route('search.professionals') }}"
                            class="text-sm font-medium text-gray-700 transition-colors hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 rounded px-2 py-1">
                            Find Professionals
                        </a>
                        <a href="{{ route('patient.prescriptions.index') }}"
                            class="text-sm font-medium text-gray-700 transition-colors hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 rounded px-2 py-1">
                            My Prescriptions
                        </a>

                        {{-- Resource Person Links --}}
                    @elseif($vm['currentUser']->isResourcePerson())
                        <a href="{{ route('resource-person.dashboard') }}"
                            class="text-sm font-medium text-gray-700 transition-colors hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 rounded px-2 py-1">
                            Dashboard
                        </a>
                        <a href="{{ route('resource-person.profile.edit') }}"
                            class="text-sm font-medium text-gray-700 transition-colors hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 rounded px-2 py-1">
                            Profile
                        </a>
                        <a href="{{ route('resource-person.services.index') }}"
                            class="text-sm font-medium text-gray-700 transition-colors hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 rounded px-2 py-1">
                            Services
                        </a>
                        <a href="{{ route('resource-person.availability.index') }}"
                            class="text-sm font-medium text-gray-700 transition-colors hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 rounded px-2 py-1">
                            Availability
                        </a>
                        <a href="{{ route('resource-person.bookings.index') }}"
                            class="text-sm font-medium text-gray-700 transition-colors hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 rounded px-2 py-1">
                            Bookings
                        </a>
                        <a href="{{ route('resource-person.prescriptions.index') }}"
                            class="text-sm font-medium text-gray-700 transition-colors hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 rounded px-2 py-1">
                            Prescriptions
                        </a>
                        <a href="{{ route('resource-person.reviews.index') }}"
                            class="text-sm font-medium text-gray-700 transition-colors hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 rounded px-2 py-1">
                            Reviews
                        </a>

                        {{-- Admin Links --}}
                    @elseif($vm['currentUser']->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                            class="text-sm font-medium text-gray-700 transition-colors hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 rounded px-2 py-1">
                            Dashboard
                        </a>
                        <a href="{{ route('admin.analytics') }}"
                            class="text-sm font-medium text-gray-700 transition-colors hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 rounded px-2 py-1">
                            Analytics
                        </a>
                        <a href="{{ route('admin.verifications.index') }}"
                            class="text-sm font-medium text-gray-700 transition-colors hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 rounded px-2 py-1">
                            Verifications
                        </a>
                        <a href="{{ route('admin.reports.index') }}"
                            class="text-sm font-medium text-gray-700 transition-colors hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 rounded px-2 py-1">
                            Reports
                        </a>
                        <a href="{{ route('admin.bookings.index') }}"
                            class="text-sm font-medium text-gray-700 transition-colors hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 rounded px-2 py-1">
                            Bookings
                        </a>
                        <a href="{{ route('admin.payments.index') }}"
                            class="text-sm font-medium text-gray-700 transition-colors hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 rounded px-2 py-1">
                            Payments
                        </a>
                        <a href="{{ route('admin.payments.refunds') }}"
                            class="text-sm font-medium text-gray-700 transition-colors hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 rounded px-2 py-1">
                            Refunds
                        </a>
                        <a href="{{ route('admin.reviews.index') }}"
                            class="text-sm font-medium text-gray-700 transition-colors hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 rounded px-2 py-1">
                            Reviews
                        </a>
                        <a href="{{ route('admin.feedback.index') }}"
                            class="text-sm font-medium text-gray-700 transition-colors hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 rounded px-2 py-1">
                            Feedback
                        </a>
                        <a href="{{ route('admin.settings.index') }}"
                            class="text-sm font-medium text-gray-700 transition-colors hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 rounded px-2 py-1">
                            Settings
                        </a>
                    @endif

                    {{-- User Menu Dropdown --}}
                    <div class="relative ml-3">
                        <button type="button"
                            class="flex items-center gap-2 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
                            id="user-menu-button" data-dropdown-toggle="user-dropdown" aria-expanded="false"
                            aria-haspopup="true">
                            <span>{{ $vm['currentUser']->name }}</span>
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        {{-- Dropdown Menu --}}
                        <div id="user-dropdown"
                            class="absolute right-0 z-10 mt-2 hidden w-48 origin-top-right rounded-md border border-gray-200 bg-white shadow-lg focus:outline-none"
                            role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button">
                            <div class="py-1">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="block w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-100 focus:bg-gray-100 focus:outline-none"
                                        role="menuitem">
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    {{-- Guest Links --}}
                    <a href="{{ route('login') }}"
                        class="text-sm font-medium text-gray-700 transition-colors hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 rounded px-2 py-1">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                        class="inline-flex items-center justify-center rounded-md bg-emerald-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                        Register
                    </a>
                @endif
            </div>

            {{-- Mobile Menu Button --}}
            <div class="flex md:hidden">
                <button type="button"
                    class="inline-flex items-center justify-center rounded-md p-2 text-gray-700 hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-emerald-500"
                    data-collapse-toggle="mobile-menu" aria-controls="mobile-menu" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div class="hidden md:hidden" id="mobile-menu">
        <div class="space-y-1 border-t border-gray-200 px-2 pb-3 pt-2">
            @if ($vm['isAuthenticated'])

                {{-- Patient Mobile Links --}}
                @if ($vm['currentUser']->isPatient())
                    <a href="{{ route('patient.dashboard') }}"
                        class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        Dashboard
                    </a>
                    <a href="{{ route('patient.profile.edit') }}"
                        class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        My Profile
                    </a>
                    <a href="{{ route('search.professionals') }}"
                        class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        Find Professionals
                    </a>
                    <a href="{{ route('patient.prescriptions.index') }}"
                        class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        My Prescriptions
                    </a>

                    {{-- Resource Person Mobile Links --}}
                @elseif($vm['currentUser']->isResourcePerson())
                    <a href="{{ route('resource-person.dashboard') }}"
                        class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        Dashboard
                    </a>
                    <a href="{{ route('resource-person.profile.edit') }}"
                        class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        Profile
                    </a>
                    <a href="{{ route('resource-person.services.index') }}"
                        class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        Services
                    </a>
                    <a href="{{ route('resource-person.availability.index') }}"
                        class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        Availability
                    </a>
                    <a href="{{ route('resource-person.bookings.index') }}"
                        class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        Bookings
                    </a>
                    <a href="{{ route('resource-person.prescriptions.index') }}"
                        class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        Prescriptions
                    </a>
                    <a href="{{ route('resource-person.reviews.index') }}"
                        class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        Reviews
                    </a>

                    {{-- Admin Mobile Links --}}
                @elseif($vm['currentUser']->isAdmin())
                    <a href="{{ route('admin.dashboard') }}"
                        class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.analytics') }}"
                        class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        Analytics
                    </a>
                    <a href="{{ route('admin.verifications.index') }}"
                        class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        Verifications
                    </a>
                    <a href="{{ route('admin.reports.index') }}"
                        class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        Reports
                    </a>
                    <a href="{{ route('admin.bookings.index') }}"
                        class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        Bookings
                    </a>
                    <a href="{{ route('admin.payments.index') }}"
                        class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        Payments
                    </a>
                    <a href="{{ route('admin.payments.refunds') }}"
                        class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        Refunds
                    </a>
                    <a href="{{ route('admin.reviews.index') }}"
                        class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        Reviews
                    </a>
                    <a href="{{ route('admin.feedback.index') }}"
                        class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        Feedback
                    </a>
                    <a href="{{ route('admin.settings.index') }}"
                        class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        Settings
                    </a>
                @endif

                {{-- Mobile User Info & Logout --}}
                <div class="border-t border-gray-200 pt-4 pb-3">
                    <div class="px-3 mb-3">
                        <div class="text-sm font-medium text-gray-900">{{ $vm['currentUser']->name }}</div>
                        <div class="text-sm text-gray-500">{{ $vm['currentUser']->email }}</div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="px-3">
                        @csrf
                        <button type="submit"
                            class="block w-full rounded-md bg-gray-100 px-3 py-2 text-left text-base font-medium text-gray-700 hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            Logout
                        </button>
                    </form>
                </div>
            @else
                {{-- Guest Mobile Links --}}
                <a href="{{ route('login') }}"
                    class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-100 hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    Login
                </a>
                <a href="{{ route('register') }}"
                    class="block rounded-md px-3 py-2 text-base font-medium text-emerald-600 hover:bg-emerald-50 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    Register
                </a>
            @endif
        </div>
    </div>
</nav>
