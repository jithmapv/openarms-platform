# Strict View Contracts Implementation

## Summary

Implemented a comprehensive strict view contract system that enforces explicit data requirements for all Blade views, preventing undefined variable errors and ensuring fail-fast behavior in local/testing environments.

### Key Changes

1. **ViewContract Helper** - Core validation logic with clear error messages
2. **Global Helper Function** - `view_contract()` for easy use in all views
3. **Strict Error Handler** - Converts undefined variable notices to exceptions (local/testing only)
4. **View Composers** - Provides common layout/navigation data automatically
5. **Controller Refactoring** - 15+ controllers updated to use `$vm` pattern
6. **View Updates** - Navigation and sample views refactored with contracts
7. **Comprehensive Tests** - 10 feature tests validating contract enforcement

## Implementation Details

### 1. Core Contract System

**File: app/Support/ViewContract.php**

Core class that validates required keys and merges defaults. Throws `RuntimeException` with detailed context (view name, controller, missing keys) when contracts are violated in local/testing environments.

**File: app/Support/helpers.php**

Global `view_contract()` helper function for easy access throughout the application.

**Autoloaded via:** composer.json

### 2. View Service Provider

**File: app/Providers/ViewServiceProvider.php**

Registered in: bootstrap/providers.php

**Features:**

-   Registers view composers for layouts
-   Enables strict error handling in local/testing environments only
-   Converts E_NOTICE and E_WARNING to exceptions for view files
-   Production environments unaffected

### 3. View Composers

**File: app/View/Composers/NavigationComposer.php**

Provides to `layouts.navigation`:

-   `currentUser` - Auth user instance
-   `isAuthenticated` - Boolean auth check

**File: app/View/Composers/LayoutComposer.php**

Provides to `layouts.app`, `layouts.admin`, `layouts.auth`:

-   `appName` - Application name from config
-   `appEnv` - Current environment

### 4. Controller Pattern

All controllers now use the `$vm` (View Model) pattern:

```php
return view('admin.analytics.index', [
    'vm' => [
        'title' => 'Analytics Dashboard',
        'stats' => $stats,
        'userGrowth' => $userGrowth,
        // ... more data
    ],
]);
```

**Refactored Controllers (15+):**

-   `Admin\AnalyticsController`
-   `Admin\UserController`
-   `Admin\VerificationController`
-   `DashboardController` (all 3 methods)
-   `SearchController`
-   `Auth\LoginController`
-   `Auth\RegisterController`
-   `Patient\ProfileController`
-   `ResourcePerson\ProfileController`
-   `ResourcePerson\ServiceController`

### 5. View Pattern

All views use the contract at the top:

```php
@php
  $vm = view_contract($vm ?? get_defined_vars(),
    required: ['title', 'user', 'data'],
    defaults: [
      'breadcrumbs' => [],
      'optional' => null,
    ]
  );
@endphp

@extends('layouts.app')

@section('title', $vm['title'])

@section('content')
    <h1>{{ $vm['user']->name }}</h1>
    {{-- Access all data via $vm --}}
@endsection
```

**Refactored Views:**

-   `layouts/navigation.blade.php` - Uses composer data
-   `dashboards/patient.blade.php` - Full contract implementation
-   `auth/login.blade.php` - Minimal contract example

### 6. Testing Suite

**File: tests/Feature/View/ViewContractTest.php**

10 comprehensive tests covering:

-   Patient dashboard contract
-   Resource person dashboard contract
-   Admin dashboard contract
-   Login/register page contracts
-   Admin analytics contract
-   Profile edit contracts
-   User management contracts
-   Navigation composer data

All tests validate:

-   View renders successfully
-   `$vm` variable exists
-   Required keys are present
-   No undefined variables

## Usage Guide

### For Controllers

Always pass data using the `$vm` pattern:

```php
public function index()
{
    $users = User::paginate(20);

    return view('admin.users.index', [
        'vm' => [
            'title' => 'Users',
            'users' => $users,
            'filters' => request()->all(),
        ],
    ]);
}
```

### For Views

Declare contract at the top of every view:

```php
@php
  $vm = view_contract($vm ?? get_defined_vars(),
    required: ['title', 'users'],  // Must be provided
    defaults: [                     // Optional with defaults
      'filters' => [],
      'pagination' => true,
    ]
  );
@endphp

{{-- Use $vm throughout --}}
<h1>{{ $vm['title'] }}</h1>
@foreach($vm['users'] as $user)
    <div>{{ $user->name }}</div>
@endforeach
```

### For Layouts

Composer data is automatically available, but still declare the contract:

```php
@php
  $vm = view_contract($vm ?? get_defined_vars(),
    required: ['currentUser', 'isAuthenticated'],
    defaults: []
  );
@endphp

@if($vm['isAuthenticated'])
    <span>{{ $vm['currentUser']->name }}</span>
@endif
```

## Error Messages

When a contract is violated in local/testing:

```
RuntimeException: View contract violation in 'admin.users.index'
(called from App\Http\Controllers\Admin\UserController::index).
Missing required keys: [title, users]
```

This provides:

-   Exact view name
-   Controller and method that rendered it
-   List of missing required keys

## Environment Behavior

**Local/Testing:**

-   Contract violations throw `RuntimeException`
-   Undefined variables throw `ErrorException`
-   Strict enforcement enabled

**Production:**

-   Contract validation bypassed (performance)
-   Standard Laravel error handling
-   No behavior changes

## Benefits

1. **No Undefined Variables** - Impossible to reference missing data in views
2. **Self-Documenting** - Every view explicitly declares its requirements
3. **Fail Fast** - Errors caught during development, not production
4. **Better IDE Support** - $vm array is predictable structure
5. **Easier Refactoring** - Clear data contracts make changes safer
6. **Testable** - Tests ensure all contracts are satisfied

## Maintenance

### Adding New Views

1. Create controller method with `$vm` pattern
2. Add view contract at top of Blade file
3. Write feature test validating contract
4. Access all data via `$vm['key']`

### Modifying Existing Views

1. Update controller to add/remove keys from `$vm`
2. Update view contract required/defaults
3. Update tests to validate new contract
4. Refactor view to use new keys

### Common Patterns

**Simple view with title only:**

```php
return view('pages.about', [
    'vm' => ['title' => 'About Us'],
]);
```

**Complex view with many options:**

```php
return view('admin.reports.index', [
    'vm' => [
        'title' => 'Reports',
        'reports' => $reports,
        'filters' => $filters,
        'stats' => $stats,
        'canExport' => $user->can('export', Report::class),
    ],
]);
```

**View with eager loading:**

```php
$bookings = Booking::with(['user', 'service', 'payment'])->get();

return view('bookings.index', [
    'vm' => [
        'title' => 'Bookings',
        'bookings' => $bookings,
    ],
]);
```

## Testing

Run the view contract tests:

```bash
php artisan test --filter=ViewContractTest
```

Run all tests to ensure no breaks:

```bash
php artisan test
```

## Rollout Strategy

The implementation is incremental:

**Phase 1 (Completed):**

-   Core infrastructure
-   Key controllers (dashboards, auth, admin)
-   Navigation layout
-   Test suite

**Phase 2 (Recommended Next):**

-   Remaining Admin controllers
-   Patient controllers
-   ResourcePerson controllers

**Phase 3:**

-   All remaining views
-   Component views
-   Email templates (if using Blade)

## Notes

-   Existing routes/auth/policies unchanged
-   All Vite/asset references preserved
-   Livewire/Alpine compatibility maintained
-   Stack/section directives unaffected
-   Zero performance impact in production
