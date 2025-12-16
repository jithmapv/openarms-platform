<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ResourcePerson\ProfileController;
use App\Http\Controllers\ResourcePerson\ServiceController;
use App\Http\Controllers\ResourcePerson\AvailabilityController;
use App\Http\Controllers\ResourcePerson\BookingController;
use App\Http\Controllers\ResourcePerson\GoogleCalendarController;
use App\Http\Controllers\ResourcePerson\CertificateController;
use App\Http\Controllers\ResourcePerson\AvailabilityExceptionController;
use App\Http\Controllers\ResourcePerson\EarningsController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/about', function () {
    return view('public.about');
})->name('about');

Route::get('/how-it-works', function () {
    return view('public.how-it-works');
})->name('how-it-works');

Route::get('/faq', function () {
    return view('public.faq');
})->name('faq');

// Health check endpoint
Route::get('/up', function () {
    return response()->json(['status' => 'ok', 'timestamp' => now()]);
})->name('health-check');

// Prescription verification (public)
Route::get('/prescriptions/verify/{code}', [\App\Http\Controllers\PrescriptionVerificationController::class, 'verify'])->name('prescriptions.verify');
Route::post('/prescriptions/verify', [\App\Http\Controllers\PrescriptionVerificationController::class, 'verifyByCode'])->name('prescriptions.verify.byCode');

// Legal & Safety Pages
Route::get('/terms', function () {
    return view('legal.terms');
})->name('terms');

Route::get('/privacy', function () {
    return view('legal.privacy');
})->name('privacy');

Route::get('/crisis-support', function () {
    return view('legal.crisis-support');
})->name('crisis-support');

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    // Password Reset
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Email Verification
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [VerificationController::class, 'show'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->middleware(['signed'])->name('verification.verify');
    Route::post('/email/verification-notification', [VerificationController::class, 'resend'])->middleware(['throttle:6,1'])->name('verification.send');
});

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

    // Payment success/cancel pages
    Route::get('/payments/success', function () {
        return view('payments.success');
    })->name('payments.success');

    Route::get('/payments/cancel', function () {
        return view('payments.cancel');
    })->name('payments.cancel');

    // Platform feedback (accessible to all authenticated users)
    Route::get('/feedback', [\App\Http\Controllers\FeedbackController::class, 'create'])->name('feedback.create');
    Route::post('/feedback', [\App\Http\Controllers\FeedbackController::class, 'store'])->name('feedback.store');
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

    // Patient booking reschedule
    Route::get('/patient/bookings/{booking}/reschedule', [\App\Http\Controllers\Patient\BookingController::class, 'showReschedule'])->name('patient.bookings.reschedule');
    Route::post('/patient/bookings/{booking}/reschedule', [\App\Http\Controllers\Patient\BookingController::class, 'reschedule'])->name('patient.bookings.reschedule.store');

    // Patient booking reviews (NEW)
    Route::get('/patient/bookings/{booking}/review', [\App\Http\Controllers\Patient\ReviewController::class, 'create'])->name('patient.bookings.review.create');
    Route::post('/patient/bookings/{booking}/review', [\App\Http\Controllers\Patient\ReviewController::class, 'store'])->name('patient.bookings.review.store');
    Route::patch('/patient/bookings/{booking}/review', [\App\Http\Controllers\Patient\ReviewController::class, 'update'])->name('patient.bookings.review.update');

    // Patient profile view
    Route::get('/patient/profile', [\App\Http\Controllers\Patient\ProfileController::class, 'show'])->name('patient.profile.show');

    // Patient notifications
    Route::get('/patient/notifications', [\App\Http\Controllers\Patient\NotificationController::class, 'index'])->name('patient.notifications.index');
    Route::post('/patient/notifications/read-all', [\App\Http\Controllers\Patient\NotificationController::class, 'readAll'])->name('patient.notifications.read-all');

    // Patient messages
    Route::get('/patient/bookings/{booking}/messages', [\App\Http\Controllers\Patient\MessageController::class, 'index'])->name('patient.messages.index');
    Route::post('/patient/bookings/{booking}/messages', [\App\Http\Controllers\Patient\MessageController::class, 'store'])->name('patient.messages.store');

    // Patient prescriptions
    Route::get('/patient/prescriptions', [\App\Http\Controllers\PatientPrescriptionController::class, 'index'])->name('patient.prescriptions.index');
    Route::get('/patient/prescriptions/{prescription}', [\App\Http\Controllers\PatientPrescriptionController::class, 'show'])->name('patient.prescriptions.show');
});

