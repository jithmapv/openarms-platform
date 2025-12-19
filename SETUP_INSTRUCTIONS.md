# Verification System - Quick Setup Guide

## Step-by-Step Installation

### 1. Run Database Migrations

```bash
php artisan migrate
```

This will create all the new tables:

-   verification_documents
-   educational_qualifications
-   professional_qualifications
-   certifications
-   bank_accounts
-   specializations
-   languages
-   resource_person_specialization (pivot)
-   resource_person_language (pivot)

And update:

-   resource_person_profiles (adds new fields)

### 2. Seed Initial Data

```bash
php artisan db:seed --class=LanguageSeeder
php artisan db:seed --class=SpecializationSeeder
```

This will populate:

-   **Languages:** English, Sinhala, Tamil
-   **Specializations:** 15 common mental health specializations

### 3. Configure Task Scheduling

In Laravel 11, add the schedule to `bootstrap/app.php` or `routes/console.php`:

```php
use Illuminate\Support\Facades\Schedule;

Schedule::command('licenses:check-expiring')->daily();
```

**For Development:**

```bash
php artisan schedule:work
```

**For Production:**
Add to crontab:

```
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

### 4. Configure File Storage

Ensure private disk exists in `config/filesystems.php`:

```php
'disks' => [
    // ... other disks

    'private' => [
        'driver' => 'local',
        'root' => storage_path('app/private'),
        'visibility' => 'private',
    ],
],
```

Create the directory:

```bash
mkdir -p storage/app/private/verification-documents
```

### 5. Update Search Queries

Find all controllers that display professionals to patients and add the `verified()` scope:

**Before:**

```php
$professionals = ResourcePersonProfile::with('user')->get();
```

**After:**

```php
$professionals = ResourcePersonProfile::verified()->with('user')->get();
```

**Common places to update:**

-   Professional search/browse pages
-   Featured professionals section
-   Booking flow queries
-   API endpoints that return professionals

**Example locations:**

-   `app/Http/Controllers/ProfessionalController.php`
-   `app/Http/Controllers/BookingController.php`
-   `app/Http/Controllers/Api/ProfessionalController.php`

### 6. Add Routes

Add to `routes/web.php`:

```php
use App\Http\Controllers\ResourcePersonVerificationController;
use App\Http\Controllers\ProfessionalSearchController;

// Resource Person Routes (authenticated)
Route::middleware(['auth', 'role:resource_person'])->prefix('resource-person')->group(function () {
    Route::get('/verification', [ResourcePersonVerificationController::class, 'index'])->name('resource-person.verification');
    Route::post('/verification/documents', [ResourcePersonVerificationController::class, 'uploadDocument'])->name('resource-person.verification.documents.upload');
    Route::post('/verification/submit', [ResourcePersonVerificationController::class, 'submitForReview'])->name('resource-person.verification.submit');
});

// Admin Routes (authenticated)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/verifications', [ResourcePersonVerificationController::class, 'adminIndex'])->name('admin.verifications');
    Route::post('/documents/{document}/approve', [ResourcePersonVerificationController::class, 'approveDocument'])->name('admin.documents.approve');
    Route::post('/documents/{document}/reject', [ResourcePersonVerificationController::class, 'rejectDocument'])->name('admin.documents.reject');
    Route::post('/profiles/{profile}/verify', [ResourcePersonVerificationController::class, 'verifyProfile'])->name('admin.profiles.verify');
    Route::post('/profiles/{profile}/reject', [ResourcePersonVerificationController::class, 'rejectProfile'])->name('admin.profiles.reject');
});

// Public Search Routes
Route::get('/professionals', [ProfessionalSearchController::class, 'index'])->name('professionals.search');
Route::get('/professionals/{id}', [ProfessionalSearchController::class, 'show'])->name('professionals.show');
Route::get('/professionals/{id}/slots', [ProfessionalSearchController::class, 'availableSlots'])->name('professionals.slots');
```

### 7. Create Authorization Policy

```bash
php artisan make:policy ResourcePersonProfilePolicy
```

Add to `app/Policies/ResourcePersonProfilePolicy.php`:

```php
public function approveVerifications(User $user): bool
{
    return $user->hasRole('admin');
}
```

Register in `AuthServiceProvider` or `bootstrap/app.php`.

### 8. Update Existing Resource Person Profiles

For existing profiles, set default verification status:

```bash
php artisan tinker
```

```php
use App\Models\ResourcePersonProfile;
use App\Enums\VerificationStatus;

ResourcePersonProfile::whereNull('verification_status')->update([
    'verification_status' => VerificationStatus::PENDING_PROFILE->value,
    'profile_complete' => false,
    'verification_score' => 0
]);
```

Then recalculate scores:

```php
ResourcePersonProfile::chunk(50, function ($profiles) {
    foreach ($profiles as $profile) {
        $profile->updateVerificationScore();
    }
});
```

### 9. Test the System

**Test Doctor Flow:**

1. Register as resource person
2. Complete profile sections
3. Watch verification score increase
4. Upload documents
5. Submit for review

**Test Admin Flow:**

1. Login as admin
2. View pending verifications
3. Review documents
4. Approve/reject profile

**Test Search Gating:**

1. Login as patient
2. Search for professionals
3. Verify only approved doctors appear
4. Try to book with unverified doctor (should fail)

**Test Booking Overlap:**

1. Book a session at 10:00 AM
2. Try to book same doctor at 10:00 AM or 10:30 AM
3. Should see "time slot already booked" error

**Test License Expiry:**

```bash
php artisan licenses:check-expiring
```

### 10. Configure Minimum Hourly Rate

You can change the platform minimum rate by creating a platform settings system or directly in the model constant:

Edit `app/Models/ServiceProgram.php`:

```php
const DEFAULT_MIN_HOURLY_RATE = 2500; // Change from 2000 to 2500
```

Or implement dynamic settings via database (future enhancement).

---

## Verification Checklist for Doctors

When a doctor logs in, they should see:

```
Your Profile Completion: 45%
━━━━━━━━━░░░░░░░░░░

