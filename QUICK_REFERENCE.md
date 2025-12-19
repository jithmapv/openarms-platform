# Quick Reference Card - Doctor Verification System

## 🚀 Quick Commands

```bash
# Run migrations
php artisan migrate

# Seed data
php artisan db:seed --class=LanguageSeeder
php artisan db:seed --class=SpecializationSeeder

# Test license check
php artisan licenses:check-expiring

# Run scheduler (dev)
php artisan schedule:work

# List scheduled tasks
php artisan schedule:list

# Recalculate verification scores
php artisan tinker
ResourcePersonProfile::chunk(50, fn($p) => $p->each->updateVerificationScore());
```

---

## 📋 Verification Status Flow

```
pending_profile → pending_admin_review → verified ✓
                                      ↘ rejected ✗
```

---

## 💯 Score Breakdown (100 points)

| Section         | Points | Requirement         |
| --------------- | ------ | ------------------- |
| Basic Info      | 15     | All 6 fields        |
| Languages       | 10     | ≥1 language         |
| Specializations | 10     | ≥1 specialization   |
| Education       | 15     | ≥1 qualification    |
| Professional    | 10     | ≥1 experience       |
| Services        | 10     | ≥1 service          |
| Documents       | 30     | All 4 docs approved |

---

## 🔒 Document Types

-   **NIC** - No expiry
-   **Medical License** - With expiry (30-day notification)
-   **Practice License** - With expiry (30-day notification)
-   **Utility Bill** - For address verification
-   **Bank Statement** - For bank account verification

---

## 🎯 Key Model Methods

```php
// ResourcePersonProfile
$profile->calculateVerificationScore();      // Returns 0-100
$profile->updateVerificationScore();         // Saves to DB
$profile->isReadyForVerification();          // Bool: score >= 100
$profile->getVerificationChecklist();        // Array of sections
$profile->submitForReview();                 // Changes status
$profile->verify($admin, $notes);            // Admin approves
$profile->reject($admin, $reason);           // Admin rejects

// VerificationDocument
$doc->isExpiringSoon();                      // Within 30 days
$doc->isExpired();                           // Past end_date

// Booking
Booking::hasConflict($rpId, $startTime);     // Check overlap

// ServiceProgram
ServiceProgram::getMinimumHourlyRate();      // Platform minimum
```

---

## 🔍 Query Scopes

```php
// Only verified professionals
ResourcePersonProfile::verified()->get();

// Pending admin review
ResourcePersonProfile::pendingVerification()->get();

// Documents expiring soon
VerificationDocument::expiringSoon()->get();

// Expired documents
VerificationDocument::expired()->get();

// Upcoming bookings
Booking::upcoming()->get();
```

---

## 🌐 Important Routes (Add to web.php)

```php
// Doctor routes
Route::prefix('resource-person')->middleware(['auth', 'role:resource_person'])->group(function () {
    Route::get('/verification', [ResourcePersonVerificationController::class, 'index']);
    Route::post('/verification/documents', [ResourcePersonVerificationController::class, 'uploadDocument']);
    Route::post('/verification/submit', [ResourcePersonVerificationController::class, 'submitForReview']);
});

// Admin routes
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::post('/documents/{document}/approve', [ResourcePersonVerificationController::class, 'approveDocument']);
    Route::post('/documents/{document}/reject', [ResourcePersonVerificationController::class, 'rejectDocument']);
    Route::post('/profiles/{profile}/verify', [ResourcePersonVerificationController::class, 'verifyProfile']);
    Route::post('/profiles/{profile}/reject', [ResourcePersonVerificationController::class, 'rejectProfile']);
});
```

---

## 📁 File Structure