// Prescription download - accessible by both patients and doctors (authorization handled by policy)
Route::middleware('auth')->group(function () {
    Route::get('/prescriptions/{prescription}/download', [\App\Http\Controllers\PatientPrescriptionController::class, 'download'])->name('patient.prescriptions.download');
});

// User reports (authenticated users - patients, resource persons)
Route::middleware(['auth'])->group(function () {
    Route::get('/reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/create', [\App\Http\Controllers\ReportController::class, 'create'])->name('reports.create');
    Route::post('/reports', [\App\Http\Controllers\ReportController::class, 'store'])->name('reports.store');
    Route::get('/reports/{report}', [\App\Http\Controllers\ReportController::class, 'show'])->name('reports.show');
});

// User reports (authenticated users - patients, resource persons)
Route::middleware(['auth'])->group(function () {
    Route::get('/reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/create', [\App\Http\Controllers\ReportController::class, 'create'])->name('reports.create');
    Route::post('/reports', [\App\Http\Controllers\ReportController::class, 'store'])->name('reports.store');
    Route::get('/reports/{report}', [\App\Http\Controllers\ReportController::class, 'show'])->name('reports.show');
});

// Platform feedback (authenticated users)
Route::middleware(['auth'])->group(function () {
    Route::get('/feedback', [\App\Http\Controllers\FeedbackController::class, 'index'])->name('feedback.index');
    Route::get('/feedback/create', [\App\Http\Controllers\FeedbackController::class, 'create'])->name('feedback.create');
    Route::post('/feedback', [\App\Http\Controllers\FeedbackController::class, 'store'])->name('feedback.store');
});

