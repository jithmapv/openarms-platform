@php
use App\Enums\UserRole;

    $currentRoute = request()->route()?->getName() ?? '';
    $user = auth()->user();

    $userRole = 'patient';

    if ($user) {
        // If user->role exists (string or enum), prefer it (most reliable)
        if (!empty($user->role)) {
            $userRole = $user->role instanceof UserRole ? $user->role->value : (string) $user->role;
        }
        // Otherwise, try hasRole() safely (enum-aware)
        elseif (method_exists($user, 'hasRole')) {

            // Detect what the method expects (enum vs string)
            $expectsEnum = false;
            try {
                $rm = new ReflectionMethod($user, 'hasRole');
                $p0 = $rm->getParameters()[0] ?? null;
                $t  = $p0?->getType();
                $expectsEnum = $t && !$t->isBuiltin() && $t->getName() === UserRole::class;
            } catch (\Throwable $e) {
                // if reflection fails, assume string-style (spatie-like)
                $expectsEnum = false;
            }

            $hasRole = function (string $key) use ($user, $expectsEnum) {
                if ($expectsEnum) {
                    // your app's enum-based hasRole(UserRole $role)
                    return $user->hasRole(UserRole::from($key));
                }

                // spatie-like hasRole(string $role)
                return $user->hasRole($key);
            };

            if ($hasRole('admin')) $userRole = 'admin';
            elseif ($hasRole('resource_person')) $userRole = 'resource_person';
            else $userRole = 'patient';
        }
        // fallback flags (optional)
        elseif (property_exists($user, 'is_admin') && $user->is_admin) {
            $userRole = 'admin';
        }
    }
    // --- Sidebar header config ---
    $brandHref = match ($userRole) {
        'admin'           => route('admin.dashboard'),
        'resource_person' => route('resource-person.dashboard'),
        default           => route('patient.dashboard'),
    };

    $roleLabel = match ($userRole) {
        'admin'           => 'Admin',
        'resource_person' => 'Professional',
        default           => 'Patient',
    };

    // --- Menu definitions ---
    $menus = [
        'admin' => [
            [
                'section' => 'Overview',
                'items' => [
                    [
                        'label' => 'Dashboard',
                        'route' => 'admin.dashboard',
                        'active' => fn() => str_starts_with($currentRoute, 'admin.dashboard'),
                        'icon' => 'home',
                    ],
                    [
                        'label' => 'Analytics',
                        'route' => 'admin.analytics',
                        'active' => fn() => str_starts_with($currentRoute, 'admin.analytics'),
                        'badge' => 'Live',
                        'icon' => 'chart',
                    ],
                    [
                        'label' => 'Verifications',
                        'route' => 'admin.verifications.index',
                        'active' => fn() => str_starts_with($currentRoute, 'admin.verifications'),
                        'icon' => 'check',
                    ],
                    [
                        'label' => 'Reports',
                        'route' => 'admin.reports.index',
                        'active' => fn() => str_starts_with($currentRoute, 'admin.reports'),
                        'icon' => 'warning',
                    ],
                ],
            ],
            [
                'section' => 'Operations',
                'items' => [
                    [
                        'label' => 'Bookings',
                        'route' => 'admin.bookings.index',
                        'active' => fn() => str_starts_with($currentRoute, 'admin.bookings'),
                        'icon' => 'calendar',
                    ],
                    [
                        'label' => 'Payments',
                        'route' => 'admin.payments.index',
                        'active' => fn() => $currentRoute === 'admin.payments.index',
                        'icon' => 'card',
                    ],
                    [
                        'label' => 'Refunds',
                        'route' => 'admin.payments.refunds',
                        'active' => fn() => $currentRoute === 'admin.payments.refunds',
                        'icon' => 'refund',
                    ],
                    [
                        'label' => 'Reviews',
                        'route' => 'admin.reviews.index',
                        'active' => fn() => str_starts_with($currentRoute, 'admin.reviews'),
                        'icon' => 'star',
                    ],
                    [
                        'label' => 'Feedback',
                        'route' => 'admin.feedback.index',
                        'active' => fn() => str_starts_with($currentRoute, 'admin.feedback'),
                        'icon' => 'chat',
                    ],
                    [
                        'label' => 'Settings',
                        'route' => 'admin.settings.index',
                        'active' => fn() => str_starts_with($currentRoute, 'admin.settings'),
                        'icon' => 'settings',
                    ],
                ],
            ],
        ],

        // --- PATIENT SIDEBAR ---
        'patient' => [
            [
                'section' => 'Overview',
                'items' => [
                    [
                        'label' => 'Dashboard',
                        'route' => 'patient.dashboard',
                        'active' => fn() => str_starts_with($currentRoute, 'patient.dashboard'),
                        'icon' => 'home',
                    ],
                    [
                        'label' => 'Find Professionals',
                        'route' => 'search.professionals',
                        'active' => fn() => str_starts_with($currentRoute, 'search.professionals'),
                        'icon' => 'search',
                    ],
                    [
                        'label' => 'My Bookings',
                        'route' => 'patient.bookings.index',
                        'active' => fn() => str_starts_with($currentRoute, 'patient.bookings'),
                        'icon' => 'calendar',
                    ],
                    [
                        'label' => 'My Profile',
                        'route' => 'patient.profile.edit',
                        'active' => fn() => str_starts_with($currentRoute, 'patient.profile'),
                        'icon' => 'user',
                    ],
                    [
                        'label' => 'My Prescriptions',
                        'route' => 'patient.prescriptions.index',
                        'active' => fn() => str_starts_with($currentRoute, 'patient.prescriptions'),
                        'icon' => 'doc',
                    ],
                ],
            ],
        ],

        // --- RESOURCE PERSON SIDEBAR ---
        'resource_person' => [
            [
                'section' => 'Overview',
                'items' => [
                    [
                        'label' => 'Dashboard',
                        'route' => 'resource-person.dashboard',
                        'active' => fn() => str_starts_with($currentRoute, 'resource-person.dashboard'),
                        'icon' => 'home',
                    ],
                    [
                        'label' => 'Profile',
                        'route' => 'resource-person.profile.edit',
                        'active' => fn() => str_starts_with($currentRoute, 'resource-person.profile'),
                        'icon' => 'user',
                    ],
                    [
                        'label' => 'Services',
                        'route' => 'resource-person.services.index',
                        'active' => fn() => str_starts_with($currentRoute, 'resource-person.services'),
                        'icon' => 'grid',
                    ],
                    [
                        'label' => 'Availability',
                        'route' => 'resource-person.availability.index',
                        'active' => fn() => str_starts_with($currentRoute, 'resource-person.availability'),
                        'icon' => 'clock',
                    ],
                    [
                        'label' => 'Bookings',
                        'route' => 'resource-person.bookings.index',
                        'active' => fn() => str_starts_with($currentRoute, 'resource-person.bookings'),
                        'icon' => 'calendar',
                    ],
                    [
                        'label' => 'Prescriptions',
                        'route' => 'resource-person.prescriptions.index',
                        'active' => fn() => str_starts_with($currentRoute, 'resource-person.prescriptions'),
                        'icon' => 'doc',
                    ],
                    [
                        'label' => 'Reviews',
                        'route' => 'resource-person.reviews.index',
                        'active' => fn() => str_starts_with($currentRoute, 'resource-person.reviews'),
                        'icon' => 'star',
                    ],
                ],
            ],
        ],
    ];

    $sections = $menus[$userRole] ?? $menus['patient'];

    // --- Icon helper (simple inline SVG map) ---
    $icons = [
        'home' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>',
        'chart' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>',
        'check' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
        'warning' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>',
        'calendar' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>',
        'card' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>',
        'refund' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>',
        'star' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>',
        'chat' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>',
        'settings' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>',
        'search' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-4.35-4.35m1.6-5.15a7 7 0 11-14 0 7 7 0 0114 0z"></path>',
        'user' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M5.121 17.804A9 9 0 1118.88 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>',
        'doc' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12h6m-6 4h6m-7 4h8a2 2 0 002-2V7l-5-5H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>',
        'grid' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 6a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2h-3a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2H6a2 2 0 01-2-2v-3zm10 0a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2h-3a2 2 0 01-2-2v-3z"></path>',
        'clock' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
    ];