```
app/
├── Console/Commands/
│   └── CheckExpiringLicenses.php
├── Enums/
│   ├── DocumentType.php
│   ├── DocumentStatus.php
│   └── VerificationStatus.php (updated)
├── Http/
│   ├── Controllers/
│   │   ├── ResourcePersonVerificationController.php
│   │   └── ProfessionalSearchController.php
│   └── Requests/
│       ├── StoreServiceProgramRequest.php
│       └── StoreBookingRequest.php
├── Models/
│   ├── BankAccount.php
│   ├── Certification.php
│   ├── EducationalQualification.php
│   ├── Language.php
│   ├── ProfessionalQualification.php
│   ├── Specialization.php
│   ├── VerificationDocument.php
│   ├── Booking.php (updated)
│   ├── ResourcePersonProfile.php (updated)
│   └── ServiceProgram.php (updated)
└── Notifications/
    └── LicenseExpiring.php

database/
├── migrations/
│   ├── *_add_verification_fields_to_resource_person_profiles_table.php
│   ├── *_create_verification_documents_table.php
│   ├── *_create_educational_qualifications_table.php
│   ├── *_create_professional_qualifications_table.php
│   ├── *_create_certifications_table.php
│   ├── *_create_bank_accounts_table.php
│   ├── *_create_specializations_table.php
│   ├── *_create_languages_table.php
│   ├── *_create_resource_person_specialization_table.php
│   └── *_create_resource_person_language_table.php
└── seeders/
    ├── LanguageSeeder.php
    └── SpecializationSeeder.php
```

---

## ⚙️ Platform Settings

```php
// ServiceProgram constants
FIXED_DURATION_MINUTES = 60;
FIXED_DELIVERY_MODE = 'online';
DEFAULT_MIN_HOURLY_RATE = 2000; // LKR
```

---

## ✅ Validation Rules

### Service Creation

-   **price:** Required, numeric, ≥ minimum hourly rate
-   **duration:** Auto-set to 60 minutes
-   **delivery_mode:** Auto-set to online

### Document Upload

-   **file:** Required, mimes:jpg,jpeg,png,pdf, max:10240 (10MB)
-   **type:** Required, one of: nic, medical_license, practice_license, utility_bill, bank_statement
-   **end_date:** Required for licenses, must be after start_date

### Booking Creation

-   **scheduled_at:** Required, date, after:now
-   **No overlap:** Custom validation via Booking::hasConflict()

---

## 🎨 Status Badge Colors

| Status               | Color  | Class           |
| -------------------- | ------ | --------------- |
| Verified             | Green  | badge-success   |
| Pending Profile      | Yellow | badge-warning   |
| Pending Admin Review | Blue   | badge-info      |
| Rejected             | Red    | badge-danger    |
| Expired              | Gray   | badge-secondary |

---

## 📧 Notification Triggers

1. **License Expiring** - 30 days before expiry (daily check)
2. **Profile Submitted** - When doctor submits for review (TODO)
3. **Profile Approved** - When admin approves (TODO)
4. **Profile Rejected** - When admin rejects (TODO)
5. **Document Rejected** - When admin rejects document (TODO)

---

## 🧪 Quick Tests

```php
// Test 1: Check doctor NOT in search
$verified = ResourcePersonProfile::verified()->count();

// Test 2: Calculate score
$profile = ResourcePersonProfile::find(1);
$score = $profile->calculateVerificationScore();

// Test 3: Check overlap
$conflict = Booking::hasConflict(1, now()->addDay());

// Test 4: Test minimum rate
$request = new StoreServiceProgramRequest(['price' => 1500]);
// Should fail validation

// Test 5: Run license check
Artisan::call('licenses:check-expiring');
```

---

## 📞 Support Resources

-   **Technical Guide:** `VERIFICATION_SYSTEM_GUIDE.md`
-   **Setup Instructions:** `SETUP_INSTRUCTIONS.md`
-   **Implementation Summary:** `IMPLEMENTATION_SUMMARY.md`
-   **Checklist:** `IMPLEMENTATION_CHECKLIST.md`

---

## 🎯 Remember

1. **Always use** `->verified()` scope in patient-facing queries
2. **Always wrap** booking creation in DB transaction
3. **Always validate** minimum hourly rate
4. **Always call** `updateVerificationScore()` after profile changes
5. **Always check** file permissions for private disk

---

## 🚨 Common Gotchas

❌ Forgetting to add `->verified()` scope  
❌ Not wrapping booking in transaction  
❌ Not calling `updateVerificationScore()` after changes  
❌ Wrong file permissions on storage/app/private  
❌ Scheduler not configured/running

---

**Quick Start:** Run migrations → Seed data → Configure routes → Build views → Test → Deploy

**Estimated Setup Time:** 1-2 hours for backend, 6-8 hours for frontend
