<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ResourcePerson\ProfileController;
use App\Http\Controllers\ResourcePerson\ProfileController as ResourcePersonProfileController;
use App\Http\Controllers\ResourcePerson\ServiceController;
use App\Http\Controllers\ResourcePerson\AvailabilityController;
use App\Http\Controllers\ResourcePerson\BookingController as ResourcePersonBookingController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ResourcePerson\GoogleCalendarController;
use App\Http\Controllers\ResourcePerson\CertificateController;
use App\Http\Controllers\ResourcePerson\AvailabilityExceptionController;
use App\Http\Controllers\ResourcePerson\EarningsController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ProfessionalController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\Patient\ProfileController as PatientProfileController;
use App\Http\Controllers\Patient\BookingController as PatientBookingController;
use App\Http\Controllers\Patient\ReviewController as PatientReviewController;
use App\Http\Controllers\Patient\NotificationController;
use App\Http\Controllers\Patient\MessageController;
use App\Http\Controllers\PatientPrescriptionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ResourcePerson\ReviewController as ResourcePersonReviewController;
use App\Http\Controllers\ResourcePersonVerificationController;
use App\Http\Controllers\ResourcePersonPrescriptionController;
use App\Http\Controllers\PrescriptionVerificationController;
use App\Http\Controllers\Admin\VerificationController as AdminVerificationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\ReviewReplyController;
use App\Http\Controllers\Admin\FeedbackController as AdminFeedbackController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\ResourcePersonAnalyticsController;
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
Route::get('/prescriptions/verify', [PrescriptionVerificationController::class, 'showForm'])->name('prescriptions.verify.form');
Route::get('/prescriptions/verify/{code}', [PrescriptionVerificationController::class, 'verify'])->name('prescriptions.verify');
Route::post('/prescriptions/verify', [PrescriptionVerificationController::class, 'verifyByCode'])->name('prescriptions.verify.byCode');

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
Route::get('/search/professionals', [SearchController::class, 'index'])->name('search.professionals');
Route::get('/professional/{id}', [ProfessionalController::class, 'show'])->name('professional.show');

// Stripe webhook (no auth required - Stripe sends this)
Route::post('/payment/webhook', [PaymentController::class, 'webhook'])
    ->name('payment.webhook')
    ->withoutMiddleware([VerifyCsrfToken::class]);

