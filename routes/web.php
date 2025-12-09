<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ResourcePerson\ProfileController;
use App\Http\Controllers\ResourcePerson\ServiceController;
use App\Http\Controllers\ResourcePerson\AvailabilityController;
use App\Http\Controllers\ResourcePerson\BookingController;
use App\Http\Controllers\ResourcePerson\GoogleCalendarController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Public routes
Route::get('/search/professionals', [\App\Http\Controllers\SearchController::class, 'index'])->name('search.professionals');
Route::get('/professional/{id}', [\App\Http\Controllers\ProfessionalController::class, 'show'])->name('professional.show');

// Stripe webhook (no auth required - Stripe sends this)
Route::post('/payment/webhook', [\App\Http\Controllers\PaymentController::class, 'webhook'])
    ->name('payment.webhook')
    ->withoutMiddleware([VerifyCsrfToken::class]);

// Booking routes (requires auth)
Route::middleware('auth')->group(function () {
    Route::get('/book/{service}', [\App\Http\Controllers\BookingController::class, 'create'])->name('booking.create');
    Route::post('/book', [\App\Http\Controllers\BookingController::class, 'store'])->name('booking.store');
    Route::get('/checkout/{booking}', [\App\Http\Controllers\BookingController::class, 'checkout'])->name('booking.checkout');

    // Payment routes
    Route::post('/payment/create-intent/{booking}', [\App\Http\Controllers\PaymentController::class, 'createPaymentIntent'])->name('payment.create-intent');
});

// Role-specific dashboards
Route::middleware(['auth', 'role:patient'])->group(function () {
    Route::get('/patient/dashboard', [DashboardController::class, 'patientDashboard'])->name('patient.dashboard');
    Route::get('/patient/profile/edit', [\App\Http\Controllers\Patient\ProfileController::class, 'edit'])->name('patient.profile.edit');
    Route::put('/patient/profile', [\App\Http\Controllers\Patient\ProfileController::class, 'update'])->name('patient.profile.update');

    // Patient bookings
    Route::get('/patient/bookings', [\App\Http\Controllers\Patient\BookingController::class, 'index'])->name('patient.bookings.index');
    Route::get('/patient/bookings/{booking}', [\App\Http\Controllers\Patient\BookingController::class, 'show'])->name('patient.bookings.show');
    Route::post('/patient/bookings', [\App\Http\Controllers\Patient\BookingController::class, 'store'])->name('patient.bookings.store');
    Route::delete('/patient/bookings/{booking}', [\App\Http\Controllers\Patient\BookingController::class, 'cancel'])->name('patient.bookings.cancel');
});

Route::middleware(['auth', 'role:resource_person'])->group(function () {
    Route::get('/resource-person/dashboard', [DashboardController::class, 'resourcePersonDashboard'])->name('resource-person.dashboard');
    Route::get('/resource-person/profile/edit', [ProfileController::class, 'edit'])->name('resource-person.profile.edit');
    Route::put('/resource-person/profile', [ProfileController::class, 'update'])->name('resource-person.profile.update');

    // Resource Person services
    Route::get('/resource-person/services', [ServiceController::class, 'index'])->name('resource-person.services.index');
    Route::get('/resource-person/services/create', [ServiceController::class, 'create'])->name('resource-person.services.create');
    Route::post('/resource-person/services', [ServiceController::class, 'store'])->name('resource-person.services.store');
    Route::get('/resource-person/services/{service}/edit', [ServiceController::class, 'edit'])->name('resource-person.services.edit');
    Route::put('/resource-person/services/{service}', [ServiceController::class, 'update'])->name('resource-person.services.update');
    Route::delete('/resource-person/services/{service}', [ServiceController::class, 'destroy'])->name('resource-person.services.destroy');

    // Resource Person availability
    Route::get('/resource-person/availability', [AvailabilityController::class, 'index'])->name('resource-person.availability.index');
    Route::post('/resource-person/availability', [AvailabilityController::class, 'store'])->name('resource-person.availability.store');
    Route::delete('/resource-person/availability/{slot}', [AvailabilityController::class, 'destroy'])->name('resource-person.availability.destroy');

    // Resource Person bookings
    Route::get('/resource-person/bookings', [BookingController::class, 'index'])->name('resource-person.bookings.index');
    Route::get('/resource-person/bookings/{booking}', [BookingController::class, 'show'])->name('resource-person.bookings.show');
    Route::patch('/resource-person/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('resource-person.bookings.updateStatus');

    // Google Calendar integration
    Route::get('/resource-person/google/connect', [GoogleCalendarController::class, 'connect'])->name('resource-person.google.connect');
    Route::get('/resource-person/google/callback', [GoogleCalendarController::class, 'callback'])->name('resource-person.google.callback');
    Route::get('/resource-person/google/disconnect', [GoogleCalendarController::class, 'disconnect'])->name('resource-person.google.disconnect');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');

    // Admin verification queue
    Route::get('/admin/verifications', [\App\Http\Controllers\Admin\VerificationController::class, 'index'])->name('admin.verifications.index');
    Route::get('/admin/verifications/{profile}', [\App\Http\Controllers\Admin\VerificationController::class, 'show'])->name('admin.verifications.show');
    Route::patch('/admin/verifications/{profile}/approve', [\App\Http\Controllers\Admin\VerificationController::class, 'approve'])->name('admin.verifications.approve');
    Route::patch('/admin/verifications/{profile}/reject', [\App\Http\Controllers\Admin\VerificationController::class, 'reject'])->name('admin.verifications.reject');

    // Admin user management
    Route::get('/admin/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'show'])->name('admin.users.show');
    Route::patch('/admin/users/{user}/toggle-status', [\App\Http\Controllers\Admin\UserController::class, 'toggleStatus'])->name('admin.users.toggleStatus');

    // Admin reports & moderation
    Route::get('/admin/reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('admin.reports.index');
    Route::get('/admin/reports/{report}', [\App\Http\Controllers\Admin\ReportController::class, 'show'])->name('admin.reports.show');
    Route::patch('/admin/reports/{report}/resolve', [\App\Http\Controllers\Admin\ReportController::class, 'resolve'])->name('admin.reports.resolve');

    // Admin analytics
    Route::get('/admin/analytics', [\App\Http\Controllers\Admin\AnalyticsController::class, 'index'])->name('admin.analytics');
});