Complete these steps to start accepting bookings:

☐ Basic Information (0%)
  - Add bio, date of birth, photo, address

☐ Languages (0%)
  - Select at least 1 language you speak

☐ Specializations (0%)
  - Choose your areas of expertise

☑ Educational Qualifications (15%)
  - You have 1 qualification

☐ Professional Experience (0%)
  - Add your work experience

☑ Services & Rates (10%)
  - You have 1 service listed

☐ Verification Documents (0%)
  - Upload NIC (pending)
  - Upload Medical License (pending)
  - Upload Utility Bill (pending)
  - Upload Bank Statement (pending)

[Submit for Verification] (disabled until 100%)
```

---

## Admin Verification Panel

Admins should see a list:

```
Pending Verifications (5)

┌─────────────────────────────────────────┐
│ Dr. Samantha Perera                     │
│ Submitted: 2 days ago                   │
│ Score: 100%                             │
│                                         │
│ Documents:                              │
│ ✓ NIC - Approved                        │
│ ⏳ Medical License - Pending            │
│ ✓ Utility Bill - Approved               │
│ ✓ Bank Statement - Approved             │
│                                         │
│ Specializations: Anxiety, Depression    │
│ Languages: English, Sinhala             │
│ Education: MBBS, MD Psychiatry          │
│ Hourly Rate: 3000 LKR                   │
│                                         │
│ [View Full Profile] [Approve] [Reject] │
└─────────────────────────────────────────┘
```

---

## Common Issues & Solutions

### Issue: Migration fails with foreign key error

**Solution:** Run migrations in order or use `Schema::disableForeignKeyConstraints()` temporarily.

### Issue: Verification score always 0

**Solution:** Make sure relationships are loaded and documents are properly linked. Call `$profile->updateVerificationScore()` after any change.

### Issue: Booking overlap not prevented

**Solution:**

-   Ensure you're using `StoreBookingRequest`
-   Wrap booking creation in DB transaction
-   Check status is 'pending' or 'confirmed' in conflict check

### Issue: License expiry notifications not sending

**Solution:**

-   Check schedule is configured
-   Verify cron is running: `php artisan schedule:list`
-   Test manually: `php artisan licenses:check-expiring`
-   Check mail configuration

### Issue: Unverified doctors still appear in search

**Solution:**

-   Make sure ALL search queries use `->verified()` scope
-   Check API endpoints
-   Clear any cached queries

---

## Files Created/Modified

### New Files Created:

-   `app/Enums/DocumentType.php`
-   `app/Enums/DocumentStatus.php`
-   `app/Models/VerificationDocument.php`
-   `app/Models/EducationalQualification.php`
-   `app/Models/ProfessionalQualification.php`
-   `app/Models/Certification.php`
-   `app/Models/BankAccount.php`
-   `app/Models/Specialization.php`
-   `app/Models/Language.php`
-   `app/Notifications/LicenseExpiring.php`
-   `app/Console/Commands/CheckExpiringLicenses.php`
-   `app/Http/Controllers/ResourcePersonVerificationController.php`
-   `app/Http/Controllers/ProfessionalSearchController.php`
-   `app/Http/Requests/StoreServiceProgramRequest.php`
-   `app/Http/Requests/StoreBookingRequest.php`
-   `database/seeders/LanguageSeeder.php`
-   `database/seeders/SpecializationSeeder.php`
-   `database/migrations/*_add_verification_fields_to_resource_person_profiles_table.php`
-   `database/migrations/*_create_verification_documents_table.php`
-   `database/migrations/*_create_educational_qualifications_table.php`
-   `database/migrations/*_create_professional_qualifications_table.php`
-   `database/migrations/*_create_certifications_table.php`
-   `database/migrations/*_create_bank_accounts_table.php`
-   `database/migrations/*_create_specializations_table.php`
-   `database/migrations/*_create_languages_table.php`
-   `database/migrations/*_create_resource_person_specialization_table.php`
-   `database/migrations/*_create_resource_person_language_table.php`

### Files Modified:

-   `app/Enums/VerificationStatus.php` - Added new statuses
-   `app/Models/ResourcePersonProfile.php` - Added relationships and methods
-   `app/Models/ServiceProgram.php` - Added rate validation and fixed settings
-   `app/Models/Booking.php` - Added overlap prevention

---

## Next Steps

1. **Create Views** - Build Blade templates for:

    - Doctor verification dashboard
    - Document upload form
    - Admin verification panel
    - Professional search results

2. **Email Templates** - Customize notification emails in `resources/views/emails`

3. **Tests** - Write feature tests for verification workflow

4. **API Documentation** - If you have an API, document new endpoints

5. **User Guide** - Create user-facing documentation for doctors

---

## Support

For questions or issues with this implementation, refer to:

-   [VERIFICATION_SYSTEM_GUIDE.md](VERIFICATION_SYSTEM_GUIDE.md) - Complete technical documentation
-   Laravel Documentation: https://laravel.com/docs
-   This Quick Setup Guide

---

**System is now ready for use! 🎉**