// Booking routes (requires auth)
Route::middleware('auth')->group(function () {
    Route::get('/book/{serviceProgram}', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/book/{serviceProgram}', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/checkout/{booking}', [BookingController::class, 'checkout'])->name('booking.checkout');

    // Payment routes
    Route::post('/payment/create-intent/{booking}', [PaymentController::class, 'createPaymentIntent'])->name('payment.create-intent');

    // Payment success/cancel pages
    Route::get('/payments/success', function () {
        return view('payments.success');
    })->name('payments.success');

    Route::get('/payments/cancel', function () {
        return view('payments.cancel');
    })->name('payments.cancel');

    // Platform feedback (accessible to all authenticated users)
    Route::get('/feedback', [FeedbackController::class, 'create'])->name('feedback.create');
    Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');

    // Generic dashboard route (redirects to role-specific dashboard)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Role-specific dashboards
Route::middleware(['auth', 'role:patient'])->group(function () {
    Route::get('/patient/dashboard', [DashboardController::class, 'patientDashboard'])->name('patient.dashboard');
    Route::get('/patient/profile/edit', [PatientProfileController::class, 'edit'])->name('patient.profile.edit');
    Route::put('/patient/profile', [PatientProfileController::class, 'update'])->name('patient.profile.update');

    // Patient bookings
    Route::get('/patient/bookings', [PatientBookingController::class, 'index'])->name('patient.bookings.index');
    Route::get('/patient/bookings/{booking}', [PatientBookingController::class, 'show'])->name('patient.bookings.show');
    Route::post('/patient/bookings', [PatientBookingController::class, 'store'])->name('patient.bookings.store');
    Route::delete('/patient/bookings/{booking}', [PatientBookingController::class, 'cancel'])->name('patient.bookings.cancel');

    // Patient booking reschedule
    Route::get('/patient/bookings/{booking}/reschedule', [PatientBookingController::class, 'showReschedule'])->name('patient.bookings.reschedule');
    Route::post('/patient/bookings/{booking}/reschedule', [PatientBookingController::class, 'reschedule'])->name('patient.bookings.reschedule.store');

    // Patient booking reviews
Route::get('/patient/bookings/{booking}/review', [PatientReviewController::class, 'create'])->name('patient.bookings.review.create');
Route::post('/patient/bookings/{booking}/review', [PatientReviewController::class, 'store'])->name('patient.bookings.review.store');
Route::patch('/patient/bookings/{booking}/review', [PatientReviewController::class, 'update'])->name('patient.bookings.review.update');




    // Patient profile view
    Route::get('/patient/profile', [PatientProfileController::class, 'show'])->name('patient.profile.show');

    // Patient notifications
    Route::get('/patient/notifications', [NotificationController::class, 'index'])->name('patient.notifications.index');
    Route::post('/patient/notifications/read-all', [NotificationController::class, 'readAll'])->name('patient.notifications.read-all');

    // Patient messages
    Route::get('/patient/bookings/{booking}/messages', [MessageController::class, 'index'])->name('patient.messages.index');
    Route::post('/patient/bookings/{booking}/messages', [MessageController::class, 'store'])->name('patient.messages.store');

    // Patient prescriptions
    Route::get('/patient/prescriptions', [PatientPrescriptionController::class, 'index'])->name('patient.prescriptions.index');
    Route::get('/patient/prescriptions/{prescription}', [PatientPrescriptionController::class, 'show'])->name('patient.prescriptions.show');
});

// Prescription download - accessible by both patients and doctors (authorization handled by policy)
Route::middleware('auth')->group(function () {
    Route::get('/prescriptions/{prescription}/download', [PatientPrescriptionController::class, 'download'])->name('patient.prescriptions.download');
});

// User reports (authenticated users - patients, resource persons)
Route::middleware(['auth'])->group(function () {
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/create', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
    Route::get('/reports/{report}', [ReportController::class, 'show'])->name('reports.show');
});

// User reports (authenticated users - patients, resource persons)
Route::middleware(['auth'])->group(function () {
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/create', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
    Route::get('/reports/{report}', [ReportController::class, 'show'])->name('reports.show');
});

// Platform feedback (authenticated users)
Route::middleware(['auth'])->group(function () {
    Route::get('/feedback', [FeedbackController::class, 'index'])->name('feedback.index');
    Route::get('/feedback/create', [FeedbackController::class, 'create'])->name('feedback.create');
    Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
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
    Route::get('/resource-person/bookings', [ResourcePersonBookingController::class, 'index'])->name('resource-person.bookings.index');
    Route::get('/resource-person/bookings/{booking}', [ResourcePersonBookingController::class, 'show'])->name('resource-person.bookings.show');
    Route::patch('/resource-person/bookings/{booking}/status', [ResourcePersonBookingController::class, 'updateStatus'])->name('resource-person.bookings.updateStatus');

    // Resource Person reviews
    Route::get('/resource-person/reviews', [ResourcePersonReviewController::class, 'index'])->name('resource-person.reviews.index');
    Route::post('/resource-person/reviews/{review}/reply', [ResourcePersonReviewController::class, 'reply'])->name('resource-person.reviews.reply');

    // Resource Person prescriptions
    Route::get('/resource-person/prescriptions', [ResourcePersonPrescriptionController::class, 'index'])->name('resource-person.prescriptions.index');
    Route::get('/resource-person/bookings/{booking}/prescription/create', [ResourcePersonPrescriptionController::class, 'create'])->name('resource-person.prescriptions.create');
    Route::post('/resource-person/bookings/{booking}/prescription', [ResourcePersonPrescriptionController::class, 'store'])->name('resource-person.prescriptions.store');
    Route::get('/resource-person/prescriptions/{prescription}', [ResourcePersonPrescriptionController::class, 'show'])->name('resource-person.prescriptions.show');
    Route::patch('/resource-person/prescriptions/{prescription}/revoke', [ResourcePersonPrescriptionController::class, 'revoke'])->name('resource-person.prescriptions.revoke');
});



Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');

    // Admin verification queue
    Route::get('/admin/verifications', [AdminVerificationController::class, 'index'])->name('admin.verifications.index');
    Route::get('/admin/verifications/{profile}', [AdminVerificationController::class, 'show'])->name('admin.verifications.show');
    Route::patch('/admin/verifications/{profile}/approve', [AdminVerificationController::class, 'approve'])->name('admin.verifications.approve');
    Route::patch('/admin/verifications/{profile}/reject', [AdminVerificationController::class, 'reject'])->name('admin.verifications.reject');

    // Admin user management
    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/users/create', [UserController::class, 'create'])->name('admin.users.create');
    Route::post('/admin/users', [UserController::class, 'store'])->name('admin.users.store');
    Route::get('/admin/users/{user}', [UserController::class, 'show'])->name('admin.users.show');
    Route::get('/admin/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/admin/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
    Route::patch('/admin/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('admin.users.toggleStatus');

    // Admin resource person analytics
    Route::get('/admin/resource-persons', [ResourcePersonAnalyticsController::class, 'index'])->name('admin.resource-persons.index');
    Route::get('/admin/resource-persons/{resourcePerson}', [ResourcePersonAnalyticsController::class, 'show'])->name('admin.resource-persons.show');

    // Admin reports & moderation
    Route::get('/admin/reports', [AdminReportController::class, 'index'])->name('admin.reports.index');
    Route::get('/admin/reports/{report}', [AdminReportController::class, 'show'])->name('admin.reports.show');
    Route::patch('/admin/reports/{report}/resolve', [AdminReportController::class, 'resolve'])->name('admin.reports.resolve');
    Route::patch('/admin/reports/{report}/dismiss', [AdminReportController::class, 'dismiss'])->name('admin.reports.dismiss');

    // Admin bookings
    Route::get('/admin/bookings', [AdminBookingController::class, 'index'])->name('admin.bookings.index');
    Route::get('/admin/bookings/{booking}', [AdminBookingController::class, 'show'])->name('admin.bookings.show');

    // Admin payments
    Route::get('/admin/payments', [AdminPaymentController::class, 'index'])->name('admin.payments.index');
    Route::get('/admin/refunds', [AdminPaymentController::class, 'refunds'])->name('admin.payments.refunds');

    // Admin reviews moderation
    Route::get('/admin/reviews', [AdminReviewController::class, 'index'])->name('admin.reviews.index');
    Route::patch('/admin/reviews/{review}/publish', [AdminReviewController::class, 'publish'])->name('admin.reviews.publish');
    Route::patch('/admin/reviews/{review}/hide', [AdminReviewController::class, 'hide'])->name('admin.reviews.hide');
    Route::delete('/admin/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('admin.reviews.destroy');

    // Admin review replies
    Route::post('/admin/reviews/{review}/replies', [ReviewReplyController::class, 'store'])->name('admin.review-replies.store');
    Route::delete('/admin/review-replies/{reply}', [ReviewReplyController::class, 'destroy'])->name('admin.review-replies.destroy');

    // Admin platform feedback (NEW)
    Route::get('/admin/feedback', [AdminFeedbackController::class, 'index'])->name('admin.feedback.index');
    Route::patch('/admin/feedback/{feedback}/mark-in-review', [AdminFeedbackController::class, 'markInReview'])->name('admin.feedback.mark-in-review');
    Route::patch('/admin/feedback/{feedback}/resolve', [AdminFeedbackController::class, 'resolve'])->name('admin.feedback.resolve');
    Route::delete('/admin/feedback/{feedback}', [AdminFeedbackController::class, 'destroy'])->name('admin.feedback.destroy');

    // Admin settings
    Route::get('/admin/settings', [SettingsController::class, 'index'])->name('admin.settings.index');
    Route::put('/admin/settings', [SettingsController::class, 'update'])->name('admin.settings.update');

    // Admin analytics
    Route::get('/admin/analytics', [AnalyticsController::class, 'index'])->name('admin.analytics');
    Route::get('/admin/analytics/export-bookings', [AnalyticsController::class, 'exportBookings'])->name('admin.analytics.export-bookings');
    Route::get('/admin/analytics/export-payments', [AnalyticsController::class, 'exportPayments'])->name('admin.analytics.export-payments');
    Route::get('/admin/analytics/export-analytics', [AnalyticsController::class, 'exportAnalytics'])->name('admin.analytics.export-analytics');
});

Route::middleware(['auth'])->group(function () {
    // Resource Person Profile Routes
    Route::get('/resource-person/profile/create', [ResourcePersonProfileController::class, 'create'])
        ->name('resource-person.profile.create');
    Route::post('/resource-person/profile', [ResourcePersonProfileController::class, 'store'])
        ->name('resource-person.profile.store');

    // Resource Person Verification Routes
    Route::get('/resource-person/verification', [ResourcePersonVerificationController::class, 'index'])
        ->name('resource-person.verification.index');
    Route::get('/resource-person/verification/create', [ResourcePersonVerificationController::class, 'create'])
        ->name('resource-person.verification.create');
    Route::post('/resource-person/verification', [ResourcePersonVerificationController::class, 'store'])
        ->name('resource-person.verification.store');
    Route::get('/resource-person/verification/{verification}', [ResourcePersonVerificationController::class, 'show'])
        ->name('resource-person.verification.show');
    Route::patch('/resource-person/verification/{verification}/approve', [ResourcePersonVerificationController::class, 'approve'])
        ->name('resource-person.verification.approve');
    Route::patch('/resource-person/verification/{verification}/reject', [ResourcePersonVerificationController::class, 'reject'])
        ->name('resource-person.verification.reject');
});