@endphp

<aside id="oa-sidebar"
    class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform -translate-x-full bg-white border-r border-gray-200 lg:translate-x-0"
    aria-label="Sidebar">

    {{-- Sidebar Header --}}
    <div class="h-16 px-4 flex items-center justify-between border-b border-gray-100">
        <a href="{{ $brandHref }}"
           class="flex items-center gap-2 focus:outline-none focus:ring-2 focus:ring-emerald-500 rounded">
            <span class="text-xl font-semibold tracking-tight text-emerald-600">OpenArms</span>

            <span
                class="inline-flex items-center rounded-md bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                {{ $roleLabel }}
            </span>
        </a>

        {{-- Mobile close button --}}
        <button type="button"
            class="lg:hidden inline-flex items-center justify-center rounded-md p-2 text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-emerald-500"
            data-drawer-hide="oa-sidebar" aria-controls="oa-sidebar" aria-label="Close sidebar">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>

    {{-- Sidebar Content --}}
    <div class="h-[calc(100%-4rem)] px-3 pb-4 overflow-y-auto">

        {{-- Mobile toggle button --}}
        <button type="button"
            class="lg:hidden w-full mt-4 inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-emerald-500"
            data-drawer-target="oa-sidebar" data-drawer-show="oa-sidebar" aria-controls="oa-sidebar">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
            Menu
        </button>

        {{-- Sections + Items --}}
        @foreach($sections as $sec)
            <div class="mt-5 mb-2 px-3">
                <h3 class="text-xs font-semibold tracking-wider text-gray-500 uppercase">{{ $sec['section'] }}</h3>
            </div>

            <ul class="space-y-1">
                @foreach($sec['items'] as $item)
                    @php
                        $isActive = $item['active']();
                        $routeName = $item['route'];
                        $href = \Illuminate\Support\Facades\Route::has($routeName) ? route($routeName) : '#';
                        $iconKey = $item['icon'] ?? 'home';
                    @endphp

                    <li>
                        <a href="{{ $href }}"
                           class="flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium transition-colors
                                  focus:outline-none focus:ring-2 focus:ring-emerald-500
                                  {{ $isActive ? 'bg-emerald-50 text-emerald-700' : 'text-gray-700 hover:bg-gray-100' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                {!! $icons[$iconKey] ?? $icons['home'] !!}
                            </svg>

                            <span>{{ $item['label'] }}</span>

                            @if(!empty($item['badge']))
                                <span class="ml-auto inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700">
                                    {{ $item['badge'] }}
                                </span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        @endforeach

        {{-- User Card --}}
        <div class="mt-6 px-2">
            <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                <p class="text-sm font-semibold text-gray-900">{{ $user->name ?? 'User' }}</p>
                <p class="mt-0.5 text-xs text-gray-500 truncate">{{ $user->email ?? '' }}</p>

                <form action="{{ route('logout') }}" method="POST" class="mt-4">
                    @csrf
                    <button type="submit"
                        class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition-colors
                               hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        Logout
                    </button>
                </form>
            </div>
        </div>

    </div>
</aside>