Route::middleware(['auth', 'role:resource_person'])->group(function () {
    Route::get('/resource-person/dashboard', [DashboardController::class, 'resourcePersonDashboard'])->name('resource-person.dashboard');
    Route::get('/resource-person/profile/edit', [ProfileController::class, 'edit'])->name('resource-person.profile.edit');
    Route::put('/resource-person/profile', [ProfileController::class, 'update'])->name('resource-person.profile.update');
    // Google Calendar integration
    Route::get('/resource-person/google/connect', [GoogleCalendarController::class, 'connect'])->name('resource-person.google.connect');
    Route::get('/resource-person/google/callback', [GoogleCalendarController::class, 'callback'])->name('resource-person.google.callback');
    Route::get('/resource-person/google/disconnect', [GoogleCalendarController::class, 'disconnect'])->name('resource-person.google.disconnect');

    // Resource Person profile view
    Route::get('/resource-person/profile', [ProfileController::class, 'show'])->name('resource-person.profile.show');

    // Resource Person certificates
    Route::get('/resource-person/certificates', [CertificateController::class, 'index'])->name('resource-person.certificates.index');
    Route::get('/resource-person/certificates/create', [CertificateController::class, 'create'])->name('resource-person.certificates.create');
    Route::post('/resource-person/certificates', [CertificateController::class, 'store'])->name('resource-person.certificates.store');
    Route::delete('/resource-person/certificates/{certificate}', [CertificateController::class, 'destroy'])->name('resource-person.certificates.destroy');

    // Resource Person availability exceptions
    Route::get('/resource-person/availability/exceptions', [AvailabilityExceptionController::class, 'index'])->name('resource-person.availability.exceptions');
    Route::get('/resource-person/availability/exceptions/create', [AvailabilityExceptionController::class, 'create'])->name('resource-person.availability.exceptions.create');
    Route::post('/resource-person/availability/exceptions', [AvailabilityExceptionController::class, 'store'])->name('resource-person.availability.exceptions.store');
    Route::delete('/resource-person/availability/exceptions/{exception}', [AvailabilityExceptionController::class, 'destroy'])->name('resource-person.availability.exceptions.destroy');

    // Resource Person earnings
    Route::get('/resource-person/earnings', [EarningsController::class, 'index'])->name('resource-person.earnings.index');
    Route::get('/resource-person/payouts', [EarningsController::class, 'payouts'])->name('resource-person.earnings.payouts');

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

    // Resource Person reviews
    Route::get('/resource-person/reviews', [\App\Http\Controllers\ResourcePerson\ReviewController::class, 'index'])->name('resource-person.reviews.index');
    Route::post('/resource-person/reviews/{review}/reply', [\App\Http\Controllers\ResourcePerson\ReviewController::class, 'reply'])->name('resource-person.reviews.reply');

    // Resource Person prescriptions
    Route::get('/resource-person/prescriptions', [\App\Http\Controllers\ResourcePersonPrescriptionController::class, 'index'])->name('resource-person.prescriptions.index');
    Route::get('/resource-person/bookings/{booking}/prescription/create', [\App\Http\Controllers\ResourcePersonPrescriptionController::class, 'create'])->name('resource-person.prescriptions.create');
    Route::post('/resource-person/bookings/{booking}/prescription', [\App\Http\Controllers\ResourcePersonPrescriptionController::class, 'store'])->name('resource-person.prescriptions.store');
    Route::get('/resource-person/prescriptions/{prescription}', [\App\Http\Controllers\ResourcePersonPrescriptionController::class, 'show'])->name('resource-person.prescriptions.show');
    Route::patch('/resource-person/prescriptions/{prescription}/revoke', [\App\Http\Controllers\ResourcePersonPrescriptionController::class, 'revoke'])->name('resource-person.prescriptions.revoke');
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
    Route::patch('/admin/reports/{report}/dismiss', [\App\Http\Controllers\Admin\ReportController::class, 'dismiss'])->name('admin.reports.dismiss');

    // Admin bookings
    Route::get('/admin/bookings', [\App\Http\Controllers\Admin\BookingController::class, 'index'])->name('admin.bookings.index');
    Route::get('/admin/bookings/{booking}', [\App\Http\Controllers\Admin\BookingController::class, 'show'])->name('admin.bookings.show');

    // Admin payments
    Route::get('/admin/payments', [\App\Http\Controllers\Admin\PaymentController::class, 'index'])->name('admin.payments.index');
    Route::get('/admin/refunds', [\App\Http\Controllers\Admin\PaymentController::class, 'refunds'])->name('admin.payments.refunds');

    // Admin reviews moderation
    Route::get('/admin/reviews', [\App\Http\Controllers\Admin\ReviewController::class, 'index'])->name('admin.reviews.index');
    Route::patch('/admin/reviews/{review}/publish', [\App\Http\Controllers\Admin\ReviewController::class, 'publish'])->name('admin.reviews.publish');
    Route::patch('/admin/reviews/{review}/hide', [\App\Http\Controllers\Admin\ReviewController::class, 'hide'])->name('admin.reviews.hide');
    Route::delete('/admin/reviews/{review}', [\App\Http\Controllers\Admin\ReviewController::class, 'destroy'])->name('admin.reviews.destroy');

    // Admin review replies
    Route::post('/admin/reviews/{review}/replies', [\App\Http\Controllers\Admin\ReviewReplyController::class, 'store'])->name('admin.review-replies.store');
    Route::delete('/admin/review-replies/{reply}', [\App\Http\Controllers\Admin\ReviewReplyController::class, 'destroy'])->name('admin.review-replies.destroy');

    // Admin platform feedback (NEW)
    Route::get('/admin/feedback', [\App\Http\Controllers\Admin\FeedbackController::class, 'index'])->name('admin.feedback.index');
    Route::patch('/admin/feedback/{feedback}/mark-in-review', [\App\Http\Controllers\Admin\FeedbackController::class, 'markInReview'])->name('admin.feedback.mark-in-review');
    Route::patch('/admin/feedback/{feedback}/resolve', [\App\Http\Controllers\Admin\FeedbackController::class, 'resolve'])->name('admin.feedback.resolve');
    Route::delete('/admin/feedback/{feedback}', [\App\Http\Controllers\Admin\FeedbackController::class, 'destroy'])->name('admin.feedback.destroy');

    // Admin settings
    Route::get('/admin/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('admin.settings.index');
    Route::put('/admin/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('admin.settings.update');

    // Admin analytics
    Route::get('/admin/analytics', [\App\Http\Controllers\Admin\AnalyticsController::class, 'index'])->name('admin.analytics');
});

